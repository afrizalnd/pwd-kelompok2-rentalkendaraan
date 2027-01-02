<?php
// riwayat.php - Menampilkan riwayat transaksi (JOIN); filter tanggal & total pendapatan khusus Owner
require_once "auth.php";
require_once "koneksi.php";

$is_owner    = ($_SESSION["role"] === "owner");
$tgl_mulai   = ($is_owner && isset($_GET["tgl_mulai"])) ? trim($_GET["tgl_mulai"]) : "";
$tgl_selesai = ($is_owner && isset($_GET["tgl_selesai"])) ? trim($_GET["tgl_selesai"]) : "";

$daftar_transaksi = [];
$total_omzet      = 0;
$pesan_db         = "";

if ($is_owner && $tgl_mulai !== "" && $tgl_selesai !== "") {
    $sql = "SELECT t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total,
                   u.nama_lengkap AS nama_petugas,
                   COUNT(d.id_detail) AS jumlah_item
            FROM transaksi t
            JOIN users u ON t.id_user = u.id
            LEFT JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
            WHERE t.tanggal_sewa BETWEEN ? AND ?
            GROUP BY t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total, u.nama_lengkap
            ORDER BY t.id_transaksi DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $tgl_mulai, $tgl_selesai);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        while ($baris = mysqli_fetch_assoc($hasil)) {
            $daftar_transaksi[] = $baris;
            $total_omzet += (int) $baris["total"];
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
} else {
    $sql = "SELECT t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total,
                   u.nama_lengkap AS nama_petugas,
                   COUNT(d.id_detail) AS jumlah_item
            FROM transaksi t
            JOIN users u ON t.id_user = u.id
            LEFT JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
            GROUP BY t.id_transaksi, t.tanggal_sewa, t.nama_penyewa, t.no_hp_penyewa, t.total, u.nama_lengkap
            ORDER BY t.id_transaksi DESC";
    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        while ($baris = mysqli_fetch_assoc($hasil)) {
            $daftar_transaksi[] = $baris;
            $total_omzet += (int) $baris["total"];
        }
        mysqli_free_result($hasil);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card">
            <div class="kepala-seksi">
                <h1>Riwayat Transaksi Rental</h1>
                <a href="transaksi_tambah.php" class="btn btn-utama">+ Transaksi Baru</a>
            </div>

           <?php if ($is_owner) { ?>
                <!-- Filter Laporan Berdasarkan Tanggal (Khusus Owner) -->
                <form action="riwayat.php" method="get" class="form-filter">
                    <div class="filter-item">
                        <label for="tgl_mulai">Dari Tanggal</label>
                        <input type="date" id="tgl_mulai" name="tgl_mulai" value="<?php echo htmlspecialchars($tgl_mulai); ?>">
                    </div>
                    <div class="filter-item">
                        <label for="tgl_selesai">Sampai Tanggal</label>
                        <input type="date" id="tgl_selesai" name="tgl_selesai" value="<?php echo htmlspecialchars($tgl_selesai); ?>">
                    </div>
                    <div class="filter-aksi">
                        <button type="submit" class="btn btn-utama">Filter</button>
                        <?php if ($tgl_mulai !== "" || $tgl_selesai !== "") { ?>
                            <a href="riwayat.php" class="btn btn-sekunder">Reset</a>
                        <?php } ?>
                    </div>
                </form>
            <?php } ?>

            <?php if ($pesan_db !== "") { ?>
                <p class="alert alert-gagal">Gagal membaca riwayat: <?php echo htmlspecialchars($pesan_db); ?></p>
            <?php } elseif (count($daftar_transaksi) === 0) { ?>
                <p>Belum ada data transaksi pada rentang tersebut.</p>
            <?php } else { ?>
                <p class="info-jumlah">
                    Jumlah transaksi: <strong><?php echo count($daftar_transaksi); ?></strong>
                    <?php if ($is_owner) { ?>
                        | Total Pendapatan: <strong>Rp <?php echo number_format($total_omzet, 0, ",", "."); ?></strong>
                    <?php } ?>
                </p>
                <div class="tabel-responsif">

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Trx</th>
                                <th>Tanggal Sewa</th>
                                <th>Nama Penyewa</th>
                                <th>No. HP</th>
                                <th>Petugas</th>
                                <th>Jml Item</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($daftar_transaksi as $t) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>#TRX-<?php echo (int) $t["id_transaksi"]; ?></td>
                                    <td><?php echo htmlspecialchars($t["tanggal_sewa"]); ?></td>
                                    <td><?php echo htmlspecialchars($t["nama_penyewa"]); ?></td>
                                    <td><?php echo htmlspecialchars($t["no_hp_penyewa"]); ?></td>
                                    <td><?php echo htmlspecialchars($t["nama_petugas"]); ?></td>
                                    <td><?php echo (int) $t["jumlah_item"]; ?> kendaraan</td>
                                    <td><strong>Rp <?php echo number_format((int) $t["total"], 0, ",", "."); ?></strong></td>
                                    <td>
                                        <a href="detail_transaksi.php?id=<?php echo (int) $t["id_transaksi"]; ?>" class="btn-kecil btn-edit">Lihat Detail</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>