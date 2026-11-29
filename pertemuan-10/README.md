# Praktikum PBO – Pertemuan 10

**Topik:** Sistem Informasi Perpustakaan Sekolah

**Nama:** Indah Awaliya  
**NIM:** 24.24.031317  
**Program Studi:** Pendidikan Teknologi Informasi  
**Universitas:** Universitas Muhammadiyah Palangka Raya  
**Tahun:** 2026

## Narasi kebutuhan

Sistem informasi perpustakaan sekolah dirancang untuk membantu petugas mengelola koleksi buku dan melayani peminjaman oleh anggota. Setiap pengguna mempunyai identitas dan nama, sedangkan anggota dan petugas memiliki peran yang berbeda. Perpustakaan dapat menyimpan daftar buku yang sudah dibuat secara mandiri serta menghitung jumlah koleksi yang terdaftar. Setiap buku mempunyai kode, judul, dan status ketersediaan. Ketika anggota ingin meminjam buku, petugas mencatat transaksi peminjaman yang menghubungkan anggota, petugas, dan buku. Buku yang tersedia dapat dipinjam, tetapi buku yang masih dipinjam tidak dapat dipinjam kembali sebelum dikembalikan. Setelah buku dikembalikan, status ketersediaan berubah sehingga buku dapat dipinjam oleh anggota lain. Petugas memasukkan jumlah hari keterlambatan untuk menghitung denda berdasarkan tarif simulasi Rp1.000 per hari. Informasi peminjaman ditampilkan melalui program PHP berbasis terminal. Rancangan awal ini menggunakan objek dalam memori untuk menunjukkan relasi antarkelas, belum menggunakan basis data, autentikasi, atau antarmuka web. Sistem dapat dikembangkan pada pertemuan berikutnya.

## Noun analysis

| Kata benda/kerja | Kandidat class / interface | Atribut / method |
|---|---|---|
| Pengguna, anggota, petugas | Pengguna, Anggota, Petugas | Identitas, nama, peran |
| Perpustakaan, koleksi buku | Perpustakaan, Buku | Daftar buku, kode, judul, tersedia |
| Transaksi peminjaman, denda | Peminjaman | Anggota, petugas, buku, aktif, tarif denda |
| Meminjam dan mengembalikan | DapatDipinjam (interface) | pinjam(), kembalikan() |
| Menambah, menghitung, menampilkan | Method | tambahBuku(), jumlahBuku(), info(), kembalikan() |

## UML dan relasi

![Diagram UML](Diagram_UML.png)

| Jenis | Relasi | Keterangan |
|---|---|---|
| Generalisasi | Anggota dan Petugas → Pengguna | extends; mewarisi identitas, nama, serta kontrak peran. |
| Realisasi | Buku → DapatDipinjam | implements; memenuhi kontrak pinjam dan kembalikan. |
| Agregasi | Perpustakaan ◇— Buku | Satu perpustakaan memuat 0..* buku; setiap objek buku berada pada 0..1 perpustakaan dalam rancangan ini. |
| Asosiasi | Peminjaman — Anggota, Petugas, Buku | Setiap transaksi mengacu tepat 1 anggota, 1 petugas dan 1 buku; masing-masing dapat terkait 0..* transaksi sepanjang waktu. |

Diagram dapat diedit menggunakan Diagram_UML.drawio. Simbol + adalah public, - private, # protected. Multiplicity generalisasi dan realisasi tidak diperlukan.

## Menjalankan

```bash
php index.php
```

## Hasil uji

```text
SISTEM INFORMASI PERPUSTAKAAN SEKOLAH
Jumlah buku: 2
Peran pengguna: Anggota dan Petugas
Ayu meminjam Laskar Pelangi (petugas: Budi)
Status buku: Dipinjam
Ditolak: Buku sedang dipinjam.
Denda: Rp2.000
Status akhir: Tersedia
```

Data dan tarif adalah simulasi. Multiplicity 0..1 pada agregasi merupakan batas rancangan penggunaan, belum ditegakkan lintas objek Perpustakaan.

Sumber materi: Ir. Doddy Teguh Yuwono, PBO Pertemuan 10, slide 3–9.
