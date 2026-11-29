<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$prodi = 'Pendidikan Teknologi Informasi';
$daftar = [
    new Mahasiswa('001', 'Ayu', $prodi, 3.80, Semester::Ganjil),
    new Mahasiswa('002', 'Budi', $prodi, 3.30, Semester::Genap),
    new Mahasiswa('003', 'Citra', $prodi, 2.85, Semester::Ganjil),
];

echo "DAFTAR MAHASISWA\n";
foreach ($daftar as $mahasiswa) {
    echo $mahasiswa->info() . PHP_EOL;
    echo 'Predikat: ' . $mahasiswa->predikat()->label() . PHP_EOL;
    echo str_repeat('-', 40) . PHP_EOL;
}
echo 'Jumlah objek Mahasiswa: ' . Mahasiswa::getJumlah() . PHP_EOL;
echo 'Batas SKS: ' . Mahasiswa::BATAS_SKS . PHP_EOL;

$produk = new Produk('Buku Tulis', 5000, 20);
echo "\nDATA PRODUK\n";
echo "Nama        : {$produk->nama}\n";
echo 'Harga       : Rp ' . number_format($produk->harga, 0, ',', '.') . PHP_EOL;
echo "Stok        : {$produk->stok}\n";
echo 'Total nilai : Rp ' . number_format($produk->totalNilai(), 0, ',', '.') . PHP_EOL;
echo 'Jumlah objek Produk: ' . Produk::getJumlah() . PHP_EOL;

echo "\nUJI READONLY DAN STRICT TYPES\n";
// $daftar[0]->nim = '999'; // Error: Cannot modify readonly property.
// Contoh try/catch: try { $daftar[0]->nim = '999'; } catch (Error $e) { echo $e->getMessage(); }
// Percobaan berikut menangkap Error agar program tetap berjalan.
try {
    $daftar[0]->nim = '999';
} catch (Error $error) {
    echo 'Ubah NIM: Ditolak (' . $error->getMessage() . ')' . PHP_EOL;
}
echo 'NIM tetap: ' . $daftar[0]->nim . PHP_EOL;

try {
    new Produk('Pensil', '2000', 10);
} catch (TypeError $error) {
    echo 'Harga bertipe string: Ditolak (TypeError)' . PHP_EOL;
}
