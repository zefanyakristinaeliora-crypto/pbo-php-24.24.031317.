<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private string $bagian,
        private float $tunjanganBagian
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function getBagian(): string
    {
        return $this->bagian;
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjanganBagian;
    }
}
