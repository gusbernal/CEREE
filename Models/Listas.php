<?php
class Listas {
    private $db;
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function obtenerCitasPorFechaYServicio($fecha) {
        $sql = "SELECT s.nombre AS servicio, c.hora_inicio, p.nombrecom, p.numeroex
        FROM citas c
        INNER JOIN pacientes p ON c.id_paciente = p.id_paciente
        INNER JOIN servicios s ON c.id_servicio = s.id_servicio
        WHERE c.fecha = ? AND c.estado != 'cancelada'
        ORDER BY s.nombre, c.hora_inicio";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$fecha]);
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Para depuración - puedes comentar estas líneas después
        error_log("Consulta SQL: " . $sql);
        error_log("Fecha buscada: " . $fecha);
        error_log("Datos obtenidos: " . print_r($datos, true));

        $agrupado = [];
        foreach ($datos as $row) {
            $agrupado[$row['servicio']][] = $row;
        }
        
        // Para depuración
        error_log("Datos agrupados: " . print_r($agrupado, true));
        
        return $agrupado;
    }
}
?>