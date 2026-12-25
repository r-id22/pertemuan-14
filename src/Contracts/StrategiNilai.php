<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Contracts;

interface StrategiNilai
{
    /** @param array<string|int, float|int> $n */
    public function hitung(array $n): float;
}
