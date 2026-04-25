# Aplikasi Surat Izin Sakit Otomatis

Aplikasi sederhana berbasis **PHP CLI** dengan paradigma **OOP** untuk membantu
pengurus **Pondok Pesantren Al-Barokah** membuat surat izin sakit santri secara
otomatis dengan format yang konsisten.

Aplikasi ini dibuat sesuai PRD (Product Requirement Document) untuk tugas mata
kuliah pemrograman semester 2, dengan fokus pada penerapan konsep:

- Class & Object
- Inheritance
- Encapsulation
- Constructor
- Abstraction (abstract class)

## Struktur Project

```
surat-izin-sakit-pesantren/
├── bin/
│   └── app.php             # Entry point aplikasi CLI
├── src/
│   ├── Autoloader.php      # PSR-4 autoloader sederhana
│   ├── User.php            # Class User (login admin)
│   ├── Santri.php          # Class Santri (data santri)
│   ├── Surat.php           # Abstract class Surat (kelas dasar)
│   ├── SuratIzinSakit.php  # Turunan Surat untuk izin sakit
│   └── Application.php     # Controller utama CLI
├── data/                   # Tempat surat hasil generate (txt)
└── README.md
```

## Diagram Class (Sederhana)

```
        ┌──────────┐
        │  Surat   │  (abstract)
        ├──────────┤
        │ santri   │
        │ tanggal  │
        │ tujuan   │
        ├──────────┤
        │ generate()  ← abstract
        └────▲─────┘
             │ extends
        ┌────┴──────────┐
        │ SuratIzinSakit│
        ├───────────────┤
        │ namaPenyakit  │
        │ lamaIzin      │
        ├───────────────┤
        │ generate()    │
        └───────────────┘

   ┌──────┐         ┌────────┐
   │ User │         │ Santri │
   └──────┘         └────────┘
```

`SuratIzinSakit` memakai (komposisi) objek `Santri`, dan merupakan turunan
(inheritance) dari `Surat`. `User` digunakan untuk login admin.

## Cara Menjalankan

Pastikan PHP CLI sudah terpasang (PHP 8.1+ disarankan).

```bash
php bin/app.php
```

### Akun Admin Default

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

Kredensial bisa di-override lewat environment variable agar tidak hardcoded:

```bash
ADMIN_USERNAME=pengurus ADMIN_PASSWORD=rahasia php bin/app.php
```

## Alur Penggunaan

1. Jalankan aplikasi → tampil header & form login.
2. Login pakai username & password admin.
3. Pilih menu **1. Buat Surat Izin Sakit**.
4. Isi data santri: Nama, NIS, Kelas, Kamar.
5. Isi data surat: Penyakit, Lama Izin (hari), Tanggal, Tujuan.
6. Surat otomatis ditampilkan di terminal.
7. Pilih `y` untuk menyimpan surat ke file `.txt` di folder `data/`.

## Contoh Output Surat

```
============================================================
                       SURAT IZIN SAKIT
              PONDOK PESANTREN AL-BAROKAH
============================================================

Kepada Yth.
Wali Kelas 2 Aliyah
di tempat

Yang bertanda tangan di bawah ini, pengurus Pondok
Pesantren Al-Barokah, mengizinkan santri berikut:

  Nama        : Ahmad
  NIS         : 2024001
  Kelas       : 2 Aliyah
  Kamar       : 5

Untuk tidak mengikuti kegiatan pesantren karena sakit:

  Penyakit    : Demam
  Lama Izin   : 3 hari

Demikian surat izin ini dibuat agar dapat dipergunakan
sebagaimana mestinya.

                              Tanggal: 10 Mei 2026


                              Pengurus,



                              (..........................)
============================================================
```

## Rencana Pengembangan

Sesuai bagian 9 PRD, ke depan aplikasi dapat dikembangkan dengan:

- Jenis surat lain: surat izin biasa, surat keterangan, surat panggilan wali.
- Penyimpanan database (MySQL / SQLite) menggantikan file teks.
- Multi-user dengan role (admin, pengurus, ustadz).
- Export ke PDF.
