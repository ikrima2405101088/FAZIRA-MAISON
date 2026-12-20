<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account - FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/landing.css">
</head>
<body class="lp-body">

  <main class="lp-card">
    <h1 class="lp-card-title">FAZIRA MAISON</h1>
    <p class="lp-card-sub">Log in or create an account to continue</p>

    <div class="lp-tabs">
      <button type="button" class="lp-tab lp-active" id="tab-login">Log In</button>
      <button type="button" class="lp-tab" id="tab-register">Sign Up</button>
    </div>

    <p id="message" class="lp-message"></p>

    <form id="form-login" class="lp-form">
      <label for="login-email">Email</label>
      <input type="email" id="login-email" placeholder="example@email.com" required>

      <label for="login-password">Password</label>
      <input type="password" id="login-password" placeholder="Enter your password" required>

      <button type="submit" class="lp-submit">Log In</button>
    </form>

    <form id="form-register" class="lp-form lp-hide">
      <label for="reg-name">Name</label>
      <input type="text" id="reg-name" placeholder="Full name" required>

      <label for="reg-email">Email</label>
      <input type="email" id="reg-email" placeholder="example@email.com" required>

      <label for="reg-phone">Phone Number</label>
      <input type="tel" id="reg-phone" placeholder="08xxxxxxxxxx" required>

      <label for="reg-password">Password</label>
      <input type="password" id="reg-password" placeholder="At least 6 characters" required>

      <button type="submit" class="lp-submit">Sign Up</button>
    </form>

    <a href="index.php" class="lp-back">&larr; Back to Welcome</a>
  </main>

  <script src="js/auth.js"></script>
</body>
</html>