<?php
session_start();

// Verificar si hay datos de compra
if (!isset($_SESSION['purchase_data'])) {
    header('Location: catalogo-protegido.php');
    exit();
}

$purchaseData = $_SESSION['purchase_data'];
unset($_SESSION['purchase_data']);

// Conexión a la base de datos 
require_once 'includes/Database.php';
$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT v.marca, v.modelo, v.imagen FROM compras c 
                       JOIN vehiculos v ON c.vehiculo_id = v.id 
                       WHERE c.id = ?");
$stmt->execute([$purchaseData['purchase_id']]);
$details = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra Exitosa - DamWoon Perú</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/confirmacion.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="confirmation-container">
        <div class="confirmation-card <?php echo $purchaseData['success'] ? 'success' : 'warning'; ?>">
            <?php if ($purchaseData['success']): ?>
                <i class="fas fa-check-circle"></i>
                <h1>¡Compra Exitosa!</h1>
            <?php else: ?>
                <i class="fas fa-exclamation-triangle"></i>
                <h1>Procesando su Compra</h1>
            <?php endif; ?>
            
            <p class="confirmation-message"><?php echo htmlspecialchars($purchaseData['message']); ?></p>
            
            <div class="purchase-details">
                <h3>Detalles de la Compra</h3>
                <div class="detail-item">
                    <span>Número de Pedido:</span>
                    <span>#<?php echo htmlspecialchars($purchaseData['purchase_id']); ?></span>
                </div>
                <div class="detail-item">
                    <span>Vehículo:</span>
                    <span><?php echo htmlspecialchars($details['marca'] . ' ' . $details['modelo']); ?></span>
                </div>
                <div class="detail-item">
                    <span>Estado:</span>
                    <span class="status-badge <?php echo strtolower($purchaseData['status']); ?>">
                        <?php echo htmlspecialchars($purchaseData['status']); ?>
                    </span>
                </div>
            </div>
            
            <div class="vehicle-image">
                <img src="<?php echo htmlspecialchars($details['imagen']); ?>" alt="Vehículo comprado">
            </div>
            
            <div class="confirmation-actions">
                <a href="catalogo-protegido.php" class="btn-secondary">Seguir Comprando</a>
            </div>
            
            <div class="next-steps">
                <h4>Próximos pasos:</h4>
                <ul>
                    <?php if ($purchaseData['status'] === 'Completado'): ?>
                        <li><i class="fas fa-envelope"></i> Recibirás un email con los detalles de entrega</li>
                        <li><i class="fas fa-phone"></i> Nuestro asesor se comunicará contigo para coordinar la entrega</li>
                    <?php elseif ($purchaseData['status'] === 'Pendiente'): ?>
                        <li><i class="fas fa-university"></i> Completa la transferencia bancaria según las instrucciones enviadas</li>
                        <li><i class="fas fa-envelope"></i> Envíanos el comprobante por email o WhatsApp</li>
                    <?php endif; ?>
                    <li><i class="fas fa-clock"></i> Tiempo estimado de entrega: 3-5 días hábiles</li>
                </ul>
            </div>
        </div>
    </main>
    
</body>
</html>