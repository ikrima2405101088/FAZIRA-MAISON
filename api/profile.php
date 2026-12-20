<?php
require __DIR__ . "/../config/db.php";

session_start();
header("Content-Type: application/json");

// Hanya pengguna yang sudah login
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    exit(json_encode(["ok" => false, "message" => "Please log in."]));
}

$uid = (int) $_SESSION["user_id"];

// Data akun
$stmt = $pdo->prepare(
    "SELECT name, email, phone,
            to_char(created_at, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS joined
     FROM users WHERE id = :id"
);
$stmt->execute([":id" => $uid]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(401);
    exit(json_encode(["ok" => false, "message" => "Account not found."]));
}

// Pesanan milik pengguna ini saja
$stmt = $pdo->prepare(
    "SELECT id, order_code, total, shipping_address, status,
            payment_method, payment_status,
            to_char(created_at, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS created_at
     FROM orders WHERE user_id = :id ORDER BY id DESC"
);
$stmt->execute([":id" => $uid]);
$orders = $stmt->fetchAll();

// Isi tiap pesanan
if ($orders) {
    $ids      = array_column($orders, "id");
    $tanda    = implode(",", array_fill(0, count($ids), "?"));
    $stmt     = $pdo->prepare(
        "SELECT order_id, product_name, size, qty, unit_price
         FROM order_items WHERE order_id IN ($tanda) ORDER BY id"
    );
    $stmt->execute($ids);

    $perPesanan = [];
    foreach ($stmt->fetchAll() as $it) {
        $perPesanan[$it["order_id"]][] = [
            "product_name" => $it["product_name"],
            "size"         => $it["size"],
            "qty"          => $it["qty"],
            "unit_price"   => $it["unit_price"],
        ];
    }
    foreach ($orders as &$o) {
        $o["items"] = $perPesanan[$o["id"]] ?? [];
    }
    unset($o);
}

echo json_encode(["ok" => true, "user" => $user, "orders" => $orders]);