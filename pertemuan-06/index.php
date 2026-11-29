<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';
require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Notifikasi.php';
require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/SMS.php';

/** @param Notifikasi[] $notifikasi */
function kirimSemua(array $notifikasi, string $pesan): void
{
    foreach ($notifikasi as $n) {
        if (!$n instanceof Notifikasi) {
            throw new InvalidArgumentException('Objek bukan Notifikasi.');
        }
        echo $n->kirim($pesan) . PHP_EOL;
    }
}

$bangun = [
    new Lingkaran(7),
    new Persegi(4),
    new Lingkaran(3.5),
    new Segitiga(3, 4, 5),
    new PersegiPanjang(8, 5),
];

echo "PERHITUNGAN BANGUN DATAR\n";
foreach ($bangun as $b) {
    echo $b->deskripsi() . PHP_EOL;
}

echo "\nSIMULASI NOTIFIKASI\n";
$notifikasi = [new Email(), new WhatsApp(), new SMS()];
kirimSemua($notifikasi, 'Jadwal praktikum PBO telah tersedia.');
