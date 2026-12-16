# RAMS (Recognition and Achievement Management System)

Aplikasi web untuk mendata, memeriksa, dan memublikasikan prestasi mahasiswa Program Studi Sistem Informasi.
Dibuat dengan PHP tanpa kerangka kerja, MySQL, MySQLi, dan sesi PHP.

## Cara menjalankan di XAMPP

1. Salin folder `rams` ke `C:\xampp\htdocs\` sehingga menjadi `C:\xampp\htdocs\rams`
   (atau salin isinya langsung ke `C:\xampp\htdocs\`; keduanya bisa).
2. Buka XAMPP Control Panel, nyalakan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, pilih menu **Import**, pilih berkas `basis_data/rams.sql`, lalu klik **Import**.
   Berkas ini membuat basis data `rams`, empat tabel, dan data contoh.
4. Buka `http://localhost/rams/` di peramban (atau `http://localhost/` jika isinya disalin langsung ke htdocs).

Alamat dasar (`$url_dasar` di `konfigurasi/basis_data.php`) dihitung otomatis dari letak folder proyek,
jadi nama folder bebas. Jika MySQL memakai kata sandi, ubah `$sandi_db` di berkas yang sama.

Versi PHP yang dibutuhkan: 8.0 atau lebih baru (XAMPP terbaru sudah memenuhi).

## Akun contoh

| Peran     | Surel             | Kata sandi   |
|-----------|-------------------|--------------|
| Tim Media | media@rams.test   | media12345   |
| Mahasiswa | putu@rams.test    | mahasiswa123 |
| Mahasiswa | made@rams.test    | mahasiswa123 |
| Mahasiswa | kadek@rams.test   | mahasiswa123 |

Mahasiswa baru dapat membuat akun sendiri lewat halaman Registrasi. Akun Tim Media hanya bisa dibuat oleh Tim Media lain
di menu Pengguna.

## Aturan akses

- **Pengunjung (tanpa login)** dapat melihat halaman utama berisi kartu prestasi terbaru, daftar lengkap prestasi,
  dan detailnya. Hanya prestasi berstatus Terbit yang tampil.
- **Mahasiswa** (wajib login) dapat mengajukan prestasi, melihat pengajuannya sendiri, mengubah atau menghapus pengajuan
  yang belum diperiksa, dan memperbaiki pengajuan yang ditolak lalu mengirim ulang.
- **Tim Media** (wajib login) dapat melihat semua pengajuan, menolak dengan alasan, mencatat publikasi,
  mengelola pengguna (tambah, ubah, atur ulang kata sandi, hapus akun yang belum punya data), dan melihat rekapitulasi.
- **Semua pengguna yang login** dapat mengubah profilnya sendiri (nama, NIM untuk mahasiswa, surel, kata sandi).

## Alur status

```
Mahasiswa kirim  ->  Terkirim
Tim Media tolak  ->  Tolak     (alasan wajib, tercatat di riwayat_verifikasi)
Mahasiswa perbaiki dan kirim ulang  ->  Terkirim lagi (riwayat lama tetap ada)
Tim Media catat tautan publikasi pertama  ->  Terbit (tercatat di riwayat_verifikasi dan publikasi)
```

Tautan publikasi berikutnya boleh ditambahkan untuk pengajuan yang sudah Terbit.

## Basis data

Skema tabel di `basis_data/rams.sql` disalin persis dari dokumen proyek (tabel `pengguna`, `pengajuan`,
`riwayat_verifikasi`, `publikasi`). Tidak ada tabel atau kolom tambahan. Bagian bawah berkas hanya berisi data contoh.

## Fungsi tiap berkas

### Halaman utama (folder akar)

| Berkas | Fungsi |
|---|---|
| `index.php` | Beranda publik bergaya editorial: hero dengan kartu prestasi terbaru, lalu bagian bernomor 01 Prestasi dalam angka, 02 Kabar prestasi (lima Terbit terbaru), 03 Mahasiswa berprestasi (tiga mahasiswa dengan prestasi Terbit terbanyak, tanpa NIM), dan 04 Jelajahi kategori. |
| `prestasi.php` | Daftar lengkap prestasi Terbit untuk umum, dengan pencarian dan saringan kategori serta tingkat. |
| `detail_prestasi.php` | Detail satu prestasi Terbit beserta tautan publikasinya (publik). |
| `profil.php` | Profil pengguna yang sedang masuk (mahasiswa dan Tim Media), bisa diubah. |
| `masuk.php` | Formulir masuk. |
| `autentikasi.php` | Memproses masuk: mencocokkan surel dan kata sandi (`password_verify`), lalu menyimpan data ke sesi. |
| `daftar.php` | Formulir registrasi mahasiswa. |
| `proses_daftar.php` | Memproses registrasi: validasi, cek NIM dan surel unik, simpan dengan peran mahasiswa. |
| `keluar.php` | Menghapus sesi lalu kembali ke halaman masuk. |

