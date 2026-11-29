<?php

declare(strict_types=1);

class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return 'Email: ' . $pesan;
    }
}
