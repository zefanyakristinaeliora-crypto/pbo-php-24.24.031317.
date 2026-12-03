<?php

declare(strict_types=1);
// Demonstrasi edukasi: CLI saja, input konstan, tabel sementara berisi data dummy.
// Tidak ada endpoint web rentan dan tidak menyentuh tabel buku asli.
if (PHP_SAPI !== 'cli') { exit; }
require __DIR__ . '/../src/Database.php';
try {
    $pdo = (new Database())->koneksi();
    $pdo->exec('CREATE TEMPORARY TABLE demo_pbo11 (kode VARCHAR(60) PRIMARY KEY)');
    $pdo->exec("INSERT INTO demo_pbo11 VALUES ('D001'), ('D002'), ('D003')");
    $input = "' OR '1'='1";
    // Versi rentan hanya untuk perbandingan pada tabel sementara ini.
    $rentan = $pdo->query("SELECT kode FROM demo_pbo11 WHERE kode = '$input'")->fetchAll();
    // Versi aman: nilai parameter tidak ditafsirkan sebagai sintaks SQL.
    $aman = $pdo->prepare('SELECT kode FROM demo_pbo11 WHERE kode = :kode');
    $aman->execute(['kode' => $input]);
    $hasilAman = $aman->fetchAll();
    $aman->execute(['kode' => 'D001']);
    $normal = $aman->fetchAll();
    echo 'Versi rentan: ' . count($rentan) . " baris\n";
    echo 'Versi PDO prepared statement: ' . count($hasilAman) . " baris\n";
    echo 'Input normal D001: ' . count($normal) . " baris\n";
    if (count($rentan) !== 3 || count($hasilAman) !== 0 || count($normal) !== 1) {
        throw new RuntimeException('Hasil uji tidak sesuai ekspektasi.');
    }
    echo "OK: parameter diperlakukan sebagai data, bukan perintah SQL.\n";
} catch (Throwable $ex) {
    fwrite(STDERR, $ex->getMessage() . PHP_EOL);
    exit(1);
}
