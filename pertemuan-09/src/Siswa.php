<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class Siswa
{
    private string $nama;
    private int $nilai = 0;

    public function __construct(string $nama, int $nilai)
    {
        $this->setNama($nama);
        $this->setNilai($nilai);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function setNama(string $nama): void
    {
        if (trim($nama) === '') {
            throw new InvalidArgumentException('Nama tidak boleh kosong.');
        }
        $this->nama = trim($nama);
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException($nilai);
        }
        $this->nilai = $nilai;
    }
}
