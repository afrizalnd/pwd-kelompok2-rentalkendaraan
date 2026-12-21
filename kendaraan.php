<?php
session_start();
if (!isset($_SESSION["nama_lengkap"])) {
    header("Location: login.php");
    exit;
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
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

            <?php if ($status === "ditambah") { ?>
                <p class="alert alert-sukses">Data kendaraan berhasil ditambahkan.</p>
            <?php } elseif ($status === "diubah") { ?>
                <p class="alert alert-sukses">Data kendaraan berhasil diperbarui.</p>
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
                                    <td><?php echo htmlspecialchars($k["stok"]); ?></td>
                                    <td class="kolom-aksi">
                                        <a href="kendaraan_edit.php?id=<?php echo (int) $k["id_kendaraan"]; ?>"
                                            class="btn-kecil btn-edit">Ubah</a>
                                        <form class="form-inline" action="kendaraan_hapus.php" method="post"
                                            onsubmit="return confirm('Yakin ingin menghapus data kendaraan ini?');">
                                            <input type="hidden" name="id_kendaraan"
                                                value="<?php echo (int) $k["id_kendaraan"]; ?>">
                                            <button type="submit" class="btn-kecil btn-hapus">Hapus</button>
                                        </form>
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
</body>

</html>