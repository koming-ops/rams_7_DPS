<?php
// Formulir pengajuan prestasi. Dipakai bersama oleh tambah_pengajuan.php dan ubah_pengajuan.php.
// Variabel yang harus disiapkan: $isi (data awal formulir), $alamat_aksi, $teks_tombol.
// Pilihan subkategori diisi oleh JavaScript (aset/js/skrip.js) dari daftar di atribut data-daftar.
?>
<form method="post" action="<?= $alamat_aksi ?>" class="formulir formulir-dua">
    <?php if (!empty($isi['id_pengajuan'])): ?>
        <input type="hidden" name="id_pengajuan" value="<?= (int) $isi['id_pengajuan'] ?>">
    <?php endif; ?>

    <div class="kolom-penuh">
        <label for="judul">Judul prestasi</label>
        <input type="text" id="judul" name="judul" maxlength="255" required
               placeholder="Contoh: Juara 2 Lomba Karya Tulis Ilmiah Nasional" value="<?= aman($isi['judul'] ?? '') ?>">
    </div>

    <div>
        <label>Kategori</label>
        <div class="pilihan-radio">
            <?php foreach ($label_kategori as $k => $l): ?>
                <label>
                    <input type="radio" name="kategori" value="<?= $k ?>" required
                        <?= ($isi['kategori'] ?? '') === $k ? 'checked' : '' ?>> <?= $l ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <div>
        <label for="subkategori">Subkategori</label>
        <select id="subkategori" name="subkategori" required data-terpilih="<?= aman($isi['subkategori'] ?? '') ?>"
                data-daftar="<?= aman(json_encode($daftar_subkategori)) ?>">
            <option value="">Pilih kategori terlebih dahulu</option>
        </select>
    </div>

    <div>
        <label for="nama_kegiatan">Nama kegiatan</label>
        <input type="text" id="nama_kegiatan" name="nama_kegiatan" maxlength="255" required value="<?= aman($isi['nama_kegiatan'] ?? '') ?>">
    </div>

    <div>
        <label for="penyelenggara">Penyelenggara</label>
        <input type="text" id="penyelenggara" name="penyelenggara" maxlength="150" required value="<?= aman($isi['penyelenggara'] ?? '') ?>">
    </div>

    <div>
        <label for="tanggal_kegiatan">Tanggal kegiatan</label>
        <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan" required max="<?= date('Y-m-d') ?>" value="<?= aman($isi['tanggal_kegiatan'] ?? '') ?>">
    </div>

    <div>
        <label for="lokasi">Lokasi <span class="redup">(opsional)</span></label>
        <input type="text" id="lokasi" name="lokasi" maxlength="150" value="<?= aman($isi['lokasi'] ?? '') ?>">
    </div>

    <div>
        <label for="tingkat_kegiatan">Tingkat kegiatan</label>
        <select id="tingkat_kegiatan" name="tingkat_kegiatan" required>
            <option value="">Pilih tingkat</option>
            <?= pilihan($label_tingkat, $isi['tingkat_kegiatan'] ?? '') ?>
        </select>
    </div>

    <div>
        <label for="capaian">Capaian</label>
        <input type="text" id="capaian" name="capaian" maxlength="150" required
               placeholder="Contoh: Juara I atau Finalis" value="<?= aman($isi['capaian'] ?? '') ?>">
    </div>

    <div class="kolom-penuh">
        <label for="tautan_bukti">Tautan bukti pendukung <span class="redup">(opsional)</span></label>
        <input type="url" id="tautan_bukti" name="tautan_bukti" maxlength="500"
               placeholder="https://" value="<?= aman($isi['tautan_bukti'] ?? '') ?>">
    </div>

    <div class="kolom-penuh">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="5" required><?= aman($isi['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="kolom-penuh kanan">
        <button type="submit" class="tombol"><?= $teks_tombol ?></button>
    </div>
</form>
