<?php
declare(strict_types=1);

// Uso: php scripts/generar-hash.php "tu-contraseña-real"
// Copia el resultado en password_hash dentro de config/admin.local.php (ignorado por Git).

if (($argc ?? 0) < 2) {
    fwrite(STDERR, "Uso: php scripts/generar-hash.php \"tu-contraseña-real\"\n");
    exit(1);
}

echo password_hash($argv[1], PASSWORD_DEFAULT) . PHP_EOL;
