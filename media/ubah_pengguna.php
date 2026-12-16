<?php
// Tim Media mengubah data akun pengguna, mengatur ulang kata sandi, atau menghapus akun.
require_once '../pemeriksaan/cek_media.php';

$id = (int) ($_GET['id'] ?? 0);
$u  = ambil_satu('SELECT * FROM pengguna WHERE id_pengguna = ?', [$id]);
if (!$u) {
    set_pesan('galat', 'Pengguna tidak ditemukan.');
    pindah('media/pengguna.php');
}

// Akun hanya boleh dihapus jika belum terhubung dengan data lain (pengajuan, riwayat, publikasi)
// dan bukan akun yang sedang dipakai.
$terkait = ambil_satu(
    'SELECT (SELECT COUNT(*) FROM pengajuan WHERE id_pengguna = ?)
          + (SELECT COUNT(*) FROM riwayat_verifikasi WHERE id_pemeriksa = ?)
          + (SELECT COUNT(*) FROM publikasi WHERE id_penerbit = ?) AS jumlah',
    [$id, $id, $id]
);
$bisa_hapus = $terkait['jumlah'] == 0 && $id != $_SESSION['id_pengguna'];

$isi = $_SESSION['isian_lama'] ?? $u;
unset($_SESSION['isian_lama']);

$judul_halaman = 'Ubah Pengguna';
$menu_aktif    = 'pengguna';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Ubah Pengguna</h1>
        <p><?= aman($u['nama_lengkap']) ?>, <?= $label_peran[$u['peran']] ?></p>
    </div>
    <a class="tombol tombol-garis" href="pengguna.php">Kembali</a>
</div>

<section class="kartu kartu-sedang">
    <form method="post" action="../aksi/ubah_pengguna.php" class="formulir">
        <input type="hidden" name="id_pengguna" value="<?= $id ?>">

        <label for="nama_lengkap">Nama lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150" required value="<?= aman($isi['nama_lengkap']) ?>">

        <?php if ($u['peran'] === 'mahasiswa'): ?>
            <label for="nomor_identitas">NIM</label>
            <input type="text" id="nomor_identitas" name="nomor_identitas" maxlength="30" required value="<?= aman($isi['nomor_identitas']) ?>">
        <?php endif; ?>

        <label for="surel">Surel</label>
        <input type="email" id="surel" name="surel" maxlength="150" required value="<?= aman($isi['surel']) ?>">

        <label for="sandi_baru">Kata sandi baru</label>
        <input type="password" id="sandi_baru" name="sandi_baru" minlength="8">
        <small class="redup">Isi hanya jika ingin mengatur ulang kata sandi pengguna ini.</small>

        <button type="submit" class="tombol">Simpan perubahan</button>
    </form>
</section>

<?php if ($bisa_hapus): ?>
<section class="kartu kartu-sedang">
    <h2>Hapus akun</h2>
    <p class="redup">Akun ini belum memiliki data terkait sehingga boleh dihapus.</p>
    <form method="post" action="../aksi/hapus_pengguna.php" class="form-hapus">
        <input type="hidden" name="id_pengguna" value="<?= $id ?>">
        <button type="submit" class="tombol tombol-bahaya">Hapus akun</button>
    </form>
</section>
<?php endif; ?>

<?php require '../komponen/kaki.php'; ?>
