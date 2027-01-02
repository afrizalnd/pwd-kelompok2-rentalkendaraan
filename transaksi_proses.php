<?php
// transaksi_proses.php - Validasi server, INSERT transaksi & detail_transaksi, ubah status stok
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: transaksi_tambah.php");
    exit;
}

$tanggal_sewa  = isset($_POST["tanggal_sewa"]) ? trim($_POST["tanggal_sewa"]) : "";
$nama_penyewa  = isset($_POST["nama_penyewa"]) ? trim($_POST["nama_penyewa"]) : "";
$no_hp_penyewa = isset($_POST["no_hp_penyewa"]) ? trim($_POST["no_hp_penyewa"]) : "";
$list_id       = isset($_POST["id_kendaraan"]) && is_array($_POST["id_kendaraan"]) ? $_POST["id_kendaraan"] : [];
$list_jumlah   = isset($_POST["jumlah"]) && is_array($_POST["jumlah"]) ? $_POST["jumlah"] : [];

$errors = [];

if (empty($tanggal_sewa)) {
    $errors[] = "Tanggal sewa wajib diisi.";
}

if (empty($nama_penyewa)) {
    $errors[] = "Nama penyewa tidak boleh kosong.";
} elseif (strlen($nama_penyewa) > 100) {
    $errors[] = "Nama penyewa maksimal 100 karakter.";
}

if (empty($no_hp_penyewa)) {
    $errors[] = "Nomor HP penyewa tidak boleh kosong.";
} elseif (!ctype_digit($no_hp_penyewa)) {
    $errors[] = "Nomor HP penyewa hanya boleh berisi angka.";
} elseif (strlen($no_hp_penyewa) < 10 || strlen($no_hp_penyewa) > 15) {
    $errors[] = "Nomor HP penyewa harus terdiri dari 10 sampai 15 digit.";
}

if (count($list_id) === 0 || count($list_id) !== count($list_jumlah)) {
    $errors[] = "Minimal harus memilih satu kendaraan untuk disewa.";
}

$item_valid  = [];
$total       = 0;
$pesan_db    = "";
$id_terpilih = [];

