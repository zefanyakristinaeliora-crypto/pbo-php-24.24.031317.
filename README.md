# Praktikum PBO – Pertemuan 1

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Program Studi:** Pendidikan Teknologi Informasi  
**Universitas:** Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Tujuan
Membandingkan paradigma prosedural dan pemrograman berorientasi objek (OOP) menggunakan PHP untuk menampilkan data tiga buku.

## Lingkungan kerja
- PHP 8.2 atau lebih baru (Laragon atau XAMPP).
- Visual Studio Code dengan ekstensi PHP Intelephense.
- Composer dan Git.

Periksa instalasi di terminal:

```bash
php -v
composer -V
git --version
```

## Menjalankan program
Buka folder repositori pada VS Code, lalu jalankan perintah berikut melalui terminal:

```bash
php prosedural.php
php oop.php
```

Kedua program menampilkan judul, penulis, dan tahun terbit tiga buku yang sama. Program prosedural menggunakan array dan fungsi `tampilBuku()`, sedangkan program OOP menggunakan class `Buku`, constructor, dan method `tampil()`.

## Tiga perbedaan yang saya rasakan
1. **Penyusunan kode.** Pada prosedural, data buku tersimpan dalam array dan fungsi untuk menampilkannya dibuat terpisah. Pada OOP, data dan method disatukan dalam class `Buku` sehingga lebih mudah memahami hubungan keduanya.
2. **Pengelolaan data.** Pada prosedural, elemen array dapat diubah secara langsung. Pada OOP, properti `private` membatasi akses dari luar class sehingga pengelolaan data lebih terkontrol.
3. **Pengembangan program.** Prosedural lebih sederhana untuk tugas kecil. OOP memudahkan pembuatan banyak objek buku dari class yang sama dan penambahan method baru ketika program berkembang.

## Hasil keluaran
```text
DAFTAR BUKU
Judul   : Laskar Pelangi
Penulis : Andrea Hirata
Tahun   : 2005
------------------------------
Judul   : Bumi Manusia
Penulis : Pramoedya Ananta Toer
Tahun   : 1980
------------------------------
Judul   : Negeri 5 Menara
Penulis : Ahmad Fuadi
Tahun   : 2009
------------------------------
```

## Referensi dan penggunaan AI
Materi perkuliahan PBO Pertemuan 1: Paradigma Pemrograman Berorientasi Objek, Ir. Doddy Teguh Yuwono, PTI UMPR. ChatGPT digunakan sebagai alat bantu penyusunan contoh kode, penjelasan, dan pengujian awal program.
