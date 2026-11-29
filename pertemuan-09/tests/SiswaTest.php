<?php

declare(strict_types=1);

use App\NilaiTidakValidException;
use App\Siswa;
use PHPUnit\Framework\TestCase;

final class SiswaTest extends TestCase
{
    public function testNilaiValid(): void
    {
        $siswa = new Siswa('Citra', 80);
        $siswa->setNilai(90);
        $this->assertSame(90, $siswa->getNilai());
    }

    public function testNilaiTidakValid(): void
    {
        $siswa = new Siswa('Citra', 80);
        $this->expectException(NilaiTidakValidException::class);
        $siswa->setNilai(150);
    }
}
