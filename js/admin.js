// Halaman ini khusus admin.
// Penjagaan sebenarnya ada di server (api/admin_*.php menolak non-admin).
if (currentRole !== "admin") {
  window.location.href = "home.php";
}

const STATUSES = ["Processing", "In Production", "Shipped", "Completed", "Cancelled"];
const PAYMENT_STATUSES = ["Unpaid", "Paid"];

let customers = [];
let orders = [];

function opsi(daftar, terpilih) {
  return daftar
    .map(function (s) {
      return "<option" + (s === terpilih ? " selected" : "") + ">" + s + "</option>";
    })
    .join("");
}

function renderAdmin() {
  // Statistik (pesanan yang dibatalkan tidak dihitung sebagai pendapatan)
  const revenue = orders
    .filter(function (o) {
      return o.status !== "Cancelled";
    })
    .reduce(function (jumlah, o) {
      return jumlah + Number(o.total);
    }, 0);
  const baru = orders.filter(function (o) {
    return o.status === "Processing";
  }).length;

  document.getElementById("s-users").textContent = customers.length;
  document.getElementById("s-orders").textContent = orders.length;
  document.getElementById("s-revenue").textContent = formatRupiah(revenue);
  document.getElementById("s-pending").textContent = baru;

  // Tabel pesanan
  document.getElementById("order-body").innerHTML = orders
    .map(function (o) {
      const terkunci = o.status === "Cancelled" ? " disabled" : "";
      const isi = o.items
        .map(function (i) {
          return "<li>" + esc(i.product_name) + " (" + esc(i.size) + ") x" + i.qty + "</li>";
        })
        .join("");

      return (
        "<tr>" +
        "<td>" + esc(o.order_code) + "</td>" +
        "<td>" + formatDate(o.created_at) + "</td>" +
        "<td>" + esc(o.customer_name) +
          '<span class="sub">' + esc(o.customer_phone) + "</span>" +
          '<span class="sub">' + esc(o.shipping_address) + "</span></td>" +
        '<td><ul class="daftar-item">' + isi + "</ul></td>" +
        "<td>" + formatRupiah(o.total) + "</td>" +
        "<td>" + esc(o.payment_method || "-") + "</td>" +
        '<td><select class="status-select" data-id="' + o.id + '" data-field="payment_status"' + terkunci + ">" +
          opsi(PAYMENT_STATUSES, o.payment_status) + "</select></td>" +
        '<td><select class="status-select" data-id="' + o.id + '" data-field="status"' + terkunci + ">" +
          opsi(STATUSES, o.status) + "</select></td>" +
        "</tr>"
      );
    })
    .join("");
  document.getElementById("no-orders").style.display = orders.length === 0 ? "block" : "none";

  // Tabel pelanggan
  document.getElementById("user-body").innerHTML = customers
    .map(function (u) {
      const jumlah = orders.filter(function (o) {
        return o.customer_email === u.email;
      }).length;

      return (
        "<tr>" +
        "<td>" + esc(u.name) + "</td>" +
        "<td>" + esc(u.email) + "</td>" +
        "<td>" + esc(u.phone) + "</td>" +
        "<td>" + (u.joined ? formatDate(u.joined) : "-") + "</td>" +
        "<td>" + jumlah + "</td>" +
        "</tr>"
      );
    })
    .join("");
  document.getElementById("no-users").style.display = customers.length === 0 ? "block" : "none";
}

// Memeriksa jawaban server: yang bukan admin dikembalikan ke Home
function cekAdmin(res) {
  if (res.status === 401 || res.status === 403) {
    window.location.href = "home.php";
    throw new Error("Not an admin");
  }
  return res.json();
}

// Ambil pelanggan dan pesanan dari database
function muatData() {
  Promise.all([
    fetch("api/admin_users.php").then(cekAdmin),
    fetch("api/admin_orders.php").then(cekAdmin),
  ])
    .then(function (hasil) {
      customers = hasil[0].users || [];
      orders = hasil[1].orders || [];
      renderAdmin();
    })
    .catch(function () {
      renderAdmin();
    });
}

// Admin mengubah status bayar atau status pesanan
document.getElementById("order-body").addEventListener("change", function (e) {
  const el = e.target;
  if (!el.classList.contains("status-select")) {
    return;
  }

  const kolom = el.dataset.field;
  const nilai = el.value;

  if (
    kolom === "status" &&
    nilai === "Cancelled" &&
    !confirm("Cancel this order? The stock will be returned and the order cannot be reopened.")
  ) {
    muatData(); // kembalikan pilihan seperti semula
    return;
  }

  const kirim = { id: Number(el.dataset.id) };
  kirim[kolom] = nilai;

  fetch("api/admin_orders.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(kirim),
  })
    .then(function (res) {
      return res.json();
    })
    .then(function (hasil) {
      if (!hasil.ok) {
        alert(hasil.message);
      }
      muatData();
    })
    .catch(function () {
      alert("Could not reach the server. Please try again.");
      muatData();
    });
});

muatData();