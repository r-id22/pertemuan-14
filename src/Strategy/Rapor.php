<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Strategy;

use Pbo\Pertemuan14\Contracts\StrategiNilai;

class Rapor
{
    public function __construct(
        private StrategiNilai $strategi
    ) {
    }

    /** @param array<string|int, float|int> $n */
    public function nilaiAkhir(array $n): float
    {
        return $this->strategi->hitung($n);
    }
}
