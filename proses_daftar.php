<?php
// Memproses registrasi mahasiswa baru.
require_once 'konfigurasi/basis_data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('daftar.php');

$nama  = trim($_POST['nama_lengkap'] ?? '');
$nim   = trim($_POST['nomor_identitas'] ?? '');
$surel = trim($_POST['surel'] ?? '');
$sandi = $_POST['kata_sandi'] ?? '';

// Nama, surel, NIM, dan keunikannya diperiksa oleh validasi_akun() di konfigurasi/fungsi.php.
$galat = validasi_akun($nama, $surel, $nim);
if (strlen($sandi) < 8) $galat[] = 'Kata sandi minimal 8 karakter.';

if ($galat) {
    $_SESSION['isian_lama'] = ['nama_lengkap' => $nama, 'nomor_identitas' => $nim, 'surel' => $surel];
    pesan_galat($galat);
    pindah('daftar.php');
}

// Kata sandi disimpan dalam bentuk hash, bukan teks asli. Peran selalu mahasiswa.
kueri(
    "INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, ?, ?, ?, 'mahasiswa')",
    [$nama, $nim, $surel, password_hash($sandi, PASSWORD_DEFAULT)]
);

set_pesan('sukses', 'Registrasi berhasil. Silakan masuk.');
pindah('masuk.php');
