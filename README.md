[Bahasa Indonesia](#bahasa-indonesia) | [English](#english)

<a id="bahasa-indonesia"></a>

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
FAZIRA-MAISON/
├── api/                 (backend: endpoint PHP untuk login, produk, keranjang, checkout, admin)
├── config/
│   └── db.php           (koneksi database)
├── css/
├── database/
│   └── database.sql
├── images/              (gambar hero dan foto produk)
├── js/
├── screenshots/
│   └── screenshots_db/
├── index.php, auth.php, home.php, product.php
├── cart.php, profile.php, admin.php
└── README.md
```

Halaman dan tampilan (frontend) disimpan di folder utama beserta folder `css/`, `js/`, dan `images/`, sedangkan endpoint backend disimpan di folder `api/`.

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository GitHub.
2. Pindahkan folder aplikasi ke direktori web server, misalnya `C:\xampp\htdocs\fazira-maison`.
3. Jalankan Apache di XAMPP dan pastikan PostgreSQL berjalan. Aktifkan `extension=pdo_pgsql` dan `extension=pgsql` di `php.ini` (hapus tanda `;`), lalu restart Apache.
4. Buat database kosong bernama `fazira_maison` di pgAdmin.
5. Import `database/database.sql` lewat Query Tool pgAdmin. Ganti `ISI_SANDI_DI_SINI` dengan sandi pilihan sebelum menjalankan.
6. Buka `config/db.php`, lalu isi `$DB_PASS` dengan sandi yang sama.
7. Buka `http://localhost/fazira-maison/index.php` di browser.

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

---

<a id="english"></a>

# Web Programming Fundamentals Final Exam Submission

## Student Identity

- Name: Ikrima Zulfa Fahira
- Student ID (NIM): 2405101088
- Class: 5E
- Study Program: Bachelor of Informatics Engineering
- Course: Web Programming Fundamentals
- Academic Year: 2026/2027 (Odd Semester)

## Application Description

**FAZIRA MAISON** is a web-based fashion store that sells dresses, scarves, batik, and kebaya. Customers can create an account, browse the catalog and product details, add items to the cart, choose a payment method (COD, BCA/BRI/BNI/Mandiri bank transfer, or DANA), and send an order confirmation to the admin via WhatsApp. The admin manages products (add, edit, hide, delete, upload photos), stock, orders, payment status, and customer data through a dashboard. All data is stored in a PostgreSQL database.

## Technologies Used

- Frontend: HTML, CSS, JavaScript (Fetch API)
- Backend: Native PHP (PDO and sessions)
- Database: PostgreSQL
- Tools: Visual Studio Code, XAMPP (Apache), pgAdmin 4, Git and GitHub

## Implemented Features

1. Sign Up and Log In with hashed passwords (`password_hash`) and PHP sessions, plus Logout
2. Product catalog by category, search, and product detail page
3. Shopping cart stored in the database (add, change quantity, select, remove)
4. Checkout with COD, bank transfer, or DANA payment, followed by WhatsApp confirmation
5. Customer profile: edit details, change password, and view purchase history
6. Admin dashboard: sales statistics, order management (order and payment status), customer list
7. Product management by admin (CRUD): add, edit, hide, delete, update stock, and upload photos
8. Server-side validation and admin-only access restrictions

## Folder Structure

```
FAZIRA-MAISON/
├── api/                 (backend: PHP endpoints for login, products, cart, checkout, admin)
├── config/
│   └── db.php           (database connection)
├── css/
├── database/
│   └── database.sql
├── images/              (hero images and product photos)
├── js/
├── screenshots/
│   └── screenshots_db/
├── index.php, auth.php, home.php, product.php
├── cart.php, profile.php, admin.php
└── README.md
```

Pages and interface files (frontend) are stored in the root folder along with the `css/`, `js/`, and `images/` folders, while the backend endpoints are stored in the `api/` folder.

## Installation and Running the Application

1. Clone the GitHub repository.
2. Move the application folder to the web server directory, for example `C:\xampp\htdocs\fazira-maison`.
3. Start Apache in XAMPP and make sure PostgreSQL is running. Enable `extension=pdo_pgsql` and `extension=pgsql` in `php.ini` (remove the `;`), then restart Apache.
4. Create an empty database named `fazira_maison` in pgAdmin.
5. Import `database/database.sql` using the pgAdmin Query Tool. Replace `ISI_SANDI_DI_SINI` with a password of your choice before running it.
6. Open `config/db.php` and set `$DB_PASS` to the same password.
7. Open `http://localhost/fazira-maison/index.php` in your browser.

Demo account: admin `admin@fazira.com` with password `admin123`. Customer accounts are created through the Sign Up menu.

## Database

- DBMS: PostgreSQL
- Database Version: 14
- Database Name: fazira_maison
- Database File: `database/database.sql`

## Implementation Screenshots

All screenshots of the application are available in the `screenshots/` folder.

## References

- PHP Documentation (PDO, `password_hash`, sessions): https://www.php.net
- PostgreSQL Documentation: https://www.postgresql.org/docs
- MDN Web Docs (Fetch API, CSS Grid): https://developer.mozilla.org
- WhatsApp Click to Chat (`wa.me`): https://faq.whatsapp.com
- Cormorant Garamond and Montserrat fonts: Google Fonts
- Product images are sourced from Pinterest and edited with Gemini, for learning purposes only.
