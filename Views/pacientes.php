<?php

if (!isset($pacientes)) {
    header("Location: ../Controllers/pacienteController.php?action=listar");
    exit();
}



include("../Helpers/header.php");
?>

<div class="container-fluid mt-4 px-4">
    <h4 class="text-dark mb-4">Listado de Pacientes</h4>

    <?php if (isset($_GET['added']) && $_GET['added'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Paciente agregado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['edited']) && $_GET['edited'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Paciente actualizado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Paciente eliminado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['blocked']) && $_GET['blocked'] == 'success'): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-lock me-2"></i>Paciente bloqueado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['unblocked']) && $_GET['unblocked'] == 'success'): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fas fa-unlock me-2"></i>Paciente desbloqueado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'true'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Ocurrió un error al procesar la solicitud.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <!-- 🔍 Barra de búsqueda + botón agregar -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Buscar -->
        <form action="../Controllers/pacienteController.php" method="GET" class="d-flex">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar paciente..." 
                       value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>"
                       style="border: 1px solid #ccc;">
                <button class="btn" type="submit" style="background-color: #6c1232; color: white;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <input type="hidden" name="action" value="listar">
        </form>
        
        <!-- Botón para abrir el modal de Agregar Paciente -->
        <button type="button" class="btn d-flex align-items-center"
            style="background-color: #6c1232; color: #fff; font-weight: 500; padding: 8px 16px; border-radius: 6px;"
            data-bs-toggle="modal" data-bs-target="#modalAgregarPaciente">
            <i class="fas fa-user-plus me-2"></i> Agregar Paciente
        </button>
    </div>

    <!-- Tabla con diseño mejorado -->
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead style="background-color: #6c1232; color: white;">
                <tr>
                    <th style="min-width: 100px;">Expediente</th>
                    <th style="min-width: 200px;">Nombre</th>
                    <th style="min-width: 150px;">CURP</th>
                    <th style="min-width: 140px;">Teléfono</th>
                    <th style="min-width: 140px;">Teléfono 2</th>
                    <th style="min-width: 100px;">CURP</th>
                    <th style="min-width: 100px;">INE</th>
                    <th style="min-width: 120px;">Comprobante</th>
                    <th style="min-width: 180px;">Observaciones</th>
                    <th style="min-width: 150px;"></th>
                </tr>
            </thead>
            
            <tbody>
                <?php if (isset($pacientes) && count($pacientes) > 0): ?>
                    <?php foreach ($pacientes as $paciente): 
    // Verificar directamente si está bloqueado sin instanciar el modelo
    $estaBloqueado = (strpos($paciente['observaciones'], '[BLOQUEADO]') === 0);
    $motivoBloqueo = '';
    
    if ($estaBloqueado) {
        // Extraer el motivo del bloqueo
        $texto = substr($paciente['observaciones'], 11); // Remover "[BLOQUEADO] "
        if (strpos($texto, ' | ') !== false) {
            $motivoBloqueo = explode(' | ', $texto)[0];
        } else {
            $motivoBloqueo = $texto;
        }
    }
