<?php
// transaksi_tambah.php - Form input transaksi rental multi-item (>1 kendaraan) dengan hitung otomatis JS
require_once "auth.php";
require_once "koneksi.php";

$is_owner = ($_SESSION["role"] === "owner");

$daftar_kendaraan = [];
$sql = "SELECT id_kendaraan, plat_nomor, nama_kendaraan, jenis, harga_per_hari, stok
        FROM kendaraan
        WHERE stok = 'Tersedia'
        ORDER BY nama_kendaraan ASC";
$hasil = mysqli_query($koneksi, $sql);
if ($hasil) {
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar_kendaraan[] = $baris;
    }
    mysqli_free_result($hasil);
}
mysqli_close($koneksi);

$tanggal_hari_ini = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi Sewa | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card">
            <h1>Input Transaksi Rental Kendaraan</h1>
            <p class="subjudul">Anda dapat menambahkan lebih dari satu kendaraan dalam satu transaksi sewa. Status kendaraan yang disewa akan otomatis berubah menjadi <strong>Tidak Tersedia</strong>.</p>

            <p id="pesan-js" class="alert alert-gagal" style="display: none;"></p>

            <?php if (count($daftar_kendaraan) === 0) { ?>
                <p class="alert alert-gagal">
                    Belum ada kendaraan dengan status Tersedia.
                    <?php if ($is_owner) { ?>
                        Silakan tambah armada baru atau ubah status stok kendaraan menjadi Tersedia.
                    <?php } else { ?>
                        Silakan ubah status stok kendaraan yang sudah dikembalikan, atau hubungi Owner untuk menambah armada.
                    <?php } ?>
                </p>
                <div class="grup-tombol">
                    <?php if ($is_owner) { ?>
                        <a href="kendaraan_tambah.php" class="btn btn-utama">+ Tambah Kendaraan</a>
                    <?php } ?>
                    <a href="kendaraan.php" class="btn btn-sekunder">Lihat Data Kendaraan</a>
                </div>
            <?php } else { ?>

            <form id="form-transaksi" action="transaksi_proses.php" method="post">
                    <div class="grid-2-kolom">
                        <div class="form-grup">
                            <label for="tanggal_sewa">Tanggal Sewa</label>
                            <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="<?php echo $tanggal_hari_ini; ?>">
                        </div>
                        <div class="form-grup">
                            <label for="nama_penyewa">Nama Penyewa</label>
                            <input type="text" id="nama_penyewa" name="nama_penyewa" maxlength="100" placeholder="Contoh: Budi Santoso">
                        </div>
                        <div class="form-grup">
                            <label for="no_hp_penyewa">Nomor HP Penyewa</label>
                            <input type="text" id="no_hp_penyewa" name="no_hp_penyewa" maxlength="20" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="form-grup">
                            <label>Petugas Pencatat</label>
                            <input type="text" value="<?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?>" readonly>
                        </div>
                    </div>

                    <hr class="pemisah">

                    <div class="kepala-seksi">
                        <h2>Rincian Kendaraan Disewa</h2>
                        <button type="button" id="btn-tambah-baris" class="btn btn-sekunder">+ Tambah Baris Kendaraan</button>
                    </div>

                    <div class="tabel-responsif">
                        <table id="tabel-item">
                            <thead>
                                <tr>
                                    <th>Pilih Kendaraan</th>
                                    <th>Harga / Hari</th>
                                    <th>Lama Sewa (Hari)</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-item">
                                <tr class="baris-item">
                                    <td>
                                        <select name="id_kendaraan[]" class="pilih-kendaraan">
                                            <option value="" data-harga="0">-- Pilih Kendaraan --</option>
                                            <?php foreach ($daftar_kendaraan as $k) { ?>
                                                <option value="<?php echo (int) $k["id_kendaraan"]; ?>" data-harga="<?php echo (int) $k["harga_per_hari"]; ?>">
                                                    <?php echo htmlspecialchars($k["nama_kendaraan"] . " (" . $k["plat_nomor"] . ") - " . $k["stok"]); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="tampil-harga" value="Rp 0" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="jumlah[]" class="input-jumlah" min="1" value="1">
                                    </td>
                                    <td>
                                        <input type="text" class="tampil-subtotal" value="Rp 0" readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-kecil btn-hapus btn-hapus-baris">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="kotak-total">
                        <span>Total Biaya Sewa:</span>
                        <strong id="tampil-total">Rp 0</strong>
                    </div>

                    <div class="grup-tombol">
                        <button type="submit" class="btn btn-utama">Simpan Transaksi</button>
                        <a href="riwayat.php" class="btn btn-sekunder">Lihat Riwayat</a>
                    </div>
                </form>
            <?php } ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 RentalKu - Project Kelompok Pemrograman Web Dasar</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>