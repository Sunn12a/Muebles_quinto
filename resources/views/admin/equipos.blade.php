@extends('layouts.admin')

@section('title', 'Gestión de Herramientas y Maquinaria - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/equipos.css') }}">
@endsection

@section('content')
<div class="equipos-container">
    
    <div class="equipos-header">
        <div>
            <h2>Gestión de Herramientas y Maquinaria</h2>
            <p class="subtitle">Control de herramientas y maquinaria del taller</p>
        </div>
        <button class="btn-nuevo" onclick="openModal('modalNuevo')">
            <i data-lucide="plus"></i> Nuevo Equipo
        </button>
    </div>

    <div class="cards-grid">
        <div class="card card-total">
            <div class="card-icon"><i data-lucide="wrench"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->count() }}</span>
                <span class="card-label">Total Equipos</span>
            </div>
        </div>
        <div class="card card-disponible">
            <div class="card-icon"><i data-lucide="check-circle"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->where('estado_operativo', 'Disponible')->count() }}</span>
                <span class="card-label">Disponibles</span>
            </div>
        </div>
        <div class="card card-reparacion">
            <div class="card-icon"><i data-lucide="settings"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->where('estado_operativo', 'En Reparación')->count() }}</span>
                <span class="card-label">En Reparación</span>
            </div>
        </div>
        <div class="card card-danada">
            <div class="card-icon"><i data-lucide="alert-triangle"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->where('estado_operativo', 'Dañada')->count() }}</span>
                <span class="card-label">Dañadas</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border: 1px solid #badbcc;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background-color: #f8d7da; color: #842029; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border: 1px solid #f5c2c7;">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-section">
        <div class="table-header">
            <h3>Listado de Equipos</h3>
            <div class="search-box">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" id="searchTable" placeholder="Buscar equipo...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-equipos">
                <thead>
                    <tr>
                        <th>Código Interno</th>
                        <th>Nombre</th>
                        <th>Marca</th>
                        <th>Categoría</th>
                        <th>Fecha Adquisición</th>
                        <th>Estado Operativo</th>
                        <th>Proveedor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($equipos as $equipo)
                    <tr id="row-{{ $equipo->id_equipo }}">
                        <td><strong>{{ $equipo->codigo_interno }}</strong></td>
                        <td>{{ $equipo->nombre }}</td>
                        <td>{{ $equipo->marca ?? 'N/A' }}</td>
                        <td><span class="badge badge-categoria">{{ $equipo->categoria }}</span></td>
                        <td>{{ $equipo->fecha_adquisicion ?? 'N/A' }}</td>
                        <td>
                            <span class="badge status-{{ Str::slug($equipo->estado_operativo, '-') }}">
                                {{ $equipo->estado_operativo }}
                            </span>
                        </td>
                        <td>{{ $equipo->nombre_proveedor ?? 'N/A' }}</td>
                        <td>
                            <div class="actions-cell">
                                <button class="btn-action btn-edit" 
                                        onclick="openEditModal('{{ $equipo->id_equipo }}', '{{ $equipo->id_proveedor }}', '{{ $equipo->estado_operativo }}', '{{ $equipo->fecha_adquisicion }}', '{{ $equipo->categoria }}', '{{ addslashes($equipo->marca) }}', '{{ $equipo->codigo_interno }}', '{{ addslashes($equipo->nombre) }}')" 
                                        title="Editar Equipo">
                                    <i data-lucide="edit-2"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="openDeleteModal({{ $equipo->id_equipo }}, '{{ $equipo->nombre }}')" title="Eliminar">
                                    <i data-lucide="trash-2"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalNuevo" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Registrar Nuevo Equipo</h3>
            <button class="btn-close-modal" onclick="closeModal('modalNuevo')">&times;</button>
        </div>
        <form action="{{ route('admin.equipos.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="codigo_interno">Código Interno</label>
                        <input type="text" name="codigo_interno" id="codigo_interno" required placeholder="Ej: EQ-001">
                    </div>
                    <div class="form-group">
                        <label for="nombre">Nombre del Equipo</label>
                        <input type="text" name="nombre" id="nombre" required placeholder="Ej: Sierra Circular">
                    </div>
                    <div class="form-group">
                        <label for="marca">Marca</label>
                        <input type="text" name="marca" id="marca" placeholder="Bosch, Makita...">
                    </div>
                    <div class="form-group">
                        <label for="categoria">Categoría</label>
                        <select name="categoria" id="categoria" required>
                            <option value="" disabled selected>Seleccionar</option>
                            <option value="Herramienta">Herramienta</option>
                            <option value="Maquinaria">Maquinaria</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fecha_adquisicion">Fecha de Adquisición</label>
                        <input type="date" name="fecha_adquisicion" id="fecha_adquisicion">
                    </div>
                    <div class="form-group">
                        <label for="estado_operativo">Estado Operativo</label>
                        <select name="estado_operativo" id="estado_operativo" required>
                            <option value="" disabled selected>Seleccionar</option>
                            <option value="Disponible">Disponible</option>
                            <option value="En Reparación">En Reparación</option>
                            <option value="Dañada">Dañada</option>
                        </select>
                    </div>
                </div>
                <div class="form-group full-width">
                    <label for="id_proveedor">Proveedor</label>
                    <select name="id_proveedor" id="id_proveedor" required>
                        <option value="" disabled selected>Seleccionar proveedor</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id_proveedor }}">{{ $proveedor->nombre_proveedor }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="closeModal('modalNuevo')">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box modal-danger">
        <div class="modal-header">
            <h3>Confirmar Eliminación</h3>
            <button class="btn-close-modal" onclick="closeModal('modalEliminar')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="delete-warning-content">
                <div class="warning-icon-circle">
                    <i data-lucide="alert-triangle"></i>
                </div>
                <p>¿Estás seguro de querer eliminar <strong id="deleteTargetName"></strong>?</p>
                <p class="small-disclaimer">Esta acción no se puede deshacer y podría afectar el historial de mantenimientos vinculados.</p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancelar" onclick="closeModal('modalEliminar')">Cancelar</button>
            <form id="formConfirmDelete" action="" method="POST" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-eliminar-confirm">Eliminar Equipo</button>
            </form>
        </div>
    </div>
