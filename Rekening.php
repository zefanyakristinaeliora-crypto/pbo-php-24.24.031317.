<?php

declare(strict_types=1);

class Rekening
{
    private float $saldo = 0;
    private array $riwayat = [];

    public function __construct(
        private string $nomor,
        private string $pemilik
    ) {
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    public function setor(float $jumlah): bool
    {
        if (!is_finite($jumlah) || $jumlah <= 0) {
            return false;
        }
        $this->saldo += $jumlah;
        $this->catat('Setor', $jumlah);
        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if (!is_finite($jumlah) || $jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }
        $this->saldo -= $jumlah;
        $this->catat('Tarik', $jumlah);
        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($tujuan === $this || !is_finite($jumlah)
            || $jumlah <= 0 || $jumlah > $this->saldo
        ) {
            return false;
        }
        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;
        $this->catat('Transfer ke ' . $tujuan->nomor, $jumlah);
        $tujuan->catat('Transfer dari ' . $this->nomor, $jumlah);
        return true;
    }

    private function catat(string $jenis, float $jumlah): void
    {
        $this->riwayat[] = [
            'jenis' => $jenis,
            'jumlah' => $jumlah,
            'saldo' => $this->saldo,
        ];
    }
}
