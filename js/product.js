const params = new URLSearchParams(window.location.search);
const productId = Number(params.get("id"));

const detailBox = document.getElementById("detail");
const terkaitWrap = document.getElementById("terkait-wrap");
const terkaitBox = document.getElementById("terkait");
const toast = document.getElementById("toast");

let produk = null;
let ukuranDipilih = "";
let jumlah = 1;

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

function tidakDitemukan() {
  document.getElementById("remah-nama").textContent = "Not found";
  detailBox.innerHTML =
    '<p class="pesan-kosong" style="display:block">This product could not be found. ' +
    '<a href="home.php#produk">Back to shop</a></p>';
}

// ===== Tampilan halaman =====
function labelStok(p) {
  if (p.stock <= 0) {
    return '<p class="stok habis">Sold out</p>';
  }
  if (p.stock <= 5) {
    return '<p class="stok menipis">Only ' + p.stock + " left</p>";
  }
  return '<p class="stok ok">In stock (' + p.stock + " available)</p>";
}

function tampilkan(p) {
  document.title = p.name + " - FAZIRA MAISON";
  document.getElementById("remah-nama").textContent = p.name;

  // Foto utama + foto tambahan (tanpa duplikat)
  const foto = [p.image].concat(p.images || []).filter(function (f, i, arr) {
    return f && arr.indexOf(f) === i;
  });

  const lencana = p.badge
    ? '<span class="lencana lb-' + p.badge.toLowerCase().replace(/\s+/g, "-") + '">' + esc(p.badge) + "</span>"
    : "";
  const diskon =
    p.old_price && p.old_price > p.price
      ? '<span class="diskon">-' + Math.round((1 - p.price / p.old_price) * 100) + "%</span>"
      : "";
  const hargaLama = p.old_price ? '<span class="harga-lama">' + formatRupiah(p.old_price) + "</span>" : "";

  const thumbs =
    foto.length > 1
      ? '<div class="galeri-thumb">' +
        foto
          .map(function (f, i) {
            return '<img src="images/' + esc(f) + '" alt="" data-foto="' + esc(f) + '"' + (i === 0 ? ' class="aktif"' : "") + ">";
          })
          .join("") +
        "</div>"
      : "";

  const ukuranHtml = p.sizes
    .map(function (u, i) {
      return '<button type="button" class="ukuran-btn' + (i === 0 ? " aktif" : "") + '" data-ukuran="' + esc(u) + '">' + esc(u) + "</button>";
    })
    .join("");

  const habis = p.stock <= 0;

  detailBox.innerHTML = `
    <div class="galeri">
      <div class="galeri-utama">
        ${lencana}
        <img id="foto-utama" src="images/${esc(foto[0] || "")}" alt="${esc(p.name)}">
      </div>
      ${thumbs}
    </div>

    <div class="info-produk">
      <p class="kat-label">${esc(p.category_name)}</p>
      <h1>${esc(p.name)}</h1>
      <p class="harga-detail">${formatRupiah(p.price)} ${hargaLama} ${diskon}</p>
      ${labelStok(p)}

      <p class="deskripsi">${esc(p.description || "")}</p>
      <p class="catatan-kain">${esc(p.fabric_note || "")}</p>

      <span class="label-opsi">Size</span>
      <div class="ukuran-list">${ukuranHtml}</div>
      <p id="catatan-custom" class="catatan-custom sembunyi">
        Custom size is made to order. Please send your measurements via WhatsApp after placing your order.
      </p>

      <span class="label-opsi">Quantity</span>
      <div class="beli-baris">
        <div class="qty-box">
          <button type="button" id="kurang">-</button>
          <span id="jumlah">1</span>
          <button type="button" id="tambah">+</button>
        </div>
        <button type="button" id="btn-tambah" class="btn-beli"${habis ? " disabled" : ""}>
          ${habis ? "Sold Out" : "Add to Cart"}
        </button>
      </div>
    </div>
  `;
}

// ===== Interaksi =====
function atur() {
  document.getElementById("jumlah").textContent = jumlah;
  document.getElementById("catatan-custom").classList.toggle("sembunyi", ukuranDipilih !== "Custom");
}

function tambahKeranjang() {
  const tombol = document.getElementById("btn-tambah");
  tombol.disabled = true;

  panggilKeranjang({
    action: "add",
    product_id: produk.id,
    size: ukuranDipilih,
    qty: jumlah,
  })
    .then(function (hasil) {
      tombol.disabled = produk.stock <= 0;
      showToast(hasil.ok ? "Added to cart! Open Cart to checkout." : hasil.message);
    })
    .catch(function () {
      tombol.disabled = false;
      showToast("Could not reach the server. Please try again.");
    });
}

detailBox.addEventListener("click", function (e) {
  const t = e.target;

  if (t.dataset.foto) {
    document.getElementById("foto-utama").src = "images/" + t.dataset.foto;
    detailBox.querySelectorAll(".galeri-thumb img").forEach(function (img) {
      img.classList.toggle("aktif", img === t);
    });
  } else if (t.classList.contains("ukuran-btn")) {
    ukuranDipilih = t.dataset.ukuran;
    detailBox.querySelectorAll(".ukuran-btn").forEach(function (b) {
      b.classList.toggle("aktif", b === t);
    });
    atur();
  } else if (t.id === "tambah") {
    jumlah = Math.min(jumlah + 1, Math.max(1, Math.min(produk.stock, 20)));
    atur();
  } else if (t.id === "kurang") {
    jumlah = Math.max(1, jumlah - 1);
    atur();
  } else if (t.id === "btn-tambah" && !t.disabled) {
    tambahKeranjang();
  }
});

// ===== Produk terkait (kategori yang sama) =====
function muatTerkait(p) {
  fetch("api/products.php")
    .then(function (res) {
      return res.json();
    })
    .then(function (hasil) {
      const lain = (hasil.products || [])
        .filter(function (x) {
          return x.category === p.category && x.id !== p.id;
        })
        .slice(0, 4);

      if (lain.length === 0) {
        return;
      }

      terkaitBox.innerHTML = lain
        .map(function (x) {
          return (
            '<a class="mini-kartu" href="product.php?id=' + x.id + '">' +
            '<img src="images/' + esc(x.image) + '" alt="' + esc(x.name) + '">' +
            "<span>" + esc(x.name) + "</span>" +
            "<b>" + formatRupiah(x.price) + "</b>" +
            "</a>"
          );
        })
        .join("");
      terkaitWrap.classList.remove("sembunyi");
    })
    .catch(function () {});
}

// ===== Ambil produk dari database =====
if (!productId) {
  tidakDitemukan();
} else {
  fetch("api/products.php?id=" + productId)
    .then(function (res) {
      return res.json();
    })
    .then(function (hasil) {
      if (!hasil.ok) {
        tidakDitemukan();
        return;
      }
      produk = hasil.product;
      ukuranDipilih = produk.sizes[0];
      tampilkan(produk);
      atur();
      muatTerkait(produk);
    })
    .catch(tidakDitemukan);
}