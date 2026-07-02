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
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.proveedores*') ? 'active' : '' }}">
                    <a href="{{ route('admin.proveedores') }}">
                        <i data-lucide="handshake"></i>
                        <span class="menu-text">Proveedores</span>
                    </a>
                </li>

                <li class="{{ (request()->routeIs('admin.inventario.index') || request()->routeIs('admin.inventario.create') || request()->routeIs('admin.inventario.edit') || request()->routeIs('admin.inventario.show')) ? 'active' : '' }}">
                    <a href="{{ route('admin.inventario.index') }}">
                        <i data-lucide="package"></i>
                        <span class="menu-text">Materias Primas</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.entradas*') ? 'active' : '' }}">
                    <a href="{{ route('admin.entradas') }}">
                        <i data-lucide="trending-up"></i>
                        <span class="menu-text">Entradas Inventario</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.inventario.alertas') ? 'active' : '' }}">
                    <a href="{{ route('admin.inventario.alertas') }}">
                        <i data-lucide="triangle-alert"></i>
                        <span class="menu-text">Alertas de Stock</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.equipos.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.equipos.index') }}">
                        <i data-lucide="wrench"></i>
                        <span class="menu-text">Equipos</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.mantenimientos.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.mantenimientos.index') }}" class="sidebar-link">
                        <i data-lucide="settings"></i>
                        <span class="menu-text">Mantenimientos</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.clientes*') ? 'active' : '' }}">
                    <a href="{{ route('admin.clientes') }}">
                        <i data-lucide="users"></i>
                        <span class="menu-text">Clientes</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.ordenes*') ? 'active' : '' }}">
                    <a href="{{ route('admin.ordenes') }}">
                        <i data-lucide="clipboard-list"></i>
                        <span class="menu-text">Órdenes Producción</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.salidas.index*') ? 'active' : '' }}">
                    <a href="{{ route('admin.salidas.index') }}">
                        <i data-lucide="trending-down"></i>
                        <span class="menu-text">Salidas Inventario</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.abonos*') ? 'active' : '' }}">
                    <a href="{{ route('admin.abonos') }}">
                        <i data-lucide="dollar-sign"></i>
                        <span class="menu-text">Pagos y Abonos</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.comprobantes*') ? 'active' : '' }}">
                    <a href="{{ route('admin.comprobantes') }}">
                        <i data-lucide="file-check"></i>
                        <span class="menu-text">Comprobantes</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.reportes*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reportes.index') }}">
                        <i data-lucide="bar-chart-3"></i>
                        <span class="menu-text">Reportes</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.auditoria') ? 'active' : '' }}">
                    <a href="{{ route('admin.auditoria') }}">
                        <i data-lucide="history"></i>
                        <span class="menu-text">Auditoría</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
                    <a href="{{ route('admin.usuarios.index') }}">
                        <i data-lucide="user-cog"></i>
                        <span class="menu-text">Usuarios</span>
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
        // Deshabilita el botón de envío de cualquier formulario POST al confirmarse,
        // para evitar registros duplicados por doble clic o conexión lenta.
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