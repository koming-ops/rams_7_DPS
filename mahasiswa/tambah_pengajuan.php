<?php
// Formulir pengajuan prestasi baru. Wajib login sebagai mahasiswa.
require_once '../pemeriksaan/cek_mahasiswa.php';

// Jika penyimpanan gagal, isian sebelumnya dikembalikan ke formulir.
$isi = $_SESSION['isian_lama'] ?? [];
unset($_SESSION['isian_lama']);

$alamat_aksi = '../aksi/simpan_pengajuan.php';
$teks_tombol = 'Kirim pengajuan';

$judul_halaman = 'Pengajuan Baru';
$menu_aktif    = 'tambah';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Pengajuan Baru</h1>
        <p>Isi data prestasi dengan lengkap. Pengajuan akan diperiksa oleh Tim Media sebelum dipublikasikan.</p>
    </div>
</div>

<section class="kartu">
    <?php require '../komponen/form_pengajuan.php'; ?>
</section>

<?php require '../komponen/kaki.php'; ?>
