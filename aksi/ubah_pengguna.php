<?php
// Tim Media menyimpan perubahan data akun pengguna.
require_once '../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('media/pengguna.php');

$id = (int) ($_POST['id_pengguna'] ?? 0);
$u  = ambil_satu('SELECT * FROM pengguna WHERE id_pengguna = ?', [$id]);
if (!$u) {
    set_pesan('galat', 'Pengguna tidak ditemukan.');
    pindah('media/pengguna.php');
}

$nama  = trim($_POST['nama_lengkap'] ?? '');
$surel = trim($_POST['surel'] ?? '');
$sandi = $_POST['sandi_baru'] ?? '';
// Peran tidak bisa diubah di sini. NIM hanya diubah untuk mahasiswa.
$nim = $u['peran'] === 'mahasiswa' ? trim($_POST['nomor_identitas'] ?? '') : $u['nomor_identitas'];

$galat = validasi_akun($nama, $surel, $u['peran'] === 'mahasiswa' ? $nim : null, $id);
if ($sandi !== '' && strlen($sandi) < 8) $galat[] = 'Kata sandi baru minimal 8 karakter.';

if ($galat) {
    $_SESSION['isian_lama'] = ['nama_lengkap' => $nama, 'nomor_identitas' => $nim, 'surel' => $surel];
    pesan_galat($galat);
    pindah('media/ubah_pengguna.php?id=' . $id);
}

$hash = $sandi !== '' ? password_hash($sandi, PASSWORD_DEFAULT) : $u['kata_sandi'];

kueri(
    'UPDATE pengguna SET nama_lengkap = ?, nomor_identitas = ?, surel = ?, kata_sandi = ? WHERE id_pengguna = ?',
    [$nama, $nim, $surel, $hash, $id]
);

// Jika Tim Media mengubah akunnya sendiri, nama di bilah atas ikut diperbarui.
if ($id == $_SESSION['id_pengguna']) {
    $_SESSION['nama_lengkap'] = $nama;
}

set_pesan('sukses', 'Data pengguna berhasil diperbarui.');
pindah('media/pengguna.php');
