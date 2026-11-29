# Praktikum PBO – Pertemuan 4

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Program Studi:** Pendidikan Teknologi Informasi  
**Universitas:** Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Static, Konstanta, dan Fitur OOP PHP 8

Refactor class Mahasiswa dan Produk dari Pertemuan 2 menggunakan constructor property promotion. `declare(strict_types=1)` dipertahankan karena sudah tersedia pada kode awal. Data mahasiswa, batas IPK latihan, dan produk tetap sama; semester merupakan data simulasi tambahan.

## File
- `Mahasiswa.php`: promotion, readonly NIM, counter static, konstanta BATAS_SKS, semester dan predikat.
- `Produk.php`: promotion, counter static dan totalNilai().
- `Semester.php`: enum Ganjil dan Genap dengan label().
- `Predikat.php`: enum Cumlaude, SangatMemuaskan dan Memuaskan dengan label().
- `index.php`: program utama, termasuk pengujian readonly dan strict types.

## Perbandingan jumlah baris
Dihitung dari file PHP asli Pertemuan 2 dan file akhir Pertemuan 4, termasuk komentar dan baris kosong, tanpa menghitung baris kosong semu setelah newline terakhir.

| File | Sebelum | Sesudah | Selisih |
|---|---:|---:|---:|
| Mahasiswa.php | 44 | 49 | +5 |
| Produk.php | 26 | 30 | +4 |
| Total kedua class | 70 | 79 | +9 |

Bagian deklarasi properti instance dan constructor (termasuk baris kosong pemisah pada versi lama) berubah dari 16 menjadi 13 baris untuk Mahasiswa dan dari 14 menjadi 11 baris untuk Produk. Constructor promotion menghilangkan deklarasi dan assignment yang berulang. Jumlah baris file keseluruhan justru bertambah karena fitur counter, konstanta, semester dan enum. File enum terpisah tidak termasuk total kedua class.

## Cara menjalankan
Gunakan PHP 8.2 atau lebih baru. Dari folder `pertemuan-04`, jalankan `php index.php`.

## Hasil pengujian
- Tiga objek Mahasiswa dan satu objek Produk berhasil dibuat.
- BATAS_SKS bernilai 24.
- Predikat: Ayu (3,80) Cumlaude; Budi (3,30) Sangat Memuaskan; Citra (2,85) Memuaskan. Batas kategori latihan mengikuti Pertemuan 2, bukan aturan resmi kelulusan.
- Nilai produk Buku Tulis: Rp 100.000.
- Percobaan perubahan NIM memicu Error yang ditangkap oleh try/catch, sehingga NIM tetap 001. Contoh akses yang salah juga ditulis sebagai komentar.
- Harga berupa string ditolak melalui TypeError.

Counter menghitung objek yang berhasil dibuat melalui constructor dalam satu eksekusi program, bukan jumlah data dalam database.

## Penggunaan AI
ChatGPT digunakan sebagai alat bantu penyusunan, refactor, pengujian kode, dan penjelasan praktikum.
