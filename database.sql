-- SantriCare database schema
-- Compatible with MySQL (phpMyAdmin)

CREATE DATABASE IF NOT EXISTS santricaret;
USE santricaret;

-- Tabel A: santri
CREATE TABLE IF NOT EXISTS santri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    foto_url VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel B: jenis_pelanggaran
CREATE TABLE IF NOT EXISTS jenis_pelanggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggaran VARCHAR(150) NOT NULL,
    poin INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel C: data_pelanggaran
CREATE TABLE IF NOT EXISTS data_pelanggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    santri_id INT NOT NULL,
    jenis_pelanggaran_id INT NOT NULL,
    tanggal DATE NOT NULL,
    CONSTRAINT fk_data_pelanggaran_santri
        FOREIGN KEY (santri_id) REFERENCES santri(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_data_pelanggaran_jenis
        FOREIGN KEY (jenis_pelanggaran_id) REFERENCES jenis_pelanggaran(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
