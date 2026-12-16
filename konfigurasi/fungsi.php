<?php
// Kumpulan fungsi bantu dan daftar pilihan yang dipakai di banyak halaman.

// Daftar subkategori per kategori. Dipakai PHP untuk memeriksa pasangan kategori dan subkategori,
// dan dikirim ke JavaScript formulir lewat atribut data-daftar (lihat komponen/form_pengajuan.php).
$daftar_subkategori = [
    'akademik'    => ['Kompetisi pemrograman', 'Karya tulis ilmiah', 'Olimpiade', 'Desain UI/UX', 'Penghargaan makalah terbaik', 'Inovasi'],
    'nonakademik' => ['Olahraga', 'Seni dan budaya', 'Kewirausahaan', 'Kepemimpinan', 'Minat dan bakat'],
];

// Label yang ditampilkan untuk nilai ENUM di basis data.
$label_kategori = ['akademik' => 'Akademik', 'nonakademik' => 'Nonakademik'];
$label_tingkat  = ['institusi' => 'Institusi', 'kabupaten_kota' => 'Kabupaten/Kota', 'provinsi' => 'Provinsi',
                   'nasional' => 'Nasional', 'internasional' => 'Internasional'];
$label_status   = ['terkirim' => 'Terkirim', 'tolak' => 'Tolak', 'terbit' => 'Terbit'];
$label_media    = ['instagram' => 'Instagram', 'situs_web' => 'Situs web', 'facebook' => 'Facebook', 'lainnya' => 'Lainnya'];
$label_peran    = ['mahasiswa' => 'Mahasiswa', 'media' => 'Tim Media'];

// Menjalankan kueri dengan prepared statement agar aman dari SQL injection.
// Contoh: kueri("SELECT * FROM pengguna WHERE surel = ?", [$surel]);
// Semua nilai dikirim sebagai teks ('s'); MySQL akan mengubahnya ke tipe kolom.
function kueri($sql, $nilai = [])
{
    global $koneksi;
    $stmt = $koneksi->prepare($sql);
    if ($nilai) {
        $stmt->bind_param(str_repeat('s', count($nilai)), ...$nilai);
    }
    $stmt->execute();
    return $stmt;
}

// Mengambil semua baris hasil SELECT dalam bentuk array.
function ambil_semua($sql, $nilai = [])
{
    return kueri($sql, $nilai)->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Mengambil satu baris saja (atau null jika tidak ada).
function ambil_satu($sql, $nilai = [])
{
    return kueri($sql, $nilai)->get_result()->fetch_assoc();
}

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS).
function aman($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Pindah ke halaman lain lalu hentikan skrip.
function pindah($alamat)
{
    global $url_dasar;
    header('Location: ' . $url_dasar . $alamat);
    exit;
}

// Menyimpan pesan sementara yang tampil sekali di halaman berikutnya.
// $jenis: 'sukses' atau 'galat'.
function set_pesan($jenis, $isi)
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'isi' => $isi];
}

// Menampilkan daftar kesalahan sebagai satu pesan galat, satu kesalahan per baris.
function pesan_galat($galat)
{
    set_pesan('galat', implode('<br>', array_map('aman', $galat)));
}

// Membuat daftar <option> dari array label, dengan pilihan yang sedang terpilih.
// Contoh: pilihan($label_status, 'tolak');
function pilihan($label, $terpilih = '')
{
    $html = '';
    foreach ($label as $nilai => $teks) {
        $html .= '<option value="' . aman($nilai) . '"' . ($nilai === $terpilih ? ' selected' : '') . '>' . aman($teks) . '</option>';
    }
    return $html;
}

