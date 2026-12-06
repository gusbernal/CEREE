<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

<script>
function actualizarReloj() {
  const ahora = new Date();
  const opcionesFecha = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  const fecha = ahora.toLocaleDateString('es-MX', opcionesFecha);
  const hora = ahora.toLocaleTimeString('es-MX');

  const reloj = document.getElementById('reloj-fecha');
  if (reloj) {
    reloj.innerHTML = `
      <div>${fecha}</div>
      <div>${hora}</div>
    `;
  }
}

setInterval(actualizarReloj, 1000);
actualizarReloj();

document.addEventListener('DOMContentLoaded', function () {
  const currentFile = window.location.pathname.split('/').pop().toLowerCase(); // Ej: disponibilidad.php

  const menuLinks = document.querySelectorAll('ul li a');
  menuLinks.forEach(link => {
    const hrefFile = link.getAttribute('href').split('/').pop().toLowerCase(); // Ej: disponibilidad.php

    if (currentFile === hrefFile) {
      // Activar visualmente el link
      link.classList.add('active');

      // Activar visualmente el contenedor <li>
      link.parentElement.classList.add('bg-light', 'rounded', 'fw-bold');
    }
  });
});
</script>




  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

</body>
</html>