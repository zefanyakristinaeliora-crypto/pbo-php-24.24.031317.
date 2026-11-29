<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class NilaiTidakValidException extends InvalidArgumentException
{
    public function __construct(int $nilai)
    {
        parent::__construct("Nilai $nilai tidak valid. Nilai harus 0-100.");
    }
}
