<?php
require_once '../config/conexion.php';
require_once '../Models/Expedientes.php';

class ExpedientesController {
    private $modelo;

    public function __construct() {
        global $conexion;
        $this->modelo = new Expedientes($conexion);
    }

    public function index() {
        return $this->modelo->obtenerTodos();
    }

    public function obtenerUsuarios() {
        global $conexion;
        $stmt = $conexion->prepare("SELECT * FROM usuarios");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerServicios() {
        global $conexion;
        $stmt = $conexion->prepare("SELECT * FROM servicios");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function prestar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $numeroexp = $_POST['numeroexp'];

            // Buscar el ID del paciente por número de expediente
            global $conexion;
            $stmt = $conexion->prepare("SELECT id_paciente FROM pacientes WHERE numeroex = :numeroex");
            $stmt->execute([':numeroex' => $numeroexp]);
            $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($paciente) {
                // Verificar si el expediente ya está prestado (sin fecha de entrega)
                $stmt_verificar = $conexion->prepare("
                    SELECT COUNT(*) as total 
                    FROM expedientes 
                    WHERE id_paciente = :id_paciente 
                    AND fecha_entrega IS NULL
                ");
                $stmt_verificar->execute([':id_paciente' => $paciente['id_paciente']]);
                $resultado = $stmt_verificar->fetch(PDO::FETCH_ASSOC);

                if ($resultado['total'] > 0) {
                    // El expediente ya está prestado
                    header("Location: ../Views/expedientes.php?error=expediente_ya_prestado");
                    exit();
                }

                // Si no está prestado, proceder con el préstamo
                $data = [
                    'id_paciente' => $paciente['id_paciente'],
                    'id_usuario' => $_POST['id_usuario'],
                    'id_servicio' => $_POST['id_servicio'],
                    'fecha_prestamo' => $_POST['fecha_prestamo'],
                    'fecha_entrega' => null,
                    'observaciones' => $_POST['observaciones']
                ];

                if ($this->modelo->registrar($data)) {
                    header("Location: ../Views/expedientes.php?prestado=success");
                } else {
                    header("Location: ../Views/expedientes.php?error=prestamo_fallido");
                }
            } else {
                header("Location: ../Views/expedientes.php?error=paciente_no_encontrado");
            }
            exit();
        }
    }

    public function devolver() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_expediente'])) {
            if ($this->modelo->marcarComoDevuelto($_POST['id_expediente'])) {
                header("Location: ../Views/expedientes.php?devuelto=success");
            } else {
                header("Location: ../Views/expedientes.php?error=devolucion_fallida");
            }
            exit();
        }
    }

    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_expediente'])) {
            if ($this->modelo->eliminar($_POST['id_expediente'])) {
                header("Location: ../Views/expedientes.php?eliminado=success");
            } else {
                header("Location: ../Views/expedientes.php?error=eliminacion_fallida");
            }
            exit();
        }
    }
}

// Enrutamiento simple según acción
$accion = $_POST['accion'] ?? null;

$controlador = new ExpedientesController();

switch ($accion) {
    case 'prestar':
        $controlador->prestar();
        break;
    case 'devolver':
        $controlador->devolver();
        break;
    case 'eliminar':
        $controlador->eliminar();
        break;
    default:
        // No hace nada
        break;
}
?>