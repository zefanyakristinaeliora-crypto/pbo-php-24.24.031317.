<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$guru = new Guru('Bu Sari', 4000000, 24);
$staf = new Staf('Pak Budi', 3000000, 'Administrasi', 500000);
$honorer = new Honorer('Pak Andi', 40, 30000);

$sekolah = new Sekolah('Sekolah Contoh');
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

echo "SIMULASI GAJI PEGAWAI\n";
$sekolah->tampilPegawai();
echo 'Bagian staf: ' . $staf->getBagian() . PHP_EOL;
echo 'Total gaji: Rp '
    . number_format($sekolah->totalGaji(), 0, ',', '.') . PHP_EOL;

echo "\nUJI FINAL METHOD\n";
echo "Lihat uji-final.php.txt untuk contoh override yang ditolak PHP.\n";
