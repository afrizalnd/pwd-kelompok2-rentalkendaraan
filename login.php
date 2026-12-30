<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Rental Kendaraan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-login">
    <main class="kotak-login">
        <h1>RentalKu</h1>
        <p class="subjudul">Sistem Manajemen Rental Kendaraan</p>

        <?php if ($error !== "") { ?>
            <p class="alert alert-gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="alert alert-sukses">Anda berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="alert alert-gagal">Silakan login terlebih dahulu untuk mengakses halaman tersebut.</p>
        <?php } ?>

        <p id="pesan-js" class="alert alert-gagal" style="display: none;"></p>

        <form id="form-login" action="proses_login.php" method="post">
            <div class="form-grup">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="50" placeholder="Masukkan username" autofocus>
            </div>
            <div class="form-grup">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" maxlength="100" placeholder="Masukkan password">
            </div>
            <button type="submit" name="login" class="btn btn-utama btn-penuh">Login</button>
        </form>
        <p class="catatan" style="text-align: center;">
            Jika belum memiliki akun, silakan hubungi Administrator.
        </p>
    </main>

    <script src="script.js"></script>
</body>
</html>
