-- Basis data RAMS
-- Skema tabel disalin persis dari dokumen proyek akhir (bagian 9).
-- Bagian paling bawah hanya berisi data contoh untuk mencoba aplikasi.

CREATE DATABASE rams CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE rams;

CREATE TABLE pengguna (
 id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
 nama_lengkap VARCHAR(150) NOT NULL,
 nomor_identitas VARCHAR(30) UNIQUE,
 surel VARCHAR(150) NOT NULL UNIQUE,
 kata_sandi VARCHAR(255) NOT NULL,
 peran ENUM('mahasiswa','media') NOT NULL,
 dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pengajuan (
 id_pengajuan INT AUTO_INCREMENT PRIMARY KEY,
 id_pengguna INT NOT NULL,
 kategori ENUM('akademik','nonakademik') NOT NULL,
 subkategori VARCHAR(100) NOT NULL,
 judul VARCHAR(255) NOT NULL,
 nama_kegiatan VARCHAR(255) NOT NULL,
 penyelenggara VARCHAR(150) NOT NULL,
 tanggal_kegiatan DATE NOT NULL,
 lokasi VARCHAR(150),
 tingkat_kegiatan ENUM('institusi','kabupaten_kota',
   'provinsi','nasional','internasional') NOT NULL,
 capaian VARCHAR(150) NOT NULL,
 deskripsi TEXT NOT NULL,
 tautan_bukti VARCHAR(500),
 status ENUM('terkirim','tolak','terbit')
   NOT NULL DEFAULT 'terkirim',
 dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
 diubah_pada DATETIME DEFAULT CURRENT_TIMESTAMP
   ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE riwayat_verifikasi (
 id_verifikasi INT AUTO_INCREMENT PRIMARY KEY,
 id_pengajuan INT NOT NULL,
 id_pemeriksa INT NOT NULL,
 keputusan ENUM('tolak','terbit') NOT NULL,
 catatan TEXT,
 diperiksa_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(id_pengajuan)
   REFERENCES pengajuan(id_pengajuan),
 FOREIGN KEY(id_pemeriksa) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE publikasi (
 id_publikasi INT AUTO_INCREMENT PRIMARY KEY,
 id_pengajuan INT NOT NULL,
 id_penerbit INT NOT NULL,
 media_publikasi ENUM('instagram','situs_web',
   'facebook','lainnya') NOT NULL,
 tautan_publikasi VARCHAR(500) NOT NULL,
 diterbitkan_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(id_pengajuan)
   REFERENCES pengajuan(id_pengajuan),
 FOREIGN KEY(id_penerbit) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;


-- ------------------------------------------------------------
-- Data contoh
-- Akun Tim Media : media@rams.test     kata sandi: media12345
-- Akun mahasiswa : putu@rams.test      kata sandi: mahasiswa123
--                  made@rams.test      kata sandi: mahasiswa123
--                  kadek@rams.test     kata sandi: mahasiswa123
-- Kata sandi disimpan dalam bentuk hash (password_hash di PHP).
-- ------------------------------------------------------------

INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES
('Tim Media Prodi SI', NULL, 'media@rams.test', '$2y$10$wzRnEXP2hTyhiec/mbskuepXfmuaBKfuQ0atifFctuDVDhTESLNYG', 'media'),
('Ni Luh Putu Ayu', '2315091001', 'putu@rams.test', '$2y$10$JbVZ4zg1XezJLzsTFkOXFOAc.nbz3Ve124KL8nu2HFvdq2hwOhbFK', 'mahasiswa'),
('I Made Wira', '2315091002', 'made@rams.test', '$2y$10$JbVZ4zg1XezJLzsTFkOXFOAc.nbz3Ve124KL8nu2HFvdq2hwOhbFK', 'mahasiswa'),
('Kadek Sari Dewi', '2315091003', 'kadek@rams.test', '$2y$10$JbVZ4zg1XezJLzsTFkOXFOAc.nbz3Ve124KL8nu2HFvdq2hwOhbFK', 'mahasiswa');

INSERT INTO pengajuan (id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara, tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti, status) VALUES
(2, 'akademik', 'Karya tulis ilmiah', 'Juara 2 Lomba Karya Tulis Ilmiah Nasional', 'LKTI Nasional 2026', 'Universitas Brawijaya', '2026-09-14', 'Malang', 'nasional', 'Juara II', 'Karya tulis tentang pemanfaatan sistem informasi untuk pendataan sampah di desa.', 'https://drive.google.com/contoh-bukti-1', 'terbit'),
(2, 'akademik', 'Desain UI/UX', 'Finalis Kompetisi Desain UI/UX', 'UI/UX Competition 2026', 'Himpunan Mahasiswa Informatika', '2026-10-20', 'Daring', 'nasional', 'Finalis', 'Merancang aplikasi pemesanan jadwal konsultasi dosen.', NULL, 'tolak'),
(3, 'nonakademik', 'Olahraga', 'Juara 1 Pekan Olahraga Mahasiswa Cabang Futsal', 'Pekan Olahraga Mahasiswa', 'BEM Undiksha', '2026-11-05', 'Singaraja', 'institusi', 'Juara I', 'Tim futsal Prodi SI meraih juara pertama dalam pekan olahraga tingkat universitas.', NULL, 'terkirim'),
(3, 'akademik', 'Kompetisi pemrograman', 'Juara 3 Kompetisi Pemrograman Tingkat Provinsi', 'Bali Programming Contest 2026', 'Dinas Kominfos Provinsi Bali', '2026-08-22', 'Denpasar', 'provinsi', 'Juara III', 'Tim beranggotakan tiga mahasiswa menyelesaikan tujuh dari sepuluh soal algoritma.', 'https://drive.google.com/contoh-bukti-4', 'terbit'),
(2, 'nonakademik', 'Seni dan budaya', 'Penyaji Terbaik Lomba Tari Kreasi', 'Festival Seni Mahasiswa', 'Universitas Udayana', '2026-07-12', 'Badung', 'provinsi', 'Penyaji Terbaik', 'Menampilkan tari kreasi bertema teknologi dan budaya Bali.', NULL, 'terbit'),
(3, 'nonakademik', 'Kewirausahaan', 'Finalis Kompetisi Rencana Bisnis Mahasiswa', 'Kompetisi Bisnis Mahasiswa Nasional', 'Kementerian Pendidikan Tinggi', '2026-06-30', 'Jakarta', 'nasional', 'Finalis', 'Rencana bisnis aplikasi pencatatan keuangan untuk UMKM di Buleleng.', 'https://drive.google.com/contoh-bukti-6', 'terbit'),
(4, 'akademik', 'Penghargaan makalah terbaik', 'Best Paper Konferensi Nasional Sistem Informasi', 'Seminar Nasional Sistem Informasi 2026', 'Asosiasi Sistem Informasi Indonesia', '2026-05-16', 'Yogyakarta', 'nasional', 'Best Paper', 'Makalah tentang evaluasi kegunaan aplikasi layanan akademik kampus.', NULL, 'terbit');

INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan) VALUES
(1, 1, 'terbit', NULL),
(2, 1, 'tolak', 'Tautan bukti belum ada. Mohon lampirkan tautan sertifikat atau pengumuman finalis.'),
(4, 1, 'terbit', NULL),
(5, 1, 'terbit', NULL),
(6, 1, 'terbit', NULL),
(7, 1, 'terbit', NULL);

INSERT INTO publikasi (id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi, diterbitkan_pada) VALUES
(1, 1, 'instagram', 'https://www.instagram.com/p/contoh-rams', '2026-09-20 00:00:00'),
(4, 1, 'situs_web', 'https://is.undiksha.ac.id/contoh-berita-prestasi', '2026-08-28 00:00:00'),
(5, 1, 'instagram', 'https://www.instagram.com/p/contoh-rams-2', '2026-07-18 00:00:00'),
(6, 1, 'facebook', 'https://www.facebook.com/contoh-rams', '2026-07-05 00:00:00'),
(7, 1, 'instagram', 'https://www.instagram.com/p/contoh-rams-3', '2026-05-20 00:00:00');