// Mengubah tanggal 2026-09-14 menjadi 14 Sep 2026.
function format_tanggal($tanggal)
{
    if (!$tanggal) {
        return '-';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $waktu = strtotime($tanggal);
    return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
}

// Membuat label status berwarna.
function badge_status($status)
{
    global $label_status;
    return '<span class="badge badge-' . aman($status) . '">' . aman($label_status[$status] ?? $status) . '</span>';
}

// Memeriksa apakah tanggal berformat YYYY-MM-DD dan benar-benar ada.
function tanggal_valid($tanggal)
{
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d && $d->format('Y-m-d') === $tanggal;
}

// Memeriksa isian formulir pengajuan. Mengembalikan daftar pesan kesalahan.
// Dipakai oleh aksi/simpan_pengajuan.php dan aksi/ubah_pengajuan.php.
function validasi_pengajuan($data)
{
    global $daftar_subkategori, $label_tingkat;
    $galat = [];

    // Kolom wajib dan batas panjangnya (mengikuti ukuran kolom di tabel pengajuan, 0 = tanpa batas).
    $wajib = ['judul' => 255, 'nama_kegiatan' => 255, 'penyelenggara' => 150, 'capaian' => 150, 'deskripsi' => 0];
    $nama  = ['judul' => 'Judul prestasi', 'nama_kegiatan' => 'Nama kegiatan', 'penyelenggara' => 'Penyelenggara',
              'capaian' => 'Capaian', 'deskripsi' => 'Deskripsi', 'lokasi' => 'Lokasi', 'tautan_bukti' => 'Tautan bukti'];
    foreach ($wajib as $kolom => $batas) {
        if ($data[$kolom] === '') $galat[] = $nama[$kolom] . ' wajib diisi.';
    }
    foreach ($wajib + ['lokasi' => 150, 'tautan_bukti' => 500] as $kolom => $batas) {
        if ($batas && mb_strlen($data[$kolom]) > $batas) $galat[] = $nama[$kolom] . ' terlalu panjang.';
    }

    // Pasangan kategori dan subkategori harus sesuai daftar.
    if (!isset($daftar_subkategori[$data['kategori']])) {
        $galat[] = 'Kategori tidak valid.';
    } elseif (!in_array($data['subkategori'], $daftar_subkategori[$data['kategori']], true)) {
        $galat[] = 'Subkategori tidak sesuai dengan kategori.';
    }
    if (!isset($label_tingkat[$data['tingkat_kegiatan']])) {
        $galat[] = 'Tingkat kegiatan tidak valid.';
    }
    if (!tanggal_valid($data['tanggal_kegiatan'])) {
        $galat[] = 'Tanggal kegiatan tidak valid.';
    } elseif ($data['tanggal_kegiatan'] > date('Y-m-d')) {
        $galat[] = 'Tanggal kegiatan tidak boleh melewati hari ini.';
    }
    if ($data['tautan_bukti'] !== '' && !filter_var($data['tautan_bukti'], FILTER_VALIDATE_URL)) {
        $galat[] = 'Tautan bukti harus berupa URL yang valid, misalnya https://...';
    }
    return $galat;
}

// Memeriksa data akun (registrasi, tambah Tim Media, ubah pengguna, ubah profil).
// $nim diisi null jika akun bukan mahasiswa (NIM tidak diperiksa).
// $id adalah id akun yang sedang diubah, agar surel dan NIM miliknya sendiri tidak dianggap bentrok.
function validasi_akun($nama, $surel, $nim, $id = 0)
{
    $galat = [];
    if ($nama === '' || mb_strlen($nama) > 150)     $galat[] = 'Nama lengkap wajib diisi (maksimal 150 karakter).';
    if (!filter_var($surel, FILTER_VALIDATE_EMAIL)) $galat[] = 'Format surel tidak valid.';
    if ($nim !== null && ($nim === '' || mb_strlen($nim) > 30)) $galat[] = 'NIM wajib diisi (maksimal 30 karakter).';

    // Surel dan NIM harus unik (sesuai aturan UNIQUE di tabel pengguna).
    if (ambil_satu('SELECT id_pengguna FROM pengguna WHERE surel = ? AND id_pengguna <> ?', [$surel, $id])) {
        $galat[] = 'Surel sudah terdaftar.';
    }
    if ($nim && ambil_satu('SELECT id_pengguna FROM pengguna WHERE nomor_identitas = ? AND id_pengguna <> ?', [$nim, $id])) {
        $galat[] = 'NIM sudah terdaftar.';
    }
    return $galat;
}

// Mengambil isian formulir pengajuan dari $_POST dan merapikan spasi.
function isian_pengajuan()
{
    $kolom = ['judul', 'kategori', 'subkategori', 'nama_kegiatan', 'penyelenggara', 'tanggal_kegiatan',
              'lokasi', 'tingkat_kegiatan', 'capaian', 'deskripsi', 'tautan_bukti'];
    $data = [];
    foreach ($kolom as $k) $data[$k] = trim($_POST[$k] ?? '');
    return $data;
}

// Pengajuan milik mahasiswa boleh diubah jika:
// status Terkirim dan belum pernah diperiksa, atau status Tolak (diperbaiki lalu dikirim ulang).
function boleh_diubah($status, $jumlah_riwayat)
{
    return ($status === 'terkirim' && $jumlah_riwayat == 0) || $status === 'tolak';
}

// Pengajuan hanya boleh dihapus jika Terkirim dan belum memiliki riwayat keputusan.
function boleh_dihapus($status, $jumlah_riwayat)
{
    return $status === 'terkirim' && $jumlah_riwayat == 0;
}

// Mengambil huruf awal dari dua kata pertama nama, misalnya "Ni Luh Putu Ayu" menjadi "NL".
// Dipakai sebagai pengganti foto pada kartu prestasi.
function inisial($nama)
{
    $hasil = '';
    foreach (array_slice(explode(' ', trim($nama)), 0, 2) as $kata) $hasil .= mb_strtoupper(mb_substr($kata, 0, 1));
    return $hasil;
}
