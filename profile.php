<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/account.css">
  <link rel="stylesheet" href="css/admin-extra.css">
  <link rel="stylesheet" href="css/profile-extra.css">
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
    <h2>My Profile</h2>
    <section class="profile-card">
      <div class="avatar" id="avatar"></div>
      <div class="profile-main">
        <h3 id="p-name"></h3>
        <dl class="info-grid">
          <div><dt>Email</dt><dd id="p-email"></dd></div>
          <div><dt>Phone</dt><dd id="p-phone"></dd></div>
          <div><dt>Member Since</dt><dd id="p-joined"></dd></div>
          <div><dt>Total Orders</dt><dd id="p-orders"></dd></div>
          <div><dt>Total Spent</dt><dd id="p-spent"></dd></div>
        </dl>
        <a href="#settings" class="link-edit">Edit profile &amp; password</a>
      </div>
    </section>

    <h2>Order History</h2>
    <div class="table-wrap">
      <table class="tbl tbl-wide">
        <thead>
          <tr>
            <th>Order ID</th><th>Date</th><th>Items</th><th>Total</th>
            <th>Payment</th><th>Paid?</th><th>Status</th>
          </tr>
        </thead>
        <tbody id="order-body"></tbody>
      </table>
    </div>
    <p id="no-orders" class="pesan-kosong">You have no orders yet.</p>

    <section id="settings">
      <h2>Account Settings</h2>
      <div class="set-grid">

        <section class="set-card">
          <h3>Profile Details</h3>
          <form id="form-detail">
            <div class="form-grid">
              <label>Name
                <input type="text" id="set-name" maxlength="100" required>
              </label>
              <label>Email
                <input type="email" id="set-email" disabled>
              </label>
              <label>Phone Number
                <input type="tel" id="set-phone" placeholder="08xxxxxxxxxx" required>
              </label>
            </div>
            <p class="set-note">Your email is used to log in and cannot be changed here.</p>
            <p id="msg-detail" class="prod-msg"></p>
            <button type="submit" class="btn-admin">Save Changes</button>
          </form>
        </section>

        <section class="set-card">
          <h3>Change Password</h3>
          <form id="form-password">
            <div class="form-grid">
              <label>Current password
                <input type="password" id="pw-current" autocomplete="current-password" required>
              </label>
              <label>New password
                <input type="password" id="pw-new" minlength="6" autocomplete="new-password" required>
              </label>
              <label>Confirm new password
                <input type="password" id="pw-confirm" minlength="6" autocomplete="new-password" required>
              </label>
            </div>
            <label class="tampil-pw"><input type="checkbox" id="pw-show"> Show passwords</label>
            <p id="msg-password" class="prod-msg"></p>
            <button type="submit" class="btn-admin">Update Password</button>
          </form>
        </section>

      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2026 FAZIRA MAISON | Ikrima Zulfa Fahira - 2405101088 - 5E</p>
  </footer>

  <script src="js/common.js"></script>
  <script src="js/profile.js"></script>
  <script src="js/profile-settings.js"></script>
</body>
</html>