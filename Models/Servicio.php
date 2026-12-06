<?php
require_once("../config/conexion.php");

class Servicio {
    private $conexion;

    // Mapeo de servicios a iconos Font Awesome
    private $iconos_servicios = [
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
        'rehabilitación' => 'fa-regular fa-calendar-check',
        'rehabilitacion' => 'fa-regular fa-calendar-check',
        'pediatria' => 'fa-solid fa-baby',
        'pediatría' => 'fa-solid fa-baby',
        'ginecologia' => 'fa-solid fa-venus',
        'ginecología' => 'fa-solid fa-venus',
        'dermatologia' => 'fa-solid fa-allergies',
        'dermatología' => 'fa-solid fa-allergies',
        'cardiologia' => 'fa-solid fa-heart-pulse',
        'cardiología' => 'fa-solid fa-heart-pulse',
        'oftalmologia' => 'fa-solid fa-eye',
        'oftalmología' => 'fa-solid fa-eye',
        'medicina general' => 'fa-solid fa-stethoscope',
        'médico general' => 'fa-solid fa-stethoscope',
        'medico general' => 'fa-solid fa-stethoscope',
        'consulta' => 'fa-solid fa-notes-medical',
        'laboratorio' => 'fa-solid fa-flask',
        'radiologia' => 'fa-solid fa-x-ray',
        'radiología' => 'fa-solid fa-x-ray',
        'traumatologia' => 'fa-solid fa-bone',
        'traumatología' => 'fa-solid fa-bone',
        'ortopedia' => 'fa-solid fa-crutch',
        'certificado' => 'fa-regular fa-calendar-check',
        'genética' => 'fa-solid fa-dna',
        'genetica' => 'fa-solid fa-dna'
    ];

    public function __construct() {
        global $conexion;
        $this->conexion = $conexion;
    }

    public function obtenerTodos() {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM servicios ORDER BY nombre ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en Servicio::obtenerTodos() - " . $e->getMessage());
            return [];
        }
    }

    public function obtenerTodosConIconos() {
        try {
            $servicios = $this->obtenerTodos();
            foreach ($servicios as &$servicio) {
                $servicio['icono'] = $this->obtenerIcono($servicio['nombre']);
            }
            return $servicios;
        } catch (Exception $e) {
            error_log("Error en Servicio::obtenerTodosConIconos() - " . $e->getMessage());
            return [];
        }
    }

    public function obtenerPorId($id) {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM servicios WHERE id_servicio = ?");
            $stmt->execute([$id]);
            $servicio = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($servicio) {
                $servicio['icono'] = $this->obtenerIcono($servicio['nombre']);
            }
            return $servicio;
        } catch (Exception $e) {
            error_log("Error en Servicio::obtenerPorId() - " . $e->getMessage());
            return false;
        }
    }

    public function buscarPorNombre($nombre) {
        try {
            $stmt = $this->conexion->prepare("
                SELECT * FROM servicios 
                WHERE nombre LIKE ? 
                ORDER BY nombre ASC
            ");
            $stmt->execute(['%' . $nombre . '%']);
            $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($servicios as &$servicio) {
                $servicio['icono'] = $this->obtenerIcono($servicio['nombre']);
            }

            return $servicios;
        } catch (Exception $e) {
            error_log("Error en Servicio::buscarPorNombre() - " . $e->getMessage());
            return [];
        }
    }

    private function obtenerIcono($nombreServicio) {
        $nombreServicio = mb_strtolower($nombreServicio);
        foreach ($this->iconos_servicios as $clave => $icono) {
            if (strpos($nombreServicio, $clave) !== false) {
                return $icono;
            }
        }
        return $this->iconos_servicios['default'];
    }
}
