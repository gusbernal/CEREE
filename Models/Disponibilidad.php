<?php
require_once("../config/conexion.php");

class Disponibilidad {
    private $conexion;
    
    public function __construct() {
        global $conexion;
        $this->conexion = $conexion;
    }
    
    /**
     * Guarda la disponibilidad de un servicio para una fecha específica
     * @param int $id_servicio ID del servicio
     * @param string $fecha Fecha en formato Y-m-d
     * @param array $horas Array de horas en formato HH:MM
     * @return bool True si se guardó correctamente, false en caso contrario
     */
    public function guardarDisponibilidad($id_servicio, $fecha, $horas) {
        try {
            // Iniciar transacción
            $this->conexion->beginTransaction();
            
            // Eliminar disponibilidad previa en esa fecha
            $this->eliminarDisponibilidadPorFecha($id_servicio, $fecha);
            
            // Insertar nuevas horas
            foreach ($horas as $hora) {
                if (preg_match('/^\d{2}:\d{2}$/', $hora)) {
                    $hora_inicio = $hora;
                    $hora_fin = date('H:i', strtotime($hora_inicio . ' +1 hour'));
                    
                    $stmt = $this->conexion->prepare("
                        INSERT INTO disponibilidades (id_servicio, fecha, hora_inicio, hora_fin) 
                        VALUES (?, ?, ?, ?)
                    ");
                    
                    $stmt->execute([$id_servicio, $fecha, $hora_inicio, $hora_fin]);
                }
            }
            
            // Confirmar transacción
            $this->conexion->commit();
            return true;
            
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $this->conexion->rollBack();
            error_log("Error en DisponibilidadModel::guardarDisponibilidad() - " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene las horas disponibles para un servicio en una fecha específica
     * @param int $id_servicio ID del servicio
     * @param string $fecha Fecha en formato Y-m-d
     * @return array Array de horas en formato HH:MM
     */
    public function obtenerHorasDisponibles($id_servicio, $fecha) {
        try {
            $stmt = $this->conexion->prepare("
                SELECT hora_inicio 
                FROM disponibilidades 
                WHERE id_servicio = ? AND fecha = ?
                ORDER BY hora_inicio ASC
            ");
            
            $stmt->execute([$id_servicio, $fecha]);
            $horas = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Formatear las horas para que coincidan con el formato en la interfaz de usuario
            $horas_formateadas = array_map(function($hora) {
                // Extraer solo horas y minutos de la hora completa (HH:MM:SS)
                return substr($hora, 0, 5);
            }, $horas);
            
            return $horas_formateadas;
            
        } catch (Exception $e) {
            error_log("Error en Disponibilidad::obtenerHorasDisponibles() - " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene toda la disponibilidad de un servicio
     * @param int $id_servicio ID del servicio
     * @return array Array con toda la disponibilidad del servicio
     */
    public function obtenerDisponibilidadCompleta($id_servicio) {
        try {
            $stmt = $this->conexion->prepare("
                SELECT * 
                FROM disponibilidades 
                WHERE id_servicio = ?
                ORDER BY fecha ASC, hora_inicio ASC
            ");
            
            $stmt->execute([$id_servicio]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en Disponibilidad::obtenerDisponibilidadCompleta() - " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene la disponibilidad de todos los servicios para una fecha específica
     * @param string $fecha Fecha en formato Y-m-d
     * @return array Array con la disponibilidad de todos los servicios
     */
    public function obtenerDisponibilidadPorFecha($fecha) {
        try {
            $stmt = $this->conexion->prepare("
                SELECT d.*, s.nombre as servicio_nombre
                FROM disponibilidades d
                INNER JOIN servicios s ON d.id_servicio = s.id_servicio
                WHERE d.fecha = ?
                ORDER BY s.nombre ASC, d.hora_inicio ASC
            ");
            
            $stmt->execute([$fecha]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en DisponibilidadModel::obtenerDisponibilidadPorFecha() - " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Verifica si existe disponibilidad para un servicio en una fecha y hora específica
     * @param int $id_servicio ID del servicio
     * @param string $fecha Fecha en formato Y-m-d
     * @param string $hora Hora en formato HH:MM
     * @return bool True si existe disponibilidad, false en caso contrario
     */
    public function existeDisponibilidad($id_servicio, $fecha, $hora) {
        try {
            $stmt = $this->conexion->prepare("
                SELECT COUNT(*) 
                FROM disponibilidades 
                WHERE id_servicio = ? AND fecha = ? AND hora_inicio = ?
            ");
            
            $stmt->execute([$id_servicio, $fecha, $hora]);
            return $stmt->fetchColumn() > 0;
            
        } catch (Exception $e) {
            error_log("Error en Disponibilidad::existeDisponibilidad() - " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Elimina la disponibilidad de un servicio para una fecha específica
     * @param int $id_servicio ID del servicio
     * @param string $fecha Fecha en formato Y-m-d
     * @return bool True si se eliminó correctamente, false en caso contrario
     */
    public function eliminarDisponibilidadPorFecha($id_servicio, $fecha) {
        try {
            $stmt = $this->conexion->prepare("
                DELETE FROM disponibilidades 
                WHERE id_servicio = ? AND fecha = ?
            ");
            
            return $stmt->execute([$id_servicio, $fecha]);
            
        } catch (Exception $e) {
            error_log("Error en Disponibilidad::eliminarDisponibilidadPorFecha() - " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Elimina una disponibilidad específica
     * @param int $id ID de la disponibilidad
     * @return bool True si se eliminó correctamente, false en caso contrario
     */
    public function eliminarDisponibilidad($id_disponibilidad) {
        try {
            $stmt = $this->conexion->prepare("DELETE FROM disponibilidades WHERE id_disponibilidad = ?");
            return $stmt->execute([$id_disponibilidad]);
            
        } catch (Exception $e) {
            error_log("Error en Disponibilidad::eliminarDisponibilidad() - " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene estadísticas de disponibilidad
     * @return array Array con estadísticas
     */
    public function obtenerEstadisticas() {
        try {
            $stmt = $this->conexion->prepare("
                SELECT 
                    COUNT(DISTINCT id_servicio) as total_servicios_con_disponibilidad,
                    COUNT(DISTINCT fecha) as total_fechas_disponibles,
                    COUNT(*) as total_slots_disponibles
                FROM disponibilidades
            ");
            
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en Disponibilidad::obtenerEstadisticas() - " . $e->getMessage());
            return [
                'total_servicios_con_disponibilidad' => 0,
                'total_fechas_disponibles' => 0,
                'total_slots_disponibles' => 0
            ];
        }
    }
}