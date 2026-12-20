<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart - FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/account.css">
  <link rel="stylesheet" href="css/cart.css">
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
    <h2>Shopping Cart</h2>

    <div class="cart-layout">
      <section class="cart-list">
        <div class="cart-head">
          <label class="cek"><input type="checkbox" id="select-all"> Select All</label>
          <button type="button" id="clear-selected" class="link-btn">Delete Selected</button>
        </div>
        <div id="cart-items"></div>
        <p id="cart-empty" class="pesan-kosong">Your cart is empty. <a href="home.html#produk">Start shopping</a></p>
      </section>

            <aside class="cart-summary">
        <h3>Order Summary</h3>
        <div class="sum-row"><span>Selected items</span><b id="sum-count">0</b></div>
        <div class="sum-row"><span>Subtotal</span><b id="sum-subtotal">Rp 0</b></div>
        <div class="sum-row"><span>Shipping</span><b id="sum-shipping">-</b></div>
        <div class="sum-row total"><span>Total</span><b id="sum-total">Rp 0</b></div>

        <label for="address">Shipping address</label>
        <textarea id="address" rows="3" placeholder="Full name, address, phone number"></textarea>

        <h4 class="pay-title">Payment Method</h4>

        <label class="pay-option" id="opt-cod">
          <input type="radio" name="payment" value="cod">
          <span><b>Cash on Delivery (COD)</b><small>Pay in cash when your order arrives</small></span>
        </label>

        <label class="pay-option">
          <input type="radio" name="payment" value="bank">
          <span><b>Bank Transfer</b><small>BCA, BRI, BNI, or Mandiri</small></span>
        </label>

        <div id="bank-box" class="sembunyi">
          <div class="bank-list">
            <label class="bank-opt"><input type="radio" name="bank" value="BCA"><span>BCA</span></label>
            <label class="bank-opt"><input type="radio" name="bank" value="BRI"><span>BRI</span></label>
            <label class="bank-opt"><input type="radio" name="bank" value="BNI"><span>BNI</span></label>
            <label class="bank-opt"><input type="radio" name="bank" value="Mandiri"><span>Mandiri</span></label>
          </div>
        </div>

        <label class="pay-option">
          <input type="radio" name="payment" value="dana">
          <span><b>DANA</b><small>Pay with your DANA e-wallet</small></span>
        </label>

        <div id="pay-info" class="pay-info sembunyi"></div>

        <p id="cart-message" class="cart-message"></p>
        <button type="button" id="btn-checkout" class="btn-wa">Place Order via WhatsApp</button>
      </aside>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 FAZIRA MAISON | Ikrima Zulfa Fahira - 2405101088 - 5E</p>
  </footer>

  <script src="js/common.js"></script>
  <script src="js/cart.js"></script>
</body>
</html>