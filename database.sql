CREATE DATABASE db_rental_kendaraan;
USE db_rental_kendaraan;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    nama_lengkap VARCHAR(100),
    role VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kendaraan (
    id_kendaraan INT AUTO_INCREMENT PRIMARY KEY,
    plat_nomor VARCHAR(20) UNIQUE,
    nama_kendaraan VARCHAR(100),
    jenis VARCHAR(30),
    harga_per_hari INT,
    stok VARCHAR(20)
);

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    tanggal_sewa DATE,
    nama_penyewa VARCHAR(100),
    no_hp_penyewa VARCHAR(20),
    id_user INT,
    total INT,
    FOREIGN KEY (id_user) REFERENCES users(id)
);

CREATE TABLE detail_transaksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT,
    id_kendaraan INT,
    harga_per_hari INT,
    jumlah INT,
    subtotal INT,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi),
    FOREIGN KEY (id_kendaraan) REFERENCES kendaraan(id_kendaraan)
);