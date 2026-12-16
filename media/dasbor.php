<?php
// Dasbor Tim Media: statistik seluruh pengajuan dan pengajuan terbaru.
require_once '../pemeriksaan/cek_media.php';

$jumlah = ambil_satu(
    "SELECT COUNT(*) AS total,
            SUM(status = 'terkirim') AS terkirim,
            SUM(status = 'tolak') AS tolak,
            SUM(status = 'terbit') AS terbit
     FROM pengajuan"
);

$terbaru = ambil_semua(
    'SELECT p.*, u.nama_lengkap
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     ORDER BY p.dibuat_pada DESC LIMIT 5'
);

$judul_halaman = 'Dasbor Tim Media';
$menu_aktif    = 'dasbor';
require '../komponen/kepala.php';
?>

<section class="sambutan-dasbor">
    <div>
        <h1>Selamat datang, <?= aman($_SESSION['nama_lengkap']) ?></h1>
        <p>Ada <?= (int) $jumlah['terkirim'] ?> pengajuan berstatus Terkirim yang menunggu pemeriksaan.</p>
    </div>
    <a class="tombol" href="pengajuan.php?status=terkirim">Periksa pengajuan</a>
</section>

<div class="statistik">
    <div class="stat"><span>Total</span><strong><?= (int) $jumlah['total'] ?></strong></div>
    <div class="stat stat-terkirim"><span>Terkirim</span><strong><?= (int) $jumlah['terkirim'] ?></strong></div>
    <div class="stat stat-tolak"><span>Tolak</span><strong><?= (int) $jumlah['tolak'] ?></strong></div>
    <div class="stat stat-terbit"><span>Terbit</span><strong><?= (int) $jumlah['terbit'] ?></strong></div>
</div>

<section class="kartu">
    <div class="kepala-kartu">
        <h2>Pengajuan terbaru</h2>
        <a href="pengajuan.php">Lihat semua</a>
    </div>
    <?php if (!$terbaru): ?>
        <p class="kosong">Belum ada pengajuan.</p>
    <?php else: ?>
        <div class="tabel-bungkus">
            <table>
                <thead><tr><th>Mahasiswa</th><th>Judul prestasi</th><th>Diajukan</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($terbaru as $p): ?>
                        <tr>
                            <td><?= aman($p['nama_lengkap']) ?></td>
                            <td><?= aman($p['judul']) ?></td>
                            <td><?= format_tanggal($p['dibuat_pada']) ?></td>
                            <td><?= badge_status($p['status']) ?></td>
                            <td><a class="tombol tombol-kecil tombol-garis" href="detail_pengajuan.php?id=<?= $p['id_pengajuan'] ?>">Periksa</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require '../komponen/kaki.php'; ?>
