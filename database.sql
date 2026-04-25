CREATE DATABASE crud_transaksi;

USE crud_transaksi;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100),
    harga INT,
    stok INT
);

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT,
    jumlah INT,
    total INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);