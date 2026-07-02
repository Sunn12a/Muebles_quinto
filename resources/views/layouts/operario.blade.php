@php
    $user = Auth::user();
    $nombreUser = $user ? $user->nombre_usuario : 'Operario';
    $rolUser = $user ? $user->rol : 'Operario';

    $iniciales = '';
    foreach (preg_split('/[\s\._\-]+/', $nombreUser) as $chunk) {
        $iniciales .= strtoupper(substr($chunk, 0, 1));
    }
    $iniciales = substr($iniciales, 0, 2);
    if(empty($iniciales)) { $iniciales = "OP"; }
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Muebles Quinto')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('styles')
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="sidebar-brand-box">
                <div class="brand-logo-circle">
                    <i data-lucide="hammer"></i>
                </div>
                <div>
                    <span class="sidebar-brand-name">Muebles Quinto</span><br>
                    <span class="sidebar-brand-sub">Sistema de Gestión</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="{{ request()->routeIs('operario.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('operario.dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('operario.ordenes*') ? 'active' : '' }}">
                    <a href="{{ route('operario.ordenes') }}">
                        <i data-lucide="clipboard-list"></i>
                        <span class="menu-text">Órdenes Producción</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('operario.salidas.index*') ? 'active' : '' }}">
                    <a href="{{ route('operario.salidas.index') }}">
                        <i data-lucide="trending-down"></i>
                        <span class="menu-text">Salidas Inventario</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('operario.equipos.*') ? 'active' : '' }}">
                    <a href="{{ route('operario.equipos.index') }}">
                        <i data-lucide="wrench"></i>
                        <span class="menu-text">Equipos</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <button class="btn-contraer" id="btnContraer">
                <i data-lucide="chevrons-left"></i>
                <span class="btn-text">Contraer</span>
            </button>
        </div>
    </div>

    <div class="main-panel">

        <div class="top-navbar">
            <div class="nav-right-widgets">

                <div class="notif-container">
                    <div class="notif-wrapper" id="notifButton" title="Notificaciones">
                        <i data-lucide="bell"></i>
                        @if(($totalNotificaciones ?? 0) > 0)
                            <span class="notif-badge dynamic-badge">{{ $totalNotificaciones }}</span>
                        @endif
                    </div>

                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dropdown-header">
                            Notificaciones pendientes ({{ $totalNotificaciones ?? 0 }})
                        </div>
                        <div class="notif-dropdown-body">
                            @if(isset($listaNotificaciones) && $listaNotificaciones->count() > 0)
                                @foreach($listaNotificaciones as $notif)
                                    <div class="notif-item item-{{ $notif['tipo'] }}">
                                        <div class="notif-item-icon-box">
                                            <i data-lucide="{{ $notif['icono'] }}"></i>
                                        </div>
                                        <div class="notif-item-text">
                                            {{ $notif['texto'] }}
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="notif-empty-text">No tienes alertas o notificaciones nuevas.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="profile-container">
                    <div class="profile-card" id="profileButton" title="Opciones de usuario">
                        <div class="profile-avatar">{{ $iniciales }}</div>
                        <div class="profile-data">
                            <span class="profile-name">{{ $nombreUser }}</span>
                            <span class="profile-role">{{ $rolUser }}</span>
                        </div>
                    </div>

                    <div class="profile-dropdown" id="profileDropdown">
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-logout-item">
                                <i data-lucide="log-out"></i>
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <div class="content-body">
            @yield('content')

        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();

            const notifButton = document.getElementById('notifButton');
            const notifDropdown = document.getElementById('notifDropdown');
            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');
            const btnContraer = document.getElementById('btnContraer');
            const sidebar = document.querySelector('.sidebar');
            const mainPanel = document.querySelector('.main-panel');

            btnContraer.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                mainPanel.classList.toggle('collapsed');

                const iconElement = btnContraer.querySelector('i');
                if(sidebar.classList.contains('collapsed')) {
                    iconElement.setAttribute('data-lucide', 'chevrons-right');
                } else {
                    iconElement.setAttribute('data-lucide', 'chevrons-left');
                }

                lucide.createIcons();
            });

            notifButton.addEventListener('click', function(event) {
                event.stopPropagation();
                notifDropdown.classList.toggle('show');
                profileDropdown.classList.remove('show');
            });

            profileButton.addEventListener('click', function(event) {
                event.stopPropagation();
                profileDropdown.classList.toggle('show');
                notifDropdown.classList.remove('show');
            });

            document.addEventListener('click', function(event) {
                if (!notifDropdown.contains(event.target) && event.target !== notifButton) {
                    notifDropdown.classList.remove('show');
                }
                if (!profileDropdown.contains(event.target) && !profileButton.contains(event.target)) {
                    profileDropdown.classList.remove('show');
                }
            });
        });

        // --- Protección global contra doble envío de formularios ---
        document.addEventListener('submit', function(event) {
            const form = event.target;
            if (form.method.toLowerCase() !== 'post') return;

            const boton = form.querySelector('button[type="submit"]');
            if (!boton || boton.disabled) return;

            boton.dataset.textoOriginal = boton.textContent;
            boton.disabled = true;
            boton.textContent = 'Procesando...';
        });
    </script>
</body>
</html>