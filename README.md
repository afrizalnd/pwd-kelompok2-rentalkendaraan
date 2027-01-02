# RentalKu — Sistem Informasi Rental Kendaraan

Project Kelompok Mata Kuliah **Pemrograman Web Dasar**  
Program Studi D3 Teknik Informatika, Jurusan Komputer dan Bisnis  
Politeknik Negeri Cilacap (2026)

---

## 1. Anggota Kelompok

Afrizal Nur Ditya 250202097 (PM)
Dzakwan Rafi Prayoga Pratama 250202103 (Anggota)
Indy Ayu Ramadhani 250302112 (Anggota)


## 2. Deskripsi Aplikasi & Hak Akses Role
**RentalKu** adalah aplikasi web berbasis **PHP Native (MySQLi Procedural)** dan **MySQL** untuk mengelola operasional usaha rental kendaraan (mobil dan motor) dengan pembagian dua hak akses:

**Owner :** Akses penuh ke seluruh fitur sistem  melihat total pendapatan di dashboard & riwayat, filter laporan berdasarkan tanggal, CRUD penuh armada kendaraan (tambah, ubah semua data, hapus), mencatat transaksi & cetak struk, serta mengelola akun pengguna (Admin dan Owner`).

**Admin :** Akses operasional harian — melihat dashboard tanpa total pendapatan, melihat & mencari data kendaraan, mengubah **status stok saja** (Tersedia / Tidak Tersedia` saat kendaraan dikembalikan), mencatat transaksi multi-item, melihat riwayat transaksi tanpa rekap pendapatan, serta mencetak struk.


## 3. Daftar Fitur Aplikasi
1. **Login, Logout & Proteksi Role** — Menggunakan `session`, `password_hash()`, `password_verify()`, `wajib_owner()`, dan logout via `POST`.
2. **Dashboard Ringkasan** — Statistik armada, total transaksi, dan total pendapatan (khusus Owner).
3. **CRUD Data Kendaraan** — Tambah, edit, hapus (via `POST` + `confirm()`), dan pencarian kendaraan. Admin hanya dapat mengubah status stok.
4. **Transaksi Multi-Item** — Satu transaksi bisa memuat banyak kendaraan, hitung total otomatis (JS & validasi PHP), dan stok otomatis berubah menjadi `Tidak Tersedia`.
5. **Riwayat & Cetak Struk** — Menampilkan detail dengan `JOIN` 4 tabel, filter tanggal & total pendapatan (khusus Owner), serta cetak struk.
6. **Kelola Akun Pengguna** — Khusus Owner untuk melihat, menambah, dan menghapus akun Admin/Owner.



---

## 4. Pembagian Tugas Anggota & Branch GitHub

**Afrizal Nur Ditya** (PM) `fitur-auth-dashboard`  `database/database.sql`, `koneksi.php`, `auth.php`, `buat_user.php`, `login.php`, `proses_login.php`, `logout.php`, `navbar.php`, `index.php`, , `user_tambah.php`, `user_hapus.php`, `css/style.css` (umum), `js/script.js` (umum), `README.md`  Setup repo & collaborator, perancangan database + role, login/logout/session, pembatasan akses `wajib_owner()`, dashboard, kelola akun, review & merge PR. 

**Dzakwan Rafi Prayoga Pratama**  `fitur-crud-kendaraan`  `kendaraan.php`, `kendaraan_tambah.php`, `kendaraan_edit.php`, `kendaraan_hapus.php`,`users.php`,`css/style.css` (kendaraan), `js/script.js` (validasi kendaraan)  CRUD data master kendaraan (tampil, pencarian, tambah, ubah dengan pembatasan stok untuk Admin, hapus via POST + konfirmasi). 

**Indy Ayu Ramadhani** `fitur-transaksi-riwayat` `transaksi_tambah.php`, `transaksi_proses.php`, `riwayat.php`, `detail_transaksi.php`, `css/style.css` (transaksi), `js/script.js` (multi-item & cetak)  Input transaksi multi-item hitung otomatis, ubah status stok otomatis, riwayat `JOIN` + filter tanggal khusus Owner, detail transaksi, dan cetak struk. 

---

## 5. Cara Instalasi & Pengujian (Laragon / XAMPP)
1. Clone atau ekstrak folder project ke direktori web server:
   - **Laragon:** `D:\laragon\www\` atau `C:\laragon\www\`
   - **XAMPP:** `C:\xampp\htdocs\`
2. Jalankan layanan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`. Jika database `db_rental_kendaraan` versi lama sudah ada, hapus (*Drop*) terlebih dahulu, lalu import/jalankan **`database/database.sql`**.
4. Pastikan parameter di `koneksi.php` sesuai dengan MySQL lokal Anda (`localhost`, `root`, `""`, `db_rental_kendaraan`).
5. Buka browser ke `http://localhost/nama-folder-project/login.php` dan uji kedua akun:
   - **Owner:** `owner` / `owner123`
   - **Admin:** `admin` / `admin123`
