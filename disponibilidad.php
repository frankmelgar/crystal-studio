<?php
declare(strict_types=1);

require __DIR__ . '/config/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/config/database.php';
require __DIR__ . '/config/schedule.php';

$date = (string) ($_GET['date'] ?? '');
$dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
    http_response_code(422);
    echo json_encode(['error' => 'Fecha no válida.']);
    exit;
}

$slots = BUSINESS_SCHEDULE[(int) $dateObject->format('N')] ?? [];

try {
    $statement = database()->prepare(
        "SELECT TIME_FORMAT(hora, '%H:%i') FROM reservas WHERE fecha = :fecha AND estado IN ('pendiente', 'confirmada')"
    );
    $statement->execute(['fecha' => $date]);
    $booked = $statement->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode(['date' => $date, 'slots' => $slots, 'booked' => $booked], JSON_UNESCAPED_UNICODE);
} catch (PDOException $exception) {
    error_log('Crystal Studio: error al consultar disponibilidad: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'No fue posible consultar la disponibilidad.']);
}
