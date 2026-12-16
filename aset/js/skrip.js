// Daftar subkategori dikirim PHP lewat atribut data-daftar pada <select id="subkategori">,
// jadi daftarnya cukup ditulis sekali di konfigurasi/fungsi.php.
const pilihSubkategori = document.getElementById('subkategori');

// Mengisi ulang pilihan subkategori sesuai kategori yang dipilih.
function isiSubkategori() {
    const kategori = document.querySelector('input[name="kategori"]:checked');
    const nilaiLama = pilihSubkategori.value || pilihSubkategori.dataset.terpilih;
    const daftar = JSON.parse(pilihSubkategori.dataset.daftar);

    pilihSubkategori.innerHTML = '';
    pilihSubkategori.add(new Option(kategori ? 'Pilih subkategori' : 'Pilih kategori terlebih dahulu', ''));
    if (!kategori) return;

    daftar[kategori.value].forEach(function (nama) {
        pilihSubkategori.add(new Option(nama, nama, false, nama === nilaiLama));
    });
}

// Hanya berjalan di halaman yang memiliki formulir pengajuan.
if (pilihSubkategori) {
    document.querySelectorAll('input[name="kategori"]').forEach(function (radio) {
        radio.addEventListener('change', isiSubkategori);
    });
    isiSubkategori();
}

// Meminta konfirmasi sebelum menghapus data (pengajuan atau akun).
document.querySelectorAll('.form-hapus').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Data yang dihapus tidak dapat dikembalikan. Lanjutkan?')) e.preventDefault();
    });
});
