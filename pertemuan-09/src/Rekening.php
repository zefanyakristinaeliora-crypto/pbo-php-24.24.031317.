<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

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

    public function setor(float $jumlah): void
    {
        $this->validasiJumlah($jumlah);
        $this->saldo += $jumlah;
        $this->catat('Setor', $jumlah);
    }

    public function tarik(float $jumlah): void
    {
        $this->validasiJumlah($jumlah);
        $this->validasiSaldo($jumlah);
        $this->saldo -= $jumlah;
        $this->catat('Tarik', $jumlah);
    }

    public function transfer(Rekening $tujuan, float $jumlah): void
    {
        if ($tujuan === $this) {
            throw new InvalidArgumentException('Tujuan harus rekening lain.');
        }
        $this->validasiJumlah($jumlah);
        $this->validasiSaldo($jumlah);
        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;
        $this->catat('Transfer ke ' . $tujuan->nomor, $jumlah);
        $tujuan->catat('Transfer dari ' . $this->nomor, $jumlah);
    }

    private function validasiJumlah(float $jumlah): void
    {
        if (!is_finite($jumlah) || $jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah harus positif dan terbatas.');
        }
    }

    private function validasiSaldo(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException($this->saldo, $jumlah);
        }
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
