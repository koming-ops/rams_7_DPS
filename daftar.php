<?php
// Halaman registrasi. Akun yang dibuat di sini selalu berperan mahasiswa.
require_once 'konfigurasi/basis_data.php';

if (isset($_SESSION['id_pengguna'])) {
    pindah('index.php');
}

// Isian sebelumnya dikembalikan jika registrasi gagal.
$lama = $_SESSION['isian_lama'] ?? [];
unset($_SESSION['isian_lama']);

$judul_halaman = 'Registrasi';
$menu_aktif    = 'daftar';
require 'komponen/kepala_publik.php';
?>

<div class="wadah bagian">

<section class="kartu kartu-sempit kartu-masuk">
    <img src="<?= $url_dasar ?>aset/gambar/logo-si.jpg" alt="Logo Program Studi Sistem Informasi Undiksha" class="logo-masuk">
    <h1>Registrasi Mahasiswa</h1>
    <p class="redup">Buat akun untuk mengajukan prestasi.</p>

    <form method="post" action="proses_daftar.php" class="formulir">
        <label for="nama_lengkap">Nama lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150" required value="<?= aman($lama['nama_lengkap'] ?? '') ?>">

        <label for="nomor_identitas">NIM</label>
        <input type="text" id="nomor_identitas" name="nomor_identitas" maxlength="30" required value="<?= aman($lama['nomor_identitas'] ?? '') ?>">

        <label for="surel">Surel</label>
        <input type="email" id="surel" name="surel" maxlength="150" required value="<?= aman($lama['surel'] ?? '') ?>">

        <label for="kata_sandi">Kata sandi</label>
        <input type="password" id="kata_sandi" name="kata_sandi" minlength="8" required>
        <small class="redup">Minimal 8 karakter.</small>

        <button type="submit" class="tombol tombol-penuh">Daftar</button>
    </form>

    <p class="catatan-bawah">Sudah memiliki akun? <a href="masuk.php">Masuk</a></p>
</section>

</div>

<?php require 'komponen/kaki_publik.php'; ?>
