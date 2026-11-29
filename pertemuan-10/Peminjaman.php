<?php

declare(strict_types=1);

class Peminjaman
{
    public const DENDA_PER_HARI = 1000;
    private bool $aktif = true;

    public function __construct(
        private Anggota $anggota,
        private Petugas $petugas,
        private Buku $buku
    ) {
        $this->buku->pinjam();
    }

    public function info(): string
    {
        return $this->anggota->getNama() . ' meminjam '
            . $this->buku->getJudul() . ' (petugas: '
            . $this->petugas->getNama() . ')';
    }

    public function kembalikan(int $hariTerlambat): int
    {
        if (!$this->aktif || $hariTerlambat < 0) {
            throw new LogicException('Pengembalian tidak valid.');
        }
        $this->buku->kembalikan();
        $this->aktif = false;
        return $hariTerlambat * self::DENDA_PER_HARI;
    }
}
