(() => {
  const form = document.querySelector('#booking-form');
  if (!form) return;

  const messageElement = document.querySelector('#booking-message');
  const submitButton = form.querySelector('button[type="submit"]');
  const dateInput = form.elements.date;
  const timeInput = form.elements.time;
  const timeSlots = document.querySelector('#time-slots');
  const availabilityHelp = document.querySelector('#availability-help');
  const whatsappNumber = form.dataset.whatsappNumber.replace(/\D/g, '');

  const setMessage = (message, type = '') => {
    messageElement.textContent = message;
    messageElement.className = `form-message ${type}`.trim();
  };

  const loadAvailability = async () => {
    if (!dateInput.value) return;
    timeInput.value = '';
    timeSlots.innerHTML = '';
    availabilityHelp.textContent = 'Consultando horarios disponibles...';
    try {
      const response = await fetch(`disponibilidad.php?date=${encodeURIComponent(dateInput.value)}`, { headers: { Accept: 'application/json' } });
      const availability = await response.json();
      if (!response.ok) throw new Error(availability.error || 'No fue posible consultar la disponibilidad.');
      const availableSlots = availability.slots.filter((slot) => !availability.booked.includes(slot));
      if (!availableSlots.length) {
        availabilityHelp.textContent = 'No hay horarios disponibles para esta fecha. Elige otro día.';
        return;
      }
      availabilityHelp.textContent = 'Selecciona uno de los horarios disponibles o escribe una hora.';
      availableSlots.forEach((slot) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'time-slot';
        button.textContent = slot;
        button.addEventListener('click', () => {
          timeInput.value = slot;
          timeSlots.querySelectorAll('.time-slot').forEach((item) => item.classList.toggle('is-selected', item === button));
        });
        timeSlots.append(button);
      });
    } catch (error) {
      availabilityHelp.textContent = error.message;
    }
  };

  dateInput.addEventListener('change', loadAvailability);
  timeInput.addEventListener('change', () => {
    timeSlots.querySelectorAll('.time-slot').forEach((item) => item.classList.toggle('is-selected', item.textContent === timeInput.value));
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    setMessage('');
    if (!form.checkValidity()) {
      form.reportValidity();
      setMessage('Selecciona una fecha, un horario y completa los campos obligatorios.', 'is-error');
      return;
    }
    if (!whatsappNumber || whatsappNumber === '50300000000') {
      setMessage('El número de WhatsApp del salón aún no ha sido configurado.', 'is-error');
      return;
    }
    const data = new FormData(form);
    submitButton.disabled = true;
    submitButton.textContent = 'Guardando reserva...';
    setMessage('Guardando tu reserva...', 'is-success');
    try {
      const response = await fetch('guardar_reserva.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(Object.fromEntries(data)),
      });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.error || 'No fue posible guardar la reserva.');
      const reservationMessage = ['Hola, quiero solicitar una reserva:', '', `👤 Nombre: ${data.get('name').trim()}`, `📞 Teléfono: ${data.get('phone').trim()}`, `💇 Servicio: ${data.get('service')}`, `📅 Fecha: ${data.get('date')}`, `🕐 Hora: ${data.get('time')}`, `📝 Comentarios: ${(data.get('notes') || '').trim() || 'Sin comentarios'}`].join('\n');
      const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(reservationMessage)}`;
      submitButton.textContent = 'Abriendo WhatsApp...';
      setMessage('Reserva guardada. Abriendo WhatsApp...', 'is-success');
      window.location.assign(whatsappUrl);
    } catch (error) {
      setMessage(error.message, 'is-error');
      submitButton.disabled = false;
      submitButton.textContent = 'Solicitar reserva';
    }
  });
})();
