<?php
// Tim Media mencatat tautan publikasi.
// Jika pengajuan masih Terkirim, statusnya berubah menjadi Terbit dan keputusan dicatat di riwayat.
// Jika sudah Terbit, tautan tambahan tetap boleh disimpan.
require_once '../pemeriksaan/cek_media.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('media/publikasi.php');

$id      = (int) ($_POST['id_pengajuan'] ?? 0);
$media   = $_POST['media_publikasi'] ?? '';
$tautan  = trim($_POST['tautan_publikasi'] ?? '');
$tanggal = $_POST['diterbitkan_pada'] ?? '';

$galat = [];
if (!isset($label_media[$media]))                 $galat[] = 'Media publikasi tidak valid.';
if (!filter_var($tautan, FILTER_VALIDATE_URL))    $galat[] = 'Tautan publikasi harus berupa URL yang valid.';
if (mb_strlen($tautan) > 500)                     $galat[] = 'Tautan publikasi terlalu panjang.';
if (!tanggal_valid($tanggal))                     $galat[] = 'Tanggal publikasi tidak valid.';

if ($galat) {
    pesan_galat($galat);
    pindah('media/publikasi.php?id=' . $id);
}

$koneksi->begin_transaction();
try {
    $p = ambil_satu('SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE', [$id]);

    // Pengajuan yang ditolak tidak boleh dipublikasikan.
    if (!$p || $p['status'] === 'tolak') {
        $koneksi->rollback();
        set_pesan('galat', 'Pengajuan ini tidak dapat dipublikasikan.');
        pindah('media/pengajuan.php');
    }

    kueri(
        'INSERT INTO publikasi (id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi, diterbitkan_pada)
         VALUES (?, ?, ?, ?, ?)',
        [$id, $_SESSION['id_pengguna'], $media, $tautan, $tanggal]
    );

    // Publikasi pertama: ubah status menjadi Terbit dan catat keputusan.
    if ($p['status'] === 'terkirim') {
        kueri(
            "INSERT INTO riwayat_verifikasi (id_pengajuan, id_pemeriksa, keputusan) VALUES (?, ?, 'terbit')",
            [$id, $_SESSION['id_pengguna']]
        );
        kueri("UPDATE pengajuan SET status = 'terbit' WHERE id_pengajuan = ?", [$id]);
    }

    $koneksi->commit();
} catch (Exception $e) {
    $koneksi->rollback();
    set_pesan('galat', 'Terjadi kesalahan saat menyimpan publikasi.');
    pindah('media/publikasi.php?id=' . $id);
}

set_pesan('sukses', 'Tautan publikasi berhasil disimpan.');
pindah('media/detail_pengajuan.php?id=' . $id);
