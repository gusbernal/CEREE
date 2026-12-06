<?php
class Expedientes {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function obtenerTodos() {
        $sql = "SELECT e.*, 
                       p.numeroex, 
                       u.nombrecompleto AS nombre_usuario, 
                       s.nombre AS nombre_servicio
                FROM expedientes e
                INNER JOIN pacientes p ON e.id_paciente = p.id_paciente
                INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
                INNER JOIN servicios s ON e.id_servicio = s.id_servicio
                ORDER BY e.fecha_prestamo DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($data) {
        $sql = "INSERT INTO expedientes (id_paciente, id_usuario, id_servicio, fecha_prestamo, fecha_entrega, observaciones)
                VALUES (:id_paciente, :id_usuario, :id_servicio, :fecha_prestamo, :fecha_entrega, :observaciones)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute($data);
    }

    public function marcarComoDevuelto($id_expediente) {
        $sql = "UPDATE expedientes SET fecha_entrega = NOW() WHERE id_expediente = :id";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([':id' => $id_expediente]);
    }

    public function eliminar($id_expediente) {
        $sql = "DELETE FROM expedientes WHERE id_expediente = :id";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([':id' => $id_expediente]);
    }
}
?>