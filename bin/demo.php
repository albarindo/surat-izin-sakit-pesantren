<?php

declare(strict_types=1);

/**
 * Skrip demo untuk men-generate contoh surat tanpa interaksi CLI.
 * Berguna untuk uji cepat bahwa class-class OOP berjalan baik.
 *
 * Jalankan:
 *   php bin/demo.php
 */

require __DIR__ . '/../src/Autoloader.php';

use AlBarokah\SuratIzin\Autoloader;
use AlBarokah\SuratIzin\Santri;
use AlBarokah\SuratIzin\SuratIzinSakit;

Autoloader::register();

$santri = new Santri(
    nama: 'Ahmad',
    nis: '2024001',
    kelas: '2 Aliyah',
    kamar: '5'
);

$surat = new SuratIzinSakit(
    santri: $santri,
    namaPenyakit: 'Demam',
    lamaIzin: 3,
    tanggalSurat: '10 Mei 2026',
    tujuanSurat: 'Wali Kelas 2 Aliyah'
);

echo $surat->generate() . PHP_EOL;
