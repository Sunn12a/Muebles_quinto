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
            
            <form action="{{ route('admin.inventario.index') }}" method="GET" class="table-controls-group">
                <div class="table-search-box">
                    <i data-lucide="search" class="search-icon"></i>
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Buscar por nombre..." 
                        value="{{ $buscar ?? request('search') ?? '' }}">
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
                        <label for="nombre_material">Nombre del Material</label>
                        <input type="text" id="nombre_material" name="nombre_material" placeholder="Nombre único del material" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="unidad_medida">Unidad de Medida</label>
                        <select id="unidad_medida" name="unidad_medida" required>
                            <option value="" disabled selected>Seleccionar</option>
                            <option value="Unidad / Pieza">Unidad / Pieza</option>
                            <option value="Pie tablar">Pie tablar</option>
                            <option value="Metro lineal">Metro lineal</option>
                            <option value="Metro cuadrado">Metro cuadrado</option>
                            <option value="Metro cúbico">Metro cúbico</option>
                            
                            <option value="Litro">Litro</option>
                            <option value="Galón">Galón</option>
                            <option value="Kilogramo">Kilogramo</option>
                            <option value="Gramo">Gramo</option>
                            
                            <option value="Juego / Par">Juego / Par</option>
                            <option value="Caja">Caja</option>
                            <option value="Paquete">Paquete</option>
                            <option value="Rollo">Rollo</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="proveedor">Proveedor</label>
                        <select id="proveedor" name="id_proveedor" required>
                            <option value="" disabled selected>Seleccionar proveedor</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id_proveedor }}">{{ $prov->nombre_proveedor }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_actual">Stock Actual</label>
                        <input type="number" id="stock_actual" name="stock_actual" placeholder="0" min="0" step="any" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo</label>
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
                        <label for="edit_nombre_material">Nombre del Material</label>
                        <input type="text" id="edit_nombre_material" name="nombre_material" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_unidad_medida">Unidad de Medida</label>
                        <select id="edit_unidad_medida" name="unidad_medida" required>
                            <option value="Unidad / Pieza">Unidad / Pieza</option>
                            <option value="Pie tablar">Pie tablar</option>
                            <option value="Metro lineal">Metro lineal</option>
                            <option value="Metro cuadrado">Metro cuadrado</option>
                            <option value="Metro cúbico">Metro cúbico</option>
                            
                            <option value="Litro">Litro</option>
                            <option value="Galón">Galón</option>
                            <option value="Kilogramo">Kilogramo</option>
                            <option value="Gramo">Gramo</option>
                            
                            <option value="Juego / Par">Juego / Par</option>
                            <option value="Caja">Caja</option>
                            <option value="Paquete">Paquete</option>
                            <option value="Rollo">Rollo</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_proveedor">Proveedor</label>
                        <select id="edit_proveedor" name="id_proveedor" required>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id_proveedor }}">{{ $prov->nombre_proveedor }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_stock_actual">Stock Actual</label>
                        <input 
                            type="number" 
                            id="edit_stock_actual" 
                            class="form-input-readonly" 
                            readonly 
                            title="El stock actual no se puede modificar manualmente"
                        >
                        <small class="form-help-text">
                            * Solo modificable mediante entradas y salidas de producción.
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_stock_minimo">Stock Mínimo</label>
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

        // --- Función Global para Abrir y Rellenar el Modal Editar ---
        function abrirModalEditar(btn) {
            try {
                const id = btn.getAttribute('data-id');
                const nombre = btn.getAttribute('data-nombre');
                const unidad = btn.getAttribute('data-unidad');
                const idProveedor = btn.getAttribute('data-id-proveedor'); // 🌟 Captura el ID numérico
                const stockActual = btn.getAttribute('data-stock-actual');
                const stockMinimo = btn.getAttribute('data-stock-minimo');

                const form = document.getElementById('formEditarMaterial');
                if (form) {
                    form.action = `/admin/inventario/${id}`;
                }

                document.getElementById('edit_nombre_material').value = nombre || '';
                document.getElementById('edit_unidad_medida').value = unidad || '';
                document.getElementById('edit_proveedor').value = idProveedor || ''; // 🌟 Selecciona automáticamente por ID
                document.getElementById('edit_stock_actual').value = stockActual || 0;
                document.getElementById('edit_stock_minimo').value = stockMinimo || 0;

                const modal = document.getElementById('modalEditarMaterial');
                if (modal) {
                    modal.classList.add('show');
                }
            } catch (error) {
                console.error("Error al intentar abrir el modal de edición:", error);
            }
        }
    </script>
@endsection