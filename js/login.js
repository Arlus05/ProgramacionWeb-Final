document.getElementById("loginForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    // Validación básica en frontend
    if (!email || !password) {
        alert("Por favor, completa todos los campos.");
        return;
    }

    try {
        // Simulación de envío a backend (reemplazar con fetch real)
        const response = await fetch("php/login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({ email, password }),
        });

        const data = await response.json();

        if (data.success) {
            // Redirigir al dashboard o página principal
            window.location.href = "Pag_prin.html";
        } else {
            alert(data.message || "Error al iniciar sesión");
        }
    } catch (error) {
        console.error("Error:", error);
        alert("Error de conexión");
    }
});