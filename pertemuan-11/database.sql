-- Praktikum PBO 11: skema lokal, tidak menghapus data lama.
CREATE DATABASE IF NOT EXISTS pbo_perpustakaan_11 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pbo_perpustakaan_11;
CREATE TABLE IF NOT EXISTS perpustakaan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pengguna (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    peran ENUM('anggota','petugas') NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    perpustakaan_id INT UNSIGNED NOT NULL DEFAULT 1,
    kode VARCHAR(30) NOT NULL UNIQUE,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(120) NOT NULL,
    tahun SMALLINT UNSIGNED NOT NULL,
    tersedia TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (perpustakaan_id) REFERENCES perpustakaan(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    buku_id INT UNSIGNED NOT NULL,
    anggota_id INT UNSIGNED NOT NULL,
    petugas_id INT UNSIGNED NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE NULL,
    denda DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (buku_id) REFERENCES buku(id),
    FOREIGN KEY (anggota_id) REFERENCES pengguna(id),
    FOREIGN KEY (petugas_id) REFERENCES pengguna(id)
) ENGINE=InnoDB;
INSERT IGNORE INTO perpustakaan (id,nama) VALUES (1,'Perpustakaan Sekolah');
INSERT IGNORE INTO pengguna (kode,nama,peran) VALUES ('A001','Ayu','anggota'),('P001','Budi','petugas');
INSERT IGNORE INTO buku (kode,judul,penulis,tahun) VALUES
('BK001','Laskar Pelangi','Andrea Hirata',2005),
('BK002','Bumi Manusia','Pramoedya Ananta Toer',1980),
('BK003','Negeri 5 Menara','Ahmad Fuadi',2009);
