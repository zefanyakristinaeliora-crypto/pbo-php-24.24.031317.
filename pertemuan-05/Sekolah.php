<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Sekolah
{
    /** @var Pegawai[] */
    private array $daftarPegawai = [];

    public function __construct(private string $nama)
    {
    }

    public function tambahPegawai(Pegawai $pegawai): void
    {
        $this->daftarPegawai[] = $pegawai;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }
        return $total;
    }

    public function tampilPegawai(): void
    {
        echo "Sekolah: {$this->nama}\n";
        foreach ($this->daftarPegawai as $pegawai) {
            echo get_class($pegawai) . ' - ' . $pegawai->info() . PHP_EOL;
        }
    }
}
