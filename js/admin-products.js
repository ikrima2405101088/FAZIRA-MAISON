// Kelola produk. Penjagaan sebenarnya ada di server (api/admin_products.php hanya melayani admin).
const prodBody = document.getElementById("prod-body");
const noProducts = document.getElementById("no-products");
const prodNote = document.getElementById("prod-note");
const formWrap = document.getElementById("prod-form-wrap");
const prodForm = document.getElementById("prod-form");
const formTitle = document.getElementById("prod-form-title");
const prodMsg = document.getElementById("prod-msg");
const inputFoto = document.getElementById("f-image");
const previewFoto = document.getElementById("f-preview");

let daftarProduk = [];

function catat(teks, sukses) {
  prodNote.textContent = teks;
  prodNote.style.color = sukses ? "var(--emerald)" : "#c62828";
}

// Yang bukan admin dikembalikan ke Home
function cekAksesProduk(res) {
  if (res.status === 401 || res.status === 403) {
    window.location.href = "home.php";
    throw new Error("Not an admin");
  }
  return res.json();
}

function renderProduk() {
  prodBody.innerHTML = daftarProduk
    .map(function (p) {
      const aktif = p.is_active;
      return (
        '<tr class="' + (aktif ? "" : "baris-nonaktif") + '">' +
        '<td><img class="thumb" src="images/' + esc(p.image || "") + '" alt=""></td>' +
        "<td>" + esc(p.name) + '<span class="sub">' + esc(p.category_name) + "</span></td>" +
        "<td>" + formatRupiah(p.price) +
          (p.old_price ? '<span class="sub"><s>' + formatRupiah(p.old_price) + "</s></span>" : "") + "</td>" +
        '<td class="' + (p.stock <= 5 ? "stok-rendah" : "") + '">' + p.stock + "</td>" +
        "<td>" + esc(p.sizes) + "</td>" +
        '<td><span class="badge ' + (aktif ? "pay-paid" : "st-cancelled") + '">' + (aktif ? "Visible" : "Hidden") + "</span></td>" +
        '<td class="aksi">' +
          '<button type="button" class="btn-kecil" data-aksi="edit" data-id="' + p.id + '">Edit</button>' +
          '<button type="button" class="btn-kecil" data-aksi="toggle" data-id="' + p.id + '">' + (aktif ? "Hide" : "Show") + "</button>" +
          '<button type="button" class="btn-kecil bahaya" data-aksi="delete" data-id="' + p.id + '">Delete</button>' +
        "</td>" +
        "</tr>"
      );
    })
    .join("");

  noProducts.style.display = daftarProduk.length === 0 ? "block" : "none";
}

function muatProduk() {
  fetch("api/admin_products.php")
    .then(cekAksesProduk)
    .then(function (hasil) {
      daftarProduk = hasil.products || [];

      const pilihan = document.getElementById("f-category");
      if (pilihan.options.length === 0) {
        pilihan.innerHTML = (hasil.categories || [])
          .map(function (c) {
            return '<option value="' + c.id + '">' + esc(c.name) + "</option>";
          })
          .join("");
      }

      renderProduk();
    })
    .catch(function () {});
}

// ===== Formulir =====
function bukaForm(p) {
  prodForm.reset();
  prodMsg.textContent = "";
  document.getElementById("f-id").value = p ? p.id : "";
  formTitle.textContent = p ? "Edit Product" : "Add Product";

  if (p) {
    document.getElementById("f-name").value = p.name;
    document.getElementById("f-category").value = p.category_id;
    document.getElementById("f-price").value = p.price;
    document.getElementById("f-old").value = p.old_price || "";
    document.getElementById("f-stock").value = p.stock;
    document.getElementById("f-badge").value = p.badge || "";
    document.getElementById("f-fabric").value = p.fabric_note || "";
    document.getElementById("f-desc").value = p.description || "";

    const ukuran = p.sizes.split(",").map(function (s) {
      return s.trim();
    });
    prodForm.querySelectorAll('input[name="sizes[]"]').forEach(function (cb) {
      cb.checked = ukuran.indexOf(cb.value) !== -1;
    });

    previewFoto.src = "images/" + p.image;
    previewFoto.classList.remove("sembunyi");
  } else {
    // Produk baru: ukuran bawaan
    prodForm.querySelectorAll('input[name="sizes[]"]').forEach(function (cb) {
      cb.checked = ["S", "M", "L", "XL", "Custom"].indexOf(cb.value) !== -1;
    });
    previewFoto.classList.add("sembunyi");
    previewFoto.removeAttribute("src");
  }

  formWrap.classList.remove("sembunyi");
  formWrap.scrollIntoView({ behavior: "smooth" });
}

function tutupForm() {
  formWrap.classList.add("sembunyi");
  prodForm.reset();
}

document.getElementById("btn-add-product").addEventListener("click", function () {
  bukaForm(null);
});
document.getElementById("btn-cancel-product").addEventListener("click", tutupForm);

// Pratinjau foto yang dipilih
inputFoto.addEventListener("change", function () {
  const berkas = inputFoto.files[0];
  if (berkas) {
    previewFoto.src = URL.createObjectURL(berkas);
    previewFoto.classList.remove("sembunyi");
  }
});

// Simpan produk (tambah atau ubah)
prodForm.addEventListener("submit", function (e) {
  e.preventDefault();

  const tombol = prodForm.querySelector('button[type="submit"]');
  const data = new FormData(prodForm);
  data.append("action", "save");

  tombol.disabled = true;
  prodMsg.textContent = "Saving...";

  fetch("api/admin_products.php", { method: "POST", body: data })
    .then(cekAksesProduk)
    .then(function (hasil) {
      tombol.disabled = false;

      if (!hasil.ok) {
        prodMsg.textContent = hasil.message;
        return;
      }

      tutupForm();
      catat("Product saved.", true);
      muatProduk();
    })
    .catch(function () {
      tombol.disabled = false;
      prodMsg.textContent = "Could not reach the server. Please try again.";
    });
});

// ===== Tombol di tabel =====
function kirimAksi(aksi, id) {
  const data = new FormData();
  data.append("action", aksi);
  data.append("id", id);
  return fetch("api/admin_products.php", { method: "POST", body: data }).then(cekAksesProduk);
}

prodBody.addEventListener("click", function (e) {
  const tombol = e.target.closest("button[data-aksi]");
  if (!tombol) {
    return;
  }

  const id = Number(tombol.dataset.id);
  const produk = daftarProduk.find(function (p) {
    return p.id === id;
  });

  if (tombol.dataset.aksi === "edit") {
    bukaForm(produk);
    return;
  }

  if (tombol.dataset.aksi === "delete") {
    if (!confirm('Delete "' + produk.name + '"? This cannot be undone.')) {
      return;
    }
  }

  kirimAksi(tombol.dataset.aksi, id)
    .then(function (hasil) {
      if (hasil.ok) {
        catat(tombol.dataset.aksi === "delete" ? "Product deleted." : "Product updated.", true);
      } else {
        catat(hasil.message, false);
      }
      muatProduk();
    })
    .catch(function () {
      catat("Could not reach the server. Please try again.", false);
    });
});

muatProduk();