<?php
// Menyimpan pengajuan prestasi baru milik mahasiswa yang sedang masuk.
require_once '../pemeriksaan/cek_mahasiswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('mahasiswa/tambah_pengajuan.php');

$data  = isian_pengajuan();
$galat = validasi_pengajuan($data);

if ($galat) {
    $_SESSION['isian_lama'] = $data;
    pesan_galat($galat);
    pindah('mahasiswa/tambah_pengajuan.php');
}

// Status tidak diisi di sini karena kolom status otomatis bernilai 'terkirim'.
// Kolom opsional yang kosong disimpan sebagai NULL.
kueri(
    'INSERT INTO pengajuan (id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara,
        tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    [
        $_SESSION['id_pengguna'], $data['kategori'], $data['subkategori'], $data['judul'],
        $data['nama_kegiatan'], $data['penyelenggara'], $data['tanggal_kegiatan'],
        $data['lokasi'] ?: null, $data['tingkat_kegiatan'], $data['capaian'],
        $data['deskripsi'], $data['tautan_bukti'] ?: null,
    ]
);

set_pesan('sukses', 'Pengajuan berhasil dikirim dan menunggu pemeriksaan Tim Media.');
pindah('mahasiswa/detail_pengajuan.php?id=' . $koneksi->insert_id);
