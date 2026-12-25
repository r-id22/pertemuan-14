<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Config;

class Konfigurasi
{
    private static ?Konfigurasi $instance = null;

    /** @var array<string, mixed> */
    private array $data = [
        'app' => 'Perpus Sekolah',
        'sekolah' => 'SDN 2 Ketapang',
        'tahun_ajaran' => '2026/2027',
    ];

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new \LogicException('Cannot unserialize a singleton.');
    }
}
