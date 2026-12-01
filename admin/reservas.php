<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_admin_login();
require __DIR__ . '/../config/database.php';

const ESTADOS_VALIDOS = ['pendiente', 'confirmada', 'cancelada', 'completada'];

$feedback = '';
$feedbackType = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!admin_csrf_valid($token)) {
        $feedback = 'Tu sesión expiró, intenta de nuevo.';
        $feedbackType = 'is-error';
    } else {
        $reservationId = (int) ($_POST['reservation_id'] ?? 0);
        $newStatus = (string) ($_POST['new_status'] ?? '');

        if ($reservationId > 0 && in_array($newStatus, ESTADOS_VALIDOS, true)) {
            $update = database()->prepare('UPDATE reservas SET estado = :estado WHERE id = :id');
            $update->execute(['estado' => $newStatus, 'id' => $reservationId]);
            $feedback = 'Reserva actualizada.';
            $feedbackType = 'is-success';
        } else {
            $feedback = 'No fue posible actualizar la reserva.';
            $feedbackType = 'is-error';
        }
    }
}

$statusFilter = (string) ($_GET['estado'] ?? '');
if (!in_array($statusFilter, ESTADOS_VALIDOS, true)) {
    $statusFilter = '';
}
$dateFilter = (string) ($_GET['fecha'] ?? '');
$dateFilterValid = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFilter);
if (!$dateFilterValid || $dateFilterValid->format('Y-m-d') !== $dateFilter) {
    $dateFilter = '';
}

$conditions = [];
$params = [];
if ($statusFilter !== '') {
    $conditions[] = 'r.estado = :estado';
    $params['estado'] = $statusFilter;
}
if ($dateFilter !== '') {
    $conditions[] = 'r.fecha = :fecha';
    $params['fecha'] = $dateFilter;
}
$where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';

$query = database()->prepare(
    "SELECT r.id, r.cliente_nombre, r.cliente_whatsapp, r.fecha, r.hora, r.notas, r.estado, r.creado_en, s.nombre AS servicio_nombre, s.precio
     FROM reservas r
     JOIN servicios s ON s.id = r.servicio_id
     $where
     ORDER BY r.fecha ASC, r.hora ASC"
);
$query->execute($params);
$reservations = $query->fetchAll();

$countsStatement = database()->query(
    "SELECT estado, COUNT(*) AS total FROM reservas GROUP BY estado"
);
$counts = array_fill_keys(ESTADOS_VALIDOS, 0);
foreach ($countsStatement->fetchAll() as $row) {
    $counts[$row['estado']] = (int) $row['total'];
}

$csrfToken = admin_csrf_token();

$statusLabels = [
    'pendiente' => 'Pendiente',
    'confirmada' => 'Confirmada',
    'cancelada' => 'Cancelada',
    'completada' => 'Completada',
];
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Reservas | Panel Crystal Studio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
  <header class="admin-header">
    <p class="eyebrow">Crystal Studio</p>
    <h1>Reservas</h1>
    <a class="admin-logout" href="logout.php">Cerrar sesión</a>
  </header>

  <section class="admin-summary">
    <?php foreach ($statusLabels as $key => $label): ?>
      <div class="admin-summary-card admin-summary-card--<?= $key ?>">
        <strong><?= $counts[$key] ?></strong>
        <span><?= $label ?></span>
      </div>
    <?php endforeach; ?>
  </section>

  <?php if ($feedback): ?><p class="admin-alert <?= $feedbackType ?>"><?= htmlspecialchars($feedback) ?></p><?php endif; ?>

  <form method="get" class="admin-filters">
    <label>Estado
      <select name="estado">
        <option value="">Todos</option>
        <?php foreach ($statusLabels as $key => $label): ?>
          <option value="<?= $key ?>" <?= $statusFilter === $key ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Fecha
      <input type="date" name="fecha" value="<?= htmlspecialchars($dateFilter) ?>">
    </label>
    <button class="button admin-button--ghost" type="submit">Filtrar</button>
    <?php if ($statusFilter !== '' || $dateFilter !== ''): ?><a class="text-link" href="reservas.php">Quitar filtros</a><?php endif; ?>
  </form>

  <section class="admin-table-wrap">
    <?php if (!$reservations): ?>
      <p class="admin-empty">No hay reservas que coincidan con este filtro.</p>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>Cliente</th>
            <th>WhatsApp</th>
            <th>Servicio</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Notas</th>
            <th>Estado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reservations as $reservation): ?>
            <tr>
              <td><?= htmlspecialchars($reservation['cliente_nombre']) ?></td>
              <td><a class="text-link" href="https://wa.me/<?= rawurlencode(preg_replace('/\D/', '', $reservation['cliente_whatsapp'])) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($reservation['cliente_whatsapp']) ?></a></td>
              <td><?= htmlspecialchars($reservation['servicio_nombre']) ?></td>
              <td><?= htmlspecialchars($reservation['fecha']) ?></td>
              <td><?= htmlspecialchars(substr($reservation['hora'], 0, 5)) ?></td>
              <td class="admin-notes"><?= $reservation['notas'] ? htmlspecialchars($reservation['notas']) : '—' ?></td>
              <td><span class="admin-badge admin-badge--<?= $reservation['estado'] ?>"><?= $statusLabels[$reservation['estado']] ?></span></td>
              <td>
                <form method="post" class="admin-status-form">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                  <input type="hidden" name="reservation_id" value="<?= (int) $reservation['id'] ?>">
                  <select name="new_status">
                    <?php foreach ($statusLabels as $key => $label): ?>
                      <option value="<?= $key ?>" <?= $reservation['estado'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="admin-button--small" type="submit">Guardar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</body>
</html>
