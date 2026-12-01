<?php
declare(strict_types=1);

// Valores por defecto SOLO para desarrollo local (XAMPP/MAMP/etc).
// En producción, configura las credenciales reales de una de estas dos formas
// (nunca las escribas aquí ni las subas al repositorio):
//
//  1) Variables de entorno del hosting (recomendado si tu panel lo permite):
//     DB_HOST, DB_NAME, DB_USER, DB_PASSWORD
//
//  2) Un archivo config/database.local.php (NO incluido en el repositorio,
//     protegido por config/.htaccess) que devuelva un array con tus datos.
//     Copia config/database.local.example.php como plantilla.
const DB_HOST_DEFAULT = '127.0.0.1';
const DB_NAME_DEFAULT = 'crystal-studio';
const DB_USER_DEFAULT = 'root';
const DB_PASSWORD_DEFAULT = '';

function database(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $overrides = [];
    $overridePath = __DIR__ . '/database.local.php';
    if (is_file($overridePath)) {
        $overrides = require $overridePath;
    }

    $host = $overrides['host'] ?? (getenv('DB_HOST') ?: DB_HOST_DEFAULT);
    $name = $overrides['name'] ?? (getenv('DB_NAME') ?: DB_NAME_DEFAULT);
    $user = $overrides['user'] ?? (getenv('DB_USER') ?: DB_USER_DEFAULT);
    $password = $overrides['password'] ?? (getenv('DB_PASSWORD') ?: DB_PASSWORD_DEFAULT);
    $port = (int) ($overrides['port'] ?? (getenv('DB_PORT') ?: 3306));

    $connection = new PDO(
        'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=utf8mb4',
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $connection;
}
