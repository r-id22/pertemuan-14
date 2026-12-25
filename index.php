<?php

declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'Pbo\\Pertemuan14\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

use Pbo\Pertemuan14\Config\Konfigurasi;
use Pbo\Pertemuan14\Factory\NotifikasiFactory;
use Pbo\Pertemuan14\Repository\SiswaRepository;
use Pbo\Pertemuan14\Strategy\Berbobot;
use Pbo\Pertemuan14\Strategy\Rapor;
use Pbo\Pertemuan14\Strategy\RataRata;

// 1. Singleton
$config = Konfigurasi::getInstance();
echo 'App: ' . $config->get('app') . PHP_EOL;

// 2. Factory
$wa = NotifikasiFactory::buat('wa');
echo $wa->kirim('Jadwal UAS sudah terbit') . PHP_EOL;

$email = NotifikasiFactory::buat('email');
echo $email->kirim('Rekap nilai siap diunduh') . PHP_EOL;

// 3. Strategy
$raporRata = new Rapor(new RataRata());
echo 'Nilai Rata-Rata [80, 90, 100]: ' . $raporRata->nilaiAkhir([80, 90, 100]) . PHP_EOL;

$raporBobot = new Rapor(new Berbobot());
echo 'Nilai Berbobot (80, 70, 90): ' . $raporBobot->nilaiAkhir([
    'tugas' => 80,
    'uts' => 70,
    'uas' => 90,
]) . PHP_EOL;

// 4. Repository
$repo = new SiswaRepository();
$siswa = $repo->cariByNim('24.24.032255');
echo 'Siswa: ' . ($siswa['nama'] ?? '-') . ' (' . ($siswa['nim'] ?? '-') . ')' . PHP_EOL;
