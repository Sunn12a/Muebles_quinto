<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muebles Quinto - Sistema de Gestión</title>
    
    <!-- Fuente Obligatoria Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <!-- Archivo CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <!-- PANEL IZQUIERDO -->
    <div class="left-panel">
        <div class="logo-container">
            <i data-lucide="hammer" style="width: 46px; height: 46px; color: currentColor;"></i>
        </div>
        <h1>Muebles Quinto</h1>
        <p class="subtitle">Sistema de Gestión de Taller</p>
        
        <div class="divider"></div>
        
        <ul class="features-list">
            <li>Gestión de pedidos y producción</li>
            <li>Control de inventario de materiales</li>
            <li>Seguimiento de obras y proyectos</li>
        </ul>

        <div class="bottom-dot"></div>
    </div>

    <!-- PANEL DERECHO (FORMULARIO DE AUTENTICACIÓN) -->
    <div class="right-panel">
        <div class="top-right-brand">
            <span>•</span> MUEBLES QUINTO
        </div>

        <div class="form-wrapper">
            <h2>Iniciar Sesión</h2>
            <p class="form-subtitle">Ingrese sus credenciales para acceder al sistema</p>

            <!-- Alertas en caso de Errores o Bloqueos -->
            @if ($errors->any())
                <div class="alert-danger">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <!-- Input Correo Electrónico -->
                <div class="form-group">
                    <label for="correo_electronico">Correo Electrónico</label>
                    <div class="input-icon-wrapper">
                        <span class="prefix-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <input 
                            type="email" 
                            id="correo_electronico" 
                            name="correo_electronico" 
                            class="form-control" 
                            placeholder="ejemplo@correo.com"
                            value="{{ old('correo_electronico') }}" 
                            required 
                            autofocus
                        >
                    </div>
                </div>

                <!-- Input Contraseña -->
                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <div class="input-icon-wrapper">
                        <span class="prefix-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input 
                            type="password" 
                            id="contrasena" 
                            name="contrasena" 
                            class="form-control" 
                            placeholder="Contraseña de acceso" 
                            required
                        >
                        <!-- Icono de Ojo para la visualización -->
                        <button type="button" class="suffix-icon" id="togglePassword">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Botón de Envío -->
                <button type="submit" class="btn-login">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                    Iniciar Sesión
                </button>

                <div class="forgot-password-link">
                    <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                </div>
            </form>
        </div>

        <!-- Footer Técnico -->
        <div class="system-footer">
            Muebles Quinto © 2026 · v2.1.0 · Build 2026.06 · Windows 10 / 11
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#contrasena');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });

        // Protección contra doble envío del formulario de login
        document.querySelector('form').addEventListener('submit', function(event) {
            const boton = event.target.querySelector('button[type="submit"]');
            if (!boton || boton.disabled) return;
            boton.disabled = true;
            boton.textContent = 'Ingresando...';
        });
    </script>
</body>
</html>