</div>

<div id="modalEditar" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Editar Equipo</h3>
            <button class="btn-close-modal" onclick="closeModal('modalEditar')">&times;</button>
        </div>
        <form action="#" method="POST" id="formEditarEquipo">
            @csrf
            @method('PUT')
            <div class="modal-body">
                
                <div class="form-grid" style="margin-bottom: 15px; border-bottom: 1px dashed var(--border-color); padding-bottom: 15px;">
                    <div class="form-group">
                        <label for="edit_codigo_interno">Código Interno</label>
                        <input type="text" id="edit_codigo_interno" class="input-readonly" readonly>
                    </div>
                    <div class="form-group">
                        <label for="edit_nombre">Nombre del Equipo</label>
                        <input type="text" id="edit_nombre" class="input-readonly" readonly>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="edit_marca">Marca</label>
                        <input type="text" name="marca" id="edit_marca" placeholder="Bosch, Makita...">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_categoria">Categoría</label>
                        <select name="categoria" id="edit_categoria" required>
                            <option value="Herramienta">Herramienta</option>
                            <option value="Maquinaria">Maquinaria</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_fecha_adquisicion">Fecha de Adquisición</label>
                        <input type="date" name="fecha_adquisicion" id="edit_fecha_adquisicion">
                    </div>

                    <div class="form-group">
                        <label for="edit_estado_operativo">Estado Operativo</label>
                        <select name="estado_operativo" id="edit_estado_operativo" required>
                            <option value="Disponible">Disponible</option>
                            <option value="En Reparación">En Reparación</option>
                            <option value="Dañada">Dañada</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="edit_id_proveedor">Proveedor</label>
                    <select name="id_proveedor" id="edit_id_proveedor" required>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id_proveedor }}">{{ $proveedor->nombre_proveedor }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="closeModal('modalEditar')">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.add('show');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    function openDeleteModal(id, nombre) {
        document.getElementById('deleteTargetName').innerText = nombre;
        const form = document.getElementById('formConfirmDelete');
        form.action = `/admin/equipos/${id}`;
        openModal('modalEliminar');
    }

    // Lógica dinámica para inyectar datos al Modal de Edición
    function openEditModal(id, idProveedor, estado, fechaAdq, categoria, marca, codigoInterno, nombre) {
        // 1. Cargar campos Informativos Bloqueados (Gris)
        document.getElementById('edit_codigo_interno').value = codigoInterno;
        document.getElementById('edit_nombre').value = nombre;

        // 2. Cargar campos Editables reales
        document.getElementById('edit_marca').value = marca;
        document.getElementById('edit_categoria').value = categoria;
        document.getElementById('edit_fecha_adquisicion').value = fechaAdq ? fechaAdq : '';
        document.getElementById('edit_estado_operativo').value = estado;
        document.getElementById('edit_id_proveedor').value = idProveedor;
        
        // 3. Cambiar la acción del Formulario dinámicamente con la ID del Equipo
        const form = document.getElementById('formEditarEquipo');
        form.action = `/admin/equipos/${id}`;
        
        // 4. Desplegar el modal corregido
        openModal('modalEditar');
    }

    // Buscador interactivo en tiempo real
    document.getElementById('searchTable').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('.table-equipos tbody tr');
        
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
@endsection