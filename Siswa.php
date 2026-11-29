<?php

declare(strict_types=1);

class Siswa
{
    private string $nama;
    private int $nilai = 0;

    public function __construct(string $nama, int $nilai)
    {
        if (!$this->setNama($nama) || !$this->setNilai($nilai)) {
            throw new InvalidArgumentException('Data awal siswa tidak valid.');
        }
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function setNama(string $nama): bool
    {
        if (trim($nama) === '') {
            return false;
        }
        $this->nama = trim($nama);
        return true;
    }

    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }
        $this->nilai = $nilai;
        return true;
    }
}
