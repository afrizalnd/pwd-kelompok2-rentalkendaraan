<?php
require_once "auth.php";
wajib_owner();
require_once "koneksi.php";

$id_raw = isset($_GET["id"]) ? trim($_GET["id"]) : (isset($_POST["id"]) ? trim($_POST["id"]) : "");
if ($id_raw === "" || !ctype_digit($id_raw) || (int) $id_raw <= 0) {
    mysqli_close($koneksi);
    header("Location: users.php?status=id_tidak_valid");
    exit;
}

$id_user = (int) $id_raw;
$errors  = [];

$sql  = "SELECT id, username, nama_lengkap, password, role FROM users WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$data = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data  = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
}

if (!$data) {
    mysqli_close($koneksi);
    header("Location: users.php?status=tidak_ditemukan");
    exit;
}

$username     = $data["username"];
$nama_lengkap = $data["nama_lengkap"];
$role         = $data["role"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username      = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $nama_lengkap  = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
    $password_lama = isset($_POST["password_lama"]) ? $_POST["password_lama"] : "";
    $password_baru = isset($_POST["password_baru"]) ? $_POST["password_baru"] : "";

    $ubah_profil   = ($username !== $data["username"] || $nama_lengkap !== $data["nama_lengkap"]);
    $ubah_password = ($password_lama !== "" || $password_baru !== "");

    if (empty($username)) {
        $errors[] = "Username tidak boleh kosong.";
    } elseif (strpos($username, " ") !== false) {
        $errors[] = "Username tidak boleh mengandung spasi.";
    } elseif (strlen($username) > 50) {
        $errors[] = "Username maksimal 50 karakter.";
    }

    if (empty($nama_lengkap)) {
        $errors[] = "Nama lengkap tidak boleh kosong.";
    } elseif (strlen($nama_lengkap) > 100) {
        $errors[] = "Nama lengkap maksimal 100 karakter.";
    }

    if ($ubah_password) {
        $lama_valid = false;
        if ($password_lama === "") {
            $errors[] = "Password lama wajib diisi jika ingin mengubah password.";
        } elseif (!password_verify($password_lama, $data["password"])) {
            $errors[] = "Password lama tidak sesuai.";
        } else {
            $lama_valid = true;
        }

        if ($password_baru === "") {
            $errors[] = "Password baru wajib diisi jika ingin mengubah password.";
        } elseif (strlen($password_baru) < 6) {
            $errors[] = "Password baru minimal 6 karakter.";
        } elseif ($lama_valid && $password_baru === $password_lama) {
            $errors[] = "Password baru tidak boleh sama dengan password lama.";
        }
    }

    if (empty($errors) && !$ubah_profil && !$ubah_password) {
        $errors[] = "Tidak ada perubahan data yang dilakukan.";
    }

    if (empty($errors) && $ubah_profil) {
        $sql_cek  = "SELECT id FROM users WHERE username = ? AND id != ?";
        $stmt_cek = mysqli_prepare($koneksi, $sql_cek);
        if ($stmt_cek) {
            mysqli_stmt_bind_param($stmt_cek, "si", $username, $id_user);
            mysqli_stmt_execute($stmt_cek);
            $res_cek  = mysqli_stmt_get_result($stmt_cek);
            $duplikat = mysqli_num_rows($res_cek) > 0;
            mysqli_stmt_close($stmt_cek);

            if ($duplikat) {
                $errors[] = "Username tersebut sudah digunakan akun lain.";
            }
        } else {
            $errors[] = "Gagal memeriksa username: " . mysqli_error($koneksi);
        }
    }

    if (empty($errors)) {
        if ($ubah_profil && $ubah_password) {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $sql_upd       = "UPDATE users SET username = ?, nama_lengkap = ?, password = ? WHERE id = ?";
            $stmt_upd      = mysqli_prepare($koneksi, $sql_upd);
            if ($stmt_upd) {
                mysqli_stmt_bind_param($stmt_upd, "sssi", $username, $nama_lengkap, $password_hash, $id_user);
                if (mysqli_stmt_execute($stmt_upd)) {
                    if (isset($_SESSION["user_id"]) && (int) $_SESSION["user_id"] === $id_user) {
                        $_SESSION["username"]     = $username;
                        $_SESSION["nama_lengkap"] = $nama_lengkap;
                    }
                    mysqli_stmt_close($stmt_upd);
                    mysqli_close($koneksi);
                    header("Location: users.php?status=akun_diubah");
                    exit;
                } else {
                    $errors[] = "Gagal memperbarui akun: " . mysqli_stmt_error($stmt_upd);
                }
                mysqli_stmt_close($stmt_upd);
            } else {
                $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
            }
        } elseif ($ubah_profil) {
            $sql_upd  = "UPDATE users SET username = ?, nama_lengkap = ? WHERE id = ?";
            $stmt_upd = mysqli_prepare($koneksi, $sql_upd);
            if ($stmt_upd) {
                mysqli_stmt_bind_param($stmt_upd, "ssi", $username, $nama_lengkap, $id_user);
                if (mysqli_stmt_execute($stmt_upd)) {
                    if (isset($_SESSION["user_id"]) && (int) $_SESSION["user_id"] === $id_user) {
                        $_SESSION["username"]     = $username;
                        $_SESSION["nama_lengkap"] = $nama_lengkap;
                    }
                    mysqli_stmt_close($stmt_upd);
                    mysqli_close($koneksi);
                    header("Location: users.php?status=diubah");
                    exit;
                } else {
                    $errors[] = "Gagal memperbarui profil: " . mysqli_stmt_error($stmt_upd);
                }
                mysqli_stmt_close($stmt_upd);
            } else {
                $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
            }
        } else {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $sql_upd       = "UPDATE users SET password = ? WHERE id = ?";
            $stmt_upd      = mysqli_prepare($koneksi, $sql_upd);
            if ($stmt_upd) {
                mysqli_stmt_bind_param($stmt_upd, "si", $password_hash, $id_user);
                if (mysqli_stmt_execute($stmt_upd)) {
                    mysqli_stmt_close($stmt_upd);
                    mysqli_close($koneksi);
                    header("Location: users.php?status=password_diubah");
                    exit;
                } else {
                    $errors[] = "Gagal memperbarui password: " . mysqli_stmt_error($stmt_upd);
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
    <title>Ubah Akun Pengguna | RentalKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main class="container">
        <section class="card form-container">
            <h1>Ubah Akun Pengguna</h1>

            <p class="alert alert-info">
                Akun yang dipilih: <strong><?php echo htmlspecialchars($data["username"]); ?></strong>
                (<?php echo htmlspecialchars(ucfirst($role)); ?>)
            </p>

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

            <form id="form-edit-user" action="user_edit.php?id=<?php echo $id_user; ?>" method="post">
                <input type="hidden" name="id" value="<?php echo $id_user; ?>">

                <div class="form-grup">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" autocomplete="off" value="<?php echo htmlspecialchars($username); ?>" data-awal="<?php echo htmlspecialchars($data["username"]); ?>">
                </div>

                <div class="form-grup">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" autocomplete="off" value="<?php echo htmlspecialchars($nama_lengkap); ?>" data-awal="<?php echo htmlspecialchars($data["nama_lengkap"]); ?>">
                </div>

                <div class="form-grup">
                    <label for="role_info">Role</label>
                    <input type="text" id="role_info" value="<?php echo htmlspecialchars(ucfirst($role)); ?>" readonly>
                </div>

                <hr class="pemisah">

                <h2>Ubah Password</h2>

                <div class="form-grup">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama" autocomplete="new-password" placeholder="Masukkan password lama untuk verifikasi">
                </div>

                <div class="form-grup">
                    <label for="password_baru">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru" autocomplete="new-password" placeholder="Minimal 6 karakter">
                </div>

                <div class="grup-tombol">
                    <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
                    <a href="users.php" class="btn btn-sekunder">Batal</a>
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