<?php
// Menghapus seluruh data sesi lalu kembali ke halaman masuk.
require_once 'konfigurasi/basis_data.php';

$_SESSION = [];
session_destroy();

session_start();
set_pesan('sukses', 'Anda telah keluar.');
pindah('masuk.php');
