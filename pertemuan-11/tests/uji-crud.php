<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { exit; }
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/BukuRepository.php';

function cek(bool $benar, string $pesan): void
{
    if (!$benar) { throw new RuntimeException('GAGAL: ' . $pesan); }
    echo 'OK: ' . $pesan . PHP_EOL;
}

$pdo = null;
try {
    $pdo = (new Database())->koneksi();
    $repo = new BukuRepository($pdo);
    $pdo->beginTransaction();
    $kode = 'UJI-' . bin2hex(random_bytes(6));
    $id = $repo->tambah($kode, 'Buku pengujian', 'Penulis uji', 2024);
    cek($id > 0, 'CREATE - buku ditambahkan');
    cek(($repo->cari($id)['judul'] ?? '') === 'Buku pengujian', 'READ - data ditemukan');
    cek(count($repo->cariKode($kode)) === 1, 'READ - pencarian kode');
    $repo->ubah($id, $kode, 'Buku revisi', 'Penulis uji', 2025);
    cek(($repo->cari($id)['judul'] ?? '') === 'Buku revisi', 'UPDATE - judul berubah');
    cek($repo->hapus($id) && $repo->cari($id) === null, 'DELETE - data terhapus');
    $pdo->rollBack();
    echo "Semua uji CRUD lulus. Data uji dibatalkan.\n";
} catch (Throwable $ex) {
    if ($pdo && $pdo->inTransaction()) { $pdo->rollBack(); }
    fwrite(STDERR, $ex->getMessage() . PHP_EOL);
    exit(1);
}
