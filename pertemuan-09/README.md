# Praktikum PBO – Pertemuan 9
**Exception Handling dan Unit Testing**

Nama: INDAH AWALIYA  
NIM: 24.24.031317  
Program Studi Pendidikan Teknologi Informasi  
Universitas Muhammadiyah Palangka Raya, 2026

## Tujuan
Mengembangkan Siswa dan Rekening dari Pertemuan 3 dengan exception, try-catch-finally, dan PHPUnit. Data adalah simulasi praktikum.

## Cara menjalankan (Terminal Laragon Windows)
PHP 8.3+ diperlukan oleh PHPUnit 12.5. Dari folder pertemuan-09:

```cmd
composer install
php index.php
vendor\bin\phpunit.bat tests
```

Jika Composer meminta ekstensi, gunakan `php --ini` untuk menemukan php.ini yang aktif dan aktifkan ekstensi yang disebut dalam pesan error. Jangan gunakan `--ignore-platform-reqs`.

## Lima skenario PHPUnit
| Skenario | Ekspektasi |
|---|---|
| Nilai valid 90 | Nilai menjadi 90 |
| Setor 100000 | Saldo 100000 |
| Tarik 40000 dari 100000 | Saldo 60000 |
| Nilai 150 | NilaiTidakValidException |
| Tarik 50000 dari saldo 10000 | SaldoTidakCukupException |

Tiga skenario berhasil dan dua skenario gagal yang diharapkan. Kedua skenario gagal harus menghasilkan test lulus karena exception yang tepat dilempar. Nama kosong, nominal tidak positif, dan transfer ke rekening sendiri ditolak dengan InvalidArgumentException. Properti tetap private; setter dan transaksi tidak lagi mengembalikan false, melainkan melempar exception jika data tidak valid.

## Pengumpulan
Ambil tangkapan layar keluaran PHPUnit yang menunjukkan OK. Sertakan laporan PDF satu halaman. Unggah folder proyek, termasuk src/, tests/, composer.json, composer.lock (dibuat saat instalasi), phpunit.xml dan README. Jangan unggah vendor/ atau cache. Jika menggunakan repositori lokal pbo-git, jalankan dari root: `git add pertemuan-09`, `git commit -m "Tambah exception handling dan unit testing pertemuan 9"`, lalu `git push origin main`.

Sumber: materi PBO Pertemuan 9, slide 5–8, Ir. Doddy Teguh Yuwono.
