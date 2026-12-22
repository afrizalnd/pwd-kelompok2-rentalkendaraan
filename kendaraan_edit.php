<?php
require_once "auth.php";
require_once "koneksi.php";

$id_raw = isset($_GET["id"]) ? trim($_GET["id"]) : (isset($_POST["id_kendaraan"]) ? trim($_POST["id_kendaraan"]) : "");

if ($id_raw === "" || !ctype_digit($id_raw)) {
    mysqli_close($koneksi);
    header("Location: kendaraan.php?status=id_tidak_valid");
    exit;
}

$id_kendaraan = (int) $id_raw;
$errors       = [];

$sql  = "SELECT id_kendaraan, plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok FROM kendaraan WHERE id_kendaraan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$data = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_kendaraan);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data  = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
}

if (!$data) {
    mysqli_close($koneksi);
    header("Location: kendaraan.php?status=tidak_ditemukan");
    exit;
}

$plat_nomor     = $data["plat_nomor"];
$nama_kendaraan = $data["nama_kendaraan"];
$jenis          = $data["jenis"];
$harga_per_hari = (string) $data["harga_per_hari"];
$stok           = $data["stok"];

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kendaraan | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card form-container">
            <h1>Ubah Data Kendaraan</h1>

            <?php if (!empty($errors)) { ?>
                <div class="alert alert-gagal">
                    <strong>Perbaiki kesalahan berikut:</strong>
                    <ul>
                        <?php foreach ($errors as $e) { ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <p id="pesan-js" class="alert alert-gagal" style="display: none;"></p>

            <form id="form-kendaraan" action="kendaraan_edit.php?id=<?php echo $id_kendaraan; ?>" method="post">
                <input type="hidden" name="id_kendaraan" value="<?php echo $id_kendaraan; ?>">

                <div class="form-grup">
                    <label for="plat_nomor">Plat Nomor</label>
                    <input type="text" id="plat_nomor" name="plat_nomor" maxlength="20" value="<?php echo htmlspecialchars($plat_nomor); ?>">
                </div>

                <div class="form-grup">
                    <label for="nama_kendaraan">Nama Kendaraan</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" maxlength="100" value="<?php echo htmlspecialchars($nama_kendaraan); ?>">
                </div>

                <div class="form-grup">
                    <label for="jenis">Jenis Kendaraan</label>
                    <select id="jenis" name="jenis">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Mobil" <?php if ($jenis === "Mobil") { echo "selected"; } ?>>Mobil</option>
                        <option value="Motor" <?php if ($jenis === "Motor") { echo "selected"; } ?>>Motor</option>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="harga_per_hari">Harga Sewa per Hari (Rp)</label>
                    <input type="number" id="harga_per_hari" name="harga_per_hari" min="1" value="<?php echo htmlspecialchars($harga_per_hari); ?>">
                </div>

                <div class="form-grup">
                    <label for="stok">Status Stok</label>
                    <select id="stok" name="stok">
                        <option value="Tersedia" <?php if ($stok === "Tersedia") { echo "selected"; } ?>>Tersedia</option>
                        <option value="Tidak Tersedia" <?php if ($stok === "Tidak Tersedia") { echo "selected"; } ?>>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="grup-tombol">
                    <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
                    <a href="kendaraan.php" class="btn btn-sekunder">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
</body>
</html>