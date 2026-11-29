<?php

declare(strict_types=1);

class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return 'SMS: ' . $pesan;
    }
}
