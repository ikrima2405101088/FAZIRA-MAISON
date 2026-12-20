<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/account.css">
  <link rel="stylesheet" href="css/admin-extra.css">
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
    <h2>Admin Dashboard</h2>
    <section class="stats">
      <div class="stat"><b id="s-users">0</b><span>Customers</span></div>
      <div class="stat"><b id="s-orders">0</b><span>Orders</span></div>
      <div class="stat"><b id="s-revenue">Rp 0</b><span>Revenue</span></div>
      <div class="stat"><b id="s-pending">0</b><span>New Orders</span></div>
    </section>

    <h2>Orders</h2>
    <div class="table-wrap">
      <table class="tbl tbl-wide">
        <thead>
          <tr>
            <th>Order ID</th><th>Date</th><th>Customer</th><th>Items</th>
            <th>Total</th><th>Payment</th><th>Paid?</th><th>Status</th>
          </tr>
        </thead>
        <tbody id="order-body"></tbody>
      </table>
    </div>
    <p id="no-orders" class="pesan-kosong">No orders yet.</p>

    <h2>Products</h2>
    <div class="prod-toolbar">
      <button type="button" id="btn-add-product" class="btn-admin">+ Add Product</button>
    </div>
    <p id="prod-note" class="prod-note"></p>

    <section id="prod-form-wrap" class="prod-form-wrap sembunyi">
      <h3 id="prod-form-title">Add Product</h3>
      <form id="prod-form" enctype="multipart/form-data">
        <input type="hidden" name="id" id="f-id">

        <div class="form-grid">
          <label>Name
            <input type="text" name="name" id="f-name" maxlength="150" required>
          </label>
          <label>Category
            <select name="category_id" id="f-category" required></select>
          </label>
          <label>Price (Rp)
            <input type="number" name="price" id="f-price" min="0" required>
          </label>
          <label>Old price (Rp, optional)
            <input type="number" name="old_price" id="f-old" min="0">
          </label>
          <label>Stock
            <input type="number" name="stock" id="f-stock" min="0" required>
          </label>
          <label>Label
            <select name="badge" id="f-badge">
              <option value="">None</option>
              <option>New</option>
              <option>Sale</option>
              <option>Pre-Order</option>
              <option>Best Seller</option>
            </select>
          </label>
          <label class="lebar">Fabric note
            <input type="text" name="fabric_note" id="f-fabric" maxlength="200" placeholder="e.g. Satin fabric | Ready stock">
          </label>
          <label class="lebar">Description
            <textarea name="description" id="f-desc" rows="4" maxlength="2000"></textarea>
          </label>

          <div class="lebar">
            <span class="lbl">Sizes</span>
            <div class="cek-ukuran">
              <label><input type="checkbox" name="sizes[]" value="S"> S</label>
              <label><input type="checkbox" name="sizes[]" value="M"> M</label>
              <label><input type="checkbox" name="sizes[]" value="L"> L</label>
              <label><input type="checkbox" name="sizes[]" value="XL"> XL</label>
              <label><input type="checkbox" name="sizes[]" value="Custom"> Custom</label>
              <label><input type="checkbox" name="sizes[]" value="One Size"> One Size</label>
            </div>
          </div>

          <div class="lebar">
            <span class="lbl">Photo (JPG, PNG, or WEBP, max 3 MB)</span>
            <input type="file" name="image" id="f-image" accept="image/jpeg,image/png,image/webp">
            <img id="f-preview" class="preview sembunyi" alt="">
          </div>
        </div>

        <p id="prod-msg" class="prod-msg"></p>
        <div class="form-aksi">
          <button type="submit" class="btn-admin">Save Product</button>
          <button type="button" id="btn-cancel-product" class="btn-batal">Cancel</button>
        </div>
      </form>
    </section>

    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>Photo</th><th>Product</th><th>Price</th><th>Stock</th>
            <th>Sizes</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody id="prod-body"></tbody>
      </table>
    </div>
    <p id="no-products" class="pesan-kosong">No products yet.</p>

    <h2>Customers</h2>
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Orders</th>
          </tr>
        </thead>
        <tbody id="user-body"></tbody>
      </table>
    </div>
    <p id="no-users" class="pesan-kosong">No customers yet.</p>
  </main>

  <footer>
    <p>&copy; 2026 FAZIRA MAISON | Ikrima Zulfa Fahira - 2405101088 - 5E</p>
  </footer>

  <script src="js/common.js"></script>
  <script src="js/admin.js"></script>
  <script src="js/admin-products.js"></script>
</body>
</html>