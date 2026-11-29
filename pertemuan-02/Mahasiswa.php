<?php

declare(strict_types=1);

class Mahasiswa
{
    public string $nim;
    public string $nama;
    public string $prodi;
    public float $ipk;

    public function __construct(string $nim, string $nama, string $prodi, float $ipk)
    {
        if ($ipk < 0 || $ipk > 4) {
            throw new InvalidArgumentException('IPK harus antara 0 dan 4.');
        }

        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    public function info(): string
    {
        return "NIM     : {$this->nim}\n"
            . "Nama    : {$this->nama}\n"
            . "Prodi   : {$this->prodi}\n"
            . 'IPK     : ' . number_format($this->ipk, 2, ',', '.');
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        }

        if ($this->ipk >= 3.01) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
    }
}
