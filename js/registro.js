document.addEventListener('DOMContentLoaded', function() {
    // 1. Menú responsive
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.links');
    
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            this.classList.toggle('open');
        });
    }

    // 2. Chatbot
    const chatbotButton = document.getElementById('chatbot-button');
    const chatbotContainer = document.getElementById('chatbot-container');
    const chatbotClose = document.querySelector('.chatbot-close');
    
    if (chatbotButton && chatbotContainer) {
        chatbotButton.addEventListener('click', function() {
            chatbotContainer.style.display = chatbotContainer.style.display === 'flex' ? 'none' : 'flex';
        });
    }
    
    if (chatbotClose && chatbotContainer) {
        chatbotClose.addEventListener('click', function() {
            chatbotContainer.style.display = 'none';
        });
    }

    // 3. Formulario de registro
    const registrationForm = document.getElementById('registrationForm');
    
    if (registrationForm) {
        // Validación en tiempo real
        const inputs = registrationForm.querySelectorAll('input[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', validateField);
        });

        // Validación de confirmación de contraseña
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm-password');
        if (password && confirmPassword) {
            confirmPassword.addEventListener('blur', function() {
                if (this.value !== password.value) {
                    showError(this, 'Las contraseñas no coinciden');
                } else {
                    clearError(this);
                }
            });
        }

        registrationForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validar todos los campos
            let isValid = true;
            inputs.forEach(input => {
                if (!validateField({ target: input })) {
                    isValid = false;
                }
            });

            // Validar términos y condiciones
            const terms = document.getElementById('terms');
            if (!terms.checked) {
                showError(terms, 'Debes aceptar los términos y condiciones');
                isValid = false;
            } else {
                clearError(terms);
            }

            if (!isValid) {
                alert('Por favor complete correctamente todos los campos requeridos');
                return;
            }

            // Obtener datos del formulario
            const formData = {
                name: document.getElementById('name').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                password: document.getElementById('password').value,
                confirm_password: document.getElementById('confirm-password').value,
                dni: document.getElementById('dni').value.trim(),
                user_type: document.querySelector('input[name="user_type"]:checked').value,
                terms: document.getElementById('terms').checked
            };

            try {
                const response = await fetch('php/registro.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('successMessage').textContent = 
                        result.userType === 'comprador' 
                            ? '¡Bienvenido comprador!' 
                            : '¡Bienvenido vendedor!';
                    document.getElementById('successModal').style.display = 'flex';
                    
                    // Redirección después de 3 segundos
                    setTimeout(() => {
                        window.location.href = result.userType === 'comprador' 
                            ? 'catalogo.html' 
                            : 'vendedor/dashboard.html';
                    }, 3000);
                } else {
                    // Mostrar errores específicos si vienen del servidor
                    if (result.errors) {
                        Object.entries(result.errors).forEach(([field, message]) => {
                            const input = document.querySelector(`[name="${field}"]`);
                            if (input) showError(input, message);
                        });
                    } else {
                        alert(result.message || 'Error en el registro');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error de conexión con el servidor');
            }
        });
    }

    // Funciones auxiliares
    function validateField(e) {
        const field = e.target;
        const errorElement = field.nextElementSibling?.nextElementSibling;
        
        if (!field.checkValidity()) {
            let message = '';
            if (field.validity.valueMissing) {
                message = 'Este campo es requerido';
            } else if (field.validity.patternMismatch) {
                if (field.id === 'phone') {
                    message = 'Debe ser un número de 9 dígitos que empiece con 9';
                } else if (field.id === 'dni') {
                    message = 'El DNI debe tener 8 dígitos';
                } else if (field.id === 'name') {
                    message = 'Solo se permiten letras y espacios';
                }
            } else if (field.validity.tooShort) {
                message = `Mínimo ${field.minLength} caracteres`;
            } else if (field.type === 'email' && field.validity.typeMismatch) {
                message = 'Correo electrónico inválido';
            }
            
            showError(field, message);
            return false;
        }
        
        clearError(field);
        return true;
    }

    function showError(field, message) {
        const errorElement = field.nextElementSibling?.nextElementSibling;
        if (errorElement) {
            errorElement.textContent = message;
            field.classList.add('error');
        }
    }

    function clearError(field) {
        const errorElement = field.nextElementSibling?.nextElementSibling;
        if (errorElement) {
            errorElement.textContent = '';
            field.classList.remove('error');
        }
    }
});

// Función global para cerrar modal
function closeModal() {
    const modal = document.getElementById('successModal');
    if (modal) modal.style.display = 'none';
}