<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'Database.php';
$db = new Database();
$conn = $db->connect();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es">
<head>
 <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
 <meta name="viewport" content="width=device-width, initial-scale=1.0" />
 <title>DamWoon Perú - Panel de Usuario</title>
 <link rel="stylesheet" href="css/estilos.css" type="text/css" />
 <link rel="stylesheet" href="css/estilos1.css" type="text/css" />
 <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&amp;display=swap" rel="stylesheet" type="text/css" />
 <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&amp;display=swap" rel="stylesheet" type="text/css" />
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" type="text/css" />
</head>
<body>
 <!-- Barra de navegación modificada para el área privada -->
 <nav class="navbar">
  <div class="logo">
   <img src="img/logo.webp" alt="DamWoon Perú" />
  </div>
  <div class="links">
   <a href="dashboard.php" class="active">Inicio</a>
   <a href="Nosotros.html">Nosotros</a>
   <a href="marcas.html">Marcas</a>
   <a href="catalogo-protegido.php">Catalogo</a>
   <a href="formasPago.html">Formas de Pago</a>
   <div class="user-menu">
    <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    <div class="dropdown-content">
     <a href="logout.php">Cerrar Sesión</a>
    </div>
   </div>
  </div>
 </nav>

 <!-- Mensaje de bienvenida personalizado -->
 <div class="welcome-banner" style="background-color: #f8f9fa; padding: 20px; text-align: center; margin-bottom: 30px;">
  <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
  <p>Gracias por ser parte de DamWoon Perú. Aquí encontrarás nuestra gama completa de vehículos.</p>
 </div>

 <!-- Resto de tu contenido original (hero-banner, main-content, etc.) -->
 <div class="hero-banner">
  <h1>Descubre tu próximo auto</h1>
  <p>Las mejores marcas al mejor precio, con garantía y financiamiento flexible</p>
  <a href="cat.html" class="cta-button">Ver modelos disponibles</a>
 </div>

 <div class="main-content">
  <div class="section-header">
   <h2>Nuestra Gama de Autos</h2>
   <p>Explora nuestra selección premium de vehículos que combinan rendimiento, tecnología y diseño</p>
  </div>

  <div class="cars-grid">
   <div class="car-card">
    <img src="img/modelo1.jpg" alt="BMW Serie 3" class="car-image">
    <div class="car-info">
     <p class="car-brand">BMW</p>
     <h3 class="car-model">Serie 3 2023</h3>
     <ul class="car-features">
      <li>Motor 2.0L Turbo</li>
      <li>255 HP</li>
      <li>8 velocidades</li>
      <li>Tracción trasera</li>
     </ul>
     <p class="car-price">Desde $45,990</p>
    </div>
   </div>
   <div class="car-card">
    <img src="img/mod2.jpeg" alt="Mercedes CLA" class="car-image">
    <div class="car-info">
     <p class="car-brand">Mercedes-Benz</p>
     <h3 class="car-model">CLA 250</h3>
     <ul class="car-features">
      <li>Motor 2.0L Turbo</li>
      <li>221 HP</li>
      <li>7 velocidades</li>
      <li>Tracción 4MATIC</li>
     </ul>
     <p class="car-price">Desde $42,500</p>
    </div>
   </div>

   <div class="car-card">
    <img src="img/mod3.webp" alt="Honda Civic" class="car-image">
    <div class="car-info">
     <p class="car-brand">Honda</p>
     <h3 class="car-model">Civic Touring</h3>
     <ul class="car-features">
      <li>Motor 1.5L Turbo</li>
      <li>180 HP</li>
      <li>CVT</li>
      <li>Asistencia al conductor</li>
     </ul>
     <p class="car-price">Desde $28,300</p>
    </div>
   </div>

   <div class="car-card">
    <img src="img/mod4.jpeg" alt="Hyundai Tucson" class="car-image">
    <div class="car-info">
     <p class="car-brand">Hyundai</p>
     <h3 class="car-model">Tucson Limited</h3>
     <ul class="car-features">
      <li>Motor 2.5L</li>
      <li>187 HP</li>
      <li>8 velocidades</li>
      <li>AWD</li>
     </ul>
     <p class="car-price">Desde $34,750</p>
    </div>
   </div>
   <div class="car-card">
    <img src="img/mod5.jpg" alt="Kia Sportage" class="car-image">
    <div class="car-info">
     <p class="car-brand">Kia</p>
     <h3 class="car-model">Sportage X-Line</h3>
     <ul class="car-features">
      <li>Motor 2.4L</li>
      <li>181 HP</li>
      <li>6 velocidades</li>
      <li>Tecnología UVO</li>
     </ul>
     <p class="car-price">Desde $31,900</p>
    </div>
   </div>
   <div class="car-card">
    <img src="img/mod6.webp" alt="Toyota RAV4" class="car-image">
    <div class="car-info">
     <p class="car-brand">Toyota</p>
     <h3 class="car-model">RAV4 XLE Premium</h3>
     <ul class="car-features">
      <li>Motor 2.5L</li>
      <li>203 HP</li>
      <li>8 velocidades</li>
      <li>Sistema Safety Sense</li>
     </ul>
     <p class="car-price">Desde $33,075</p>
    </div>
   </div>
   <div class="car-card">
    <img src="img/mod7.jpg" alt="BMW X3" class="car-image">
    <div class="car-info">
     <p class="car-brand">BMW</p>
     <h3 class="car-model">X3 xDrive30i</h3>
     <ul class="car-features">
      <li>Motor 2.0L Turbo</li>
      <li>248 HP</li>
      <li>8 velocidades</li>
      <li>Tracción integral</li>
     </ul>
     <p class="car-price">Desde $49,600</p>
    </div>
   </div>
   <div class="car-card">
    <img src="img/mod8.jpg" alt="Mercedes GLA" class="car-image">
    <div class="car-info">
     <p class="car-brand">Mercedes-Benz</p>
     <h3 class="car-model">GLA 250</h3>
     <ul class="car-features">
      <li>Motor 2.0L Turbo</li>
      <li>221 HP</li>
      <li>8 velocidades</li>
      <li>MBUX Multimedia</li>
     </ul>
     <p class="car-price">Desde $38,200</p>
    </div>
   </div>
   <div class="car-card">
    <img src="img/mod9.webp" alt="Toyota Camry" class="car-image">
    <div class="car-info">
     <p class="car-brand">Toyota</p>
     <h3 class="car-model">Camry XSE</h3>
     <ul class="car-features">
      <li>Motor 3.5L V6</li>
      <li>301 HP</li>
      <li>8 velocidades</li>
      <li>Sistema de seguridad Toyota</li>
     </ul>
     <p class="car-price">Desde $35,485</p>
    </div>
   </div>
  </div>

  <div class="testimonials">
   <div class="section-header">
    <h2>Lo que dicen nuestros clientes</h2>
    <p>Experiencias reales de personas que confiaron en DamWoon Perú</p>
   </div>

   <div class="testimonial-grid">
    <div class="testimonial-card">
     <div class="testimonial-text">
      "Excelente servicio postventa. Me asesoraron en todo momento y el proceso de compra fue muy sencillo. Mi BMW Serie 3 es un sueño hecho realidad."
     </div>
     <div class="testimonial-author">
      <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Carlos Mendoza" class="author-avatar">
      <div class="author-info">
       <h4>Carlos Mendoza</h4>
       <p>Cliente desde 2021</p>
      </div>
     </div>
    </div>

    <div class="testimonial-card">
     <div class="testimonial-text">
      "Encontré exactamente lo que buscaba a un precio competitivo. El equipo de DamWoon me ayudó a conseguir las mejores condiciones de financiamiento."
     </div>
     <div class="testimonial-author">
      <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Lucía Fernández" class="author-avatar">
      <div class="author-info">
       <h4>Lucía Fernández</h4>
       <p>Cliente desde 2022</p>
      </div>
     </div>
    </div>

    <div class="testimonial-card">
     <div class="testimonial-text">
      "La garantía extendida me dio mucha tranquilidad. A diferencia de otros concesionarios, aquí sentí que realmente se preocupaban por mi satisfacción."
     </div>
     <div class="testimonial-author">
      <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Roberto Torres" class="author-avatar">
      <div class="author-info">
       <h4>Roberto Torres</h4>
       <p>Cliente desde 2020</p>
      </div>
     </div>
    </div>
   </div>
  </div>

  <div class="quote-section">
   <a href="cotizacion.html" class="quote-button">Solicitar cotización personalizada</a>
  </div>
 </div>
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
    <a href="test.html">Test Drive</a>
    <a href="formasPago.html">Formas de Pago</a>
    <a href="cotizacion.html">Registrarse</a>
   </div>
  </div>

  <div class="footer-bottom">
   <p>&copy; 2023 DamWoon Perú. Todos los derechos reservados.</p>
  </div>
 </footer>

 <!-- Elementos interactivos (chatbot) -->
 <button id="chatbot-button" style="position: fixed; bottom: 20px; right: 20px; background-color: #007bff; color: white; border: none; padding: 15px 20px; border-radius: 10px; cursor: pointer; z-index: 1000;">
  <i class="fas fa-comments"></i> Chatbot
 </button>

 <div id="chatbot-container" style="position: fixed; bottom: 90px; right: 20px; width: 300px; background-color: white; border: 1px solid #ccc; border-radius: 10px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); display: none; flex-direction: column; overflow: hidden; z-index: 1000;">
  <div style="background-color: #007bff; color: white; padding: 10px; text-align: center; font-weight: bold;">
   Chat en vivo
  </div>
  <div id="chatbot-messages" style="padding: 10px; flex-grow: 1; overflow-y: auto;">
   </div>
  <div style="padding: 10px; border-top: 1px solid #eee; display: flex;">
   <input type="text" id="chatbot-input" placeholder="Escribe tu consulta..." style="flex-grow: 1; padding: 8px; border: 1px solid #ddd; border-radius: 5px; margin-right: 5px;">
   <button id="chatbot-send" style="background-color: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;"><i class="fas fa-paper-plane"></i></button>
  </div>
 </div>

 <script src="js/chatbot.js"></script>
</body>
</html>