<?php
// Formulir mengubah pengajuan. Hanya untuk pengajuan milik sendiri yang
// berstatus Terkirim (belum diperiksa) atau Tolak (perbaikan lalu kirim ulang).
require_once '../pemeriksaan/cek_mahasiswa.php';

$id = (int) ($_GET['id'] ?? 0);

$pengajuan = ambil_satu(
    'SELECT * FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ?',
    [$id, $_SESSION['id_pengguna']]
);
if (!$pengajuan) {
    set_pesan('galat', 'Pengajuan tidak ditemukan.');
    pindah('mahasiswa/pengajuan.php');
}

$riwayat = ambil_satu('SELECT COUNT(*) AS jumlah FROM riwayat_verifikasi WHERE id_pengajuan = ?', [$id]);
if (!boleh_diubah($pengajuan['status'], $riwayat['jumlah'])) {
    set_pesan('galat', 'Pengajuan ini tidak dapat diubah lagi.');
    pindah('mahasiswa/detail_pengajuan.php?id=' . $id);
}

// Alasan penolakan terakhir ditampilkan agar mahasiswa tahu apa yang perlu diperbaiki.
$alasan = null;
if ($pengajuan['status'] === 'tolak') {
    $alasan = ambil_satu(
        "SELECT catatan FROM riwayat_verifikasi
         WHERE id_pengajuan = ? AND keputusan = 'tolak'
         ORDER BY diperiksa_pada DESC, id_verifikasi DESC LIMIT 1",
        [$id]
    );
}

// Data formulir: dari isian yang gagal disimpan, atau dari basis data.
$isi = $_SESSION['isian_lama'] ?? $pengajuan;
$isi['id_pengajuan'] = $id;
unset($_SESSION['isian_lama']);

$alamat_aksi = '../aksi/ubah_pengajuan.php';
$teks_tombol = $pengajuan['status'] === 'tolak' ? 'Kirim ulang' : 'Simpan perubahan';

$judul_halaman = 'Ubah Pengajuan';
$menu_aktif    = 'pengajuan';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1><?= $pengajuan['status'] === 'tolak' ? 'Perbaiki Pengajuan' : 'Ubah Pengajuan' ?></h1>
        <p><?= aman($pengajuan['judul']) ?></p>
    </div>
    <a class="tombol tombol-garis" href="detail_pengajuan.php?id=<?= $id ?>">Batal</a>
</div>

<?php if ($alasan): ?>
    <div class="pesan pesan-galat">
        <strong>Alasan penolakan:</strong> <?= nl2br(aman($alasan['catatan'])) ?>
    </div>
<?php endif; ?>

<section class="kartu">
    <?php require '../komponen/form_pengajuan.php'; ?>
</section>

<?php require '../komponen/kaki.php'; ?>
