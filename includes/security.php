<?php
declare(strict_types=1);

/**
 * Detecta si la petición actual llega por HTTPS, incluso detrás de un
 * proxy/balanceador que use la cabecera X-Forwarded-Proto (común en hosting compartido).
 */
function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (($_SERVER['SERVER_PORT'] ?? '') === '443') {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])
        && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return false;
}

/**
 * Configura cookies de sesión seguras (HttpOnly, SameSite y Secure cuando hay HTTPS).
 * Debe llamarse ANTES de session_start().
 */
function configure_session_cookie(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => is_https(),
    ]);
}
