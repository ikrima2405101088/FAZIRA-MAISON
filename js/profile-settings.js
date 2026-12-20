const formDetail = document.getElementById("form-detail");
const formPassword = document.getElementById("form-password");
const msgDetail = document.getElementById("msg-detail");
const msgPassword = document.getElementById("msg-password");

function tampilPesan(el, teks, sukses) {
  el.textContent = teks;
  el.style.color = sukses ? "var(--emerald)" : "#c62828";
}

// Kirim perubahan ke server
function kirimUbah(data) {
  return fetch("api/profile_update.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data),
  }).then(function (res) {
    if (res.status === 401) {
      // Sesi di server tidak ada: kembali ke awal
      localStorage.removeItem("fmActiveUser");
      localStorage.removeItem("fmActiveEmail");
      localStorage.removeItem("fmRole");
      window.location.href = "index.php";
      throw new Error("Not logged in");
    }
    return res.json();
  });
}

// Isi formulir dengan data akun saat ini
fetch("api/profile.php")
  .then(function (res) {
    return res.json();
  })
  .then(function (hasil) {
    if (!hasil.ok) {
      return;
    }
    document.getElementById("set-name").value = hasil.user.name;
    document.getElementById("set-email").value = hasil.user.email;
    document.getElementById("set-phone").value = hasil.user.phone;
  })
  .catch(function () {});

// ===== Ubah nama dan nomor HP =====
formDetail.addEventListener("submit", function (e) {
  e.preventDefault();

  const tombol = formDetail.querySelector('button[type="submit"]');
  tombol.disabled = true;
  tampilPesan(msgDetail, "Saving...", true);

  kirimUbah({
    action: "update",
    name: document.getElementById("set-name").value.trim(),
    phone: document.getElementById("set-phone").value.trim(),
  })
    .then(function (hasil) {
      tombol.disabled = false;

      if (!hasil.ok) {
        tampilPesan(msgDetail, hasil.message, false);
        return;
      }

      // Perbarui tampilan kartu profil dan data di browser
      localStorage.setItem("fmActiveUser", hasil.user.name);
      document.getElementById("p-name").textContent = hasil.user.name;
      document.getElementById("p-phone").textContent = hasil.user.phone;
      document.getElementById("avatar").textContent = hasil.user.name.charAt(0).toUpperCase();
      tampilPesan(msgDetail, "Profile updated.", true);
    })
    .catch(function () {
      tombol.disabled = false;
      tampilPesan(msgDetail, "Could not reach the server. Please try again.", false);
    });
});

// ===== Ganti kata sandi =====
formPassword.addEventListener("submit", function (e) {
  e.preventDefault();

  const lama = document.getElementById("pw-current").value;
  const baru = document.getElementById("pw-new").value;
  const konfirmasi = document.getElementById("pw-confirm").value;

  if (baru !== konfirmasi) {
    tampilPesan(msgPassword, "The new passwords do not match.", false);
    return;
  }

  const tombol = formPassword.querySelector('button[type="submit"]');
  tombol.disabled = true;
  tampilPesan(msgPassword, "Saving...", true);

  kirimUbah({ action: "password", current: lama, password: baru })
    .then(function (hasil) {
      tombol.disabled = false;

      if (!hasil.ok) {
        tampilPesan(msgPassword, hasil.message, false);
        return;
      }

      formPassword.reset();
      tampilPesan(msgPassword, "Password updated. Use it the next time you log in.", true);
    })
    .catch(function () {
      tombol.disabled = false;
      tampilPesan(msgPassword, "Could not reach the server. Please try again.", false);
    });
});

// Tampilkan atau sembunyikan kata sandi yang diketik
document.getElementById("pw-show").addEventListener("change", function (e) {
  ["pw-current", "pw-new", "pw-confirm"].forEach(function (id) {
    document.getElementById(id).type = e.target.checked ? "text" : "password";
  });
});