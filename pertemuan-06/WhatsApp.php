<?php

declare(strict_types=1);

class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return 'WhatsApp: ' . $pesan;
    }
}
