<?php

declare(strict_types=1);

namespace AlBarokah\SuratIzin;

/**
 * Class Application
 *
 * Controller utama aplikasi CLI. Mengatur alur: login, input data santri,
 * input data surat izin sakit, generate surat, dan menyimpan ke file.
 */
class Application
{
    private User $admin;
    private bool $loggedIn = false;

    /** @var resource */
    private $stdin;

    public function __construct(User $admin, $stdin = null)
    {
        $this->admin = $admin;
        $this->stdin = $stdin ?? STDIN;
    }

    public function run(): void
    {
        $this->printHeader();
        $this->doLogin();

        while (true) {
            $pilihan = $this->showMenu();
            switch ($pilihan) {
                case '1':
                    $this->buatSuratIzinSakit();
                    break;
                case '2':
                    $this->tentangAplikasi();
                    break;
                case '0':
                    echo "\nTerima kasih. Sampai jumpa!\n";
                    return;
                default:
                    echo "\nPilihan tidak dikenal. Silakan coba lagi.\n";
            }
        }
    }

    private function printHeader(): void
    {
        $garis = str_repeat('=', 60);
        echo "\n$garis\n";
        echo "  APLIKASI SURAT IZIN SAKIT OTOMATIS\n";
        echo "  Pondok Pesantren Al-Barokah\n";
        echo "$garis\n";
    }

    private function doLogin(): void
    {
        echo "\n[ LOGIN ADMIN ]\n";
        $maxPercobaan = 3;
        for ($i = 1; $i <= $maxPercobaan; $i++) {
            $username = $this->prompt('Username: ');
            $password = $this->prompt('Password: ');

            if ($this->admin->login($username, $password)) {
                $this->loggedIn = true;
                echo "\nLogin berhasil. Selamat datang, {$this->admin->getNamaLengkap()}!\n";
                return;
            }

            $sisa = $maxPercobaan - $i;
            if ($sisa > 0) {
                echo "Login gagal. Sisa percobaan: $sisa\n";
            }
        }

        echo "\nGagal login {$maxPercobaan}x. Aplikasi dihentikan.\n";
        exit(1);
    }

    private function showMenu(): string
    {
        echo "\n----------------- MENU -----------------\n";
        echo "  1. Buat Surat Izin Sakit\n";
        echo "  2. Tentang Aplikasi\n";
        echo "  0. Keluar\n";
        echo "----------------------------------------\n";
        return trim($this->prompt('Pilih menu: '));
    }

    private function buatSuratIzinSakit(): void
    {
        echo "\n[ INPUT DATA SANTRI ]\n";
        $nama = $this->promptRequired('Nama Santri      : ');
        $nis = $this->promptRequired('NIS              : ');
        $kelas = $this->promptRequired('Kelas            : ');
        $kamar = $this->promptRequired('Kamar            : ');
        $santri = new Santri($nama, $nis, $kelas, $kamar);

        echo "\n[ INPUT DATA SURAT IZIN SAKIT ]\n";
        $penyakit = $this->promptRequired('Nama Penyakit    : ');
        $lamaIzin = $this->promptInt('Lama Izin (hari) : ');
        $tanggal = $this->promptRequired('Tanggal Surat    : ');
        $tujuan = $this->promptRequired('Tujuan Surat     : ');

        $surat = new SuratIzinSakit($santri, $penyakit, $lamaIzin, $tanggal, $tujuan);

        echo "\n[ HASIL SURAT ]\n\n";
        $teks = $surat->generate();
        echo $teks . "\n";

        $simpan = strtolower(trim($this->prompt("\nSimpan surat ke file? (y/n): ")));
        if ($simpan === 'y' || $simpan === 'ya') {
            $path = $this->simpanKeFile($santri, $teks);
            echo "Surat berhasil disimpan ke: $path\n";
        }
    }

    private function simpanKeFile(Santri $santri, string $teks): string
    {
        $dir = dirname(__DIR__) . '/data';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $slug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($santri->getNama()));
        $slug = trim($slug, '_') ?: 'santri';
        $filename = sprintf('%s/surat_izin_sakit_%s_%s.txt', $dir, $slug, date('Ymd_His'));
        file_put_contents($filename, $teks . "\n");
        return $filename;
    }

    private function tentangAplikasi(): void
    {
        echo "\n[ TENTANG APLIKASI ]\n";
        echo "Aplikasi Surat Izin Sakit Otomatis\n";
        echo "Pondok Pesantren Al-Barokah\n";
        echo "Dibuat sederhana berbasis OOP (PHP CLI).\n";
        echo "Konsep yang diterapkan: Class & Object, Inheritance,\n";
        echo "Encapsulation, Constructor, Abstraction.\n";
    }

    private function prompt(string $label): string
    {
        echo $label;
        $line = fgets($this->stdin);
        if ($line === false) {
            return '';
        }
        return rtrim($line, "\r\n");
    }

    private function promptRequired(string $label): string
    {
        while (true) {
            $value = trim($this->prompt($label));
            if ($value !== '') {
                return $value;
            }
            echo "  -> Tidak boleh kosong. Silakan isi ulang.\n";
        }
    }

    private function promptInt(string $label): int
    {
        while (true) {
            $value = trim($this->prompt($label));
            if (ctype_digit($value) && (int) $value > 0) {
                return (int) $value;
            }
            echo "  -> Harus berupa angka bulat positif.\n";
        }
    }
}
