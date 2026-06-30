@extends('layouts.operario')

@section('title', 'Órdenes de Trabajo - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/ordenes_operario.css') }}">
@endsection

@section('content')
    
    {{-- ENCABEZADO --}}
    <div class="view-header-row" style="margin-bottom: 25px;">
        <div class="view-title">
            <h1 style="font-size: 28px; font-weight: 700; color: #4a332d; margin: 0;">Órdenes de Trabajo</h1>
            <p style="color: #6b7280; margin: 5px 0 0 0; font-size: 14px;">Panel de producción y especificaciones para operarios</p>
        </div>
    </div>

    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
        <div class="stat-card">
            <div class="icon-container primary-icon">
                <i data-lucide="clipboard-list" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span class="stat-label">Órdenes a realizar</span>
                <h3 class="stat-value" style="color: #111827;">{{ $kpi['ordenes_a_realizar'] ?? 0 }}</h3>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="icon-container info-icon">
                <i data-lucide="clock" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span class="stat-label">En Espera</span>
                <h3 class="stat-value" style="color: #2563eb;">{{ $kpi['espera'] ?? 0 }}</h3>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="icon-container warning-icon">
                <i data-lucide="hammer" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span class="stat-label">En Fabricación</span>
                <h3 class="stat-value" style="color: #ea580c;">{{ $kpi['fabricacion'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL - LISTADO FILTRADO --}}
    <div class="table-card-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 16px; font-weight: 600; color: #5c4033; margin: 0;">Listado de Órdenes</h2>
            
            @php $baseParams = request()->except(['page']); @endphp
            <div style="display:flex; align-items:center; gap:12px;">
                <form method="GET" action="{{ route('operario.ordenes') }}" style="display: flex; align-items: center; gap: 12px;">
                    {{-- Preservar el filtro de estado activo al buscar --}}
                    @if(request('estado'))
                        <input type="hidden" name="estado" value="{{ request('estado') }}">
                    @endif
                    <div style="position: relative; width: 320px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" name="search" id="tableSearch"
                               placeholder="Buscar por ID u estado..."
                               style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                               value="{{ $buscar ?? '' }}">
                    </div>
                    @if(($buscar ?? false) || request('estado'))
                        <a href="{{ route('operario.ordenes') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1; white-space: nowrap;">
                            <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar
                        </a>
                    @endif
                </form>
                    <!-- estado filter moved to table header -->
            </div>
        </div>
        
        <table class="custom-table" id="ordenesTable" style="width: 100%; border-collapse: collapse; text-align: left; table-layout: fixed;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 10%;">ID</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 20%;">Especificaciones del Mueble</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 35%; text-align: center;">Fecha Entrega</th>
                        <th class="filterable-th" style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 35%; text-align: center;" onclick="toggleFilterMenu('dropdownEstado', event)">
                            <div class="header-filter-trigger" style="justify-content: center;">
                                <span>Estado</span>
                                <i data-lucide="filter" class="filter-icon-indicator {{ request('estado') ? 'active-filter' : '' }}"></i>
                            </div>
                            <div id="dropdownEstado" class="filter-dropdown-container" style="position:absolute; top:36px; right:0; min-width:180px; z-index:9999;">
                                <a href="{{ route('operario.ordenes') . '?' . http_build_query(array_merge(request()->except(['estado','page']), ['page' => 1])) }}" class="filter-dropdown-item {{ !request('estado') ? 'selected' : '' }}">Todos los estados</a>
                                <a href="{{ route('operario.ordenes') . '?' . http_build_query(array_merge(request()->except(['estado','page']), ['estado' => 'En Espera', 'page' => 1])) }}" class="filter-dropdown-item {{ request('estado') === 'En Espera' ? 'selected' : '' }}">En Espera</a>
                                <a href="{{ route('operario.ordenes') . '?' . http_build_query(array_merge(request()->except(['estado','page']), ['estado' => 'En Fabricación', 'page' => 1])) }}" class="filter-dropdown-item {{ request('estado') === 'En Fabricación' ? 'selected' : '' }}">En Fabricación</a>
                            </div>
                        </th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenes ?? [] as $orden)
                    <tr class="orden-row" style="border-bottom: 1px solid #f9fafb;">
                        <td class="search-id" style="padding: 14px 10px; color: #6b7280; font-size: 14px; font-weight: 600;">
                            #{{ $orden->id_orden }}
                        </td>
                        <td style="padding: 14px 10px; text-align: center;">
                            <button type="button" class="btn-view-specs" 
                                    data-specs="{{ $orden->especificaciones_mueble }}"
                                    data-id="{{ $orden->id_orden }}"
                                    title="Ver especificaciones completas">
                                <i data-lucide="file-text" style="width: 18px; height: 18px; color: #6b7280;"></i>
                            </button>
                            <span class="search-especs" style="display: none;">{{ $orden->especificaciones_mueble }}</span>
                        </td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px; text-align: center;">
                            {{ $orden->fecha_entrega }}
                        </td>
                        <td style="padding: 14px 10px; text-align: center;">
                            @if($orden->estado_pedido === 'En Fabricación')
                                <span style="background-color: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">En Fabricación</span>
                            @else
                                <span style="background-color: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">En Espera</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="folder-open" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No tienes órdenes asignadas pendientes de producción.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- PAGINACIÓN (mismo patrón que el resto del proyecto) --}}
        @php $paginator = $ordenes; @endphp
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

    {{-- MODAL INTERACTIVO: VER NOTAS TÉCNICAS --}}
    <div class="modal-overlay" id="modalVerSpecs">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Especificaciones del Mueble</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x" style="width: 18px; height: 18px;"></i></button>
            </div>
            <div class="modal-body">
                <p class="form-modal-label">Detalles de la orden <span id="modalOrderId"></span>:</p>
                <div id="specsTextareaView"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btnCancelModalGeneric">Cerrar Ventana</button>
            </div>
        </div>
    </div>

    {{-- INTERACTIVIDAD EN TIEMPO REAL --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalVer = document.getElementById('modalVerSpecs');
            const modalOrderId = document.getElementById('modalOrderId');
            const specsTextareaView = document.getElementById('specsTextareaView');
            
            document.querySelectorAll('.btn-view-specs').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const specs = this.getAttribute('data-specs');
                    
                    modalOrderId.textContent = '#' + id;
                    specsTextareaView.textContent = specs;
                    
                    modalVer.classList.add('show');
                });
            });

            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => {
                    modalVer.classList.remove('show');
                });
            });

            const searchInput = document.getElementById('tableSearch');
            if (searchInput) {
                // El buscador envía el formulario al presionar Enter (comportamiento nativo del form GET)
                // No se requiere lógica JS adicional para el filtrado
            }

            if (typeof lucide !== 'undefined') lucide.createIcons();

            // Toggle filter menu for estado
            window.toggleFilterMenu = function(menuId, event) {
                event.stopPropagation();
                document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                    if (menu.id !== menuId) menu.classList.remove('show');
                });
                const menu = document.getElementById(menuId);
                if (menu) menu.classList.toggle('show');
            }

            document.addEventListener('click', function() {
                document.querySelectorAll('.filter-dropdown-container').forEach(menu => menu.classList.remove('show'));
            });

            document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                menu.addEventListener('click', function(event) { event.stopPropagation(); });
            });
        });
    </script>
    <style>
        .filter-dropdown-container { display: none; }
        .filter-dropdown-container.show { display: block; }
        .filter-dropdown-item { display: block; padding: 8px 12px; font-size: 13px; color: #374151; text-decoration: none; }
        .filter-dropdown-item:hover { background: #f8fafc; }
        .filter-dropdown-item.selected { background: #f1f5f9; font-weight: 700; }
        .filterable-th { position: relative; }
        .header-filter-trigger { display: inline-flex; align-items: center; gap: 8px; }
        .filter-icon-indicator { width: 16px; height: 16px; color: #9ca3af; }
        .filter-icon-indicator.active-filter { color: #8c624e; }
    </style>
@endsection