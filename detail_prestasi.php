<?php
// Halaman publik: detail satu prestasi yang sudah terbit beserta tautan publikasinya.
require_once 'konfigurasi/basis_data.php';

$id = (int) ($_GET['id'] ?? 0);

// Hanya prestasi berstatus terbit yang boleh dilihat publik.
$p = ambil_satu(
    "SELECT p.*, u.nama_lengkap
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.id_pengajuan = ? AND p.status = 'terbit'",
    [$id]
);

if (!$p) {
    set_pesan('galat', 'Prestasi tidak ditemukan.');
    pindah('prestasi.php');
}

$publikasi = ambil_semua(
    'SELECT * FROM publikasi WHERE id_pengajuan = ? ORDER BY diterbitkan_pada',
    [$id]
);

$judul_halaman = $p['judul'];
$menu_aktif    = 'prestasi';
require 'komponen/kepala_publik.php';
?>

<div class="wadah bagian">

<div class="kepala-halaman">
    <div>
        <h1><?= aman($p['judul']) ?></h1>
        <p><?= aman($p['nama_lengkap']) ?></p>
    </div>
    <a class="tombol tombol-garis" href="prestasi.php">Semua prestasi</a>
</div>

<section class="kartu">
    <dl class="rincian">
        <dt>Capaian</dt>        <dd><?= aman($p['capaian']) ?></dd>
        <dt>Kategori</dt>       <dd><?= $label_kategori[$p['kategori']] ?>, <?= aman($p['subkategori']) ?></dd>
        <dt>Nama kegiatan</dt>  <dd><?= aman($p['nama_kegiatan']) ?></dd>
        <dt>Penyelenggara</dt>  <dd><?= aman($p['penyelenggara']) ?></dd>
        <dt>Tingkat</dt>        <dd><?= $label_tingkat[$p['tingkat_kegiatan']] ?></dd>
        <dt>Tanggal</dt>        <dd><?= format_tanggal($p['tanggal_kegiatan']) ?></dd>
        <dt>Lokasi</dt>         <dd><?= $p['lokasi'] ? aman($p['lokasi']) : '-' ?></dd>
        <dt>Deskripsi</dt>      <dd><?= nl2br(aman($p['deskripsi'])) ?></dd>
    </dl>
</section>

<section class="kartu">
    <h2>Publikasi</h2>
    <ul class="daftar-tautan">
        <?php foreach ($publikasi as $pub): ?>
            <li>
                <?= $label_media[$pub['media_publikasi']] ?>,
                <?= format_tanggal($pub['diterbitkan_pada']) ?>:
                <a href="<?= aman($pub['tautan_publikasi']) ?>" target="_blank" rel="noopener">Buka tautan</a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

</div>

<?php require 'komponen/kaki_publik.php'; ?>
