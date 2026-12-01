<?php
declare(strict_types=1);

/**
 * Helpers de CSRF genéricos para formularios públicos (no administrativos).
 * El panel de administración usa sus propias funciones equivalentes en
 * admin/includes/auth.php (admin_csrf_token / admin_csrf_valid), que no se
 * tocan aquí para no duplicar ni romper nada que ya funciona.
 */
function csrf_token(string $sessionKey): string
{
    if (empty($_SESSION[$sessionKey])) {
        $_SESSION[$sessionKey] = bin2hex(random_bytes(32));
    }
    return $_SESSION[$sessionKey];
}

function csrf_valid(string $sessionKey, string $token): bool
{
    return !empty($_SESSION[$sessionKey]) && hash_equals((string) $_SESSION[$sessionKey], $token);
}
