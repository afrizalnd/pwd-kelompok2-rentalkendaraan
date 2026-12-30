<?php
require_once "auth.php";
require_once "koneksi.php";

$is_owner = ($_SESSION["role"] === "owner");

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

$daftar_kendaraan = [];
$pesan_db         = "";

if ($cari !== "") {
    $kata_like = "%" . $cari . "%";
    $sql  = "SELECT id_kendaraan, plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok
             FROM kendaraan
             WHERE nama_kendaraan LIKE ? OR plat_nomor LIKE ? OR jenis LIKE ?
             ORDER BY id_kendaraan DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $kata_like, $kata_like, $kata_like);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        while ($baris = mysqli_fetch_assoc($hasil)) {
            $daftar_kendaraan[] = $baris;
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
} else {
    $sql   = "SELECT id_kendaraan, plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok
              FROM kendaraan
              ORDER BY id_kendaraan DESC";
    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        while ($baris = mysqli_fetch_assoc($hasil)) {
            $daftar_kendaraan[] = $baris;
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
    <title>Data Kendaraan | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card">
            <div class="kepala-seksi">
                <h1>Data Master Kendaraan</h1>
                <?php if ($is_owner) { ?>
                    <a href="kendaraan_tambah.php" class="btn btn-utama">+ Tambah Kendaraan</a>
                <?php } ?>
            </div>

            <?php if ($status === "ditambah") { ?>
                <p class="alert alert-sukses">Data kendaraan berhasil ditambahkan.</p>
            <?php } elseif ($status === "diubah") { ?>
                <p class="alert alert-sukses">Data kendaraan berhasil diperbarui.</p>
                
            <?php } elseif ($status === "stok_diubah") { ?>
                <p class="alert alert-sukses">Status stok kendaraan berhasil diperbarui.</p>
                
            <?php } elseif ($status === "terhapus") { ?>
                <p class="alert alert-sukses">Data kendaraan berhasil dihapus.</p>
            <?php } elseif ($status === "gagal_relasi") { ?>
                <p class="alert alert-gagal">Kendaraan tidak dapat dihapus karena sudah tercatat pada riwayat transaksi.</p>
            <?php } elseif ($status === "tidak_ditemukan") { ?>
                <p class="alert alert-gagal">Data kendaraan tidak ditemukan.</p>
            <?php } elseif ($status === "id_tidak_valid") { ?>
                <p class="alert alert-gagal">ID kendaraan tidak valid.</p>
            <?php } ?>

            <form action="kendaraan.php" method="get" class="form-cari">
                <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>"
                    placeholder="Cari nama kendaraan, plat nomor, atau jenis...">
                <button type="submit" class="btn btn-utama">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="kendaraan.php" class="btn btn-sekunder">Reset</a>
                <?php } ?>
            </form>



            <?php if ($pesan_db !== "") { ?>
                <p class="alert alert-gagal">Gagal membaca data: <?php echo htmlspecialchars($pesan_db); ?></p>
            <?php } elseif (count($daftar_kendaraan) === 0) { ?>
                <p>Belum ada data kendaraan yang sesuai.</p>
            <?php } else { ?>
                <p class="info-jumlah">Jumlah kendaraan: <strong><?php echo count($daftar_kendaraan); ?></strong></p>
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
                            <?php $no = 1;
                            foreach ($daftar_kendaraan as $k) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($k["plat_nomor"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($k["nama_kendaraan"]); ?></td>
                                    <td><?php echo htmlspecialchars($k["jenis"]); ?></td>
                                    <td>Rp <?php echo number_format((int) $k["harga_per_hari"], 0, ",", "."); ?></td>
                                    
                                    <td>
                                        <span class="badge-stok <?php echo ($k['stok'] === 'Tersedia') ? 'badge-tersedia' : 'badge-kosong'; ?>">
                                            <?php echo htmlspecialchars($k["stok"]); ?>
                                        </span>
                                    </td>
                                    
                                    <td class="kolom-aksi">
                                        <?php if ($is_owner) { ?>
                                            <a href="kendaraan_edit.php?id=<?php echo (int) $k["id_kendaraan"]; ?>"
                                                class="btn-kecil btn-edit">Ubah</a>
                                            <form class="form-inline" action="kendaraan_hapus.php" method="post"
                                                onsubmit="return confirm('Yakin ingin menghapus data kendaraan ini?');">
                                                <input type="hidden" name="id_kendaraan"
                                                    value="<?php echo (int) $k["id_kendaraan"]; ?>">
                                                <button type="submit" class="btn-kecil btn-hapus">Hapus</button>
                                            </form>
                                        <?php } else { ?>
                                            <a href="kendaraan_edit.php?id=<?php echo (int) $k["id_kendaraan"]; ?>" class="btn-kecil btn-edit">Ubah Stok</a>
                                        <?php } ?>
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