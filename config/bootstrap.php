<?php
declare(strict_types=1);

// Cambia a 'development' solo en tu máquina local si necesitas ver errores
// PHP detallados en pantalla. En producción DEBE quedar en 'production': los
// errores se seguirán registrando en el log de PHP, pero no se mostrarán al
// visitante (evita filtrar rutas del servidor, consultas SQL, etc.).
const APP_ENV = 'production';

date_default_timezone_set('America/El_Salvador');

error_reporting(E_ALL);
ini_set('log_errors', '1');

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
}
