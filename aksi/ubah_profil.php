<?php
// Menyimpan perubahan profil pengguna yang sedang masuk.
// Kata sandi saat ini wajib benar sebelum data apa pun diubah.
require_once '../pemeriksaan/cek_autentikasi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('profil.php');

$id_saya = $_SESSION['id_pengguna'];
$saya    = ambil_satu('SELECT * FROM pengguna WHERE id_pengguna = ?', [$id_saya]);

$nama       = trim($_POST['nama_lengkap'] ?? '');
$surel      = trim($_POST['surel'] ?? '');
$sandi_baru = $_POST['sandi_baru'] ?? '';
$sandi_ulang = $_POST['sandi_ulang'] ?? '';
// NIM hanya untuk mahasiswa; Tim Media tetap memakai nilai lama (biasanya kosong).
$nim = $saya['peran'] === 'mahasiswa' ? trim($_POST['nomor_identitas'] ?? '') : $saya['nomor_identitas'];

$galat = validasi_akun($nama, $surel, $saya['peran'] === 'mahasiswa' ? $nim : null, $id_saya);
if (!password_verify($_POST['sandi_sekarang'] ?? '', $saya['kata_sandi'])) $galat[] = 'Kata sandi saat ini salah.';
if ($sandi_baru !== '' && strlen($sandi_baru) < 8)  $galat[] = 'Kata sandi baru minimal 8 karakter.';
if ($sandi_baru !== $sandi_ulang)                   $galat[] = 'Ulangan kata sandi baru tidak sama.';

if ($galat) {
    $_SESSION['isian_lama'] = ['nama_lengkap' => $nama, 'nomor_identitas' => $nim, 'surel' => $surel];
    pesan_galat($galat);
    pindah('profil.php');
}

// Jika kata sandi baru kosong, hash lama tetap dipakai.
$hash = $sandi_baru !== '' ? password_hash($sandi_baru, PASSWORD_DEFAULT) : $saya['kata_sandi'];

kueri(
    'UPDATE pengguna SET nama_lengkap = ?, nomor_identitas = ?, surel = ?, kata_sandi = ? WHERE id_pengguna = ?',
    [$nama, $nim, $surel, $hash, $id_saya]
);

// Nama di bilah atas ikut diperbarui.
$_SESSION['nama_lengkap'] = $nama;

set_pesan('sukses', 'Profil berhasil diperbarui.');
pindah('profil.php');
