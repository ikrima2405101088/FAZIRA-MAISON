function kelas(teks) {
  return teks.toLowerCase().replace(/\s+/g, "-");
}

function tampilkan(user, orders) {
  // Pesanan yang dibatalkan tidak dihitung sebagai belanja
  const totalBelanja = orders
    .filter(function (o) {
      return o.status !== "Cancelled";
    })
    .reduce(function (jumlah, o) {
      return jumlah + Number(o.total);
    }, 0);

  document.getElementById("avatar").textContent = user.name.charAt(0).toUpperCase();
  document.getElementById("p-name").textContent = user.name;
  document.getElementById("p-email").textContent = user.email;
  document.getElementById("p-phone").textContent = user.phone;
  document.getElementById("p-joined").textContent = user.joined ? formatDate(user.joined) : "-";
  document.getElementById("p-orders").textContent = orders.length;
  document.getElementById("p-spent").textContent = formatRupiah(totalBelanja);

  document.getElementById("order-body").innerHTML = orders
    .map(function (o) {
      const isi = o.items
        .map(function (i) {
          return "<li>" + esc(i.product_name) + " (" + esc(i.size) + ") x" + i.qty + "</li>";
        })
        .join("");

      return (
        "<tr>" +
        "<td>" + esc(o.order_code) + "</td>" +
        "<td>" + formatDate(o.created_at) + "</td>" +
        '<td><ul class="daftar-item">' + isi + "</ul>" +
          '<span class="sub">Ship to: ' + esc(o.shipping_address) + "</span></td>" +
        "<td>" + formatRupiah(o.total) + "</td>" +
        "<td>" + esc(o.payment_method || "-") + "</td>" +
        '<td><span class="badge pay-' + kelas(o.payment_status) + '">' + esc(o.payment_status) + "</span></td>" +
        '<td><span class="badge st-' + kelas(o.status) + '">' + esc(o.status) + "</span></td>" +
        "</tr>"
      );
    })
    .join("");

  document.getElementById("no-orders").style.display = orders.length === 0 ? "block" : "none";
}

// Ambil data akun dan pesanan dari database
fetch("api/profile.php")
  .then(function (res) {
    if (res.status === 401) {
      // Sesi di server tidak ada: bersihkan data browser dan kembali ke awal
      localStorage.removeItem("fmActiveUser");
      localStorage.removeItem("fmActiveEmail");
      localStorage.removeItem("fmRole");
      window.location.href = "index.php";
      throw new Error("Not logged in");
    }
    return res.json();
  })
  .then(function (hasil) {
    tampilkan(hasil.user, hasil.orders);
  })
  .catch(function () {});