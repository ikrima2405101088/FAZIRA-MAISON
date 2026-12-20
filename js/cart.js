// Nomor WhatsApp admin toko (082258290907 dalam format internasional)
const WA_NUMBER = "6282258290907";

// ===== Rekening pembayaran (CONTOH, ganti dengan data aslimu) =====
const PAYMENT_ACCOUNTS = {
  BCA:     { number: "1234567890", name: "FAZIRA MAISON" },
  BRI:     { number: "0987654321", name: "FAZIRA MAISON" },
  BNI:     { number: "1122334455", name: "FAZIRA MAISON" },
  Mandiri: { number: "5566778899", name: "FAZIRA MAISON" },
};
const DANA_ACCOUNT = { number: "081200000000", name: "FAZIRA MAISON" };

const itemsBox = document.getElementById("cart-items");
const cartEmpty = document.getElementById("cart-empty");
const selectAll = document.getElementById("select-all");
const addressInput = document.getElementById("address");
const cartMessage = document.getElementById("cart-message");
const bankBox = document.getElementById("bank-box");
const payInfo = document.getElementById("pay-info");
const optCod = document.getElementById("opt-cod");
const codInput = optCod.querySelector("input");

// Isi keranjang terbaru dari database
let keranjang = [];

function showCartMessage(teks, berhasil) {
  cartMessage.textContent = teks;
  cartMessage.className = "cart-message" + (berhasil ? " ok" : "");
}

// Barang tidak bisa dibeli kalau produknya disembunyikan atau stoknya habis
function tersedia(item) {
  return item.is_active && item.stock > 0;
}

// ===== Pembayaran =====
function metodeTerpilih() {
  const el = document.querySelector('input[name="payment"]:checked');
  return el ? el.value : "";
}

function bankTerpilih() {
  const el = document.querySelector('input[name="bank"]:checked');
  return el ? el.value : "";
}

function aturPembayaran(dipilih, subtotal) {
  // COD tidak tersedia untuk ukuran Custom (dibuat sesuai pesanan)
  const adaCustom = dipilih.some(function (item) {
    return item.size === "Custom";
  });
  codInput.disabled = adaCustom;
  optCod.classList.toggle("nonaktif", adaCustom);
  optCod.querySelector("small").textContent = adaCustom
    ? "Not available for custom-size items (made to order)"
    : "Pay in cash when your order arrives";
  if (adaCustom && codInput.checked) {
    codInput.checked = false;
  }

  const metode = metodeTerpilih();
  bankBox.classList.toggle("sembunyi", metode !== "bank");

  let html = "";
  if (metode === "cod") {
    html =
      "<p><b>Cash on Delivery</b></p>" +
      "<p>Please prepare " + formatRupiah(subtotal) + " and pay the courier when your order arrives.</p>";
  } else if (metode === "bank") {
    const bank = bankTerpilih();
    if (bank === "") {
      html = "<p>Please choose a bank above.</p>";
    } else {
      const rek = PAYMENT_ACCOUNTS[bank];
      html =
        "<p>Transfer to <b>" + bank + "</b></p>" +
        '<p class="no-rek">' + rek.number + "</p>" +
        "<p>a.n. " + esc(rek.name) + "</p>" +
        "<p>Amount: <b>" + formatRupiah(subtotal) + "</b></p>" +
        "<p>After placing your order, send the transfer proof via WhatsApp.</p>";
    }
  } else if (metode === "dana") {
    html =
      "<p>Send to <b>DANA</b></p>" +
      '<p class="no-rek">' + DANA_ACCOUNT.number + "</p>" +
      "<p>a.n. " + esc(DANA_ACCOUNT.name) + "</p>" +
      "<p>Amount: <b>" + formatRupiah(subtotal) + "</b></p>" +
      "<p>After placing your order, send the transfer proof via WhatsApp.</p>";
  }

  payInfo.innerHTML = html;
  payInfo.classList.toggle("sembunyi", html === "");
}

function refreshPembayaran() {
  const dipilih = keranjang.filter(function (item) {
    return item.selected;
  });
  const subtotal = dipilih.reduce(function (jumlah, item) {
    return jumlah + item.price * item.qty;
  }, 0);
  aturPembayaran(dipilih, subtotal);
}

document.querySelectorAll('input[name="payment"], input[name="bank"]').forEach(function (el) {
  el.addEventListener("change", refreshPembayaran);
});

// ===== Tampilan keranjang =====
function renderCart() {
  itemsBox.innerHTML = keranjang
    .map(function (item) {
      const ok = tersedia(item);
      const catatan = !ok
        ? '<p class="item-warn">Unavailable. Please remove it from your cart.</p>'
        : item.qty > item.stock
          ? '<p class="item-warn">Only ' + item.stock + " left in stock.</p>"
          : "";

      return (
        '<div class="cart-item" data-id="' + item.id + '">' +
          '<input type="checkbox" class="item-check"' + (item.selected ? " checked" : "") + (ok ? "" : " disabled") + ">" +
          '<img src="images/' + esc(item.image) + '" alt="' + esc(item.name) + '">' +
          '<div class="item-info">' +
            "<h4>" + esc(item.name) + "</h4>" +
            "<p>Size: " + esc(item.size) + "</p>" +
            '<p class="item-price">' + formatRupiah(item.price) + "</p>" +
            catatan +
          "</div>" +
          '<div class="qty">' +
            '<button type="button" class="qty-minus">-</button>' +
            "<span>" + item.qty + "</span>" +
            '<button type="button" class="qty-plus">+</button>' +
          "</div>" +
          '<b class="item-total">' + formatRupiah(item.price * item.qty) + "</b>" +
          '<button type="button" class="item-del" aria-label="Delete">&times;</button>' +
        "</div>"
      );
    })
    .join("");

  // Ringkasan pesanan (hanya barang yang dicentang)
  const dipilih = keranjang.filter(function (item) {
    return item.selected;
  });
  const subtotal = dipilih.reduce(function (jumlah, item) {
    return jumlah + item.price * item.qty;
  }, 0);
  const banyak = dipilih.reduce(function (jumlah, item) {
    return jumlah + item.qty;
  }, 0);

  document.getElementById("sum-count").textContent = banyak;
  document.getElementById("sum-subtotal").textContent = formatRupiah(subtotal);
  document.getElementById("sum-shipping").textContent =
    subtotal === 0 ? "-" : subtotal >= 1000000 ? "Free" : "Confirmed via WhatsApp";
  document.getElementById("sum-total").textContent = formatRupiah(subtotal);

  selectAll.checked = keranjang.length > 0 && dipilih.length === keranjang.length;
  cartEmpty.style.display = keranjang.length === 0 ? "block" : "none";

  aturPembayaran(dipilih, subtotal);
}

