<?php
// Verificamos si venimos del controlador
if (!isset($citas)) {
    header("Location: ../Controllers/CitaController.php?action=listar");
    exit();
}



include("../Helpers/header.php");

// Asignar iconos según el tipo de servicio
$iconos_servicios = [
    'default' => 'fa-regular fa-calendar-check',
    'psicologia' => 'fa-solid fa-brain',
    'psicología' => 'fa-solid fa-brain',
    'terapia' => 'fa-solid fa-user-doctor',
    'terapia de lenguaje' => 'fa-solid fa-comments',
    'nutricion' => 'fa-solid fa-apple-whole',
    'nutrición' => 'fa-solid fa-apple-whole',
    'dental' => 'fa-solid fa-tooth',
    'odontologia' => 'fa-solid fa-tooth',
    'odontología' => 'fa-solid fa-tooth',
    'fisioterapia' => 'fa-solid fa-hand-holding-medical',
    'pediatria' => 'fa-solid fa-baby',
    'pediatría' => 'fa-solid fa-baby',
    'ginecologia' => 'fa-solid fa-venus',
    'ginecología' => 'fa-solid fa-venus',
    'medicina general' => 'fa-solid fa-stethoscope',
    'médico general' => 'fa-solid fa-stethoscope',
    'medico general' => 'fa-solid fa-stethoscope',
];

function obtenerIcono($nombre, $iconos) {
    $nombre = strtolower(trim($nombre));
    if (isset($iconos[$nombre])) {
        return $iconos[$nombre];
    }
    foreach ($iconos as $clave => $icono) {
        if ($clave != 'default' && strpos($nombre, $clave) !== false) {
            return $icono;
        }
    }
    return $iconos['default'];
}


// Agregar este código en tu vista de citas (citas.php) para mostrar los mensajes de error

// Agregar clase auto-hide a las alertas existentes
if (isset($_GET['error']) && $_GET['error'] === 'paciente_bloqueado') {
    $mensaje = isset($_GET['mensaje']) ? urldecode($_GET['mensaje']) : 'El paciente está bloqueado y no puede agendar citas';
    echo '<div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
              <i class="fas fa-ban"></i> <strong>¡Paciente Bloqueado!</strong><br>
              ' . htmlspecialchars($mensaje) . '
              <br><small><i class="fas fa-info-circle"></i> Para agendar una cita a este paciente, primero debe ser desbloqueado desde el módulo de pacientes.</small>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['error']) && $_GET['error'] === 'documentos_faltantes') {
    $mensaje = isset($_GET['mensaje']) ? urldecode($_GET['mensaje']) : 'Faltan documentos por entregar';
    echo '<div class="alert alert-warning alert-dismissible fade show auto-hide" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>¡Documentos Incompletos!</strong> ' . htmlspecialchars($mensaje) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}


?>

<div class="container-fluid mt-4 px-4">
    <h4 class="text-dark mb-4">Gestión de Citas</h4>

    <?php if (isset($_GET['added']) && $_GET['added'] == 'success'): ?>
