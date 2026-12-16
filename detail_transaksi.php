<?php
// detail_transaksi.php - Menampilkan detail 1 transaksi dan daftar kendaraannya (JOIN) + Cetak Struk
require_once "auth.php";
require_once "koneksi.php";

$id_raw = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

$transaksi = null;
$details   = [];

if ($id_raw !== "" && ctype_digit($id_raw)) {
    $id_trx = (int) $id_raw;

    // 1. Ambil data utama transaksi + nama petugas (JOIN users)
    $sql_trx = "SELECT t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total,
                       u.nama_lengkap AS nama_petugas
                FROM transaksi t
                JOIN users u ON t.id_user = u.id
                WHERE t.id_transaksi = ?";
    $stmt_trx = mysqli_prepare($koneksi, $sql_trx);
    if ($stmt_trx) {
        mysqli_stmt_bind_param($stmt_trx, "i", $id_trx);
        mysqli_stmt_execute($stmt_trx);
        $res_trx   = mysqli_stmt_get_result($stmt_trx);
        $transaksi = mysqli_fetch_assoc($res_trx);
        mysqli_stmt_close($stmt_trx);
    }