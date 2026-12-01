<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../config/admin.php';
require_once __DIR__ . '/../../includes/security.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => is_https(),
    ]);
    session_start();
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin_login(): void
{
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }

    // Cierra la sesión sola después de 2 horas de inactividad.
    $timeout = 7200;
    if (!empty($_SESSION['admin_last_activity']) && (time() - $_SESSION['admin_last_activity']) > $timeout) {
        admin_logout();
        header('Location: login.php?expirada=1');
        exit;
    }
    $_SESSION['admin_last_activity'] = time();
}

function admin_attempt_login(string $username, string $password): bool
{
    $validUser = hash_equals(ADMIN_USERNAME, $username);
    $validPassword = password_verify($password, ADMIN_PASSWORD_HASH);

    if ($validUser && $validPassword) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_last_activity'] = time();
        unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_attempts_first']);
        return true;
    }

    return false;
}

function admin_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function admin_csrf_valid(string $token): bool
{
    return !empty($_SESSION['admin_csrf']) && hash_equals($_SESSION['admin_csrf'], $token);
}

// Límite simple de intentos: 5 intentos fallidos -> espera 60 segundos.
function admin_login_rate_limited(): bool
{
    $attempts = (int) ($_SESSION['admin_login_attempts'] ?? 0);
    $first = (int) ($_SESSION['admin_login_attempts_first'] ?? 0);

    if ($attempts >= 5 && (time() - $first) < 60) {
        return true;
    }

    if ($attempts >= 5) {
        unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_attempts_first']);
    }

    return false;
}

function admin_register_failed_attempt(): void
{
    if (empty($_SESSION['admin_login_attempts'])) {
        $_SESSION['admin_login_attempts'] = 0;
        $_SESSION['admin_login_attempts_first'] = time();
    }
    $_SESSION['admin_login_attempts']++;
}
