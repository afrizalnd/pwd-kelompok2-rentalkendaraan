<?php
require_once "auth.php";
wajib_owner();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: kendaraan.php");
    exit;
}

$id_raw = isset($_POST["id_kendaraan"]) ? trim($_POST["id_kendaraan"]) : "";
if ($id_raw === "" || !ctype_digit($id_raw)) {
    header("Location: kendaraan.php?status=id_tidak_valid");
    exit;
}

$id_kendaraan = (int) $id_raw;
require_once "koneksi.php";

$status = "gagal_relasi";
$sql    = "DELETE FROM kendaraan WHERE id_kendaraan = ?";
$stmt   = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_kendaraan);
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $status = "terhapus";
        } else {
            $status = "tidak_ditemukan";
        }
    } else {
        $status = "gagal_relasi";
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($koneksi);
header("Location: kendaraan.php?status=" . $status);
exit;