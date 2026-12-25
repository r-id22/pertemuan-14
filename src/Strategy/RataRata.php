<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Strategy;

use Pbo\Pertemuan14\Contracts\StrategiNilai;

class RataRata implements StrategiNilai
{
    public function hitung(array $n): float
    {
        if ($n === []) {
            return 0.0;
        }

        return array_sum($n) / count($n);
    }
}
