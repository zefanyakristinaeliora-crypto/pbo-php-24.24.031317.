<?php

declare(strict_types=1);

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

require __DIR__ . '/vendor/autoload.php';

date_default_timezone_set('Asia/Pontianak');

$buku = new Buku('Laskar Pelangi', 'Andrea Hirata');
$anggota = new Anggota('A001', 'Ayu');
$layanan = new Peminjaman();

echo "SISTEM PERPUSTAKAAN\n";
echo "Buku: {$buku->judul} - {$buku->penulis}\n";
echo "Anggota: {$anggota->nomor} - {$anggota->nama}\n";
echo 'Dibuat (buku): ' . $buku->getCreatedAt()->format('d-m-Y H:i:s') . PHP_EOL;
echo 'Dibuat (anggota): ' . $anggota->getCreatedAt()->format('d-m-Y H:i:s') . PHP_EOL;
echo 'Status awal: ' . ($buku->isTersedia() ? 'Tersedia' : 'Dipinjam') . PHP_EOL;
echo $layanan->pinjam($buku, $anggota) . PHP_EOL;
echo $layanan->pinjam($buku, $anggota) . PHP_EOL;
echo 'Status akhir: ' . ($buku->isTersedia() ? 'Tersedia' : 'Dipinjam') . PHP_EOL;
echo 'Update buku: ' . $buku->getUpdatedAt()->format('d-m-Y H:i:s') . PHP_EOL;
echo 'Update anggota: ' . $anggota->getUpdatedAt()->format('d-m-Y H:i:s') . PHP_EOL;
