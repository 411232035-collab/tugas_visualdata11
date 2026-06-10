-- SQL sample untuk tabel performa_mahasiswa

CREATE DATABASE IF NOT EXISTS `analitik` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `analitik`;

DROP TABLE IF EXISTS `performa_mahasiswa`;
CREATE TABLE `performa_mahasiswa` (
  `id_mahasiswa` varchar(10) NOT NULL,
  `jam_belajar_per_minggu` int NOT NULL,
  `skor_ujian` int NOT NULL,
  `kehadiran_persen` int NOT NULL,
  `nilai_tugas` int NOT NULL,
  `kategori` varchar(30) NOT NULL,
  PRIMARY KEY (`id_mahasiswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `performa_mahasiswa` (`id_mahasiswa`, `jam_belajar_per_minggu`, `skor_ujian`, `kehadiran_persen`, `nilai_tugas`, `kategori`) VALUES
('MHS001', 18, 72, 92, 78, 'Lancar'),
('MHS002', 25, 88, 98, 90, 'Lancar'),
('MHS003', 8, 55, 70, 62, 'Kurang Fokus'),
('MHS004', 40, 78, 95, 82, 'Perlu Perhatian'),
('MHS005', 12, 64, 84, 70, 'Perlu Perhatian'),
('MHS006', 33, 92, 99, 93, 'Lancar'),
('MHS007', 20, 80, 88, 85, 'Lancar'),
('MHS008', 5, 44, 62, 58, 'Kurang Fokus'),
('MHS009', 28, 85, 96, 88, 'Lancar'),
('MHS010', 15, 70, 82, 75, 'Perlu Perhatian'),
('MHS011', 22, 81, 90, 87, 'Lancar'),
('MHS012', 37, 95, 99, 94, 'Lancar'),
('MHS013', 10, 60, 75, 65, 'Perlu Perhatian'),
('MHS014', 48, 68, 97, 70, 'Perlu Perhatian'),
('MHS015', 18, 75, 85, 80, 'Lancar'),
('MHS016', 27, 84, 92, 88, 'Lancar'),
('MHS017', 42, 58, 70, 63, 'Kurang Fokus'),
('MHS018', 11, 62, 78, 68, 'Perlu Perhatian'),
('MHS019', 31, 91, 97, 92, 'Lancar'),
('MHS020', 7, 50, 68, 55, 'Kurang Fokus'),
('MHS021', 23, 83, 91, 86, 'Lancar'),
('MHS022', 17, 76, 86, 79, 'Lancar'),
('MHS023', 14, 69, 80, 72, 'Perlu Perhatian'),
('MHS024', 29, 88, 94, 89, 'Lancar'),
('MHS025', 39, 93, 98, 92, 'Lancar'),
('MHS026', 9, 56, 72, 61, 'Kurang Fokus'),
('MHS027', 26, 86, 93, 90, 'Lancar'),
('MHS028', 16, 73, 84, 77, 'Perlu Perhatian'),
('MHS029', 34, 89, 96, 91, 'Lancar'),
('MHS030', 6, 48, 65, 57, 'Kurang Fokus');
