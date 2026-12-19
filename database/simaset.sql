-- Database SIMASET (Sistem Manajemen Multi-Tabel Sederhana)
-- Struktur tabel mengikuti SRS Bab 5 (Model Data).

CREATE DATABASE IF NOT EXISTS simaset
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE simaset;

CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT          NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uq_pengguna_email (email)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS produk (
    id_produk   INT          NOT NULL AUTO_INCREMENT,
    nama_produk VARCHAR(100) NOT NULL,
    harga       INT          NOT NULL,
    stok        INT          NOT NULL,
    PRIMARY KEY (id_produk)
) ENGINE = InnoDB;
