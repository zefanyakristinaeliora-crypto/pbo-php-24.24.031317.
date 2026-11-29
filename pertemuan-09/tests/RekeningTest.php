<?php

declare(strict_types=1);

use App\Rekening;
use App\SaldoTidakCukupException;
use PHPUnit\Framework\TestCase;

final class RekeningTest extends TestCase
{
    public function testSetorMenambahSaldo(): void
    {
        $rekening = new Rekening('001', 'Ayu');
        $rekening->setor(100000);
        $this->assertEquals(100000, $rekening->getSaldo());
    }

    public function testTarikMengurangiSaldo(): void
    {
        $rekening = new Rekening('001', 'Ayu');
        $rekening->setor(100000);
        $rekening->tarik(40000);
        $this->assertEquals(60000, $rekening->getSaldo());
    }

    public function testTarikMelebihiSaldoGagal(): void
    {
        $rekening = new Rekening('001', 'Ayu');
        $rekening->setor(10000);
        $this->expectException(SaldoTidakCukupException::class);
        $rekening->tarik(50000);
    }
}
