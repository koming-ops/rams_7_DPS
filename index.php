<?php
// Halaman utama (beranda) untuk umum. Bisa dibuka tanpa login.
// Susunan: hero, 01 angka, 02 kabar prestasi, 03 mahasiswa berprestasi, 04 kategori.
require_once 'konfigurasi/basis_data.php';

// Ringkasan jumlah prestasi yang sudah terbit.
$ringkasan = ambil_satu(
    "SELECT COUNT(*) AS total,
            COUNT(DISTINCT id_pengguna) AS mahasiswa,
            SUM(kategori = 'akademik') AS akademik,
            SUM(kategori = 'nonakademik') AS nonakademik,
            SUM(tingkat_kegiatan IN ('nasional', 'internasional')) AS nasional
     FROM pengajuan WHERE status = 'terbit'"
);

// Lima prestasi terbit terbaru. Yang pertama ditampilkan sebagai kartu sorotan di hero.
$terbaru = ambil_semua(
    "SELECT p.*, u.nama_lengkap
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.status = 'terbit'
     ORDER BY p.tanggal_kegiatan DESC
     LIMIT 5"
);
$sorotan = $terbaru[0] ?? null;

// Tiga mahasiswa dengan prestasi terbit terbanyak.
// Jika jumlahnya sama, yang lebih banyak di tingkat nasional atau internasional ditaruh di atas.
$teratas = ambil_semua(
    "SELECT u.nama_lengkap,
            COUNT(*) AS jumlah,
            SUM(p.tingkat_kegiatan IN ('nasional', 'internasional')) AS jumlah_nasional,
            MAX(p.tanggal_kegiatan) AS terakhir
     FROM pengajuan p
     JOIN pengguna u ON u.id_pengguna = p.id_pengguna
     WHERE p.status = 'terbit'
     GROUP BY u.id_pengguna, u.nama_lengkap
     ORDER BY jumlah DESC, jumlah_nasional DESC, terakhir DESC
     LIMIT 3"
);

$judul_halaman = 'Beranda';
$menu_aktif    = 'beranda';
require 'komponen/kepala_publik.php';
?>

<!-- Hero: judul besar di kiri, kartu sorotan prestasi terbaru di kanan -->
<section class="hero">
    <div class="wadah hero-isi">
        <div>
            <span class="alis">Program Studi Sistem Informasi Undiksha</span>
            <h1 class="judul-besar">Rayakan <em>prestasi</em> mahasiswa Sistem Informasi</h1>
            <p>
                Mahasiswa mengajukan prestasinya lewat RAMS, Tim Media memeriksa datanya,
                lalu prestasi yang layak dipublikasikan dan tampil di halaman ini.
            </p>
            <div class="grup-tombol">
                <?php if (($_SESSION['peran'] ?? '') !== 'media'): ?>
                    <a class="tombol" href="<?= $url_dasar ?>mahasiswa/tambah_pengajuan.php">Ajukan prestasi</a>
                <?php endif; ?>
                <a class="tombol tombol-garis" href="<?= $url_dasar ?>prestasi.php">Lihat semua prestasi</a>
            </div>

            <?php if ($teratas): ?>
                <div class="hero-angka">
                    <div class="tumpukan-inisial">
                        <?php foreach ($teratas as $m): ?>
                            <span class="inisial"><?= aman(inisial($m['nama_lengkap'])) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div>
                        <strong><?= (int) $ringkasan['mahasiswa'] ?> mahasiswa</strong>
                        <span>sudah memiliki prestasi yang terbit</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($sorotan): ?>
            <div class="sorotan">
                <article class="kartu-sorotan">
                    <span class="alis">Prestasi terbaru</span>
                    <span class="capaian-besar"><?= aman($sorotan['capaian']) ?></span>
                    <h3><?= aman($sorotan['judul']) ?></h3>
                    <p>
                        <?= aman($sorotan['nama_kegiatan']) ?>, <?= $label_tingkat[$sorotan['tingkat_kegiatan']] ?>,
                        <?= format_tanggal($sorotan['tanggal_kegiatan']) ?>
                    </p>
                    <div class="pemilik">
                        <span class="inisial"><?= aman(inisial($sorotan['nama_lengkap'])) ?></span>
                        <span><?= aman($sorotan['nama_lengkap']) ?></span>
                        <a href="<?= $url_dasar ?>detail_prestasi.php?id=<?= $sorotan['id_pengajuan'] ?>">Baca detail</a>
                    </div>
                </article>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 01. Angka ringkasan -->
