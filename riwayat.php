<?php
// riwayat.php - Menampilkan riwayat transaksi menggunakan JOIN + filter tanggal
require_once "auth.php";
require_once "koneksi.php";

$tgl_mulai   = isset($_GET["tgl_mulai"]) ? trim($_GET["tgl_mulai"]) : "";
$tgl_selesai = isset($_GET["tgl_selesai"]) ? trim($_GET["tgl_selesai"]) : "";

$daftar_transaksi = [];
$total_omzet      = 0;
$pesan_db         = "";

if ($tgl_mulai !== "" && $tgl_selesai !== "") {
    $sql = "SELECT t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total,
                   u.nama_lengkap AS nama_petugas,
                   COUNT(d.id_detail) AS jumlah_item
            FROM transaksi t
            JOIN users u ON t.id_user = u.id
            LEFT JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
            WHERE t.tanggal_sewa BETWEEN ? AND ?
            GROUP BY t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total, u.nama_lengkap
            ORDER BY t.id_transaksi DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $tgl_mulai, $tgl_selesai);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        while ($baris = mysqli_fetch_assoc($hasil)) {
            $daftar_transaksi[] = $baris;
            $total_omzet += (int) $baris["total"];
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    } else {
    $sql = "SELECT t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total,
                   u.nama_lengkap AS nama_petugas,
                   COUNT(d.id_detail) AS jumlah_item
            FROM transaksi t
            JOIN users u ON t.id_user = u.id
            LEFT JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
            GROUP BY t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total, u.nama_lengkap
            ORDER BY t.id_transaksi DESC";
    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        while ($baris = mysqli_fetch_assoc($hasil)) {
            $daftar_transaksi[] = $baris;
            $total_omzet += (int) $baris["total"];
        }
        mysqli_free_result($hasil);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>