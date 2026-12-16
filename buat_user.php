<?php
require_once "koneksi.php";

$username     = "admin";
$password     = "admin123";
$nama_lengkap = "Administrator Rental";

$sql  = "SELECT id FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Error query: " . htmlspecialchars(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil     = mysqli_stmt_get_result($stmt);
$sudah_ada = mysqli_num_rows($hasil) > 0;
mysqli_stmt_close($stmt);

if ($sudah_ada) {
    $pesan = "Akun 'admin' sudah ada di database. Silakan langsung login.";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql  = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Akun berhasil dibuat! Username: admin | Password: admin123";
    } else {
        $pesan = "Gagal membuat akun: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($koneksi);
echo htmlspecialchars($pesan) . ' <br><br><a href="login.php">Buka Halaman Login &raquo;</a>';