<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - CEREE</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="shortcut icon" type="image/x-icon" href="Assets/img/logo.svg">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, Helvetica, sans-serif;
    }

    body {
      background-color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ====== HEADER ====== */
    .header {
      background-color: #8B1538;
      color: gray;
      padding: 10px 30px;
      display: grid;
      grid-template-columns: 1fr 2fr 1fr;
      align-items: center;
      gap: 20px;
    }

    .header-left,
    .header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .header-right {
      justify-content: flex-end;
    }

    .estado-logo {
      height: 60px;
    }

    .center-title {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      justify-self: center;
    }

    .cemeca-title {
      font-size: 36px;
      font-weight: bold;
      letter-spacing: 1.5px;
      color: #ccc;
    }

    .cemeca-subtitle {
      font-size: 18px;
      color: #ccc;
      margin-top: 5px;
    }

    /* ====== CONTENT AREA ====== */
    .content {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }

    .system-title {
      font-size: 42px;
      font-weight: bold;
      color: #6d2940;
      margin-top: 20px;
      text-align: center;
    }

    .system-subtitle {
      font-size: 28px;
      color: #8B1538;
      margin-top: 5px;
      margin-bottom: 30px;
      text-align: center;
    }

    .login-container {
      background-color: #8B1538;
      color: gray;
      padding: 30px;
      border-radius: 15px;
      width: 100%;
      max-width: 450px;
      margin-top: 20px;
    }

    .login-title {
      font-size: 36px;
      text-align: center;
      margin-bottom: 30px;
      color: #ccc;
    }

    .input-group {
      position: relative;
      margin-bottom: 30px;
    }

    .input-field {
      width: 100%;
      padding: 15px 20px;
      background-color: rgba(255, 255, 255, 0.1);
      border: none;
      border-radius: 50px;
      color: white;
      font-size: 16px;
      outline: none;
    }

    .input-field::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .input-icon {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: white;
      font-size: 20px;
    }

    .login-button {
      width: 100%;
      padding: 15px 0;
      background-color: #c0ad87;
      color: #000;
      border: none;
      border-radius: 50px;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .login-button:hover {
      background-color: #b09c76;
    }

    .login-button:disabled {
      background-color: #999;
      cursor: not-allowed;
    }

    /* Mensajes de error */
    .error-message {
      background-color: #ff4444;
      color: white;
      padding: 10px 20px;
      border-radius: 25px;
      margin-bottom: 20px;
      text-align: center;
      font-size: 14px;
      animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header {
        grid-template-columns: 1fr;
        grid-template-rows: auto auto;
        gap: 15px;
        padding: 15px;
        text-align: center;
      }

      .header-left {
        justify-content: center;
        grid-row: 1;
      }

      .center-title {
        grid-row: 2;
      }

      .header-right {
        display: none;
      }

      .cemeca-title {
        font-size: 28px;
      }

      .cemeca-subtitle {
        font-size: 16px;
      }

      .system-title {
        font-size: 32px;
      }

      .system-subtitle {
        font-size: 22px;
      }

      .content {
        padding: 15px;
      }

      .login-container {
        padding: 25px;
      }
    }
  </style>
</head>

<body>
  <!-- Header -->
  <div class="header">
    <!-- Izquierda -->
    <div class="header-left">
      <img src="Assets/img/escudo_edomex.svg" alt="Escudo Estado de México" class="estado-logo">
      <img src="Assets/img/logo_isem.svg" alt="Logo ISEM" class="estado-logo">
    </div>

    <!-- Centro -->
    <div class="center-title">
      <div class="cemeca-title">CEREE</div>
      <div class="cemeca-subtitle">Centro Estatal de Rehabilitación y Educación Especial Toluca</div>
    </div>

    <!-- Derecha -->
    <div class="header-right"></div>
  </div>

  <!-- Contenido -->
  <div class="content">
    <div class="system-title">PDCC</div>
    <div class="system-subtitle">Plataforma Digital de Control de Citas</div>

    <div class="login-container">
      <div class="login-title">Login</div>

      <?php if (isset($error) && !empty($error)): ?>
        <div class="error-message">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="index.php" id="loginForm">
        <div class="input-group">
          <input type="text" name="usuario" class="input-field" placeholder="Usuario" required 
                 value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
          <i class="fas fa-user input-icon"></i>
        </div>

        <div class="input-group">
          <input type="password" name="contrasena" class="input-field" placeholder="Contraseña" required>
          <i class="fas fa-lock input-icon"></i>
        </div>

        <button type="submit" class="login-button" id="loginBtn">Ingresar</button>
      </form>
    </div>
  </div>

  <script>
    // Enfocar el primer campo al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
      const usuarioInput = document.querySelector('input[name="usuario"]');
      if (usuarioInput) {
        usuarioInput.focus();
      }
    });

    // Efecto de loading en el botón al enviar
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const button = document.getElementById('loginBtn');
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verificando...';
      button.disabled = true;
      
      // Si hay algún error en la validación del cliente, restaurar el botón
      setTimeout(function() {
        if (button.disabled) {
          button.innerHTML = 'Ingresar';
          button.disabled = false;
        }
      }, 5000);
    });

    // Limpiar mensajes de error al escribir
    document.querySelectorAll('.input-field').forEach(function(input) {
      input.addEventListener('input', function() {
        const errorMsg = document.querySelector('.error-message');
        if (errorMsg) {
          errorMsg.style.display = 'none';
        }
      });
    });
  </script>

  <script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form"); // asegúrate de que sea el correcto
    if (form) {
        form.addEventListener("submit", function (e) {
            const start = performance.now();
            sessionStorage.setItem("loginStartTime", start);
        });

        const loginStartTime = sessionStorage.getItem("loginStartTime");
        if (loginStartTime) {
            const end = performance.now();
            const duration = (end - loginStartTime).toFixed(2);
            console.log("⏱️ Tiempo de respuesta del login: " + duration + " ms");
            sessionStorage.removeItem("loginStartTime");
        }
    }
});
</script>

</body>
</html>