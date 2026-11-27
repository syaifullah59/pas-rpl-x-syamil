CREATE DATABASE IF NOT EXISTS db_nilai_x;
USE db_nilai_x;

CREATE TABLE kelas (
    id_kelas INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE siswa (
    id_siswa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(10) NOT NULL UNIQUE,
    nama_siswa VARCHAR(100) NOT NULL,
    nilai DECIMAL(5,2) NOT NULL,
    id_kelas INT UNSIGNED NOT NULL,
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas)
);

INSERT INTO kelas (id_kelas, nama_kelas) VALUES
(1, 'X RPL 2'),
(2, 'X RPL 1'),
(3, 'X TKJ 1');

INSERT INTO siswa (nis, nama_siswa, nilai, id_kelas) VALUES
('24001', 'Ahmad Fauzi', 85.50, 1),
('24002', 'Bella Safitri', 90.00, 2),
('24003', 'Citra Lestari', 78.25, 1),
('24004', 'Dimas Pratama', 88.75, 2),
('24005', 'Eko Saputra', 81.00, 3);