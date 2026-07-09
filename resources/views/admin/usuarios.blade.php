@extends('layouts.admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
@endsection

@section('title', 'Gestión de Usuarios - Muebles Quinto')

@section('content')
<div class="container-fluid">

    @if(session('exito'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon"><i data-lucide="check-circle-2"></i></div>
            <div class="alert-message">{{ session('exito') }}</div>
            <button type="button" class="alert-close" onclick="document.getElementById('successAlert').remove()"><i data-lucide="x"></i></button>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('successAlert');
                if(el) { el.style.transition = "opacity 0.6s ease"; el.style.opacity = "0"; setTimeout(() => el.remove(), 600); }
            }, 5000);
        </script>
    @endif

    @if(session('error'))
        <div class="custom-alert-error" id="errorAlert">
            <div class="alert-icon"><i data-lucide="circle-x"></i></div>
            <div class="alert-message">{{ session('error') }}</div>
            <button type="button" class="alert-close" onclick="document.getElementById('errorAlert').remove()"><i data-lucide="x"></i></button>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('errorAlert');
                if(el) { el.style.transition = "opacity 0.6s ease"; el.style.opacity = "0"; setTimeout(() => el.remove(), 600); }
            }, 5000);
        </script>
    @endif
    
    <div class="d-flex justify-content-between align-items-center mb-4 head-section">
        <div>
            <h2 class="main-title">Gestión de Usuarios</h2>
            <p class="sub-title">Administración de usuarios del sistema</p>
        </div>
        <button class="btn-nuevo-usuario" id="btnAbrirModal">
            <i data-lucide="plus"></i> Nuevo Usuario
        </button>
    </div>

    <div class="cards-resumen-grid">
        <div class="card-kpi card-admin-role">
            <div class="kpi-icon-box box-red">
                <i data-lucide="user-star"></i>
            </div>
            <div class="kpi-data">
                <span class="kpi-role-title">Rol: Administrador</span>
                <h3 class="kpi-counter text-red">{{ $totalAdministradores }} usuario(s)</h3>
                <span class="kpi-sub">Acceso total al sistema</span>
            </div>
        </div>

        <div class="card-kpi card-operario-role">
            <div class="kpi-icon-box box-green">
                <i data-lucide="user"></i>
            </div>
            <div class="kpi-data">
                <span class="kpi-role-title">Rol: Operario</span>
                <h3 class="kpi-counter text-green">{{ $totalOperarios }} usuario(s)</h3>
                <span class="kpi-sub">Acceso operacional limitado</span>
            </div>
        </div>
    </div>

    <div class="cards-mini-grid mt-4">
        <div class="mini-card">
            <div class="mini-icon-box"><i data-lucide="users-2"></i></div>
            <div>
                <span class="mini-title">Total Usuarios</span>
                <h4 class="mini-value">{{ $totalUsuarios }}</h4>
            </div>
        </div>
        <div class="mini-card">
            <div class="mini-icon-box"><i data-lucide="shield-check"></i></div>
            <div>
                <span class="mini-title">Roles Disponibles</span>
                <h4 class="mini-value">{{ $rolesDisponibles }}</h4>
            </div>
        </div>
        <div class="mini-card">
            <div class="mini-icon-box"><i data-lucide="lock"></i></div>
            <div>
                <span class="mini-title">Usuarios Inactivos</span>
                <h4 class="mini-value text-orange">{{ $conIntentosFallidos }}</h4>
            </div>
        </div>
    </div>

    <div class="tabla-contenedor mt-4">
        <div class="tabla-header">
            <h3>Usuarios del Sistema</h3>
            <form method="GET" action="{{ route('admin.usuarios.index') }}" style="display: flex; align-items: center; gap: 12px;">
                <div class="buscador-box">
                    <i data-lucide="search"></i>
                    <input type="text" name="search" id="buscarUsuario"
                        placeholder="Buscar por nombre de usuario..."
                        value="{{ request('search') ?? '' }}">
                </div>
                @if(request('search') || request('rol') || request('estado_usr'))
                    <a href="{{ route('admin.usuarios.index') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de Usuario</th>
                        <th>Correo Electrónico</th>
                        <th class="filterable-th" onclick="toggleFilterMenu('dropdownRol', event)">
                            <div class="header-filter-trigger">
                                <span>Rol</span>
                                <i data-lucide="filter" class="filter-icon-indicator {{ request('rol') ? 'active-filter' : '' }}"></i>
                            </div>
                            <div id="dropdownRol" class="filter-dropdown-container">
                                @php $baseRol = request()->except(['rol', 'page']); @endphp
                                <a href="{{ route('admin.usuarios.index') . '?' . http_build_query(array_merge($baseRol, ['page' => 1])) }}"
                                class="filter-dropdown-item {{ !request('rol') ? 'selected' : '' }}">Todos los roles</a>
                                @foreach(['Administrador', 'Operario'] as $r)
                                    @php $pr = array_merge($baseRol, ['rol' => $r, 'page' => 1]); @endphp
                                    <a href="{{ route('admin.usuarios.index') . '?' . http_build_query($pr) }}"
                                    class="filter-dropdown-item {{ request('rol') === $r ? 'selected' : '' }}">{{ $r }}</a>
                                @endforeach
                            </div>
                        </th>
                        <th class="filterable-th" onclick="toggleFilterMenu('dropdownEstadoUsr', event)">
                            <div class="header-filter-trigger">
                                <span>Estado</span>
                                <i data-lucide="filter" class="filter-icon-indicator {{ request('estado_usr') ? 'active-filter' : '' }}"></i>
                            </div>
                            <div id="dropdownEstadoUsr" class="filter-dropdown-container">
                                @php $baseEst = request()->except(['estado_usr', 'page']); @endphp
                                <a href="{{ route('admin.usuarios.index') . '?' . http_build_query(array_merge($baseEst, ['page' => 1])) }}"
                                class="filter-dropdown-item {{ !request('estado_usr') ? 'selected' : '' }}">Todos los estados</a>
                                @foreach(['Activo', 'Inactivo'] as $est)
                                    @php $pe = array_merge($baseEst, ['estado_usr' => $est, 'page' => 1]); @endphp
                                    <a href="{{ route('admin.usuarios.index') . '?' . http_build_query($pe) }}"
                                    class="filter-dropdown-item {{ request('estado_usr') === $est ? 'selected' : '' }}">{{ $est }}</a>
                                @endforeach
                            </div>
                        </th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $u)
                    <tr>
                        <td>#{{ $u->id_usuario }}</td>
                        <td class="font-medium">{{ $u->nombre_usuario }}</td>
                        <td>{{ $u->correo_electronico }}</td>
                        <td>
                            <span class="badge-rol {{ strtolower($u->rol) }}">
                                {{ $u->rol }}
                            </span>
                        </td>
                        <td>
                            @if($u->estado === 'Inactivo')
                                <span class="badge-estado bloqueado">Inactivo</span>
                            @else
                                <span class="badge-estado normal">Activo</span>
                            @endif
                        </td>
                        <td class="text-center acciones-td">
                            <button class="action-square-btn" title="Editar"
                                    onclick="abrirModalEditar('{{ $u->id_usuario }}', '{{ $u->nombre_usuario }}', '{{ $u->correo_electronico }}', '{{ $u->estado }}')">
                                <i data-lucide="edit-3"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #9ca3af;">
                                <i data-lucide="users-2" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                                <p style="margin: 0; font-size: 14px;">No hay usuarios registrados con esos filtros.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $paginator = $usuarios->appends(request()->query());
        @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginator->firstItem() ?? 0 }}</b> al <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> registros
            </div>

            @if ($paginator->hasPages())
                <ul class="custom-pagination-list">
                    {{-- Botón Anterior --}}
                    @if ($paginator->onFirstPage())
                        <li class="pagination-node disabled"><span>Anterior</span></li>
                    @else
                        <li class="pagination-node"><a href="{{ $paginator->previousPageUrl() }}">Anterior</a></li>
                    @endif

                    {{-- Iteración de Páginas Numéricas --}}
                    @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-node active"><span>{{ $page }}</span></li>
                        @else
                            <li class="pagination-node"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Botón Siguiente --}}
                    @if ($paginator->hasMorePages())
                        <li class="pagination-node"><a href="{{ $paginator->nextPageUrl() }}">Siguiente</a></li>
                    @else
                        <li class="pagination-node disabled"><span>Siguiente</span></li>
                    @endif
                </ul>
            @endif
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalUsuario">
    <div class="modal-wrapper">
        <div class="modal-header">
            <h3>Crear Nuevo Usuario</h3>
            <button class="btn-cerrar-modal" id="btnCerrarModal">&times;</button>
        </div>
        <form action="{{ route('admin.usuarios.store') }}" method="POST" id="formNuevoUsuario">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="nombre_usuario">Nombre de Usuario*</label>
                    <input type="text" name="nombre_usuario" id="nombre_usuario" placeholder="ej. juan.perez" value="{{ old('nombre_usuario') }}" required>
                </div>
                <div class="form-group">
                    <label for="correo_electronico">Correo Electrónico*</label>
                    <input type="email" name="correo_electronico" id="correo_electronico"
                           pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                           title="Ingrese un correo con dominio completo (Ej: usuario@correo.com)"
                           placeholder="usuario@correo.com" value="{{ old('correo_electronico') }}" required>
                </div>
                <div class="form-row-inputs">
                    <div class="form-group">
                        <label for="contrasena">Contraseña*</label>
                        <input type="password" name="contrasena" id="contrasena" required>
                    </div>
                    <div class="form-group">
                        <label for="contrasena_confirmation">Confirmar Contraseña*</label>
                        <input type="password" name="contrasena_confirmation" id="contrasena_confirmation" required>
                        <span id="msgValidacionPassword" class="feedback-live-msg"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="rol">Rol*</label>
                    <select name="rol" id="rol" required>
                        <option value="" disabled selected>Seleccionar rol</option>
                        <option value="Administrador" {{ old('rol') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                        <option value="Operario" {{ old('rol') == 'Operario' ? 'selected' : '' }}>Operario</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-modal-guardar" id="btnGuardarUsuario">Crear Usuario</button>
                <button type="button" class="btn-modal-cancelar" id="btnCancelarModal">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalEditarUsuario">
    <div class="modal-wrapper">
        <div class="modal-header">
            <h3>Editar Usuario</h3>
            <button class="btn-cerrar-modal" id="btnCerrarModalEditar">&times;</button>
        </div>
        
        <form method="POST" id="formEditarUsuario">
            @csrf
            @method('PUT') 
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_nombre_usuario">Nombre de Usuario*</label>
                    <input type="text" name="nombre_usuario" id="edit_nombre_usuario" required>
                </div>

                <div class="form-group">
                    <label for="edit_correo_electronico">Correo Electrónico*</label>
                    <input type="email" name="correo_electronico" id="edit_correo_electronico"
                           pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                           title="Ingrese un correo con dominio completo (Ej: usuario@correo.com)"
                           required>
                </div>

                <div class="form-group">
                    <label for="edit_estado">Estado de Acceso*</label>
                    <select id="edit_estado" required>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                    <input type="hidden" name="estado" id="edit_estado_hidden">
                    <small id="edit_estado_aviso" style="display:none; color:#e67e22; font-size:12px; margin-top:4px;">
                        No puedes desactivar tu propia cuenta.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-modal-guardar">Guardar Cambios</button>
                <button type="button" class="btn-modal-cancelar" id="btnCancelarEditar">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if(typeof lucide !== 'undefined') { lucide.createIcons(); }

    // Modal crear usuario
    const modal = document.getElementById('modalUsuario');
    const btnAbrir = document.getElementById('btnAbrirModal');
    const btnCerrar = document.getElementById('btnCerrarModal');
    const btnCancelar = document.getElementById('btnCancelarModal');

    btnAbrir.addEventListener('click', () => modal.classList.add('show'));
    const cerrarModalFunc = () => {
        modal.classList.remove('show');
        document.getElementById('formNuevoUsuario').reset();
        document.getElementById('msgValidacionPassword').textContent = '';
    };
    btnCerrar.addEventListener('click', cerrarModalFunc);
    btnCancelar.addEventListener('click', cerrarModalFunc);

    // Validación de contraseñas
    const pass = document.getElementById('contrasena');
    const passConfirm = document.getElementById('contrasena_confirmation');
    const feedback = document.getElementById('msgValidacionPassword');
    const btnSubmit = document.getElementById('btnGuardarUsuario');

    function validarContrasenas() {
        if (!passConfirm.value) { feedback.textContent = ''; btnSubmit.disabled = false; return; }
        if (pass.value === passConfirm.value) {
            feedback.textContent = '✓ Las contraseñas coinciden';
            feedback.className = 'feedback-live-msg msg-valido';
            btnSubmit.disabled = false;
        } else {
            feedback.textContent = '✗ Las contraseñas no coinciden';
            feedback.className = 'feedback-live-msg msg-invalido';
            btnSubmit.disabled = true;
        }
    }
    pass.addEventListener('input', validarContrasenas);
    passConfirm.addEventListener('input', validarContrasenas);

    // Modal editar usuario
    document.getElementById('btnCerrarModalEditar').addEventListener('click', cerrarModalEditarFunc);
    document.getElementById('btnCancelarEditar').addEventListener('click', cerrarModalEditarFunc);

    // Filtros dropdown
    document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
        menu.addEventListener('click', function(e) { e.stopPropagation(); });
    });

    document.addEventListener('click', function() {
        document.querySelectorAll('.filter-dropdown-container').forEach(menu => menu.classList.remove('show'));
    });
});

