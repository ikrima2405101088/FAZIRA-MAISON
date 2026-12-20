// Dipakai di semua halaman setelah login (home, profile, admin, cart, product)

// Halaman hanya bisa dibuka setelah login
if (!localStorage.getItem("fmActiveUser") || !localStorage.getItem("fmActiveEmail")) {
  localStorage.removeItem("fmActiveUser");
  localStorage.removeItem("fmActiveEmail");
  localStorage.removeItem("fmRole");
  window.location.href = "index.php";
}

const currentName = localStorage.getItem("fmActiveUser");
const currentEmail = localStorage.getItem("fmActiveEmail");
const currentRole = localStorage.getItem("fmRole") || "user";

// Menu Admin hanya tampil untuk admin
const navAdmin = document.getElementById("nav-admin");
if (navAdmin && currentRole === "admin") {
  navAdmin.classList.remove("sembunyi");
}

// Tombol Logout (menutup sesi di server, lalu membersihkan data di browser)
const btnLogout = document.getElementById("logout");
if (btnLogout) {
  btnLogout.addEventListener("click", function (e) {
    e.preventDefault();

    function selesai() {
      localStorage.removeItem("fmActiveUser");
      localStorage.removeItem("fmActiveEmail");
      localStorage.removeItem("fmRole");
      window.location.href = "index.php";
    }

    fetch("api/logout.php", { method: "POST" }).then(selesai).catch(selesai);
  });
}

// ===== Fungsi bantu =====
function formatRupiah(angka) {
  return "Rp " + Number(angka).toLocaleString("id-ID");
}

function formatDate(iso) {
  return new Date(iso).toLocaleDateString("en-GB", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });
}

// Mengamankan teks buatan pengguna sebelum dimasukkan ke HTML
function esc(teks) {
  const el = document.createElement("div");
  el.textContent = teks;
  return el.innerHTML;
}

// ===== Keranjang (disimpan di database lewat api/cart.php) =====
function tampilkanJumlahKeranjang(jumlah) {
  const el = document.getElementById("cart-count");
  if (!el) {
    return;
  }
  el.textContent = jumlah;
  el.classList.toggle("sembunyi", jumlah === 0);
}

// Tanpa data: membaca keranjang. Dengan data: menjalankan aksi (add, qty, select, remove, ...)
function panggilKeranjang(data) {
  const opsi = data
    ? {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
      }
    : {};

  return fetch("api/cart.php", opsi)
    .then(function (res) {
      if (res.status === 401) {
        // Sesi di server habis: kembali ke awal
        localStorage.removeItem("fmActiveUser");
        localStorage.removeItem("fmActiveEmail");
        localStorage.removeItem("fmRole");
        window.location.href = "index.php";
        throw new Error("Not logged in");
      }
      return res.json();
    })
    .then(function (hasil) {
      if (hasil.ok) {
        tampilkanJumlahKeranjang(hasil.count);
      }
      return hasil;
    });
}

// Menu Cart otomatis ditambahkan ke navbar semua halaman
const navMenu = document.querySelector(".navbar nav");
if (navMenu) {
  const linkCart = document.createElement("a");
  linkCart.href = "cart.php";
  linkCart.className = "nav-cart";
  linkCart.innerHTML = 'Cart <span id="cart-count" class="cart-count sembunyi">0</span>';
  navMenu.insertBefore(linkCart, navMenu.querySelector('a[href="profile.php"]'));

  // Angka di menu Cart diambil dari database
  panggilKeranjang().catch(function () {});
}