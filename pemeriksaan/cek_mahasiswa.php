<?php
// Dipanggil di halaman khusus mahasiswa.
require_once __DIR__ . '/cek_autentikasi.php';

if ($_SESSION['peran'] !== 'mahasiswa') {
    set_pesan('galat', 'Halaman tersebut khusus untuk mahasiswa.');
    pindah('media/dasbor.php');
}
