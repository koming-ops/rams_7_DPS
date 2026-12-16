<?php
// Bagian atas halaman untuk pengguna yang sudah login: tag <head>, menu samping, dan bilah atas.
// Halaman publik memakai komponen/kepala_publik.php.
// Sebelum memanggil file ini, halaman mengisi $judul_halaman dan $menu_aktif.
$judul_halaman = $judul_halaman ?? 'RAMS';
$menu_aktif    = $menu_aktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= aman($judul_halaman) ?> | RAMS</title>
    <link rel="stylesheet" href="<?= $url_dasar ?>aset/css/gaya.css">
</head>
<body>
<div class="tata-letak">
    <?php require __DIR__ . '/navigasi.php'; ?>

    <div class="konten">
        <header class="bilah-atas">
            <span class="bilah-judul">Recognition and Achievement Management System</span>
            <span class="bilah-pengguna">
                <?= aman($_SESSION['nama_lengkap']) ?>
                <small><?= $label_peran[$_SESSION['peran']] ?></small>
            </span>
        </header>

        <main class="isi">
            <?php
            // Menampilkan pesan sukses atau galat dari halaman sebelumnya, lalu menghapusnya.
            if (isset($_SESSION['pesan'])):
                $pesan = $_SESSION['pesan'];
                unset($_SESSION['pesan']);
            ?>
                <div class="pesan pesan-<?= aman($pesan['jenis']) ?>"><?= $pesan['isi'] ?></div>
            <?php endif; ?>
