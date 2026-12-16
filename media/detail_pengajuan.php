<?php
// Halaman pemeriksaan: Tim Media melihat data pengajuan, lalu menolak atau memublikasikannya.
require_once '../pemeriksaan/cek_media.php';

$id = (int) ($_GET['id'] ?? 0);

$p = ambil_satu(
    'SELECT p.*, u.nama_lengkap, u.nomor_identitas, u.surel
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.id_pengajuan = ?',
    [$id]
);
if (!$p) {
    set_pesan('galat', 'Pengajuan tidak ditemukan.');
    pindah('media/pengajuan.php');
}

$riwayat = ambil_semua(
    'SELECT r.*, u.nama_lengkap AS pemeriksa
     FROM riwayat_verifikasi r
     JOIN pengguna u ON u.id_pengguna = r.id_pemeriksa
     WHERE r.id_pengajuan = ?
     ORDER BY r.diperiksa_pada DESC, r.id_verifikasi DESC',
    [$id]
);
$publikasi = ambil_semua(
    'SELECT pb.*, u.nama_lengkap AS penerbit
     FROM publikasi pb
     JOIN pengguna u ON u.id_pengguna = pb.id_penerbit
     WHERE pb.id_pengajuan = ?
     ORDER BY pb.diterbitkan_pada',
    [$id]
);

$judul_halaman = 'Pemeriksaan Pengajuan';
$menu_aktif    = 'pengajuan';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1><?= aman($p['judul']) ?></h1>
        <p>Status: <?= badge_status($p['status']) ?></p>
    </div>
    <a class="tombol tombol-garis" href="pengajuan.php">Kembali</a>
</div>

<section class="kartu">
    <h2>Data pengajuan</h2>
    <dl class="rincian">
        <dt>Mahasiswa</dt>        <dd><?= aman($p['nama_lengkap']) ?> (<?= aman($p['nomor_identitas']) ?>), <?= aman($p['surel']) ?></dd>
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

<?php if ($p['status'] === 'terkirim'): ?>
    <!-- Keputusan hanya bisa diambil untuk pengajuan berstatus Terkirim. -->
    <div class="dua-kolom">
        <section class="kartu">
            <h2>Tolak pengajuan</h2>
            <form method="post" action="../aksi/tolak_pengajuan.php" class="formulir">
                <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
                <label for="catatan">Alasan penolakan</label>
                <textarea id="catatan" name="catatan" rows="4" required placeholder="Jelaskan data yang perlu diperbaiki"></textarea>
                <button type="submit" class="tombol tombol-bahaya">Tolak</button>
            </form>
        </section>
        <section class="kartu">
            <h2>Publikasikan</h2>
            <p>Jika data sudah layak, publikasikan prestasi di media resmi program studi, lalu catat tautannya.
               Status akan berubah menjadi Terbit setelah tautan disimpan.</p>
            <a class="tombol" href="publikasi.php?id=<?= $id ?>">Catat publikasi</a>
        </section>
    </div>
<?php elseif ($p['status'] === 'terbit'): ?>
    <section class="kartu">
        <a class="tombol tombol-garis" href="publikasi.php?id=<?= $id ?>">Tambah tautan publikasi</a>
    </section>
<?php endif; ?>

<section class="kartu">
    <h2>Riwayat keputusan</h2>
    <?php if (!$riwayat): ?>
        <p class="kosong">Belum ada keputusan.</p>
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
                <?= $label_media[$pub['media_publikasi']] ?>, <?= format_tanggal($pub['diterbitkan_pada']) ?>
                oleh <?= aman($pub['penerbit']) ?>:
                <a href="<?= aman($pub['tautan_publikasi']) ?>" target="_blank" rel="noopener"><?= aman($pub['tautan_publikasi']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php require '../komponen/kaki.php'; ?>
