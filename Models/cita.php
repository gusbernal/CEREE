<?php
// Models/Cita.php
class Cita {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function obtenerTodas($limite, $offset) {
        $stmt = $this->conexion->prepare("
SELECT c.*, p.nombrecom, p.numero1, p.numero2, p.numeroex, s.nombre as nombre_servicio 
            FROM citas c 
            LEFT JOIN pacientes p ON c.id_paciente = p.id_paciente 
            LEFT JOIN servicios s ON c.id_servicio = s.id_servicio 
            ORDER BY c.fecha DESC, c.hora_inicio DESC
            LIMIT :limite OFFSET :offset
        ");
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarTotal() {
        $stmt = $this->conexion->prepare("SELECT COUNT(*) AS total FROM citas");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function buscar($texto) {
        $busqueda = "%$texto%";
        $stmt = $this->conexion->prepare("
SELECT c.*, p.nombrecom, p.numero1, p.numero2, p.numeroex, s.nombre as nombre_servicio 
            FROM citas c 
            LEFT JOIN pacientes p ON c.id_paciente = p.id_paciente 
            LEFT JOIN servicios s ON c.id_servicio = s.id_servicio 
            WHERE p.numeroex LIKE :busqueda OR p.nombrecom LIKE :busqueda
            ORDER BY c.fecha DESC, c.hora_inicio DESC
        ");
        $stmt->bindParam(':busqueda', $busqueda);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPacientePorExpediente($numeroex) {
        $stmt = $this->conexion->prepare("SELECT * FROM pacientes WHERE numeroex = :numeroex");
        $stmt->bindParam(':numeroex', $numeroex);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerHorariosDisponibles($id_servicio, $fecha) {
        $stmt = $this->conexion->prepare("
            SELECT hora_inicio, hora_fin 
            FROM disponibilidades 
            WHERE id_servicio = :id_servicio AND fecha = :fecha
        ");
        $stmt->bindParam(':id_servicio', $id_servicio);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        $disponibilidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt2 = $this->conexion->prepare("
            SELECT hora_inicio 
            FROM citas 
            WHERE id_servicio = :id_servicio AND fecha = :fecha AND estado != 'cancelada'
        ");
        $stmt2->bindParam(':id_servicio', $id_servicio);
        $stmt2->bindParam(':fecha', $fecha);
        $stmt2->execute();
        $citasAgendadas = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        $horariosLibres = [];
        foreach ($disponibilidades as $disponible) {
            $ocupado = false;
            foreach ($citasAgendadas as $agendada) {
                if ($disponible['hora_inicio'] == $agendada['hora_inicio']) {
                    $ocupado = true;
                    break;
                }
            }
            if (!$ocupado) {
                $horariosLibres[] = $disponible;
            }
        }

        return $horariosLibres;
    }

   public function obtenerFechasDisponibles($id_servicio) {
    $stmt = $this->conexion->prepare("
        SELECT DISTINCT fecha 
        FROM disponibilidades 
        WHERE id_servicio = :id_servicio 
        AND YEAR(fecha) = YEAR(CURDATE())
        AND MONTH(fecha) = MONTH(CURDATE())
        ORDER BY fecha
    ");
    $stmt->bindParam(':id_servicio', $id_servicio);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}


    public function agregar($datos) {
        $horariosDisponibles = $this->obtenerHorariosDisponibles($datos['id_servicio'], $datos['fecha']);
        $horarioLibre = false;

        foreach ($horariosDisponibles as $horario) {
            if ($horario['hora_inicio'] == $datos['hora_inicio']) {
                $horarioLibre = true;
                break;
            }
        }

        if (!$horarioLibre) {
            return false;
        }

        $stmt = $this->conexion->prepare("
            INSERT INTO citas (id_paciente, id_servicio, fecha, hora_inicio, hora_fin, estado, observaciones) 
            VALUES (:id_paciente, :id_servicio, :fecha, :hora_inicio, :hora_fin, :estado, :observaciones)
        ");

        return $stmt->execute([
            ':id_paciente' => $datos['id_paciente'],
            ':id_servicio' => $datos['id_servicio'],
            ':fecha' => $datos['fecha'],
            ':hora_inicio' => $datos['hora_inicio'],
            ':hora_fin' => $datos['hora_fin'],
            ':estado' => $datos['estado'] ?? 'agendada',
            ':observaciones' => $datos['observaciones'] ?? ''
        ]);
    }

    public function actualizarEstado($id, $estado) {
        $stmt = $this->conexion->prepare("UPDATE citas SET estado = :estado WHERE id_cita = :id");
        return $stmt->execute([':estado' => $estado, ':id' => $id]);
    }

    public function cancelar($id) {
        return $this->actualizarEstado($id, 'cancelada');
    }

    public function obtenerPorId($id) {
        $stmt = $this->conexion->prepare("
            SELECT c.*, p.nombrecom, p.numero1, p.numero2, p.numeroex, s.nombre as nombre_servicio 
            FROM citas c 
            LEFT JOIN pacientes p ON c.id_paciente = p.id_paciente 
            LEFT JOIN servicios s ON c.id_servicio = s.id_servicio 
            WHERE c.id_cita = :id
        ");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM citas WHERE id_cita = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function obtenerServicios() {
        $stmt = $this->conexion->prepare("SELECT * FROM servicios ORDER BY nombre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reprogramar($id_cita, $datos) {
        try {
            $stmt = $this->conexion->prepare("
                UPDATE citas 
                SET 
                    fecha = :fecha,
                    hora_inicio = :hora_inicio,
                    hora_fin = :hora_fin,
                    comentarios = :comentarios,
                    reprogramada_en = :reprogramada_en,
                    fecha_actualizacion = :fecha_actualizacion,
                    estado = :estado
                WHERE id_cita = :id_cita
            ");

            return $stmt->execute([
                ':fecha' => $datos['fecha'],
                ':hora_inicio' => $datos['hora_inicio'],
                ':hora_fin' => $datos['hora_fin'],
                ':comentarios' => $datos['comentarios'],
                ':reprogramada_en' => $datos['reprogramada_en'],
                ':fecha_actualizacion' => $datos['fecha_actualizacion'],
                ':estado' => $datos['estado'],
                ':id_cita' => $id_cita
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

public function filtrarPorServicio($id_servicio, $limite, $offset) {
    $stmt = $this->conexion->prepare("
        SELECT c.*, p.nombrecom, p.numero1, p.numero2, p.numeroex, s.nombre as nombre_servicio 
        FROM citas c 
        LEFT JOIN pacientes p ON c.id_paciente = p.id_paciente 
        LEFT JOIN servicios s ON c.id_servicio = s.id_servicio 
        WHERE c.id_servicio = :id_servicio
        ORDER BY c.fecha DESC, c.hora_inicio DESC
        LIMIT :limite OFFSET :offset
    ");
    $stmt->bindParam(':id_servicio', $id_servicio, PDO::PARAM_INT);
    $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function contarTotalPorServicio($id_servicio) {
    $stmt = $this->conexion->prepare("SELECT COUNT(*) AS total FROM citas WHERE id_servicio = :id_servicio");
    $stmt->bindParam(':id_servicio', $id_servicio, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

public function verificarDocumentosPaciente($id_paciente) {
    $stmt = $this->conexion->prepare("
        SELECT 
            entrego_curp, 
            entrego_ine, 
            entrego_comprobante,
            nombrecom
        FROM pacientes 
        WHERE id_paciente = :id_paciente
    ");
    $stmt->bindParam(':id_paciente', $id_paciente);
    $stmt->execute();
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$paciente) {
        return [
            'valido' => false,
            'mensaje' => 'Paciente no encontrado'
        ];
    }
    
    $documentosFaltantes = [];
    
    if (!$paciente['entrego_curp']) {
        $documentosFaltantes[] = 'CURP';
    }
    
    if (!$paciente['entrego_ine']) {
        $documentosFaltantes[] = 'INE';
    }
    
    if (!$paciente['entrego_comprobante']) {
        $documentosFaltantes[] = 'Comprobante de domicilio';
    }
    
    if (empty($documentosFaltantes)) {
        return [
            'valido' => true,
            'mensaje' => 'Todos los documentos están completos'
        ];
    } else {
        $mensaje = 'El paciente ' . $paciente['nombrecom'] . ' no ha entregado: ' . implode(', ', $documentosFaltantes);
        return [
            'valido' => false,
            'mensaje' => $mensaje
        ];
    }
}

public function obtenerPacientePorId($id_paciente) {
    $stmt = $this->conexion->prepare("SELECT * FROM pacientes WHERE id_paciente = :id_paciente");
    $stmt->bindParam(':id_paciente', $id_paciente);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



    public function actualizarObservaciones($id_cita, $observaciones) {
        $stmt = $this->conexion->prepare("UPDATE citas SET observaciones = :observaciones WHERE id_cita = :id_cita");
        return $stmt->execute([
            ':observaciones' => $observaciones,
            ':id_cita' => $id_cita
        ]);
    }
}
