CREATE DATABASE IF NOT EXISTS zeiyya_costrent;
USE zeiyya_costrent;

DROP TABLE IF EXISTS notifikasi_booking;
DROP TABLE IF EXISTS booking;
DROP TABLE IF EXISTS jadwal_kostum;
DROP TABLE IF EXISTS kostum;
DROP TABLE IF EXISTS staf;

CREATE TABLE staf (
    id_staf INT AUTO_INCREMENT PRIMARY KEY,
    nama_staf VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staf') NOT NULL DEFAULT 'staf',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kostum (
    id_kostum INT AUTO_INCREMENT PRIMARY KEY,
    nama_kostum VARCHAR(120) NOT NULL,
    character_name VARCHAR(120) NOT NULL,
    kategori VARCHAR(100) DEFAULT 'Anime / Cosplay',
    size_default ENUM('S','M','L','XL','XXL','Doubel XL','Tripel XL') NOT NULL,
    detail_ukuran_cm VARCHAR(255) NOT NULL,
    aksesoris VARCHAR(255) DEFAULT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 1,
    gambar1 VARCHAR(255) NOT NULL,
    gambar2 VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jadwal_kostum (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_kostum INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    durasi_jam INT NOT NULL,
    status_jadwal ENUM('Tersedia','Penuh','Nonaktif') NOT NULL DEFAULT 'Tersedia',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_jadwal_kostum FOREIGN KEY (id_kostum) REFERENCES kostum(id_kostum)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE booking (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_jadwal INT NOT NULL,
    id_kostum INT NOT NULL,
    id_staf_layanan INT DEFAULT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tanggal_booking DATE NOT NULL,
    durasi_booking INT NOT NULL,
    ukuran_pilihan ENUM('S','M','L','XL','XXL','Doubel XL','Tripel XL') NOT NULL,
    detail_ukuran_cm VARCHAR(255) NOT NULL,
    aksesoris VARCHAR(255) DEFAULT NULL,
    harga DECIMAL(12,2) NOT NULL,
    metode_pembayaran ENUM('Transfer Bank','E-Wallet','Cash','QRIS') NOT NULL DEFAULT 'Transfer Bank',
    status_booking ENUM('Menunggu','Disetujui','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Menunggu',
    status_pengembalian ENUM('Belum','Sudah') NOT NULL DEFAULT 'Belum',
    tanggal_kembali DATE DEFAULT NULL,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_booking_jadwal FOREIGN KEY (id_jadwal) REFERENCES jadwal_kostum(id_jadwal)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_booking_kostum FOREIGN KEY (id_kostum) REFERENCES kostum(id_kostum)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_booking_staf FOREIGN KEY (id_staf_layanan) REFERENCES staf(id_staf)
        ON UPDATE CASCADE ON DELETE SET NULL
);

CREATE TABLE notifikasi_booking (
    id_notifikasi INT AUTO_INCREMENT PRIMARY KEY,
    id_booking INT DEFAULT NULL,
    judul VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    status_notif ENUM('Baru','Dibaca') NOT NULL DEFAULT 'Baru',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notif_booking FOREIGN KEY (id_booking) REFERENCES booking(id_booking)
        ON UPDATE CASCADE ON DELETE SET NULL
);

INSERT INTO staf (nama_staf, username, password, role) VALUES
('Aiko Admin', 'admin', '$2y$12$XJuNQu5cBPcm/pwT8vKFG.x0YQW74QTRjF.GolL4qxL/yNxWCFnCG', 'admin'),
('Rin Staf', 'staf', '$2y$12$o2cEVaUwY/35puHtrr.ldeBFSObAGtwHpuDWMPqzYJOncIzC67.O2', 'staf');

INSERT INTO kostum (nama_kostum, character_name, kategori, size_default, detail_ukuran_cm, aksesoris, harga, stok, gambar1, gambar2, deskripsi) VALUES
('Kimono Sakura Premium', 'Sakura Shrine Maiden', 'Anime Traditional', 'M', 'Bahu 38 cm, Dada 90 cm, Pinggang 74 cm, Panjang 135 cm', 'Pita merah, obi, jepit bunga', 250000, 2, 'uploads/sample1.png', 'uploads/sample2.png', 'Kostum kimono pastel dengan nuansa festival musim semi.'),
('Moonlight Idol Dress', 'Tsukimi Idol', 'Anime Idol', 'L', 'Bahu 41 cm, Dada 96 cm, Pinggang 80 cm, Panjang 140 cm', 'Wig silver, gloves, bando bintang', 325000, 1, 'uploads/sample2.png', 'uploads/sample3.png', 'Gaun idol berkilau untuk photoshoot dan event cosplay.'),
('Miko Celestial Set', 'Ame no Miko', 'Fantasy Cosplay', 'XL', 'Bahu 43 cm, Dada 102 cm, Pinggang 88 cm, Panjang 145 cm', 'Lonceng tangan, pita besar, sleeves', 340000, 3, 'uploads/sample3.png', 'uploads/sample1.png', 'Set miko fantasy dengan kombinasi warna pink dan biru.');

INSERT INTO jadwal_kostum (id_kostum, tanggal, jam_mulai, durasi_jam, status_jadwal, catatan) VALUES
(1, '2026-04-10', '09:00:00', 2, 'Tersedia', 'Cocok untuk acara festival kampus'),
(2, '2026-04-11', '10:00:00', 3, 'Tersedia', 'Sudah disiapkan untuk sesi foto studio'),
(3, '2026-04-12', '13:00:00', 1, 'Penuh', 'Sudah penuh untuk event weekend');

INSERT INTO booking (id_jadwal, id_kostum, id_staf_layanan, nama_pelanggan, no_hp, tanggal_booking, durasi_booking, ukuran_pilihan, detail_ukuran_cm, aksesoris, harga, metode_pembayaran, status_booking, status_pengembalian, tanggal_kembali, catatan) VALUES
(1, 1, 1, 'Nabila Putri', '081234567890', '2026-04-10', 2, 'M', 'Lingkar dada 89 cm, Pinggang 73 cm', 'Pita merah, obi', 250000, 'Transfer Bank', 'Menunggu', 'Belum', NULL, 'Untuk festival kampus'),
(2, 2, 2, 'Raisa Anindya', '081298765432', '2026-04-11', 3, 'L', 'Lingkar dada 95 cm, Pinggang 79 cm', 'Wig silver, gloves', 325000, 'QRIS', 'Disetujui', 'Sudah', '2026-04-12', 'Butuh pengambilan pagi'),
(3, 3, 2, 'Keisha Lestari', '081377712345', '2026-04-12', 1, 'XL', 'Lingkar dada 100 cm, Pinggang 86 cm', 'Lonceng tangan', 340000, 'E-Wallet', 'Diproses', 'Belum', NULL, 'Menunggu konfirmasi admin');

INSERT INTO notifikasi_booking (id_booking, judul, pesan, status_notif) VALUES
(1, 'Booking baru menunggu konfirmasi', 'Booking Nabila Putri sedang menunggu persetujuan admin.', 'Baru'),
(2, 'Booking disetujui', 'Booking Raisa Anindya telah disetujui dan siap diproses.', 'Dibaca'),
(3, 'Booking sedang diproses', 'Booking Keisha Lestari sedang dipersiapkan oleh staf.', 'Baru');
