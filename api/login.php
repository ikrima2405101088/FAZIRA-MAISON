<?php
require __DIR__ . "/../config/db.php";

session_start(); // BARU

header("Content-Type: application/json");

function balas($ok, $pesan, $data = [], $kode = 200)
{
    http_response_code($kode);

    echo json_encode([
        "ok" => $ok,
        "message" => $pesan,
        "user" => $data
    ]);

    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    balas(false, "Method not allowed.", [], 405);
}

$data = json_decode(file_get_contents("php://input"), true) ?? [];

$email = strtolower(trim($data["email"] ?? ""));
$password = $data["password"] ?? "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    balas(false, "Please enter your email and password.", [], 422);
}

// Cari akun berdasarkan email
$query = $pdo->prepare(
    "SELECT id, name, email, password_hash, role
     FROM users
     WHERE email = :email"
);

$query->execute([
    ":email" => $email
]);

$user = $query->fetch();

// Periksa akun dan password
if (!$user || !password_verify($password, $user["password_hash"])) {
    balas(false, "Incorrect email or password.", [], 401);
}

// BARU: buka sesi di server
session_regenerate_id(true);
$_SESSION["user_id"] = $user["id"];
$_SESSION["role"]    = $user["role"];

// Login berhasil
balas(true, "Login successful!", [
    "id" => $user["id"],
    "name" => $user["name"],
    "email" => $user["email"],
    "role" => $user["role"]
]); 