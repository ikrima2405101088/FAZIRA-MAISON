const tabLogin = document.getElementById("tab-login");
const tabRegister = document.getElementById("tab-register");
const formLogin = document.getElementById("form-login");
const formRegister = document.getElementById("form-register");
const message = document.getElementById("message");

// Kalau sudah login, langsung ke toko
if (localStorage.getItem("fmActiveUser")) {
  window.location.href = "home.php";
}

function showMessage(text, success) {
  message.textContent = text;
  message.className = "lp-message " + (success ? "lp-success" : "lp-error");
}

function switchTab(tab) {
  message.textContent = "";
  message.className = "lp-message";

  if (tab === "login") {
    formLogin.classList.remove("lp-hide");
    formRegister.classList.add("lp-hide");
    tabLogin.classList.add("lp-active");
    tabRegister.classList.remove("lp-active");
  } else {
    formRegister.classList.remove("lp-hide");
    formLogin.classList.add("lp-hide");
    tabRegister.classList.add("lp-active");
    tabLogin.classList.remove("lp-active");
  }
}

tabLogin.addEventListener("click", function () {
  switchTab("login");
});
tabRegister.addEventListener("click", function () {
  switchTab("register");
});

// Buka tab sesuai pilihan di halaman Welcome (?mode=login / ?mode=register)
const mode = new URLSearchParams(window.location.search).get("mode");
switchTab(mode === "register" ? "register" : "login");

// Sign up (disimpan ke database lewat api/register.php)
formRegister.addEventListener("submit", function (e) {
  e.preventDefault();

  const data = {
    name: document.getElementById("reg-name").value.trim(),
    email: document.getElementById("reg-email").value.trim().toLowerCase(),
    phone: document.getElementById("reg-phone").value.trim(),
    password: document.getElementById("reg-password").value,
  };

  fetch("api/register.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data),
  })
    .then(function (res) {
      return res.json();
    })
    .then(function (hasil) {
      if (hasil.ok) {
        formRegister.reset();
        switchTab("login");
      }
      showMessage(hasil.message, hasil.ok);
    })
    .catch(function () {
      showMessage("Could not reach the server. Please try again.", false);
    });
});

// Log in (diperiksa ke database lewat api/login.php)
formLogin.addEventListener("submit", function (e) {
  e.preventDefault();

  const data = {
    email: document.getElementById("login-email").value.trim().toLowerCase(),
    password: document.getElementById("login-password").value,
  };

  fetch("api/login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data),
  })
    .then(function (res) {
      return res.json();
    })
    .then(function (hasil) {
      if (!hasil.ok) {
        showMessage(hasil.message, false);
        return;
      }

      // Data tampilan disimpan di browser (dipakai halaman lain untuk sementara)
      localStorage.setItem("fmActiveUser", hasil.user.name);
      localStorage.setItem("fmActiveEmail", hasil.user.email);
      localStorage.setItem("fmRole", hasil.user.role);
      window.location.href = "home.php";
    })
    .catch(function () {
      showMessage("Could not reach the server. Please try again.", false);
    });
});