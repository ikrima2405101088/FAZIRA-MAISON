<?php
require __DIR__ . "/../config/db.php";

session_start();
header("Content-Type: application/json");

function balas($data, $kode = 200)
{
    http_response_code($kode);
    echo json_encode($data);
    exit;
}

function gagal($pesan, $kode = 422)
{
    balas(["ok" => false, "message" => $pesan], $kode);
}

// Hanya admin yang boleh mengakses
if (!isset($_SESSION["user_id"])) {
    gagal("Please log in.", 401);
}
if (($_SESSION["role"] ?? "") !== "admin") {
    gagal("Admin only.", 403);
}

$UKURAN = ["S", "M", "L", "XL", "Custom", "One Size"];
$LABEL  = ["New", "Sale", "Pre-Order", "Best Seller"];

// ===== Membaca semua produk (termasuk yang disembunyikan) =====
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $produk = $pdo->query(
        "SELECT p.id, p.category_id, p.name, p.description, p.fabric_note, p.price,
                p.old_price, p.stock, p.sizes, p.image, p.badge, p.is_active,
                c.name AS category_name
         FROM products p
         JOIN categories c ON c.id = p.category_id
         ORDER BY p.id"
    )->fetchAll();

    foreach ($produk as &$p) {
        $p["is_active"] = ($p["is_active"] === true || $p["is_active"] === "t" || $p["is_active"] === 1 || $p["is_active"] === "1");
    }
    unset($p);

    $kategori = $pdo->query("SELECT id, name FROM categories ORDER BY id")->fetchAll();

    balas(["ok" => true, "products" => $produk, "categories" => $kategori]);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    gagal("Method not allowed.", 405);
}

$aksi = $_POST["action"] ?? "";
$id   = (int) ($_POST["id"] ?? 0);

try {
    // ===== Sembunyikan / tampilkan =====
    if ($aksi === "toggle") {
        $stmt = $pdo->prepare("UPDATE products SET is_active = NOT is_active WHERE id = :id");
        $stmt->execute([":id" => $id]);
        if ($stmt->rowCount() === 0) {
            gagal("Product not found.", 404);
        }
        balas(["ok" => true]);
    }

    // ===== Hapus =====
    if ($aksi === "delete") {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([":id" => $id]);
        if ($stmt->rowCount() === 0) {
            gagal("Product not found.", 404);
        }
        balas(["ok" => true]);
    }

    // ===== Simpan (tambah atau ubah) =====
    if ($aksi === "save") {
        $nama       = trim($_POST["name"] ?? "");
        $kategoriId = (int) ($_POST["category_id"] ?? 0);
        $harga      = trim($_POST["price"] ?? "");
        $hargaLama  = trim($_POST["old_price"] ?? "");
        $stok       = trim($_POST["stock"] ?? "");
        $label      = trim($_POST["badge"] ?? "");
        $kain       = trim($_POST["fabric_note"] ?? "");
        $deskripsi  = trim($_POST["description"] ?? "");
        $ukuranPilih = $_POST["sizes"] ?? [];

        if ($nama === "" || mb_strlen($nama) > 150) {
            gagal("Please enter a product name (max 150 characters).");
        }
        $cekKat = $pdo->prepare("SELECT 1 FROM categories WHERE id = :id");
        $cekKat->execute([":id" => $kategoriId]);
        if (!$cekKat->fetch()) {
            gagal("Please choose a category.");
        }
        if (!ctype_digit($harga)) {
            gagal("Price must be a whole number.");
        }
        if ($hargaLama !== "" && (!ctype_digit($hargaLama) || (int) $hargaLama <= (int) $harga)) {
            gagal("Old price must be higher than the price (or leave it empty).");
        }
        if (!ctype_digit($stok)) {
            gagal("Stock must be a whole number.");
        }
        if ($label !== "" && !in_array($label, $LABEL, true)) {
            gagal("Invalid label.");
        }
        if (mb_strlen($kain) > 200 || mb_strlen($deskripsi) > 2000) {
            gagal("Fabric note or description is too long.");
        }

        // Ukuran: hanya yang diizinkan, urutannya mengikuti daftar resmi
        $ukuran = array_values(array_intersect($UKURAN, (array) $ukuranPilih));
        if (count($ukuran) === 0) {
            gagal("Please choose at least one size.");
        }

        // Foto (opsional saat mengubah, wajib saat menambah)
        $gambar = null;
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES["image"];

            if ($f["error"] !== UPLOAD_ERR_OK) {
                gagal("The photo could not be uploaded.");
            }
            if ($f["size"] > 3 * 1024 * 1024) {
                gagal("The photo must be smaller than 3 MB.");
            }

            $info = @getimagesize($f["tmp_name"]);
            $mime = $info["mime"] ?? "";
            $ext  = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"][$mime] ?? null;
            if ($ext === null) {
                gagal("The photo must be a JPG, PNG, or WEBP image.");
            }

            $gambar = "p_" . bin2hex(random_bytes(6)) . "." . $ext;
            if (!move_uploaded_file($f["tmp_name"], __DIR__ . "/../images/" . $gambar)) {
                gagal("The photo could not be saved.", 500);
            }
        }
        if ($id === 0 && $gambar === null) {
            gagal("Please choose a photo for the new product.");
        }

        $nilai = [
            ":kat"   => $kategoriId,
            ":nama"  => $nama,
            ":desk"  => $deskripsi === "" ? null : $deskripsi,
            ":kain"  => $kain === "" ? null : $kain,
            ":harga" => (int) $harga,
            ":lama"  => $hargaLama === "" ? null : (int) $hargaLama,
            ":stok"  => (int) $stok,
            ":ukuran" => implode(",", $ukuran),
            ":label" => $label === "" ? null : $label,
        ];

        if ($id === 0) {
            $nilai[":gambar"] = $gambar;
            $stmt = $pdo->prepare(
                "INSERT INTO products (category_id, name, description, fabric_note, price, old_price, stock, sizes, image, badge)
                 VALUES (:kat, :nama, :desk, :kain, :harga, :lama, :stok, :ukuran, :gambar, :label)
                 RETURNING id"
            );
            $stmt->execute($nilai);
            balas(["ok" => true, "id" => $stmt->fetchColumn()], 201);
        }

        $nilai[":gambar"] = $gambar;
        $nilai[":id"]     = $id;
        $stmt = $pdo->prepare(
            "UPDATE products
             SET category_id = :kat, name = :nama, description = :desk, fabric_note = :kain,
                 price = :harga, old_price = :lama, stock = :stok, sizes = :ukuran,
                 image = COALESCE(:gambar, image), badge = :label
             WHERE id = :id"
        );
        $stmt->execute($nilai);
        balas(["ok" => true, "id" => $id]);
    }

    gagal("Unknown action.");
} catch (PDOException $e) {
    gagal($tampilkanError ? "Database error: " . $e->getMessage() : "Could not save the product.", 500);
}