### konfigurasi/

| Berkas | Fungsi |
|---|---|
| `basis_data.php` | Memulai sesi, membuka koneksi MySQLi, dan memuat `fungsi.php`. Dipanggil di awal setiap halaman. |
| `fungsi.php` | Fungsi bantu (`kueri`, `ambil_semua`, `ambil_satu`, `aman`, `pindah`, `set_pesan`, `pesan_galat`, `pilihan` untuk daftar `<option>`, dan lainnya), daftar label ENUM, daftar subkategori, serta validasi formulir pengajuan (`validasi_pengajuan`) dan data akun (`validasi_akun`, dipakai registrasi, tambah Tim Media, ubah pengguna, dan ubah profil). |

### pemeriksaan/

| Berkas | Fungsi |
|---|---|
| `cek_autentikasi.php` | Mengarahkan ke halaman masuk jika pengguna belum login. |
| `cek_media.php` | Hanya mengizinkan peran Tim Media. |
| `cek_mahasiswa.php` | Hanya mengizinkan peran mahasiswa. |

### mahasiswa/

| Berkas | Fungsi |
|---|---|
| `dasbor.php` | Jumlah pengajuan milik sendiri per status dan lima pengajuan terbaru. |
| `pengajuan.php` | Daftar pengajuan milik sendiri dengan pencarian serta saringan kategori dan status. |
| `tambah_pengajuan.php` | Formulir pengajuan baru. |
| `ubah_pengajuan.php` | Formulir ubah (Terkirim dan belum diperiksa) atau perbaikan (Tolak). |
| `detail_pengajuan.php` | Detail pengajuan, riwayat pemeriksaan, tautan publikasi, serta tombol ubah dan hapus jika diizinkan. |

### media/

| Berkas | Fungsi |
|---|---|
| `dasbor.php` | Statistik seluruh pengajuan dan lima pengajuan terbaru. |
| `pengajuan.php` | Seluruh pengajuan dengan saringan kategori, tingkat, status, dan rentang tanggal kegiatan. |
| `detail_pengajuan.php` | Halaman pemeriksaan: data pengajuan, formulir tolak, tombol publikasi, riwayat keputusan. |
| `publikasi.php` | Formulir mencatat tautan publikasi (dengan `?id=`) dan daftar semua publikasi. |
| `pengguna.php` | Daftar pengguna dengan pencarian dan saringan peran, serta formulir menambah akun Tim Media. |
| `ubah_pengguna.php` | Mengubah data akun, mengatur ulang kata sandi, dan tombol hapus untuk akun tanpa data terkait. |
| `laporan.php` | Rekapitulasi per kategori, tingkat, dan bulan, dengan saringan periode dan tombol cetak. |

### aksi/ (hanya memproses data lalu pindah halaman, tidak menampilkan HTML)

| Berkas | Fungsi |
|---|---|
| `simpan_pengajuan.php` | Menyimpan pengajuan baru (status otomatis Terkirim). |
| `ubah_pengajuan.php` | Menyimpan perubahan. Status diperiksa ulang di dalam transaksi. Pengajuan Tolak menjadi Terkirim lagi. |
| `hapus_pengajuan.php` | Menghapus pengajuan Terkirim yang belum punya riwayat keputusan. |
| `tolak_pengajuan.php` | Menolak pengajuan Terkirim: simpan riwayat dan ubah status dalam satu transaksi. |
| `simpan_publikasi.php` | Menyimpan tautan publikasi. Jika masih Terkirim, status menjadi Terbit dan keputusan dicatat. |
| `simpan_pengguna.php` | Membuat akun Tim Media baru. |
| `ubah_pengguna.php` | Menyimpan perubahan akun oleh Tim Media. |
| `hapus_pengguna.php` | Menghapus akun yang belum punya pengajuan, riwayat, atau publikasi (dan bukan akun sendiri). |
| `ubah_profil.php` | Menyimpan perubahan profil sendiri. Kata sandi saat ini wajib benar. |

### komponen/

| Berkas | Fungsi |
|---|---|
| `kepala_publik.php` | Bagian atas halaman publik: bar atas, logo, dan menu (Beranda, Daftar Prestasi, Ajukan Prestasi). |
| `kaki_publik.php` | Bagian bawah halaman publik: tiga kolom informasi dan baris hak cipta. |
| `kepala.php` | Bagian atas halaman setelah login: `<head>`, menu samping, bilah atas, dan pesan. |
| `navigasi.php` | Menu samping; isinya berbeda untuk mahasiswa dan Tim Media. |
| `kaki.php` | Bagian bawah halaman setelah login dan pemanggilan JavaScript. |
| `form_pengajuan.php` | Formulir pengajuan yang dipakai bersama oleh halaman tambah dan ubah. |

