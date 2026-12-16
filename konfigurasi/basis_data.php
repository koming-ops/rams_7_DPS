<?php
// File ini dipanggil di awal setiap halaman.
// Isinya: memulai sesi, membuka koneksi MySQLi, dan memuat fungsi bantu.

session_start();

// Sesuaikan dengan pengaturan XAMPP. Bawaan XAMPP: user root tanpa kata sandi.
$host_db     = 'localhost';
$pengguna_db = 'root';
$sandi_db    = '';
$nama_db     = 'rams';

// Alamat dasar aplikasi, dipakai untuk tautan CSS, JS, dan antarhalaman.
// Dihitung otomatis dari letak folder proyek terhadap folder htdocs:
//   berkas langsung di htdocs      -> '/'
//   berkas di htdocs/rams          -> '/rams/'
// dirname(__DIR__) adalah folder proyek (satu tingkat di atas folder konfigurasi).
// Garis miring terbalik khas Windows diubah menjadi '/' agar panjangnya bisa dibandingkan.
$folder_proyek = str_replace('\\', '/', dirname(__DIR__));
$folder_htdocs = str_replace('\\', '/', rtrim(realpath($_SERVER['DOCUMENT_ROOT']), '/\\'));
$url_dasar     = substr($folder_proyek, strlen($folder_htdocs)) . '/';

// Membuat MySQLi melempar error (exception) supaya transaksi bisa dibatalkan dengan try/catch.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$koneksi = new mysqli($host_db, $pengguna_db, $sandi_db, $nama_db);
$koneksi->set_charset('utf8mb4');

require_once __DIR__ . '/fungsi.php';
