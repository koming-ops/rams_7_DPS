<?php
// Pengelolaan pengguna: mencari, menambah akun Tim Media, mengubah, dan menghapus akun.
require_once '../pemeriksaan/cek_media.php';

$cari  = trim($_GET['cari'] ?? '');
$peran = $_GET['peran'] ?? '';

$kondisi = ['1 = 1'];
$nilai   = [];
if ($cari !== '') {
    $kondisi[] = '(nama_lengkap LIKE ? OR nomor_identitas LIKE ? OR surel LIKE ?)';
    array_push($nilai, "%$cari%", "%$cari%", "%$cari%");
}
if (isset($label_peran[$peran])) { $kondisi[] = 'peran = ?'; $nilai[] = $peran; }

// Kolom jumlah_pengajuan dipakai untuk menampilkan banyaknya pengajuan tiap mahasiswa.
$daftar = ambil_semua(
    'SELECT u.*, (SELECT COUNT(*) FROM pengajuan p WHERE p.id_pengguna = u.id_pengguna) AS jumlah_pengajuan
     FROM pengguna u
     WHERE ' . implode(' AND ', $kondisi) . '
     ORDER BY peran, nama_lengkap',
    $nilai
);

$judul_halaman = 'Pengguna';
$menu_aktif    = 'pengguna';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Pengguna</h1>
        <p>Daftar akun mahasiswa dan Tim Media.</p>
    </div>
</div>

<div class="dua-kolom dua-kolom-lebar">
    <section class="kartu">
        <form class="saring saring-dalam" method="get">
            <input type="text" name="cari" placeholder="Nama, NIM, atau surel" value="<?= aman($cari) ?>">
            <select name="peran">
                <option value="">Semua peran</option>
                <?= pilihan($label_peran, $peran) ?>
            </select>
            <button class="tombol tombol-garis" type="submit">Terapkan</button>
        </form>
        <div class="tabel-bungkus">
            <table>
                <thead><tr><th>Nama</th><th>NIM</th><th>Surel</th><th>Peran</th><th>Pengajuan</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($daftar as $u): ?>
                        <tr>
                            <td><?= aman($u['nama_lengkap']) ?></td>
                            <td><?= $u['nomor_identitas'] ? aman($u['nomor_identitas']) : '-' ?></td>
                            <td><?= aman($u['surel']) ?></td>
                            <td><?= $label_peran[$u['peran']] ?></td>
                            <td><?= (int) $u['jumlah_pengajuan'] ?></td>
                            <td><a class="tombol tombol-kecil tombol-garis" href="ubah_pengguna.php?id=<?= $u['id_pengguna'] ?>">Ubah</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="kartu">
        <h2>Tambah akun Tim Media</h2>
        <form method="post" action="../aksi/simpan_pengguna.php" class="formulir">
            <label for="nama_lengkap">Nama lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150" required>

            <label for="surel">Surel</label>
            <input type="email" id="surel" name="surel" maxlength="150" required>

            <label for="kata_sandi">Kata sandi awal</label>
            <input type="password" id="kata_sandi" name="kata_sandi" minlength="8" required>

            <button type="submit" class="tombol">Simpan akun</button>
        </form>
    </section>
</div>

<?php require '../komponen/kaki.php'; ?>