function toggleFilterMenu(id, event) {
    if (event) event.stopPropagation();
    document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
        if (menu.id !== id) menu.classList.remove('show');
    });
    const menu = document.getElementById(id);
    if (menu) menu.classList.toggle('show');
}

function abrirModalEditar(id, nombre, correo, estado) {
    const modalEditar   = document.getElementById('modalEditarUsuario');
    const selectEstado  = document.getElementById('edit_estado');
    const hiddenEstado  = document.getElementById('edit_estado_hidden');
    const avisoEstado   = document.getElementById('edit_estado_aviso');
    const adminLogueado = {{ auth()->id() }};

    document.getElementById('edit_nombre_usuario').value = nombre;
    document.getElementById('edit_correo_electronico').value = correo;
    selectEstado.value = estado;
    hiddenEstado.value = estado;
    document.getElementById('formEditarUsuario').action = `/admin/usuarios/${id}`;

    if (parseInt(id) === adminLogueado) {
        selectEstado.disabled = true;
        avisoEstado.style.display = 'block';
    } else {
        selectEstado.disabled = false;
        avisoEstado.style.display = 'none';
    }

    modalEditar.classList.add('show');
}

document.addEventListener('DOMContentLoaded', function() {
    // Mantiene el campo oculto "estado" sincronizado con el select visible
    // (el select puede quedar disabled cuando editas tu propio usuario, y un
    // campo disabled no se envía con el formulario; el hidden sí viaja siempre).
    const selectEstado = document.getElementById('edit_estado');
    const hiddenEstado  = document.getElementById('edit_estado_hidden');
    if (selectEstado && hiddenEstado) {
        selectEstado.addEventListener('change', () => {
            hiddenEstado.value = selectEstado.value;
        });
    }
});

function cerrarModalEditarFunc() {
    document.getElementById('modalEditarUsuario').classList.remove('show');
}
</script>
@endsection