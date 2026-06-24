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
        <button type="button" class="btn-new-material" onclick="openModal('modalNuevo')">
            <i data-lucide="plus"></i> Nuevo Equipo
        </button>
    </div>

    <div class="cards-grid">
        <div class="card card-total">
            <div class="card-icon"><i data-lucide="wrench"></i></div>
            <div class="card-info">
                <span class="card-label">Total Equipos</span>
                <span class="card-value">{{ $totalEquipos }}</span>
            </div>
        </div>
        <div class="card card-disponible">
            <div class="card-icon"><i data-lucide="check-circle"></i></div>
            <div class="card-info">
                <span class="card-label">Disponibles</span>
                <span class="card-value">{{ $equiposDisponible }}</span>
            </div>
        </div>
        <div class="card card-reparacion">
            <div class="card-icon"><i data-lucide="settings"></i></div>
            <div class="card-info">
                <span class="card-label">En Reparación</span>
                <span class="card-value">{{ $equiposReparacion }}</span>
            </div>
        </div>
        <div class="card card-danada">
            <div class="card-icon"><i data-lucide="alert-triangle"></i></div>
            <div class="card-info">
                <span class="card-label">Dañadas</span>
                <span class="card-value">{{ $equiposDanada }}</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon">
                <i data-lucide="check-circle-2"></i>
            </div>
            <div class="alert-message">
                {{ session('success') }}
            </div>
            <button type="button" class="alert-close" onclick="document.getElementById('successAlert').remove()">
                <i data-lucide="x"></i>
            </button>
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
            <div class="alert-icon">
                <i data-lucide="circle-x"></i>
            </div>
            <div class="alert-message">
                {{ session('error') }}
            </div>
            <button type="button" class="alert-close" onclick="document.getElementById('errorAlert').remove()">
                <i data-lucide="x"></i>
            </button>
        </div>

        <script>
            setTimeout(() => {
                const el = document.getElementById('errorAlert');
                if(el) { el.style.transition = "opacity 0.6s ease"; el.style.opacity = "0"; setTimeout(() => el.remove(), 600); }
            }, 5000);
        </script>
    @endif

    <div class="table-section">
        <div class="table-card-header">
            <h2>Listado de Equipos</h2>
            
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="position: relative; width: 360px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" id="tableSearch" name="search" placeholder="Buscar por código, nombre, estado o proveedor..." 
                           style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           value="{{ $buscar ?? request('search') ?? '' }}">
                </div>

                @if(request('search') || request('marca') || request('categoria') || request('estado_operativo') || request('id_proveedor'))
                    <a href="{{ route('admin.equipos.index') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </div>
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>Código Interno</th>
                    <th>Nombre</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownMarca', event)">
                        <div class="header-filter-trigger">
                            <span>Marca</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('marca') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownMarca" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['marca' => null, 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ !request('marca') ? 'selected' : '' }}">
                               ⏳ Todas las marcas
                            </a>
                            @foreach($marcasDisponibles as $marca)
                               <a href="{{ request()->fullUrlWithQuery(['marca' => $marca, 'page' => 1]) }}" 
                                  class="filter-dropdown-item {{ request('marca') === $marca ? 'selected' : '' }}">
                                  {{ $marca }}
                               </a>
                            @endforeach
                        </div>
                    </th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownCategoria', event)">
                        <div class="header-filter-trigger">
                            <span>Categoría</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('categoria') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownCategoria" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['categoria' => null, 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ !request('categoria') ? 'selected' : '' }}">
                               ⏳ Todas las categorías
                            </a>
                            @foreach($categoriasDisponibles as $cat)
                               <a href="{{ request()->fullUrlWithQuery(['categoria' => $cat, 'page' => 1]) }}" 
                                  class="filter-dropdown-item {{ request('categoria') === $cat ? 'selected' : '' }}">
                                  {{ $cat }}
                               </a>
                            @endforeach
                        </div>
                    </th>
                    <th>Fecha Adquisición</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownEstado', event)">
                        <div class="header-filter-trigger">
                            <span>Estado Operativo</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('estado_operativo') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownEstado" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['estado_operativo' => null, 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ !request('estado_operativo') ? 'selected' : '' }}">
                               ⏳ Todos los estados
                            </a>
                            @foreach($estadosDisponibles as $estado)
                               <a href="{{ request()->fullUrlWithQuery(['estado_operativo' => $estado, 'page' => 1]) }}" 
                                  class="filter-dropdown-item {{ request('estado_operativo') === $estado ? 'selected' : '' }}">
                                  {{ $estado }}
                               </a>
                            @endforeach
                        </div>
                    </th>
                    <th>Proveedor</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipos as $equipo)
                <tr id="row-{{ $equipo->id_equipo }}" class="equipo-row">
                    <td class="search-codigo">{{ $equipo->codigo_interno }}</td>
                    <td class="search-nombre">{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->marca ?? 'N/A' }}</td>
                    <td><span class="badge badge-categoria">{{ $equipo->categoria }}</span></td>
                    <td>{{ $equipo->fecha_adquisicion ?? 'N/A' }}</td>
                    <td class="search-estado">
                        <span class="badge status-{{ Str::slug($equipo->estado_operativo, '-') }}">
                            {{ $equipo->estado_operativo }}
                        </span>
                    </td>
                    <td class="search-proveedor">{{ $equipo->nombre_proveedor ?? 'N/A' }}</td>
                    <td>
                        <div class="actions-cell">
                            <button class="action-square-btn" 
                                    onclick="openEditModal('{{ $equipo->id_equipo }}', '{{ $equipo->id_proveedor }}', '{{ $equipo->estado_operativo }}', '{{ $equipo->fecha_adquisicion }}', '{{ $equipo->categoria }}', '{{ addslashes($equipo->marca) }}', '{{ $equipo->codigo_interno }}', '{{ addslashes($equipo->nombre) }}')"
                                    title="Editar Equipo">
                                <i data-lucide="edit-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-gray);">
                            No se encontraron registros de equipos con los filtros aplicados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $paginator = $equipos->appends(request()->query());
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

