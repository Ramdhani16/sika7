-- Database baru (sika_mvc) agar data Bab 6 tidak tersentuh
CREATE DATABASE IF NOT EXISTS sika_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sika_mvc;

CREATE TABLE prodi (
  id_prodi INT AUTO_INCREMENT PRIMARY KEY,
  kode_prodi VARCHAR(10) NOT NULL UNIQUE,
  nama_prodi VARCHAR(100) NOT NULL
);
CREATE TABLE mahasiswa (
  nim CHAR(8) PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  angkatan SMALLINT NOT NULL,
  id_prodi INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_prodi) REFERENCES prodi(id_prodi)
);
CREATE TABLE mata_kuliah (
  kode_mk VARCHAR(10) PRIMARY KEY,
  nama_mk VARCHAR(100) NOT NULL,
  sks TINYINT NOT NULL
);
CREATE TABLE krs (
  id_krs INT AUTO_INCREMENT PRIMARY KEY,
  nim CHAR(8) NOT NULL,
  kode_mk VARCHAR(10) NOT NULL,
  UNIQUE (nim, kode_mk),
  FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE,
  FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk)
);

INSERT INTO prodi (id_prodi, kode_prodi, nama_prodi) VALUES
  (1,'TI','Teknik Informatika'), (2,'SI','Sistem Informasi');
INSERT INTO mahasiswa (nim, nama, email, angkatan, id_prodi) VALUES
  ('24010001','Ayu Lestari','ayu@example.ac.id',2024,1),
  ('24010002','Siti Rahma','siti@example.ac.id',2024,1),
  ('24010003','Nurul Hidayah','nurul@example.ac.id',2024,1),
  ('24020001','Budi Santoso','budi@example.ac.id',2024,2),
  ('24020002','Rina Aulia','rina@example.ac.id',2024,2);
INSERT INTO mata_kuliah VALUES
  ('MK01','Aplikasi Berbasis Platform',3), ('MK02','Basis Data',3),
  ('MK03','Pemrograman Web',3), ('MK04','Analisis Sistem',2);
INSERT INTO krs (nim, kode_mk) VALUES
  ('24010001','MK01'), ('24010001','MK02'), ('24010002','MK01'),
  ('24010003','MK03'), ('24020001','MK04'), ('24020002','MK02');
