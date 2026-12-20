<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="topbar">Free shipping for orders over Rp 1.000.000 &nbsp;|&nbsp; Custom size available through Pre-Order</div>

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

  <section class="banner">
    <span class="eyebrow">New Collection 2026</span>
    <h2>Elegant Fashion, Made Your Way</h2>
    <p>Gowns, scarves, batik, and kebaya. Custom size and color available through Pre-Order.</p>
    <div class="search-box">
      <input type="text" id="cari" placeholder="Search outfits...">
      <button id="tombol-cari">Search</button>
    </div>
  </section>

  <section class="fitur">
    <div class="fitur-item">
      <div class="fitur-ikon">&#10022;</div>
      <div><b>Free Shipping</b><span>On orders over Rp 1.000.000</span></div>
    </div>
    <div class="fitur-item">
      <div class="fitur-ikon">&#10022;</div>
      <div><b>Custom Size</b><span>Made to fit you perfectly</span></div>
    </div>
    <div class="fitur-item">
      <div class="fitur-ikon">&#10022;</div>
      <div><b>Quality Fabric</b><span>Carefully selected materials</span></div>
    </div>
    <div class="fitur-item">
      <div class="fitur-ikon">&#10022;</div>
      <div><b>Easy Exchange</b><span>Within 7 days of delivery</span></div>
    </div>
  </section>

  <section id="kategori" class="kategori">
    <h2>Shop by Category</h2>
    <div class="kategori-list">
      <button class="btn-kategori aktif" data-kategori="semua">All</button>
      <button class="btn-kategori" data-kategori="gaun">Gowns</button>
      <button class="btn-kategori" data-kategori="scarf">Scarves</button>
      <button class="btn-kategori" data-kategori="batik">Batik</button>
      <button class="btn-kategori" data-kategori="kebaya">Kebaya</button>
    </div>
  </section>

  <section id="produk" class="produk">
    <h2>Our Collection</h2>
    <div class="produk-list" id="produk-list"></div>
    <p id="pesan-kosong" class="pesan-kosong">No products found.</p>
  </section>

  <footer>
    <div class="footer-grid">
      <div>
        <h4>FAZIRA MAISON</h4>
        <p>Elegant gowns, scarves, batik, and kebaya, made to fit you.</p>
      </div>
      <div>
        <h4>Shop</h4>
        <a href="home.php#produk">All Products</a>
        <a href="home.php#kategori">Categories</a>
      </div>
      <div>
        <h4>Account</h4>
        <a href="profile.php">My Profile</a>
        <a href="profile.php">Order History</a>
      </div>
      <div>
        <h4>Contact</h4>
        <p>hello@fazira-maison.com</p>
        <p>Mon - Sat, 09.00 - 17.00</p>
      </div>
    </div>
    <p class="footer-bottom">&copy; 2026 FAZIRA MAISON | Ikrima Zulfa Fahira - 2405101088 - 5E</p>
  </footer>

  <div id="toast" class="toast"></div>

  <script src="js/common.js"></script>
  <script src="js/script.js"></script>
</body>
</html>