<?php
require __DIR__ . "/../config/db.php";

session_start();
header("Content-Type: application/json");

function balas($ok, $pesan, $kode = 200, $tambahan = [])
{
    http_response_code($kode);
    echo json_encode(array_merge(["ok" => $ok, "message" => $pesan], $tambahan));
    exit;
}

function jadiBool($v)
{
    return $v === true || $v === "t" || $v === 1 || $v === "1";
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    balas(false, "Method not allowed.", 405);
}
if (!isset($_SESSION["user_id"])) {
    balas(false, "Please log out and log in again.", 401);
}

$uid    = (int) $_SESSION["user_id"];
$data   = json_decode(file_get_contents("php://input"), true) ?? [];
$alamat = trim($data["address"] ?? "");
$metode = $data["payment"] ?? "";
$bank   = $data["bank"] ?? "";

if ($alamat === "") {
    balas(false, "Please enter your shipping address.", 422);
}

// Metode pembayaran yang diizinkan
if ($metode === "cod") {
    $namaBayar = "Cash on Delivery (COD)";
} elseif ($metode === "bank" && in_array($bank, ["BCA", "BRI", "BNI", "Mandiri"], true)) {
    $namaBayar = "Bank Transfer - " . $bank;
} elseif ($metode === "dana") {
    $namaBayar = "DANA";
} else {
    balas(false, "Please choose a valid payment method.", 422);
}

try {
    $pdo->beginTransaction();

    // Barang yang dicentang di keranjang (produknya dikunci supaya stok tidak bentrok)
    $stmt = $pdo->prepare(
        "SELECT c.size, c.qty, p.id, p.name, p.price, p.stock, p.sizes, p.is_active
         FROM cart_items c
         JOIN products p ON p.id = c.product_id
         WHERE c.user_id = :u AND c.selected = TRUE
         ORDER BY c.id
         FOR UPDATE OF p"
    );
    $stmt->execute([":u" => $uid]);
    $isiKeranjang = $stmt->fetchAll();

    if (count($isiKeranjang) === 0) {
        throw new RuntimeException("No items selected.");
    }

    $baris   = [];
    $total   = 0;
    $terpakai = []; // jumlah per produk (semua ukuran digabung)

    foreach ($isiKeranjang as $it) {
        $qty    = (int) $it["qty"];
        $ukuran = $it["size"];

        if (!jadiBool($it["is_active"])) {
            throw new RuntimeException($it["name"] . " is no longer available. Please remove it from your cart.");
        }
        if (!in_array($ukuran, array_map("trim", explode(",", $it["sizes"])), true)) {
            throw new RuntimeException("Invalid size for " . $it["name"] . ".");
        }

        $terpakai[$it["id"]] = ($terpakai[$it["id"]] ?? 0) + $qty;
        if ($terpakai[$it["id"]] > $it["stock"]) {
            throw new RuntimeException("Not enough stock for " . $it["name"] . ".");
        }
        if ($metode === "cod" && $ukuran === "Custom") {
            throw new RuntimeException("COD is not available for custom-size items.");
        }

        $subtotal = $it["price"] * $qty;
        $total   += $subtotal;
        $baris[]  = [
            "id"       => $it["id"],
            "name"     => $it["name"],
            "size"     => $ukuran,
            "price"    => $it["price"],
            "qty"      => $qty,
            "subtotal" => $subtotal,
        ];
    }

    // Buat kode pesanan yang belum dipakai
    $kode = null;
    for ($i = 0; $i < 5; $i++) {
        $coba = "FM" . date("ymd") . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $ada = $pdo->prepare("SELECT 1 FROM orders WHERE order_code = :k");
        $ada->execute([":k" => $coba]);
        if (!$ada->fetch()) {
            $kode = $coba;
            break;
        }
    }
    if ($kode === null) {
        throw new RuntimeException("Could not create an order code. Please try again.");
    }

    // Simpan pesanan
    $buat = $pdo->prepare(
        "INSERT INTO orders (order_code, user_id, total, shipping_address, payment_method)
         VALUES (:kode, :uid, :total, :alamat, :bayar)
         RETURNING id"
    );
    $buat->execute([
        ":kode"   => $kode,
        ":uid"    => $uid,
        ":total"  => $total,
        ":alamat" => $alamat,
        ":bayar"  => $namaBayar,
    ]);
    $orderId = $buat->fetchColumn();

    // Simpan isi pesanan dan kurangi stok
    $isi = $pdo->prepare(
        "INSERT INTO order_items (order_id, product_id, product_name, size, unit_price, qty)
         VALUES (:oid, :pid, :nama, :ukuran, :harga, :qty)"
    );
    $kurangi = $pdo->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");

    foreach ($baris as $b) {
        $isi->execute([
            ":oid"    => $orderId,
            ":pid"    => $b["id"],
            ":nama"   => $b["name"],
            ":ukuran" => $b["size"],
            ":harga"  => $b["price"],
            ":qty"    => $b["qty"],
        ]);
        $kurangi->execute([":qty" => $b["qty"], ":id" => $b["id"]]);
    }

    // Barang yang sudah dipesan keluar dari keranjang
    $pdo->prepare("DELETE FROM cart_items WHERE user_id = :u AND selected = TRUE")
        ->execute([":u" => $uid]);

    $pdo->commit();
} catch (PDOException $e) {
    // Harus di atas RuntimeException, karena PDOException turunan dari RuntimeException
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    balas(false, $tampilkanError ? "Database error: " . $e->getMessage() : "Could not place the order.", 500);
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    balas(false, $e->getMessage(), 422);
}

balas(true, "Order placed.", 201, [
    "order" => [
        "code"    => $kode,
        "total"   => $total,
        "payment" => $namaBayar,
        "items"   => $baris,
    ],
]);