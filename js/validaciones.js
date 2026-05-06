document.getElementById('registrationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Limpiar mensajes 
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    
    // Validación básica del formulario
    if (!this.checkValidity()) {
        // Mostrar mensajes de error 
        return;
    }
    
    const formData = {
        name: document.getElementById('name').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        password: document.getElementById('password').value,
        'confirm-password': document.getElementById('confirm-password').value,
        dni: document.getElementById('dni').value.trim(),
        'user-type': document.querySelector('input[name="user-type"]:checked').value,
        terms: document.getElementById('terms').checked
    };
    
    if (!formData.terms) {
        alert('Debes aceptar los términos y condiciones');
        return;
    }
    
    try {
        const response = await fetch('registro.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            // Manejar errores específicos
            if (data.message.includes('email')) {
                document.querySelector('#email + .error-message').textContent = data.message;
            } else if (data.message.includes('DNI')) {
                document.querySelector('#dni + .error-message').textContent = data.message;
            } else {
                alert(data.message || 'Error en el registro');
            }
            return;
        }
        
        // Registro exitoso
        const message = formData['user-type'] === 'buyer' 
            ? '¡Bienvenido comprador! Ahora puedes explorar nuestro catálogo de vehículos.' 
            : '¡Bienvenido vendedor! Te contactaremos pronto para completar tu registro.';
        
        document.getElementById('successMessage').textContent = message;
        document.getElementById('successModal').style.display = 'flex';
        
        // Guardar datos de usuario en sessionStorage
        sessionStorage.setItem('userRegistered', 'true');
        sessionStorage.setItem('userType', formData['user-type']);
        
        // Resetear formulario
        this.reset();
        
    } catch (error) {
        console.error('Error:', error);
        alert('Ocurrió un error al procesar tu registro. Por favor intenta nuevamente.');
    }
});

function closeModal() {
    document.getElementById('successModal').style.display = 'none';
    const userType = sessionStorage.getItem('userType');
    window.location.href = userType === 'buyer' ? 'cat.html' : 'login.html';
}