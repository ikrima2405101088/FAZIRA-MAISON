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

// Hanya admin yang boleh mengakses
if (!isset($_SESSION["user_id"])) {
    balas(["ok" => false, "message" => "Please log in."], 401);
}
if (($_SESSION["role"] ?? "") !== "admin") {
    balas(["ok" => false, "message" => "Admin only."], 403);
}

$STATUS = ["Processing", "In Production", "Shipped", "Completed", "Cancelled"];
$BAYAR  = ["Unpaid", "Paid"];

// ===== Membaca semua pesanan =====
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $orders = $pdo->query(
        "SELECT o.id, o.order_code, o.total, o.shipping_address, o.status,
                o.payment_method, o.payment_status,
                to_char(o.created_at, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS created_at,
                u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone
         FROM orders o
         JOIN users u ON u.id = o.user_id
         ORDER BY o.id DESC"
    )->fetchAll();

    $items = $pdo->query(
        "SELECT order_id, product_name, size, qty, unit_price
         FROM order_items ORDER BY id"
    )->fetchAll();

    // Kelompokkan isi pesanan per pesanan
    $perPesanan = [];
    foreach ($items as $it) {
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

    balas(["ok" => true, "orders" => $orders]);
}

// ===== Mengubah status pesanan =====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data   = json_decode(file_get_contents("php://input"), true) ?? [];
    $id     = (int) ($data["id"] ?? 0);
    $status = $data["status"] ?? null;
    $bayar  = $data["payment_status"] ?? null;

    if ($id < 1) {
        balas(["ok" => false, "message" => "Invalid order."], 422);
    }
    if ($status !== null && !in_array($status, $STATUS, true)) {
        balas(["ok" => false, "message" => "Invalid status."], 422);
    }
    if ($bayar !== null && !in_array($bayar, $BAYAR, true)) {
        balas(["ok" => false, "message" => "Invalid payment status."], 422);
    }
    if ($status === null && $bayar === null) {
        balas(["ok" => false, "message" => "Nothing to update."], 422);
    }

    try {
        $pdo->beginTransaction();

        $cek = $pdo->prepare("SELECT status FROM orders WHERE id = :id FOR UPDATE");
        $cek->execute([":id" => $id]);
        $lama = $cek->fetchColumn();

        if ($lama === false) {
            $pdo->rollBack();
            balas(["ok" => false, "message" => "Order not found."], 404);
        }
        if ($lama === "Cancelled") {
            $pdo->rollBack();
            balas(["ok" => false, "message" => "Cancelled orders cannot be changed."], 422);
        }

        // Pesanan dibatalkan: kembalikan stok produk
        if ($status === "Cancelled") {
            $pdo->prepare(
                "UPDATE products
                 SET stock = products.stock + s.total
                 FROM (SELECT product_id, SUM(qty) AS total
                       FROM order_items
                       WHERE order_id = :id AND product_id IS NOT NULL
                       GROUP BY product_id) s
                 WHERE products.id = s.product_id"
            )->execute([":id" => $id]);
        }

        $set   = [];
        $param = [":id" => $id];
        if ($status !== null) {
            $set[] = "status = :status";
            $param[":status"] = $status;
        }
        if ($bayar !== null) {
            $set[] = "payment_status = :bayar";
            $param[":bayar"] = $bayar;
        }
        $pdo->prepare("UPDATE orders SET " . implode(", ", $set) . " WHERE id = :id")->execute($param);

        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        balas(["ok" => false, "message" => $tampilkanError ? "Database error: " . $e->getMessage() : "Could not update the order."], 500);
    }

    balas(["ok" => true]);
}

balas(["ok" => false, "message" => "Method not allowed."], 405);