# Praktikum PBO – Pertemuan 7: Perpustakaan

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Prodi:** Pendidikan Teknologi Informasi, Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Tujuan
Menerapkan trait, namespace, Composer autoload PSR-4 dan Git dalam proyek perpustakaan berbasis PHP 8.2+.

## Struktur proyek
```text
pertemuan-07/
├── .gitignore
├── composer.json
├── index.php
├── README.md
└── src/
    ├── Models/
    │   ├── Buku.php
    │   └── Anggota.php
    ├── Services/
    │   └── Peminjaman.php
    └── Traits/
        └── Timestampable.php
```

## Cara menjalankan
Buka terminal Laragon di folder proyek (yang berisi composer.json), lalu jalankan:
```sh
composer validate
composer dump-autoload
php index.php
```
Composer menghasilkan `vendor/autoload.php`. File index.php hanya memuat autoloader tersebut, bukan setiap class secara manual. Tidak ada dependensi pihak ketiga. Folder vendor/ diabaikan oleh Git dan dapat dibuat ulang.

## Analisis
- Trait `Timestampable` menyediakan `createdAt`, `updatedAt`, getter, dan method `touch()` yang dipakai bersama oleh Buku dan Anggota. Waktu pembuatan tidak berubah saat `touch()` dipanggil; waktu perubahan diperbarui.
- Namespace `App\Models`, `App\Services`, dan `App\Traits` memisahkan peran kode dan menghindari bentrok nama.
- PSR-4 memetakan awalan `App\` ke `src/`, sehingga Composer menemukan class dan trait secara otomatis.
- Service Peminjaman menerima objek Buku dan Anggota, memproses peminjaman, lalu memperbarui timestamp kedua objek. Buku yang sudah dipinjam tidak dapat dipinjam lagi dalam simulasi yang sama.
- Git menyimpan versi perubahan; `.gitignore` mencegah vendor/ ikut tercatat.

## Contoh keluaran
```text
SISTEM PERPUSTAKAAN
Buku: Laskar Pelangi - Andrea Hirata
Anggota: A001 - Ayu
Dibuat (buku): [waktu eksekusi]
Dibuat (anggota): [waktu eksekusi]
Status awal: Tersedia
Berhasil: Ayu meminjam Laskar Pelangi.
Ditolak: Laskar Pelangi sedang dipinjam.
Status akhir: Dipinjam
Update buku: [waktu eksekusi]
Update anggota: [waktu eksekusi]
```
Timestamp ditampilkan dalam WIB. Jika eksekusi terjadi pada detik yang sama, waktu yang ditampilkan dapat sama. Data merupakan simulasi dalam memori; belum menggunakan database.

## Tahapan commit (dari root repositori utama)
Setelah folder pertemuan-07 disalin ke repositori lokal hasil clone, jalankan:
```sh
git add pertemuan-07/composer.json pertemuan-07/.gitignore
git commit -m "Konfigurasi Composer dan PSR-4 perpustakaan"
git add pertemuan-07/src/Traits pertemuan-07/src/Models
git commit -m "Tambah trait Timestampable dan model perpustakaan"
git add pertemuan-07/src/Services pertemuan-07/index.php pertemuan-07/README.md
git commit -m "Tambah layanan peminjaman dan dokumentasi"
git log -3 --oneline
git push origin main
```

Materi: Ir. Doddy Teguh Yuwono, PBO Pertemuan 7 (2026), slide 3–9. Penyusunan contoh kode dan dokumentasi dibantu ChatGPT.
