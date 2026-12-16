<?php
// Halaman formulir masuk untuk mahasiswa dan Tim Media.
require_once 'konfigurasi/basis_data.php';

// Jika sudah masuk, langsung ke dasbor sesuai peran.
if (isset($_SESSION['id_pengguna'])) {
    pindah($_SESSION['peran'] === 'media' ? 'media/dasbor.php' : 'mahasiswa/dasbor.php');
}

$judul_halaman = 'Masuk';
$menu_aktif    = 'masuk';
require 'komponen/kepala_publik.php';
?>

<div class="wadah bagian">

<section class="kartu kartu-sempit kartu-masuk">
    <img src="<?= $url_dasar ?>aset/gambar/logo-si.jpg" alt="Logo Program Studi Sistem Informasi Undiksha" class="logo-masuk">
    <h1>Masuk</h1>
    <p class="redup">Gunakan surel dan kata sandi akun RAMS Anda.</p>

    <form method="post" action="autentikasi.php" class="formulir">
        <label for="surel">Surel</label>
        <input type="email" id="surel" name="surel" required value="<?= aman($_SESSION['surel_lama'] ?? '') ?>">

        <label for="kata_sandi">Kata sandi</label>
        <input type="password" id="kata_sandi" name="kata_sandi" required>

        <button type="submit" class="tombol tombol-penuh">Masuk</button>
    </form>

    <p class="catatan-bawah">Belum memiliki akun? <a href="daftar.php">Registrasi mahasiswa</a></p>
</section>

<?php
unset($_SESSION['surel_lama']);
echo '</div>';
require 'komponen/kaki_publik.php';
?>
