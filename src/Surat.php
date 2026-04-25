<?php

declare(strict_types=1);

namespace AlBarokah\SuratIzin;

/**
 * Class Surat
 *
 * Kelas dasar (abstract) untuk semua jenis surat di pesantren.
 * Menyimpan atribut umum yang dimiliki setiap surat: santri penerima,
 * tanggal surat, dan tujuan surat. Subclass wajib mengimplementasikan
 * generate() untuk menghasilkan teks surat sesuai jenisnya.
 */
abstract class Surat
{
    protected Santri $santri;
    protected string $tanggalSurat;
    protected string $tujuanSurat;

    public function __construct(Santri $santri, string $tanggalSurat, string $tujuanSurat)
    {
        $this->santri = $santri;
        $this->tanggalSurat = $tanggalSurat;
        $this->tujuanSurat = $tujuanSurat;
    }

    public function getSantri(): Santri
    {
        return $this->santri;
    }

    public function getTanggalSurat(): string
    {
        return $this->tanggalSurat;
    }

    public function getTujuanSurat(): string
    {
        return $this->tujuanSurat;
    }

    /**
     * Setiap turunan Surat wajib mengimplementasikan cara membuat
     * teks surat lengkap dari data yang dimiliki.
     */
    abstract public function generate(): string;
}
