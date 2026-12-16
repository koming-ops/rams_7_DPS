<?php
// Dipanggil di halaman yang wajib login.
// Jika belum login, pengguna diarahkan ke halaman masuk.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

if (!isset($_SESSION['id_pengguna'])) {
    set_pesan('galat', 'Silakan masuk terlebih dahulu.');
    pindah('masuk.php');
}
