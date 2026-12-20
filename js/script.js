const produkList = document.getElementById("produk-list");
const inputCari = document.getElementById("cari");
const tombolCari = document.getElementById("tombol-cari");
const tombolKategori = document.querySelectorAll(".btn-kategori");
const pesanKosong = document.getElementById("pesan-kosong");
const toast = document.getElementById("toast");

let PRODUCTS = [];
let kategoriAktif = "semua";

// ===== Membuat satu kartu produk =====
function buatKartu(p) {
  const lencana = p.badge
    ? '<span class="lencana lb-' + p.badge.toLowerCase().replace(/\s+/g, "-") + '">' + esc(p.badge) + "</span>"
    : "";
  const hargaLama = p.old_price
    ? '<span class="harga-lama">' + formatRupiah(p.old_price) + "</span>"
    : "";
  const opsi = p.sizes
    .map(function (u) {
      return "<option>" + esc(u) + "</option>";
    })
    .join("");
  const tombol =
    p.stock > 0
      ? '<button type="button" class="btn-order">Add to Cart</button>'
      : '<button type="button" class="btn-order" disabled>Sold Out</button>';

  return (
    '<article class="kartu" data-id="' + p.id + '" data-kategori="' + esc(p.category) + '">' +
      '<div class="foto">' + lencana +
        '<a href="product.php?id=' + p.id + '"><img class="gambar" src="images/' + esc(p.image) + '" alt="' + esc(p.name) + '"></a>' +
      "</div>" +
      '<p class="kat-label">' + esc(p.category_name) + "</p>" +
      '<h3><a href="product.php?id=' + p.id + '">' + esc(p.name) + "</a></h3>" +
      '<p class="harga">' + formatRupiah(p.price) + hargaLama + "</p>" +
      '<p class="info">' + esc(p.fabric_note || "") + "</p>" +
      '<div class="order-row">' +
        '<select class="pilih-ukuran">' + opsi + "</select>" +
        tombol +
      "</div>" +
    "</article>"
  );
}

// ===== Filter dan pencarian =====
function tampilkanProduk() {
  const kataKunci = inputCari.value.toLowerCase().trim();
  let jumlahTampil = 0;

  document.querySelectorAll(".kartu").forEach(function (kartu) {
    const nama = kartu.querySelector("h3").textContent.toLowerCase();
    const cocokKategori =
      kategoriAktif === "semua" || kartu.dataset.kategori === kategoriAktif;
    const cocokNama = nama.includes(kataKunci);

    if (cocokKategori && cocokNama) {
      kartu.classList.remove("sembunyi");
      jumlahTampil++;
    } else {
      kartu.classList.add("sembunyi");
    }
  });

  pesanKosong.style.display = jumlahTampil === 0 ? "block" : "none";
}

tombolKategori.forEach(function (tombol) {
  tombol.addEventListener("click", function () {
    tombolKategori.forEach(function (t) {
      t.classList.remove("aktif");
    });
    tombol.classList.add("aktif");

    kategoriAktif = tombol.dataset.kategori;
    tampilkanProduk();
  });
});

tombolCari.addEventListener("click", tampilkanProduk);
inputCari.addEventListener("input", tampilkanProduk);

// ===== Notifikasi =====
let toastTimer;

function showToast(teks) {
  toast.textContent = teks;
  toast.classList.add("tampil");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(function () {
    toast.classList.remove("tampil");
  }, 2800);
}

// ===== Add to Cart (disimpan ke database) =====
produkList.addEventListener("click", function (e) {
  if (!e.target.classList.contains("btn-order") || e.target.disabled) {
    return;
  }

  const tombol = e.target;
  const kartu = tombol.closest(".kartu");
  const ukuran = kartu.querySelector(".pilih-ukuran").value;

  tombol.disabled = true;

  panggilKeranjang({
    action: "add",
    product_id: Number(kartu.dataset.id),
    size: ukuran,
    qty: 1,
  })
    .then(function (hasil) {
      tombol.disabled = false;
      showToast(hasil.ok ? "Added to cart! Open Cart to checkout." : hasil.message);
    })
    .catch(function () {
      tombol.disabled = false;
      showToast("Could not reach the server. Please try again.");
    });
});

// ===== Ambil produk dari database =====
fetch("api/products.php")
  .then(function (res) {
    return res.json();
  })
  .then(function (hasil) {
    PRODUCTS = hasil.products || [];
    produkList.innerHTML = PRODUCTS.map(buatKartu).join("");
    tampilkanProduk();
  })
  .catch(function () {
    produkList.innerHTML =
      '<p class="pesan-kosong" style="display:block">Could not load products. Please try again.</p>';
  });