<?php
session_start();
if (!isset($_SESSION["nama_lengkap"])) {
    header("Location: login.php");
    exit;
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari   = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card">
            <div class="kepala-seksi">
                <h1>Data Master Kendaraan</h1>
                <a href="kendaraan_tambah.php" class="btn btn-utama">+ Tambah Kendaraan</a>
            </div>

            <form action="kendaraan.php" method="get" class="form-cari">
                <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari nama kendaraan, plat nomor, atau jenis...">
                <button type="submit" class="btn btn-utama">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="kendaraan.php" class="btn btn-sekunder">Reset</a>
                <?php } ?>
            </form>

            <div class="tabel-responsif">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Plat Nomor</th>
                            <th>Nama Kendaraan</th>
                            <th>Jenis</th>
                            <th>Harga / Hari</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="7">Belum ada data kendaraan yang ditampilkan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
</body>
</html>