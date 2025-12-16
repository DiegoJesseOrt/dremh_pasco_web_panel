/* assets/js/admin.js */

/**
 * ==========================================
 * LÓGICA DEL DASHBOARD (PANEL ADMINISTRATIVO)
 * ==========================================
 * Estas funciones se llaman directamente desde el HTML (onclick)
 */

// Función para Mostrar/Ocultar el formulario de "Nueva Publicación"
function toggleForm() {
    var form = document.getElementById('form-upload-container');
    
    // Verificamos que el elemento exista antes de intentar manipularlo
    if (form) {
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }
}

// Función para Mostrar/Ocultar Sidebar en dispositivos móviles
function toggleSidebar() {
    var sidebar = document.getElementById('mySidebar');
    var overlay = document.getElementById('sidebarOverlay');
    
    // Verificamos que ambos elementos existan
    if (sidebar && overlay) {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
}


/**
 * ==========================================
 * LÓGICA DEL LOGIN
 * ==========================================
 * Se ejecuta automáticamente cuando el sitio termina de cargar.
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Referencias a los elementos del Login
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('contrasena');

    // Validación de seguridad:
    // Solo ejecutamos este código si estamos en la página de Login (donde existen estos IDs).
    // Esto evita errores en la consola cuando estás en el Dashboard.
    if (togglePassword && passwordInput) {
        
        togglePassword.addEventListener('click', function () {
            // Alternar entre tipo 'password' y 'text'
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Cambiar el texto del botón
            this.textContent = type === 'password' ? 'Mostrar' : 'Ocultar';
        });
    }
});