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
    </div>

    <div class="cards-grid">
        <div class="card card-total">
            <div class="card-icon"><i data-lucide="wrench"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->total() }}</span>
                <span class="card-label">Total Equipos</span>
            </div>
        </div>
        <div class="card card-disponible">
            <div class="card-icon"><i data-lucide="check-circle"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->getCollection()->where('estado_operativo', 'Disponible')->count() }}</span>
                <span class="card-label">Disponibles</span>
            </div>
        </div>
        <div class="card card-reparacion">
            <div class="card-icon"><i data-lucide="settings"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->getCollection()->where('estado_operativo', 'En Reparación')->count() }}</span>
                <span class="card-label">En Reparación</span>
            </div>
        </div>
        <div class="card card-danada">
            <div class="card-icon"><i data-lucide="alert-triangle"></i></div>
            <div class="card-info">
                <span class="card-value">{{ $equipos->getCollection()->where('estado_operativo', 'Dañada')->count() }}</span>
                <span class="card-label">Dañadas</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon"><i data-lucide="check-circle-2"></i></div>
            <div class="alert-message">{{ session('success') }}</div>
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

        {{-- PAGINACIÓN (mismo patrón que el resto del proyecto) --}}
        @php $paginator = $equipos; @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginator->firstItem() ?? 0 }}</b> al <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> entradas registradas
            </div>
            @if ($paginator->hasPages())
                <ul class="custom-pagination-list">
                    @if ($paginator->onFirstPage())
                        <li class="pagination-node disabled"><span>Anterior</span></li>
                    @else
                        <li class="pagination-node"><a href="{{ $paginator->appends(request()->query())->previousPageUrl() }}">Anterior</a></li>
                    @endif

                    @foreach ($paginator->appends(request()->query())->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-node active"><span>{{ $page }}</span></li>
                        @else
                            <li class="pagination-node"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <li class="pagination-node"><a href="{{ $paginator->appends(request()->query())->nextPageUrl() }}">Siguiente</a></li>
                    @else
                        <li class="pagination-node disabled"><span>Siguiente</span></li>
                    @endif
                </ul>
            @endif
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
        document.getElementById('op_nombre_equipo').value = nombre;
        document.getElementById('op_estado_operativo').value = estado;
        
        const form = document.getElementById('formEstadoOperario');
        form.action = `/operario/equipos/${id}/estado`;
        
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