<?php
// transaksi_tambah.php - Form input transaksi rental multi-item (>1 kendaraan) dengan hitung otomatis JS
require_once "auth.php";
require_once "koneksi.php";

$is_owner = ($_SESSION["role"] === "owner");

$daftar_kendaraan = [];
$sql = "SELECT id_kendaraan, plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok
        FROM kendaraan
        WHERE stok = 'Tersedia'
        ORDER BY nama_kendaraan ASC";
$hasil = mysqli_query($koneksi, $sql);
if ($hasil) {
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar_kendaraan[] = $baris;
    }
    mysqli_free_result($hasil);
}
mysqli_close($koneksi);

$tanggal_hari_ini = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi Sewa | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card">
            <h1>Input Transaksi Rental Kendaraan</h1>
            <p class="subjudul">Anda dapat menambahkan lebih dari satu kendaraan dalam satu transaksi sewa. Status kendaraan yang disewa akan otomatis berubah menjadi <strong>Tidak Tersedia</strong>.</p>

            <p id="pesan-js" class="alert alert-gagal" style="display: none;"></p>

            <?php if (count($daftar_kendaraan) === 0) { ?>
                <p class="alert alert-gagal">
                    Belum ada kendaraan dengan status Tersedia.
                    <?php if ($is_owner) { ?>
                        Silakan tambah armada baru atau ubah status stok kendaraan menjadi Tersedia.
                    <?php } else { ?>
                        Silakan ubah status stok kendaraan yang sudah dikembalikan, atau hubungi Owner untuk menambah armada.
                    <?php } ?>
                </p>
                <div class="grup-tombol">
                    <?php if ($is_owner) { ?>
                        <a href="kendaraan_tambah.php" class="btn btn-utama">+ Tambah Kendaraan</a>
                    <?php } ?>
                    <a href="kendaraan.php" class="btn btn-sekunder">Lihat Data Kendaraan</a>
                </div>
            <?php } else { ?>