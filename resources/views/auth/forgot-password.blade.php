<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muebles Quinto - Recuperar Contraseña</title>
    
    <!-- Fuente Obligatoria Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Archivo CSS Desacoplado -->
    <link rel="stylesheet" href="{{ asset('css/auth-forgot.css') }}">
</head>
<body>

    <!-- PANEL IZQUIERDO (IDÉNTICO AL LOGIN) -->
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

    <!-- PANEL DERECHO (RECUADRO DE CORREO ELECTRÓNICO) -->
    <div class="right-panel">
        <div class="top-right-brand">
            <span>•</span> MUEBLES QUINTO
        </div>

        <div class="form-wrapper">
            <h2>¿Olvidaste tu contraseña?</h2>
            <p class="form-subtitle">Ingresa tu correo electrónico registrado para enviarte un enlace de recuperación.</p>

            <!-- Alerta de éxito enviada por el controlador de Laravel -->
            @if (session('status'))
                <div class="alert-success">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Alertas en caso de errores de validación -->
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

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                
                <!-- Input de Correo Electrónico -->
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-icon-wrapper">
                        <span class="prefix-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="ejemplo@correo.com"
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                        >
                    </div>
                </div>

                <!-- Botón de Envío Dinámico -->
                <button type="submit" class="btn-login">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                    Enviar enlace
                </button>

                <!-- Enlace para volver a Iniciar Sesión -->
                <div class="back-link-container">
                    <a href="{{ route('login') }}">← Volver al inicio de sesión</a>
                </div>
            </form>
        </div>

        <div class="system-footer">
            Muebles Quinto © 2026 · v2.1.0 · Build 2026.06 · Windows 10 / 11
        </div>
    </div>

</body>
<script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        // Protección contra doble envío del formulario
        document.querySelector('form').addEventListener('submit', function(event) {
            const boton = event.target.querySelector('button[type="submit"]');
            if (!boton || boton.disabled) return;
            boton.disabled = true;
            boton.textContent = 'Enviando...';
        });
    </script>
</html>