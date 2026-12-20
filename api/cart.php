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

function jadiBool($v)
{
    return $v === true || $v === "t" || $v === 1 || $v === "1";
}

if (!isset($_SESSION["user_id"])) {
    gagal("Please log in.", 401);
}
$uid = (int) $_SESSION["user_id"];

// Isi keranjang pengguna ini, lengkap dengan data produk terbaru
function ambilKeranjang($pdo, $uid)
{
    $stmt = $pdo->prepare(
        "SELECT c.id, c.product_id, c.size, c.qty, c.selected,
                p.name, p.price, p.image, p.stock, p.is_active
         FROM cart_items c
         JOIN products p ON p.id = c.product_id
         WHERE c.user_id = :uid
         ORDER BY c.id"
    );
    $stmt->execute([":uid" => $uid]);
    $items  = $stmt->fetchAll();
    $jumlah = 0;

    foreach ($items as &$i) {
        $i["selected"]  = jadiBool($i["selected"]);
        $i["is_active"] = jadiBool($i["is_active"]);
        $jumlah        += (int) $i["qty"];
    }
    unset($i);

    return ["items" => $items, "count" => $jumlah];
}

// ===== Melihat keranjang =====
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    balas(array_merge(["ok" => true], ambilKeranjang($pdo, $uid)));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    gagal("Method not allowed.", 405);
}

$data = json_decode(file_get_contents("php://input"), true) ?? [];
$aksi = $data["action"] ?? "";

try {
    // ===== Tambah barang =====
    if ($aksi === "add") {
        $pid    = (int) ($data["product_id"] ?? 0);
        $ukuran = trim($data["size"] ?? "");
        $qty    = (int) ($data["qty"] ?? 1);

        if ($qty < 1 || $qty > 20) {
            gagal("Invalid quantity.");
        }

        $p = $pdo->prepare("SELECT name, stock, sizes, is_active FROM products WHERE id = :id");
        $p->execute([":id" => $pid]);
        $produk = $p->fetch();

        if (!$produk || !jadiBool($produk["is_active"])) {
            gagal("This product is not available.", 404);
        }
        if (!in_array($ukuran, array_map("trim", explode(",", $produk["sizes"])), true)) {
            gagal("Please choose a valid size.");
        }

        // Stok dihitung per produk (semua ukuran dijumlahkan)
        $ada = $pdo->prepare(
            "SELECT COALESCE(SUM(qty), 0) FROM cart_items WHERE user_id = :u AND product_id = :p"
        );
        $ada->execute([":u" => $uid, ":p" => $pid]);
        $sudah = (int) $ada->fetchColumn();

        if ($produk["stock"] <= 0) {
            gagal("Sorry, this product is sold out.");
        }
        if ($sudah + $qty > $produk["stock"]) {
            gagal("Only " . $produk["stock"] . " in stock (" . $sudah . " already in your cart).");
        }

        $pdo->prepare(
            "INSERT INTO cart_items (user_id, product_id, size, qty)
             VALUES (:u, :p, :s, :q)
             ON CONFLICT (user_id, product_id, size)
             DO UPDATE SET qty = LEAST(cart_items.qty + EXCLUDED.qty, 20)"
        )->execute([":u" => $uid, ":p" => $pid, ":s" => $ukuran, ":q" => $qty]);
    }

    // ===== Ubah jumlah =====
    elseif ($aksi === "qty") {
        $id  = (int) ($data["id"] ?? 0);
        $qty = (int) ($data["qty"] ?? 0);

        if ($qty < 1 || $qty > 20) {
            gagal("Invalid quantity.");
        }

        $b = $pdo->prepare(
            "SELECT c.product_id, p.stock
             FROM cart_items c JOIN products p ON p.id = c.product_id
             WHERE c.id = :id AND c.user_id = :u"
        );
        $b->execute([":id" => $id, ":u" => $uid]);
        $baris = $b->fetch();

        if (!$baris) {
            gagal("Item not found.", 404);
        }

        $lain = $pdo->prepare(
            "SELECT COALESCE(SUM(qty), 0) FROM cart_items
             WHERE user_id = :u AND product_id = :p AND id <> :id"
        );
        $lain->execute([":u" => $uid, ":p" => $baris["product_id"], ":id" => $id]);

        if ((int) $lain->fetchColumn() + $qty > $baris["stock"]) {
            gagal("Only " . $baris["stock"] . " in stock.");
        }

        $pdo->prepare("UPDATE cart_items SET qty = :q WHERE id = :id AND user_id = :u")
            ->execute([":q" => $qty, ":id" => $id, ":u" => $uid]);
    }

    // ===== Centang satu barang =====
    elseif ($aksi === "select") {
        $pdo->prepare("UPDATE cart_items SET selected = :s WHERE id = :id AND user_id = :u")
            ->execute([
                ":s"  => !empty($data["selected"]) ? "true" : "false",
                ":id" => (int) ($data["id"] ?? 0),
                ":u"  => $uid,
            ]);
    }

    // ===== Pilih semua / batalkan semua =====
    elseif ($aksi === "select_all") {
        $pdo->prepare("UPDATE cart_items SET selected = :s WHERE user_id = :u")
            ->execute([":s" => !empty($data["selected"]) ? "true" : "false", ":u" => $uid]);
    }

    // ===== Hapus satu barang =====
    elseif ($aksi === "remove") {
        $pdo->prepare("DELETE FROM cart_items WHERE id = :id AND user_id = :u")
            ->execute([":id" => (int) ($data["id"] ?? 0), ":u" => $uid]);
    }

    // ===== Hapus semua yang dicentang =====
    elseif ($aksi === "remove_selected") {
        $pdo->prepare("DELETE FROM cart_items WHERE user_id = :u AND selected = TRUE")
            ->execute([":u" => $uid]);
    } else {
        gagal("Unknown action.");
    }

    // Setelah perubahan, kirim keranjang terbaru
    balas(array_merge(["ok" => true], ambilKeranjang($pdo, $uid)));
} catch (PDOException $e) {
    gagal($tampilkanError ? "Database error: " . $e->getMessage() : "Could not update your cart.", 500);
}