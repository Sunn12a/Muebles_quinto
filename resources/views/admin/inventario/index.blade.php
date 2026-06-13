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
    <title>Materias Primas - Muebles Quinto</title>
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
                <li>
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                <li class="active">
                    <a href="{{ route('admin.inventario.index') }}">
                        <i data-lucide="package"></i>
                        <span class="menu-text">Materias Primas</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="trending-up"></i>
                        <span class="menu-text">Entradas Inventario</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="triangle-alert"></i>
                        <span class="menu-text">Alertas de Stock</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="settings"></i>
                        <span class="menu-text">Equipos</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="wrench"></i>
                        <span class="menu-text">Mantenimiento</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="users"></i>
                        <span class="menu-text">Clientes</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="clipboard-list"></i>
                        <span class="menu-text">Órdenes Producción</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="dollar-sign"></i>
                        <span class="menu-text">Pagos y Abonos</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="file-check"></i>
                        <span class="menu-text">Comprobantes</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="history"></i>
                        <span class="menu-text">Auditoría</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i data-lucide="bar-chart-3"></i>
                        <span class="menu-text">Reportes</span>
                    </a>
                </li>
                <li>
                    <a href="#">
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
            
            <div class="view-header-row">
                <div class="view-title">
                    <h1>Gestión de Materias Primas</h1>
                    <p>Control de inventario de materiales</p>
                </div>
                <a href="{{ route('admin.inventario.create') }}" class="btn-new-material">
                    <i data-lucide="plus"></i>
                    Nueva Materia Prima
                </a>
            </div>

            <div class="cards-container">
                <div class="stat-card">
                    <div class="card-icon-box box-total">
                        <i data-lucide="package"></i>
                    </div>
                    <div class="card-info-box">
                        <span class="card-label">Total Materiales</span>
                        <span class="card-val">{{ $totalMateriales ?? 0 }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="card-icon-box box-normal">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <div class="card-info-box">
                        <span class="card-label">Stock Normal</span>
                        <span class="card-val green">{{ $stockNormal ?? 0 }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="card-icon-box box-danger">
                        <i data-lucide="alert-triangle"></i>
                    </div>
                    <div class="card-info-box">
                        <span class="card-label">Bajo Mínimo</span>
                        <span class="card-val red">{{ $bajoMinimo ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <div class="table-card-wrapper">
                <div class="table-card-header">
                    <h2>Listado de Materias Primas</h2>
                    
                    <form action="{{ route('admin.inventario.index') }}" method="GET" class="table-controls-group">
                        <div class="table-search-box">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Buscar por nombre..." 
                                value="{{ $buscar ?? request('search') ?? '' }}"
                            >
                        </div>
                    </form>
                </div>

                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nombre del Material</th>
                            <th>Unidad de Medida</th>
                            <th>Stock Actual</th>
                            <th>Stock Mínimo</th>
                            <th>Proveedor</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materiales as $material)
                            <tr>
                                <td>{{ $material->nombre_material }}</td>
                                <td>{{ $material->unidad_medida }}</td>
                                <td class="font-bold-stock">{{ number_format($material->stock_actual, 0, ',', '.') }}</td>
                                <td>{{ number_format($material->stock_minimo, 0, ',', '.') }}</td>
                                <td>{{ $material->proveedor }}</td>
                                <td>
                                    @if($material->stock_actual <= $material->stock_minimo)
                                        <span class="status-badge badge-critico">Bajo mínimo</span>
                                    @else
                                        <span class="status-badge badge-normal">Normal</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions-container">
                                        <a href="{{ route('admin.inventario.edit', $material->id_material) }}" class="action-square-btn" title="Editar">
                                            <i data-lucide="pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.inventario.destroy', $material->id_material) }}" method="POST" onsubmit="return confirm('¿Seguro que desea eliminar este material?');" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-square-btn btn-delete" title="Eliminar">
                                                <i data-lucide="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-gray);">
                                    No se encontraron registros de materias primas con los filtros aplicados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar iconos vectoriales
            lucide.createIcons();

            // Elementos del DOM
            const notifButton = document.getElementById('notifButton');
            const notifDropdown = document.getElementById('notifDropdown');
            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');
            const btnContraer = document.getElementById('btnContraer');
            const sidebar = document.querySelector('.sidebar');
            const mainPanel = document.querySelector('.main-panel');

            // Lógica para Contraer / Expandir Sidebar
            btnContraer.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                mainPanel.classList.toggle('collapsed');
                
                // Cambiar el icono dinámicamente según el estado
                const iconElement = btnContraer.querySelector('i');
                if(sidebar.classList.contains('collapsed')) {
                    iconElement.setAttribute('data-lucide', 'chevrons-right');
                } else {
                    iconElement.setAttribute('data-lucide', 'chevrons-left');
                }
                
                // Forzar a Lucide a renderizar el nuevo icono insertado
                lucide.createIcons();
            });

            // Alternar Menú de Notificaciones
            notifButton.addEventListener('click', function(event) {
                event.stopPropagation();
                notifDropdown.classList.toggle('show');
                profileDropdown.classList.remove('show');
            });

            // Alternar Menú de Perfil
            profileButton.addEventListener('click', function(event) {
                event.stopPropagation();
                profileDropdown.classList.toggle('show');
                notifDropdown.classList.remove('show');
            });

            // Cerrar menús al hacer clic fuera de ellos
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