<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Contracts;

interface Notifikasi
{
    public function kirim(string $pesan): string;
}
