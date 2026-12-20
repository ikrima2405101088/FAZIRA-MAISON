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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    balas(false, "Method not allowed.", 405);
}
if (!isset($_SESSION["user_id"])) {
    balas(false, "Please log in.", 401);
}

$uid  = (int) $_SESSION["user_id"];
$data = json_decode(file_get_contents("php://input"), true) ?? [];
$aksi = $data["action"] ?? "";

try {
    // ===== Ubah nama dan nomor HP =====
    if ($aksi === "update") {
        $nama = trim($data["name"] ?? "");
        $hp   = trim($data["phone"] ?? "");

        if ($nama === "" || mb_strlen($nama) > 100) {
            balas(false, "Please enter your name (max 100 characters).", 422);
        }
        if (!preg_match('/^[0-9]{10,13}$/', $hp)) {
            balas(false, "Phone number must be 10-13 digits.", 422);
        }

        $stmt = $pdo->prepare("UPDATE users SET name = :nama, phone = :hp WHERE id = :id");
        $stmt->execute([":nama" => $nama, ":hp" => $hp, ":id" => $uid]);

        balas(true, "Profile updated.", 200, ["user" => ["name" => $nama, "phone" => $hp]]);
    }

    // ===== Ganti kata sandi =====
    if ($aksi === "password") {
        $lama = $data["current"] ?? "";
        $baru = $data["password"] ?? "";

        if (strlen($baru) < 6) {
            balas(false, "The new password must be at least 6 characters.", 422);
        }
        if (strlen($baru) > 72) {
            balas(false, "The new password must be 72 characters or fewer.", 422);
        }

        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = :id");
        $stmt->execute([":id" => $uid]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($lama, $hash)) {
            balas(false, "Your current password is incorrect.", 422);
        }
        if ($baru === $lama) {
            balas(false, "The new password must be different from the current one.", 422);
        }

        $pdo->prepare("UPDATE users SET password_hash = :hash WHERE id = :id")
            ->execute([":hash" => password_hash($baru, PASSWORD_DEFAULT), ":id" => $uid]);

        session_regenerate_id(true);
        balas(true, "Password updated.");
    }

    balas(false, "Unknown action.", 422);
} catch (PDOException $e) {
    balas(false, $tampilkanError ? "Database error: " . $e->getMessage() : "Could not save your changes.", 500);
}