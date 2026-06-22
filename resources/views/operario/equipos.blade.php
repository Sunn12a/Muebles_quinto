@extends('layouts.operario') {{-- O el layout correspondiente para el operario --}}

@section('title', 'Control de Equipos - Operario')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/equipos.css') }}">
@endsection

@section('content')
<div class="equipos-container">
    
    <div class="equipos-header">
        <div>
            <h2>Gestión de Herramientas y Maquinaria</h2>
            <p class="subtitle">Control del estado de herramientas y maquinaria del taller</p>
        </div>
        {{-- Botón de nuevo equipo eliminado --}}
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
        <div class="table-card-header">
            <h2>Listado de Equipos</h2>
            <div class="search-box">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" id="searchTable" placeholder="Buscar equipo...">
            </div>
        </div>

        <table class="custom-table">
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
                    <td>{{ $equipo->codigo_interno }}</td>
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
                            {{-- Pasamos solo ID, Nombre y Estado al modal --}}
                            <button class="action-square-btn" 
                                    onclick="openOperarioModal('{{ $equipo->id_equipo }}', '{{ addslashes($equipo->nombre) }}', '{{ $equipo->estado_operativo }}')" 
                                    title="Actualizar Estado">
                                <i data-lucide="edit-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </table> {{-- Cierre de tu tabla actual --}}

        {{-- SECCIÓN DE PAGINACIÓN PERSONALIZADA --}}
        <div class="custom-pagination-container">
            <div class="pagination-info">
                Mostrando del <strong>{{ $equipos->firstItem() ?? 0 }}</strong> al <strong>{{ $equipos->lastItem() ?? 0 }}</strong> de <strong>{{ $equipos->total() }}</strong> entradas registradas
            </div>
            
            <div class="pagination-buttons">
                {{-- Botón Anterior --}}
                @if ($equipos->onFirstPage())
                    <span class="page-btn disabled">Anterior</span>
                @else
                    <a href="{{ $equipos->previousPageUrl() }}" class="page-btn active-arrow">Anterior</a>
                @endif

                {{-- Páginas Numeradas --}}
                @foreach ($equipos->getUrlRange(1, $equipos->lastPage()) as $page => $url)
                    @if ($page == $equipos->currentPage())
                        <span class="page-btn page-number current">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-btn page-number">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Botón Siguiente --}}
                @if ($equipos->hasMorePages())
                    <a href="{{ $equipos->nextPageUrl() }}" class="page-btn active-arrow">Siguiente</a>
                @else
                    <span class="page-btn disabled">Siguiente</span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- MODAL ACTUALIZAR ESTADO (EXCLUSIVO OPERARIO) --}}
<div id="modalEstadoOperario" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Actualizar Estado del Equipo</h3>
            <button class="btn-close-modal" onclick="closeModal('modalEstadoOperario')">&times;</button>
        </div>
        {{-- La ruta del Form se actualizará dinámicamente con JavaScript --}}
        <form action="#" method="POST" id="formEstadoOperario">
            @csrf
            @method('PUT')
            <div class="modal-body">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold; color: #5d4037;">Equipo</label>
                    <input type="text" id="op_nombre_equipo" style="background-color: #e9ecef; cursor: not-allowed; border: 1px solid #ced4da;" readonly>
                </div>

                <div class="form-group">
                    <label for="op_estado_operativo" style="font-weight: bold; color: #5d4037;">Estado Operativo</label>
                    <select name="estado_operativo" id="op_estado_operativo" required style="width: 100%; padding: 8px; border-radius: 4px;">
                        <option value="Disponible">Disponible</option>
                        <option value="En Reparación">En Reparación</option>
                        <option value="Dañada">Dañada</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="closeModal('modalEstadoOperario')">Cancelar</button>
                <button type="submit" class="btn-guardar" style="background-color: #8b5e3c; color: white;">Actualizar Estado</button>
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

    function openOperarioModal(id, nombre, estado) {
        // Asignar el nombre estático (Readonly)
        document.getElementById('op_nombre_equipo').value = nombre;
        
        // Seleccionar el estado actual del equipo en el select
        document.getElementById('op_estado_operativo').value = estado;
        
        // Cambiar dinámicamente la URL del formulario de envío
        const form = document.getElementById('formEstadoOperario');
        form.action = `/operario/equipos/${id}/estado`; {{-- Ajusta esta URL según tu archivo de rutas --}}
        
        openModal('modalEstadoOperario');
    }

    // Buscador en tiempo real
    document.getElementById('searchTable').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('.custom-table tbody tr');
        
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
@endsection