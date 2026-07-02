<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muebles Quinto - Restablecer Contraseña</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth-forgot.css') }}"> 
</head>
<body>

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

    <div class="right-panel">
        <div class="top-right-brand"><span>•</span> MUEBLES QUINTO</div>

        <div class="form-wrapper">
            <h2>Crea tu nueva contraseña</h2>
            <p class="form-subtitle">Ingresa los nuevos datos para actualizar los accesos a tu cuenta.</p>

            @if ($errors->any())
                <div class="alert-danger">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                <div class="form-group">
                    <label>Restableciendo contraseña para:</label>
                    <input type="text" class="form-control" value="{{ $email ?? old('email') }}" disabled style="opacity: 0.6; background-color: #f5f5f5;">
                </div>

                <div class="form-group">
                    <label for="password">Nueva Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar Contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repite la contraseña" required>
                </div>

                <button type="submit" class="btn-login">
                    Actualizar contraseña
                </button>
            </form>
        </div>

        <div class="system-footer">
            Muebles Quinto © 2026 · v2.1.0 · Windows 10 / 11
        </div>
    </div>
<script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        // Protección contra doble envío del formulario
        document.querySelector('form').addEventListener('submit', function(event) {
            const boton = event.target.querySelector('button[type="submit"]');
            if (!boton || boton.disabled) return;
            boton.disabled = true;
            boton.textContent = 'Restableciendo...';
        });
    </script>
</body>
</html>