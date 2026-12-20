<?php
require __DIR__ . "/../config/db.php";

header("Content-Type: application/json");

function balas($ok, $pesan, $kode = 200)
{
    http_response_code($kode);
    echo json_encode(["ok" => $ok, "message" => $pesan]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    balas(false, "Method not allowed.", 405);
}

$data = json_decode(file_get_contents("php://input"), true) ?? [];

$name     = trim($data["name"] ?? "");
$email    = strtolower(trim($data["email"] ?? ""));
$phone    = trim($data["phone"] ?? "");
$password = $data["password"] ?? "";

// Validasi
if ($name === "") {
    balas(false, "Please enter your name.", 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    balas(false, "Please enter a valid email.", 422);
}
if (!preg_match('/^[0-9]{10,13}$/', $phone)) {
    balas(false, "Phone number must be 10-13 digits.", 422);
}
if (strlen($password) < 6) {
    balas(false, "Password must be at least 6 characters.", 422);
}

// Email harus belum terdaftar
$cek = $pdo->prepare("SELECT 1 FROM users WHERE email = :email");
$cek->execute([":email" => $email]);
if ($cek->fetch()) {
    balas(false, "This email is already registered. Please log in.", 409);
}

// Simpan akun (sandi disimpan sebagai hash, role otomatis 'customer')
$simpan = $pdo->prepare(
    "INSERT INTO users (name, email, phone, password_hash)
     VALUES (:name, :email, :phone, :hash)"
);
$simpan->execute([
    ":name"  => $name,
    ":email" => $email,
    ":phone" => $phone,
    ":hash"  => password_hash($password, PASSWORD_DEFAULT),
]);

balas(true, "Registration successful! Please log in.", 201);    