?>
                    <tr <?= $estaBloqueado ? 'class="table-warning"' : '' ?>>
                        <td class="py-3">
                            <?= htmlspecialchars($paciente['numeroex']) ?>
                            <?php if ($estaBloqueado): ?>
                                <br><small class="badge bg-warning text-dark">
                                    <i class="fas fa-lock me-1"></i>BLOQUEADO
                                </small>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 text-start">
                            <?= htmlspecialchars($paciente['nombrecom']) ?>
                            <?php if ($estaBloqueado && !empty($motivoBloqueo)): ?>
                                <br><small class="text-muted">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    <?= htmlspecialchars($motivoBloqueo) ?>
                                </small>
                            <?php endif; ?>
                        </td>
                        <td class="py-3"><?= htmlspecialchars($paciente['curp']) ?></td>
                        <td class="py-3"><?= htmlspecialchars($paciente['numero1']) ?></td>
                        <td class="py-3"><?= htmlspecialchars($paciente['numero2']) ?></td>
                        <td class="py-3">
                            <?= $paciente['entrego_curp'] ? 
                                '<span class="badge bg-success p-2" style="font-size: 14px;"><i class="fas fa-check"></i></span>' : 
                                '<span class="badge bg-danger p-2" style="font-size: 14px;"><i class="fas fa-times"></i></span>' ?>
                        </td>
                        <td class="py-3">
                            <?= $paciente['entrego_ine'] ? 
                                '<span class="badge bg-success p-2" style="font-size: 14px;"><i class="fas fa-check"></i></span>' : 
                                '<span class="badge bg-danger p-2" style="font-size: 14px;"><i class="fas fa-times"></i></span>' ?>
                        </td>
                        <td class="py-3">
                            <?= $paciente['entrego_comprobante'] ? 
                                '<span class="badge bg-success p-2" style="font-size: 14px;"><i class="fas fa-check"></i></span>' : 
                                '<span class="badge bg-danger p-2" style="font-size: 14px;"><i class="fas fa-times"></i></span>' ?>
                        </td>
                        <td class="py-3 text-start"><?= htmlspecialchars($paciente['observaciones']) ?></td>
                        <td class="py-3">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- Botón Editar -->
                                <button type="button"
                                    class="btn btn-sm d-inline-flex justify-content-center align-items-center"
                                    style="background-color: #6c1232; color: white; width: 35px; height: 35px; border-radius: 50%;"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editarPacienteModal"
                                    data-id="<?= $paciente['id_paciente'] ?>"
                                    data-numeroex="<?= htmlspecialchars($paciente['numeroex']) ?>"
                                    data-nombrecom="<?= htmlspecialchars($paciente['nombrecom']) ?>"
                                    data-curp="<?= htmlspecialchars($paciente['curp']) ?>"
                                    data-numero1="<?= htmlspecialchars($paciente['numero1']) ?>"
                                    data-numero2="<?= htmlspecialchars($paciente['numero2']) ?>"
                                    data-observaciones="<?= htmlspecialchars($paciente['observaciones']) ?>"
                                    data-entrego-curp="<?= $paciente['entrego_curp'] ?>"
                                    data-entrego-ine="<?= $paciente['entrego_ine'] ?>"
                                    data-entrego-comprobante="<?= $paciente['entrego_comprobante'] ?>"
                                    title="Editar paciente">
                                    <i class="fi fi-ss-user-pen" style="font-size: 16px;"></i>
                                </button>
                                
                                <!-- Botón Bloquear/Desbloquear -->
                                <?php if ($estaBloqueado): ?>
                                    <button type="button"
                                        class="btn btn-sm d-inline-flex justify-content-center align-items-center"
                                        style="background-color: #6c1232; color: white; width: 35px; height: 35px; border-radius: 50%;"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#desbloquearPacienteModal"
                                        data-id="<?= $paciente['id_paciente'] ?>"
                                        data-nombre="<?= htmlspecialchars($paciente['nombrecom']) ?>"
                                        title="Desbloquear paciente">
                                        <i class="fas fa-unlock" style="font-size: 14px;"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button"
                                        class="btn btn-sm d-inline-flex justify-content-center align-items-center"
                                        style="background-color: #6c1232; color: white; width: 35px; height: 35px; border-radius: 50%;"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#bloquearPacienteModal"
                                        data-id="<?= $paciente['id_paciente'] ?>"
                                        data-nombre="<?= htmlspecialchars($paciente['nombrecom']) ?>"
                                        title="Bloquear paciente">
                                        <i class="fas fa-lock" style="font-size: 14px;"></i>
                                    </button>
                                <?php endif; ?>
                                
                                <!-- Botón Eliminar -->
                                <button type="button" 
                                    class="btn btn-sm d-inline-flex justify-content-center align-items-center"
                                    style="background-color: #6c1232; color: white; width: 35px; height: 35px; border-radius: 50%;"
                                    onclick="confirmarEliminar(<?= $paciente['id_paciente'] ?>)"
                                    title="Eliminar paciente">
                                    <i class="fi fi-ss-delete-user" style="font-size: 16px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center py-4">No se encontraron pacientes registrados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <?php if (isset($totalPaginas) && $totalPaginas > 1): ?>
    <nav aria-label="Paginación de pacientes" class="mt-4">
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

