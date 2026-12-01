<?php
declare(strict_types=1);

// PLANTILLA. Copia este archivo como "database.local.php" (mismo directorio)
// en tu servidor de producción y rellena tus credenciales reales.
//
// config/database.local.php NUNCA debe subirse a git (ver .gitignore) y ya
// está bloqueado a peticiones web directas por config/.htaccess.
//
// Si tu hosting permite configurar variables de entorno (DB_HOST, DB_NAME,
// DB_USER, DB_PASSWORD) puedes usar eso en su lugar y no necesitas este archivo.

return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'nombre_de_tu_base_de_datos',
    'user' => 'tu_usuario_mysql',
    'password' => 'tu_contraseña_real_aqui',
];
