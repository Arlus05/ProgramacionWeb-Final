<?php
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userRole = $isLoggedIn ? $_SESSION['user_role'] : ''; // 'admin', 'user', etc.
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="../img/logo.webp" alt="DamWoon Perú" width="40" height="40" class="me-2">
      <span class="d-none d-sm-inline">DamWoon Perú</span>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDamwoon">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarDamwoon">
      <!-- Menú principal -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>" href="index.php">
            <i class="fas fa-home me-1"></i> Inicio
          </a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'nosotros.php') ? 'active' : '' ?>" href="nosotros.php">
            <i class="fas fa-info-circle me-1"></i> Nosotros
          </a>
        </li>
        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= (in_array($currentPage, ['catalogo.php', 'marcas.php', 'ofertas.php'])) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-car me-1"></i> Vehículos
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="catalogo.php">Catálogo Completo</a></li>
            <li><a class="dropdown-item" href="marcas.php">Por Marcas</a></li>
            <li><a class="dropdown-item" href="ofertas.php">Ofertas Especiales</a></li>
            <?php if ($isLoggedIn): ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="favoritos.php"><i class="fas fa-heart text-danger me-1"></i> Mis Favoritos</a></li>
            <?php endif; ?>
          </ul>
        </li>
        
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'servicios.php') ? 'active' : '' ?>" href="servicios.php">
            <i class="fas fa-tools me-1"></i> Servicios
          </a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'contacto.php') ? 'active' : '' ?>" href="contacto.php">
            <i class="fas fa-envelope me-1"></i> Contacto
          </a>
        </li>
        
        <?php if ($isLoggedIn && $userRole == 'admin'): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fas fa-cog me-1"></i> Admin
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="admin/vehiculos.php">Gestión de Vehículos</a></li>
              <li><a class="dropdown-item" href="admin/usuarios.php">Gestión de Usuarios</a></li>
              <li><a class="dropdown-item" href="admin/ventas.php">Reporte de Ventas</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      
      <!-- Menú de usuario y acciones -->
      <div class="d-flex align-items-center">
        <?php if ($isLoggedIn): ?>
          <!-- Notificaciones -->
          <div class="dropdown me-3">
            <a href="#" class="position-relative text-white" data-bs-toggle="dropdown">
              <i class="fas fa-bell fs-5"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                3
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><h6 class="dropdown-header">Notificaciones</h6></li>
              <li><a class="dropdown-item" href="#">Tu cotización está lista</a></li>
              <li><a class="dropdown-item" href="#">Nuevo vehículo similar a tus favoritos</a></li>
              <li><a class="dropdown-item" href="#">Recordatorio de test drive</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-center" href="notificaciones.php">Ver todas</a></li>
            </ul>
          </div>
          
          <!-- Menú de usuario -->
          <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
              <img src="<?= $_SESSION['user_avatar'] ?? '/img/default-avatar.jpg' ?>" alt="Foto de perfil" width="32" height="32" class="rounded-circle me-2">
              <span class="d-none d-md-inline"><?= htmlspecialchars($userName) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              <li>
                <a class="dropdown-item" href="perfil.php">
                  <i class="fas fa-user-circle me-2"></i> Mi Perfil
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="mis-compras.php">
                  <i class="fas fa-car me-2"></i> Mis Compras
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="cotizaciones.php">
                  <i class="fas fa-file-invoice-dollar me-2"></i> Mis Cotizaciones
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="configuracion.php">
                  <i class="fas fa-cog me-2"></i> Configuración
                </a>
              </li>
              <li>
                <a class="dropdown-item text-danger" href="logout.php">
                  <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                </a>
              </li>
            </ul>
          </div>
          
        <?php else: ?>
          <!-- Botones para usuarios no autenticados -->
          <a href="login.php" class="btn btn-outline-light me-2">
            <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
          </a>
          <a href="registro.php" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i> Registrarse
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Scripts necesarios -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Activar tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>