<!-- Modal para Agregar Paciente -->
<div class="modal fade" id="modalAgregarPaciente" tabindex="-1" aria-labelledby="modalAgregarPacienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #6c1232; color: white;">
                <h5 class="modal-title" id="modalAgregarPacienteLabel">
                    <i class="fas fa-hospital-user me-2"></i>Agregar Paciente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formAgregarPaciente" action="../Controllers/pacienteController.php" method="POST">
                    <?php if (isset($errores) && !empty($errores) && (isset($modal) && $modal === 'agregar')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Error de validación:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <!-- Número de expediente -->
                        <div class="mb-3 col-md-6">
                            <label for="numeroex" class="form-label">Número de expediente</label>
                            <input type="text" class="form-control" name="numeroex" id="numeroex"
                                   value="<?= isset($form_data['numeroex']) ? htmlspecialchars($form_data['numeroex']) : '' ?>" 
                                   maxlength="4" pattern="[0-9]{1,4}" title="Solo números, máximo 4 dígitos" required>
                        </div>
                        <!-- Nombre completo -->
                        <div class="mb-3 col-md-6">
                            <label for="nombrecom" class="form-label">Nombre del paciente</label>
                            <input type="text" class="form-control" name="nombrecom" id="nombrecom"
                                   value="<?= isset($form_data['nombrecom']) ? htmlspecialchars($form_data['nombrecom']) : '' ?>" 
                                   pattern="[a-zA-ZÀ-ÿ\s]+" title="Solo letras y espacios" required>
                        </div>
                        <!-- CURP -->
                        <div class="mb-3 col-md-6">
                            <label for="curp" class="form-label">CURP</label>
                            <input type="text" class="form-control" name="curp" id="curp"
                                   value="<?= isset($form_data['curp']) ? htmlspecialchars($form_data['curp']) : '' ?>" 
                                   maxlength="18" style="text-transform: uppercase;" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="numero1" class="form-label">Número de teléfono</label>
                            <input type="text" class="form-control" name="numero1" id="numero1"
                                   value="<?= isset($form_data['numero1']) ? htmlspecialchars($form_data['numero1']) : '' ?>" 
                                   maxlength="10" pattern="[0-9]{10}" title="Solo números, exactamente 10 dígitos" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="numero2" class="form-label">Número de teléfono 2</label>
                            <input type="text" class="form-control" name="numero2" id="numero2"
                                   value="<?= isset($form_data['numero2']) ? htmlspecialchars($form_data['numero2']) : '' ?>" 
                                   maxlength="10" pattern="[0-9]{10}" title="Solo números, exactamente 10 dígitos" required>
                        </div>
                        <!-- Observaciones -->
                        <div class="mb-3 col-md-6">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <input type="text" class="form-control" name="observaciones" id="observaciones"
                                   value="<?= isset($form_data['observaciones']) ? htmlspecialchars($form_data['observaciones']) : '' ?>">
                        </div>
                        <!-- Checkboxes -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label">Documentación entregada</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="entrego_curp" value="1" 
                                       <?= isset($form_data['entrego_curp']) ? 'checked' : '' ?>>
                                <label class="form-check-label">CURP</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="entrego_ine" value="1" 
                                       <?= isset($form_data['entrego_ine']) ? 'checked' : '' ?>>
                                <label class="form-check-label">INE</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="entrego_comprobante" value="1" 
                                       <?= isset($form_data['entrego_comprobante']) ? 'checked' : '' ?>>
                                <label class="form-check-label">Comprobante</label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="accion" value="agregar">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" form="formAgregarPaciente" class="btn" style="background-color: #6c1232; color: white;">
                    <i class="fas fa-save me-2"></i>Agregar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Paciente -->
<div class="modal fade" id="editarPacienteModal" tabindex="-1" aria-labelledby="editarPacienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #6c1232; color: white;">
                <h5 class="modal-title" id="editarPacienteLabel">
                    <i class="fas fa-hospital-user me-2"></i>Editar información
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditarPaciente" action="../Controllers/pacienteController.php" method="POST">
                    <?php if (isset($errores) && !empty($errores) && (isset($modal) && $modal === 'editar')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Error de validación:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <input type="hidden" name="id_paciente" id="edit_id_paciente">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Número de expediente</label>
                            <input type="text" class="form-control" name="numeroex" id="edit_numeroex"
                                   maxlength="4" pattern="[0-9]{1,4}" title="Solo números, máximo 4 dígitos" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Nombre del paciente</label>
                            <input type="text" class="form-control" name="nombrecom" id="edit_nombrecom"
                                   pattern="[a-zA-ZÀ-ÿ\s]+" title="Solo letras y espacios" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">CURP</label>
                            <input type="text" class="form-control" name="curp" id="edit_curp"
                                   maxlength="18" style="text-transform: uppercase;" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Número de teléfono</label>
                            <input type="text" class="form-control" name="numero1" id="edit_numero1"
                                   maxlength="10" pattern="[0-9]{10}" title="Solo números, exactamente 10 dígitos" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Número de teléfono 2</label>
                            <input type="text" class="form-control" name="numero2" id="edit_numero2"
                                   maxlength="10" pattern="[0-9]{10}" title="Solo números, exactamente 10 dígitos" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Observaciones</label>
                            <input type="text" class="form-control" name="observaciones" id="edit_observaciones">
                        </div>
                        <!-- Checkboxes -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label">Documentación entregada</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="entrego_curp" id="edit_entrego_curp" value="1">
                                <label class="form-check-label">CURP</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="entrego_ine" id="edit_entrego_ine" value="1">
                                <label class="form-check-label">INE</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="entrego_comprobante" id="edit_entrego_comprobante" value="1">
                                <label class="form-check-label">Comprobante</label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="accion" value="editar">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" form="formEditarPaciente" class="btn" style="background-color: #6c1232; color: white;">
                    <i class="fas fa-save me-2"></i>Guardar Cambios
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Modal para Bloquear Paciente -->
<div class="modal fade" id="bloquearPacienteModal" tabindex="-1" aria-labelledby="bloquearPacienteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #6c1232; color: white;">
                <h5 class="modal-title" id="bloquearPacienteLabel">
                    <i class="fas fa-lock me-2"></i>Bloquear Paciente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formBloquearPaciente" action="../Controllers/pacienteController.php" method="POST">
                    <input type="hidden" name="id_paciente" id="bloquear_id_paciente">
                    <input type="hidden" name="accion" value="bloquear">
                    
                    <div class="mb-3">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            ¿Está seguro que desea bloquear al paciente: <strong id="bloquear_nombre_paciente"></strong>?
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivo_bloqueo" class="form-label">
                            <i class="fas fa-edit me-1"></i>Motivo del bloqueo *
                        </label>
                        <textarea class="form-control" name="motivo_bloqueo" id="motivo_bloqueo" 
                                rows="3" placeholder="Ingrese el motivo del bloqueo..." required></textarea>
                        <div class="form-text">Este motivo será visible en las observaciones del paciente.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <button type="submit" form="formBloquearPaciente" class="btn btn-warning"  style="background-color: #6c1232; color: white;">
                    <i class="fas fa-lock me-1"></i>Bloquear Paciente
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Desbloquear Paciente -->
<div class="modal fade" id="desbloquearPacienteModal" tabindex="-1" aria-labelledby="desbloquearPacienteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #6c1232; color: white;">
                <h5 class="modal-title" id="desbloquearPacienteLabel">
                    <i class="fas fa-unlock me-2"></i>Desbloquear Paciente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formDesbloquearPaciente" action="../Controllers/pacienteController.php" method="POST">
                    <input type="hidden" name="id_paciente" id="desbloquear_id_paciente">
                    <input type="hidden" name="accion" value="desbloquear">
                    
                    <div class="mb-3">
                        <div class="alert alert-info">
                            <i class="fas fa-question-circle me-2"></i>
                            ¿Está seguro que desea desbloquear al paciente: <strong id="desbloquear_nombre_paciente"></strong>?
                        </div>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Nota:</strong> Al desbloquear al paciente, se eliminará el motivo de bloqueo de sus observaciones.
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <button type="submit" form="formDesbloquearPaciente" class="btn btn-success">
                    <i class="fas fa-unlock me-1"></i>Desbloquear Paciente
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para confirmar eliminación -->
<div class="modal fade" id="confirmarEliminarModal" tabindex="-1" aria-labelledby="confirmarEliminarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"  style="background-color: #6c1232; color: white;">
                <h5 class="modal-title" id="confirmarEliminarModalLabel">
                    <i class="fas fa-trash me-2"></i>Confirmar eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                                        ¿Está seguro que desea eliminar este paciente? Esta acción no se puede deshacer.

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <form action="../Controllers/pacienteController.php" method="POST" style="display: inline;">
                    <input type="hidden" name="id_paciente" id="eliminar_id_paciente">
                    <input type="hidden" name="accion" value="eliminar">
                    <button type="submit" class="btn btn-danger"  style="background-color: #6c1232; color: white;">
                        <i class="fas fa-trash me-1"></i>Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Función para aplicar validaciones
    function aplicarValidaciones(prefijo) {
        const numeroex = document.getElementById(prefijo + 'numeroex');
        const nombrecom = document.getElementById(prefijo + 'nombrecom');
        const curp = document.getElementById(prefijo + 'curp');
        const numero1 = document.getElementById(prefijo + 'numero1');
        const numero2 = document.getElementById(prefijo + 'numero2');

        // Validación para número de expediente - solo números, máximo 4
        if (numeroex) {
            numeroex.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);
            });
            numeroex.addEventListener('paste', function(e) {
                e.preventDefault();
                let paste = (e.clipboardData || window.clipboardData).getData('text');
                this.value = paste.replace(/[^0-9]/g, '').slice(0, 4);
            });
        }

        // Validación para nombre - solo letras y espacios
        if (nombrecom) {
            nombrecom.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^a-zA-ZÀ-ÿ\s]/g, '');
            });
            nombrecom.addEventListener('paste', function(e) {
                e.preventDefault();
                let paste = (e.clipboardData || window.clipboardData).getData('text');
                this.value = paste.replace(/[^a-zA-ZÀ-ÿ\s]/g, '');
            });
        }

        // Validación para CURP - máximo 18 caracteres y convertir a mayúsculas
        if (curp) {
            curp.addEventListener('input', function(e) {
                this.value = this.value.toUpperCase().slice(0, 18);
            });
            curp.addEventListener('paste', function(e) {
                e.preventDefault();
                let paste = (e.clipboardData || window.clipboardData).getData('text');
                this.value = paste.toUpperCase().slice(0, 18);
            });
        }

        // Validación para teléfono 1 - solo números, máximo 10
        if (numero1) {
            numero1.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });
            numero1.addEventListener('paste', function(e) {
                e.preventDefault();
                let paste = (e.clipboardData || window.clipboardData).getData('text');
                this.value = paste.replace(/[^0-9]/g, '').slice(0, 10);
            });
        }

        // Validación para teléfono 2 - solo números, máximo 10
        if (numero2) {
            numero2.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });
            numero2.addEventListener('paste', function(e) {
                e.preventDefault();
                let paste = (e.clipboardData || window.clipboardData).getData('text');
                this.value = paste.replace(/[^0-9]/g, '').slice(0, 10);
            });
        }
    }

    // Aplicar validaciones al modal de agregar
    aplicarValidaciones('');
    
    // Aplicar validaciones al modal de editar
    aplicarValidaciones('edit_');
});
</script>


