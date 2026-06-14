@extends('layouts.admin') {{-- 💡 Nota: Cambia a @extends('admin') si tu archivo "admin.blade.php" está directamente en la raíz de views --}}

@section('title', 'Materias Primas - Muebles Quinto')

@section('content')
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
                        <input 
                            type="text" 
                            id="nombre_material" 
                            name="nombre_material" 
                            placeholder="Nombre único del material" 
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="unidad_medida">Unidad de Medida</label>
                        <select id="unidad_medida" name="unidad_medida" required>
                            <option value="" disabled selected>Seleccionar</option>
                            <option value="Tablas">Tablas</option>
                            <option value="Unidades">Unidades</option>
                            <option value="Litros">Litros</option>
                            <option value="Metros">Metros</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="proveedor">Proveedor</label>
                        <select id="proveedor" name="proveedor">
                            <option value="" disabled selected>Seleccionar proveedor</option>
                            <option value="Maderas del Norte">Maderas del Norte</option>
                            <option value="Tableros Industriales">Tableros Industriales</option>
                            <option value="Herrajes Express">Herrajes Express</option>
                            <option value="Pinturas S.A.">Pinturas S.A.</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_actual">Stock Actual</label>
                        <input 
                            type="number" 
                            id="stock_actual" 
                            name="stock_actual" 
                            placeholder="0" 
                            min="0" 
                            step="any" 
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo</label>
                        <input 
                            type="number" 
                            id="stock_minimo" 
                            name="stock_minimo" 
                            placeholder="0" 
                            min="0" 
                            step="any" 
                            required
                        >
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" id="btnCancelModal">Cancelar</button>
                    <button type="submit" class="btn-modal-submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Volver a renderizar iconos de Lucide inyectados dentro de esta sección
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Elementos DOM del modal
            const btnOpenModal = document.getElementById('btnOpenModal');
            const modalMateriaPrima = document.getElementById('modalMateriaPrima');
            const btnCloseModal = document.getElementById('btnCloseModal');
            const btnCancelModal = document.getElementById('btnCancelModal');

            if (btnOpenModal && modalMateriaPrima) {
                // Abrir el modal
                btnOpenModal.addEventListener('click', function() {
                    modalMateriaPrima.classList.add('show');
                });

                // Cerrar con la (X)
                if (btnCloseModal) {
                    btnCloseModal.addEventListener('click', function() {
                        modalMateriaPrima.classList.remove('show');
                    });
                }

                // Cerrar con el botón Cancelar
                if (btnCancelModal) {
                    btnCancelModal.addEventListener('click', function() {
                        modalMateriaPrima.classList.remove('show');
                    });
                }

                // Cerrar al pulsar sobre el fondo difuminado
                modalMateriaPrima.addEventListener('click', function(event) {
                    if (event.target === modalMateriaPrima) {
                        modalMateriaPrima.classList.remove('show');
                    }
                });
            }
        });
    </script>
@endsection