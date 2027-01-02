<?php
// Cegah akses langsung ke navbar.php lewat URL browser
if (session_status() === PHP_SESSION_NONE || !isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php?status=harus_login");
    exit;
}

$is_owner = ($_SESSION["role"] === "owner");
?>
<header class="navbar no-print">
    <div class="logo">RentalKu</div>
    <nav>
        <ul class="menu">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="kendaraan.php">Data Kendaraan</a></li>
            <li><a href="transaksi_tambah.php">Input Transaksi</a></li>
            <li><a href="riwayat.php">Riwayat Transaksi</a></li>
            <?php if ($is_owner) { ?>
                <li><a href="users.php">Kelola Akun</a></li>
            <?php } ?>
        </ul>
    </nav>
    <div class="user-box">
        <span>
            Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong>
            <span class="badge-role <?php echo $is_owner ? 'badge-owner' : 'badge-admin'; ?>">
                <?php echo $is_owner ? "Owner" : "Admin"; ?>
            </span>
        </span>
        <form class="form-inline" action="logout.php" method="post">
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</header>