<?php
// Daftar seluruh pengajuan milik mahasiswa yang sedang masuk, dengan pencarian serta saringan kategori dan status.
require_once '../pemeriksaan/cek_mahasiswa.php';

$cari   = trim($_GET['cari'] ?? '');
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';

// Mahasiswa hanya melihat pengajuan miliknya sendiri.
$kondisi = ['id_pengguna = ?'];
$nilai   = [$_SESSION['id_pengguna']];

if ($cari !== '') {
    $kondisi[] = '(judul LIKE ? OR nama_kegiatan LIKE ?)';
    array_push($nilai, "%$cari%", "%$cari%");
}
if (isset($label_kategori[$kategori])) { $kondisi[] = 'kategori = ?'; $nilai[] = $kategori; }
if (isset($label_status[$status])) { $kondisi[] = 'status = ?'; $nilai[] = $status; }

$daftar = ambil_semua(
    'SELECT * FROM pengajuan WHERE ' . implode(' AND ', $kondisi) . ' ORDER BY dibuat_pada DESC',
    $nilai
);

$judul_halaman = 'Pengajuan Saya';
$menu_aktif    = 'pengajuan';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Pengajuan Saya</h1>
        <p>Daftar prestasi yang telah Anda ajukan.</p>
    </div>
    <a class="tombol" href="tambah_pengajuan.php">Ajukan prestasi</a>
</div>

<form class="saring" method="get">
    <input type="text" name="cari" placeholder="Cari judul atau kegiatan" value="<?= aman($cari) ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?= pilihan($label_kategori, $kategori) ?>
    </select>
    <select name="status">
        <option value="">Semua status</option>
        <?= pilihan($label_status, $status) ?>
    </select>
    <button class="tombol tombol-garis" type="submit">Terapkan</button>
</form>

<section class="kartu">
    <?php if (!$daftar): ?>
        <p class="kosong">Tidak ada pengajuan yang ditemukan.</p>
    <?php else: ?>
        <div class="tabel-bungkus">
            <table>
                <thead>
                    <tr><th>No</th><th>Judul prestasi</th><th>Kategori</th><th>Tanggal kegiatan</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= aman($p['judul']) ?></td>
                            <td><?= $label_kategori[$p['kategori']] ?></td>
                            <td><?= format_tanggal($p['tanggal_kegiatan']) ?></td>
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
