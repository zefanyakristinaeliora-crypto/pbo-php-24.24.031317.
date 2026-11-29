<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    public function pinjam(Buku $buku, Anggota $anggota): string
    {
        if (!$buku->pinjam()) {
            return "Ditolak: {$buku->judul} sedang dipinjam.";
        }

        $anggota->touch();

        return "Berhasil: {$anggota->nama} meminjam {$buku->judul}.";
    }
}
