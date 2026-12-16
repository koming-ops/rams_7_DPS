<?php
// Menu samping untuk pengguna yang sudah login. Isi menu berbeda untuk mahasiswa dan Tim Media.
$peran_saya = $_SESSION['peran'];

if ($peran_saya === 'mahasiswa') {
    $menu = [
        'dasbor'    => ['Dasbor', 'mahasiswa/dasbor.php'],
        'tambah'    => ['Pengajuan baru', 'mahasiswa/tambah_pengajuan.php'],
        'pengajuan' => ['Pengajuan saya', 'mahasiswa/pengajuan.php'],
        'prestasi'  => ['Daftar prestasi', 'prestasi.php'],
        'profil'    => ['Profil', 'profil.php'],
    ];
} elseif ($peran_saya === 'media') {
    $menu = [
        'dasbor'    => ['Dasbor', 'media/dasbor.php'],
        'pengajuan' => ['Daftar pengajuan', 'media/pengajuan.php'],
        'publikasi' => ['Publikasi', 'media/publikasi.php'],
        'pengguna'  => ['Pengguna', 'media/pengguna.php'],
        'laporan'   => ['Rekapitulasi', 'media/laporan.php'],
        'prestasi'  => ['Daftar prestasi', 'prestasi.php'],
        'profil'    => ['Profil', 'profil.php'],
    ];
}
?>
<aside class="samping">
    <a class="merek" href="<?= $url_dasar ?>index.php">
        <img src="<?= $url_dasar ?>aset/gambar/logo-si.jpg" alt="Logo Program Studi Sistem Informasi Undiksha">
        <span>
            <strong>RAMS</strong>
            <small>Prestasi Mahasiswa SI</small>
        </span>
    </a>

    <nav>
        <?php foreach ($menu as $kunci => $item): ?>
            <a href="<?= $url_dasar . $item[1] ?>" class="<?= $kunci === $menu_aktif ? 'aktif' : '' ?>">
                <?= $item[0] ?>
            </a>
        <?php endforeach; ?>

        <a href="<?= $url_dasar ?>keluar.php" class="menu-keluar">Keluar</a>
    </nav>
</aside>
