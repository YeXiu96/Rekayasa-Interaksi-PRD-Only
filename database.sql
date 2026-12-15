-- Skema Database MySQL: Portal Akademik UMM (PRD Only - Eksperimen A)
-- Siap langsung di-import melalui phpMyAdmin (InfinityFree / cPanel / Lokal)

DROP TABLE IF EXISTS riwayat_perubahan;
DROP TABLE IF EXISTS jadwal_mahasiswa;
DROP TABLE IF EXISTS sesi_kelas;
DROP TABLE IF EXISTS mata_kuliah;

CREATE TABLE mata_kuliah (
    id INT PRIMARY KEY,
    nama_mk VARCHAR(120) NOT NULL,
    dosen VARCHAR(120) NOT NULL
);

CREATE TABLE sesi_kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mk_id INT NOT NULL,
    kelas VARCHAR(5) NOT NULL,
    hari VARCHAR(15) NOT NULL,
    jam_mulai VARCHAR(5) NOT NULL,
    jam_selesai VARCHAR(5) NOT NULL,
    ruang VARCHAR(50) NOT NULL,
    FOREIGN KEY (mk_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE
);

CREATE TABLE jadwal_mahasiswa (
    mk_id INT PRIMARY KEY,
    sesi_id INT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (mk_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (sesi_id) REFERENCES sesi_kelas(id) ON DELETE CASCADE
);

CREATE TABLE riwayat_perubahan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesan TEXT NOT NULL,
    is_sistem TINYINT(1) DEFAULT 0,
    dibaca TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO mata_kuliah (id, nama_mk, dosen) VALUES
(1, 'Basis Data', 'Dr. Andi Pratama'),
(2, 'Pemrograman Web', 'Budi Santoso, M.Kom.'),
(3, 'Rekayasa Perangkat Lunak', 'Siti Rahma, M.T.'),
(4, 'Interaksi Manusia dan Komputer', 'Dr. Hendra Wijaya'),
(5, 'Jaringan Komputer', 'Rina Kusuma, M.Kom.');

INSERT INTO sesi_kelas (id, mk_id, kelas, hari, jam_mulai, jam_selesai, ruang) VALUES
(1, 1, 'A', 'Rabu', '08:40', '10:20', 'GKB 1 R.201'),
(2, 1, 'B', 'Kamis', '08:40', '10:20', 'GKB 1 R.202'),
(3, 1, 'C', 'Jumat', '13:00', '14:40', 'GKB 1 R.203'),
(4, 2, 'A', 'Rabu', '08:40', '10:20', 'GKB 2 R.101'),
(5, 2, 'B', 'Selasa', '10:30', '12:10', 'GKB 2 R.102'),
(6, 2, 'C', 'Rabu', '13:00', '14:40', 'GKB 2 R.103'),
(7, 3, 'A', 'Selasa', '08:40', '10:20', 'GKB 3 R.301'),
(8, 3, 'B', 'Kamis', '10:30', '12:10', 'GKB 3 R.302'),
(9, 3, 'C', 'Jumat', '08:40', '10:20', 'GKB 3 R.303'),
(10, 4, 'A', 'Kamis', '13:00', '14:40', 'GKB 1 R.204'),
(11, 4, 'B', 'Senin', '13:00', '14:40', 'GKB 1 R.205'),
(12, 4, 'C', 'Rabu', '10:30', '12:10', 'GKB 1 R.206'),
(13, 5, 'A', 'Jumat', '10:30', '12:10', 'GKB 2 R.201'),
(14, 5, 'B', 'Selasa', '13:00', '14:40', 'GKB 2 R.202'),
(15, 5, 'C', 'Senin', '10:30', '12:10', 'GKB 2 R.203');

-- Kondisi awal: Pemrograman Web Kelas A baru digeser ke Rabu 08:40-10:20 (bentrok dengan Basis Data)
INSERT INTO jadwal_mahasiswa (mk_id, sesi_id) VALUES
(1, 1),
(2, 4),
(3, 7),
(4, 10),
(5, 13);

INSERT INTO riwayat_perubahan (pesan, is_sistem, dibaca) VALUES
('Jadwal Pemrograman Web dipindahkan oleh sistem dari Senin 08.40–10.20 ke Rabu 08.40–10.20.', 1, 0),
('Bentrok terdeteksi: Pemrograman Web dengan Basis Data.', 1, 0);
