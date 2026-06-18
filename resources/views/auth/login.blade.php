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
    
    <!-- Archivo CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <!-- PANEL IZQUIERDO (IDÉNTICO A LA IMAGEN DE REFERENCIA image_193a66.jpg) -->
    <div class="left-panel">
        <div class="logo-container">
            <!-- Icono Minimalista de Mueble/Estructura SVG -->
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 18v3h16v-3"></path>
                <path d="M6 18V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v11"></path>
                <path d="M2 18h20"></path>
            </svg>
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
                
                <!-- Input Usuario -->
                <div class="form-group">
                    <label for="nombre_usuario">Usuario</label>
                    <div class="input-icon-wrapper">
                        <span class="prefix-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input 
                            type="text" 
                            id="nombre_usuario" 
                            name="nombre_usuario" 
                            class="form-control" 
                            placeholder="Nombre de usuario"
                            value="{{ old('nombre_usuario') }}" 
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

                <!-- Botón de Envío Exacto -->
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

        <!-- Footer Técnico Basado en la Referencia -->
        <div class="system-footer">
            Muebles Quinto © 2026 · v2.1.0 · Build 2026.06 · Windows 10 / 11
        </div>
    </div>

    <!-- Script para activar la función del icono del ojo de la contraseña -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#contrasena');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });
    </script>
</body>
</html>