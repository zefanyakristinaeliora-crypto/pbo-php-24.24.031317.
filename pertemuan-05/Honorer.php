<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        private int $jumlahJam,
        private float $tarifPerJam
    ) {
        parent::__construct($nama, 0);
    }

    public function hitungGaji(): float
    {
        return $this->jumlahJam * $this->tarifPerJam;
    }
}