<div class="alert alert-success alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-check-circle"></i> Cita agendada exitosamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['cancelled']) && $_GET['cancelled'] == 'success'): ?>
<div class="alert alert-warning alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-times-circle"></i> Cita cancelada exitosamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'success'): ?>
<div class="alert alert-success alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-trash-alt"></i> Cita eliminada exitosamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['reprogramada']) && $_GET['reprogramada'] == 'ok'): ?>
<div class="alert alert-info alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-calendar-alt"></i> Cita reprogramada exitosamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'horario_ocupado'): ?>
<div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-exclamation-triangle"></i> El horario seleccionado ya no está disponible. Por favor, seleccione otro horario.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'reprogramar'): ?>
<div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-exclamation-triangle"></i> Error al reprogramar la cita. El horario seleccionado podría no estar disponible.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'true'): ?>
<div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
    <i class="fas fa-times-circle"></i> Ocurrió un error al procesar la solicitud.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

 <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <!-- Formulario combinado: búsqueda y filtro -->
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Búsqueda automática -->
        <div class="input-group" style="max-width: 300px;">
            <input type="text" id="buscarInput" class="form-control"
                   placeholder="Buscar por expediente o nombre..."
                   value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>"
                   style="border: 1px solid #ccc;">
            <span class="input-group-text" style="background-color: #a5283d; color: #fff;">
                <i class="fas fa-search"></i>
            </span>
        </div>

        <!-- Filtro por servicio -->
        <select id="filtroServicio"
                class="form-select"
                style="max-width: 250px; border: 1px solid #6c1232; border-radius: 8px; padding: 6px 10px; font-size: 14px; color: #6c1232;">
            <option value="">Todos los servicios</option>
            <?php foreach ($servicios as $servicio): ?>
                <option value="<?= $servicio['id_servicio'] ?>" <?= (isset($_GET['id_servicio']) && $_GET['id_servicio'] == $servicio['id_servicio']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($servicio['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Botón quitar filtro -->
        <button id="limpiarFiltros" class="btn btn-sm d-flex align-items-center justify-content-center" 
                style="background-color: #6c1232; color: white; font-size: 13px; padding: 6px 10px; border-radius: 6px; display: none;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Botón Agendar Cita -->
    <button type="button" class="btn d-flex align-items-center"
        style="background-color: #6c1232; color: #fff; font-weight: 500; padding: 8px 16px; border-radius: 6px;"
        data-bs-toggle="modal" data-bs-target="#modalAgendarCita">
        <i class="fas fa-calendar-plus me-2"></i> Agendar Cita
    </button>
</div>

    <!-- Tabla de citas -->
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead style="background-color: #6c1232; color: #fff;">
                <tr>
                    <th style="min-width: 100px;">Expediente</th>
                    <th style="min-width: 200px;">Paciente</th>
                    <th style="min-width: 150px;">Servicio</th>
                    <th style="min-width: 120px;">Fecha</th>
                    <th style="min-width: 120px;">Hora</th>
                    <th style="min-width: 100px;">Estado</th>
                    <th style="min-width: 150px;">Teléfonos</th>
                    <th style="min-width: 180px;">Observaciones</th>
                    <th style="min-width: 180px;">Detalles</th>
                    <th style="min-width: 120px;"></th>
                </tr>
            </thead>
            
            <tbody>
                <?php if (isset($citas) && count($citas) > 0): ?>
                    <?php foreach ($citas as $cita): ?>
                    <tr>
                        <td><?= htmlspecialchars($cita['numeroex'] ?? 'N/A') ?></td>
                        <td class="py-3 text-start"><?= htmlspecialchars($cita['nombrecom'] ?? 'N/A') ?></td>
                        <td class="py-3">
                            <i class="<?= obtenerIcono($cita['nombre_servicio'], $iconos_servicios) ?> me-2"></i>
                            <?= htmlspecialchars($cita['nombre_servicio']) ?>
                        </td>
                        <td class="py-3"><?= date('d/m/Y', strtotime($cita['fecha'])) ?></td>
                        <td class="py-3"><?= date('H:i', strtotime($cita['hora_inicio'])) ?> - <?= date('H:i', strtotime($cita['hora_fin'])) ?></td>
                        <td class="py-3">
                            <?php
                            $estadoClass = '';
                            $estadoText = '';
                            switch($cita['estado']) {
                                case 'agendada':
                                    $estadoClass = 'bg-success';
                                    $estadoText = 'Agendada';
                                    break;
                                case 'cancelada':
                                    $estadoClass = 'bg-danger';
                                    $estadoText = 'Cancelada';
                                    break;
                                case 'completada':
                                    $estadoClass = 'bg-info';
                                    $estadoText = 'Completada';
                                    break;
                                default:
                                    $estadoClass = 'bg-secondary';
                                    $estadoText = ucfirst($cita['estado']);
                            }
                            ?>
                            <span class="badge <?= $estadoClass ?> p-2"><?= $estadoText ?></span>
                        </td>
                        <td class="py-3">
                            <?= htmlspecialchars($cita['numero1'] ?? '') ?>
                            <?= !empty($cita['numero2']) ? '<br>' . htmlspecialchars($cita['numero2']) : '' ?>
                        </td>
                        <td class="py-3 text-start"><?= htmlspecialchars($cita['observaciones']) ?></td>

                        <td class="py-3 text-start">
    <?php if (!empty($cita['comentarios'])): ?>
        <strong>Comentario:</strong> <?= htmlspecialchars($cita['comentarios']) ?><br>
    <?php endif; ?>

    <strong>Agendada el:</strong> <?= date('d/m/Y H:i', strtotime($cita['fecha_creacion'])) ?><br>

    <?php if (!empty($cita['reprogramada_en']) && $cita['reprogramada_en'] !== '0000-00-00'): ?>
        <strong>Fecha anterior:</strong> <?= date('d/m/Y', strtotime($cita['reprogramada_en'])) ?>
    <?php endif; ?>
</td>

                        <td class="py-3">
                            <div class="d-flex justify-content-center gap-2">
        <?php if ($cita['estado'] === 'agendada' || $cita['estado'] === 'reprogramada'): ?>
                                    <a href="#"
            class="btn btn-sm d-inline-flex justify-content-center align-items-center"
            style="background-color: #6c1232;; color: #fff; width: 40px; height: 40px; border-radius: 50%;"
            onclick="abrirModalReprogramar(<?= $cita['id_cita'] ?>, <?= $cita['id_servicio'] ?>)"
            title="Reprogramar cita">
            <i class="fas fa-calendar-alt" style="font-size: 18px;"></i>
        </a>

                                <?php endif; ?>
                                
                                <!-- Botón Eliminar -->
                               <a href="#"
       class="btn btn-sm d-inline-flex justify-content-center align-items-center"
   style="background-color: #6c1232; color: #fff; width: 40px; height: 40px; border-radius: 50%;"
   onclick="confirmarEliminar(<?= $cita['id_cita'] ?>)"
   title="Eliminar cita">
   <i class="fas fa-trash" style="font-size: 18px;"></i>
</a>
<!-- Botón Editar -->
<a href="#"
   class="btn btn-sm d-inline-flex justify-content-center align-items-center"
   style="background-color: #6c1232; color: #fff; width: 40px; height: 40px; border-radius: 50%;"
   data-bs-toggle="modal"
   data-bs-target="#modalEditarObservacion"
   data-id="<?= $cita['id_cita'] ?>"
   data-observaciones="<?= htmlspecialchars($cita['observaciones']) ?>"
   title="Editar observaciones">
   <i class="fas fa-edit" style="font-size: 18px;"></i>
</a>



                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">No se encontraron citas registradas</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <?php if (isset($totalPaginas) && $totalPaginas > 1): ?>
    <nav aria-label="Paginación de citas" class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($paginaActual <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $paginaActual - 1 ?><?= isset($_GET['buscar']) ? '&buscar='.urlencode($_GET['buscar']) : '' ?>" aria-label="Anterior">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            
            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <li class="page-item <?= ($paginaActual == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?><?= isset($_GET['buscar']) ? '&buscar='.urlencode($_GET['buscar']) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <li class="page-item <?= ($paginaActual >= $totalPaginas) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $paginaActual + 1 ?><?= isset($_GET['buscar']) ? '&buscar='.urlencode($_GET['buscar']) : '' ?>" aria-label="Siguiente">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<!-- Modal para Agendar Cita -->
<div class="modal fade" id="modalAgendarCita" tabindex="-1" aria-labelledby="modalAgendarCitaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #6c1232; color: white;">
                <h5 class="modal-title" id="modalAgendarCitaLabel">
                    <i class="fas fa-calendar-plus me-2"></i>Agendar Nueva Cita
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formAgendarCita" action="../Controllers/CitaController.php" method="POST">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="id_paciente" id="id_paciente">
                    
                    <div class="row">
                        <!-- Número de expediente -->
                        <div class="mb-3 col-md-6">
                            <label for="numeroex" class="form-label">Número de expediente</label>
                            <input type="text" class="form-control" id="numeroex" name="numeroex" required>
                            <div class="invalid-feedback" id="paciente-error"></div>
                        </div>
                        
                        <!-- Nombre del paciente (solo lectura) -->
                        <div class="mb-3 col-md-6">
                            <label for="nombrecom" class="form-label">Nombre del paciente</label>
                            <input type="text" class="form-control" id="nombrecom" readonly>
                        </div>
                        
                        <!-- Teléfonos (solo lectura) -->
                        <div class="mb-3 col-md-6">
                            <label for="numero1" class="form-label">Teléfono 1</label>
                            <input type="text" class="form-control" id="numero1" readonly>
                        </div>
                        
                        <div class="mb-3 col-md-6">
                            <label for="numero2" class="form-label">Teléfono 2</label>
                            <input type="text" class="form-control" id="numero2" readonly>
                        </div>
                        
                        <!-- Servicio -->
                        <div class="mb-3 col-md-6">
                            <label for="id_servicio" class="form-label">Servicio</label>
                            <select class="form-control" id="id_servicio" name="id_servicio" required>
                                <option value="">Seleccione un servicio</option>
                                <?php foreach ($servicios as $servicio): ?>
                                    <option value="<?= $servicio['id_servicio'] ?>">
                                        <?= htmlspecialchars($servicio['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Fecha -->
                        <div class="mb-3 col-md-6">
                            <label for="fecha" class="form-label">Fecha</label>
                            <select class="form-control" id="fecha" name="fecha" required disabled>
                                <option value="">Seleccione primero un servicio</option>
                            </select>
                        </div>
                        
                        <!-- Horario -->
                        <div class="mb-3 col-md-6">
                            <label for="horario" class="form-label">Horario</label>
                            <select class="form-control" id="horario" required disabled>
                                <option value="">Seleccione primero una fecha</option>
                            </select>
                            <input type="hidden" name="hora_inicio" id="hora_inicio">
                            <input type="hidden" name="hora_fin" id="hora_fin">
                        </div>
                        
                        <!-- Observaciones -->
                        <div class="mb-3 col-md-6">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" placeholder="Observaciones adicionales (opcional)"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn" style="background-color: #6c1232; color: white;" onclick="agendarCita()">
                    <i class="fas fa-calendar-plus me-2"></i>Agendar Cita
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Observación -->
<div class="modal fade" id="modalEditarObservacion" tabindex="-1" aria-labelledby="modalEditarObservacionLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="../Controllers/CitaController.php" method="POST" id="formEditarObservacion">
      <input type="hidden" name="accion" value="editarObservaciones">
      <input type="hidden" name="id_cita" id="edit_id_cita">
      <div class="modal-content">
        <div class="modal-header" style="background-color: #6c1232; color: white;">
          <h5 class="modal-title" id="modalEditarObservacionLabel"><i class="fas fa-edit me-2"></i>Observaciones</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" id="edit_observaciones" name="observaciones" rows="4" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class= "btn" style="background-color: #6c1232; color: white;" ><i class="fas fa-save me-2"></i>Guardar Cambios</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Modal Reprogramar Cita -->
<div class="modal fade" id="modalReprogramarCita" tabindex="-1" aria-labelledby="reprogramarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formReprogramarCita" method="POST" action="../Controllers/CitaController.php">
        <input type="hidden" name="accion" value="reprogramar">
        <input type="hidden" name="id_cita" id="reprogramar_id_cita">
        <input type="hidden" name="hora_inicio" id="reprogramar_hora_inicio">
        <input type="hidden" name="hora_fin" id="reprogramar_hora_fin">

        <!-- Encabezado con color vino -->
        <div class="modal-header" style="background-color: #6c1232; color: white;">
          <h5 class="modal-title" id="reprogramarLabel">
            <i class="fas fa-calendar-alt me-2"></i>Reprogramar Cita
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <!-- Cuerpo del modal -->
        <div class="modal-body">
          <div class="mb-3">
            <label for="comentarios" class="form-label">Motivo de reprogramación:</label>
            <textarea name="comentarios" id="comentarios" class="form-control" rows="3" required></textarea>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nueva_fecha" class="form-label">Nueva Fecha</label>
              <select class="form-control" id="nueva_fecha" name="fecha" required></select>
            </div>
            <div class="col-md-6 mb-3">
              <label for="nueva_horario" class="form-label">Nuevo Horario</label>
              <select class="form-control" id="nueva_horario" required></select>
            </div>
          </div>
        </div>

        <!-- Pie del modal -->
        <div class="modal-footer">
       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

<button type="submit" class="btn text-white" style="background-color: #6c1232;">
  <i class="fas fa-calendar-check me-2"></i>Reprogramar
</button>

        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let pacienteEncontrado = false;

document.addEventListener('DOMContentLoaded', function() {
    // Buscar paciente
    document.getElementById('numeroex').addEventListener('blur', buscarPaciente);
    document.getElementById('id_servicio').addEventListener('change', cargarFechasDisponibles);
    document.getElementById('fecha').addEventListener('change', cargarHorariosDisponibles);


    // Reprogramar - eventos seguros (solo una vez)
    const selectFechaReprogramar = document.getElementById("nueva_fecha");
    const selectHorarioReprogramar = document.getElementById("nueva_horario");

    selectFechaReprogramar.addEventListener("change", function () {
        const fecha = this.value;
        const idServicio = this.getAttribute("data-id-servicio");

        if (!fecha || !idServicio) return;

        fetch(`../Controllers/CitaController.php?action=obtenerHorariosDisponibles&id_servicio=${idServicio}&fecha=${fecha}`)
            .then(res => res.json())
            .then(horarios => {
                selectHorarioReprogramar.innerHTML = '<option value="">Seleccione un horario</option>';
                horarios.forEach(h => {
                    const opt = document.createElement("option");
                    opt.value = JSON.stringify(h);
                    opt.textContent = `${h.hora_inicio} - ${h.hora_fin}`;
                    selectHorarioReprogramar.appendChild(opt);
                });
                selectHorarioReprogramar.disabled = false;
            })
            .catch(err => {
                console.error("Error al cargar horarios:", err);
                selectHorarioReprogramar.innerHTML = '<option value="">Error al cargar horarios</option>';
            });
    });

    selectHorarioReprogramar.addEventListener("change", function () {
        try {
            const horario = JSON.parse(this.value);
            document.getElementById("reprogramar_hora_inicio").value = horario.hora_inicio;
            document.getElementById("reprogramar_hora_fin").value = horario.hora_fin;
        } catch (e) {
            console.warn("Horario inválido");
        }
    });
});

function buscarPaciente() {
    const numeroex = document.getElementById('numeroex').value;
    const input = document.getElementById('numeroex');
    const errorDiv = document.getElementById('paciente-error');

    if (!numeroex) {
        limpiarDatosPaciente();
        return;
    }

    fetch(`../Controllers/CitaController.php?action=obtenerPaciente&numeroex=${numeroex}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('id_paciente').value = data.paciente.id_paciente;
                document.getElementById('nombrecom').value = data.paciente.nombrecom;
                document.getElementById('numero1').value = data.paciente.numero1 || '';
                document.getElementById('numero2').value = data.paciente.numero2 || '';
                document.getElementById('observaciones').value = data.paciente.observaciones || '';

                input.classList.remove('is-invalid');
                errorDiv.textContent = '';
                pacienteEncontrado = true;
            } else {
                input.classList.add('is-invalid');
                errorDiv.textContent = data.message;
                limpiarDatosPaciente();
                pacienteEncontrado = false;
            }
        })
        .catch(() => {
            input.classList.add('is-invalid');
            errorDiv.textContent = 'Error al buscar el paciente';
            limpiarDatosPaciente();
            pacienteEncontrado = false;
        });
}

function limpiarDatosPaciente() {
    document.getElementById('id_paciente').value = '';
    document.getElementById('nombrecom').value = '';
    document.getElementById('numero1').value = '';
    document.getElementById('numero2').value = '';
}

function cargarFechasDisponibles() {
    const servicioId = document.getElementById('id_servicio').value;
    const fechaSelect = document.getElementById('fecha');
    const horarioSelect = document.getElementById('horario');

    fechaSelect.innerHTML = '<option value="">Cargando fechas...</option>';
    horarioSelect.innerHTML = '<option value="">Seleccione primero una fecha</option>';
    horarioSelect.disabled = true;

    if (!servicioId) {
        fechaSelect.innerHTML = '<option value="">Seleccione primero un servicio</option>';
        fechaSelect.disabled = true;
        return;
    }

    fetch(`../Controllers/CitaController.php?action=obtenerFechasDisponibles&id_servicio=${servicioId}`)
        .then(res => res.json())
        .then(fechas => {
            fechaSelect.innerHTML = '<option value="">Seleccione una fecha</option>';
            fechas.forEach(fecha => {
                const option = document.createElement('option');
                option.value = fecha;
                option.textContent = new Date(fecha + 'T00:00:00').toLocaleDateString('es-ES');
                fechaSelect.appendChild(option);
            });
            fechaSelect.disabled = false;
        })
        .catch(() => {
            fechaSelect.innerHTML = '<option value="">Error al cargar fechas</option>';
        });
}

function cargarHorariosDisponibles() {
    const servicioId = document.getElementById('id_servicio').value;
    const fecha = document.getElementById('fecha').value;
    const horarioSelect = document.getElementById('horario');

    if (!servicioId || !fecha) return;

    horarioSelect.innerHTML = '<option value="">Cargando horarios...</option>';

    fetch(`../Controllers/CitaController.php?action=obtenerHorariosDisponibles&id_servicio=${servicioId}&fecha=${fecha}`)
        .then(res => res.json())
        .then(horarios => {
            horarioSelect.innerHTML = '<option value="">Seleccione un horario</option>';
            horarios.forEach(horario => {
                const opt = document.createElement('option');
                opt.value = JSON.stringify(horario);
                opt.textContent = `${horario.hora_inicio} - ${horario.hora_fin}`;
                horarioSelect.appendChild(opt);
            });
            horarioSelect.disabled = false;
        })
        .catch(() => {
            horarioSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
        });
}

function agendarCita() {
    if (!pacienteEncontrado) {
        alert('Ingrese un número de expediente válido.');
        return;
    }

    const horarioSelect = document.getElementById('horario');
    if (!horarioSelect.value) {
        alert('Seleccione un horario.');
        return;
    }

    const horarioData = JSON.parse(horarioSelect.value);
    document.getElementById('hora_inicio').value = horarioData.hora_inicio;
    document.getElementById('hora_fin').value = horarioData.hora_fin;

    document.getElementById('formAgendarCita').submit();
}

function abrirModalReprogramar(idCita, idServicio) {
    document.getElementById("reprogramar_id_cita").value = idCita;
    document.getElementById("comentarios").value = "";

    const selectFecha = document.getElementById("nueva_fecha");
    const selectHorario = document.getElementById("nueva_horario");

    selectFecha.innerHTML = '<option>Cargando fechas...</option>';
    selectHorario.innerHTML = '<option value="">Seleccione una fecha</option>';
    selectHorario.disabled = true;

    selectFecha.setAttribute("data-id-servicio", idServicio);

    fetch(`../Controllers/CitaController.php?action=obtenerFechasDisponibles&id_servicio=${idServicio}`)
        .then(res => res.json())
        .then(fechas => {
            selectFecha.innerHTML = '<option value="">Seleccione una fecha</option>';
            fechas.forEach(fecha => {
                const opt = document.createElement("option");
                opt.value = fecha;
                opt.textContent = new Date(fecha + 'T00:00:00').toLocaleDateString('es-MX');
                selectFecha.appendChild(opt);
            });
        })
        .catch(error => {
            console.error("Error al cargar fechas:", error);
            selectFecha.innerHTML = '<option value="">Error al cargar fechas</option>';
        });

    new bootstrap.Modal(document.getElementById('modalReprogramarCita')).show();
}

function confirmarEliminar(idCita) {
    document.getElementById('eliminar_id_cita').value = idCita;
    const modal = new bootstrap.Modal(document.getElementById('modalConfirmarEliminacion'));
    modal.show();
}

</script>
<script>
  const modalEditar = document.getElementById('modalEditarObservacion');
  modalEditar.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const idCita = button.getAttribute('data-id');
    const observaciones = button.getAttribute('data-observaciones');

    modalEditar.querySelector('#edit_id_cita').value = idCita;
    modalEditar.querySelector('#edit_observaciones').value = observaciones;
  });

  
</script>
<script>
    // Agregar esta función JavaScript en tu vista de citas para validación adicional

function validarDocumentosPaciente(numeroex) {
    return fetch(`../Controllers/CitaController.php?action=verificarDocumentos&numeroex=${numeroex}`)
        .then(response => response.json())
        .then(data => {
            if (!data.valido) {
                // Mostrar mensaje de error
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <strong>¡Documentos faltantes!</strong> ${data.mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                // Insertar el mensaje al inicio del formulario
                const form = document.querySelector('#formAgregarCita');
                form.insertBefore(alertDiv, form.firstChild);
                
                return false;
            }
            return true;
        })
        .catch(error => {
            console.error('Error al validar documentos:', error);
            return false;
        });
}

// Evento para validar cuando se selecciona un paciente
document.addEventListener('DOMContentLoaded', function() {
    const numeroexInput = document.querySelector('#numeroex');
    
    if (numeroexInput) {
        numeroexInput.addEventListener('blur', function() {
            const numeroex = this.value.trim();
            if (numeroex) {
                validarDocumentosPaciente(numeroex);
            }
        });
    }
    
    // Validar antes de enviar el formulario
    const formAgregar = document.querySelector('#formAgregarCita');
    if (formAgregar) {
        formAgregar.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const numeroex = document.querySelector('#numeroex').value.trim();
            if (numeroex) {
                const esValido = await validarDocumentosPaciente(numeroex);
                if (esValido) {
                    // Si es válido, enviar el formulario
                    this.submit();
                }
                // Si no es válido, el mensaje ya se mostró en validarDocumentosPaciente()
            }
        });
    }
});
</script>

<script>
// Función para verificar el estado del paciente (incluyendo bloqueo)
function verificarEstadoPaciente(numeroex) {
    if (!numeroex) return;
    
    fetch(`CitaController.php?action=verificarEstadoPaciente&numeroex=${numeroex}`)
        .then(response => response.json())
        .then(data => {
            const pacienteInfo = document.getElementById('pacienteInfo');
            const submitBtn = document.getElementById('submitBtn');
            const alertaBloqueo = document.getElementById('alertaBloqueo');
            
            // Limpiar alertas anteriores
            if (alertaBloqueo) {
                alertaBloqueo.remove();
            }
            
            if (data.bloqueado) {
                // Paciente bloqueado
                pacienteInfo.innerHTML = `
                    <div class="alert alert-danger" id="alertaBloqueo">
                        <i class="fas fa-ban"></i> 
                        <strong>PACIENTE BLOQUEADO</strong><br>
                        ${data.mensaje}
                    </div>
                `;
                
                // Limpiar campos del paciente
                document.getElementById('nombrePaciente').value = '';
                document.getElementById('telefonoPaciente').value = '';
                document.getElementById('id_paciente').value = '';
                
                // Deshabilitar el botón de envío
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Paciente Bloqueado';
                    submitBtn.classList.remove('btn-primary');
                    submitBtn.classList.add('btn-danger');
                }
                
                return;
            }
            
            if (data.valido && data.paciente) {
                // Paciente válido y no bloqueado
                document.getElementById('nombrePaciente').value = data.paciente.nombrecom;
                document.getElementById('telefonoPaciente').value = data.paciente.numero1;
                document.getElementById('id_paciente').value = data.paciente.id_paciente;
                
                pacienteInfo.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check"></i> 
                        Paciente encontrado: ${data.paciente.nombrecom}
                    </div>
                `;
                
                // Habilitar el botón de envío
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Agendar Cita';
                    submitBtn.classList.remove('btn-danger');
                    submitBtn.classList.add('btn-primary');
                }
            } else {
                // Paciente no válido o documentos faltantes
                pacienteInfo.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        ${data.mensaje}
                    </div>
                `;
                
                // Limpiar campos del paciente
                document.getElementById('nombrePaciente').value = '';
                document.getElementById('telefonoPaciente').value = '';
                document.getElementById('id_paciente').value = '';
                
                // Deshabilitar el botón de envío
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Completar Información';
                    submitBtn.classList.remove('btn-primary');
                    submitBtn.classList.add('btn-warning');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('pacienteInfo').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-times"></i> 
                    Error al verificar el paciente
                </div>
            `;
        });
}

// Event listener para el campo de número de expediente
document.addEventListener('DOMContentLoaded', function() {
    const numeroexInput = document.getElementById('numeroex');
    if (numeroexInput) {
        numeroexInput.addEventListener('blur', function() {
            verificarEstadoPaciente(this.value);
        });
        
        numeroexInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                verificarEstadoPaciente(this.value);
            }
        });
    }
});
</script>



<!-- Modal Confirmar Eliminación -->
<div class="modal fade" id="modalConfirmarEliminacion" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #6c1232; color: #fff;">
        <h5 class="modal-title" id="modalEliminarLabel">Confirmar eliminación</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        ¿Está seguro que desea eliminar esta cita? Esta acción no se puede deshacer.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <form method="POST" action="../Controllers/CitaController.php">
          <input type="hidden" name="accion" value="eliminar">
          <input type="hidden" id="eliminar_id_cita" name="id_cita">
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
      </div>
    </div>
  </div>
</div>


<script>
// Búsqueda automática y alertas auto-hide
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alertas después de 5 segundos
    const alertas = document.querySelectorAll('.alert.auto-hide');
    alertas.forEach(function(alerta) {
        setTimeout(function() {
            const alert = new bootstrap.Alert(alerta);
            alert.close();
        }, 5000); // 5 segundos
    });

    // Búsqueda automática
    const buscarInput = document.getElementById('buscarInput');
    const filtroServicio = document.getElementById('filtroServicio');
    const limpiarBtn = document.getElementById('limpiarFiltros');
    let timeoutId;

    // Función para realizar búsqueda
    function realizarBusqueda() {
        const buscar = buscarInput.value.trim();
        const servicio = filtroServicio.value;
        
        // Construir URL
        let url = '../Controllers/CitaController.php?action=listar';
        const params = new URLSearchParams();
        
        if (buscar) params.append('buscar', buscar);
        if (servicio) params.append('id_servicio', servicio);
        
        if (params.toString()) {
            url += '&' + params.toString();
        }
        
        // Mostrar/ocultar botón limpiar
        limpiarBtn.style.display = (buscar || servicio) ? 'flex' : 'none';
        
        // Recargar página con nuevos parámetros
        window.location.href = url;
    }

    // Búsqueda mientras se escribe (con delay)
    buscarInput.addEventListener('input', function() {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(realizarBusqueda, 800); // Esperar 800ms después de dejar de escribir
    });

    // Filtro automático al cambiar servicio
    filtroServicio.addEventListener('change', realizarBusqueda);

    // Limpiar filtros
    limpiarBtn.addEventListener('click', function() {
        window.location.href = '../Controllers/CitaController.php?action=listar';
    });

    // Mostrar botón limpiar si hay filtros activos
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('buscar') || urlParams.has('id_servicio')) {
        limpiarBtn.style.display = 'flex';
    }
});
</script>

<?php include("../Helpers/footer.php");



?>