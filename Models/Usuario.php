<?php
// Model/Usuario.php
class Usuario {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    public function validarCredenciales($usuario, $contrasena) {
        try {
            $sql = "SELECT id_usuario, nombrecompleto, usuario FROM usuarios WHERE usuario = :usuario AND contrasena = :contrasena";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error en validación de credenciales: " . $e->getMessage());
            return false;
        }
    }
    
    public function obtenerUsuario($id_usuario) {
        try {
            $sql = "SELECT id_usuario, nombrecompleto, usuario FROM usuarios WHERE id_usuario = :id_usuario";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuario: " . $e->getMessage());
            return false;
        }
    }
}
?>