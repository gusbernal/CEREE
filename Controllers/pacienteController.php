<?php
// Controllers/PacienteController.php
require_once("../Models/Paciente.php");
require_once("../config/conexion.php");

class PacienteController {
    private $modelo;
    
    public function __construct() {
        global $conexion;
        $this->modelo = new Paciente($conexion);
    }
    
    public function procesarAccion($accion) {
        if (method_exists($this, $accion)) {
            call_user_func([$this, $accion]);
        } else {
            $this->listar();
        }
    }
    
    public function listar() {
        $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        $pacientesPorPagina = 10;
        $offset = ($paginaActual - 1) * $pacientesPorPagina;

        if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
            $pacientes = $this->modelo->buscar($_GET['buscar']);
            $totalPacientes = count($pacientes);
        } else {
            $pacientes = $this->modelo->obtenerTodos($pacientesPorPagina, $offset);
            $totalPacientes = $this->modelo->contarTotal();
        }

        $totalPaginas = ceil($totalPacientes / $pacientesPorPagina);

        // Variables para manejo de errores en modales
        $errores = [];
        $modal = null;
        $form_data = [];

        // Verificar si hay errores de validación
        if (isset($_GET['error']) && $_GET['error'] !== 'true') {
            $errores[] = urldecode($_GET['error']);
            $modal = $_GET['modal'] ?? null;
            
            // Recuperar datos del formulario si están en la sesión
            if (isset($_SESSION['form_data'])) {
                $form_data = $_SESSION['form_data'];
                unset($_SESSION['form_data']);
            }
        }

