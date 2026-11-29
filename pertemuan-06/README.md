# Praktikum PBO – Pertemuan 6

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Prodi:** Pendidikan Teknologi Informasi – Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Tujuan
Menerapkan abstraction dan polymorphism melalui abstract class, interface, serta perulangan objek berbeda.

## Cara menjalankan
PHP 8.2 atau lebih baru. Buka terminal pada folder `pertemuan-06`, lalu jalankan `php index.php`.

## Analisis: kapan memilih abstract class dan interface?
- Abstract class dipilih ketika class turunan memiliki hubungan is-a serta perlu berbagi implementasi dasar. BangunDatar menyediakan deskripsi() dan mewajibkan luas(), keliling(), serta nama(). Lingkaran, Persegi, Segitiga, dan PersegiPanjang mengisi rumus masing-masing. Abstract class tidak dapat dibuat objek langsung.
- Interface dipilih ketika class berbeda harus memenuhi kontrak kemampuan yang sama, tanpa perlu berbagi kode dasar. Email, WhatsApp, dan SMS mengimplementasikan Notifikasi dengan method kirim(string $pesan): string. Satu class dapat mengimplementasikan beberapa interface.
- Polymorphism membuat foreach memanggil deskripsi() pada semua bangun dan kirimSemua() memanggil kirim() pada semua objek notifikasi tanpa percabangan berdasarkan jenis. instanceof memeriksa bahwa setiap elemen memenuhi kontrak Notifikasi.

## Data latihan
Lingkaran berjari-jari 7 dan 3,5 serta persegi bersisi 4 mengikuti materi dosen. Segitiga 3–4–5 dan persegi panjang 8 × 5 merupakan contoh latihan tambahan. Luas segitiga memakai rumus Heron. Semua ukuran menggunakan satuan yang sama; luas dalam satuan persegi dan keliling dalam satuan panjang.

## Hasil pengujian
```text
PERHITUNGAN BANGUN DATAR
Lingkaran, luas 153.94, keliling 43.98
Persegi, luas 16.00, keliling 16.00
Lingkaran, luas 38.48, keliling 21.99
Segitiga, luas 6.00, keliling 12.00
Persegi Panjang, luas 40.00, keliling 26.00

SIMULASI NOTIFIKASI
Email: Jadwal praktikum PBO telah tersedia.
WhatsApp: Jadwal praktikum PBO telah tersedia.
SMS: Jadwal praktikum PBO telah tersedia.
```
Notifikasi hanya simulasi keluaran terminal, bukan pengiriman pesan sungguhan.

Sumber: Doddy Teguh Yuwono, PBO Pertemuan 6: Abstraction dan Polymorphism, materi kuliah PTI UMPR, slide 3–9.

Bantuan AI: ChatGPT digunakan untuk membantu penyusunan kode, penjelasan, dan pengujian awal. Kode dapat dijalankan dan dipelajari kembali melalui VS Code.
