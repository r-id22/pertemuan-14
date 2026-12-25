<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Factory;

use Pbo\Pertemuan14\Contracts\Notifikasi;

class EmailNotifikasi implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[Email] {$pesan}";
    }
}
