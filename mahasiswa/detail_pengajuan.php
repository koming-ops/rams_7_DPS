<?php
// Detail satu pengajuan milik mahasiswa, beserta riwayat pemeriksaan dan tautan publikasi.
require_once '../pemeriksaan/cek_mahasiswa.php';

$id = (int) ($_GET['id'] ?? 0);

// Syarat id_pengguna memastikan mahasiswa tidak bisa membuka pengajuan orang lain.
$p = ambil_satu(
    'SELECT * FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ?',
    [$id, $_SESSION['id_pengguna']]
);
if (!$p) {
    set_pesan('galat', 'Pengajuan tidak ditemukan.');
    pindah('mahasiswa/pengajuan.php');
}

$riwayat = ambil_semua(
    'SELECT r.*, u.nama_lengkap AS pemeriksa
     FROM riwayat_verifikasi r
     JOIN pengguna u ON u.id_pengguna = r.id_pemeriksa
     WHERE r.id_pengajuan = ?
     ORDER BY r.diperiksa_pada DESC, r.id_verifikasi DESC',
    [$id]
);
$publikasi = ambil_semua('SELECT * FROM publikasi WHERE id_pengajuan = ? ORDER BY diterbitkan_pada', [$id]);

$bisa_ubah  = boleh_diubah($p['status'], count($riwayat));
$bisa_hapus = boleh_dihapus($p['status'], count($riwayat));

$judul_halaman = 'Detail Pengajuan';
$menu_aktif    = 'pengajuan';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1><?= aman($p['judul']) ?></h1>
        <p>Status: <?= badge_status($p['status']) ?></p>
    </div>
    <div class="grup-tombol">
        <?php if ($bisa_ubah): ?>
            <a class="tombol" href="ubah_pengajuan.php?id=<?= $id ?>"><?= $p['status'] === 'tolak' ? 'Perbaiki' : 'Ubah' ?></a>
        <?php endif; ?>
        <?php if ($bisa_hapus): ?>
            <form method="post" action="../aksi/hapus_pengajuan.php" class="form-hapus">
                <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
                <button type="submit" class="tombol tombol-bahaya">Hapus</button>
            </form>
        <?php endif; ?>
        <a class="tombol tombol-garis" href="pengajuan.php">Kembali</a>
    </div>
</div>

<section class="kartu">
    <dl class="rincian">
        <dt>Kategori</dt>         <dd><?= $label_kategori[$p['kategori']] ?>, <?= aman($p['subkategori']) ?></dd>
        <dt>Nama kegiatan</dt>    <dd><?= aman($p['nama_kegiatan']) ?></dd>
        <dt>Penyelenggara</dt>    <dd><?= aman($p['penyelenggara']) ?></dd>
        <dt>Tanggal kegiatan</dt> <dd><?= format_tanggal($p['tanggal_kegiatan']) ?></dd>
        <dt>Lokasi</dt>           <dd><?= $p['lokasi'] ? aman($p['lokasi']) : '-' ?></dd>
        <dt>Tingkat</dt>          <dd><?= $label_tingkat[$p['tingkat_kegiatan']] ?></dd>
        <dt>Capaian</dt>          <dd><?= aman($p['capaian']) ?></dd>
        <dt>Deskripsi</dt>        <dd><?= nl2br(aman($p['deskripsi'])) ?></dd>
        <dt>Tautan bukti</dt>
        <dd><?= $p['tautan_bukti'] ? '<a href="' . aman($p['tautan_bukti']) . '" target="_blank" rel="noopener">' . aman($p['tautan_bukti']) . '</a>' : '-' ?></dd>
        <dt>Diajukan</dt>         <dd><?= format_tanggal($p['dibuat_pada']) ?></dd>
    </dl>
</section>

<section class="kartu">
    <h2>Riwayat pemeriksaan</h2>
    <?php if (!$riwayat): ?>
        <p class="kosong">Belum diperiksa oleh Tim Media.</p>
    <?php else: ?>
        <ul class="riwayat">
            <?php foreach ($riwayat as $r): ?>
                <li>
                    <?= badge_status($r['keputusan']) ?>
                    <span class="redup"><?= format_tanggal($r['diperiksa_pada']) ?> oleh <?= aman($r['pemeriksa']) ?></span>
                    <?php if ($r['catatan']): ?><p><?= nl2br(aman($r['catatan'])) ?></p><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php if ($publikasi): ?>
<section class="kartu">
    <h2>Tautan publikasi</h2>
    <ul class="daftar-tautan">
        <?php foreach ($publikasi as $pub): ?>
            <li>
                <?= $label_media[$pub['media_publikasi']] ?>, <?= format_tanggal($pub['diterbitkan_pada']) ?>:
                <a href="<?= aman($pub['tautan_publikasi']) ?>" target="_blank" rel="noopener"><?= aman($pub['tautan_publikasi']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php require '../komponen/kaki.php'; ?>
