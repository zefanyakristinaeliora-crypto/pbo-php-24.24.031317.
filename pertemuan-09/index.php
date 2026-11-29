<?php

declare(strict_types=1);

use App\NilaiTidakValidException;
use App\Rekening;
use App\SaldoTidakCukupException;
use App\Siswa;

require __DIR__ . '/vendor/autoload.php';

$siswa = new Siswa('Citra', 80);
$rekening = new Rekening('001', 'Ayu');
$rekening->setor(100000);
$rekening->tarik(40000);
$siswa->setNilai(90);
echo "Nilai siswa: {$siswa->getNilai()}" . PHP_EOL;
echo "Saldo rekening: Rp{$rekening->getSaldo()}" . PHP_EOL;

try {
    $siswa->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo 'Ditolak: ' . $e->getMessage() . PHP_EOL;
} finally {
    echo 'Validasi siswa selesai.' . PHP_EOL;
}

try {
    $rekening->tarik(90000);
} catch (SaldoTidakCukupException $e) {
    echo 'Ditolak: ' . $e->getMessage() . PHP_EOL;
} finally {
    echo 'Transaksi selesai.' . PHP_EOL;
}

echo "Nilai akhir: {$siswa->getNilai()}" . PHP_EOL;
echo "Saldo akhir: Rp{$rekening->getSaldo()}" . PHP_EOL;
