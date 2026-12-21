<?php
require_once "auth.php";
require_once "koneksi.php";

$is_owner = ($_SESSION["role"] === "owner");
$status   = isset($_GET["status"]) ? $_GET["status"] : "";

$total_kendaraan  = 0;
$total_tersedia   = 0;
$total_transaksi  = 0;
$total_pendapatan = 0;

$q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kendaraan");
if ($q1) {
    $r1 = mysqli_fetch_assoc($q1);
    $total_kendaraan = (int) $r1["jml"];
    mysqli_free_result($q1);
}

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kendaraan WHERE stok = 'Tersedia'");
if ($q2) {
    $r2 = mysqli_fetch_assoc($q2);
    $total_tersedia = (int) $r2["jml"];
    mysqli_free_result($q2);
}

$q3 = mysqli_query($koneksi, "SELECT COUNT(*) AS jml, SUM(total) AS omzet FROM transaksi");
if ($q3) {
    $r3 = mysqli_fetch_assoc($q3);
    $total_transaksi  = (int) $r3["jml"];
    $total_pendapatan = (int) ($r3["omzet"] ?? 0);
    mysqli_free_result($q3);
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | RentalKu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <?php if ($status === "akses_ditolak") { ?>
            <p class="alert alert-gagal">Akses ditolak: halaman atau aksi tersebut hanya dapat diakses oleh <strong>Owner</strong>.</p>
        <?php } ?>

        <section class="hero">
            <h1>Dashboard Sistem Rental Kendaraan</h1>
            <p>
                Selamat datang, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong>
                (Role: <strong><?php echo $is_owner ? "Owner - Akses Penuh" : "Admin - Operasional Harian"; ?></strong>).
            </p>
        </section>

        <section class="<?php echo $is_owner ? 'grid-ringkasan' : 'grid-ringkasan grid-ringkasan-2'; ?>">
            <article class="card-stat">
                <h3>Armada Kendaraan</h3>
                <p class="angka-stat"><?php echo $total_kendaraan; ?> Unit</p>
                <p class="keterangan-stat">Tersedia disewa: <strong><?php echo $total_tersedia; ?> unit</strong></p>
                <a href="kendaraan.php" class="link-stat">Lihat Data Kendaraan &raquo;</a>
            </article>
            <article class="card-stat">
                <h3>Total Transaksi Sewa</h3>
                <p class="angka-stat"><?php echo $total_transaksi; ?> Transaksi</p>
                <p class="keterangan-stat">Tercatat pada sistem</p>
                <a href="riwayat.php" class="link-stat">Lihat Riwayat &raquo;</a>
            </article>
            <?php if ($is_owner) { ?>
                <article class="card-stat">
                    <h3>Total Pendapatan</h3>
                    <p class="angka-stat">Rp <?php echo number_format($total_pendapatan, 0, ",", "."); ?></p>
                    <p class="keterangan-stat">Akumulasi seluruh transaksi</p>
                    <a href="riwayat.php" class="link-stat">Laporan Pendapatan &raquo;</a>
                </article>
            <?php } ?>
        </section>

        <section class="card">
            <h2>Menu Cepat</h2>
            <div class="grup-tombol">
                <a href="transaksi_tambah.php" class="btn btn-utama">+ Input Transaksi Sewa</a>
                <a href="kendaraan.php" class="btn btn-sekunder">Lihat Data Kendaraan</a>
                <?php if ($is_owner) { ?>
                    <a href="kendaraan_tambah.php" class="btn btn-sekunder">+ Tambah Kendaraan Baru</a>
                <?php } ?>
                <a href="riwayat.php" class="btn btn-sekunder">Riwayat &amp; Cetak Struk</a>
                <?php if ($is_owner) { ?>
                    <a href="users.php" class="btn btn-sekunder">Kelola Akun Pengguna</a>
                <?php } ?>
            </div>
        </section>

        <section class="card">
            <h2>Ringkasan Hak Akses Anda</h2>
            <?php if ($is_owner) { ?>
                <p>Anda login sebagai <strong>Owner</strong> dan memiliki akses penuh: mengelola seluruh data armada (tambah, ubah, hapus), melihat total pendapatan dan filter laporan tanggal, mencatat transaksi, serta mengelola akun Admin/Owner.</p>
            <?php } else { ?>
                <p>Anda login sebagai <strong>Admin</strong> dengan akses operasional: melihat dan mencari kendaraan, mengubah status stok (Tersedia/Tidak Tersedia saat kendaraan kembali), mencatat transaksi sewa, serta melihat riwayat dan mencetak struk.</p>
            <?php } ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar (D3 Teknik Informatika PNC)</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
