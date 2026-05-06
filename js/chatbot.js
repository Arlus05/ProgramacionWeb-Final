document.addEventListener('DOMContentLoaded', function() {
    const chatbotButton = document.getElementById('chatbot-button');
    const chatbotContainer = document.getElementById('chatbot-container');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSend = document.getElementById('chatbot-send');

    // Respuestas mejoradas con más opciones
    const responses = {
        'hola': '¡Hola! 👋 Bienvenido a DamWoon Perú. ¿En qué puedo ayudarte hoy?',
        '1': '⏰ Nuestros horarios de atención son:<br><strong>Lunes a Sábado</strong><br>9:00 am - 7:00 pm',
        '2': '💳 <strong>Formas de pago aceptadas:</strong><br>- Tarjetas (Visa, Mastercard, Amex)<br>- Transferencias bancarias<br>- Financiamiento directo',
        '3': '📝 <strong>Requisitos para cotización:</strong><br>1. DNI vigente<br>2. Recibo de servicios<br>3. Antecedentes crediticios<br>Visite nuestra sección de <a href="cotizacion.html">Registrarse</a>',
        '4': '📞 <strong>Contacto:</strong><br>Tel: (01) 234-5678<br>Cel: 912-345-678<br>Email: info@damwoonperu.com<br>📍 Av. Automotriz 123, Lima',
        'gracias': '¡Gracias por contactarnos! 😊 ¿Hay algo más en lo que pueda ayudarte?',
        'default': '🔍 No entendí tu consulta. Por favor elige una opción:<br>1. Horarios<br>2. Pagos<br>3. Cotización<br>4. Contacto'
    };

    // Mensajes con formato HTML
    function appendMessage(message, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('chatbot-message', sender);
        messageDiv.innerHTML = message;
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Saludo inicial mejorado
    function showWelcomeMessage() {
        appendMessage(responses['hola'], 'bot');
        appendMessage('Por favor selecciona:', 'bot');
        appendMessage('1. ⏰ Horario de atención', 'bot');
        appendMessage('2. 💳 Formas de pago', 'bot');
        appendMessage('3. 📝 Requisitos para cotización', 'bot');
        appendMessage('4. 📞 Contacto', 'bot');
    }

    // Procesar mensajes del usuario
    function processUserMessage(message) {
        const lowerMessage = message.toLowerCase();
        
        if (lowerMessage.includes('hola') || lowerMessage.includes('buenos')) {
            appendMessage(responses['hola'], 'bot');
        } else if (lowerMessage.includes('gracias') || lowerMessage.includes('agrade')) {
            appendMessage(responses['gracias'], 'bot');
        } else if (/^[1-4]$/.test(message)) {
            appendMessage(responses[message], 'bot');
        } else {
            appendMessage(responses['default'], 'bot');
        }
        
        // Mostrar opciones nuevamente después de 1.5 segundos
        setTimeout(() => {
            appendMessage('¿Necesitas algo más? Elige una opción:', 'bot');
            appendMessage('1. ⏰ Horarios | 2. 💳 Pagos', 'bot');
            appendMessage('3. 📝 Cotización | 4. 📞 Contacto', 'bot');
        }, 1500);
    }

    // Event Listeners
    chatbotButton.addEventListener('click', function() {
        chatbotContainer.style.display = chatbotContainer.style.display === 'none' ? 'flex' : 'none';
        if (chatbotContainer.style.display === 'flex' && chatbotMessages.children.length === 0) {
            showWelcomeMessage();
        }
    });

    chatbotSend.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });

    function sendMessage() {
        const userMessage = chatbotInput.value.trim();
        if (userMessage) {
            appendMessage(userMessage, 'user');
            chatbotInput.value = '';
            setTimeout(() => processUserMessage(userMessage), 500);
        }
    }

    // Animación del botón
    setInterval(() => {
        chatbotButton.style.transform = 'scale(1.05)';
        setTimeout(() => {
            chatbotButton.style.transform = 'scale(1)';
        }, 1000);
    }, 5000);
});