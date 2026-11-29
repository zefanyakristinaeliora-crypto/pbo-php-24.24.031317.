<?php

declare(strict_types=1);

class Perpustakaan
{
    /** @var Buku[] */
    private array $daftarBuku = [];

    public function tambahBuku(Buku $buku): void
    {
        $this->daftarBuku[] = $buku;
    }

    public function jumlahBuku(): int
    {
        return count($this->daftarBuku);
    }
}
