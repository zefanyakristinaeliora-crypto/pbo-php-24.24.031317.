<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

// Data simulasi untuk latihan, bukan data akademik sebenarnya.
$prodi = 'Pendidikan Teknologi Informasi';
$daftarMahasiswa = [
    new Mahasiswa('001', 'Ayu', $prodi, 3.80),
    new Mahasiswa('002', 'Budi', $prodi, 3.30),
    new Mahasiswa('003', 'Citra', $prodi, 2.85),
];

echo "DAFTAR MAHASISWA\n";
foreach ($daftarMahasiswa as $mahasiswa) {
    echo $mahasiswa->info() . PHP_EOL;
    echo 'Predikat: ' . $mahasiswa->predikat() . PHP_EOL;
    echo str_repeat('-', 40) . PHP_EOL;
}

$produk = new Produk('Buku Tulis', 5000, 20);
echo "\nDATA PRODUK\n";
echo "Nama        : {$produk->nama}\n";
echo 'Harga       : Rp ' . number_format($produk->harga, 0, ',', '.') . PHP_EOL;
echo "Stok        : {$produk->stok}\n";
echo 'Total nilai : Rp ' . number_format($produk->totalNilai(), 0, ',', '.') . PHP_EOL;