<script>
    function confirmarEliminar(idPaciente) {
        // Actualizar el ID del paciente en el formulario de eliminación
        document.getElementById('eliminar_id_paciente').value = idPaciente;
        
        // Mostrar el modal de confirmación
        var modal = new bootstrap.Modal(document.getElementById('confirmarEliminarModal'));
        modal.show();
    }
    
    // Script para manejar el modal de edición
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar el modal de edición para cargar datos
        var editarModal = document.getElementById('editarPacienteModal');
        if (editarModal) {
            editarModal.addEventListener('show.bs.modal', function(event) {
                // Botón que activó el modal
                var button = event.relatedTarget;
                
                // Extraer información de los atributos data-*
                var id = button.getAttribute('data-id');
                var numeroex = button.getAttribute('data-numeroex');
                var nombrecom = button.getAttribute('data-nombrecom');
                var curp = button.getAttribute('data-curp');
                var numero1 = button.getAttribute('data-numero1');
                var numero2 = button.getAttribute('data-numero2');
                var observaciones = button.getAttribute('data-observaciones');
                var entregoCurp = button.getAttribute('data-entrego-curp') === '1';
                var entregoIne = button.getAttribute('data-entrego-ine') === '1';
                var entregoComprobante = button.getAttribute('data-entrego-comprobante') === '1';
                
                // Actualizar los campos del formulario
                document.getElementById('edit_id_paciente').value = id;
                document.getElementById('edit_numeroex').value = numeroex;
                document.getElementById('edit_nombrecom').value = nombrecom;
                document.getElementById('edit_curp').value = curp;
                document.getElementById('edit_numero1').value = numero1;
                document.getElementById('edit_numero2').value = numero2;
                document.getElementById('edit_observaciones').value = observaciones;
                
                // Actualizar checkboxes
                document.getElementById('edit_entrego_curp').checked = entregoCurp;
                document.getElementById('edit_entrego_ine').checked = entregoIne;
                document.getElementById('edit_entrego_comprobante').checked = entregoComprobante;
            });
        }
        
        // Mensajes de alerta temporales
        const alertas = document.querySelectorAll('.alert');
        alertas.forEach(alerta => {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alerta);
                bsAlert.close();
            }, 5000);
        });
    });
