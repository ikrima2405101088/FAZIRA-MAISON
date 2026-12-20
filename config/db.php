<?php
// Pengaturan koneksi database PostgreSQL.
// File ini berisi sandi, JANGAN di-upload ke GitHub.

$DB_HOST = "localhost";
$DB_PORT = "5432";
$DB_NAME = "fazira_maison";
$DB_USER = "fazira_app";
$DB_PASS = "fazira123_";

// Ubah ke false saat web dikumpulkan, supaya pesan error tidak tampil ke pengunjung
$tampilkanError = true;

try {
    $pdo = new PDO(
        "pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit($tampilkanError ? "Database error: " . $e->getMessage() : "Database connection failed.");
}