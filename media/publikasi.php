<?php
// Halaman publikasi Tim Media.
// Dengan ?id=..., tampil formulir untuk mencatat tautan publikasi pengajuan tersebut.
// Di bawahnya tampil daftar semua publikasi yang sudah tercatat.
require_once '../pemeriksaan/cek_media.php';

$id = (int) ($_GET['id'] ?? 0);
$pengajuan = null;

if ($id > 0) {
    $pengajuan = ambil_satu(
        'SELECT p.*, u.nama_lengkap FROM pengajuan p
         JOIN pengguna u ON u.id_pengguna = p.id_pengguna
         WHERE p.id_pengajuan = ?',
        [$id]
    );
    // Pengajuan yang ditolak tidak bisa dipublikasikan.
    if (!$pengajuan || $pengajuan['status'] === 'tolak') {
        set_pesan('galat', 'Pengajuan tidak dapat dipublikasikan.');
        pindah('media/pengajuan.php');
    }
}

$semua = ambil_semua(
    'SELECT pb.*, p.judul, u.nama_lengkap AS penerbit
     FROM publikasi pb
     JOIN pengajuan p ON p.id_pengajuan = pb.id_pengajuan
     JOIN pengguna u ON u.id_pengguna = pb.id_penerbit
     ORDER BY pb.diterbitkan_pada DESC, pb.id_publikasi DESC'
);

$judul_halaman = 'Publikasi';
$menu_aktif    = 'publikasi';
require '../komponen/kepala.php';
?>

<div class="kepala-halaman">
    <div>
        <h1>Publikasi</h1>
        <p>Pencatatan tautan publikasi prestasi di media resmi program studi.</p>
    </div>
</div>

<?php if ($pengajuan): ?>
<section class="kartu">
    <h2>Catat publikasi</h2>
    <p>
        <strong><?= aman($pengajuan['judul']) ?></strong><br>
        <span class="redup"><?= aman($pengajuan['nama_lengkap']) ?>, status <?= badge_status($pengajuan['status']) ?></span>
    </p>
    <form method="post" action="../aksi/simpan_publikasi.php" class="formulir formulir-dua">
        <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
        <div>
            <label for="media_publikasi">Media publikasi</label>
            <select id="media_publikasi" name="media_publikasi" required>
                <option value="">Pilih media</option>
                <?= pilihan($label_media) ?>
            </select>
        </div>
        <div>
            <label for="diterbitkan_pada">Tanggal publikasi</label>
            <input type="date" id="diterbitkan_pada" name="diterbitkan_pada" required value="<?= date('Y-m-d') ?>">
        </div>
        <div class="kolom-penuh">
            <label for="tautan_publikasi">Tautan publikasi</label>
            <input type="url" id="tautan_publikasi" name="tautan_publikasi" maxlength="500" required placeholder="https://">
        </div>
        <div class="kolom-penuh kanan">
            <a class="tombol tombol-garis" href="detail_pengajuan.php?id=<?= $id ?>">Batal</a>
            <button type="submit" class="tombol">Simpan publikasi</button>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="kartu">
    <h2>Publikasi tercatat</h2>
    <?php if (!$semua): ?>
        <p class="kosong">Belum ada publikasi.</p>
    <?php else: ?>
        <div class="tabel-bungkus">
            <table>
                <thead><tr><th>Tanggal</th><th>Prestasi</th><th>Media</th><th>Tautan</th><th>Petugas</th></tr></thead>
                <tbody>
                    <?php foreach ($semua as $pub): ?>
                        <tr>
                            <td><?= format_tanggal($pub['diterbitkan_pada']) ?></td>
                            <td><a href="detail_pengajuan.php?id=<?= $pub['id_pengajuan'] ?>"><?= aman($pub['judul']) ?></a></td>
                            <td><?= $label_media[$pub['media_publikasi']] ?></td>
                            <td><a href="<?= aman($pub['tautan_publikasi']) ?>" target="_blank" rel="noopener">Buka</a></td>
                            <td><?= aman($pub['penerbit']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require '../komponen/kaki.php'; ?>
