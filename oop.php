<?php
declare(strict_types=1);

class Buku
{
    public function __construct(
        private string $judul,
        private string $penulis,
        private int $tahun
    ) {}

    public function tampil(): void
    {
        echo "Judul   : {$this->judul}\n";
        echo "Penulis : {$this->penulis}\n";
        echo "Tahun   : {$this->tahun}\n";
        echo "------------------------------\n";
    }
}

$daftarBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
];

echo "DAFTAR BUKU\n";
foreach ($daftarBuku as $buku) {
    $buku->tampil();
}
