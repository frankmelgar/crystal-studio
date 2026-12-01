<?php
declare(strict_types=1);

// Los datos de acceso se configuran fuera del repositorio.
$adminConfigPath = __DIR__ . '/admin.local.php';
$adminConfig = is_file($adminConfigPath) ? require $adminConfigPath : [];

define('ADMIN_USERNAME', (string) (getenv('CRYSTAL_ADMIN_USERNAME') ?: ($adminConfig['username'] ?? 'admin')));
define('ADMIN_PASSWORD_HASH', (string) (getenv('CRYSTAL_ADMIN_PASSWORD_HASH') ?: ($adminConfig['password_hash'] ?? '')));
