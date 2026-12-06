<?php
include("../Helpers/header.php");
?>

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://npmcdn.com/flatpickr/dist/l10n/es.css">

<div class="container-fluid mt-4 px-4">
    <h4 class="text-dark mb-4">
        <i class="fas fa-list-alt me-2"></i>Listas de Citas por Fecha
    </h4>

    <?php
    // Mostrar mensajes de alerta
    if (isset($_GET['mensaje']) && isset($_GET['tipo'])) {
        $mensaje = $_GET['mensaje'];
        $tipo = $_GET['tipo'];
        
        $clases = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        
        $iconos = [
            'success' => 'fas fa-check-circle',
            'error' => 'fas fa-exclamation-triangle',
            'warning' => 'fas fa-exclamation-circle',
            'info' => 'fas fa-info-circle'
        ];
        
        $claseAlerta = $clases[$tipo] ?? 'alert-info';
        $icono = $iconos[$tipo] ?? 'fas fa-info-circle';
        
        echo "<div class='alert $claseAlerta alert-dismissible fade show' role='alert'>
                <i class='$icono me-2'></i>
                $mensaje
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
    ?>

    <!-- Formulario para seleccionar fecha -->
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header text-white" style="background-color: #6c1232;">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day me-2"></i>Generar Lista de Citas
                    </h5>
                </div>
                <div class="card-body">
                    <form id="formGenerarLista" method="GET" action="../Controllers/ListaController.php">
                        <input type="hidden" name="action" value="generarPDFLista">
                        
                        <div class="mb-3">
                            <label for="fecha_lista" class="form-label">
                                <i class="fas fa-calendar me-2"></i>Seleccionar Fecha
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="fecha_lista" 
                                   name="fecha" 
                                   placeholder="Selecciona una fecha"
                                   required
                                   style="border: 1px solid #6c1232;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-info-circle me-2"></i>Información
                            </label>
                            <div class="alert alert-info">
                                <small>
                                    <i class="fas fa-lightbulb me-1"></i>
                                    Se generará un PDF con todas las citas agendadas para la fecha seleccionada, 
                                    organizadas por servicio.
                                </small>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" 
                                    class="btn text-white d-flex align-items-center justify-content-center"
                                    style="background-color: #6c1232; padding: 12px;">
                                <i class="fas fa-file-pdf me-2"></i>
                                Descargar Lista en PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<script>
    // Configurar calendario
    flatpickr("#fecha_lista", {
        dateFormat: "Y-m-d",
        minDate: new Date().fp_incr(-1), // Desde ayer
        maxDate: new Date(new Date().getFullYear(), 11, 31), // Hasta el 31 de diciembre del año actual
        disable: [
            function(date) {
                // Bloquear fechas antes de ayer
                const hoy = new Date();
                hoy.setHours(0,0,0,0);
                const ayer = new Date(hoy);
                ayer.setDate(hoy.getDate() - 1);
                return date < ayer; 
            }
        ],
        locale: "es"
    });

    // Auto-ocultar alertas
    setTimeout(function() {
        const alerta = document.querySelector('.alert');
        if (alerta) {
            alerta.style.opacity = '0';
            setTimeout(() => {
                alerta.style.display = 'none';
            }, 500);
        }
    }, 5000);
</script>

<?php include("../Helpers/footer.php"); ?>
