<?php

declare(strict_types=1);

class Produk
{
    private static int $jumlah = 0;

    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok
    ) {
        if ($harga < 0 || $stok < 0) {
            throw new InvalidArgumentException('Harga dan stok tidak boleh negatif.');
        }

        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}
