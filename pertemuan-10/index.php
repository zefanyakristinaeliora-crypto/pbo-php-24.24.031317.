<?php

declare(strict_types=1);

require_once __DIR__ . '/Pengguna.php';
require_once __DIR__ . '/Anggota.php';
require_once __DIR__ . '/Petugas.php';
require_once __DIR__ . '/DapatDipinjam.php';
require_once __DIR__ . '/Buku.php';
require_once __DIR__ . '/Perpustakaan.php';
require_once __DIR__ . '/Peminjaman.php';

$buku = new Buku('BK001', 'Laskar Pelangi');
$buku2 = new Buku('BK002', 'Negeri 5 Menara');
$anggota = new Anggota('A001', 'Ayu');
$petugas = new Petugas('P001', 'Budi');
$perpustakaan = new Perpustakaan();
$perpustakaan->tambahBuku($buku);
$perpustakaan->tambahBuku($buku2);

echo "SISTEM INFORMASI PERPUSTAKAAN SEKOLAH\n";
echo 'Jumlah buku: ' . $perpustakaan->jumlahBuku() . PHP_EOL;
echo 'Peran pengguna: ' . $anggota->getPeran() . ' dan '
    . $petugas->getPeran() . PHP_EOL;
$pinjam = new Peminjaman($anggota, $petugas, $buku);
echo $pinjam->info() . PHP_EOL;
echo 'Status buku: ' . ($buku->isTersedia() ? 'Tersedia' : 'Dipinjam') . PHP_EOL;
try {
    new Peminjaman($anggota, $petugas, $buku);
} catch (LogicException $e) {
    echo 'Ditolak: ' . $e->getMessage() . PHP_EOL;
}
$denda = $pinjam->kembalikan(2);
echo 'Denda: Rp' . number_format($denda, 0, ',', '.') . PHP_EOL;
echo 'Status akhir: ' . ($buku->isTersedia() ? 'Tersedia' : 'Dipinjam') . PHP_EOL;