{{-- MODAL NUEVO --}}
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
                        <label for="codigo_interno">Código Interno*</label>
                        <input type="text" name="codigo_interno" id="codigo_interno" required placeholder="Ej: EQ-001">
                    </div>
                    <div class="form-group">
                        <label for="nombre">Nombre del Equipo*</label>
                        <input type="text" name="nombre" id="nombre" required placeholder="Ej: Sierra Circular">
                    </div>
                    <div class="form-group">
                        <label for="marca">Marca</label>
                        <input type="text" name="marca" id="marca" placeholder="Bosch, Makita...">
                    </div>
                    <div class="form-group">
                        <label for="categoria">Categoría*</label>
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
                        <label for="estado_operativo">Estado Operativo*</label>
                        <select name="estado_operativo" id="estado_operativo" required>
                            <option value="" disabled selected>Seleccionar</option>
                            <option value="Disponible">Disponible</option>
                            <option value="En Reparación">En Reparación</option>
                            <option value="Dañada">Dañada</option>
                        </select>
                    </div>
                </div>
                <div class="form-group full-width">
                    <label for="id_proveedor">Proveedor*</label>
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

{{-- MODAL EDITAR --}}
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
                <div class="form-grid" style="margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 15px;">
                    <div class="form-group">
                        <label for="edit_codigo_interno">Código Interno*</label>
                        <input type="text" id="edit_codigo_interno" style="background-color: #e9ecef; cursor: not-allowed;" readonly>
                    </div>
                    <div class="form-group">
                        <label for="edit_nombre">Nombre del Equipo*</label>
                        <input type="text" id="edit_nombre" style="background-color: #e9ecef; cursor: not-allowed;" readonly>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="edit_marca">Marca</label>
                        <input type="text" name="marca" id="edit_marca" placeholder="Bosch, Makita...">
                    </div>
                    <div class="form-group">
                        <label for="edit_categoria">Categoría*</label>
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
                        <label for="edit_estado_operativo">Estado Operativo*</label>
                        <select name="estado_operativo" id="edit_estado_operativo" required>
                            <option value="Disponible">Disponible</option>
                            <option value="En Reparación">En Reparación</option>
                            <option value="Dañada">Dañada</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="edit_id_proveedor">Proveedor*</label>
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

    function openEditModal(id, idProveedor, estado, fechaAdq, categoria, marca, codigoInterno, nombre) {
        document.getElementById('edit_codigo_interno').value = codigoInterno;
        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_marca').value = marca && marca !== 'N/A' ? marca : '';
        document.getElementById('edit_categoria').value = categoria;
        document.getElementById('edit_fecha_adquisicion').value = fechaAdq ? fechaAdq : '';
        document.getElementById('edit_estado_operativo').value = estado;
        document.getElementById('edit_id_proveedor').value = idProveedor;
        
        const form = document.getElementById('formEditarEquipo');
        form.action = `/admin/equipos/${id}`;
        
        openModal('modalEditar');
    }

    function toggleFilterMenu(menuId, event) {
        event.stopPropagation();
        const menu = document.getElementById(menuId);
        if (!menu) return;

        // Cerrar todos los demás dropdowns
        document.querySelectorAll('.filter-dropdown-container').forEach(el => {
            if (el.id !== menuId) el.style.display = 'none';
        });

        // Toggle el dropdown actual
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // Cerrar dropdown cuando se hace clic en el documento
    document.addEventListener('click', function() {
        document.querySelectorAll('.filter-dropdown-container').forEach(el => {
            el.style.display = 'none';
        });
    });

    // Búsqueda en vivo para equipos (código, nombre, estado operativo, proveedor)
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('tableSearch');
        const rows = document.querySelectorAll('.equipo-row');
        if (!searchInput) return;

        searchInput.addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            rows.forEach(row => {
                const codigo = (row.querySelector('.search-codigo')?.textContent || '').toLowerCase();
                const nombre = (row.querySelector('.search-nombre')?.textContent || '').toLowerCase();
                const estado = (row.querySelector('.search-estado')?.textContent || '').toLowerCase();
                const proveedor = (row.querySelector('.search-proveedor')?.textContent || '').toLowerCase();
                if (codigo.includes(q) || nombre.includes(q) || estado.includes(q) || proveedor.includes(q)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection