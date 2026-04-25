<?php

declare(strict_types=1);

namespace AlBarokah\SuratIzin;

/**
 * Class User
 *
 * Merepresentasikan pengguna (admin pengurus pesantren) yang dapat login
 * ke aplikasi. Properti dibuat private (encapsulation) dan diakses melalui
 * getter / method publik.
 */
class User
{
    private string $username;
    private string $password;
    private string $namaLengkap;

    public function __construct(string $username, string $password, string $namaLengkap = 'Admin Pesantren')
    {
        $this->username = $username;
        $this->password = $password;
        $this->namaLengkap = $namaLengkap;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getNamaLengkap(): string
    {
        return $this->namaLengkap;
    }

    /**
     * Validasi login sederhana berdasarkan username & password.
     */
    public function login(string $username, string $password): bool
    {
        return $this->username === $username && $this->password === $password;
    }
}