</script>

<script>
// Agregar estas funciones al script existente

// Función para manejar el modal de bloqueo
function configurarModalBloqueo() {
    var bloquearModal = document.getElementById('bloquearPacienteModal');
    if (bloquearModal) {
        bloquearModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var nombre = button.getAttribute('data-nombre');
            
            document.getElementById('bloquear_id_paciente').value = id;
            document.getElementById('bloquear_nombre_paciente').textContent = nombre;
            
            // Limpiar el textarea
            document.getElementById('motivo_bloqueo').value = '';
        });
    }
}

// Función para manejar el modal de desbloqueo
function configurarModalDesbloqueo() {
    var desbloquearModal = document.getElementById('desbloquearPacienteModal');
    if (desbloquearModal) {
        desbloquearModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var nombre = button.getAttribute('data-nombre');
            
            document.getElementById('desbloquear_id_paciente').value = id;
            document.getElementById('desbloquear_nombre_paciente').textContent = nombre;
        });
    }
}

// Modificar el DOMContentLoaded existente para incluir las nuevas funciones
document.addEventListener('DOMContentLoaded', function() {
    // ... código existente ...
    
    // Configurar modales de bloqueo
    configurarModalBloqueo();
    configurarModalDesbloqueo();
    
    // ... resto del código existente ...
});
</script>
<script>
// Agregar al script existente para mostrar modales con errores
document.addEventListener('DOMContentLoaded', function() {
    // Código existente...
    
    // Verificar si hay que mostrar modal con errores
    const urlParams = new URLSearchParams(window.location.search);
    const modalParam = urlParams.get('modal');
    
    if (modalParam === 'agregar') {
        var modal = new bootstrap.Modal(document.getElementById('modalAgregarPaciente'));
        modal.show();
    } else if (modalParam === 'editar') {
        var modal = new bootstrap.Modal(document.getElementById('editarPacienteModal'));
        modal.show();
    }
    
    // Configurar el modal de edición para cargar datos
    var editarModal = document.getElementById('editarPacienteModal');
    if (editarModal) {
        editarModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            
            // Solo cargar datos si el modal no se está mostrando por error
            if (button) {
                var id = button.getAttribute('data-id');
                var numeroex = button.getAttribute('data-numeroex');
                var nombrecom = button.getAttribute('data-nombrecom');
                var curp = button.getAttribute('data-curp');
                var numero1 = button.getAttribute('data-numero1');
                var numero2 = button.getAttribute('data-numero2');
                var observaciones = button.getAttribute('data-observaciones');
                var entregoCurp = button.getAttribute('data-entrego-curp') === '1';
                var entregoIne = button.getAttribute('data-entrego-ine') === '1';
                var entregoComprobante = button.getAttribute('data-entrego-comprobante') === '1';
                
                document.getElementById('edit_id_paciente').value = id;
                document.getElementById('edit_numeroex').value = numeroex;
                document.getElementById('edit_nombrecom').value = nombrecom;
                document.getElementById('edit_curp').value = curp;
                document.getElementById('edit_numero1').value = numero1;
                document.getElementById('edit_numero2').value = numero2;
                document.getElementById('edit_observaciones').value = observaciones;
                
                document.getElementById('edit_entrego_curp').checked = entregoCurp;
                document.getElementById('edit_entrego_ine').checked = entregoIne;
                document.getElementById('edit_entrego_comprobante').checked = entregoComprobante;
            }
        });
    }
});
</script>

<div id="reloj-fecha" class="reloj-fija"></div>
<?php include("../Helpers/footer.php"); ?>