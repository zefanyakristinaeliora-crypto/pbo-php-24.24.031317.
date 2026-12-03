<?php

declare(strict_types=1);

final class BukuRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    private function validasi(string $kode, string $judul, string $penulis, int $tahun): array
    {
        $kode = trim($kode);
        $judul = trim($judul);
        $penulis = trim($penulis);
        if ($kode === '' || $judul === '' || $penulis === '') {
            throw new InvalidArgumentException('Kode, judul, dan penulis wajib diisi.');
        }
        if (strlen($kode) > 30 || strlen($judul) > 200 || strlen($penulis) > 120) {
            throw new InvalidArgumentException('Data terlalu panjang.');
        }
        if ($tahun < 1 || $tahun > (int) date('Y')) {
            throw new InvalidArgumentException('Tahun terbit tidak valid.');
        }
        return ['kode' => $kode, 'judul' => $judul, 'penulis' => $penulis, 'tahun' => $tahun];
    }

    public function semua(): array
    {
        return $this->pdo->query('SELECT * FROM buku ORDER BY id DESC')->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM buku WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function cariKode(string $kode): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM buku WHERE kode = :kode');
        $stmt->execute(['kode' => $kode]);
        return $stmt->fetchAll();
    }

    public function tambah(string $kode, string $judul, string $penulis, int $tahun): int
    {
        $data = $this->validasi($kode, $judul, $penulis, $tahun);
        $stmt = $this->pdo->prepare('INSERT INTO buku (kode, judul, penulis, tahun)
            VALUES (:kode, :judul, :penulis, :tahun)');
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId();
    }

    public function ubah(int $id, string $kode, string $judul, string $penulis, int $tahun): void
    {
        $data = $this->validasi($kode, $judul, $penulis, $tahun);
        $stmt = $this->pdo->prepare('UPDATE buku SET kode = :kode, judul = :judul,
            penulis = :penulis, tahun = :tahun WHERE id = :id');
        $stmt->execute($data + ['id' => $id]);
    }

    public function hapus(int $id): bool
    {
        // Buku yang dipinjam tidak boleh dihapus; FK juga menjaga riwayat transaksi.
        $stmt = $this->pdo->prepare('DELETE FROM buku WHERE id = :id AND tersedia = 1');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }
}
