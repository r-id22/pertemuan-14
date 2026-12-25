<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Factory;

use InvalidArgumentException;
use Pbo\Pertemuan14\Contracts\Notifikasi;

class NotifikasiFactory
{
    public static function buat(string $jenis): Notifikasi
    {
        return match ($jenis) {
            'email' => new EmailNotifikasi(),
            'wa' => new WhatsAppNotifikasi(),
            'sms' => new SmsNotifikasi(),
            default => throw new InvalidArgumentException("Jenis {$jenis} tidak dikenal"),
        };
    }
}
