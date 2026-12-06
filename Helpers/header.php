
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" type="image/x-icon" href="../Assets/img/logo.svg">
  <title>Plataforma Digital De Control De Citas</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fontisto@3.0.4/css/fontisto.min.css">
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css">
<!-- Regular Straight (fi-rs) -->
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css">

<!-- Solid Straight (fi-ss) -->
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-straight/css/uicons-solid-straight.css">

<!-- Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- Font Awesome para iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --color-primario: #6c1232; /* Color burdeos actualizado */
        --color-secundario: #6c1232; /* Botones también en color burdeos */
        --color-texto: #333333;
        --color-texto-claro: #FFFFFF; /* Color blanco para texto sobre fondos oscuros */
        --color-fondo: #FFFFFF;
        --color-borde: #E0E0E0;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    h4.text-dark {
        color: var(--color-texto) !important;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
        border: none;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
        height: 100%;
        background-color: var(--color-fondo);
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    
    .card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .servicio-icono {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: var(--color-secundario); /* Color burdeos para iconos */
    }
    
    .btn-editar {
        background-color: var(--color-secundario);
        border-color: var(--color-secundario);
        color: white !important; /* Texto blanco forzado */
        width: 100%;
        padding: 0.6rem 1rem;
        border-radius: 5px;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    
    .btn-editar:hover {
        background-color: #5b0f2a; /* Un tono más oscuro para hover */
        border-color: #5b0f2a;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(108, 18, 50, 0.3);
    }
    
    .card-title {
        font-weight: 600;
        margin-bottom: 1rem;
        color: var(--color-texto);
        text-align: center;
    }
    
    /* Estilos para el modal */
    .modal-header {
        background-color: var(--color-primario);
        color: var(--color-texto-claro); /* Texto blanco */
        border-radius: 0;
    }
    
    .modal-title {
        font-weight: 500;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-footer .btn-success {
        background-color: var(--color-primario);
        border-color: var(--color-primario);
        color: var(--color-texto-claro); /* Texto blanco */
    }
    
    .modal-footer .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
    
    /* Estilos para las etiquetas y cajas de selección */
    .form-check-input:checked {
        background-color: var(--color-secundario);
        border-color: var(--color-secundario);
    }
</style>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      /* Agregamos padding-top para compensar el header fijo */
      padding-top: 60px;
    }

    /* ====== NUEVO HEADER SUPERIOR ====== */
    .top-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: linear-gradient(135deg, #8B1538 0%,  #8B1538 50%, #8B1538 100%);
      color: white;
      padding: 6px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      z-index: 1001;
      height: 60px;
    }

    .top-header-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .top-logos-container {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .top-estado-logo {
      height: 35px;
    }

    .top-estado-text {
      font-size: 9px;
      text-align: left;
      line-height: 1.2;
      font-weight: 500;
    }

    .top-center-title {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      flex: 1;
      max-width: 60%;
    }

    .top-system-name {
      font-size: 13px;
      font-weight: bold;
      color: #fff;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
      line-height: 1.3;
    }

    .top-system-description {
      font-size: 11px;
      color: #f0f0f0;
      margin-top: 2px;
      font-weight: 400;
    }

    .top-header-right {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 120px;
      justify-content: flex-end;
    }

    .sidebar {
      width: 200px;
      height: calc(100vh - 60px); /* Ajustamos la altura para compensar el header */
      position: fixed;
      top: 60px; /* Posicionamos debajo del header */
      background-color:  #8B1538;
      color: #fff;
      padding: 20px 10px;
      z-index: 1000;
    }

    .sidebar h4 {
      font-size: 18px;
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li a {
      display: block;
      color: #fff;
      padding: 10px;
      margin: 5px 0;
      text-decoration: none;
      border-radius: 4px;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background-color: #8B1538;;
    }

    .main-content {
      margin-left: 200px;
      padding: 20px;
      /* Ya no necesitamos margin-top adicional porque el body tiene padding-top */
    }

    .header {
      background-color: #fff;
      padding: 10px 20px;
      border-bottom: 1px solid #ddd;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header h2 {
      margin: 0;
      color: #6c1232;
    }

    .btn-primary {
      background-color: #6c1232;
      border: none;
    }

    .btn-primary:hover {
      background-color: #8B1538;;
    }
    
    .user-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin-left: 35px;
    }
    
    .sidebar-header {
      display: flex;
      align-items: center;
      padding: 10px;
    }
    
    .reloj-fija {
      position: fixed;
      bottom: 10px;
      right: 10px;
      background-color: #2c3e50;
      color: white;
      font-size: 14px;
      padding: 8px 12px;
      border-radius: 8px;
      box-shadow: 0 0 8px rgba(0,0,0,0.3);
      text-align: right;
      z-index: 999;
    }
    
    /* Estilos adicionales para la tabla */
    .table {
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .table th {
      font-weight: 600;
      vertical-align: middle;
    }
    
    .table td {
      vertical-align: middle;
    }
    
    .btn-sm {
      padding: 0.25rem 0.5rem;
      font-size: 0.875rem;
      border-radius: 0.2rem;
    }
    .btn-editar {
      background-color:  #6c1232; !important;
      color: black !important;
      margin-right: 5px;
    }

    .btn-eliminar {
      background-color:  #8B1538; !important;
      color: white !important;
    }
    .table thead th {
      background-color: #6c1232;
      color: white;
      vertical-align: middle;
      border-color: #5a0f29;
    }

    .table {
      border-collapse: collapse;
    }

    .table td {
      vertical-align: middle;
    }
    ul li a.active {
  background-color: #e0f0ff;
  font-weight: bold;
  border-left: 4px solid #e0f0ff;
}


    /* Responsive para el header superior */
    @media (max-width: 768px) {
      .top-header {
        padding: 6px 10px;
      }
      
      .top-logos-container {
        gap: 5px;
      }
      
      .top-estado-logo {
        height: 25px;
      }
      
      .top-system-name {
        font-size: 11px;
      }
      
      .top-system-description {
        font-size: 9px;
      }
      
      .top-estado-text {
        font-size: 7px;
      }
    }

  </style>
  
</head>

<body>
  <!-- Nuevo Header Superior -->
  <div class="top-header">
    <!-- Izquierda -->
    <div class="top-header-left">
      <div class="top-logos-container">
        <img src="../Assets/img/escudo_edomex.svg" alt="" class="top-estado-logo">
        <img src="../Assets/img/logo_isem.svg" alt="Escudo Estado de México" class="top-estado-logo">

        <div class="top-estado-text">
          GOBIERNO DEL<br>
          ESTADO DE MÉXICO
        </div>
      </div>
    </div>

    <!-- Centro -->
    <div class="top-center-title">
      <div class="top-system-name">Centro Estatal de Rehabilitación y Educación Especial</div>
      <div class="top-system-description">Plataforma Digital De Control De Citas</div>
    </div>

    <!-- Derecha -->
    <div class="top-header-right">
      <!-- Espacio para logos adicionales si es necesario -->
    </div>
  </div>

  <div class="sidebar">
    <h4>Panel Principal</h4>
    <img src="../Assets/img/usuario (2).png" alt="Usuario" class="user-img">
    <br/>
    <br/>

<ul>
  <li><a href="../Controllers/CitaController.php"><i class="fas fa-calendar-check"></i> Citas</a></li>
  <li><a href="../Views/listas.php"><i class="fas fa-clipboard-list"></i> Listas de Citas</a></li>
  <li><a href="../Controllers/DisponibilidadController.php"><i class="fas fa-calendar-plus"></i> Disponibilidad</a></li>
  <li><a href="../Views/expedientes.php"><i class="fas fa-file-medical"></i> Expedientes</a></li>
  <li><a href="../Controllers/pacienteController.php"><i class="fas fa-user-injured"></i> Pacientes</a></li>
  <li><a href="../index.php?action=logout" onclick="return confirm('¿Estás seguro de que deseas cerrar sesión?')">
    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
</a></li>
</ul>

  </div>

  <div class="main-content">
    <div class="header">
      <h2>Panel Administrativo</h2>
    </div>