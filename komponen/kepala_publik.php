<?php
// Bagian atas halaman publik (beranda, daftar prestasi, detail, masuk, registrasi).
// Tata letaknya: bar atas, kepala berisi logo dan menu, lalu isi halaman.
// Sebelum memanggil file ini, halaman mengisi $judul_halaman dan $menu_aktif.
$judul_halaman = $judul_halaman ?? 'RAMS';
$menu_aktif    = $menu_aktif ?? '';
$peran_saya    = $_SESSION['peran'] ?? 'tamu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= aman($judul_halaman) ?> | RAMS</title>
    <link rel="stylesheet" href="<?= $url_dasar ?>aset/css/gaya.css">
</head>
<body class="publik">

<div class="bar-atas">
    <div class="wadah">
        <span>Program Studi Sistem Informasi, Universitas Pendidikan Ganesha</span>
        <span class="bar-atas-tautan">
            <?php if ($peran_saya === 'tamu'): ?>
                <a href="<?= $url_dasar ?>masuk.php">Masuk</a>
                <a href="<?= $url_dasar ?>daftar.php">Registrasi</a>
            <?php else: ?>
                <a href="<?= $url_dasar . ($peran_saya === 'media' ? 'media' : 'mahasiswa') ?>/dasbor.php">Dasbor</a>
                <a href="<?= $url_dasar ?>keluar.php">Keluar</a>
            <?php endif; ?>
        </span>
    </div>
</div>

<header class="kepala-publik">
    <div class="wadah">
        <a class="logo-publik" href="<?= $url_dasar ?>index.php">
            <img src="<?= $url_dasar ?>aset/gambar/logo-si.jpg" alt="Logo Program Studi Sistem Informasi Undiksha">
            <span>
                <strong>RAMS</strong>
                <small>Prestasi Mahasiswa Sistem Informasi</small>
            </span>
        </a>
        <nav class="menu-publik">
            <a href="<?= $url_dasar ?>index.php" class="<?= $menu_aktif === 'beranda' ? 'aktif' : '' ?>">Beranda</a>
            <a href="<?= $url_dasar ?>prestasi.php" class="<?= $menu_aktif === 'prestasi' ? 'aktif' : '' ?>">Daftar Prestasi</a>
            <?php if ($peran_saya !== 'media'): ?>
                <a href="<?= $url_dasar ?>mahasiswa/tambah_pengajuan.php">Ajukan Prestasi</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php
// Pesan sukses atau galat dari halaman sebelumnya.
if (isset($_SESSION['pesan'])):
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
?>
    <div class="wadah"><div class="pesan pesan-<?= aman($pesan['jenis']) ?> jarak-pesan"><?= $pesan['isi'] ?></div></div>
<?php endif; ?>

<main>
