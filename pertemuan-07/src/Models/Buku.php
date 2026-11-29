<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Buku
{
    use Timestampable;

    private bool $tersedia = true;

    public function __construct(
        public readonly string $judul,
        public readonly string $penulis
    ) {
        $this->initTimestamp();
    }

    public function isTersedia(): bool
    {
        return $this->tersedia;
    }

    public function pinjam(): bool
    {
        if (!$this->tersedia) {
            return false;
        }

        $this->tersedia = false;
        $this->touch();

        return true;
    }
}
