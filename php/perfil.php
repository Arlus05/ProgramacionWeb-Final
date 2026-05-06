<?php
// Inicio seguro de sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirección si no está autenticado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Datos del usuario
$usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - DamWoon Perú</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/perfil.css"> <!-- Estilos específicos -->
</head>
<body>
    <?php include 'partials/navbar.php'; ?>

    <main class="profile-container">
        <section class="profile-header">
            <h1>Mi Perfil</h1>
            <div class="welcome-message">
                <i class="fas fa-user-circle"></i>
                <h2>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?></h2>
            </div>
        </section>

        <div class="profile-grid">
            <!-- Sección de Información Personal -->
            <div class="profile-card">
                <h3><i class="fas fa-id-card"></i> Información Personal</h3>
                <div class="profile-info">
                    <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
                    <p><strong>Miembro desde:</strong> <?= date('d/m/Y', strtotime($usuario['creado_en'])) ?></p>
                </div>
                <button id="edit-profile" class="profile-btn">
                    <i class="fas fa-edit"></i> Editar Perfil
                </button>
            </div>

            <!-- Sección de Vehículos Favoritos -->
            <div class="profile-card">
                <h3><i class="fas fa-heart"></i> Favoritos</h3>
                <div class="favorites-list">
                    <p>Aquí aparecerán tus vehículos guardados como favoritos</p>
                    <!-- Contenido dinámico desde JS -->
                </div>
            </div>

            <!-- Sección de Cotizaciones -->
            <div class="profile-card">
                <h3><i class="fas fa-file-invoice-dollar"></i> Mis Cotizaciones</h3>
                <div class="quotes-list">
                    <p>Historial de tus cotizaciones recientes</p>
                    <!-- Contenido dinámico desde JS/PHP -->
                </div>
            </div>
        </div>

        <div class="profile-actions">
            <a href="php/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </main>

    <?php include 'partials/footer.php'; ?>

    <script src="js/perfil.js"></script>
</body>
</html>