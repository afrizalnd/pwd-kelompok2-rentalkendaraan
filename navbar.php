<header class="navbar no-print">
    <div class="logo">RentalKu</div>
    <nav>
        <ul class="menu">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="kendaraan.php">Data Kendaraan</a></li>
            <li><a href="transaksi_tambah.php">Input Transaksi</a></li>
            <li><a href="riwayat.php">Riwayat Transaksi</a></li>
        </ul>
    </nav>
    <div class="user-box">
        <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
        <form class="form-inline" action="logout.php" method="post">
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</header>