<?php
require_once "auth.php";
wajib_owner();
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$daftar_user = [];
$pesan_db = "";

$sql = "SELECT id, username, nama_lengkap, role, created_at FROM users ORDER BY id ASC";
$hasil = mysqli_query($koneksi, $sql);
if ($hasil) {
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar_user[] = $baris;
    }
    mysqli_free_result($hasil);
} else {
    $pesan_db = mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card">
            <div class="kepala-seksi">
                <h1>Kelola Akun Pengguna</h1>
                <a href="user_tambah.php" class="btn btn-utama">+ Tambah Akun Baru</a>
            </div>

            <?php if ($status === "ditambah") { ?>
                <p class="alert alert-sukses">Akun pengguna baru berhasil ditambahkan.</p>
            <?php } elseif ($status === "diubah") { ?>
                <p class="alert alert-sukses">Profil akun pengguna berhasil diperbarui.</p>
            <?php } elseif ($status === "password_diubah") { ?>
                <p class="alert alert-sukses">Password akun pengguna berhasil diperbarui.</p>
            <?php } elseif ($status === "terhapus") { ?>
                <p class="alert alert-sukses">Akun pengguna berhasil dihapus.</p>
            <?php } elseif ($status === "tidak_bisa_hapus_sendiri") { ?>
                <p class="alert alert-gagal">Anda tidak dapat menghapus akun yang sedang digunakan login.</p>
            <?php } elseif ($status === "gagal_relasi") { ?>
                <p class="alert alert-gagal">Akun tidak dapat dihapus karena sudah pernah mencatat riwayat transaksi.</p>
            <?php } elseif ($status === "tidak_ditemukan") { ?>
                <p class="alert alert-gagal">Data akun tidak ditemukan.</p>
            <?php } elseif ($status === "id_tidak_valid") { ?>
                <p class="alert alert-gagal">ID akun tidak valid.</p>
            <?php } ?>

            <?php if ($pesan_db !== "") { ?>
                <p class="alert alert-gagal">Gagal membaca data akun: <?php echo htmlspecialchars($pesan_db); ?></p>
            <?php } else { ?>
                <p class="info-jumlah">Jumlah akun terdaftar: <strong><?php echo count($daftar_user); ?></strong></p>
                <div class="tabel-responsif">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($daftar_user as $u) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($u["username"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($u["nama_lengkap"]); ?></td>
                                    <td>
                                        <span class="badge-role <?php echo ($u['role'] === 'owner') ? 'badge-owner' : 'badge-admin'; ?>">
                                            <?php echo ($u["role"] === "owner") ? "Owner" : "Admin"; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($u["created_at"]); ?></td>
                                    <td class="kolom-aksi">
                                        <a href="user_edit.php?id=<?php echo (int) $u["id"]; ?>" class="btn-kecil btn-edit">Ubah</a>
                                        <?php if ((int) $u["id"] === (int) $_SESSION["user_id"]) { ?>
                                            <span class="teks-redup">Sedang login</span>
                                        <?php } else { ?>
                                            <form class="form-inline" action="user_hapus.php" method="post" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                                <input type="hidden" name="id" value="<?php echo (int) $u["id"]; ?>">
                                                <button type="submit" class="btn-kecil btn-hapus">Hapus</button>
                                            </form>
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