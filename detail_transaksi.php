<?php
// detail_transaksi.php - Menampilkan detail 1 transaksi dan daftar kendaraannya (JOIN) + Cetak Struk
require_once "auth.php";
require_once "koneksi.php";

$id_raw = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

$transaksi = null;
$details   = [];

if ($id_raw !== "" && ctype_digit($id_raw)) {
    $id_trx = (int) $id_raw;

    // 1. Ambil data utama transaksi + nama petugas (JOIN users)
    $sql_trx = "SELECT t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total,
                       u.nama_lengkap AS nama_petugas
                FROM transaksi t
                JOIN users u ON t.id_user = u.id
                WHERE t.id_transaksi = ?";
    $stmt_trx = mysqli_prepare($koneksi, $sql_trx);
    if ($stmt_trx) {
        mysqli_stmt_bind_param($stmt_trx, "i", $id_trx);
        mysqli_stmt_execute($stmt_trx);
        $res_trx   = mysqli_stmt_get_result($stmt_trx);
        $transaksi = mysqli_fetch_assoc($res_trx);
        mysqli_stmt_close($stmt_trx);
    }

    // 2. Ambil rincian item transaksi + info kendaraan (JOIN kendaraan)
    if ($transaksi) {
        $sql_det = "SELECT d.id_detail, d.harga_per_hari, d.jumlah, d.subtotal,
                           k.plat_nomor, k.nama_kendaraan, k.jenis
                    FROM detail_transaksi d
                    JOIN kendaraan k ON d.id_kendaraan = k.id_kendaraan
                    WHERE d.id_transaksi = ?
                    ORDER BY d.id_detail ASC";
        $stmt_det = mysqli_prepare($koneksi, $sql_det);
        if ($stmt_det) {
            mysqli_stmt_bind_param($stmt_det, "i", $id_trx);
            mysqli_stmt_execute($stmt_det);
            $res_det = mysqli_stmt_get_result($stmt_det);
            while ($baris = mysqli_fetch_assoc($res_det)) {
                $details[] = $baris;
            }
            mysqli_stmt_close($stmt_det);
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
    <title>Detail Transaksi | RentalKu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card struk-area">
            <?php if ($status === "sukses") { ?>
                <p class="alert alert-sukses no-print">Transaksi rental berhasil disimpan ke database!</p>
            <?php } ?>

            <?php if (!$transaksi) { ?>
                <h1>Detail Transaksi</h1>
                <p class="alert alert-gagal">Data transaksi tidak ditemukan atau ID tidak valid.</p>
                <a href="riwayat.php" class="btn btn-sekunder">&laquo; Kembali ke Riwayat</a>
            <?php } else { ?>
                <div class="kepala-seksi">
                    <div>
                        <h1>Struk Detail Transaksi #TRX-<?php echo (int) $transaksi["id_transaksi"]; ?></h1>
                        <p class="subjudul">RentalKu - Layanan Penyewaan Kendaraan</p>
                    </div>
                    <div class="grup-tombol no-print">
                        <button type="button" id="btn-cetak" class="btn btn-utama">Cetak Struk</button>
                        <a href="riwayat.php" class="btn btn-sekunder">&laquo; Kembali</a>
                    </div>
                </div>

                <table class="tabel-info">
                    <tr>
                        <th>ID Transaksi</th>
                        <td>: #TRX-<?php echo (int) $transaksi["id_transaksi"]; ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Sewa</th>
                        <td>: <?php echo htmlspecialchars($transaksi["tanggal_sewa"]); ?></td>
                    </tr>
                    <tr>
                        <th>Nama Penyewa</th>
                        <td>: <?php echo htmlspecialchars($transaksi["nama_penyewa"]); ?></td>
                    </tr>
                    <tr>
                        <th>Nomor HP</th>
                        <td>: <?php echo htmlspecialchars($transaksi["no_hp_penyewa"]); ?></td>
                    </tr>
                    <tr>
                        <th>Petugas Pencatat</th>
                        <td>: <?php echo htmlspecialchars($transaksi["nama_petugas"]); ?></td>
                    </tr>
                </table>

                <h2>Rincian Kendaraan Disewa</h2>
                <div class="tabel-responsif">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Plat Nomor</th>
                                <th>Nama Kendaraan</th>
                                <th>Jenis</th>
                                <th>Harga / Hari</th>
                                <th>Lama Sewa</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($details as $d) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($d["plat_nomor"]); ?></td>
                                    <td><?php echo htmlspecialchars($d["nama_kendaraan"]); ?></td>
                                    <td><?php echo htmlspecialchars($d["jenis"]); ?></td>
                                    <td>Rp <?php echo number_format((int) $d["harga_per_hari"], 0, ",", "."); ?></td>
                                    <td><?php echo (int) $d["jumlah"]; ?> hari</td>
                                    <td>Rp <?php echo number_format((int) $d["subtotal"], 0, ",", "."); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" style="text-align: right;">TOTAL BAYAR</th>
                                <th>Rp <?php echo number_format((int) $transaksi["total"], 0, ",", "."); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php } ?>
        </section>
    </main>

    <footer class="no-print">
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>