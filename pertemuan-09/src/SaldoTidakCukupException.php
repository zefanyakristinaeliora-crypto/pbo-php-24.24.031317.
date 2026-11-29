<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class SaldoTidakCukupException extends RuntimeException
{
    public function __construct(float $saldo, float $diminta)
    {
        parent::__construct("Saldo Rp{$saldo} tidak cukup untuk Rp{$diminta}.");
    }
}