<section class="wadah bagian-besar">
    <div class="kepala-bagian">
        <div>
            <span class="nomor-bagian">01</span>
            <h2 class="judul-besar">Prestasi dalam angka</h2>
        </div>
        <p>Jumlah prestasi yang sudah diperiksa dan dipublikasikan oleh Tim Media Program Studi Sistem Informasi.</p>
    </div>
    <div class="blok-angka">
        <div class="blok blok-utama">
            <strong><?= (int) $ringkasan['total'] ?></strong>
            <span>Prestasi mahasiswa yang sudah terbit di RAMS.</span>
        </div>
        <div class="blok blok-dongker">
            <strong><?= (int) $ringkasan['nasional'] ?></strong>
            <span>Prestasi tingkat nasional dan internasional.</span>
        </div>
        <div class="blok">
            <strong><?= (int) $ringkasan['mahasiswa'] ?></strong>
            <span>Mahasiswa yang prestasinya sudah dipublikasikan.</span>
        </div>
    </div>
</section>

<!-- 02. Kabar prestasi dalam bentuk baris daftar bernomor -->
<section class="latar-abu">
    <div class="wadah bagian-besar">
        <div class="kepala-bagian">
            <div>
                <span class="nomor-bagian">02</span>
                <h2 class="judul-besar">Kabar prestasi</h2>
            </div>
            <p>Prestasi terbaru yang sudah terbit. <a href="<?= $url_dasar ?>prestasi.php">Lihat semua prestasi</a></p>
        </div>

        <?php if (!$terbaru): ?>
            <p class="kosong">Belum ada prestasi yang dipublikasikan.</p>
        <?php else: ?>
            <div class="daftar-baris">
                <?php foreach ($terbaru as $i => $p): ?>
                    <a class="baris" href="<?= $url_dasar ?>detail_prestasi.php?id=<?= $p['id_pengajuan'] ?>">
                        <span class="baris-nomor"><?= sprintf('%02d', $i + 1) ?></span>
                        <div>
                            <h3><?= aman($p['judul']) ?></h3>
                            <small>
                                <?= $label_kategori[$p['kategori']] ?>, <?= $label_tingkat[$p['tingkat_kegiatan']] ?>,
                                <?= format_tanggal($p['tanggal_kegiatan']) ?>
                            </small>
                        </div>
                        <div class="baris-pemilik">
                            <span class="inisial"><?= aman(inisial($p['nama_lengkap'])) ?></span>
                            <span><?= aman($p['nama_lengkap']) ?></span>
                        </div>
                        <span class="label-capaian"><?= aman($p['capaian']) ?></span>
                        <span class="panah">&rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 03. Mahasiswa berprestasi -->
<?php if ($teratas): ?>
<section class="wadah bagian-besar">
    <div class="dua-sisi">
        <div class="sisi-judul">
            <span class="nomor-bagian">03</span>
            <h2 class="judul-besar">Mahasiswa berprestasi</h2>
            <p>Tiga mahasiswa dengan jumlah prestasi terbit terbanyak.</p>
        </div>
        <div class="sisi-isi">
            <?php foreach ($teratas as $i => $m): ?>
                <div class="peringkat-baris">
                    <span class="peringkat-nomor"><?= $i + 1 ?></span>
                    <span class="inisial"><?= aman(inisial($m['nama_lengkap'])) ?></span>
                    <div class="peringkat-nama">
                        <strong><?= aman($m['nama_lengkap']) ?></strong>
                        <span>
                            <?= (int) $m['jumlah_nasional'] ?> tingkat nasional atau internasional,
                            <a href="<?= $url_dasar ?>prestasi.php?cari=<?= urlencode($m['nama_lengkap']) ?>">lihat prestasinya</a>
                        </span>
                    </div>
                    <div class="peringkat-jumlah">
                        <strong><?= (int) $m['jumlah'] ?></strong>
                        <span>prestasi</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 04. Kategori -->
<section class="latar-abu">
    <div class="wadah bagian-besar">
        <div class="kepala-bagian">
            <div>
                <span class="nomor-bagian">04</span>
                <h2 class="judul-besar">Jelajahi kategori</h2>
            </div>
            <p>Prestasi dikelompokkan menjadi akademik dan nonakademik.</p>
        </div>
        <div class="ubin-kategori">
            <a class="ubin ubin-akademik" href="<?= $url_dasar ?>prestasi.php?kategori=akademik">
                <strong><?= (int) $ringkasan['akademik'] ?></strong>
                <h3>Akademik</h3>
                <p><?= implode(', ', $daftar_subkategori['akademik']) ?></p>
                <em>Lihat prestasi akademik &rarr;</em>
            </a>
            <a class="ubin ubin-nonakademik" href="<?= $url_dasar ?>prestasi.php?kategori=nonakademik">
                <strong><?= (int) $ringkasan['nonakademik'] ?></strong>
                <h3>Nonakademik</h3>
                <p><?= implode(', ', $daftar_subkategori['nonakademik']) ?></p>
                <em>Lihat prestasi nonakademik &rarr;</em>
            </a>
        </div>
    </div>
</section>

<div class="wadah"><p class="merek-besar">RAMS</p></div>

<?php require 'komponen/kaki_publik.php'; ?>
