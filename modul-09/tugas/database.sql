CREATE DATABASE IF NOT EXISTS db_praktikum;
USE db_praktikum;

CREATE TABLE IF NOT EXISTS perpustakaan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat VARCHAR(200) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  judul_buku VARCHAR(150) NOT NULL,
  tanggal_pinjam DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS servis_motor (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  merk_motor VARCHAR(30) NOT NULL,
  tipe_motor VARCHAR(50) NOT NULL,
  plat_nomor VARCHAR(15) NOT NULL,
  keluhan TEXT NOT NULL,
  tanggal_service DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS klinik (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  jenis_kelamin VARCHAR(10) NOT NULL,
  alamat VARCHAR(200) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  keluhan TEXT NOT NULL
);

INSERT IGNORE INTO servis_motor VALUES
(1,'Andi Pratama','081234567801','Honda','CB150R','AE 1234 AB','Ganti oli dan servis rutin','2026-11-15'),
(2,'Budi Santoso','081234567802','Yamaha','NMAX','AE 2345 BC','Rem belakang kurang pakem','2026-11-16'),
(3,'Dewi Anggraini','081234567803','Honda','Vario 160','AE 3456 CD','Mesin sulit dinyalakan','2026-11-17'),
(4,'Rizky Firmansyah','081234567804','Yamaha','Aerox 155','AE 4567 DE','Ganti ban dan oli','2026-11-18'),
(5,'Nadia Putri','081234567805','Suzuki','NEX II','AE 5678 EF','Lampu depan mati','2026-11-19'),
(6,'Fajar Ramadhan','081234567806','Honda','Beat Street','AE 6789 FG','Suara mesin kasar','2026-11-20');
