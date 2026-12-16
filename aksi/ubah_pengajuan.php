<?php
// Menyimpan perubahan pengajuan. Jika status sebelumnya Tolak, pengajuan dikirim ulang (status menjadi Terkirim).
require_once '../pemeriksaan/cek_mahasiswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('mahasiswa/pengajuan.php');

$id    = (int) ($_POST['id_pengajuan'] ?? 0);
$data  = isian_pengajuan();
$galat = validasi_pengajuan($data);

if ($galat) {
    $_SESSION['isian_lama'] = $data;
    pesan_galat($galat);
    pindah('mahasiswa/ubah_pengajuan.php?id=' . $id);
}

$koneksi->begin_transaction();
try {
    // FOR UPDATE mengunci baris agar status tidak berubah oleh Tim Media selama proses ini.
    $p = ambil_satu(
        'SELECT status FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ? FOR UPDATE',
        [$id, $_SESSION['id_pengguna']]
    );
    $riwayat = ambil_satu('SELECT COUNT(*) AS jumlah FROM riwayat_verifikasi WHERE id_pengajuan = ?', [$id]);

    // Status diperiksa kembali saat menyimpan, bukan hanya saat formulir dibuka.
    if (!$p || !boleh_diubah($p['status'], $riwayat['jumlah'])) {
        $koneksi->rollback();
        set_pesan('galat', 'Pengajuan tidak dapat diubah karena statusnya sudah berubah.');
        pindah('mahasiswa/pengajuan.php');
    }

    kueri(
        "UPDATE pengajuan SET kategori = ?, subkategori = ?, judul = ?, nama_kegiatan = ?, penyelenggara = ?,
            tanggal_kegiatan = ?, lokasi = ?, tingkat_kegiatan = ?, capaian = ?, deskripsi = ?,
            tautan_bukti = ?, status = 'terkirim'
         WHERE id_pengajuan = ?",
        [
            $data['kategori'], $data['subkategori'], $data['judul'], $data['nama_kegiatan'],
            $data['penyelenggara'], $data['tanggal_kegiatan'], $data['lokasi'] ?: null,
            $data['tingkat_kegiatan'], $data['capaian'], $data['deskripsi'],
            $data['tautan_bukti'] ?: null, $id,
        ]
    );

    $koneksi->commit();
} catch (Exception $e) {
    $koneksi->rollback();
    set_pesan('galat', 'Terjadi kesalahan saat menyimpan. Silakan coba lagi.');
    pindah('mahasiswa/ubah_pengajuan.php?id=' . $id);
}

$pesan = $p['status'] === 'tolak' ? 'Perbaikan berhasil dikirim ulang.' : 'Perubahan berhasil disimpan.';
set_pesan('sukses', $pesan);
pindah('mahasiswa/detail_pengajuan.php?id=' . $id);
