<?php
require_once "auth.php";
require_once "koneksi.php";

$is_owner = ($_SESSION["role"] === "owner");

$id_raw = isset($_GET["id"]) ? trim($_GET["id"]) : (isset($_POST["id_kendaraan"]) ? trim($_POST["id_kendaraan"]) : "");

if ($id_raw === "" || !ctype_digit($id_raw)) {
    mysqli_close($koneksi);
    header("Location: kendaraan.php?status=id_tidak_valid");
    exit;
}

$id_kendaraan = (int) $id_raw;
$errors = [];

$sql = "SELECT id_kendaraan, plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok FROM kendaraan WHERE id_kendaraan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$data = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_kendaraan);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
}

if (!$data) {
    mysqli_close($koneksi);
    header("Location: kendaraan.php?status=tidak_ditemukan");
    exit;
}

$plat_nomor = $data["plat_nomor"];
$nama_kendaraan = $data["nama_kendaraan"];
$jenis = $data["jenis"];
$harga_per_hari = (string) $data["harga_per_hari"];
$stok = $data["stok"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $daftar_stok = ["Tersedia", "Tidak Tersedia"];
    $stok = isset($_POST["stok"]) ? trim($_POST["stok"]) : "";

    if (empty($stok) || !in_array($stok, $daftar_stok, true)) {
        $errors[] = "Status stok wajib dipilih (Tersedia atau Tidak Tersedia).";
    }
    
    if ($is_owner) {

        $plat_nomor = isset($_POST["plat_nomor"]) ? trim($_POST["plat_nomor"]) : "";
        $nama_kendaraan = isset($_POST["nama_kendaraan"]) ? trim($_POST["nama_kendaraan"]) : "";
        $jenis = isset($_POST["jenis"]) ? trim($_POST["jenis"]) : "";
        $harga_per_hari = isset($_POST["harga_per_hari"]) ? trim($_POST["harga_per_hari"]) : "";
        $daftar_jenis = ["Mobil", "Motor"];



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

    if (empty($errors)) {
        $sql_cek = "SELECT id_kendaraan FROM kendaraan WHERE plat_nomor = ? AND id_kendaraan != ?";
        $stmt_cek = mysqli_prepare($koneksi, $sql_cek);

        if ($stmt_cek) {
            mysqli_stmt_bind_param($stmt_cek, "si", $plat_nomor, $id_kendaraan);
            mysqli_stmt_execute($stmt_cek);
            $res_cek = mysqli_stmt_get_result($stmt_cek);
            $duplikat = mysqli_num_rows($res_cek) > 0;
            mysqli_stmt_close($stmt_cek);
            if ($duplikat) {
                $errors[] = "Plat nomor tersebut sudah digunakan kendaraan lain.";
            } else {
                $harga_int = (int) $harga_per_hari;

                $sql_upd = "UPDATE kendaraan
                         SET plat_nomor = ?, nama_kendaraan = ?, jenis = ?, harga_per_hari = ?, stok = ?
                         WHERE id_kendaraan = ?";
                $stmt_upd = mysqli_prepare($koneksi, $sql_upd);
                if ($stmt_upd) {
                    mysqli_stmt_bind_param($stmt_upd, "sssisi", $plat_nomor, $nama_kendaraan, $jenis, $harga_int, $stok, $id_kendaraan);
                    if (mysqli_stmt_execute($stmt_upd)) {
                        mysqli_stmt_close($stmt_upd);
                        mysqli_close($koneksi);
                        header("Location: kendaraan.php?status=diubah");
                        exit;
                    } else {
                        $errors[] = "Gagal memperbarui data: " . mysqli_stmt_error($stmt_upd);
                    }
                    mysqli_stmt_close($stmt_upd);
                } else {
                    $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
                }
            }
        
        } else {
                $errors[] = "Gagal memeriksa plat nomor: " . mysqli_error($koneksi);
            }
        }
    }else{
        if (empty($errors)) {
            $sql_upd  = "UPDATE kendaraan SET stok = ? WHERE id_kendaraan = ?";
            $stmt_upd = mysqli_prepare($koneksi, $sql_upd);
            if ($stmt_upd) {
                mysqli_stmt_bind_param($stmt_upd, "si", $stok, $id_kendaraan);
                if (mysqli_stmt_execute($stmt_upd)) {
                    mysqli_stmt_close($stmt_upd);
                    mysqli_close($koneksi);
                    header("Location: kendaraan.php?status=stok_diubah");
                    exit;
                } else {
                    $errors[] = "Gagal memperbarui status stok: " . mysqli_stmt_error($stmt_upd);
                }
                mysqli_stmt_close($stmt_upd);
            
            } else {
                $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
            }
        }
    }
}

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
            <h1><?php echo $is_owner ? "Ubah Data Kendaraan" : "Ubah Status Stok Kendaraan"; ?></h1>
            
            <?php if (!$is_owner) { ?>
                <p class="alert alert-info">Sebagai <strong>Admin</strong>, Anda hanya dapat mengubah status stok kendaraan (misalnya menjadi <strong>Tersedia</strong> saat kendaraan dikembalikan). Data identitas dan harga hanya dapat diubah oleh Owner.</p>
            <?php } ?>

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
                    <input type="text" id="plat_nomor" name="plat_nomor" maxlength="20"
                        value="<?php echo htmlspecialchars($plat_nomor); ?>" <?php if (!$is_owner) { echo "readonly"; } ?>>
                </div>

                <div class="form-grup">
                    <label for="nama_kendaraan">Nama Kendaraan</label>
                    <input type="text" id="nama_kendaraan" name="nama_kendaraan" maxlength="100"
                        value="<?php echo htmlspecialchars($nama_kendaraan); ?>" <?php if (!$is_owner) { echo "readonly"; } ?>>
                </div>

                <div class="form-grup">
                    <label for="jenis">Jenis Kendaraan</label>
                    <select id="jenis" name="jenis" <?php if (!$is_owner) { echo "disabled"; } ?>>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Mobil" <?php if ($jenis === "Mobil") {
                            echo "selected";
                        } ?>>Mobil</option>
                        <option value="Motor" <?php if ($jenis === "Motor") {
                            echo "selected";
                        } ?>>Motor</option>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="harga_per_hari">Harga Sewa per Hari (Rp)</label>
                    <input type="number" id="harga_per_hari" name="harga_per_hari" min="1"
                        value="<?php echo htmlspecialchars($harga_per_hari); ?>" <?php if (!$is_owner) { echo "readonly"; } ?>>
                </div>

                <div class="form-grup">
                    <label for="stok">Status Stok</label>
                    <select id="stok" name="stok">
                        <option value="Tersedia" <?php if ($stok === "Tersedia") {
                            echo "selected";
                        } ?>>Tersedia</option>
                        <option value="Tidak Tersedia" <?php if ($stok === "Tidak Tersedia") {
                            echo "selected";
                        } ?>>Tidak
                            Tersedia</option>
                    </select>
                </div>

                <div class="grup-tombol">
                    <button type="submit" class="btn btn-utama"><?php echo $is_owner ? "Simpan Perubahan" : "Simpan Status Stok"; ?></button>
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