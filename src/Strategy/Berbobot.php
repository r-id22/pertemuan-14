<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Strategy;

use Pbo\Pertemuan14\Contracts\StrategiNilai;

class Berbobot implements StrategiNilai
{
    public function hitung(array $n): float
    {
        $tugas = (float) ($n['tugas'] ?? 0);
        $uts = (float) ($n['uts'] ?? 0);
        $uas = (float) ($n['uas'] ?? 0);

        return ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
    }
}