// Membaca keranjang dari database
function muat() {
  return panggilKeranjang()
    .then(function (hasil) {
      if (hasil.ok) {
        keranjang = hasil.items;
        renderCart();
      }
    })
    .catch(function () {});
}

// Menjalankan satu aksi, lalu menampilkan keranjang terbaru dari database
function aksi(data) {
  return panggilKeranjang(data)
    .then(function (hasil) {
      if (hasil.ok) {
        keranjang = hasil.items;
        renderCart();
      } else {
        showCartMessage(hasil.message, false);
        muat();
      }
    })
    .catch(function () {
      showCartMessage("Could not reach the server. Please try again.", false);
    });
}

function cariItem(id) {
  return keranjang.find(function (item) {
    return item.id === id;
  });
}

// Tombol + / - / hapus
itemsBox.addEventListener("click", function (e) {
  const baris = e.target.closest(".cart-item");
  if (!baris) {
    return;
  }

  const id = Number(baris.dataset.id);
  const item = cariItem(id);

  if (e.target.classList.contains("qty-plus")) {
    aksi({ action: "qty", id: id, qty: item.qty + 1 });
  } else if (e.target.classList.contains("qty-minus")) {
    if (item.qty > 1) {
      aksi({ action: "qty", id: id, qty: item.qty - 1 });
    }
  } else if (e.target.classList.contains("item-del")) {
    aksi({ action: "remove", id: id });
  }
});

// Centang satu barang
itemsBox.addEventListener("change", function (e) {
  if (!e.target.classList.contains("item-check")) {
    return;
  }

  const baris = e.target.closest(".cart-item");
  aksi({ action: "select", id: Number(baris.dataset.id), selected: e.target.checked });
});

// Pilih semua
selectAll.addEventListener("change", function () {
  aksi({ action: "select_all", selected: selectAll.checked });
});

// Hapus yang dicentang
document.getElementById("clear-selected").addEventListener("click", function () {
  aksi({ action: "remove_selected" });
});

// ===== Checkout: server membaca keranjang dari database, lalu buka WhatsApp =====
document.getElementById("btn-checkout").addEventListener("click", function () {
  const tombol = this;
  const dipilih = keranjang.filter(function (item) {
    return item.selected;
  });
  const alamat = addressInput.value.trim();
  const metode = metodeTerpilih();

  if (dipilih.length === 0) {
    showCartMessage("Please select at least one item.", false);
    return;
  }
  if (alamat === "") {
    showCartMessage("Please enter your shipping address.", false);
    return;
  }
  if (metode === "") {
    showCartMessage("Please choose a payment method.", false);
    return;
  }
  if (metode === "bank" && bankTerpilih() === "") {
    showCartMessage("Please choose a bank.", false);
    return;
  }

  tombol.disabled = true;
  showCartMessage("Placing your order...", true);

  fetch("api/checkout.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      address: alamat,
      payment: metode,
      bank: bankTerpilih(),
    }),
  })
    .then(function (res) {
      return res.json();
    })
    .then(function (hasil) {
      tombol.disabled = false;

      if (!hasil.ok) {
        showCartMessage(hasil.message, false);
        muat();
        return;
      }

      const order = hasil.order;

      // Pesan WhatsApp disusun dari data yang sudah dikonfirmasi server
      const baris = order.items.map(function (b, i) {
        return (i + 1) + ". " + b.name + " (Size: " + b.size + ") x" + b.qty + " - " + formatRupiah(b.subtotal);
      });

      const pesan =
        "Hello FAZIRA MAISON, I would like to confirm my order " + order.code + ":\n\n" +
        baris.join("\n") +
        "\n\nTotal: " + formatRupiah(order.total) +
        "\n\nPayment method: " + order.payment +
        (metode !== "cod" ? "\n(I will send the transfer proof after this message.)" : "") +
        "\n\nName: " + currentName +
        "\nEmail: " + currentEmail +
        "\nShipping address: " + alamat +
        "\n\nThank you!";

      const urlWa = "https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent(pesan);

      addressInput.value = "";
      document.querySelectorAll('input[name="payment"], input[name="bank"]').forEach(function (el) {
        el.checked = false;
      });
      muat();

      const jendela = window.open(urlWa, "_blank");
      if (jendela) {
        showCartMessage("Order " + order.code + " placed! Opening WhatsApp...", true);
      } else {
        // Kalau browser memblokir pop-up, sediakan tautan manual
        cartMessage.className = "cart-message ok";
        cartMessage.innerHTML =
          "Order " + esc(order.code) + ' placed! <a href="' + urlWa + '" target="_blank">Open WhatsApp</a>';
      }
    })
    .catch(function () {
      tombol.disabled = false;
      showCartMessage("Could not reach the server. Please try again.", false);
    });
});

muat();