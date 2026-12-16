<?php
// Memproses formulir masuk: mencocokkan surel dan kata sandi, lalu menyimpan data ke sesi.
require_once 'konfigurasi/basis_data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('masuk.php');

$surel      = trim($_POST['surel'] ?? '');
$kata_sandi = $_POST['kata_sandi'] ?? '';

$pengguna = ambil_satu('SELECT * FROM pengguna WHERE surel = ?', [$surel]);

// password_verify mencocokkan kata sandi dengan hash yang tersimpan.
if (!$pengguna || !password_verify($kata_sandi, $pengguna['kata_sandi'])) {
    $_SESSION['surel_lama'] = $surel;
    set_pesan('galat', 'Surel atau kata sandi salah.');
    pindah('masuk.php');
}

// Membuat ID sesi baru setelah login agar sesi lama tidak bisa dipakai orang lain.
session_regenerate_id(true);
$_SESSION['id_pengguna']  = $pengguna['id_pengguna'];
$_SESSION['nama_lengkap'] = $pengguna['nama_lengkap'];
$_SESSION['peran']        = $pengguna['peran'];

if ($pengguna['peran'] === 'media') {
    pindah('media/dasbor.php');
}
pindah('mahasiswa/dasbor.php');
