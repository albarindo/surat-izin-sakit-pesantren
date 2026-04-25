<?php

declare(strict_types=1);

namespace AlBarokah\SuratIzin;

/**
 * Autoloader sederhana mengikuti aturan PSR-4 untuk namespace
 * AlBarokah\SuratIzin yang dipetakan ke direktori src/.
 */
final class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'AlBarokah\\SuratIzin\\';
            if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}
