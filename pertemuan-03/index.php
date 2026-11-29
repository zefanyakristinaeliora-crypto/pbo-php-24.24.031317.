<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

function rupiah(float $jumlah): string
{
    return 'Rp ' . number_format($jumlah, 0, ',', '.');
}

function tampilRekening(Rekening $rekening): void
{
    echo "Nomor   : {$rekening->getNomor()}\n";
    echo "Pemilik : {$rekening->getPemilik()}\n";
    echo 'Saldo   : ' . rupiah($rekening->getSaldo()) . "\n";
    echo "Riwayat transaksi:\n";
    foreach ($rekening->getRiwayat() as $item) {
        echo '- ' . $item['jenis'] . ': ' . rupiah($item['jumlah'])
            . ' | Saldo: ' . rupiah($item['saldo']) . "\n";
    }
    echo "----------------------------------------\n";
}

$rekeningA = new Rekening('001', 'Ayu');
$rekeningB = new Rekening('002', 'Budi');

$rekeningA->setor(500000);
$rekeningB->setor(200000);
$rekeningA->tarik(100000);

echo "SIMULASI REKENING BANK\n";
echo 'Transfer Rp 150.000: '
    . ($rekeningA->transfer($rekeningB, 150000) ? 'Berhasil' : 'Ditolak') . "\n";
echo 'Transfer Rp 900.000: '
    . ($rekeningA->transfer($rekeningB, 900000) ? 'Berhasil' : 'Ditolak') . "\n\n";
tampilRekening($rekeningA);
tampilRekening($rekeningB);

$siswa = new Siswa('Citra', 85);
echo "VALIDASI DATA SISWA\n";
echo 'Nama kosong: ' . ($siswa->setNama('') ? 'Diterima' : 'Ditolak') . "\n";
echo 'Nilai 150  : ' . ($siswa->setNilai(150) ? 'Diterima' : 'Ditolak') . "\n";
echo 'Nilai -10  : ' . ($siswa->setNilai(-10) ? 'Diterima' : 'Ditolak') . "\n";
echo 'Nilai 90   : ' . ($siswa->setNilai(90) ? 'Diterima' : 'Ditolak') . "\n";
echo "Nama akhir : {$siswa->getNama()}\n";
echo "Nilai akhir: {$siswa->getNilai()}\n";

// $rekeningA->saldo = -500000; // Error: properti private.
// $siswa->nilai = 150; // Error: properti private.
