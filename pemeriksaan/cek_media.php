<?php
// Dipanggil di halaman khusus Tim Media.
require_once __DIR__ . '/cek_autentikasi.php';

if ($_SESSION['peran'] !== 'media') {
    set_pesan('galat', 'Halaman tersebut khusus untuk Tim Media.');
    pindah('mahasiswa/dasbor.php');
}
