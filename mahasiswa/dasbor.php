<?php
// Dasbor mahasiswa: jumlah pengajuan miliknya per status dan lima pengajuan terbaru.
require_once '../pemeriksaan/cek_mahasiswa.php';

$id_saya = $_SESSION['id_pengguna'];

// Menghitung jumlah pengajuan per status dalam satu kueri.
$jumlah = ambil_satu(
    "SELECT COUNT(*) AS total,
            SUM(status = 'terkirim') AS terkirim,
            SUM(status = 'tolak') AS tolak,
            SUM(status = 'terbit') AS terbit
     FROM pengajuan WHERE id_pengguna = ?",
    [$id_saya]
);

$terbaru = ambil_semua(
    'SELECT * FROM pengajuan WHERE id_pengguna = ? ORDER BY dibuat_pada DESC LIMIT 5',
    [$id_saya]
);

$judul_halaman = 'Dasbor Mahasiswa';
$menu_aktif    = 'dasbor';
require '../komponen/kepala.php';
?>

<section class="sambutan-dasbor">
    <div>
        <h1>Selamat datang, <?= aman($_SESSION['nama_lengkap']) ?></h1>
        <p>Pantau status pengajuan prestasi Anda di sini. Prestasi yang sudah terbit akan tampil di halaman utama.</p>
    </div>
    <a class="tombol" href="tambah_pengajuan.php">Ajukan prestasi</a>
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
        <p class="kosong">Anda belum memiliki pengajuan.</p>
    <?php else: ?>
        <div class="tabel-bungkus">
            <table>
                <thead><tr><th>Judul</th><th>Kategori</th><th>Diajukan</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($terbaru as $p): ?>
                        <tr>
                            <td><?= aman($p['judul']) ?></td>
                            <td><?= $label_kategori[$p['kategori']] ?></td>
                            <td><?= format_tanggal($p['dibuat_pada']) ?></td>
                            <td><?= badge_status($p['status']) ?></td>
                            <td><a class="tombol tombol-kecil tombol-garis" href="detail_pengajuan.php?id=<?= $p['id_pengajuan'] ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require '../komponen/kaki.php'; ?>
