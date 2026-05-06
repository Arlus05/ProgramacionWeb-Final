<?php
// Iniciar sesión si el registro es exitoso
session_start();

// Procesamiento del formulario si se envió
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/Database.php';
    
    // Validar y sanitizar datos
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
    $dni = filter_input(INPUT_POST, 'dni', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validaciones
    $errors = [];
    
    if (empty($nombre)) $errors[] = "El nombre completo es requerido";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "El email no es válido";
    if (!preg_match('/^[0-9]{9}$/', $telefono)) $errors[] = "El teléfono debe tener 9 dígitos";
    if (!preg_match('/^[0-9]{8}$/', $dni)) $errors[] = "El DNI debe tener 8 dígitos";
    if (strlen($password) < 8) $errors[] = "La contraseña debe tener al menos 8 caracteres";
    if ($password !== $confirm_password) $errors[] = "Las contraseñas no coinciden";
    
    if (empty($errors)) {
        try {
            $db = new Database();
            $conn = $db->connect();
            
            // Verificar si el email ya existe
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $errors[] = "El email ya está registrado";
            } else {
                // Hash de la contraseña
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                
                // Insertar nuevo usuario
                $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, telefono, dni, password) 
                                      VALUES (:nombre, :email, :telefono, :dni, :password)");
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':telefono', $telefono);
                $stmt->bindParam(':dni', $dni);
                $stmt->bindParam(':password', $password_hash);
                
                if ($stmt->execute()) {
                    $_SESSION['registration_success'] = true;
                    $_SESSION['user_email'] = $email;
                    header('Location: registro-exitoso.php');
                    exit();
                }
            }
        } catch(PDOException $e) {
            $errors[] = "Error en el registro: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registro - DamWoon Perú</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/estilos.css"/>
  <link rel="stylesheet" href="css/registro.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
  <link rel="icon" href="favicon.ico" type="image/x-icon">
</head>
<body>

<header>
  <nav class="navbar">
    <div class="logo">
      <a href="index.php">
        <img src="img/logo.webp" alt="DamWoon Perú" width="150" height="50" />
      </a>
    </div>
    <div class="links">
      <a href="index.php">Inicio</a>
      <a href="Nosotros.html">Nosotros</a>
      <a href="marcas.html">Marcas</a>
      <a href="registro.php" class="active">Registrarse</a>
      <a href="formasPago.html">Formas de Pago</a>
      <a href="login.php">Iniciar Sesión</a>
    </div>
  </nav>
</header>

<main>
  <section class="registration-section">
    <div class="registration-container">
      <div class="registration-form-container">
        <h1>Formulario de Registro</h1>
        
        <?php if (!empty($errors)): ?>
          <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        
        <form id="registroForm" class="registration-form" method="POST" action="registro.php">
          <div class="form-group">
            <input type="text" name="nombre" placeholder="Nombre completo" required 
                   value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" />
            <i class="fas fa-user"></i>
          </div>
          
          <div class="form-group">
            <input type="email" name="email" placeholder="Correo electrónico" required 
                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" />
            <i class="fas fa-envelope"></i>
          </div>
          
          <div class="form-group">
            <input type="tel" name="telefono" placeholder="Teléfono" pattern="[0-9]{9}" required 
                   value="<?php echo isset($telefono) ? htmlspecialchars($telefono) : ''; ?>" />
            <i class="fas fa-phone"></i>
          </div>
          
          <div class="form-group">
            <input type="text" name="dni" placeholder="DNI" pattern="[0-9]{8}" required 
                   value="<?php echo isset($dni) ? htmlspecialchars($dni) : ''; ?>" />
            <i class="fas fa-id-card"></i>
          </div>
          
          <div class="form-group password-group">
            <input type="password" name="password" id="password" placeholder="Contraseña" required />
            <i class="fas fa-lock"></i>
            <span class="toggle-password"><i class="fas fa-eye"></i></span>
          </div>
          
          <div class="form-group password-group">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirmar contraseña" required />
            <i class="fas fa-lock"></i>
            <span class="toggle-password"><i class="fas fa-eye"></i></span>
          </div>
          
          <div class="form-terms">
            <input type="checkbox" id="terms" name="terms" required />
            <label for="terms">Acepto los <a href="terminos.html">Términos y Condiciones</a> y la <a href="privacidad.html">Política de Privacidad</a></label>
          </div>
          
          <button type="submit" class="btn-registro">
            <span>Registrarse</span>
            <i class="fas fa-arrow-right"></i>
          </button>
        </form>
        
        <div class="login-link">
          ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>
        </div>
      </div>
      
      <div class="registration-image">
        <img src="img/registro-bg.jpg" alt="DamWoon Perú - Registro" />
        <div class="image-overlay">
          <h2>Únete a DamWoon Perú</h2>
          <p>Accede a beneficios exclusivos, guarda tus cotizaciones y realiza seguimiento a tus pedidos.</p>
          <ul class="benefits-list">
            <li><i class="fas fa-check-circle"></i> Cotizaciones personalizadas</li>
            <li><i class="fas fa-check-circle"></i> Seguimiento de pedidos</li>
            <li><i class="fas fa-check-circle"></i> Ofertas exclusivas</li>
            <li><i class="fas fa-check-circle"></i> Asesoramiento prioritario</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="footer">
  <div class="footer-content">
    <div class="footer-column">
      <h3>DamWoon Perú</h3>
      <p>Concesionario líder en venta de vehículos nuevos y seminuevos en Perú. Calidad y confianza desde 2010.</p>
    </div>
    <div class="footer-column">
      <h3>Contacto</h3>
      <address>
        <p><i class="fas fa-map-marker-alt"></i> Av. Automotriz 123, Lima</p>
        <p><i class="fas fa-phone"></i> (01) 234-5678</p>
        <p><i class="fas fa-mobile-alt"></i> 912-345-678</p>
        <p><i class="fas fa-envelope"></i> info@damwoonperu.com</p>
      </address>
    </div>
    <div class="footer-column">
      <h3>Enlaces Rápidos</h3>
      <ul>
        <li><a href="Pag_prin.html">Inicio</a></li>
        <li><a href="marcas.html">Marcas</a></li>
        <li><a href="formas-pago.html">Formas de Pago</a></li>
        <li><a href="registro.html">Registrarse</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2023 DamWoon Perú. Todos los derechos reservados.</p>
  </div>
</footer>

<script>
// Mostrar/ocultar contraseña
document.querySelectorAll('.toggle-password').forEach(item => {
  item.addEventListener('click', function() {
    const input = this.parentNode.querySelector('input');
    const icon = this.querySelector('i');
    
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  });
});

// Validación en tiempo real
document.getElementById('registroForm').addEventListener('input', function(e) {
  if (e.target.name === 'password' || e.target.name === 'confirm_password') {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password && confirmPassword && password !== confirmPassword) {
      document.getElementById('confirm_password').setCustomValidity('Las contraseñas no coinciden');
    } else {
      document.getElementById('confirm_password').setCustomValidity('');
    }
  }
});
</script>

</body>
</html>