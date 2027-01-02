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