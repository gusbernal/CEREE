<?php
if (!isset($expedientes)) {
    include("../Controllers/ExpedientesController.php");
    $controller = new ExpedientesController();
    $expedientes = $controller->index();
    $usuarios = $controller->obtenerUsuarios();
    $servicios = $controller->obtenerServicios();
}

include("../Helpers/header.php");
?>

<div class="container-fluid mt-4 px-4">
    <h4 class="text-dark mb-4"><i class="fas fa-folder-open me-2"></i>Prestamos de Expedientes</h4>

    <?php if (isset($_GET['prestado']) && $_GET['prestado'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="background-color: #d1e7dd; border-color: #badbcc; border-radius: 8px;">
        <i class="fas fa-check-circle me-2" style="color:  #6c1232;"></i>
        <span style="color:  #6c1232;">Expediente prestado exitosamente.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['devuelto']) && $_GET['devuelto'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="background-color: #d1e7dd; border-color: #badbcc; border-radius: 8px;">
        <i class="fas fa-undo-alt me-2" style="color:  #6c1232;"></i>
        <span style="color:  #6c1232;">Expediente devuelto exitosamente.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['eliminado']) && $_GET['eliminado'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="background-color: #d1e7dd; border-color: #badbcc; border-radius: 8px;">
        <i class="fas fa-trash-alt me-2" style="color:  #6c1232;"></i>
        <span style="color:  #6c1232;">Prestamo eliminado exitosamente.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'paciente_no_encontrado'): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert" style="background-color: #f8d7da; border-color: #f5c6cb; border-radius: 8px;">
        <i class="fas fa-exclamation-triangle me-2" style="color:  #6c1232;"></i>
        <span style="color:  #6c1232;">No se encontró un paciente con ese número de expediente.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'expediente_ya_prestado'): ?>
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert" style="background-color: #fff3cd; border-color: #ffecb5; border-radius: 8px;">
        <i class="fas fa-exclamation-triangle me-2" style="color:  #6c1232;"></i>
        <span style="color:  #6c1232;">Este expediente ya está prestado. Debe ser devuelto antes de prestarlo nuevamente.</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="input-group" style="max-width: 300px;">
            <input type="text" id="busquedaExpediente" class="form-control" placeholder="Buscar por número de expediente..."
                   style="border: 1px solid #ccc;">
            <span class="input-group-text" style="background-color: #6c1232; color: white;">
                <i class="fas fa-search"></i>
            </span>
        </div>

        <button class="btn text-white shadow-sm" style="background-color: #6c1232;" data-bs-toggle="modal" data-bs-target="#modalPrestar">
            <i class="fas fa-plus me-1"></i> Prestar expediente
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle" id="tablaExpedientes">
            <thead class="table-dark">
                <tr>
                    <th>Número de expediente</th>
                    <th>Prestado por</th>
                    <th>Solicitado por</th>
                    <th>Fecha préstamo</th>
                    <th>Fecha entrega</th>
                    <th>Estado</th>
                    <th>Observaciones</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($expedientes)) : ?>
                    <?php foreach ($expedientes as $exp) : ?>
                        <tr>
                            <td><?= $exp['numeroex'] ?></td>
                            <td><?= $exp['nombre_usuario'] ?></td>
                            <td><?= $exp['nombre_servicio'] ?></td>
                            <td><?= $exp['fecha_prestamo'] ?></td>
                            <td><?= $exp['fecha_entrega'] ?? '<span class="text-muted">Pendiente</span>' ?></td>
                            <td>
                              <?php if (!$exp['fecha_entrega']) : ?>
    <span class="badge" style="background-color: #6c1232; color: white;">
        <i class="fas fa-clock me-1"></i>Prestado
    </span>
<?php else: ?>
    <span class="badge" style="background-color: #6c1232; color: white;">
        <i class="fas fa-check me-1"></i>Devuelto
    </span>
