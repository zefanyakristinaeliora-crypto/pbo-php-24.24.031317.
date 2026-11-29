<?php

declare(strict_types=1);

interface DapatDipinjam
{
    public function pinjam(): void;

    public function kembalikan(): void;
}
