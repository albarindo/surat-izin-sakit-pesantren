<?php

declare(strict_types=1);

namespace AlBarokah\SuratIzin;

/**
 * Class Santri
 *
 * Menyimpan data identitas santri yang akan diberikan surat izin.
 * Mendemonstrasikan encapsulation dengan properti private + getter.
 */
class Santri
{
    private string $nama;
    private string $nis;
    private string $kelas;
    private string $kamar;

    public function __construct(string $nama, string $nis, string $kelas, string $kamar)
    {
        $this->nama = $nama;
        $this->nis = $nis;
        $this->kelas = $kelas;
        $this->kamar = $kamar;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNis(): string
    {
        return $this->nis;
    }

    public function getKelas(): string
    {
        return $this->kelas;
    }

    public function getKamar(): string
    {
        return $this->kamar;
    }
}
