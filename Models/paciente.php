<?php
// Models/Paciente.php
class Paciente {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    /**
     * Obtiene todos los pacientes con paginación
     */
    public function obtenerTodos($limite, $offset) {
        $stmt = $this->conexion->prepare("SELECT * FROM pacientes LIMIT :limite OFFSET :offset");
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Cuenta el total de pacientes
     */
    public function contarTotal() {
        $stmt = $this->conexion->prepare("SELECT COUNT(*) AS total FROM pacientes");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    /**
     * Busca pacientes por texto
     */
    public function buscar($texto) {
        $busqueda = "%$texto%";
        $stmt = $this->conexion->prepare("SELECT * FROM pacientes WHERE 
                                          nombrecom LIKE :busqueda OR 
                                          numeroex LIKE :busqueda OR 
                                          curp LIKE :busqueda");
        $stmt->bindParam(':busqueda', $busqueda);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene un paciente por ID
     */
    public function obtenerPorId($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM pacientes WHERE id_paciente = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Agrega un nuevo paciente
     */
    public function agregar($datos) {
        $stmt = $this->conexion->prepare("INSERT INTO pacientes 
                                         (numeroex, nombrecom, numero1, numero2, curp, observaciones, 
                                          entrego_curp, entrego_ine, entrego_comprobante) 
                                         VALUES 
                                         (:numeroex, :nombrecom, :numero1, :numero2, :curp, :observaciones, 
                                          :entrego_curp, :entrego_ine, :entrego_comprobante)");
        
        return $stmt->execute([
            ':numeroex' => $datos['numeroex'],
            ':nombrecom' => $datos['nombrecom'],
            ':numero1' => $datos['numero1'],
            ':numero2' => $datos['numero2'],
            ':curp' => $datos['curp'],
            ':observaciones' => $datos['observaciones'],
            ':entrego_curp' => $datos['entrego_curp'] ?? 0,
            ':entrego_ine' => $datos['entrego_ine'] ?? 0,
            ':entrego_comprobante' => $datos['entrego_comprobante'] ?? 0
        ]);
    }
    
    /**
     * Actualiza un paciente existente
     */
    public function actualizar($id, $datos) {
        $stmt = $this->conexion->prepare("UPDATE pacientes SET 
                                         numeroex = :numeroex, 
                                         nombrecom = :nombrecom, 
                                         numero1 = :numero1, 
                                         numero2 = :numero2, 
                                         curp = :curp, 
                                         observaciones = :observaciones, 
                                         entrego_curp = :entrego_curp, 
                                         entrego_ine = :entrego_ine, 
                                         entrego_comprobante = :entrego_comprobante
                                         WHERE id_paciente = :id");
        
        return $stmt->execute([
            ':id' => $id,
            ':numeroex' => $datos['numeroex'],
            ':nombrecom' => $datos['nombrecom'],
            ':numero1' => $datos['numero1'],
            ':numero2' => $datos['numero2'],
            ':curp' => $datos['curp'],
            ':observaciones' => $datos['observaciones'],
            ':entrego_curp' => $datos['entrego_curp'] ?? 0,
            ':entrego_ine' => $datos['entrego_ine'] ?? 0,
            ':entrego_comprobante' => $datos['entrego_comprobante'] ?? 0
        ]);
    }
    
    /**
     * Elimina un paciente
     */
    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM pacientes WHERE id_paciente = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Bloquea un paciente agregando [BLOQUEADO] al inicio de las observaciones
     */
    public function bloquear($id, $motivo) {
        // Obtener las observaciones actuales
        $paciente = $this->obtenerPorId($id);
        $observacionesActuales = $paciente['observaciones'] ?? '';
        
        // Si ya está bloqueado, no hacer nada
        if (strpos($observacionesActuales, '[BLOQUEADO]') === 0) {
            return false;
        }
        
        // Crear la nueva observación con el motivo del bloqueo
        $nuevasObservaciones = '[BLOQUEADO] ' . $motivo;
        if (!empty($observacionesActuales)) {
            $nuevasObservaciones .= ' | ' . $observacionesActuales;
        }
        
        $stmt = $this->conexion->prepare("UPDATE pacientes SET observaciones = :observaciones WHERE id_paciente = :id");
        return $stmt->execute([
            ':id' => $id,
            ':observaciones' => $nuevasObservaciones
        ]);
    }

    /**
     * Verifica si existe un número de expediente duplicado
     */
    public function existeNumeroExpediente($numeroex, $idPaciente = null) {
        try {
            $sql = "SELECT COUNT(*) FROM pacientes WHERE numeroex = ?";
            $params = [$numeroex];
            
            // Si es una edición, excluir el paciente actual
            if ($idPaciente) {
                $sql .= " AND id_paciente != ?";
                $params[] = $idPaciente;
            }
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar número de expediente: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verifica si existe un teléfono duplicado
     */
    public function existeTelefono($telefono, $idPaciente = null) {
        try {
            $sql = "SELECT COUNT(*) FROM pacientes WHERE (numero1 = ? OR numero2 = ?)";
            $params = [$telefono, $telefono];
            
            // Si es una edición, excluir el paciente actual
            if ($idPaciente) {
                $sql .= " AND id_paciente != ?";
                $params[] = $idPaciente;
            }
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar teléfono: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verifica si existe un CURP duplicado
     */
    public function existeCurp($curp, $idPaciente = null) {
        try {
            $sql = "SELECT COUNT(*) FROM pacientes WHERE curp = ?";
            $params = [$curp];
            
            // Si es una edición, excluir el paciente actual
            if ($idPaciente) {
                $sql .= " AND id_paciente != ?";
                $params[] = $idPaciente;
            }
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar CURP: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Desbloquea un paciente removiendo [BLOQUEADO] de las observaciones
     */
    public function desbloquear($id) {
        // Obtener las observaciones actuales
        $paciente = $this->obtenerPorId($id);
        $observacionesActuales = $paciente['observaciones'] ?? '';
        
        // Si no está bloqueado, no hacer nada
        if (strpos($observacionesActuales, '[BLOQUEADO]') !== 0) {
            return false;
        }
        
        // Remover la parte de [BLOQUEADO] y el motivo
        $nuevasObservaciones = '';
        if (strpos($observacionesActuales, ' | ') !== false) {
            // Si hay observaciones adicionales después del bloqueo
            $partes = explode(' | ', $observacionesActuales, 2);
            $nuevasObservaciones = $partes[1];
        }
        
        $stmt = $this->conexion->prepare("UPDATE pacientes SET observaciones = :observaciones WHERE id_paciente = :id");
        return $stmt->execute([
            ':id' => $id,
            ':observaciones' => $nuevasObservaciones
        ]);
    }
    
    /**
     * Verifica si un paciente está bloqueado
     */
    public function estaBloqueado($observaciones) {
        return strpos($observaciones, '[BLOQUEADO]') === 0;
    }
    
    /**
     * Obtiene el motivo del bloqueo
     */
    public function obtenerMotivoBloqueo($observaciones) {
        if (!$this->estaBloqueado($observaciones)) {
            return '';
        }
        
        // Extraer el motivo entre [BLOQUEADO] y el primer |
        $texto = substr($observaciones, 11); // Remover "[BLOQUEADO] "
        if (strpos($texto, ' | ') !== false) {
            return explode(' | ', $texto)[0];
        }
        return $texto;
    }
}