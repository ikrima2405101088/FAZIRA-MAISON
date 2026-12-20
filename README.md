# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Ikrima Zulfa Fahira
- NIM: 2405101088
- Kelas: 5E
- Program Studi: S1 Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027 (Semester Gasal)

## Deskripsi Aplikasi

**FAZIRA MAISON** adalah aplikasi web toko busana yang menjual gaun, scarf, batik, dan kebaya. Pelanggan dapat membuat akun, melihat katalog dan detail produk, memasukkan barang ke keranjang, memilih metode pembayaran (COD, transfer bank BCA/BRI/BNI/Mandiri, atau DANA), lalu mengirim konfirmasi pesanan ke WhatsApp admin. Admin mengelola produk (tambah, ubah, sembunyikan, hapus, unggah foto), stok, pesanan, status pembayaran, dan data pelanggan melalui dashboard. Seluruh data disimpan di database PostgreSQL.

## Teknologi yang Digunakan

- Frontend: HTML, CSS, JavaScript (Fetch API)
- Backend: PHP Native (PDO dan session)
- Database: PostgreSQL
- Tools: Visual Studio Code, XAMPP (Apache), pgAdmin 4, Git dan GitHub

## Fitur yang Diimplementasikan

1. Sign Up dan Log In dengan sandi terenkripsi (`password_hash`) dan sesi PHP, serta Logout
2. Katalog produk per kategori, pencarian, dan halaman detail produk
3. Keranjang belanja yang tersimpan di database (tambah, ubah jumlah, pilih, hapus)
4. Checkout dengan pilihan pembayaran COD, transfer bank, dan DANA, lalu konfirmasi ke WhatsApp
5. Profil pelanggan: edit data, ganti kata sandi, dan riwayat pembelian
6. Dashboard admin: statistik penjualan, kelola pesanan (status pesanan dan status bayar), daftar pelanggan
7. Kelola produk oleh admin (CRUD): tambah, ubah, sembunyikan, hapus, ubah stok, dan unggah foto
8. Validasi di sisi server dan pembatasan hak akses khusus admin

## Struktur Folder

```
fazira-maison/
├── frontend/
│   ├── index.php, auth.php, home.php, product.php
│   ├── cart.php, profile.php, admin.php
│   ├── css/
│   ├── js/
│   └── assets/              (gambar hero, foto produk, foto unggahan)
├── backend/
│   ├── config/
│   │   ├── database.example.php
│   │   └── database.php     (dibuat sendiri, tidak ada di GitHub)
│   ├── api/                 (endpoint PHP: login, produk, keranjang, checkout, admin)
│   └── index.php
├── database/
│   ├── database.sql
│   └── README.md
├── screenshots/
├── README.md
└── .gitignore
```
## Ralat
Tapi kalo pake struktur di atas otomatis harus ada source code yang diganti, soalnya beda pemangggilan, kalo gak diganti jadinya error, akhirnya tetep pake struktur awal.
Setiap yang pake bahasa PHP itu backend, setiap yang pake bahasa HTML itu frontend. Lebih tepatnya untuk jajaran backend disimpen di API, kalo frontend disimpen di folder utama

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository GitHub.
2. Pindahkan folder aplikasi ke direktori web server, misalnya `C:\xampp\htdocs\fazira-maison`.
3. Jalankan Apache di XAMPP dan pastikan PostgreSQL berjalan. Aktifkan `extension=pdo_pgsql` dan `extension=pgsql` di `php.ini` (hapus tanda `;`), lalu restart Apache.
4. Buat database kosong bernama `fazira_maison` di pgAdmin.
5. Import `database/database.sql` lewat Query Tool pgAdmin. Ganti `ISI_SANDI_DI_SINI` dengan sandi pilihan sebelum menjalankan.
6. Salin `backend/config/database.example.php` menjadi `backend/config/database.php`, lalu isi `$DB_PASS` dengan sandi yang sama.
7. Buka `http://localhost/fazira-maison/frontend/index.php` di browser.

Akun demo: admin `admin@fazira.com` dengan sandi `admin123`. Akun pelanggan dibuat lewat menu Sign Up.

## Database

- DBMS: PostgreSQL
- Versi Database: 14
- Nama Database: fazira_maison
- File Database: `database/database.sql`

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `screenshots/`.

## Referensi

- Dokumentasi PHP (PDO, `password_hash`, session): https://www.php.net
- Dokumentasi PostgreSQL: https://www.postgresql.org/docs
- MDN Web Docs (Fetch API, CSS Grid): https://developer.mozilla.org
- WhatsApp Click to Chat (`wa.me`): https://faq.whatsapp.com
- Font Cormorant Garamond dan Montserrat: Google Fonts
- Gambar produk bersumber dari Pinterest dan diedit dengan Gemini, hanya untuk keperluan pembelajaran.