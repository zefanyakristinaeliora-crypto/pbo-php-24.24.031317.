# Praktikum PBO – Pertemuan 11

**Sistem Informasi Perpustakaan Sekolah — PHP 8, MySQL dan PDO**

Indah Awaliya · 24.24.031317 · Pendidikan Teknologi Informasi · Universitas Muhammadiyah Palangka Raya · 2026

Proyek ini melanjutkan rancangan UML Pertemuan 10. Skema mencakup perpustakaan, pengguna (anggota/petugas), buku, dan peminjaman. CRUD yang diimplementasikan pada tahap ini adalah koleksi buku; transaksi peminjaman, autentikasi, dan CRUD pengguna belum menjadi fitur aktif. Data awal adalah contoh.

## Menjalankan di Windows (Laragon)

1. Ekstrak folder `pertemuan-11` ke `Downloads\pbo-git`.
2. Buka Laragon dan klik **Start All** agar MySQL/MariaDB aktif. Buka **Terminal** (Cmder/CMD).
3. Jalankan perintah berikut satu per satu:

```cmd
cd /d "%USERPROFILE%\Downloads\pbo-git\pertemuan-11"
php -m | findstr /i pdo_mysql
mysql -u root < database.sql
php tests\uji-crud.php
php tests\uji-sql-injection.php
php -S 127.0.0.1:8000 -t public
```

4. Buka http://127.0.0.1:8000 di browser. Uji tambah, edit, hapus buku contoh. Tekan Ctrl+C di terminal untuk menghentikan server.

Default konfigurasi menggunakan root tanpa password, port 3306, hanya untuk Laragon lokal. Jika berbeda, salin `config.example.php` menjadi `config.local.php` dan sesuaikan. Untuk MySQL berpassword gunakan `mysql -u root -p < database.sql`. Jika `mysql` tidak dikenali, gunakan HeidiSQL atau klien MySQL Laragon untuk menjalankan file SQL. Jika port web 8000 digunakan, ganti menjadi 8001. Jangan menyimpan kredensial asli ke GitHub. Folder `public` adalah satu-satunya document root.

## Pengujian

`uji-crud.php` memakai transaksi untuk menambah, membaca, mengubah, dan menghapus buku uji; perubahan dibatalkan. `uji-sql-injection.php` membandingkan query rentan dan prepared statement menggunakan input tetap dan tabel sementara berisi tiga kode dummy. Script hanya dapat dijalankan melalui CLI, tidak menerima input dari pengguna, dan tidak menyentuh data asli. Jangan gunakan pola query rentan pada aplikasi nyata atau sistem lain.

Target hasil uji: CRUD lima pemeriksaan OK; query rentan 3 baris, prepared statement 0 baris, pencarian normal 1 baris. Bukti akhir harus diambil dari terminal pengguna setelah pengujian MySQL benar-benar berhasil.

## Pengumpulan

Simpan bukti halaman web dan kedua pengujian ke folder `pertemuan-11`, beserta laporan Word bila diperlukan. Dari root `pbo-git` jalankan `git status`, `git add pertemuan-11`, `git commit -m "Lab pertemuan 11 - CRUD PDO perpustakaan"`, `git pull --rebase origin main` (jika ada perubahan remote, pastikan working tree bersih dan selesaikan konflik dahulu), dan `git push origin main`. Kirim tautan repositori kelompok di Lab Sheet. Jangan unggah konfigurasi lokal berisi kata sandi.

Sumber instruksi: Lab Sheet Pertemuan 11, Basis Data Berorientasi Objek dengan PDO (tangkapan layar materi dosen).
