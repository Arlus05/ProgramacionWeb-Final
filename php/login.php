<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (!empty($email) && !empty($password)) {
        $db = new Database();
        $conn = $db->connect();
        
        try {
            $stmt = $conn->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() === 1) {
                $user = $stmt->fetch();
                
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['nombre'];
                    $_SESSION['user_email'] = $user['email'];
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'Credenciales incorrectas';
                }
            } else {
                $error = 'Credenciales incorrectas';
            }
        } catch(PDOException $e) {
            $error = 'Error al iniciar sesión';
        }
    } else {
        $error = 'Por favor completa todos los campos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - DamWoon Perú</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/estilos1.css">
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="../img/logo.webp" alt="DamWoon Perú">
        </div>
        <div class="links">
            <a href="dashboard.php">Inicio</a>
            <a href="../Nosotros.html">Nosotros</a>
            <a href="../marcas.html">Marcas</a>
            <a href="../cotizacion.html">Registrarse</a>
            <a href="../formasPago.html">Formas de Pago</a>
            <a href="catalogo-protegido.php">Catálogo</a>
        </div>
    </nav>

    <main class="login-container">
        <div class="login-form">
            <h1>Iniciar Sesión</h1>
            
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="ejemplo@damwoon.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-eye toggle-password"></i>
                    </div>
                </div>
                <button type="submit" class="login-btn">Ingresar</button>
                <p class="register-link">¿No tienes cuenta? <a href="cotizacion.html">Regístrate aquí</a></p>
            </form>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3>DamWoon Perú</h3>
                <p>Concesionario líder en venta de vehículos nuevos y seminuevos en Perú. Calidad y confianza desde 2010.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Contacto</h3>
                <p><i class="fas fa-map-marker-alt"></i> Av. Automotriz 123, Lima</p>
                <p><i class="fas fa-phone"></i> (01) 234-5678</p>
                <p><i class="fas fa-envelope"></i> info@damwoonperu.com</p>
                <p><i class="fas fa-clock"></i> Lunes a Sábado: 9:00 am - 7:00 pm</p>
            </div>
            <div class="footer-column">
                <h3>Enlaces Rápidos</h3>
                <a href="Pag_prin.html">Inicio</a>
                <a href="marcas.html">Marcas</a>
                <a href="formasPago.html">Formas de Pago</a>
                <a href="cotizacion.html">Registrarse</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 DamWoon Perú. Todos los derechos reservados.</p>
        </div>
    </footer>

    <button id="chatbot-button">
        <i class="fas fa-comments"></i> Chatbot
    </button>

    <script>
        
        document.querySelector('.toggle-password').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>

    <script src="../js/chatbot.js"></script>
</body>
</html>