<?php
session_start();
require_once 'includes/Database.php';
require_once 'includes/functions.php';

// Verificar autenticación y permisos
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=procesar-compra');
    exit();
}

// Conexión a la base de datos
$db = new Database();
$conn = $db->connect();

// Procesar la compra cuando se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar datos recibidos
        $requiredFields = ['car_id', 'payment_method', 'amount', 'terms'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("El campo $field es requerido");
            }
        }

        if ($_POST['terms'] !== 'on') {
            throw new Exception("Debes aceptar los términos y condiciones");
        }

        $carId = filter_input(INPUT_POST, 'car_id', FILTER_VALIDATE_INT);
        $userId = $_SESSION['user_id'];
        $paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);
        $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
        $cardNumber = isset($_POST['card_number']) ? filter_input(INPUT_POST, 'card_number', FILTER_SANITIZE_STRING) : null;
        $cardExpiry = isset($_POST['card_expiry']) ? filter_input(INPUT_POST, 'card_expiry', FILTER_SANITIZE_STRING) : null;
        $cardCvv = isset($_POST['card_cvv']) ? filter_input(INPUT_POST, 'card_cvv', FILTER_SANITIZE_STRING) : null;

        // Validaciones adicionales
        if ($amount <= 0) {
            throw new Exception("El monto debe ser mayor a cero");
        }

        // Iniciar transacción
        $conn->beginTransaction();

        // 1. Verificar disponibilidad del vehículo
        $stmt = $conn->prepare("SELECT id, precio, estado FROM vehiculos WHERE id = ? FOR UPDATE");
        $stmt->execute([$carId]);
        $vehicle = $stmt->fetch();

        if (!$vehicle) {
            throw new Exception("El vehículo no existe");
        }

        if ($vehicle['estado'] !== 'Disponible') {
            throw new Exception("El vehículo ya no está disponible");
        }

        // 2. Registrar la compra
        $stmt = $conn->prepare("INSERT INTO compras (
            usuario_id, 
            vehiculo_id, 
            metodo_pago, 
            monto, 
            numero_tarjeta, 
            fecha_expiracion,
            codigo_seguridad,
            fecha_compra,
            estado
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'Pendiente')");

        $lastFour = $cardNumber ? substr($cardNumber, -4) : null;
        $stmt->execute([
            $userId,
            $carId,
            $paymentMethod,
            $amount,
            $lastFour,
            $cardExpiry,
            $cardCvv ? '***' : null
        ]);

        $purchaseId = $conn->lastInsertId();

        // 3. Actualizar estado del vehículo
        $stmt = $conn->prepare("UPDATE vehiculos SET estado = 'Reservado' WHERE id = ?");
        $stmt->execute([$carId]);

        // 4. Registrar en el historial
        $stmt = $conn->prepare("INSERT INTO historial_compras (compra_id, usuario_id, accion, detalles) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $purchaseId,
            $userId,
            'Inicio de compra',
            json_encode([
                'metodo_pago' => $paymentMethod,
                'monto' => $amount
            ])
        ]);

        // 5. Procesar pago según método seleccionado
        $paymentSuccess = false;
        $paymentMessage = '';
        
        switch ($paymentMethod) {
            case 'tarjeta':
                // Simular procesamiento con pasarela de pago
                $paymentSuccess = procesarPagoTarjeta($cardNumber, $amount);
                $paymentMessage = $paymentSuccess ? 'Pago con tarjeta aprobado' : 'Pago con tarjeta rechazado';
                break;
                
            case 'transferencia':
                $paymentSuccess = true;
                $paymentMessage = 'Espere confirmación de transferencia';
                break;
                
            case 'financiamiento':
                $paymentSuccess = true;
                $paymentMessage = 'Solicitud de financiamiento enviada';
                break;
        }

        if (!$paymentSuccess && $paymentMethod === 'tarjeta') {
            throw new Exception("El pago con tarjeta fue rechazado");
        }

        // 6. Actualizar estado de la compra según resultado del pago
        $newStatus = $paymentSuccess ? ($paymentMethod === 'transferencia' ? 'Pendiente' : 'Completado') : 'Rechazado';
        $stmt = $conn->prepare("UPDATE compras SET estado = ? WHERE id = ?");
        $stmt->execute([$newStatus, $purchaseId]);

        // 7. Registrar resultado del pago en el historial
        $stmt = $conn->prepare("INSERT INTO historial_compras (compra_id, usuario_id, accion, detalles) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $purchaseId,
            $userId,
            'Resultado pago',
            json_encode([
                'estado' => $newStatus,
                'mensaje' => $paymentMessage
            ])
        ]);

        // 8. Si el pago fue exitoso, actualizar estado del vehículo
        if ($paymentSuccess && $newStatus === 'Completado') {
            $stmt = $conn->prepare("UPDATE vehiculos SET estado = 'Vendido' WHERE id = ?");
            $stmt->execute([$carId]);
        }

        // Confirmar transacción
        $conn->commit();

        // Enviar notificación por email
        enviarEmailConfirmacion($userId, $purchaseId, $newStatus);

        // Redirigir a página de confirmación
        $_SESSION['purchase_data'] = [
            'success' => true,
            'purchase_id' => $purchaseId,
            'status' => $newStatus,
            'message' => $paymentMessage,
            'vehicle_id' => $carId
        ];
        
        header('Location: confirmacion-compra.php');
        exit();

    } catch (Exception $e) {
        // Revertir transacción en caso de error
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        
        // Registrar error
        error_log("Error en compra: " . $e->getMessage());
        
        // Redirigir a página de error con mensaje
        $_SESSION['purchase_error'] = $e->getMessage();
        header('Location: error-compra.php');
        exit();
    }
} else {
    // Si no es POST, redirigir al catálogo
    header('Location: catalogo-protegido.php');
    exit();
}

// Función para simular procesamiento de tarjeta (reemplazar con conexión real a pasarela de pago)
function procesarPagoTarjeta($cardNumber, $amount) {
    // Simular validación de tarjeta
    if (strlen($cardNumber) !== 16 || !is_numeric($cardNumber)) {
        return false;
    }
    
    // Simular rechazo aleatorio (solo para pruebas)
    return rand(0, 10) > 2; // 80% de probabilidad de éxito
}

// Función para enviar email de confirmación
function enviarEmailConfirmacion($userId, $purchaseId, $status) {
    // En implementación real, enviar email al usuario
    // Aquí solo se registra en el log para ejemplo
    error_log("Email enviado al usuario $userId sobre compra $purchaseId con estado $status");
}