@extends('layouts.admin')

@section('title', 'Materias Primas - Muebles Quinto')

@section('content')
    
    @if(session('exito'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon">
                <i data-lucide="check-circle-2"></i>
            </div>
            <div class="alert-message">
                {{ session('exito') }}
            </div>
            <button type="button" class="alert-close" onclick="document.getElementById('successAlert').remove()">
                <i data-lucide="x"></i>
            </button>
        </div>
        
        <script>
            setTimeout(() => {
                const alertElement = document.getElementById('successAlert');
                if(alertElement) {
                    alertElement.style.transition = "opacity 0.6s ease";
                    alertElement.style.opacity = "0";
                    setTimeout(() => alertElement.remove(), 600);
                }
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
                const errorAlertElement = document.getElementById('errorAlert');
                if(errorAlertElement) {
                    errorAlertElement.style.transition = "opacity 0.6s ease";
                    errorAlertElement.style.opacity = "0";
                    setTimeout(() => errorAlertElement.remove(), 600);
                }
            }, 5000);
        </script>
    @endif

    <div class="view-header-row">
        <div class="view-title">
            <h1>Gestión de Materias Primas</h1>
            <p>Control de inventario de materiales</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material">
            <i data-lucide="plus"></i>
            Nueva Materia Prima
        </button>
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
            
            <form action="{{ route('admin.inventario.index') }}" method="GET" class="table-controls-group" id="filterForm">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="position: relative; width: 320px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" id="tableSearch" name="search" placeholder="Buscar por nombre o proveedor..." 
                               style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                               value="{{ $buscar ?? request('search') ?? '' }}">
                    </div>
                </div>

                @if(request('unidad_medida'))
                    <input type="hidden" name="unidad_medida" value="{{ request('unidad_medida') }}">
                @endif
                @if(request('id_proveedor'))
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                @endif
                @if(request('estado'))
                    <input type="hidden" name="estado" value="{{ request('estado') }}">
                @endif

                @if(request('search') || request('unidad_medida') || request('id_proveedor') || request('estado'))
                    <a href="{{ route('admin.inventario.index') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </form>
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nombre del Material</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownUnidad', event)">
                        <div class="header-filter-trigger">
                            <span>Unidad de Medida</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('unidad_medida') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownUnidad" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['unidad_medida' => null, 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ !request('unidad_medida') ? 'selected' : '' }}">
                               ⏳ Todas las unidades
                            </a>
                            @foreach($unidadesDisponibles as $un)
                               <a href="{{ request()->fullUrlWithQuery(['unidad_medida' => $un, 'page' => 1]) }}" 
                                  class="filter-dropdown-item {{ request('unidad_medida') === $un ? 'selected' : '' }}">
                                  {{ $un }}
                               </a>
                            @endforeach
                        </div>
                    </th>
                    <th>Stock Actual</th>
                    <th>Stock Mínimo</th>
                    <th>Proveedor</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownEstado', event)">
                        <div class="header-filter-trigger">
                            <span>Estado</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('estado') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownEstado" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['estado' => null, 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ !request('estado') ? 'selected' : '' }}">
                               ⏳ Todos los estados
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['estado' => 'normal', 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ request('estado') === 'normal' ? 'selected' : '' }}">
                               Normal
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['estado' => 'bajo_minimo', 'page' => 1]) }}" 
                               class="filter-dropdown-item {{ request('estado') === 'bajo_minimo' ? 'selected' : '' }}">
                               Bajo mínimo
                            </a>
                        </div>
                    </th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materiales as $material)
                    <tr class="material-row">
                        <td class="search-nombre">{{ $material->nombre_material }}</td>
                        <td>{{ $material->unidad_medida }}</td>
                        <td class="font-bold-stock">{{ number_format($material->stock_actual, 0, ',', '.') }}</td>
                        <td>{{ number_format($material->stock_minimo, 0, ',', '.') }}</td>
                        <td class="search-proveedor">{{ $material->proveedor }}</td>
                        <td>
                            @if($material->stock_actual <= $material->stock_minimo)
                                <span class="status-badge badge-critico">Bajo mínimo</span>
                            @else
                                <span class="status-badge badge-normal">Normal</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions-container">
                                <button type="button" 
                                        class="action-square-btn" 
                                        title="Editar"
                                        data-id="{{ $material->id_material }}"
                                        data-nombre="{{ $material->nombre_material }}"
                                        data-unidad="{{ $material->unidad_medida }}"
                                        data-id-proveedor="{{ $material->id_proveedor }}"
                                        data-stock-actual="{{ $material->stock_actual }}"
                                        data-stock-minimo="{{ $material->stock_minimo }}"
                                        onclick="abrirModalEditar(this)">
                                    <i data-lucide="pencil"></i>
                                </button>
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
        @php
            $paginator = $materiales->appends(request()->query());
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

    <div id="modalMateriaPrima" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Registrar Nueva Materia Prima</h2>
                <button type="button" class="modal-close-btn" id="btnCloseModal" title="Cerrar ventana">
                    <i data-lucide="x"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.inventario.store') }}" method="POST">
                @csrf
                <div class="modal-body-grid">
                    <div class="form-group span-2">
                        <label for="nombre_material">Nombre del Material*</label>
                        <input type="text" id="nombre_material" name="nombre_material" placeholder="Nombre único del material" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="unidad_medida">Unidad de Medida*</label>
                        <select id="unidad_medida" name="unidad_medida" required>
                            <option value="" disabled selected>Seleccionar</option>
                            <option value="Unidades / Piezas">Unidades / Piezas</option>
                            <option value="Pies tablares">Pies tablares</option>
                            <option value="Metros lineales">Metros lineales</option>
                            <option value="Metros cuadrados">Metros cuadrados</option>
                            <option value="Metros cúbicos">Metros cúbicos</option>
                            
                            <option value="Litros">Litros</option>
                            <option value="Galones">Galones</option>
                            <option value="Kilogramos">Kilogramos</option>
                            <option value="Gramos">Gramos</option>
                            
                            <option value="Juegos / Pares">Juegos / Pares</option>
                            <option value="Cajas">Cajas</option>
                            <option value="Paquetes">Paquetes</option>
                            <option value="Rollos">Rollos</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="proveedor">Proveedor*</label>
                        <select id="proveedor" name="id_proveedor" required>
                            <option value="" disabled selected>Seleccionar proveedor</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id_proveedor }}">{{ $prov->nombre_proveedor }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo*</label>
                        <input type="number" id="stock_minimo" name="stock_minimo" placeholder="0" min="0" step="any" required>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" id="btnCancelModal">Cancelar</button>
                    <button type="submit" class="btn-modal-submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditarMaterial" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Editar Materia Prima</h2>
                <button type="button" class="modal-close-btn" id="btn_edit_close" title="Cerrar ventana">
                    <i data-lucide="x"></i>
                </button>
            </div>
            
            <form id="formEditarMaterial" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body-grid">
                    <div class="form-group span-2">
                        <label for="edit_nombre_material">Nombre del Material*</label>
                        <input type="text" id="edit_nombre_material" name="nombre_material" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_unidad_medida">Unidad de Medida*</label>
                        <select id="edit_unidad_medida" name="unidad_medida" required>
                            <option value="Unidades / Piezas">Unidades / Piezas</option>
                            <option value="Pies tablares">Pies tablares</option>
                            <option value="Metros lineales">Metros lineales</option>
                            <option value="Metros cuadrados">Metros cuadrados</option>
                            <option value="Metros cúbicos">Metros cúbicos</option>
                            
                            <option value="Litros">Litros</option>
                            <option value="Galones">Galones</option>
                            <option value="Kilogramos">Kilogramos</option>
                            <option value="Gramos">Gramos</option>
                            
                            <option value="Juegos / Pares">Juegos / Pares</option>
                            <option value="Cajas">Cajas</option>
                            <option value="Paquetes">Paquetes</option>
                            <option value="Rollos">Rollos</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_proveedor">Proveedor*</label>
                        <select id="edit_proveedor" name="id_proveedor" required>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id_proveedor }}">{{ $prov->nombre_proveedor }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_stock_minimo">Stock Mínimo*</label>
                        <input type="number" id="edit_stock_minimo" name="stock_minimo" min="0" step="any" required>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" id="btn_edit_cancel">Cancelar</button>
                    <button type="submit" class="btn-modal-submit">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar iconos globales de Lucide
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // --- Lógica del Modal Registrar ---
            const btnOpenModal = document.getElementById('btnOpenModal');
            const modalMateriaPrima = document.getElementById('modalMateriaPrima');
            const btnCloseModal = document.getElementById('btnCloseModal');
            const btnCancelModal = document.getElementById('btnCancelModal');

            if (btnOpenModal && modalMateriaPrima) {
                btnOpenModal.addEventListener('click', () => modalMateriaPrima.classList.add('show'));
                if (btnCloseModal) btnCloseModal.addEventListener('click', () => modalMateriaPrima.classList.remove('show'));
                if (btnCancelModal) btnCancelModal.addEventListener('click', () => modalMateriaPrima.classList.remove('show'));
                modalMateriaPrima.addEventListener('click', (e) => {
                    if (e.target === modalMateriaPrima) modalMateriaPrima.classList.remove('show');
                });
            }

            // --- Cierre del Modal Editar ---
            const modalEditar = document.getElementById('modalEditarMaterial');
            const btnEditClose = document.getElementById('btn_edit_close');
            const btnEditCancel = document.getElementById('btn_edit_cancel');

            if (modalEditar) {
                if (btnEditClose) btnEditClose.addEventListener('click', () => modalEditar.classList.remove('show'));
                if (btnEditCancel) btnEditCancel.addEventListener('click', () => modalEditar.classList.remove('show'));
                modalEditar.addEventListener('click', (e) => {
                    if (e.target === modalEditar) modalEditar.classList.remove('show');
                });
            }
        });

                // --- Búsqueda en vivo (cliente) similar a `ordenes` ---
                (function() {
                    const searchInput = document.getElementById('tableSearch');
                    const rows = document.querySelectorAll('.material-row');
                    if (!searchInput) return;

                    searchInput.addEventListener('input', function() {
                        const q = this.value.toLowerCase().trim();
                        rows.forEach(row => {
                            const nombre = (row.querySelector('.search-nombre')?.textContent || '').toLowerCase();
                            const proveedor = (row.querySelector('.search-proveedor')?.textContent || '').toLowerCase();
                            if (nombre.includes(q) || proveedor.includes(q)) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        });
                    });
                })();

        // --- Función Global para Abrir y Rellenar el Modal Editar ---
        function abrirModalEditar(btn) {
            try {
                const id = btn.getAttribute('data-id');
                const nombre = btn.getAttribute('data-nombre');
                const unidad = btn.getAttribute('data-unidad');
                const idProveedor = btn.getAttribute('data-id-proveedor'); // 🌟 Captura el ID numérico
                const stockMinimo = btn.getAttribute('data-stock-minimo');

                const form = document.getElementById('formEditarMaterial');
                if (form) {
                    form.action = `/admin/inventario/${id}`;
                }

                document.getElementById('edit_nombre_material').value = nombre || '';
                document.getElementById('edit_unidad_medida').value = unidad || '';
                document.getElementById('edit_proveedor').value = idProveedor || ''; // 🌟 Selecciona automáticamente por ID
                document.getElementById('edit_stock_minimo').value = stockMinimo || 0;

                const modal = document.getElementById('modalEditarMaterial');
                if (modal) {
                    modal.classList.add('show');
                }
            } catch (error) {
                console.error("Error al intentar abrir el modal de edición:", error);
            }
        }

        // --- Función para abrir/cerrar menús flotantes de filtros ---
        function toggleFilterMenu(id, event) {
            if (event) event.stopPropagation();
            
            // Cerrar cualquier otro menú que esté abierto
            document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                if (menu.id !== id) menu.classList.remove('show');
            });

            // Alternar el estado del menú actual
            const currentMenu = document.getElementById(id);
            if (currentMenu) {
                currentMenu.classList.toggle('show');
            }
        }

        // Cerrar menús flotantes de forma automática si se hace clic fuera de las cabeceras
        document.addEventListener('click', function () {
            document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                menu.classList.remove('show');
            });
        });
    </script>
@endsection