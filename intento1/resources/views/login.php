<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - UNI FIM</title>
  <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="background">
    <div class="overlay"></div>

    <div class="login-container">
      <div class="login-card styled-login">
        <div class="login-header">
          <img src="<?php echo asset('images/LOGO_UNI.svg'); ?>" alt="Logo UNI" class="logo-circle">
          <div class="login-title">
            <h1 class="uni-name">UNIVERSIDAD NACIONAL DE INGENIERÍA</h1>
            <p class="faculty">Facultad de Ingeniería Mecánica</p>
          </div>
        </div>

        <h2 class="access-title">Acceso al Sistema</h2>

        <form action="procesar_login.php" method="POST">
          <div class="input-group">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" placeholder="Ingrese su usuario" required>
          </div>

          <div class="input-group">
            <label for="contrasena">Contraseña</label>
            <input type="password" id="contrasena" name="contrasena" placeholder="Ingrese su contraseña" required>
          </div>

          <button type="submit" class="styled-button">Iniciar Sesión</button>
        </form>

        <div class="footer-links styled-footer">
          <a href="#">¿Olvidaste tu contraseña?</a>
          <span>|</span>
          <a href="#">Soporte</a>
        </div>

        <p class="copyright">© 2025 Universidad Nacional de Ingeniería - Todos los derechos reservados</p>
      </div>
    </div>
  </div>
</body>
</html>
