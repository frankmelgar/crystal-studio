<?php
declare(strict_types=1);

require __DIR__ . '/config/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/config/database.php';
require __DIR__ . '/config/schedule.php';
require __DIR__ . '/includes/security.php';
require __DIR__ . '/includes/csrf.php';

configure_session_cookie();
session_start();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido.']);
    exit;
}

$input = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$csrfToken = (string) ($input['csrf_token'] ?? '');
if (!csrf_valid('booking_csrf', $csrfToken)) {
    http_response_code(403);
    echo json_encode(['error' => 'Tu sesión de formulario expiró. Recarga la página e inténtalo de nuevo.']);
    exit;
}

$name = trim((string) ($input['name'] ?? ''));
$phone = trim((string) ($input['phone'] ?? ''));
$serviceName = trim((string) ($input['service'] ?? ''));
$date = trim((string) ($input['date'] ?? ''));
$time = trim((string) ($input['time'] ?? ''));
$notes = trim((string) ($input['notes'] ?? ''));

if ($name === '' || $phone === '' || $serviceName === '' || $date === '' || $time === '') {
    http_response_code(422);
    echo json_encode(['error' => 'Completa todos los campos obligatorios.']);
    exit;
}

if (mb_strlen($name) > 120) {
    http_response_code(422);
    echo json_encode(['error' => 'El nombre es demasiado largo.']);
    exit;
}

if (!preg_match('/^[0-9+\-\s()]{6,30}$/', $phone)) {
    http_response_code(422);
    echo json_encode(['error' => 'Ingresa un número de WhatsApp válido.']);
    exit;
}

if (mb_strlen($notes) > 2000) {
    http_response_code(422);
    echo json_encode(['error' => 'Las notas son demasiado largas.']);
    exit;
}

$dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
$timeObject = DateTimeImmutable::createFromFormat('!H:i', $time);
if (!$dateObject || $dateObject->format('Y-m-d') !== $date
    || !$timeObject || $timeObject->format('H:i') !== $time
    || $dateObject < new DateTimeImmutable('today')) {
    http_response_code(422);
    echo json_encode(['error' => 'La fecha u hora seleccionada no es válida.']);
    exit;
}

$availableSlots = BUSINESS_SCHEDULE[(int) $dateObject->format('N')] ?? [];
if (!in_array($time, $availableSlots, true)) {
    http_response_code(422);
    echo json_encode(['error' => 'Selecciona uno de los horarios disponibles.']);
    exit;
}

$pdo = null;

try {
    $pdo = database();
    $pdo->beginTransaction();

    $serviceStatement = $pdo->prepare('SELECT id FROM servicios WHERE nombre = :nombre AND activo = 1 LIMIT 1');
    $serviceStatement->execute(['nombre' => $serviceName]);
    $serviceId = $serviceStatement->fetchColumn();

    if ($serviceId === false) {
        $pdo->rollBack();
        http_response_code(422);
        echo json_encode(['error' => 'El servicio seleccionado no está disponible.']);
        exit;
    }

    // SELECT ... FOR UPDATE dentro de una transacción: bloquea el hueco de
    // fecha+hora (hay índice sobre esas columnas) hasta que la transacción
    // termine, para que dos reservas simultáneas no puedan colar el mismo
    // horario entre el SELECT y el INSERT (evita condiciones de carrera).
    $alreadyBooked = $pdo->prepare(
        "SELECT id FROM reservas WHERE fecha = :fecha AND hora = :hora AND estado IN ('pendiente', 'confirmada') FOR UPDATE"
    );
    $alreadyBooked->execute(['fecha' => $date, 'hora' => $time]);

    if ($alreadyBooked->fetchColumn()) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode(['error' => 'Ese horario acaba de reservarse. Elige otro disponible.']);
        exit;
    }

    $insert = $pdo->prepare(
        'INSERT INTO reservas (servicio_id, cliente_nombre, cliente_whatsapp, fecha, hora, notas)
         VALUES (:servicio_id, :nombre, :whatsapp, :fecha, :hora, :notas)'
    );
    $insert->execute([
        'servicio_id' => $serviceId,
        'nombre' => $name,
        'whatsapp' => $phone,
        'fecha' => $date,
        'hora' => $time,
        'notas' => $notes !== '' ? $notes : null,
    ]);

    $reservationId = (int) $pdo->lastInsertId();
    $pdo->commit();

    echo json_encode(['success' => true, 'reservationId' => $reservationId]);
} catch (PDOException $exception) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Crystal Studio: error al guardar reserva: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'No fue posible guardar la reserva. Inténtalo de nuevo.']);
}
