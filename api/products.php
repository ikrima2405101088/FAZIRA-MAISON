<?php
require __DIR__ . "/../config/db.php";

header("Content-Type: application/json");

$sql = "SELECT p.id, p.name, p.description, p.fabric_note, p.price, p.old_price,
               p.stock, p.sizes, p.image, p.badge,
               c.slug AS category, c.name AS category_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = TRUE";

// Ubah teks ukuran "S,M,L" menjadi daftar
function rapikan($p)
{
    $p["sizes"] = array_map("trim", explode(",", $p["sizes"]));
    return $p;
}

// Detail satu produk: api/products.php?id=3
if (isset($_GET["id"])) {
    $stmt = $pdo->prepare($sql . " AND p.id = :id");
    $stmt->execute([":id" => (int) $_GET["id"]]);
    $produk = $stmt->fetch();

    if (!$produk) {
        http_response_code(404);
        exit(json_encode(["ok" => false, "message" => "Product not found."]));
    }

    $produk = rapikan($produk);

    // Foto tambahan untuk halaman detail
    $img = $pdo->prepare(
        "SELECT image FROM product_images WHERE product_id = :id ORDER BY sort_order, id"
    );
    $img->execute([":id" => $produk["id"]]);
    $produk["images"] = array_column($img->fetchAll(), "image");

    echo json_encode(["ok" => true, "product" => $produk]);
    exit;
}

// Daftar semua produk
$daftar = $pdo->query($sql . " ORDER BY p.id")->fetchAll();
echo json_encode(["ok" => true, "products" => array_map("rapikan", $daftar)]);