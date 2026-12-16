<?php
// Daftar seluruh pengajuan untuk Tim Media, dengan saringan kategori, tingkat, status, dan tanggal.
require_once '../pemeriksaan/cek_media.php';

$cari     = trim($_GET['cari'] ?? '');
$kategori = $_GET['kategori'] ?? '';
$tingkat  = $_GET['tingkat'] ?? '';
$status   = $_GET['status'] ?? '';
$dari     = $_GET['dari'] ?? '';
$sampai   = $_GET['sampai'] ?? '';

// Kondisi WHERE disusun sesuai saringan yang diisi.
$kondisi = ['1 = 1'];
$nilai   = [];

if ($cari !== '') {
    $kondisi[] = '(p.judul LIKE ? OR u.nama_lengkap LIKE ? OR u.nomor_identitas LIKE ?)';
    array_push($nilai, "%$cari%", "%$cari%", "%$cari%");
}
if (isset($label_kategori[$kategori])) { $kondisi[] = 'p.kategori = ?';         $nilai[] = $kategori; }
if (isset($label_tingkat[$tingkat]))   { $kondisi[] = 'p.tingkat_kegiatan = ?'; $nilai[] = $tingkat; }
if (isset($label_status[$status]))     { $kondisi[] = 'p.status = ?';           $nilai[] = $status; }
if (tanggal_valid($dari))              { $kondisi[] = 'p.tanggal_kegiatan >= ?'; $nilai[] = $dari; }
if (tanggal_valid($sampai))            { $kondisi[] = 'p.tanggal_kegiatan <= ?'; $nilai[] = $sampai; }

$daftar = ambil_semua(
    'SELECT p.*, u.nama_lengkap, u.nomor_identitas
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE ' . implode(' AND ', $kondisi) . '
     ORDER BY p.dibuat_pada DESC',
    $nilai
);

$judul_halaman = 'Daftar Pengajuan';
$menu_aktif    = 'pengajuan';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Daftar Pengajuan</h1>
        <p>Seluruh pengajuan prestasi dari mahasiswa.</p>
    </div>
</div>

<form class="saring" method="get">
    <input type="text" name="cari" placeholder="Judul, nama, atau NIM" value="<?= aman($cari) ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?= pilihan($label_kategori, $kategori) ?>
    </select>
    <select name="tingkat">
        <option value="">Semua tingkat</option>
        <?= pilihan($label_tingkat, $tingkat) ?>
    </select>
    <select name="status">
        <option value="">Semua status</option>
        <?= pilihan($label_status, $status) ?>
    </select>
    <label class="label-sebaris">Dari <input type="date" name="dari" value="<?= aman($dari) ?>"></label>
    <label class="label-sebaris">Sampai <input type="date" name="sampai" value="<?= aman($sampai) ?>"></label>
    <button class="tombol tombol-garis" type="submit">Terapkan</button>
</form>

<section class="kartu">
    <p class="redup"><?= count($daftar) ?> pengajuan ditemukan.</p>
    <?php if ($daftar): ?>
        <div class="tabel-bungkus">
            <table>
                <thead>
                    <tr><th>No</th><th>Mahasiswa</th><th>Judul prestasi</th><th>Kategori</th><th>Tingkat</th><th>Tanggal kegiatan</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= aman($p['nama_lengkap']) ?><small class="redup"><?= aman($p['nomor_identitas']) ?></small></td>
                            <td><?= aman($p['judul']) ?></td>
                            <td><?= $label_kategori[$p['kategori']] ?></td>
                            <td><?= $label_tingkat[$p['tingkat_kegiatan']] ?></td>
                            <td><?= format_tanggal($p['tanggal_kegiatan']) ?></td>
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
