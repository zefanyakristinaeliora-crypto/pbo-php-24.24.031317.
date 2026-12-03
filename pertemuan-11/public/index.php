<?php

declare(strict_types=1);
session_start();
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/BukuRepository.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
$error = '';
$daftar = [];
$edit = null;
try {
    $repo = new BukuRepository((new Database())->koneksi());
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
            throw new InvalidArgumentException('Token formulir tidak valid. Muat ulang halaman.');
        }
        $aksi = $_POST['aksi'] ?? '';
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($aksi === 'hapus') {
            if (!$id || !$repo->hapus($id)) {
                throw new InvalidArgumentException('Buku tidak ditemukan atau sedang dipinjam.');
            }
            $_SESSION['pesan'] = 'Buku berhasil dihapus.';
        } elseif (in_array($aksi, ['tambah', 'ubah'], true)) {
            $tahun = filter_var($_POST['tahun'] ?? '', FILTER_VALIDATE_INT);
            if ($tahun === false) {
                throw new InvalidArgumentException('Tahun harus berupa angka bulat.');
            }
            $data = [(string) ($_POST['kode'] ?? ''), (string) ($_POST['judul'] ?? ''),
                (string) ($_POST['penulis'] ?? ''), $tahun];
            if ($aksi === 'ubah') {
                if (!$id || !$repo->cari($id)) {
                    throw new InvalidArgumentException('Buku tidak ditemukan.');
                }
                $repo->ubah($id, ...$data);
                $_SESSION['pesan'] = 'Buku berhasil diperbarui.';
            } else {
                $repo->tambah(...$data);
                $_SESSION['pesan'] = 'Buku berhasil ditambahkan.';
            }
        } else {
            throw new InvalidArgumentException('Aksi tidak dikenal.');
        }
        header('Location: /', true, 303);
        exit;
    }
} catch (InvalidArgumentException $ex) {
    $error = $ex->getMessage();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = $ex->getCode() === '23000'
        ? 'Kode buku sudah dipakai atau buku memiliki riwayat peminjaman.'
        : 'Operasi database gagal. Periksa MySQL, database.sql, dan konfigurasi lokal.';
}
if (isset($repo)) {
    try {
        $daftar = $repo->semua();
        if (isset($_GET['edit'])) {
            $idEdit = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
            $edit = $idEdit ? $repo->cari($idEdit) : null;
        }
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'Daftar buku belum dapat dimuat.';
    }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Perpustakaan Sekolah | PBO 11</title><link rel="stylesheet" href="style.css"></head>
<body><header><div class="wrap"><small>PRAKTIKUM PBO / PERTEMUAN 11</small><h1>Perpustakaan Sekolah</h1><p>Pengelolaan koleksi buku dengan PHP &amp; MySQL (PDO)</p></div></header>
<main class="wrap"><div class="intro"><div><h2>Koleksi buku</h2><p>Indah Awaliya · 24.24.031317 · PTI UMPR</p></div><div class="count"><strong><?= count($daftar) ?></strong> buku terdaftar</div></div>
<?php if ($pesan): ?><div class="notice" role="status"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
<section class="panel"><h3><?= $edit ? 'Edit buku' : 'Tambah buku' ?></h3>
<form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
<label>Kode buku<input required name="kode" maxlength="30" placeholder="BK004" value="<?= e($edit['kode'] ?? '') ?>"></label>
<label>Judul buku<input required name="judul" maxlength="200" placeholder="Judul buku" value="<?= e($edit['judul'] ?? '') ?>"></label>
<label>Penulis<input required name="penulis" maxlength="120" placeholder="Nama penulis" value="<?= e($edit['penulis'] ?? '') ?>"></label>
<label>Tahun terbit<input required type="number" name="tahun" min="1" max="<?= date('Y') ?>" placeholder="2026" value="<?= e($edit['tahun'] ?? '') ?>"></label>
<div class="actions"><button><?= $edit ? 'Simpan perubahan' : '+ Tambah buku' ?></button><?php if ($edit): ?><a class="secondary" href="/">Batal</a><?php endif; ?></div></form></section>
<section class="panel"><h3>Daftar buku</h3><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($daftar as $b): ?><tr><td><?= e($b['kode']) ?></td><td><strong><?= e($b['judul']) ?></strong></td><td><?= e($b['penulis']) ?></td><td><?= e($b['tahun']) ?></td><td><span class="status"><?= $b['tersedia'] ? 'Tersedia' : 'Dipinjam' ?></span></td><td><div class="actions"><a class="secondary" href="/?edit=<?= e($b['id']) ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus buku ini?')"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= e($b['id']) ?>"><button class="danger" <?= $b['tersedia'] ? '' : 'disabled' ?>>Hapus</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$daftar): ?><tr><td colspan="6">Belum ada data buku yang dapat ditampilkan.</td></tr><?php endif; ?></tbody></table></div></section>
<footer>PHP 8 · PDO Prepared Statements · MySQL · Proyek lokal pembelajaran, bukan layanan produksi.</footer></main></body></html>
