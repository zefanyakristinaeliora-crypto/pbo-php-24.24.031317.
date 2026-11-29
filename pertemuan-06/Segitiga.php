<?php

declare(strict_types=1);

class Segitiga extends BangunDatar
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {
        if (min($a, $b, $c) <= 0 || $a + $b <= $c
            || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException('Sisi segitiga tidak valid.');
        }
    }

    public function luas(): float
    {
        $s = $this->keliling() / 2;
        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }

    public function keliling(): float
    {
        return $this->a + $this->b + $this->c;
    }

    public function nama(): string
    {
        return 'Segitiga';
    }
}
