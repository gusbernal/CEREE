<?php
session_start();
require_once(__DIR__ . '/../Config/conexion.php');
require_once(__DIR__ . '/../Controllers/LoginController.php');

$loginController = new LoginController($conexion);
$loginController->verificarSesion(); // ⛔ Evita acceso sin login
?>


<?php include("../Helpers/header.php");?>



<?php include("../Helpers/footer.php"); ?>

