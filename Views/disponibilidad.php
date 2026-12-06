<?php include("../Helpers/header.php"); ?>

<div class="container mt-4">
    <h4 class="mb-4 text-dark">Disponibilidad de Servicios</h4>

    <div id="alertContainer">
        <?= $mensaje ?? '' ?>
    </div>

    <div class="row">
        <?php if (!empty($servicios)): ?>
            <?php foreach ($servicios as $servicio): 
                $icono = $servicio['icono'] ?? 'fa-regular fa-calendar-check';
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <i class="<?= $icono ?> servicio-icono"></i>
                            <h5 class="card-title"><?= htmlspecialchars($servicio['nombre']) ?></h5>
                            <button class="btn btn-editar" data-bs-toggle="modal" data-bs-target="#modalDisponibilidad<?= $servicio['id_servicio'] ?>">
                                <i class="fa-regular fa-calendar-days me-2" style="color: white;"></i>
                                <span style="color: white;">Disponibilidades</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="modalDisponibilidad<?= $servicio['id_servicio'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="POST" action="../Controllers/DisponibilidadController.php?action=guardar">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="<?= $icono ?> me-2"></i>
                                        Disponibilidades - <?= htmlspecialchars($servicio['nombre']) ?>
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_servicio" value="<?= $servicio['id_servicio'] ?>">

                                    <!-- Fecha -->
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fa-regular fa-calendar me-2"></i>Selecciona una fecha (mes actual y posteriores del año):
                                        </label>
                                        <input type="text"
                                               name="fecha"
                                               id="fecha<?= $servicio['id_servicio'] ?>"
                                               class="form-control mb-2 flatpickr-fechas"
                                               data-id-servicio="<?= $servicio['id_servicio'] ?>"
                                               placeholder="Selecciona una fecha"
                                               required>
                                    </div>

                                    <!-- Horas -->
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fa-regular fa-clock me-2"></i>Horas disponibles para la fecha seleccionada:
                                        </label>
                                        <div class="row mt-3">
                                        <?php for ($h = 8; $h <= 17; $h++): 
                                            $hora = str_pad($h, 2, '0', STR_PAD_LEFT) . ":00";
                                            $hora_fin = str_pad($h + 1, 2, '0', STR_PAD_LEFT) . ":00";
                                        ?>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input"
                                                           type="checkbox"
                                                           id="hora<?= $servicio['id_servicio'] ?>_<?= $hora ?>"
                                                           name="horas[]"
                                                           value="<?= $hora ?>">
                                                    <label class="form-check-label" for="hora<?= $servicio['id_servicio'] ?>_<?= $hora ?>">
                                                        <?= $hora ?> - <?= $hora_fin ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endfor; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-floppy-disk me-2"></i>Guardar
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        <i class="fa-solid fa-xmark me-2"></i>Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fa-solid fa-info-circle me-2"></i>
                    No hay servicios disponibles para gestionar.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Configuración de Flatpickr en Español
    document.querySelectorAll(".flatpickr-fechas").forEach(function (input) {
        const now = new Date();
        const firstDayOfCurrentMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        const lastDayOfYear = new Date(now.getFullYear(), 11, 31);

        flatpickr(input, {
            mode: "single",
            dateFormat: "Y-m-d",
            minDate: firstDayOfCurrentMonth, // Desde el primer día del mes actual
            maxDate: lastDayOfYear,          // Hasta el 31 de diciembre del año actual
            // Configuración en español
            locale: {
                weekdays: {
                    shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                    longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
                },
                months: {
                    shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
                },
                firstDayOfWeek: 1
            },
            disable: [
                function(date) {
                    // Bloquear sábados y domingos
                    return (date.getDay() === 0 || date.getDay() === 6);
                }
            ],
            onChange: function(selectedDates, dateStr) {
                const servicioId = input.dataset.idServicio;
                const modal = input.closest(".modal-content");
                const checkboxes = modal.querySelectorAll('input[name="horas[]"]');

                checkboxes.forEach(chk => chk.checked = false);

                fetch(`../Controllers/DisponibilidadController.php?action=obtenerHoras&id_servicio=${servicioId}&fecha=${dateStr}`)
                    .then(res => res.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            data.forEach(hora => {
                                const checkbox = modal.querySelector(`input[name="horas[]"][value="${hora}"]`);
                                if (checkbox) checkbox.checked = true;
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al obtener horas disponibles:', error);
                    });
            }
        });
    });

    // Auto-cerrar alertas después de 5 segundos
    const alertas = document.querySelectorAll('.alert');
    if (alertas.length > 0) {
        setTimeout(function() {
            alertas.forEach(function(alerta) {
                const bsAlert = new bootstrap.Alert(alerta);
                bsAlert.close();
            });
        }, 5000);
    }
});
</script>

<?php include("../Helpers/footer.php"); ?>
