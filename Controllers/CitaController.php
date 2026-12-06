<?php
require_once("../Models/Cita.php");
require_once("../config/conexion.php");

class CitaController {
    private $modelo;
    
    public function __construct() {
        global $conexion;
        $this->modelo = new Cita($conexion);
    }
    
    public function procesarAccion($accion) {
        if (method_exists($this, $accion)) {
            call_user_func([$this, $accion]);
        } else {
            $this->listar();
        }
    }
    // ... código previo sin cambios ...

    public function editarObservaciones() {
        if (!isset($_POST['id_cita'], $_POST['observaciones'])) {
            header("Location: ../Controllers/CitaController.php?error=faltan_datos");
            exit();
        }

        $id = $_POST['id_cita'];
        $observaciones = $_POST['observaciones'];

        if ($this->modelo->actualizarObservaciones($id, $observaciones)) {
            header("Location: ../Controllers/CitaController.php?editado=ok");
        } else {
            header("Location: ../Controllers/CitaController.php?error=editar");
        }
        exit();
    }


  public function listar() {
    $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $citasPorPagina = 10;
    $offset = ($paginaActual - 1) * $citasPorPagina;

    $buscar = $_GET['buscar'] ?? '';
    $id_servicio = $_GET['id_servicio'] ?? '';

    // Obtener las citas según los filtros
    if (!empty($buscar)) {
        $citas = $this->modelo->buscar($buscar);
        $totalCitas = count($citas);
    } elseif (!empty($id_servicio)) {
        // Primero obtener el total de citas para el servicio específico
        $totalCitas = $this->modelo->contarTotalPorServicio($id_servicio);
        // Luego obtener las citas paginadas
        $citas = $this->modelo->filtrarPorServicio($id_servicio, $citasPorPagina, $offset);
    } else {
        $totalCitas = $this->modelo->contarTotal();
        $citas = $this->modelo->obtenerTodas($citasPorPagina, $offset);
    }

    $totalPaginas = ceil($totalCitas / $citasPorPagina);
    $servicios = $this->modelo->obtenerServicios();

    include('../Views/citas.php');
}
public function verificarEstadoPaciente() {
    header('Content-Type: application/json');
    
    $numeroex = $_GET['numeroex'] ?? null;
    if (!$numeroex) {
        echo json_encode([
            'valido' => false, 
            'bloqueado' => false, 
            'mensaje' => 'Número de expediente requerido'
        ]);
        exit();
    }
    
    // Obtener el paciente por número de expediente
    $paciente = $this->modelo->obtenerPacientePorExpediente($numeroex);
    if (!$paciente) {
        echo json_encode([
            'valido' => false, 
            'bloqueado' => false, 
            'mensaje' => 'Paciente no encontrado'
        ]);
        exit();
    }
    
    // Verificar si está bloqueado
    require_once("../Models/Paciente.php");
    global $conexion;
    $modeloPaciente = new Paciente($conexion);
    
    $estaBloqueado = $modeloPaciente->estaBloqueado($paciente['observaciones']);
    
    if ($estaBloqueado) {
        $motivoBloqueo = $modeloPaciente->obtenerMotivoBloqueo($paciente['observaciones']);
        echo json_encode([
            'valido' => false,
            'bloqueado' => true,
            'mensaje' => 'El paciente ' . $paciente['nombrecom'] . ' está BLOQUEADO. Motivo: ' . $motivoBloqueo,
            'paciente' => $paciente
        ]);
        exit();
    }
    
    // Verificar documentos solo si no está bloqueado
    $validacion = $this->modelo->verificarDocumentosPaciente($paciente['id_paciente']);
    echo json_encode([
        'valido' => $validacion['valido'],
        'bloqueado' => false,
        'mensaje' => $validacion['mensaje'],
        'paciente' => $paciente
    ]);
    exit();
}

    public function obtenerPaciente() {
        header('Content-Type: application/json');
        
        $numeroex = $_GET['numeroex'] ?? null;
        if ($numeroex) {
            $paciente = $this->modelo->obtenerPacientePorExpediente($numeroex);
            echo json_encode($paciente ? ['success' => true, 'paciente' => $paciente] : ['success' => false, 'message' => 'Paciente no encontrado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Número de expediente requerido']);
        }
        exit();
    }

    public function obtenerFechasDisponibles() {
        header('Content-Type: application/json');
        $id_servicio = $_GET['id_servicio'] ?? null;
        echo json_encode($id_servicio ? $this->modelo->obtenerFechasDisponibles($id_servicio) : []);
        exit();
    }

