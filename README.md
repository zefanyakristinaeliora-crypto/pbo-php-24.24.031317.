# Praktikum PBO – Pertemuan 2

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Program Studi:** Pendidikan Teknologi Informasi  
**Universitas:** Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Tujuan
Memahami class, object, properti, method, constructor, `$this`, serta konvensi penulisan PHP PSR-12.

## File
- `Mahasiswa.php`: class Mahasiswa, constructor, `info()` dan `predikat()`.
- `Produk.php`: class Produk, constructor dan `totalNilai()`.
- `index.php`: membuat tiga object Mahasiswa dan satu object Produk serta menampilkan hasilnya.

## Cara menjalankan
Dari folder `pertemuan-02`, jalankan `php index.php` di terminal.

## Hasil
Data mahasiswa adalah simulasi. Untuk latihan tiga kategori, aturan predikat yang digunakan: IPK >= 3,51 = Cumlaude; IPK >= 3,01 dan < 3,51 = Sangat Memuaskan; IPK < 3,01 = Memuaskan. Ini bukan aturan resmi kelulusan universitas.

| Nama | IPK | Predikat |
|---|---:|---|
| Ayu | 3,80 | Cumlaude |
| Budi | 3,30 | Sangat Memuaskan |
| Citra | 2,85 | Memuaskan |

Produk Buku Tulis: Rp 5.000 x 20 = Rp 100.000.

## Kesimpulan
Class adalah rancangan objek. Constructor mengisi properti ketika objek dibuat, sementara method mengolah data milik objek. `$this` mengacu pada objek yang sedang aktif. Pemisahan class dan file utama memudahkan pemeliharaan program.

## Penggunaan AI
ChatGPT digunakan sebagai alat bantu penyusunan contoh kode dan penjelasan praktikum.
