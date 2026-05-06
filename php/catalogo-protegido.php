<?php
// catalogo-protegido.php
session_start();

// Verificar autenticación
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=catalogo-protegido.php');
    exit();
}

require_once 'includes/db.php';
$db = new Database();
$conn = $db->connect();

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Exclusivo - DamWoon Perú</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/catalogo-protegido.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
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
            <div class="user-dropdown">
                <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user['nombre']); ?></span>
                <div class="dropdown-content">
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="catalog-hero">
        <div class="hero-content">
            <h1>CATÁLOGO EXCLUSIVO</h1>
            <p>Bienvenido <?php echo htmlspecialchars($user['nombre']); ?>, descubre nuestra selección premium</p>
        </div>
    </section>

    <div class="container">
        <section class="filter-section">
            <div class="filter-container">
                <div class="filter-group">
                    <label for="brandFilter">Marca:</label>
                    <select id="brandFilter">
                        <option value="all">Todas las marcas</option>
                        <option value="toyota">Toyota</option>
                        <option value="honda">Honda</option>
                        <option value="hyundai">Hyundai</option>
                        <option value="kia">Kia</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="priceFilter">Rango de precios:</label>
                    <select id="priceFilter">
                        <option value="all">Todos los precios</option>
                        <option value="0-25000">$0 - $25,000</option>
                        <option value="25000-40000">$25,000 - $40,000</option>
                        <option value="40000-60000">$40,000 - $60,000</option>
                        <option value="60000+">Más de $60,000</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="typeFilter">Tipo de vehículo:</label>
                    <select id="typeFilter">
                        <option value="all">Todos los tipos</option>
                        <option value="sedan">Sedán</option>
                        <option value="suv">SUV</option>
                        <option value="hatchback">Hatchback</option>
                        <option value="pickup">Pickup</option>
                    </select>
                </div>
                
                <button class="filter-btn">Filtrar</button>
                <button class="reset-btn">Reiniciar</button>
            </div>
        </section>

        <section class="catalog-grid">
            <div class="car-card" data-brand="toyota" data-price="32000" data-type="suv">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="../img/toyota-rav4.webp" alt="Toyota RAV4">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Toyota RAV4 XLE</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Híbrido</span>
                        <span><i class="fas fa-tachometer-alt"></i> 2.5L</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$32,000</span>
                        <span class="msrp">$34,500 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="toyota" data-price="36000" data-type="pickup">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="../img/toyota-hilux.jpg" alt="Toyota Hilux">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Toyota Hilux 4x4</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Diésel</span>
                        <span><i class="fas fa-tachometer-alt"></i> 2.8L Turbo</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$36,000</span>
                        <span class="msrp">$39,000 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="honda" data-price="28000" data-type="sedan">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="img/honda-accord.webp" alt="Honda Accord">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Honda Accord EX-L</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Gasolina</span>
                        <span><i class="fas fa-tachometer-alt"></i> 1.5L Turbo</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$28,000</span>
                        <span class="msrp">$30,500 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="honda" data-price="34000" data-type="suv">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="../img/honda-crv.jpg" alt="Honda CR-V">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Honda CR-V EX-L</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Gasolina</span>
                        <span><i class="fas fa-tachometer-alt"></i> 1.5L Turbo</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$34,000</span>
                        <span class="msrp">$36,500 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="hyundai" data-price="22000" data-type="hatchback">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="img/hyundai-elantra.jpeg" alt="Hyundai Elantra">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Hyundai Elantra SEL</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Gasolina</span>
                        <span><i class="fas fa-tachometer-alt"></i> 2.0L</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$22,000</span>
                        <span class="msrp">$24,000 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="hyundai" data-price="29000" data-type="suv">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="../img/hyundai-tucson.jpg" alt="Hyundai Tucson">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Hyundai Tucson Limited</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Gasolina</span>
                        <span><i class="fas fa-tachometer-alt"></i> 2.5L</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$29,000</span>
                        <span class="msrp">$32,000 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="kia" data-price="26000" data-type="suv">
                <div class="car-badge">SEMINUEVO</div>
                <div class="car-image">
                    <img src="img/kia-sportage.jpg" alt="Kia Sportage">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2022</span>
                        <span class="car-mileage">8,200 km</span>
                    </div>
                    <h3 class="car-title">Kia Sportage LX</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Gasolina</span>
                        <span><i class="fas fa-tachometer-alt"></i> 2.4L</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$26,000</span>
                        <span class="msrp">$29,500 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
            
            <div class="car-card" data-brand="kia" data-price="31000" data-type="suv">
                <div class="car-badge">NUEVO</div>
                <div class="car-image">
                    <img src="../img/kia-sorento.jpg" alt="Kia Sorento">
                    <div class="car-overlay">
                        <button class="quick-view">Vista rápida</button>
                    </div>
                </div>
                <div class="car-info">
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                    </div>
                    <h3 class="car-title">Kia Sorento SX</h3>
                    <div class="car-features">
                        <span><i class="fas fa-gas-pump"></i> Gasolina</span>
                        <span><i class="fas fa-tachometer-alt"></i> 2.5L Turbo</span>
                        <span><i class="fas fa-car"></i> Automático</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$31,000</span>
                        <span class="msrp">$34,500 MSRP</span>
                    </div>
                    <div class="car-actions">
                        <button class="btn-quote">Cotizar</button>
                        <button class="btn-details">Ver detalles</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="brand-showcase">
            <h2 class="section-title">EXPLORA POR MARCAS</h2>
            <div class="brands-grid">
                <div class="brand-card">
                    <img src="../img/logo-toyota.png" alt="Toyota">
                    <h3>Toyota</h3>
                    <a href="marcas.html?brand=toyota" class="brand-btn">Ver modelos</a>
                </div>
                <div class="brand-card">
                    <img src="../img/logo-honda.png" alt="Honda">
                    <h3>Honda</h3>
                    <a href="marcas.html?brand=honda" class="brand-btn">Ver modelos</a>
                </div>
                <div class="brand-card">
                    <img src="../img/logo-hyundai.png" alt="Hyundai">
                    <h3>Hyundai</h3>
                    <a href="marcas.html?brand=hyundai" class="brand-btn">Ver modelos</a>
                </div>
                <div class="brand-card">
                    <img src="../img/logo-kia.png" alt="Kia">
                    <h3>Kia</h3>
                    <a href="marcas.html?brand=kia" class="brand-btn">Ver modelos</a>
                </div>
            </div>
        </section>
    </div>

    <div id="quickViewModal" class="modal">
        <div class="modal-content">
            <button class="close-modal">&times;</button>
            <div class="modal-car-details">
                <div class="modal-car-gallery">
                    <div class="main-image">
                        <img id="modalMainImage" src="img/toyota-rav4.webp" alt="Vehículo">
                    </div>
                    <div class="thumbnail-grid">
                        <img src="../img/toyota-rav4.webp" alt="Vehículo 1" class="thumbnail active">
                        <img src="../img/toyota-rav4-interior.jpeg" alt="Vehículo 2" class="thumbnail">
                        <img src="../img/toyota-rav4-back.avif" alt="Vehículo 3" class="thumbnail">
                        <img src="../img/toyota-rav4.webp" alt="Vehículo 4" class="thumbnail">
                    </div>
                </div>
                <div class="modal-car-info">
                    <h2 id="modalCarTitle">Toyota RAV4 XLE</h2>
                    <div class="car-meta">
                        <span class="car-year">2023</span>
                        <span class="car-mileage">0 km</span>
                        <span class="car-stock">Disponible</span>
                    </div>
                    <div class="car-price">
                        <span class="price">$32,000</span>
                        <span class="msrp">$34,500 MSRP</span>
                    </div>
                    <div class="car-features">
                        <h3>Características principales</h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Motor 2.5L 4 cilindros</li>
                            <li><i class="fas fa-check"></i> Transmisión automática</li>
                            <li><i class="fas fa-check"></i> Tracción delantera</li>
                            <li><i class="fas fa-check"></i> Sistema de infoentretenimiento 8"</li>
                            <li><i class="fas fa-check"></i> Cámara de visión trasera</li>
                            <li><i class="fas fa-check"></i> Control crucero adaptativo</li>
                            <li><i class="fas fa-check"></i> Asientos de tela premium</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="car-actions">
            <button class="btn-buy" data-car-id="123">Comprar Ahora</button>
            <button class="btn-details">Ver detalles</button>
        </div>
    </div>

    <!-- Modal de compra -->
    <div id="purchaseModal" class="modal">
        <div class="modal-content">
            <button class="close-modal">&times;</button>
            <h2>Proceso de Compra</h2>
            <div class="purchase-steps">
                <div class="step active" data-step="1">
                    <span>1</span>
                    <p>Confirmación</p>
                </div>
                <div class="step" data-step="2">
                    <span>2</span>
                    <p>Método de Pago</p>
                </div>
                <div class="step" data-step="3">
                    <span>3</span>
                    <p>Confirmación</p>
                </div>
            </div>
            
            <div class="step-content" id="step1">
                <h3>Confirmar Vehículo</h3>
                <div class="car-summary">
                    <img id="purchaseCarImage" src="" alt="Vehículo">
                    <div class="car-info">
                        <h4 id="purchaseCarTitle"></h4>
                        <p id="purchaseCarPrice"></p>
                        <p id="purchaseCarDetails"></p>
                    </div>
                </div>
                <button class="btn-next" data-next="2">Continuar</button>
            </div>
            
            <div class="step-content hidden" id="step2">
                <h3>Método de Pago</h3>
                <div class="payment-methods">
                    <div class="method">
                        <input type="radio" name="payment" id="creditCard" checked>
                        <label for="creditCard">
                            <i class="far fa-credit-card"></i>
                            Tarjeta de Crédito
                        </label>
                    </div>
                    <div class="method">
                        <input type="radio" name="payment" id="bankTransfer">
                        <label for="bankTransfer">
                            <i class="fas fa-university"></i>
                            Transferencia Bancaria
                        </label>
                    </div>
                    <div class="method">
                        <input type="radio" name="payment" id="financing">
                        <label for="financing">
                            <i class="fas fa-file-contract"></i>
                            Financiamiento
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="cardNumber">Número de Tarjeta</label>
                    <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="expiryDate">Fecha de Expiración</label>
                        <input type="text" id="expiryDate" placeholder="MM/AA">
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" placeholder="123">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn-prev" data-prev="1">Atrás</button>
                    <button class="btn-next" data-next="3">Continuar</button>
                </div>
            </div>
            
            <div class="step-content hidden" id="step3">
                <h3>Confirmar Compra</h3>
                <div class="confirmation-message">
                    <i class="fas fa-check-circle"></i>
                    <p>¿Estás seguro que deseas completar la compra de este vehículo?</p>
                </div>
                <div class="purchase-summary">
                    <h4>Resumen de Compra</h4>
                    <div class="summary-item">
                        <span>Vehículo:</span>
                        <span id="summaryCar"></span>
                    </div>
                    <div class="summary-item">
                        <span>Precio:</span>
                        <span id="summaryPrice"></span>
                    </div>
                    <div class="summary-item">
                        <span>Método de Pago:</span>
                        <span id="summaryMethod"></span>
                    </div>
                    <div class="summary-total">
                        <span>Total:</span>
                        <span id="summaryTotal"></span>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn-prev" data-prev="2">Atrás</button>
                    <button id="confirmPurchase">Confirmar Compra</button>
                </div>
            </div>
        </div>
        <form id="purchaseForm" method="POST">
    <!-- Paso 1: Confirmación -->
    <div class="step-content" id="step1">
        <h3>Confirmar Vehículo</h3>
        <div class="car-summary">
            <img id="purchaseCarImage" src="" alt="Vehículo">
            <div class="car-info">
                <h4 id="purchaseCarTitle"></h4>
                <p id="purchaseCarPrice" class="price"></p>
                <p id="purchaseCarDetails"></p>
            </div>
        </div>
        <input type="hidden" name="car_id" id="carId">
        <input type="hidden" name="amount" id="carPrice">
        <button type="button" class="btn-next" data-next="2">Continuar</button>
    </div>
    
    <!-- Paso 2: Método de Pago -->
    <div class="step-content hidden" id="step2">
        <h3>Método de Pago</h3>
        <div class="payment-methods">
            <div class="method">
                <input type="radio" name="payment_method" id="creditCard" value="credit_card" checked>
                <label for="creditCard">
                    <i class="far fa-credit-card"></i>
                    Tarjeta de Crédito
                </label>
            </div>
            <div class="method">
                <input type="radio" name="payment_method" id="bankTransfer" value="bank_transfer">
                <label for="bankTransfer">
                    <i class="fas fa-university"></i>
                    Transferencia Bancaria
                </label>
            </div>
            <div class="method">
                <input type="radio" name="payment_method" id="financing" value="financing">
                <label for="financing">
                    <i class="fas fa-file-contract"></i>
                    Financiamiento
                </label>
            </div>
        </div>
        
        <div id="creditCardFields">
            <div class="form-group">
                <label for="cardNumber">Número de Tarjeta</label>
                <input type="text" id="cardNumber" name="card_number" placeholder="1234 5678 9012 3456" maxlength="16">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="expiryDate">Fecha de Expiración</label>
                    <input type="text" id="expiryDate" name="card_expiry" placeholder="MM/AA" maxlength="5">
                </div>
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" name="card_cvv" placeholder="123" maxlength="4">
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="button" class="btn-prev" data-prev="1">Atrás</button>
            <button type="button" class="btn-next" data-next="3">Continuar</button>
        </div>
    </div>
    
    <!-- Paso 3: Confirmación -->
    <div class="step-content hidden" id="step3">
        <h3>Confirmar Compra</h3>
        <div class="confirmation-message">
            <i class="fas fa-check-circle"></i>
            <p>¿Estás seguro que deseas completar la compra de este vehículo?</p>
        </div>
        <div class="purchase-summary">
            <h4>Resumen de Compra</h4>
            <div class="summary-item">
                <span>Vehículo:</span>
                <span id="summaryCar"></span>
            </div>
            <div class="summary-item">
                <span>Precio:</span>
                <span id="summaryPrice"></span>
            </div>
            <div class="summary-item">
                <span>Método de Pago:</span>
                <span id="summaryMethod"></span>
            </div>
            <div class="summary-total">
                <span>Total:</span>
                <span id="summaryTotal"></span>
            </div>
        </div>
        
        <div class="terms-checkbox">
            <input type="checkbox" id="terms" name="terms" required>
            <label for="terms">Acepto los <a href="terminos.html" target="_blank">Términos y Condiciones</a> y la <a href="privacidad.html" target="_blank">Política de Privacidad</a></label>
        </div>
        
        <div class="form-actions">
            <button type="button" class="btn-prev" data-prev="2">Atrás</button>
            <button type="submit" id="confirmPurchase" class="btn-confirm">Confirmar Compra</button>
         </div>
           </div>
        </form>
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
                <a href="dashboard.php">Inicio</a>
                <a href="../marcas.html">Marcas</a>
                <a href="../formasPago.html">Formas de Pago</a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 DamWoon Perú. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="../js/catalogo-protegido.js"></script>
    <script>
    // Manejo del proceso de compra
    document.querySelectorAll('.btn-buy').forEach(btn => {
        btn.addEventListener('click', function() {
            const carId = this.getAttribute('data-car-id');
            const carCard = this.closest('.car-card');
            
            // Llenar información del vehículo en el modal
            document.getElementById('purchaseCarTitle').textContent = carCard.querySelector('.car-title').textContent;
            document.getElementById('purchaseCarPrice').textContent = carCard.querySelector('.price').textContent;
            document.getElementById('purchaseCarImage').src = carCard.querySelector('.car-image img').src;
            
            // Mostrar modal
            document.getElementById('purchaseModal').style.display = 'block';
        });
    });

    // Navegación entre pasos
    document.querySelectorAll('.btn-next').forEach(btn => {
        btn.addEventListener('click', function() {
            const nextStep = this.getAttribute('data-next');
            showStep(nextStep);
        });
    });

    document.querySelectorAll('.btn-prev').forEach(btn => {
        btn.addEventListener('click', function() {
            const prevStep = this.getAttribute('data-prev');
            showStep(prevStep);
        });
    });

    function showStep(step) {
        // Ocultar todos los pasos
        document.querySelectorAll('.step-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Mostrar el paso seleccionado
        document.getElementById(`step${step}`).classList.remove('hidden');
        
        // Actualizar indicador de pasos
        document.querySelectorAll('.step').forEach(stepEl => {
            stepEl.classList.remove('active');
            if(stepEl.getAttribute('data-step') === step) {
                stepEl.classList.add('active');
            }
        });
    }

    // Confirmar compra
    document.getElementById('confirmPurchase').addEventListener('click', async function() {
    const confirmBtn = this;
    const form = document.getElementById('purchaseForm');
    const modal = document.getElementById('purchaseModal');
    
    // Validar términos y condiciones
    if (!document.getElementById('terms').checked) {
        showAlert('Debes aceptar los términos y condiciones', 'error');
        return;
    }

    // Mostrar estado de carga
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';

    try {
        // Recolectar datos del formulario
        const formData = new FormData(form);
        
        // Validar método de pago
        const paymentMethod = formData.get('payment_method');
        if (!paymentMethod) {
            throw new Error('Selecciona un método de pago');
        }

        // Validación adicional para tarjetas
        if (paymentMethod === 'credit_card') {
            const cardNumber = formData.get('card_number');
            const cardExpiry = formData.get('card_expiry');
            const cardCvv = formData.get('card_cvv');
            
            if (!cardNumber || !cardExpiry || !cardCvv) {
                throw new Error('Completa todos los datos de pago');
            }
            
            if (!/^\d{16}$/.test(cardNumber)) {
                throw new Error('Número de tarjeta inválido (16 dígitos requeridos)');
            }
            
            if (!/^\d{3,4}$/.test(cardCvv)) {
                throw new Error('CVV inválido (3 o 4 dígitos requeridos)');
            }
        }

        // Enviar datos al servidor
        const response = await fetch('procesar-compra.php', {
            method: 'POST',
            body: formData
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Error en el servidor');
        }

        // Procesar respuesta exitosa
        const result = await response.json();
        
        if (result.success) {
            // Mostrar confirmación y redirigir
            showAlert(result.message, 'success');
            
            // Cerrar modal después de 2 segundos
            setTimeout(() => {
                modal.style.display = 'none';
                window.location.href = result.redirect || 'mis-compras.php';
            }, 2000);
        } else {
            throw new Error(result.message || 'Error al procesar la compra');
        }
        
    } catch (error) {
        // Mostrar error al usuario
        showAlert(error.message, 'error');
        
        // Registrar error en consola para desarrollo
        console.error('Error en compra:', error);
        
        // Restaurar botón
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = 'Confirmar Compra';
    }
});

// Función para mostrar alertas
function showAlert(message, type) {
    // Eliminar alertas anteriores
    const oldAlert = document.querySelector('.purchase-alert');
    if (oldAlert) oldAlert.remove();
    
    // Crear elemento de alerta
    const alert = document.createElement('div');
    alert.className = `purchase-alert ${type}`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    // Insertar en el modal
    const modalContent = document.querySelector('.modal-content');
    modalContent.insertBefore(alert, modalContent.firstChild);
    
    // Desvanecer después de 5 segundos
    setTimeout(() => {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
}
    </script>
</body>
</html>