        include('../Views/pacientes.php');
    }

    /**
     * Agrega un nuevo paciente
     */
    public function agregar() {
        $errores = $this->validarDatos($_POST);
        
        if (!empty($errores)) {
            // Guardar datos del formulario en sesión para mostrarlos en el modal
            session_start();
            $_SESSION['form_data'] = $_POST;
            
            $mensaje = urlencode(implode('. ', $errores));
            header("Location: ../Controllers/pacienteController.php?action=listar&error=" . $mensaje . "&modal=agregar");
            exit();
        }

        $datos = [
            'numeroex' => $_POST['numeroex'],
            'nombrecom' => $_POST['nombrecom'],
            'numero1' => $_POST['numero1'],
            'numero2' => $_POST['numero2'],
            'curp' => $_POST['curp'],
            'observaciones' => $_POST['observaciones'] ?? '',
            'entrego_curp' => isset($_POST['entrego_curp']) ? 1 : 0,
            'entrego_ine' => isset($_POST['entrego_ine']) ? 1 : 0,
            'entrego_comprobante' => isset($_POST['entrego_comprobante']) ? 1 : 0
        ];
        
        if ($this->modelo->agregar($datos)) {
            header("Location: ../Controllers/pacienteController.php?added=success");
        } else {
            header("Location: ../Controllers/pacienteController.php?error=true");
        }
        exit();
    }

    /**
     * Edita un paciente
     */
    public function editar() {
        $id = $_POST['id_paciente'] ?? null;
        
        if (!$id) {
            header("Location: ../Controllers/pacienteController.php?error=true");
            exit();
        }

        $errores = $this->validarDatos($_POST, $id);
        
        if (!empty($errores)) {
            // Guardar datos del formulario en sesión para mostrarlos en el modal
            session_start();
            $_SESSION['form_data'] = $_POST;
            
            $mensaje = urlencode(implode('. ', $errores));
            header("Location: ../Controllers/pacienteController.php?action=listar&error=" . $mensaje . "&modal=editar");
            exit();
        }

        $datos = [
            'numeroex' => $_POST['numeroex'],
            'nombrecom' => $_POST['nombrecom'],
            'numero1' => $_POST['numero1'],
            'numero2' => $_POST['numero2'],
            'curp' => $_POST['curp'],
            'observaciones' => $_POST['observaciones'] ?? '',
            'entrego_curp' => isset($_POST['entrego_curp']) ? 1 : 0,
            'entrego_ine' => isset($_POST['entrego_ine']) ? 1 : 0,
            'entrego_comprobante' => isset($_POST['entrego_comprobante']) ? 1 : 0
        ];
        
        if ($this->modelo->actualizar($id, $datos)) {
            header("Location: ../Controllers/pacienteController.php?edited=success");
        } else {
            header("Location: ../Controllers/pacienteController.php?error=true");
        }
        exit();
    }

    /**
     * Valida los datos del formulario
     */
    private function validarDatos($datos, $idPaciente = null) {
        $errores = [];
        
        // Validación de formato del número de expediente
        if (empty($datos['numeroex']) || !preg_match('/^\d+$/', $datos['numeroex'])) {
            $errores[] = "El número de expediente solo puede contener números";
        } else {
            // Validar que el número de expediente no esté duplicado
            if ($this->modelo->existeNumeroExpediente($datos['numeroex'], $idPaciente)) {
                $errores[] = "El número de expediente ya existe en el sistema";
            }
        }
        
        // Validación de formato del nombre
        if (empty($datos['nombrecom']) || !preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/', $datos['nombrecom'])) {
            $errores[] = "El nombre solo puede contener letras y espacios";
        }
        
        // Validación de formato del teléfono 1
        if (empty($datos['numero1']) || !preg_match('/^\d{10}$/', $datos['numero1'])) {
            $errores[] = "El teléfono 1 debe tener exactamente 10 dígitos";
        } else {
            // Validar que el teléfono 1 no esté duplicado
            if ($this->modelo->existeTelefono($datos['numero1'], $idPaciente)) {
                $errores[] = "El teléfono 1 ya existe en el sistema";
            }
        }
        
        // Validación de formato del teléfono 2
        if (empty($datos['numero2']) || !preg_match('/^\d{10}$/', $datos['numero2'])) {
            $errores[] = "El teléfono 2 debe tener exactamente 10 dígitos";
        } else {
            // Validar que el teléfono 2 no esté duplicado
            if ($this->modelo->existeTelefono($datos['numero2'], $idPaciente)) {
                $errores[] = "El teléfono 2 ya existe en el sistema";
            }
        }
        
        // Validar que los teléfonos no sean iguales entre sí
        if (!empty($datos['numero1']) && !empty($datos['numero2']) && $datos['numero1'] === $datos['numero2']) {
            $errores[] = "Los números de teléfono no pueden ser iguales";
        }
        
        // Validación de formato del CURP
        if (empty($datos['curp']) || !preg_match('/^[A-Za-z0-9]{18}$/', $datos['curp'])) {
            $errores[] = "El CURP debe tener exactamente 18 caracteres alfanuméricos";
        } else {
            // Validar que el CURP no esté duplicado
            if ($this->modelo->existeCurp($datos['curp'], $idPaciente)) {
                $errores[] = "El CURP ya existe en el sistema";
            }
        }
        
        return $errores;
    }

    /**
     * Elimina un paciente
     */
    public function eliminar() {
        $id = $_POST['id_paciente'] ?? $_GET['id'] ?? null;
        
        if ($id && $this->modelo->eliminar($id)) {
            header("Location: ../Controllers/pacienteController.php?deleted=success");
        } else {
            header("Location: ../Controllers/pacienteController.php?error=true");
        }
        exit();
    }
    
    /**
     * Bloquea un paciente
     */
    public function bloquear() {
        $id = $_POST['id_paciente'];
        $motivo = $_POST['motivo_bloqueo'] ?? '';
        
        if ($this->modelo->bloquear($id, $motivo)) {
            header("Location: ../Controllers/pacienteController.php?blocked=success");
        } else {
            header("Location: ../Controllers/pacienteController.php?error=true");
        }
        exit();
    }
    
    /**
     * Desbloquea un paciente
     */
    public function desbloquear() {
        $id = $_POST['id_paciente'];
        
        if ($this->modelo->desbloquear($id)) {
            header("Location: ../Controllers/pacienteController.php?unblocked=success");
        } else {
            header("Location: ../Controllers/pacienteController.php?error=true");
        }
        exit();
    }
}

// Procesar solicitudes HTTP
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller = new PacienteController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? 'listar';
        $controller->procesarAccion($accion);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $accion = $_GET['action'] ?? 'listar';
        $controller->procesarAccion($accion);
    }
}