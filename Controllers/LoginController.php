<?php
class LoginController {
    private $usuarioModel;
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
        require_once(__DIR__ . '/../Models/Usuario.php');
        $this->usuarioModel = new Usuario($conexion);
    }

    public function mostrarLogin() {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: /creed/Views/panel.php'); 
            exit();
        }

        $error = '';
        if (isset($_SESSION['error'])) {
            $error = $_SESSION['error'];
            unset($_SESSION['error']);
        }

        include __DIR__ . '/../Views/login.php'; 
    }

    public function procesarLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = trim($_POST['usuario'] ?? '');
            $contrasena = trim($_POST['contrasena'] ?? '');

            if (empty($usuario) || empty($contrasena)) {
                $_SESSION['error'] = 'Por favor, complete todos los campos';
                header('Location: /creed/index.php'); 
                exit();
            }

            $datosUsuario = $this->usuarioModel->validarCredenciales($usuario, $contrasena);

            if ($datosUsuario) {
                $_SESSION['usuario_id'] = $datosUsuario['id_usuario'];
                $_SESSION['usuario_nombre'] = $datosUsuario['nombrecompleto'];
                $_SESSION['usuario_login'] = $datosUsuario['usuario'];
                $_SESSION['logged_in'] = true;

                header('Location: /creed/Views/panel.php'); 
                exit();
            } else {
                $_SESSION['error'] = 'Usuario o contraseña incorrectos';
                header('Location: /creed/index.php'); 
                exit();
            }
        }
    }

    public function logout() {
        $_SESSION = array();

        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time()-42000, '/');
        }

        session_destroy();

        header('Location: /creed/index.php');
        exit();
    }

    public function verificarSesion() {
        if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['logged_in'])) {
            $_SESSION['error'] = 'Debe iniciar sesión para acceder a esta página';
            header('Location: /creed/index.php'); 
            exit();
        }
        return true;

    }

    
}
?>
