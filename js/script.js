// js/script.js
document.addEventListener('DOMContentLoaded', () => {
  // Envío de formulario de contacto via fetch
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msgEl = document.getElementById('formMessage');
      const formData = new FormData(form);
      try {
        msgEl.textContent = 'Enviando...';
        const resp = await fetch('php/interconexion.php', {
          method: 'POST',
          body: formData
        });
        const data = await resp.json();
        if (data.status === 'success') {
          msgEl.textContent = data.message;
          form.reset();
        } else {
          msgEl.textContent = data.message || 'Error desconocido';
        }
      } catch (err) {
        msgEl.textContent = 'Error al enviar. Revisa tu conexión.';
      }
    });
  }

  // Cargar productos
  const productosList = document.getElementById('productosList');
  if (productosList) {
    fetch('php/interconexion.php?action=obtener_productos')
      .then(r => r.json())
      .then(json => {
        if (!json || json.length === 0) productosList.innerHTML = '<p>No hay productos aún.</p>';
        else {
          productosList.innerHTML = json.map(p => `
            <article class="product">
              ${p.imagen ? `<img src="${p.imagen}" alt="${escapeHtml(p.nombre)}">` : ''}
              <h3>${escapeHtml(p.nombre)}</h3>
              <p>${escapeHtml(p.descripcion || '')}</p>
              <p><strong>$${parseFloat(p.precio).toFixed(2)}</strong></p>
            </article>
          `).join('');
        }
      })
      .catch(()=> productosList.innerHTML = '<p>Error cargando productos.</p>');
  }

  // Cargar servicios
  const serviciosList = document.getElementById('serviciosList');
  if (serviciosList) {
    fetch('php/interconexion.php?action=obtener_servicios')
      .then(r => r.json())
      .then(json => {
        if (!json || json.length === 0) serviciosList.innerHTML = '<p>No hay servicios aún.</p>';
        else {
          serviciosList.innerHTML = json.map(s => `
            <article class="service">
              <h3>${escapeHtml(s.titulo)}</h3>
              <p>${escapeHtml(s.descripcion || '')}</p>
              <p><small>Duración: ${escapeHtml(s.duracion || '-')}</small></p>
              <p><strong>$${parseFloat(s.precio).toFixed(2)}</strong></p>
            </article>
          `).join('');
        }
      })
      .catch(()=> serviciosList.innerHTML = '<p>Error cargando servicios.</p>');
  }
});

// pequeña función para escapar entradas al inyectar HTML
function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'","&#039;");
}
