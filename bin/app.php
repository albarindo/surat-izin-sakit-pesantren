<?php

declare(strict_types=1);

require __DIR__ . '/../src/Autoloader.php';

use AlBarokah\SuratIzin\Application;
use AlBarokah\SuratIzin\Autoloader;
use AlBarokah\SuratIzin\User;

Autoloader::register();

// Default admin. Bisa di-override lewat environment variable
// ADMIN_USERNAME / ADMIN_PASSWORD agar tidak hardcoded saat dipakai nyata.
$username = getenv('ADMIN_USERNAME') !== false ? (string) getenv('ADMIN_USERNAME') : 'admin';
$password = getenv('ADMIN_PASSWORD') !== false ? (string) getenv('ADMIN_PASSWORD') : 'admin123';

$admin = new User($username, $password, 'Pengurus Al-Barokah');
$app = new Application($admin);
$app->run();
