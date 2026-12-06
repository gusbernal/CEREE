<?php
require_once("../Models/Disponibilidad.php");
require_once("../Models/Servicio.php");

class DisponibilidadController {
    private $disponibilidad;
    private $servicio;
    
    public function __construct() {
        $this->disponibilidad = new Disponibilidad();
        $this->servicio = new Servicio();
    }

    public function index() {
        try {
            $servicios = $this->servicio->obtenerTodosConIconos();
            $mensaje = $this->generarMensajeAlerta();
            include("../Views/disponibilidad.php");
        } catch (Exception $e) {
            error_log("Error en DisponibilidadController::index() - " . $e->getMessage());
            $this->redirigirConError("Error al cargar los servicios");
        }
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigirConError("Método no permitido");
            return;
        }

        try {
            $id_servicio = $_POST['id_servicio'] ?? null;
            $fecha = $_POST['fecha'] ?? null;
            $horas = $_POST['horas'] ?? [];

            // Validar ID y fecha
            if (!$id_servicio || !is_numeric($id_servicio) || !$this->validarFecha($fecha)) {
                $this->redirigirConError("Datos incompletos o inválidos");
                return;
            }

            // Si no hay horas, solo eliminar disponibilidad
            if (empty($horas)) {
                $this->disponibilidad->eliminarDisponibilidadPorFecha($id_servicio, $fecha);
                $this->redirigirConExito("Disponibilidad eliminada correctamente");
                return;
            }

            // Validar formato de horas
            foreach ($horas as $hora) {
                if (!preg_match('/^\d{2}:\d{2}$/', $hora)) {
                    $this->redirigirConError("Formato de hora inválido");
                    return;
                }
            }

            $resultado = $this->disponibilidad->guardarDisponibilidad($id_servicio, $fecha, $horas);

            if ($resultado) {
                $this->redirigirConExito("La disponibilidad fue guardada correctamente");
            } else {
                $this->redirigirConError("No se pudo guardar la disponibilidad");
            }

        } catch (Exception $e) {
            error_log("Error en DisponibilidadController::guardar() - " . $e->getMessage());
            $this->redirigirConError("Error interno del servidor");
        }
    }

    public function obtenerHoras() {
        try {
            $id_servicio = $_GET['id_servicio'] ?? null;
            $fecha = $_GET['fecha'] ?? null;

            if (!$id_servicio || !$fecha) {
                http_response_code(400);
                echo json_encode(['error' => 'Parámetros faltantes']);
                return;
            }

            $horas = $this->disponibilidad->obtenerHorasDisponibles($id_servicio, $fecha);
            header('Content-Type: application/json');
            echo json_encode($horas);

        } catch (Exception $e) {
            error_log("Error en DisponibilidadController::obtenerHoras() - " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error interno del servidor']);
        }
    }

    private function validarFecha($fecha) {
        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        return $fechaObj && $fechaObj->format('Y-m-d') === $fecha;
    }

    private function generarMensajeAlerta() {
        if (isset($_GET['success'])) {
            return '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Éxito:</strong> ' . htmlspecialchars($_GET['mensaje'] ?? 'Operación realizada correctamente') . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>';
        } elseif (isset($_GET['error'])) {
            return '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> ' . htmlspecialchars($_GET['mensaje'] ?? 'Ha ocurrido un error') . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>';
        }

        return "";
    }

    private function redirigirConExito($mensaje) {
        $mensaje_encoded = urlencode($mensaje);
        header("Location: ../Controllers/DisponibilidadController.php?success=1&mensaje={$mensaje_encoded}");
        exit;
    }

    private function redirigirConError($mensaje) {
        $mensaje_encoded = urlencode($mensaje);
        header("Location: ../Controllers/DisponibilidadController.php?error=1&mensaje={$mensaje_encoded}");
        exit;
    }
}

// Manejo de peticiones
if (!empty($_GET['action'])) {
    $controller = new DisponibilidadController();
    $action = $_GET['action'];

    switch ($action) {
        case 'index':
            $controller->index();
            break;
        case 'guardar':
            $controller->guardar();
            break;
        case 'obtenerHoras':
            $controller->obtenerHoras();
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Acción no encontrada']);
            break;
    }
} else {
    $controller = new DisponibilidadController();
    $controller->index();
}
