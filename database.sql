-- =====================================================
-- database.sql - Database Penghitung Nilai Mahasiswa
-- Tugas 2 Pemrograman Web - M Rasya Keizer Fatari (2557071004)
-- Cara import: phpMyAdmin / HeidiSQL (Laragon) -> Import file ini
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_nilai_mahasiswa
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_nilai_mahasiswa;

-- Tabel data mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim        VARCHAR(20)  NOT NULL UNIQUE,
    nama       VARCHAR(100) NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel nilai (satu mahasiswa satu baris nilai)
CREATE TABLE IF NOT EXISTS nilai (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mahasiswa_id INT UNSIGNED  NOT NULL UNIQUE,
    nilai_tugas  DECIMAL(5,2)  NOT NULL,
    nilai_uts    DECIMAL(5,2)  NOT NULL,
    nilai_uas    DECIMAL(5,2)  NOT NULL,
    nilai_akhir  DECIMAL(5,2)  NOT NULL,
    grade        CHAR(1)       NOT NULL,
    predikat     VARCHAR(20)   NOT NULL,
    status       VARCHAR(15)   NOT NULL,
    updated_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_nilai_mahasiswa FOREIGN KEY (mahasiswa_id)
        REFERENCES mahasiswa (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT chk_rentang CHECK (
        nilai_tugas BETWEEN 0 AND 100 AND nilai_uts BETWEEN 0 AND 100 AND
        nilai_uas   BETWEEN 0 AND 100 AND nilai_akhir BETWEEN 0 AND 100)
) ENGINE=InnoDB;

-- Data contoh
INSERT IGNORE INTO mahasiswa (nim, nama) VALUES ('2557071004', 'M Rasya Keizer Fatari');

INSERT INTO nilai (mahasiswa_id, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, grade, predikat, status)
SELECT id, 80, 75, 90, 82.50, 'B', 'Baik', 'Lulus' FROM mahasiswa WHERE nim = '2557071004'
ON DUPLICATE KEY UPDATE nilai_akhir = nilai_akhir;
