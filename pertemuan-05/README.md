# Praktikum PBO – Pertemuan 5

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Program Studi:** Pendidikan Teknologi Informasi  
**Universitas:** Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Inheritance dan Method Overriding

Pegawai adalah class induk. Guru, Staf, dan Honorer mewarisi Pegawai dengan `extends` dan memanggil constructor induk melalui `parent::__construct()`. Ketiganya meng-override `hitungGaji()`. Method `info()` bersifat final. Sekolah memiliki daftar objek Pegawai dan menghitung total gaji.

## Menjalankan program

Dari folder pertemuan-05, jalankan `php index.php`.

## Hasil simulasi

| Jenis | Rumus | Gaji |
| --- | --- | ---: |
| Guru | Rp4.000.000 + 24 × Rp50.000 | Rp5.200.000 |
| Staf | Rp3.000.000 + Rp500.000 | Rp3.500.000 |
| Honorer | 40 × Rp30.000 | Rp1.200.000 |
| Total | Penjumlahan tiga gaji | Rp9.900.000 |

Data Staf dan Honorer merupakan contoh simulasi, bukan tarif resmi. Contoh Guru mengikuti slide 5.

## Pengujian final method

Jalankan `php uji-final.php.txt` secara terpisah. Berkas ini sengaja menggunakan ekstensi .txt agar tidak menjadi bagian dari program utama. PHP menolak override `info()` dengan pesan `Cannot override final method Pegawai::info()`. Hasil pengujian ini adalah kegagalan yang diharapkan; `php index.php` tetap berjalan normal.

## Diagram

![Diagram hierarki Pegawai](Diagram_Hierarki.png)

Segitiga kosong menunjukkan pewarisan, berlian menunjukkan hubungan memiliki pada contoh Sekolah. File `Diagram_Hierarki.drawio` dapat dibuka di diagrams.net. Daftar pegawai menyimpan referensi objek; contoh ini tidak mengatur siklus hidup objek secara eksklusif.

## Catatan

Materi: Ir. Doddy Teguh Yuwono, PBO Pertemuan 5, slide 3–9. AI (ChatGPT) digunakan sebagai alat bantu penyusunan dan pengujian kode.
