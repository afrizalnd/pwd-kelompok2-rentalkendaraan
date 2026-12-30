<?php
require_once "auth.php";
wajib_owner();

$plat_nomor     = "";
$nama_kendaraan = "";
$jenis          = "";
$harga_per_hari = "";
$stok           = "Tersedia";
$errors         = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $plat_nomor     = isset($_POST["plat_nomor"]) ? trim($_POST["plat_nomor"]) : "";
    $nama_kendaraan = isset($_POST["nama_kendaraan"]) ? trim($_POST["nama_kendaraan"]) : "";
    $jenis          = isset($_POST["jenis"]) ? trim($_POST["jenis"]) : "";
    $harga_per_hari = isset($_POST["harga_per_hari"]) ? trim($_POST["harga_per_hari"]) : "";
    $stok           = isset($_POST["stok"]) ? trim($_POST["stok"]) : "";

    $daftar_jenis = ["Mobil", "Motor"];
    $daftar_stok  = ["Tersedia", "Tidak Tersedia"];

    if (empty($plat_nomor)) {
        $errors[] = "Plat nomor tidak boleh kosong.";
    } elseif (strlen($plat_nomor) > 20) {
        $errors[] = "Plat nomor maksimal 20 karakter.";
    }

    if (empty($nama_kendaraan)) {
        $errors[] = "Nama kendaraan tidak boleh kosong.";
    } elseif (strlen($nama_kendaraan) > 100) {
        $errors[] = "Nama kendaraan maksimal 100 karakter.";
    }

    if (empty($jenis) || !in_array($jenis, $daftar_jenis, true)) {
        $errors[] = "Jenis kendaraan wajib dipilih (Mobil atau Motor).";
    }

    if ($harga_per_hari === "" || !ctype_digit($harga_per_hari) || (int) $harga_per_hari <= 0) {
        $errors[] = "Harga per hari wajib diisi angka lebih dari 0.";
    }

    if (empty($stok) || !in_array($stok, $daftar_stok, true)) {
        $errors[] = "Status stok wajib dipilih (Tersedia atau Tidak Tersedia).";
    }

    if (empty($errors)) {
        require_once "koneksi.php";

        $sql_cek  = "SELECT id_kendaraan FROM kendaraan WHERE plat_nomor = ?";
        $stmt_cek = mysqli_prepare($koneksi, $sql_cek);
        if ($stmt_cek) {
            mysqli_stmt_bind_param($stmt_cek, "s", $plat_nomor);
            mysqli_stmt_execute($stmt_cek);
            $res_cek = mysqli_stmt_get_result($stmt_cek);
            $ada     = mysqli_num_rows($res_cek) > 0;
            mysqli_stmt_close($stmt_cek);

            if ($ada) {
                $errors[] = "Plat nomor tersebut sudah terdaftar.";
            } else {
                $harga_int = (int) $harga_per_hari;

                $sql  = "INSERT INTO kendaraan (plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok)
                         VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($koneksi, $sql);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssis", $plat_nomor, $nama_kendaraan, $jenis, $harga_int, $stok);
                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        mysqli_close($koneksi);
                        header("Location: kendaraan.php?status=ditambah");
                        exit;
                    } else {
                        $errors[] = "Gagal menyimpan ke database: " . mysqli_stmt_error($stmt);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
                }
            }
        } else {
            $errors[] = "Gagal memeriksa data: " . mysqli_error($koneksi);
        }
        mysqli_close($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card form-container">
            <h1>Tambah Data Kendaraan</h1>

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

            <form id="form-kendaraan" action="kendaraan_tambah.php" method="post">
                <div class="form-grup">
                    <label for="plat_nomor">Plat Nomor</label>
                    <input type="text" id="plat_nomor" name="plat_nomor" maxlength="20" value="<?php echo htmlspecialchars($plat_nomor); ?>" placeholder="Contoh: R 1234 XY">
                </div>

                <div class="form-grup">
                    <label for="nama_kendaraan">Nama Kendaraan</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" maxlength="100" value="<?php echo htmlspecialchars($nama_kendaraan); ?>" placeholder="Contoh: Toyota Avanza 1.5 G">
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
                    <input type="number" id="harga_per_hari" name="harga_per_hari" min="1" value="<?php echo htmlspecialchars($harga_per_hari); ?>" placeholder="Contoh: 300000">
                </div>

                <div class="form-grup">
                    <label for="stok">Status Stok</label>
                    <select id="stok" name="stok">
                        <option value="Tersedia" <?php if ($stok === "Tersedia") { echo "selected"; } ?>>Tersedia</option>
                        <option value="Tidak Tersedia" <?php if ($stok === "Tidak Tersedia") { echo "selected"; } ?>>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="grup-tombol">
                    <button type="submit" class="btn btn-utama">Simpan Kendaraan</button>
                    <a href="kendaraan.php" class="btn btn-sekunder">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>