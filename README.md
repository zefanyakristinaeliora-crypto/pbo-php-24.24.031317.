# Praktikum PBO - Pertemuan 3

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Program Studi:** Pendidikan Teknologi Informasi  
**Universitas:** Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Enkapsulasi: Visibility, Getter, dan Setter

Program ini menggunakan data simulasi untuk mempelajari perlindungan properti dengan `private`, akses melalui method `public`, serta validasi transaksi dan data siswa.

- `Rekening.php`: nomor, pemilik, saldo, riwayat transaksi, setor, tarik, transfer, dan getter.
- `Siswa.php`: getter dan setter nama serta nilai dengan validasi nama tidak kosong dan nilai 0-100.
- `index.php`: demonstrasi transaksi, validasi, dan dua contoh akses ilegal dalam komentar.

## Cara menjalankan

Dari folder utama repositori:

```sh
cd pertemuan-03
php index.php
```

PHP 8.2 atau lebih baru diperlukan.

## Hasil pengujian

Rekening Ayu menerima setoran Rp500.000, melakukan penarikan Rp100.000 dan transfer Rp150.000 kepada Budi. Saldo akhir Ayu Rp250.000 dan Budi Rp350.000. Transfer Rp900.000 ditolak karena saldo tidak mencukupi. Nama kosong, nilai 150, dan nilai -10 ditolak. Nilai 90 diterima.

Enkapsulasi mencegah perubahan saldo atau nilai secara langsung dari luar class. Dua contoh akses ilegal tetap dikomentari agar program berjalan normal.

Program ini adalah simulasi pembelajaran, bukan aplikasi perbankan nyata.