if (empty($errors)) {
    require_once "koneksi.php";

    $sql_harga  = "SELECT id_kendaraan, nama_kendaraan, harga_per_hari, stok FROM kendaraan WHERE id_kendaraan = ?";
    $stmt_harga = mysqli_prepare($koneksi, $sql_harga);

    if ($stmt_harga) {
        for ($i = 0; $i < count($list_id); $i++) {
            $id_k_raw = trim($list_id[$i]);
            $jml_raw  = trim($list_jumlah[$i]);

            if ($id_k_raw === "" || !ctype_digit($id_k_raw)) {
                $errors[] = "Baris ke-" . ($i + 1) . ": kendaraan wajib dipilih.";
                continue;
            }
            if ($jml_raw === "" || !ctype_digit($jml_raw) || (int) $jml_raw <= 0) {
                $errors[] = "Baris ke-" . ($i + 1) . ": lama sewa harus angka lebih dari 0.";
                continue;
            }

            $id_k_int = (int) $id_k_raw;
            $jml_int  = (int) $jml_raw;

            if (in_array($id_k_int, $id_terpilih, true)) {
                $errors[] = "Baris ke-" . ($i + 1) . ": kendaraan yang sama tidak boleh dipilih dua kali dalam satu transaksi.";
                continue;
            }
            $id_terpilih[] = $id_k_int;

            mysqli_stmt_bind_param($stmt_harga, "i", $id_k_int);
            mysqli_stmt_execute($stmt_harga);
            $res_k  = mysqli_stmt_get_result($stmt_harga);
            $data_k = mysqli_fetch_assoc($res_k);

            if (!$data_k) {
                $errors[] = "Baris ke-" . ($i + 1) . ": data kendaraan tidak ditemukan.";
            } elseif ($data_k["stok"] !== "Tersedia") {
                $errors[] = "Baris ke-" . ($i + 1) . ": kendaraan " . $data_k["nama_kendaraan"] . " sedang tidak tersedia.";
            } else {
                $harga_asli = (int) $data_k["harga_per_hari"];
                $subtotal   = $harga_asli * $jml_int;
                $total      = $total + $subtotal;

                $item_valid[] = [
                    "id_kendaraan"   => $id_k_int,
                    "harga_per_hari" => $harga_asli,
                    "jumlah"         => $jml_int,
                    "subtotal"       => $subtotal
                ];
            }
        }
        mysqli_stmt_close($stmt_harga);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    // Simpan ke transaksi, detail_transaksi, lalu ubah stok menjadi Tidak Tersedia
    if (empty($errors) && $pesan_db === "" && count($item_valid) > 0) {
        $id_user = (int) $_SESSION["user_id"];

        $sql_trx  = "INSERT INTO transaksi (tanggal_sewa, nama_penyewa, no_hp_penyewa, id_user, total)
                     VALUES (?, ?, ?, ?, ?)";
        $stmt_trx = mysqli_prepare($koneksi, $sql_trx);

        if ($stmt_trx) {
            mysqli_stmt_bind_param($stmt_trx, "sssii", $tanggal_sewa, $nama_penyewa, $no_hp_penyewa, $id_user, $total);
            if (mysqli_stmt_execute($stmt_trx)) {
                $id_transaksi_baru = mysqli_insert_id($koneksi);
                mysqli_stmt_close($stmt_trx);

                $sql_det   = "INSERT INTO detail_transaksi (id_transaksi, id_kendaraan, harga_per_hari, jumlah, subtotal)
                              VALUES (?, ?, ?, ?, ?)";
                $stmt_det  = mysqli_prepare($koneksi, $sql_det);

                $sql_stok  = "UPDATE kendaraan SET stok = 'Tidak Tersedia' WHERE id_kendaraan = ?";
                $stmt_stok = mysqli_prepare($koneksi, $sql_stok);

                $semua_detail_ok = true;
                if ($stmt_det && $stmt_stok) {
                    foreach ($item_valid as $it) {
                        $id_k_det    = $it["id_kendaraan"];
                        $harga_det   = $it["harga_per_hari"];
                        $jumlah_det  = $it["jumlah"];
                        $subtotal_dt = $it["subtotal"];

                        mysqli_stmt_bind_param($stmt_det, "iiiii", $id_transaksi_baru, $id_k_det, $harga_det, $jumlah_det, $subtotal_dt);
                        if (!mysqli_stmt_execute($stmt_det)) {
                            $semua_detail_ok = false;
                            $pesan_db = mysqli_stmt_error($stmt_det);
                            break;
                        }

                        mysqli_stmt_bind_param($stmt_stok, "i", $id_k_det);
                        mysqli_stmt_execute($stmt_stok);
                    }
                    mysqli_stmt_close($stmt_det);
                    mysqli_stmt_close($stmt_stok);
                } else {
                    $semua_detail_ok = false;
                    $pesan_db = mysqli_error($koneksi);
                }

                if ($semua_detail_ok) {
                    mysqli_close($koneksi);
                    header("Location: detail_transaksi.php?id=" . $id_transaksi_baru . "&status=sukses");
                    exit;
                }
            } else {
                $pesan_db = mysqli_stmt_error($stmt_trx);
                mysqli_stmt_close($stmt_trx);
            }
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    }

    mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gagal Menyimpan Transaksi | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card form-container">
            <?php if (!empty($errors)) { ?>
                <h1>Data Transaksi Tidak Valid</h1>
                <div class="alert alert-gagal">
                    <p>Transaksi belum dapat disimpan. Perbaiki kesalahan berikut:</p>
                    <ul>
                        <?php foreach ($errors as $e) { ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } else { ?>
                <h1>Transaksi Gagal Disimpan</h1>
                <p class="alert alert-gagal">Terjadi kesalahan database: <?php echo htmlspecialchars($pesan_db); ?></p>
            <?php } ?>
            <p><a href="javascript:history.back()" class="btn btn-sekunder">&laquo; Kembali dan Perbaiki Data</a></p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
</body>
</html>