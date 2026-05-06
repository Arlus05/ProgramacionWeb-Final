document.addEventListener('DOMContentLoaded', function() {
    // Manejar clic en botones "Comprar"
    document.querySelectorAll('.btn-buy').forEach(btn => {
        btn.addEventListener('click', function() {
            const carId = this.dataset.carId;
            const carCard = this.closest('.car-card');
            
            // Obtener datos del vehículo
            const carData = {
                id: carId,
                title: carCard.querySelector('.car-title').textContent,
                price: carCard.querySelector('.price').textContent,
                image: carCard.querySelector('.car-image img').src,
                details: Array.from(carCard.querySelectorAll('.car-features span'))
                    .map(span => span.textContent).join(' • ')
            };
            
            // Mostrar modal de compra con los datos
            showPurchaseModal(carData);
        });
    });

    // Mostrar modal de compra
    function showPurchaseModal(carData) {
        const modal = document.getElementById('purchaseModal');
        
        // Llenar datos del vehículo en el paso 1
        document.getElementById('purchaseCarTitle').textContent = carData.title;
        document.getElementById('purchaseCarPrice').textContent = carData.price;
        document.getElementById('purchaseCarImage').src = carData.image;
        document.getElementById('purchaseCarDetails').textContent = carData.details;
        
        // Guardar datos en el formulario
        document.getElementById('carId').value = carData.id;
        document.getElementById('carPrice').value = carData.price.replace(/[^0-9.]/g, '');
        
        // Mostrar modal y reiniciar pasos
        modal.style.display = 'block';
        showStep(1);
    }

    // Navegación entre pasos
    document.querySelectorAll('[data-next], [data-prev]').forEach(btn => {
        btn.addEventListener('click', function() {
            const step = this.dataset.next || this.dataset.prev;
            if (validateStep(step)) {
                showStep(step);
            }
        });
    });

    // Validar cada paso antes de avanzar
    function validateStep(step) {
        const currentStep = document.querySelector('.step-content:not(.hidden)').id.replace('step', '');
        
        if (step === '2' && currentStep === '1') {
            // Validar paso 1 (confirmación)
            return true;
        }
        
        if (step === '3' && currentStep === '2') {
            // Validar paso 2 (pago)
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethod) {
                alert('Selecciona un método de pago');
                return false;
            }
            
            if (paymentMethod.value === 'credit_card') {
                const cardNumber = document.getElementById('cardNumber').value;
                const expiry = document.getElementById('expiryDate').value;
                const cvv = document.getElementById('cvv').value;
                
                if (!cardNumber || !expiry || !cvv) {
                    alert('Completa todos los datos de la tarjeta');
                    return false;
                }
                
                if (!/^\d{16}$/.test(cardNumber)) {
                    alert('Número de tarjeta inválido (16 dígitos requeridos)');
                    return false;
                }
                
                if (!/^\d{3,4}$/.test(cvv)) {
                    alert('CVV inválido (3 o 4 dígitos requeridos)');
                    return false;
                }
            }
            
            return true;
        }
        
        return true;
    }

    // Mostrar paso específico
    function showStep(step) {
        // Ocultar todos los pasos
        document.querySelectorAll('.step-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Mostrar paso actual
        document.getElementById(`step${step}`).classList.remove('hidden');
        
        // Actualizar indicador visual
        document.querySelectorAll('.step').forEach(stepEl => {
            stepEl.classList.remove('active');
            if (stepEl.dataset.step === step) {
                stepEl.classList.add('active');
            }
        });
        
        // Actualizar resumen en paso 3
        if (step === '3') {
            updateSummary();
        }
    }

    // Actualizar resumen de compra
    function updateSummary() {
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
        const paymentText = {
            'credit_card': 'Tarjeta de Crédito',
            'bank_transfer': 'Transferencia Bancaria',
            'financing': 'Financiamiento'
        };
        
        document.getElementById('summaryCar').textContent = 
            document.getElementById('purchaseCarTitle').textContent;
            
        document.getElementById('summaryPrice').textContent = 
            document.getElementById('purchaseCarPrice').textContent;
            
        document.getElementById('summaryMethod').textContent = 
            paymentText[paymentMethod.value] || paymentMethod.value;
            
        document.getElementById('summaryTotal').textContent = 
            document.getElementById('purchaseCarPrice').textContent;
    }

    // Manejar envío del formulario
    document.getElementById('confirmPurchase').addEventListener('click', function() {
        const formData = new FormData(document.getElementById('purchaseForm'));
        
        // Validar términos y condiciones
        if (!document.getElementById('terms').checked) {
            alert('Debes aceptar los términos y condiciones');
            return;
        }
        
        // Mostrar loader
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        
        // Enviar datos al servidor
        fetch('procesar-compra.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            return response;
        })
        .catch(error => {
            console.error('Error:', error);
            window.location.href = 'error-compra.php';
        });
        
        // Nota: La redirección se manejará desde el servidor
    });

    // Cerrar modal
    document.querySelector('.close-modal').addEventListener('click', function() {
        document.getElementById('purchaseModal').style.display = 'none';
    });
});
