<?php

declare(strict_types=1);

require_once __DIR__ . '/Semester.php';
require_once __DIR__ . '/Predikat.php';

class Mahasiswa
{
    public const BATAS_SKS = 24;
    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk,
        public Semester $semester = Semester::Ganjil
    ) {
        if ($ipk < 0 || $ipk > 4) {
            throw new InvalidArgumentException('IPK harus antara 0 dan 4.');
        }

        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "NIM     : {$this->nim}\n"
            . "Nama    : {$this->nama}\n"
            . "Prodi   : {$this->prodi}\n"
            . 'IPK     : ' . number_format($this->ipk, 2, ',', '.') . "\n"
            . 'Semester: ' . $this->semester->label();
    }

    public function predikat(): Predikat
    {
        return match (true) {
            $this->ipk >= 3.51 => Predikat::Cumlaude,
            $this->ipk >= 3.01 => Predikat::SangatMemuaskan,
            default => Predikat::Memuaskan,
        };
    }
}
