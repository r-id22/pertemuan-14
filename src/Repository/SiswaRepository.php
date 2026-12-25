<?php

declare(strict_types=1);

namespace Pbo\Pertemuan14\Repository;

class SiswaRepository
{
    /** @var array<string, array{nim: string, nama: string, kelas: string}> */
    private array $data = [
        '24.24.032255' => [
            'nim' => '24.24.032255',
            'nama' => 'Rahmansyah',
            'kelas' => 'B/Online',
        ],
    ];

    /** @return array<string, array{nim: string, nama: string, kelas: string}> */
    public function semua(): array
    {
        return $this->data;
    }

    /** @return array{nim: string, nama: string, kelas: string}|null */
    public function cariByNim(string $nim): ?array
    {
        return $this->data[$nim] ?? null;
    }

    public function simpan(string $nim, string $nama, string $kelas): void
    {
        $this->data[$nim] = [
            'nim' => $nim,
            'nama' => $nama,
            'kelas' => $kelas,
        ];
    }
}