### aset/ dan basis_data/

| Berkas | Fungsi |
|---|---|
| `aset/css/gaya.css` | Seluruh tampilan, dibagi tiga bagian: komponen umum, halaman publik, dan halaman setelah login. |
| `aset/gambar/logo-si.jpg` | Logo Program Studi Sistem Informasi (dipakai di kepala, banner, halaman masuk, dan menu samping). |
| `aset/gambar/logo-undiksha.png` | Logo Undiksha, sumber kode warna biru Undiksha. |
| `aset/js/skrip.js` | Mengisi pilihan subkategori sesuai kategori (daftarnya diambil dari atribut `data-daftar` yang diisi PHP, jadi cukup ditulis sekali di `fungsi.php`), dan konfirmasi sebelum menghapus pengajuan atau akun. |
| `basis_data/rams.sql` | Skema basis data dan data contoh. |

Berkas tambahan di luar struktur yang disarankan dokumen: `prestasi.php`, `detail_prestasi.php`, `profil.php`,
`konfigurasi/fungsi.php`, `pemeriksaan/cek_mahasiswa.php`, `media/ubah_pengguna.php`, `aksi/simpan_pengguna.php`,
`aksi/ubah_pengguna.php`, `aksi/hapus_pengguna.php`, `aksi/ubah_profil.php`, `komponen/form_pengajuan.php`,
`komponen/kepala_publik.php`, `komponen/kaki_publik.php`, dan folder `aset/gambar`.

## Dua tata letak

- **Halaman publik** (`index.php`, `prestasi.php`, `detail_prestasi.php`, `masuk.php`, `daftar.php`) memakai
  `kepala_publik.php` dan `kaki_publik.php`: bar atas, kepala dengan logo dan menu, hero bergradasi biru, bagian bernomor, dan kaki tiga kolom.
  Polanya mengikuti susunan umum situs undiksha.ac.id, tetapi teks, gambar, dan kodenya dibuat sendiri.
- **Halaman setelah login** (folder `mahasiswa`, `media`, dan `profil.php`) memakai `kepala.php`, `navigasi.php`,
  dan `kaki.php`: menu samping putih dengan menu aktif biru muda bergaris emas, bilah atas putih, dan kartu sambutan dasbor bergradasi seperti hero beranda.

## Keamanan yang diterapkan

- Semua kueri memakai prepared statement (`kueri()` di `fungsi.php`) sehingga aman dari SQL injection.
- Semua data yang ditampilkan melewati `aman()` (`htmlspecialchars`) untuk mencegah XSS.
- Kata sandi disimpan dengan `password_hash` dan dicek dengan `password_verify`.
- Peran dan kepemilikan data dicek di sisi server pada setiap halaman dan aksi.
- Perubahan status memakai transaksi dan `SELECT ... FOR UPDATE` agar status aktual diperiksa saat proses berjalan.

## Warna

Palet memakai tiga warna utama ditambah putih sebagai latar halaman. Polanya: satu warna gelap yang kuat,
satu warna pendamping yang lebih muda dari keluarga yang sama (skema analog), dan satu aksen tegas dari sisi
seberang roda warna (komplementer). Aksen dipakai sedikit saja supaya tidak bertabrakan.

| Warna | Kode | Sumber | Dipakai untuk |
|---|---|---|---|
| Dongker FTK | `#091A6E` | Warna tema situs Fakultas Teknik dan Kejuruan | Judul, tombol, hero, blok angka |
| Biru Undiksha | `#0058A8` | Logo Undiksha | Tautan dan bagian tengah gradasi |
| Biru batu | `#6FA8DC` | Biru Undiksha yang dimudakan | Pendamping: ujung gradasi hero, blok angka, kartu Total |
| Emas SI | `#F1B324` | Logo Program Studi Sistem Informasi | Aksen: kata kunci judul, tombol hero, menu aktif, peringkat 1 |
| Putih dan biru pucat | `#FFFFFF`, `#F8FAFD`, `#EEF3FA` | Turunan | Latar halaman dan selingan bagian |

Gradasi dibuat dengan `linear-gradient` (dongker ke biru Undiksha ke biru batu) dan `radial-gradient`
untuk cahaya lembut di pojok. Teks putih hanya diletakkan di bagian yang gelap, teks di atas biru batu
memakai dongker, sehingga semua pasangan teks dan latar memiliki kontras minimal 4,5:1.
