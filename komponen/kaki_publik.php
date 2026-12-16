<?php // Bagian bawah halaman publik: tiga kolom informasi dan baris hak cipta. ?>
</main>

<footer class="kaki-publik">
    <div class="wadah kolom-kaki">
        <div>
            <img src="<?= $url_dasar ?>aset/gambar/logo-si.jpg" alt="Logo Program Studi Sistem Informasi Undiksha" class="logo-kaki">
            <p>
                RAMS adalah sistem pendataan dan publikasi prestasi mahasiswa
                Program Studi Sistem Informasi.
            </p>
        </div>
        <div>
            <h4>Tautan</h4>
            <a href="<?= $url_dasar ?>index.php">Beranda</a>
            <a href="<?= $url_dasar ?>prestasi.php">Daftar Prestasi</a>
            <a href="<?= $url_dasar ?>masuk.php">Masuk</a>
            <a href="<?= $url_dasar ?>daftar.php">Registrasi Mahasiswa</a>
        </div>
        <div>
            <h4>Program Studi</h4>
            <p>
                Sistem Informasi<br>
                Fakultas Teknik dan Kejuruan<br>
                Universitas Pendidikan Ganesha<br>
                Singaraja, Bali
            </p>
        </div>
    </div>
    <div class="hak-cipta">
        <div class="wadah"><?= date('Y') ?> RAMS, Program Studi Sistem Informasi Undiksha</div>
    </div>
</footer>

<script src="<?= $url_dasar ?>aset/js/skrip.js"></script>
</body>
</html>
