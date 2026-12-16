<?php
// Tim Media menghapus akun yang belum memiliki data terkait.
require_once '../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('media/pengguna.php');

$id = (int) ($_POST['id_pengguna'] ?? 0);

// Pemeriksaan diulang di sini; tombol hapus yang disembunyikan saja tidak cukup.
$terkait = ambil_satu(
    'SELECT (SELECT COUNT(*) FROM pengajuan WHERE id_pengguna = ?)
          + (SELECT COUNT(*) FROM riwayat_verifikasi WHERE id_pemeriksa = ?)
          + (SELECT COUNT(*) FROM publikasi WHERE id_penerbit = ?) AS jumlah',
    [$id, $id, $id]
);

if ($id == $_SESSION['id_pengguna'] || $terkait['jumlah'] > 0) {
    set_pesan('galat', 'Akun ini tidak dapat dihapus karena sedang dipakai atau sudah memiliki data terkait.');
    pindah('media/pengguna.php');
}

kueri('DELETE FROM pengguna WHERE id_pengguna = ?', [$id]);

set_pesan('sukses', 'Akun berhasil dihapus.');
pindah('media/pengguna.php');
