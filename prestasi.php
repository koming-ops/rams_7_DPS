<?php
// Halaman publik: daftar lengkap prestasi yang sudah terbit, dengan pencarian. Tidak perlu login.
require_once 'konfigurasi/basis_data.php';

$cari     = trim($_GET['cari'] ?? '');
$kategori = $_GET['kategori'] ?? '';
$tingkat  = $_GET['tingkat'] ?? '';

// Kondisi dasar: hanya prestasi berstatus terbit yang tampil.
$kondisi = ["p.status = 'terbit'"];
$nilai   = [];

if ($cari !== '') {
    $kondisi[] = '(p.judul LIKE ? OR p.nama_kegiatan LIKE ? OR u.nama_lengkap LIKE ?)';
    array_push($nilai, "%$cari%", "%$cari%", "%$cari%");
}
if (isset($label_kategori[$kategori])) { $kondisi[] = 'p.kategori = ?'; $nilai[] = $kategori; }
if (isset($label_tingkat[$tingkat])) { $kondisi[] = 'p.tingkat_kegiatan = ?'; $nilai[] = $tingkat; }

$daftar = ambil_semua(
    "SELECT p.*, u.nama_lengkap
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE " . implode(' AND ', $kondisi) . "
     ORDER BY p.tanggal_kegiatan DESC",
    $nilai
);

$judul_halaman = 'Daftar Prestasi';
$menu_aktif    = 'prestasi';
require 'komponen/kepala_publik.php';
?>

<div class="wadah bagian">

<div class="kepala-halaman">
    <div>
        <h1>Daftar Prestasi</h1>
        <p>Prestasi mahasiswa Program Studi Sistem Informasi yang telah dipublikasikan.</p>
    </div>
    <?php if (($_SESSION['peran'] ?? '') !== 'media'): ?>
        <a class="tombol" href="<?= $url_dasar ?>mahasiswa/tambah_pengajuan.php">Ajukan prestasi</a>
    <?php endif; ?>
</div>

<form class="saring" method="get">
    <input type="text" name="cari" placeholder="Cari judul, kegiatan, atau nama" value="<?= aman($cari) ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?= pilihan($label_kategori, $kategori) ?>
    </select>
    <select name="tingkat">
        <option value="">Semua tingkat</option>
        <?= pilihan($label_tingkat, $tingkat) ?>
    </select>
    <button class="tombol tombol-garis" type="submit">Terapkan</button>
</form>

<section class="kartu">
    <?php if (count($daftar) === 0): ?>
        <p class="kosong">Belum ada prestasi yang sesuai.</p>
    <?php else: ?>
        <div class="tabel-bungkus">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Prestasi</th>
                        <th>Mahasiswa</th>
                        <th>Kategori</th>
                        <th>Tingkat</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?= aman($p['judul']) ?>
                                <small class="redup"><?= aman($p['capaian']) ?>, <?= aman($p['nama_kegiatan']) ?></small>
                            </td>
                            <td><?= aman($p['nama_lengkap']) ?></td>
                            <td><?= $label_kategori[$p['kategori']] ?></td>
                            <td><?= $label_tingkat[$p['tingkat_kegiatan']] ?></td>
                            <td><?= format_tanggal($p['tanggal_kegiatan']) ?></td>
                            <td><a class="tombol tombol-kecil tombol-garis" href="detail_prestasi.php?id=<?= $p['id_pengajuan'] ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

</div>

<?php require 'komponen/kaki_publik.php'; ?>
