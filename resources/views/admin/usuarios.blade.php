@extends('layouts.admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
@endsection

@section('title', 'Gestión de Usuarios - Muebles Quinto')

@section('content')
<div class="container-fluid">
    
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
                <span class="mini-title">Usuarios Bloqueados</span>
                <h4 class="mini-value text-orange">{{ $conIntentosFallidos }}</h4>
            </div>
        </div>
    </div>

    <div class="tabla-contenedor mt-4">
        <div class="tabla-header">
            <h3>Usuarios del Sistema</h3>
            <div class="buscador-box">
                <i data-lucide="search"></i>
                <input type="text" id="buscarUsuario" placeholder="Buscar usuario...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $u)
                    <tr>
                        <td>#{{ $u->id_usuario }}</td>
                        <td class="font-medium">{{ $u->nombre_usuario }}</td>
                        <td>
                            <span class="badge-rol {{ strtolower($u->rol) }}">
                                {{ $u->rol }}
                            </span>
                        </td>
                        <td>
                            @if($u->intentos_fallidos >= 3)
                                <span class="badge-estado bloqueado">Bloqueado</span>
                            @else
                                <span class="badge-estado normal">Normal</span>
                            @endif
                        </td>
                        <td class="text-center acciones-td">
                            <button class="action-square-btn" title="Editar"
                                    onclick="abrirModalEditar('{{ $u->id_usuario }}', '{{ $u->nombre_usuario }}', '{{ $u->intentos_fallidos >= 3 ? 'Bloqueado' : 'Normal' }}')">
                                <i data-lucide="edit-3"></i>
                            </button>
                            
                            <button class="action-square-btn btn-delete" 
                                    title="Eliminar permanentemente" 
                                    onclick="confirmarEliminar('{{ $u->id_usuario }}', '{{ $u->nombre_usuario }}')">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
                @if ($errors->any())
                    <div class="alert-backend-errors">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <div class="form-group">
                    <label for="nombre_usuario">Nombre de Usuario</label>
                    <input type="text" name="nombre_usuario" id="nombre_usuario" placeholder="Nombre y Apellido" value="{{ old('nombre_usuario') }}" required>
                </div>
                <div class="form-row-inputs">
                    <div class="form-group">
                        <label for="contrasena">Contraseña</label>
                        <input type="password" name="contrasena" id="contrasena" required>
                    </div>
                    <div class="form-group">
                        <label for="contrasena_confirmation">Confirmar Contraseña</label>
                        <input type="password" name="contrasena_confirmation" id="contrasena_confirmation" required>
                        <span id="msgValidacionPassword" class="feedback-live-msg"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="rol">Rol</label>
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

<div class="modal-overlay" id="modalConfirmarEliminar">
    <div class="modal-wrapper modal-danger-wrapper">
        <div class="modal-header border-danger">
            <h3 class="text-danger-title"><i data-lucide="alert-triangle"></i> ¡Advertencia Importante!</h3>
            <button class="btn-cerrar-modal" id="btnCerrarModalEliminar">&times;</button>
        </div>
        <div class="modal-body text-center-modal">
            <p class="txt-advertencia-principal">¿Estás seguro de que deseas eliminar permanentemente al usuario <strong id="nombreUsuarioEliminar"></strong>?</p>
            <div class="alerta-caja-roja">
                <p><strong>Nota:</strong> Esta acción es completamente <strong>irreversible</strong>. El usuario perderá de inmediato todo acceso al sistema de Muebles Quinto.</p>
            </div>
        </div>
        <div class="modal-footer">
            <form id="formConfirmarEliminar" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-eliminar-confirmar">Sí, eliminar usuario</button>
            </form>
            <button type="button" class="btn-modal-cancelar" id="btnCancelarEliminar">Cancelar e ir atrás</button>
        </div>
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
                    <label for="edit_nombre_usuario">Nombre de Usuario</label>
                    <input type="text" name="nombre_usuario" id="edit_nombre_usuario" placeholder="nombre.apellido" required>
                </div>

                <div class="form-group">
                    <label for="edit_estado">Estado de Acceso</label>
                    <select name="estado" id="edit_estado" required>
                        <option value="Normal">Normal </option>
                        <option value="Bloqueado">Bloqueado </option>
                    </select>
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
    // Inicializar Iconos de Lucide
    if(typeof lucide !== 'undefined') { lucide.createIcons(); }
    
    // ==========================================
    // CONTROLES MODAL CREAR USUARIO
    // ==========================================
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

    if (@json($errors->any())) { modal.classList.add('show'); }

    // Validación de contraseñas en tiempo real (Live Check)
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

    // ==========================================
    // CONTROLES MODAL ELIMINACIÓN
    // ==========================================
    document.getElementById('btnCerrarModalEliminar').addEventListener('click', cerrarModalEliminarFunc);
    document.getElementById('btnCancelarEliminar').addEventListener('click', cerrarModalEliminarFunc);

    // ==========================================
    // CONTROLES MODAL EDITAR USUARIO
    // ==========================================
    document.getElementById('btnCerrarModalEditar').addEventListener('click', cerrarModalEditarFunc);
    document.getElementById('btnCancelarEditar').addEventListener('click', cerrarModalEditarFunc);

    // ==========================================
    // LÓGICA FILTRADO EN TIEMPO REAL (BUSCADOR)
    // ==========================================
    const inputBuscador = document.getElementById('buscarUsuario');
    const filasTabla = document.querySelectorAll('.tabla-usuarios tbody tr');

    if (inputBuscador) {
        inputBuscador.addEventListener('input', function() {
            const terminoBusqueda = inputBuscador.value.toLowerCase().trim();
            filasTabla.forEach(fila => {
                const textoFila = fila.textContent.toLowerCase();
                if (textoFila.includes(terminoBusqueda)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    }
}); // Cierre correcto y único del DOMContentLoaded


// ==========================================
// FUNCIONES GLOBALES (Accesibles desde los onclick de la tabla)
// ==========================================

// Función para el Modal de Eliminación
function confirmarEliminar(id, nombre) {
    const modalEliminar = document.getElementById('modalConfirmarEliminar');
    const txtNombre = document.getElementById('nombreUsuarioEliminar');
    const formEliminar = document.getElementById('formConfirmarEliminar');

    txtNombre.textContent = nombre;
    formEliminar.action = `/admin/usuarios/${id}`;
    
    modalEliminar.classList.add('show');
}

function cerrarModalEliminarFunc() {
    document.getElementById('modalConfirmarEliminar').classList.remove('show');
}

// Función para el Modal de Edición
function abrirModalEditar(id, nombre, estado) {
    const modalEditar = document.getElementById('modalEditarUsuario');
    const inputNombre = document.getElementById('edit_nombre_usuario');
    const selectEstado = document.getElementById('edit_estado');
    const formulario = document.getElementById('formEditarUsuario');

    inputNombre.value = nombre;
    selectEstado.value = estado;
    formulario.action = `/admin/usuarios/${id}`;

    modalEditar.classList.add('show');
}

function cerrarModalEditarFunc() {
    document.getElementById('modalEditarUsuario').classList.remove('show');
}
</script>
@endsection