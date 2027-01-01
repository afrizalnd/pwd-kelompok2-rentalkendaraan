# RentalKu — Sistem Informasi Rental Kendaraan

Project Kelompok Mata Kuliah **Pemrograman Web Dasar**  
Program Studi D3 Teknik Informatika, Jurusan Komputer dan Bisnis  
Politeknik Negeri Cilacap (2026)

---

## 1. Anggota Kelompok
| No | Nama Lengkap | NIM | Username GitHub | Peran |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Afrizal Nur Ditya | 250202097 | `@afrizalnd` | Ketua Kelompok |
| 2 | [Isi Nama Anggota 2] | [Isi NIM 2] | `@username-anggota2` | Anggota |
| 3 | [Isi Nama Anggota 3] | [Isi NIM 3] | `@username-anggota3` | Anggota |

---

## 2. Deskripsi Aplikasi & Hak Akses Role
**RentalKu** adalah aplikasi web berbasis **PHP Native (MySQLi Procedural)** dan **MySQL** untuk mengelola operasional usaha rental kendaraan (mobil dan motor) dengan pembagian dua hak akses:
- **Owner (`owner`):** Akses penuh ke seluruh fitur sistem — melihat total pendapatan di dashboard & riwayat, filter laporan berdasarkan tanggal, CRUD penuh armada kendaraan (tambah, ubah semua data, hapus), mencatat transaksi & cetak struk, serta mengelola akun pengguna (`Admin` dan `Owner`).
- **Admin (`admin`):** Akses operasional harian — melihat dashboard tanpa total pendapatan, melihat & mencari data kendaraan, mengubah **status stok saja** (`Tersedia` / `Tidak Tersedia` saat kendaraan dikembalikan), mencatat transaksi multi-item, melihat riwayat transaksi tanpa rekap pendapatan, serta mencetak struk.

---

## 3. Daftar Fitur Aplikasi
1. **Autentikasi, Session & Role (`login.php`, `proses_login.php`, `logout.php`, `auth.php`, `buat_user.php`)**
   - Password diamankan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
   - Proteksi seluruh halaman selain login menggunakan `session` dan fungsi `wajib_owner()` di sisi server.
   - Logout aman melalui metode `POST` dan penghapusan cookie session.
2. **Dashboard Ringkasan (`index.php`)**
   - Menampilkan statistik armada kendaraan (total & tersedia), total transaksi, serta **Total Pendapatan** (khusus Owner).
3. **CRUD Data Master Kendaraan (`kendaraan.php`, `kendaraan_tambah.php`, `kendaraan_edit.php`, `kendaraan_hapus.php`)**
   - Tambah & hapus kendaraan (dengan konfirmasi `confirm()` via `POST`) khusus Owner.
   - Ubah data penuh khusus Owner; Admin hanya diizinkan mengubah status stok (`Tersedia` / `Tidak Tersedia`).
   - Dilengkapi fitur pencarian kendaraan (`LIKE` dengan *prepared statement*).
4. **Input Transaksi Multi-Item (`transaksi_tambah.php`, `transaksi_proses.php`)**
   - Satu transaksi dapat memuat lebih dari satu kendaraan (`transaksi` dan `detail_transaksi`).
   - Subtotal dan grand total dihitung otomatis menggunakan JavaScript dan diverifikasi ulang dari database di server PHP.
   - Status stok kendaraan yang disewa otomatis berubah menjadi `Tidak Tersedia`.
5. **Riwayat & Detail Transaksi (`riwayat.php`, `detail_transaksi.php`)**
   - Menggunakan SQL `JOIN` antar 4 tabel (`transaksi`, `detail_transaksi`, `kendaraan`, `users`).
   - Filter rentang tanggal & total pendapatan khusus Owner, serta tombol **Cetak Struk**.
6. **Kelola Akun Pengguna (`users.php`, `user_tambah.php`, `user_hapus.php`)**
   - Khusus Owner untuk melihat, menambah, dan menghapus akun Admin/Owner.

---

## 4. Pembagian Tugas Anggota & Branch GitHub
| Anggota | Branch GitHub | File yang Dikerjakan | Tugas & Tanggung Jawab |
| :--- | :--- | :--- | :--- |
| **Afrizal Nur Ditya** (PM) | `fitur-auth-dashboard` | `database/database.sql`, `koneksi.php`, `auth.php`, `buat_user.php`, `login.php`, `proses_login.php`, `logout.php`, `navbar.php`, `index.php`, `users.php`, `user_tambah.php`, `user_hapus.php`, `css/style.css` (umum), `js/script.js` (umum), `README.md` | Setup repo & collaborator, perancangan database + role, login/logout/session, pembatasan akses `wajib_owner()`, dashboard, kelola akun, review & merge PR. |
| **Dzakwan Rafi Prayoga Pratama** | `fitur-crud-kendaraan` | `kendaraan.php`, `kendaraan_tambah.php`, `kendaraan_edit.php`, `kendaraan_hapus.php`, `css/style.css` (kendaraan), `js/script.js` (validasi kendaraan) | CRUD data master kendaraan (tampil, pencarian, tambah, ubah dengan pembatasan stok untuk Admin, hapus via POST + konfirmasi). |
| **Indy Ayu Ramadhani** | `fitur-transaksi-riwayat` | `transaksi_tambah.php`, `transaksi_proses.php`, `riwayat.php`, `detail_transaksi.php`, `css/style.css` (transaksi), `js/script.js` (multi-item & cetak) | Input transaksi multi-item hitung otomatis, ubah status stok otomatis, riwayat `JOIN` + filter tanggal khusus Owner, detail transaksi, dan cetak struk. |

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
