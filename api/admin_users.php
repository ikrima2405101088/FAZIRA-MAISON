<?php
require __DIR__ . "/../config/db.php";

session_start();
header("Content-Type: application/json");

// Hanya admin yang boleh melihat data pelanggan
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    exit(json_encode(["ok" => false, "message" => "Please log in."]));
}
if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    exit(json_encode(["ok" => false, "message" => "Admin only."]));
}

$stmt = $pdo->query(
    "SELECT id, name, email, phone,
            to_char(created_at, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS joined
     FROM users
     WHERE role = 'customer'
     ORDER BY id"
);

echo json_encode(["ok" => true, "users" => $stmt->fetchAll()]);