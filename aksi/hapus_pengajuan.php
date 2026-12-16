<?php
// Menghapus pengajuan milik sendiri yang masih Terkirim dan belum pernah diperiksa.
require_once '../pemeriksaan/cek_mahasiswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('mahasiswa/pengajuan.php');

$id = (int) ($_POST['id_pengajuan'] ?? 0);

$koneksi->begin_transaction();
try {
    $p = ambil_satu(
        'SELECT status FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ? FOR UPDATE',
        [$id, $_SESSION['id_pengguna']]
    );
    $riwayat = ambil_satu('SELECT COUNT(*) AS jumlah FROM riwayat_verifikasi WHERE id_pengajuan = ?', [$id]);

    if (!$p || !boleh_dihapus($p['status'], $riwayat['jumlah'])) {
        $koneksi->rollback();
        set_pesan('galat', 'Pengajuan ini tidak dapat dihapus.');
        pindah('mahasiswa/pengajuan.php');
    }

    kueri('DELETE FROM pengajuan WHERE id_pengajuan = ?', [$id]);
    $koneksi->commit();
} catch (Exception $e) {
    $koneksi->rollback();
    set_pesan('galat', 'Terjadi kesalahan saat menghapus.');
    pindah('mahasiswa/pengajuan.php');
}

set_pesan('sukses', 'Pengajuan berhasil dihapus.');
pindah('mahasiswa/pengajuan.php');
