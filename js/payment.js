document.addEventListener('DOMContentLoaded', function() {
    const comparisonTabs = document.querySelectorAll('.comparison-tab');
    const comparisonResult = document.querySelector('.comparison-result');
    let selectedMethods = [];
    
    comparisonTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const method = this.dataset.method;
            
            if (this.classList.contains('active')) {
                this.classList.remove('active');
                selectedMethods = selectedMethods.filter(m => m !== method);
            } else {
                if (selectedMethods.length < 2) {
                    this.classList.add('active');
                    selectedMethods.push(method);
                } else {
                    alert('Solo puedes comparar 2 métodos a la vez. Deselecciona uno primero.');
                    return;
                }
            }
            
            updateComparisonResult();
        });
    });
    
    function updateComparisonResult() {
        if (selectedMethods.length === 2) {
            const method1 = getMethodDetails(selectedMethods[0]);
            const method2 = getMethodDetails(selectedMethods[1]);
            
            comparisonResult.innerHTML = `
                <div class="comparison-grid">
                    <div class="comparison-header">
                        <h3>Comparación de Métodos</h3>
                        <button class="clear-comparison">Limpiar</button>
                    </div>
                    <div class="comparison-row">
                        <div class="comparison-method">
                            <h4>${method1.name}</h4>
                            <img src="${method1.image}" alt="${method1.name}">
                        </div>
                        <div class="comparison-method">
                            <h4>${method2.name}</h4>
                            <img src="${method2.image}" alt="${method2.name}">
                        </div>
                    </div>
                    <div class="comparison-row">
                        <div class="comparison-features">
                            <ul>
                                ${method1.features.map(f => `<li>${f}</li>`).join('')}
                            </ul>
                        </div>
                        <div class="comparison-features">
                            <ul>
                                ${method2.features.map(f => `<li>${f}</li>`).join('')}
                            </ul>
                        </div>
                    </div>
                    <div class="comparison-row">
                        <div class="comparison-benefits">
                            <h5>Beneficios:</h5>
                            <p>${method1.benefits}</p>
                        </div>
                        <div class="comparison-benefits">
                            <h5>Beneficios:</h5>
                            <p>${method2.benefits}</p>
                        </div>
                    </div>
                    <div class="comparison-actions">
                        <a href="cotizacion.html" class="comparison-cta">Solicitar ${method1.name}</a>
                        <a href="cotizacion.html" class="comparison-cta">Solicitar ${method2.name}</a>
                    </div>
                </div>
            `;
            
            document.querySelector('.clear-comparison').addEventListener('click', clearComparison);
        } else if (selectedMethods.length === 1) {
            comparisonResult.innerHTML = '<p>Selecciona otro método para comparar</p>';
        } else {
            comparisonResult.innerHTML = '<p>Selecciona dos métodos de pago para compararlos</p>';
        }
    }
    
    function getMethodDetails(method) {
        const methods = {
            'efectivo': {
                name: 'Pago en Efectivo',
                image: 'pag1.svg',
                features: [
                    'Descuentos del 5% al 10%',
                    'Trámites ágiles y sin complicaciones',
                    'Entrega inmediata del vehículo'
                ],
                benefits: 'Ideal para quienes tienen el capital disponible y quieren obtener el máximo descuento.'
            },
            'financiamiento': {
                name: 'Financiamiento Bancario',
                image: 'pag2.jpeg',
                features: [
                    'Desde 8.9% TEA',
                    'Plazos de hasta 60 meses',
                    'Créditos aprobados en 24 horas'
                ],
                benefits: 'Perfecto para quienes prefieren pagar en cuotas mensuales con intereses competitivos.'
            },
            'leasing': {
                name: 'Leasing Automotriz',
                image: 'pag3.jpg',
                features: [
                    'Deduce el IGV (18%)',
                    'Cuotas fijas en dólares o soles',
                    'Opción de compra al final'
                ],
                benefits: 'Excelente para empresas que buscan beneficios tributarios y flexibilidad en pagos.'
            },
            'tasa-cero': {
                name: 'Tasa 0%',
                image: 'tasa.jpg',
                features: [
                    'Hasta 24 meses sin intereses',
                    'Varias tarjetas participantes',
                    'Aprobación rápida'
                ],
                benefits: 'Promoción especial con tarjetas de crédito de bancos aliados sin costos financieros.'
            },
            'canje': {
                name: 'Canje Vehicular',
                image: 'canje.webp',
                features: [
                    'Valuación inmediata',
                    'Proceso transparente',
                    'Complemento con otros pagos'
                ],
                benefits: 'Solución perfecta para quienes desean cambiar su auto actual por uno nuevo.'
            }
        };
        
        return methods[method];
    }
    
    function clearComparison() {
        selectedMethods = [];
        document.querySelectorAll('.comparison-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        updateComparisonResult();
    }
    
    const cardForm = document.getElementById('cardForm');
    const cardResultPlaceholder = document.querySelector('.card-result-placeholder');
    const cardResultContent = document.querySelector('.card-result-content');
    const cardInstallments = document.querySelector('.card-installments');
    
    if (typeof IMask !== 'undefined') {
        IMask(document.getElementById('cardNumber'), {
            mask: '0000 0000 0000 0000'
        });
        
        IMask(document.getElementById('cardExpiry'), {
            mask: 'MM/AA',
            blocks: {
                MM: {
                    mask: IMask.MaskedRange,
                    from: 1,
                    to: 12
                },
                AA: {
                    mask: IMask.MaskedRange,
                    from: new Date().getFullYear() - 2000,
                    to: 99
                }
            }
        });
        
        IMask(document.getElementById('cardCvc'), {
            mask: '000'
        });
    }
    
    cardForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
        const cardName = document.getElementById('cardName').value;
        const cardExpiry = document.getElementById('cardExpiry').value;
        const cardCvc = document.getElementById('cardCvc').value;
        const cardAmount = parseFloat(document.getElementById('cardAmount').value);
        
        if (cardNumber.length !== 16 || !/^\d+$/.test(cardNumber)) {
            alert('Por favor ingrese un número de tarjeta válido (16 dígitos)');
            return;
        }
        
        if (!cardName.trim()) {
            alert('Por favor ingrese el nombre como aparece en la tarjeta');
            return;
        }
        
        if (!cardExpiry || cardExpiry.length !== 5) {
            alert('Por favor ingrese una fecha de vencimiento válida (MM/AA)');
            return;
        }
        
        if (!cardCvc || cardCvc.length !== 3 || !/^\d+$/.test(cardCvc)) {
            alert('Por favor ingrese un CVV válido (3 dígitos)');
            return;
        }
        
        if (isNaN(cardAmount) || cardAmount <= 0) {
            alert('Por favor ingrese un monto válido');
            return;
        }
        
        simulateInstallments(cardAmount);
    });
    
    function simulateInstallments(amount) {
        cardResultPlaceholder.style.display = 'none';
        cardResultContent.style.display = 'block';
        
        const installments = [
            { months: 1, interest: 0, monthly: amount.toFixed(2) },
            { months: 3, interest: 0, monthly: (amount / 3).toFixed(2) },
            { months: 6, interest: 0, monthly: (amount / 6).toFixed(2) },
            { months: 12, interest: 0, monthly: (amount / 12).toFixed(2) },
            { months: 18, interest: 1.5, monthly: ((amount * 1.015) / 18).toFixed(2) },
            { months: 24, interest: 2.5, monthly: ((amount * 1.025) / 24).toFixed(2) }
        ];
        
        cardInstallments.innerHTML = `
            <h4>Opciones de pago para S/ ${amount.toFixed(2)}</h4>
            <div class="installment-options">
                ${installments.map(option => `
                    <div class="installment-option ${option.interest === 0 ? 'interest-free' : ''}">
                        <div class="installment-months">${option.months} cuotas</div>
                        <div class="installment-details">
                            <span class="installment-amount">S/ ${option.monthly}</span>
                            ${option.interest > 0 ? 
                                `<span class="installment-interest">+ ${option.interest}% interés</span>` : 
                                '<span class="installment-interest-free">Sin interés</span>'}
                        </div>
                    </div>
                `).join('')}
            </div>
            <p class="installment-disclaimer">* Las cuotas mostradas son referenciales y están sujetas a aprobación crediticia.</p>
        `;
    }
    
    document.querySelectorAll('.payment-compare').forEach(button => {
        button.addEventListener('click', function() {
            const method = this.dataset.method;
            const tab = document.querySelector(`.comparison-tab[data-method="${method}"]`);
            
            document.querySelectorAll('.comparison-tab').forEach(t => t.classList.remove('active'));
            selectedMethods = [];
            
            tab.classList.add('active');
            selectedMethods.push(method);
            
            updateComparisonResult();
            
            document.querySelector('.comparison-section').scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
    
    const financeButton = document.querySelector('.finance-button');
    financeButton.addEventListener('click', function() {
        const inputs = document.querySelectorAll('.finance-form input');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.borderColor = 'red';
            } else {
                input.style.borderColor = '';
            }
        });
        
        if (isValid) {
            alert('Su solicitud de asesoría ha sido enviada. Un ejecutivo se comunicará con usted en breve.');
            inputs.forEach(input => input.value = '');
        } else {
            alert('Por favor complete todos los campos del formulario.');
        }
    });
    
    const scrollIndicator = document.querySelector('.payment-scroll-indicator');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            document.querySelector('.container').scrollIntoView({
                behavior: 'smooth'
            });
        });
    }
});