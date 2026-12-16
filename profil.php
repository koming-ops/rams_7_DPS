<?php
// Halaman profil untuk mahasiswa dan Tim Media: melihat dan mengubah data akun sendiri.
require_once 'pemeriksaan/cek_autentikasi.php';

$saya = ambil_satu('SELECT * FROM pengguna WHERE id_pengguna = ?', [$_SESSION['id_pengguna']]);

// Jika penyimpanan gagal, isian sebelumnya dikembalikan.
$isi = $_SESSION['isian_lama'] ?? $saya;
unset($_SESSION['isian_lama']);

$judul_halaman = 'Profil';
$menu_aktif    = 'profil';
require 'komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Profil</h1>
        <p>
            <?= $label_peran[$saya['peran']] ?>,
            terdaftar sejak <?= format_tanggal($saya['dibuat_pada']) ?>.
        </p>
    </div>
</div>

<section class="kartu kartu-sedang">
    <form method="post" action="aksi/ubah_profil.php" class="formulir">
        <h2>Data akun</h2>

        <label for="nama_lengkap">Nama lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150" required value="<?= aman($isi['nama_lengkap']) ?>">

        <?php if ($saya['peran'] === 'mahasiswa'): ?>
            <label for="nomor_identitas">NIM</label>
            <input type="text" id="nomor_identitas" name="nomor_identitas" maxlength="30" required value="<?= aman($isi['nomor_identitas']) ?>">
        <?php endif; ?>

        <label for="surel">Surel</label>
        <input type="email" id="surel" name="surel" maxlength="150" required value="<?= aman($isi['surel']) ?>">

        <h2 class="jarak-atas">Ganti kata sandi</h2>
        <p class="redup">Kosongkan jika tidak ingin mengganti kata sandi.</p>

        <label for="sandi_baru">Kata sandi baru</label>
        <input type="password" id="sandi_baru" name="sandi_baru" minlength="8">

        <label for="sandi_ulang">Ulangi kata sandi baru</label>
        <input type="password" id="sandi_ulang" name="sandi_ulang" minlength="8">

        <h2 class="jarak-atas">Konfirmasi</h2>
        <label for="sandi_sekarang">Kata sandi saat ini</label>
        <input type="password" id="sandi_sekarang" name="sandi_sekarang" required>
        <small class="redup">Wajib diisi untuk menyimpan perubahan apa pun.</small>

        <button type="submit" class="tombol">Simpan perubahan</button>
    </form>
</section>

<?php require 'komponen/kaki.php'; ?>
