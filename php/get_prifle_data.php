<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['error' => 'No autenticado']);
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];

$favoritos = $pdo->prepare("SELECT * FROM favoritos WHERE usuario_id = ?");
$favoritos->execute([$usuario_id]);

// Obtener cotizaciones
$cotizaciones = $pdo->prepare("SELECT * FROM cotizaciones WHERE usuario_id = ? ORDER BY fecha DESC LIMIT 3");
$cotizaciones->execute([$usuario_id]);

echo json_encode([
    'favoritos' => $favoritos->fetchAll(),
    'cotizaciones' => $cotizaciones->fetchAll()
]);
?>