    public function obtenerHorariosDisponibles() {
        header('Content-Type: application/json');
        $id_servicio = $_GET['id_servicio'] ?? null;
        $fecha = $_GET['fecha'] ?? null;
        echo json_encode(($id_servicio && $fecha) ? $this->modelo->obtenerHorariosDisponibles($id_servicio, $fecha) : []);
        exit();
    }

    public function agregar() {
        if (!isset($_POST['id_paciente']) && isset($_POST['numeroex'])) {
            $paciente = $this->modelo->obtenerPacientePorExpediente($_POST['numeroex']);
            $_POST['id_paciente'] = $paciente['id_paciente'] ?? null;
        }


  $pacienteCompleto = $this->modelo->obtenerPacientePorId($_POST['id_paciente']);
    if (!$pacienteCompleto) {
        header("Location: ../Controllers/CitaController.php?error=paciente_no_encontrado");
        exit();
    }

    require_once("../Models/Paciente.php");
    global $conexion;
    $modeloPaciente = new Paciente($conexion);
    
    if ($modeloPaciente->estaBloqueado($pacienteCompleto['observaciones'])) {
        $motivoBloqueo = $modeloPaciente->obtenerMotivoBloqueo($pacienteCompleto['observaciones']);
        $mensajeError = urlencode("El paciente está BLOQUEADO y no puede agendar citas. Motivo: " . $motivoBloqueo);
        header("Location: ../Controllers/CitaController.php?error=paciente_bloqueado&mensaje=" . $mensajeError);
        exit();
    }


         // Validar que el paciente tenga todos los documentos
    $validacionDocumentos = $this->modelo->verificarDocumentosPaciente($_POST['id_paciente']);
    
    if (!$validacionDocumentos['valido']) {
        $mensajeError = urlencode($validacionDocumentos['mensaje']);
        header("Location: ../Controllers/CitaController.php?error=documentos_faltantes&mensaje=" . $mensajeError);
        exit();
    }

        $datos = [
            'id_paciente' => $_POST['id_paciente'],
            'id_servicio' => $_POST['id_servicio'],
            'fecha' => $_POST['fecha'],
            'hora_inicio' => $_POST['hora_inicio'],
            'hora_fin' => $_POST['hora_fin'],
            'observaciones' => $_POST['observaciones'] ?? '',
            'estado' => 'agendada'
        ];

        if ($this->modelo->agregar($datos)) {
            header("Location: ../Controllers/CitaController.php?added=success");
        } else {
            header("Location: ../Controllers/CitaController.php?error=horario_ocupado");
        }
        exit();
    }

    public function reprogramar() {
        $id_cita = $_POST['id_cita'];

        $citaAnterior = $this->modelo->obtenerPorId($id_cita);
        if (!$citaAnterior) {
            header("Location: ../Controllers/CitaController.php?error=reprogramar");
            exit();
        }

        $datos = [
            'fecha' => $_POST['fecha'],
            'hora_inicio' => $_POST['hora_inicio'],
            'hora_fin' => $_POST['hora_fin'],
            'comentarios' => $_POST['comentarios'] ?? 'Sin comentario',
            'reprogramada_en' => $citaAnterior['fecha'],
            'fecha_actualizacion' => date('Y-m-d H:i:s'),
            'estado' => 'reprogramada'
        ];

        if ($this->modelo->reprogramar($id_cita, $datos)) {
            header("Location: ../Controllers/CitaController.php?reprogramada=ok");
        } else {
            header("Location: ../Controllers/CitaController.php?error=reprogramar");
        }
        exit();
    }

    public function eliminar() {
        $id = $_POST['id_cita'] ?? $_GET['id'] ?? null;

        if ($id && $this->modelo->eliminar($id)) {
            header("Location: ../Controllers/CitaController.php?deleted=success");
        } else {
            header("Location: ../Controllers/CitaController.php?error=true");
        }
        exit();
    }

// Agregar este método al CitaController.php

public function verificarDocumentos() {
    header('Content-Type: application/json');
    
    $numeroex = $_GET['numeroex'] ?? null;
    if (!$numeroex) {
        echo json_encode(['valido' => false, 'mensaje' => 'Número de expediente requerido']);
        exit();
    }
    
    // Obtener el paciente por número de expediente
    $paciente = $this->modelo->obtenerPacientePorExpediente($numeroex);
    if (!$paciente) {
        echo json_encode(['valido' => false, 'mensaje' => 'Paciente no encontrado']);
        exit();
    }
    
    // Verificar documentos
    $validacion = $this->modelo->verificarDocumentosPaciente($paciente['id_paciente']);
    echo json_encode($validacion);
    exit();
}
}


// Procesar solicitudes HTTP
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller = new CitaController();
    $accion = $_POST['accion'] ?? $_GET['action'] ?? 'listar';
    $controller->procesarAccion($accion);
}
