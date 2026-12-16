<?php
// Tim Media menambahkan akun Tim Media baru (akun media tidak bisa dibuat lewat registrasi publik).
require_once '../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('media/pengguna.php');

$nama  = trim($_POST['nama_lengkap'] ?? '');
$surel = trim($_POST['surel'] ?? '');
$sandi = $_POST['kata_sandi'] ?? '';

// NIM tidak diperiksa (null) karena akun ini Tim Media.
$galat = validasi_akun($nama, $surel, null);
if (strlen($sandi) < 8) $galat[] = 'Kata sandi minimal 8 karakter.';

if ($galat) {
    pesan_galat($galat);
    pindah('media/pengguna.php');
}

// NIM tidak diisi (NULL) karena opsional untuk Tim Media.
kueri(
    "INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, NULL, ?, ?, 'media')",
    [$nama, $surel, password_hash($sandi, PASSWORD_DEFAULT)]
);

set_pesan('sukses', 'Akun Tim Media berhasil dibuat.');
pindah('media/pengguna.php');
