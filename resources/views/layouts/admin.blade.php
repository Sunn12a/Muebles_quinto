@php
    $user = Auth::user();
    $nombreUser = $user ? $user->nombre_usuario : 'Admin Quinto';
    $rolUser = $user ? $user->rol : 'Administrador';

    $iniciales = '';
    foreach (preg_split('/[\s\._\-]+/', $nombreUser) as $chunk) {
        $iniciales .= strtoupper(substr($chunk, 0, 1));
    }
    $iniciales = substr($iniciales, 0, 2);
    if(empty($iniciales)) { $iniciales = "AQ"; }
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
    
    <link rel="stylesheet" href="{{ asset('css/inventario.css') }}">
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
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        Dashboard
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.inventario.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.inventario.index') }}">
                        <i data-lucide="package"></i>
                        Materias Primas
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="trending-up"></i>
                        Entradas Inventario
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="triangle-alert"></i>
                        Alertas de Stock
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="settings"></i>
                        Equipos
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="wrench"></i>
                        Mantenimiento
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="users"></i>
                        Clientes
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="clipboard-list"></i>
                        Órdenes Producción
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="dollar-sign"></i>
                        Pagos y Abonos
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="file-check"></i>
                        Comprobantes
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="history"></i>
                        Auditoría
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="bar-chart-3"></i>
                        Reportes
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="user-cog"></i>
                        Usuarios
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <button class="btn-contraer">
                <i data-lucide="chevrons-left"></i>
                Contraer
            </button>
        </div>
    </div>

    <div class="main-panel">
        
        <div class="top-navbar">
            <div class="nav-right-widgets">
                
                <div class="notif-container">
                    <div class="notif-wrapper" id="notifButton" title="Notificaciones">
                        <i data-lucide="bell"></i>
                        <span class="notif-badge">{{ $bajoMinimo ?? 0 }}</span>
                    </div>

                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dropdown-header">Notificaciones pendientes</div>
                        <div class="notif-dropdown-body">
                            <p class="notif-empty-text">No tienes alertas o notificaciones nuevas.</p>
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
    </script>
</body>
</html>