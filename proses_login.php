<?php
// proses_login.php - Memeriksa username, password, dan menyimpan role ke session
mysqli_report(MYSQLI_REPORT_OFF);
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["login"])) {
    header("Location: login.php");
    exit;
}

$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($username === "" || $password === "") {
    $_SESSION["login_error"] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

$sql  = "SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    $err_db = mysqli_error($koneksi);
    mysqli_close($koneksi);
    $_SESSION["login_error"] = "Kesalahan database (" . $err_db . "). Pastikan file database/database.sql terbaru sudah di-import.";
    header("Location: login.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$user  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($user && password_verify($password, $user["password"])) {
    if ($user["role"] !== "owner" && $user["role"] !== "admin") {
        $_SESSION["login_error"] = "Role akun tidak valid. Hubungi Owner untuk memeriksa kolom role di database.";
        header("Location: login.php");
        exit;
    }

    session_regenerate_id(true);
    $_SESSION["user_id"]      = (int) $user["id"];
    $_SESSION["username"]     = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];
    $_SESSION["role"]         = $user["role"];
    header("Location: index.php");
    exit;
}

$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;