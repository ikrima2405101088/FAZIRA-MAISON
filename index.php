<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAZIRA MAISON</title>
  <link rel="stylesheet" href="css/landing.css">
</head>
<body class="lp-body">

  <main class="lp-wrap">
    <p class="lp-eyebrow">Haute Couture &middot; Kebaya &middot; Gowns</p>
    <p class="lp-welcome">Welcome to</p>
    <h1 class="lp-title">FAZIRA MAISON</h1>

    <div class="lp-divider"><span></span><i></i><span></span></div>

    <p class="lp-tagline">Where elegance meets curation</p>

    <button type="button" id="btn-enter" class="lp-btn">Enter Store</button>

    <div id="account-choice" class="lp-choice lp-hide">
      <p class="lp-question">Do you have an account?</p>
      <div class="lp-choice-btns">
        <a href="auth.php?mode=login" class="lp-btn lp-btn-solid">Yes, Log In</a>
        <a href="auth.php?mode=register" class="lp-btn">No, Sign Up</a>
      </div>
    </div>
 </main>

  <script>
  const btnEnter = document.getElementById("btn-enter");
  const accountChoice = document.getElementById("account-choice");

  btnEnter.addEventListener("click", function () {
    // Kalau sudah login, langsung masuk ke toko
    if (localStorage.getItem("fmActiveUser")) {
      window.location.href = "home.php";
      return;
    }

    // Kalau belum, tampilkan pilihan akun
    btnEnter.classList.add("lp-hide");
    accountChoice.classList.remove("lp-hide");
  });
</script>
</body>
</html>

<?php
header("Content-Type: application/json");

echo json_encode([
    "app"    => "FAZIRA MAISON API",
    "status" => "running",
    "info"   => "Endpoint tersedia di folder backend/api/",
]);