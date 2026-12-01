<?php
require __DIR__ . '/includes/data.php';
require __DIR__ . '/config/app.php';
require __DIR__ . '/includes/security.php';
require __DIR__ . '/includes/csrf.php';

configure_session_cookie();
session_start();
$bookingCsrfToken = csrf_token('booking_csrf');

$selectedService = (string) ($_GET['servicio'] ?? '');
$serviceNames = array_column($services, 'name');
if (!in_array($selectedService, $serviceNames, true)) {
    $selectedService = '';
}
page_header('Reservar cita', 'reserva');
?>
<main class="container page-content">
  <section class="reservation reservation--page">
    <div>
      <p class="eyebrow">Agenda abierta</p>
      <h1>Reserva tu cita</h1>
      <p>Elige un servicio y compártenos tus datos. Te llevaremos a WhatsApp con tu solicitud preparada.</p>
    </div>
    <form id="booking-form" class="booking-form" novalidate data-whatsapp-number="<?= htmlspecialchars(WHATSAPP_BUSINESS_NUMBER, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($bookingCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <label>Nombre completo<input required name="name" autocomplete="name" placeholder="Tu nombre"></label>
      <label>WhatsApp<input required name="phone" inputmode="tel" autocomplete="tel" placeholder="+503 0000 0000"></label>
      <label>Servicio<select required name="service"><option value="">Selecciona una opción</option><?php foreach ($services as $service): ?><option value="<?= htmlspecialchars($service['name']) ?>" <?= $selectedService === $service['name'] ? 'selected' : '' ?>><?= htmlspecialchars($service['name']) ?></option><?php endforeach; ?></select></label>
      <div class="availability-picker">
        <div class="availability-heading"><span>Disponibilidad</span><strong>Elige fecha y hora</strong></div>
        <div class="availability-fields">
          <label>Fecha preferida<input required name="date" type="date" min="<?= date('Y-m-d') ?>"></label>
          <label>Hora preferida<input required name="time" type="time"></label>
        </div>
        <p class="availability-help" id="availability-help" aria-live="polite">Selecciona una fecha en el calendario para ver los horarios disponibles.</p>
        <div class="time-slots" id="time-slots" aria-label="Horarios disponibles"></div>
      </div>
      <label>Notas <textarea name="notes" rows="3" placeholder="Cuéntanos el estilo que te gustaría"></textarea></label>
      <p class="form-message" id="booking-message" role="status" aria-live="polite"></p>
      <button class="button" type="submit">Solicitar reserva</button>
    </form>
  </section>
</main>
<script src="assets/js/reservas.js"></script>
<?php page_footer(); ?>
