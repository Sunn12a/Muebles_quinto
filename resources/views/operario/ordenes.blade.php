@extends('layouts.operario') {{-- Ajusta si usas otra plantilla base para operarios --}}

@section('title', 'Órdenes de Trabajo - Muebles Quinto')

{{-- AGREGADO: Se restauró la sección de estilos que se había perdido --}}
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/ordenes_operario.css') }}">
    <style>
        /* Estilos interactivos para los botones de la paginación */
        .pagination-buttons a.page-btn:hover {
            background-color: #f9fafb !important;
            border-color: #9ca3af !important;
            color: #111827 !important;
        }
        .pagination-buttons span.page-btn.active {
            box-shadow: 0 2px 4px rgba(140, 98, 78, 0.2);
        }
    </style>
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
        {{-- ÓRDENES A REALIZAR --}}
        <div class="stat-card">
            <div class="icon-container primary-icon">
                <i data-lucide="clipboard-list" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span class="stat-label">Órdenes a realizar</span>
                <h3 class="stat-value" style="color: #111827;">{{ $kpi['ordenes_a_realizar'] ?? 0 }}</h3>
            </div>
        </div>
        
        {{-- EN ESPERA --}}
        <div class="stat-card">
            <div class="icon-container info-icon">
                <i data-lucide="clock" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span class="stat-label">En Espera</span>
                <h3 class="stat-value" style="color: #2563eb;">{{ $kpi['espera'] ?? 0 }}</h3>
            </div>
        </div>
        
        {{-- EN FABRICACIÓN --}}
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
            <h2 style="font-size: 16px; font-weight: 600; color: #5c4033; margin: 0;">Listado de Tareas Asignadas</h2>
            
            <div style="position: relative; width: 320px;">
                <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                <input type="text" id="tableSearch" placeholder="Buscar por especificaciones o ID..." 
                       style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;">
            </div>
        </div>
        
        <table class="custom-table" id="ordenesTable" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 10%;">ID</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 55%;">Especificaciones del Mueble</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 18%;">Fecha Entrega</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 17%;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenes ?? [] as $orden)
                    <tr class="orden-row" style="border-bottom: 1px solid #f9fafb;">
                        <td class="search-id" style="padding: 14px 10px; color: #6b7280; font-size: 14px; font-weight: 600;">
                            #{{ $orden->id_orden }}
                        </td>
                        <td style="padding: 14px 10px; display: flex; align-items: center; gap: 12px;">
                            {{-- Icono para ver detalles --}}
                            <button type="button" class="btn-view-specs" 
                                    data-specs="{{ $orden->especificaciones_mueble }}"
                                    data-id="{{ $orden->id_orden }}"
                                    title="Ver especificaciones completas">
                                <i data-lucide="file-text" style="width: 18px; height: 18px; color: #6b7280;"></i>
                            </button>
                            <span class="search-especs" style="color: #4b5563; font-size: 13px; line-height: 1.4; max-width: 450px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $orden->especificaciones_mueble }}
                            </span>
                        </td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            {{ $orden->fecha_entrega }}
                        </td>
                        <td style="padding: 14px 10px;">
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

        {{-- SECCIÓN DE PAGINACIÓN PERSONALIZADA --}}
        @if($ordenes->hasPages() || $ordenes->total() > 0)
            <div class="pagination-wrapper" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #f3f4f6;">
                {{-- Texto informativo de la izquierda --}}
                <div class="pagination-info" style="color: #4b5563; font-size: 14px;">
                    Mostrando del <span style="font-weight: 600; color: #111827;">{{ $ordenes->firstItem() ?? 0 }}</span> 
                    al <span style="font-weight: 600; color: #111827;">{{ $ordenes->lastItem() ?? 0 }}</span> 
                    de <span style="font-weight: 600; color: #111827;">{{ $ordenes->total() }}</span> entradas registradas
                </div>

                {{-- Bloque de botones de la derecha --}}
                <div class="pagination-buttons" style="display: flex; gap: 4px; align-items: center;">
                    {{-- Botón Anterior --}}
                    @if($ordenes->onFirstPage())
                        <span class="page-btn disabled" style="color: #9ca3af; background: #f9fafb; border: 1px solid #e5e7eb; padding: 8px 14px; border-radius: 6px; font-size: 14px; cursor: not-allowed;">Anterior</span>
                    @else
                        <a href="{{ $ordenes->previousPageUrl() }}" class="page-btn" style="color: #4b5563; background: #ffffff; border: 1px solid #d1d5db; padding: 8px 14px; border-radius: 6px; font-size: 14px; text-decoration: none; transition: background-color 0.2s;">Anterior</a>
                    @endif

                    {{-- Elementos de las Páginas Numéricas --}}
                    @foreach($ordenes->getUrlRange(1, $ordenes->lastPage()) as $page => $url)
                        @if($page == $ordenes->currentPage())
                            {{-- Página Activa con el color Marrón de Muebles Quinto --}}
                            <span class="page-btn active" style="background: #8c624e; color: #ffffff; border: 1px solid #8c624e; padding: 8px 14px; border-radius: 6px; font-size: 14px; font-weight: 600;">{{ $page }}</span>
                        @else
                            {{-- Páginas Secundarias --}}
                            <a href="{{ $url }}" class="page-btn" style="color: #4b5563; background: #ffffff; border: 1px solid #d1d5db; padding: 8px 14px; border-radius: 6px; font-size: 14px; text-decoration: none; transition: background-color 0.2s;">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Botón Siguiente --}}
                    @if($ordenes->hasMorePages())
                        <a href="{{ $ordenes->nextPageUrl() }}" class="page-btn" style="color: #4b5563; background: #ffffff; border: 1px solid #d1d5db; padding: 8px 14px; border-radius: 6px; font-size: 14px; text-decoration: none; transition: background-color 0.2s;">Siguiente</a>
                    @else
                        <span class="page-btn disabled" style="color: #9ca3af; background: #f9fafb; border: 1px solid #e5e7eb; padding: 8px 14px; border-radius: 6px; font-size: 14px; cursor: not-allowed;">Siguiente</span>
                    @endif
                </div>
            </div>
        @endif
    </div> {{-- Cierre de .table-card-container --}}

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
            const rows = document.querySelectorAll('.orden-row');

            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                rows.forEach(row => {
                    const id = row.querySelector('.search-id').textContent.toLowerCase();
                    const especs = row.querySelector('.search-especs').textContent.toLowerCase();
                    if (id.includes(query) || especs.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
@endsection