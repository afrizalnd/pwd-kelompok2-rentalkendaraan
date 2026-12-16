<?php
require_once "koneksi.php";

$total_kendaraan  = 0;
$total_transaksi  = 0;
$total_pendapatan = 0;

$q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kendaraan");
if ($q1) {
    $r1 = mysqli_fetch_assoc($q1);
    $total_kendaraan = (int) $r1["jml"];
    mysqli_free_result($q1);
}

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS jml, SUM(total) AS omzet FROM transaksi");
if ($q2) {
    $r2 = mysqli_fetch_assoc($q2);
    $total_transaksi  = (int) $r2["jml"];
    $total_pendapatan = (int) ($r2["omzet"] ?? 0);
    mysqli_free_result($q2);
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="hero">
            <h1>Dashboard Sistem Rental Kendaraan</h1>
            <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong>. Kelola armada kendaraan dan catat transaksi penyewaan dengan cepat dan rapi.</p>
        </section>

        <section class="grid-ringkasan">
            <article class="card-stat">
                <h3>Total Armada Kendaraan</h3>
                <p class="angka-stat"><?php echo $total_kendaraan; ?> Jenis</p>
                <a href="kendaraan.php" class="link-stat">Kelola Kendaraan &raquo;</a>
            </article>
            <article class="card-stat">
                <h3>Total Transaksi Sewa</h3>
                <p class="angka-stat"><?php echo $total_transaksi; ?> Transaksi</p>
                <a href="riwayat.php" class="link-stat">Lihat Riwayat &raquo;</a>
            </article>
            <article class="card-stat">
                <h3>Total Pendapatan</h3>
                <p class="angka-stat">Rp <?php echo number_format($total_pendapatan, 0, ",", "."); ?></p>
                <a href="transaksi_tambah.php" class="link-stat">+ Buat Transaksi Baru &raquo;</a>
            </article>
        </section>

        <section class="card">
            <h2>Menu Cepat</h2>
            <div class="grup-tombol">
                <a href="transaksi_tambah.php" class="btn btn-utama">+ Input Transaksi Sewa</a>
                <a href="kendaraan_tambah.php" class="btn btn-sekunder">+ Tambah Kendaraan Baru</a>
                <a href="riwayat.php" class="btn btn-sekunder">Lihat Riwayat & Detail Transaksi</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar (D3 Teknik Informatika PNC)</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>