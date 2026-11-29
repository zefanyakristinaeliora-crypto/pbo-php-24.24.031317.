<?php

declare(strict_types=1);

class Buku implements DapatDipinjam
{
    private bool $tersedia = true;

    public function __construct(
        private string $kode,
        private string $judul
    ) {
    }

    public function getKode(): string
    {
        return $this->kode;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function isTersedia(): bool
    {
        return $this->tersedia;
    }

    public function pinjam(): void
    {
        if (!$this->tersedia) {
            throw new LogicException('Buku sedang dipinjam.');
        }
        $this->tersedia = false;
    }

    public function kembalikan(): void
    {
        $this->tersedia = true;
    }
}
