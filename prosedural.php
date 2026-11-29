<?php
declare(strict_types=1);

$buku = [
    ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
    ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 1980],
    ['judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'tahun' => 2009],
];

function tampilBuku(array $buku): void
{
    echo "Judul   : {$buku['judul']}\n";
    echo "Penulis : {$buku['penulis']}\n";
    echo "Tahun   : {$buku['tahun']}\n";
    echo "------------------------------\n";
}

echo "DAFTAR BUKU\n";
foreach ($buku as $item) {
    tampilBuku($item);
}
