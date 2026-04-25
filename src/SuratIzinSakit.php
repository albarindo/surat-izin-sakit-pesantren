<?php

declare(strict_types=1);

namespace AlBarokah\SuratIzin;

/**
 * Class SuratIzinSakit
 *
 * Turunan dari Surat khusus untuk surat izin sakit. Menambahkan atribut
 * nama penyakit dan lama izin (dalam hari), serta mengimplementasikan
 * generate() untuk menghasilkan format surat yang sudah ditentukan.
 */
class SuratIzinSakit extends Surat
{
    private string $namaPenyakit;
    private int $lamaIzin;

    public function __construct(
        Santri $santri,
        string $namaPenyakit,
        int $lamaIzin,
        string $tanggalSurat,
        string $tujuanSurat
    ) {
        parent::__construct($santri, $tanggalSurat, $tujuanSurat);
        $this->namaPenyakit = $namaPenyakit;
        $this->lamaIzin = $lamaIzin;
    }

    public function getNamaPenyakit(): string
    {
        return $this->namaPenyakit;
    }

    public function getLamaIzin(): int
    {
        return $this->lamaIzin;
    }

    public function generate(): string
    {
        $santri = $this->santri;
        $garis = str_repeat('=', 60);

        return <<<TEMPLATE
$garis
                       SURAT IZIN SAKIT
              PONDOK PESANTREN AL-BAROKAH
$garis

Kepada Yth.
{$this->tujuanSurat}
di tempat

Yang bertanda tangan di bawah ini, pengurus Pondok
Pesantren Al-Barokah, mengizinkan santri berikut:

  Nama        : {$santri->getNama()}
  NIS         : {$santri->getNis()}
  Kelas       : {$santri->getKelas()}
  Kamar       : {$santri->getKamar()}

Untuk tidak mengikuti kegiatan pesantren karena sakit:

  Penyakit    : {$this->namaPenyakit}
  Lama Izin   : {$this->lamaIzin} hari

Demikian surat izin ini dibuat agar dapat dipergunakan
sebagaimana mestinya.

                              Tanggal: {$this->tanggalSurat}


                              Pengurus,



                              (..........................)
$garis
TEMPLATE;
    }
}
