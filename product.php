<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product - FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/account.css">
  <link rel="stylesheet" href="css/product.css">
</head>
<body>

  <header class="navbar">
    <h1 class="logo">FAZIRA MAISON</h1>
    <nav>
      <a href="home.php">Home</a>
      <a href="home.php#kategori">Categories</a>
      <a href="home.php#produk">Products</a>
      <a href="profile.php">Profile</a>
      <a href="admin.php" id="nav-admin" class="sembunyi">Admin</a>
      <a href="#" id="logout">Logout</a>
    </nav>
  </header>

  <main class="page">
    <p class="remah">
      <a href="home.php">Home</a> / <a href="home.php#produk">Shop</a> / <span id="remah-nama">...</span>
    </p>

    <div id="detail" class="detail">
      <p class="pesan-kosong" style="display:block">Loading...</p>
    </div>

    <section id="terkait-wrap" class="sembunyi">
      <h2>You May Also Like</h2>
      <div id="terkait" class="terkait-list"></div>
    </section>
  </main>

  <footer>
    <p>&copy; 2026 FAZIRA MAISON | Ikrima Zulfa Fahira - 2405101088 - 5E</p>
  </footer>

  <div id="toast" class="toast"></div>

  <script src="js/common.js"></script>
  <script src="js/product.js"></script>
</body>
</html>