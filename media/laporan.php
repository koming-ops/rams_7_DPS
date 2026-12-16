<?php
// Rekapitulasi pengajuan berdasarkan kategori, tingkat, dan periode (tanggal kegiatan).
require_once '../pemeriksaan/cek_media.php';

$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

// Saringan periode dipakai oleh semua tabel rekap di halaman ini.
$kondisi = ['1 = 1'];
$nilai   = [];
if (tanggal_valid($dari))   { $kondisi[] = 'tanggal_kegiatan >= ?'; $nilai[] = $dari; }
if (tanggal_valid($sampai)) { $kondisi[] = 'tanggal_kegiatan <= ?'; $nilai[] = $sampai; }
$where = implode(' AND ', $kondisi);

// Kolom hitungan yang sama dipakai untuk setiap rekap.
$hitung = "COUNT(*) AS total,
           SUM(status = 'terkirim') AS terkirim,
           SUM(status = 'tolak') AS tolak,
           SUM(status = 'terbit') AS terbit";

$per_kategori = ambil_semua("SELECT kategori AS kelompok, $hitung FROM pengajuan WHERE $where GROUP BY kategori", $nilai);
$per_tingkat  = ambil_semua("SELECT tingkat_kegiatan AS kelompok, $hitung FROM pengajuan WHERE $where GROUP BY tingkat_kegiatan", $nilai);
$per_bulan    = ambil_semua(
    "SELECT DATE_FORMAT(tanggal_kegiatan, '%Y-%m') AS kelompok, $hitung
     FROM pengajuan WHERE $where
     GROUP BY DATE_FORMAT(tanggal_kegiatan, '%Y-%m')
     ORDER BY kelompok DESC",
    $nilai
);

// Mengubah 2026-09 menjadi September 2026.
function nama_bulan($kode)
{
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    [$tahun, $nomor] = explode('-', $kode);
    return $bulan[(int) $nomor] . ' ' . $tahun;
}

// Menampilkan satu tabel rekap. $label berisi nama tampilan tiap kelompok.
function tabel_rekap($judul, $baris, $label = null)
{
    echo '<section class="kartu"><h2>' . $judul . '</h2>';
    if (!$baris) {
        echo '<p class="kosong">Tidak ada data.</p></section>';
        return;
    }
    echo '<div class="tabel-bungkus"><table><thead><tr><th>' . $judul . '</th><th>Total</th><th>Terkirim</th><th>Tolak</th><th>Terbit</th></tr></thead><tbody>';
    foreach ($baris as $b) {
        $nama = $label ? ($label[$b['kelompok']] ?? $b['kelompok']) : nama_bulan($b['kelompok']);
        echo '<tr><td>' . aman($nama) . '</td><td>' . (int) $b['total'] . '</td><td>' . (int) $b['terkirim']
            . '</td><td>' . (int) $b['tolak'] . '</td><td>' . (int) $b['terbit'] . '</td></tr>';
    }
    echo '</tbody></table></div></section>';
}

$judul_halaman = 'Rekapitulasi';
$menu_aktif    = 'laporan';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Rekapitulasi</h1>
        <p>Jumlah pengajuan menurut kategori, tingkat, dan periode kegiatan.</p>
    </div>
    <button type="button" class="tombol tombol-garis" onclick="window.print()">Cetak</button>
</div>

<form class="saring" method="get">
    <label class="label-sebaris">Dari <input type="date" name="dari" value="<?= aman($dari) ?>"></label>
    <label class="label-sebaris">Sampai <input type="date" name="sampai" value="<?= aman($sampai) ?>"></label>
    <button class="tombol tombol-garis" type="submit">Terapkan</button>
</form>

<?php
tabel_rekap('Kategori', $per_kategori, $label_kategori);
tabel_rekap('Tingkat', $per_tingkat, $label_tingkat);
tabel_rekap('Periode', $per_bulan);
?>

<?php require '../komponen/kaki.php'; ?>
