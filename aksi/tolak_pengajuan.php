<?php
// Tim Media menolak pengajuan berstatus Terkirim. Alasan penolakan wajib diisi.
require_once '../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('media/pengajuan.php');

$id     = (int) ($_POST['id_pengajuan'] ?? 0);
$alasan = trim($_POST['catatan'] ?? '');

if ($alasan === '') {
    set_pesan('galat', 'Alasan penolakan wajib diisi.');
    pindah('media/detail_pengajuan.php?id=' . $id);
}

// Perubahan status dan pencatatan riwayat dilakukan dalam satu transaksi.
$koneksi->begin_transaction();
try {
    $p = ambil_satu('SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE', [$id]);

    // Hanya pengajuan Terkirim yang boleh ditolak.
    if (!$p || $p['status'] !== 'terkirim') {
        $koneksi->rollback();
        set_pesan('galat', 'Pengajuan ini tidak berstatus Terkirim sehingga tidak dapat ditolak.');
        pindah('media/detail_pengajuan.php?id=' . $id);
    }

    kueri(
        "INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan, catatan) VALUES (?, ?, 'tolak', ?)",
        [$id, $_SESSION['id_pengguna'], $alasan]
    );
    kueri("UPDATE pengajuan SET status = 'tolak' WHERE id_pengajuan = ?", [$id]);

    $koneksi->commit();
} catch (Exception $e) {
    $koneksi->rollback();
    set_pesan('galat', 'Terjadi kesalahan saat menyimpan keputusan.');
    pindah('media/detail_pengajuan.php?id=' . $id);
}

set_pesan('sukses', 'Pengajuan telah ditolak dan alasannya tercatat.');
pindah('media/detail_pengajuan.php?id=' . $id);
