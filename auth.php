<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php?status=harus_login");
    exit;
}

//memanggil fungsi ini di baris atas halaman yang khusus untuk Owner
function wajib_owner() {
    if ($_SESSION["role"] !== "owner") {
        header("Location: index.php?status=akses_ditolak");
        exit;
    }
}