<?php endif; ?>
                            </td>
                            <td><?= $exp['observaciones'] ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <?php if (!$exp['fecha_entrega']) : ?>
                                        <form action="../Controllers/ExpedientesController.php" method="post" style="display:inline;">
                                            <input type="hidden" name="accion" value="devolver">
                                            <input type="hidden" name="id_expediente" value="<?= $exp['id_expediente'] ?>">
                                            <button type="submit" class="btn btn-sm text-white shadow-sm me-1" style="background-color: #6c1232; border-radius: 50%; width: 35px; height: 35px;" title="Devolver">
                                                <i class="fas fa-undo-alt"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="btn btn-sm text-white me-1" style="background-color: #6c1232; border-radius: 50%; width: 35px; height: 35px;" title="Devuelto">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="btn btn-sm btn-danger shadow-sm" style=" background-color: #6c1232; border-radius: 50%; width: 35px; height: 35px;" title="Eliminar" onclick="eliminarExpediente(<?= $exp['id_expediente'] ?>, '<?= $exp['numeroex'] ?>')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="8" class="text-center">No hay expedientes registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Prestar Expediente -->
<div class="modal fade" id="modalPrestar" tabindex="-1" aria-labelledby="modalPrestarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="../Controllers/ExpedientesController.php" method="post">
        <input type="hidden" name="accion" value="prestar">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #6c1232;">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Prestar expediente</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-file-medical me-2 text-muted"></i>Número de expediente:</label>
                    <input type="text" name="numeroexp" required class="form-control" placeholder="Ingrese el número de expediente">
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user me-2 text-muted"></i>Usuario que presta:</label>
                    <select name="id_usuario" class="form-select" required>
                        <option value="">Seleccione un usuario</option>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?= $usuario['id_usuario'] ?>"><?= $usuario['nombrecompleto'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-building me-2 text-muted"></i>Servicio que solicita:</label>
                    <select name="id_servicio" class="form-select" required>
                        <option value="">Seleccione un servicio</option>
                        <?php foreach ($servicios as $servicio): ?>
                            <option value="<?= $servicio['id_servicio'] ?>"><?= $servicio['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-2 text-muted"></i>Fecha préstamo:</label>
                    <input type="text" name="fecha_prestamo" id="fecha_prestamo" required class="form-control" placeholder="Selecciona una fecha">
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-sticky-note me-2 text-muted"></i>Observaciones:</label>
                    <textarea name="observaciones" class="form-control" rows="3" placeholder="Observaciones adicionales (opcional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn text-white" style="background-color: #6c1232;">
                    <i class="fas fa-save me-1"></i>Guardar
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Modal Eliminar Expediente -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="../Controllers/ExpedientesController.php" method="post" id="formEliminar">
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id_expediente" id="idExpedienteEliminar">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #6c1232;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirmar eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5>¿Está seguro de eliminar el préstamo de este expediente?</h5>
                    <p class="text-muted">Expediente: <strong id="numeroExpedienteEliminar"></strong></p>
                    <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger"style="background-color: #6c1232;">
                    <i class="fas fa-trash me-1"></i>Eliminar
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
            </div>
        </div>
    </form>
  </div>
</div>
<!-- Cargar CSS de Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Cargar JavaScript de Flatpickr EN ORDEN -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {
    // Configuración manual del locale español
    flatpickr("#fecha_prestamo", {
        dateFormat: "Y-m-d",
        minDate: "today",
        maxDate: new Date(new Date().getFullYear(), 11, 31),
        disableMobile: true,
        locale: {
            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
            },
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
            },
            firstDayOfWeek: 1 // Lunes como primer día
        }
    });
});

</script>



<script>
document.getElementById('busquedaExpediente').addEventListener('input', function () {
    const filtro = this.value.toLowerCase();
    const filas = document.querySelectorAll('#tablaExpedientes tbody tr');
    filas.forEach(fila => {
        const texto = fila.cells[0].textContent.toLowerCase();
        fila.style.display = texto.includes(filtro) ? '' : 'none';
    });
});

function eliminarExpediente(id, numeroExpediente) {
    document.getElementById('idExpedienteEliminar').value = id;
    document.getElementById('numeroExpedienteEliminar').textContent = numeroExpediente;
    
    const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
    modal.show();
}

// Auto-ocultar alertas después de 5 segundos
document.addEventListener('DOMContentLoaded', function() {
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(function(alerta) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alerta);
            bsAlert.close();
        }, 5000);
    });
});
</script>

<?php include("../Helpers/footer.php"); ?>