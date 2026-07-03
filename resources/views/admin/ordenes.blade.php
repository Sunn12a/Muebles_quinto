@extends('layouts.admin')

@section('title', 'Órdenes de Producción - Muebles Quinto')

@section('content')
    
    {{-- ALERTAS FLOTANTES DE SISTEMA --}}
    @if(session('exito'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon"><i data-lucide="check-circle-2"></i></div>
            <div class="alert-message">{{ session('exito') }}</div>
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

    {{-- ENCABEZADO --}}
    <div class="view-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div class="view-title">
            <h1 style="font-size: 28px; font-weight: 700; color: #4a332d; margin: 0;">Órdenes de Producción</h1>
            <p style="color: #6b7280; margin: 5px 0 0 0; font-size: 14px;">Gestión y seguimiento de órdenes</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material" 
                style="background-color: #8c624e; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='#765241'"
                onmouseout="this.style.backgroundColor='#8c624e'">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Nueva Orden
        </button>
    </div>

    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px;">
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; display: flex; align-items: center; gap: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #8c624e; background-color: #fdfaf8; padding: 10px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="clipboard-list" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 12px; display: block; margin-bottom: 2px;">Total Órdenes</span>
                <h3 style="font-size: 22px; font-weight: 700; color: #111827; margin: 0;">{{ $kpi['total'] ?? 0 }}</h3>
            </div>
        </div>
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; display: flex; align-items: center; gap: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #2563eb; background-color: #eff6ff; padding: 10px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="clock" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 12px; display: block; margin-bottom: 2px;">En Espera</span>
                <h3 style="font-size: 22px; font-weight: 700; color: #2563eb; margin: 0;">{{ $kpi['espera'] ?? 0 }}</h3>
            </div>
        </div>
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; display: flex; align-items: center; gap: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #ea580c; background-color: #fff7ed; padding: 10px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="hammer" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 12px; display: block; margin-bottom: 2px;">En Fabricación</span>
                <h3 style="font-size: 22px; font-weight: 700; color: #ea580c; margin: 0;">{{ $kpi['fabricacion'] ?? 0 }}</h3>
            </div>
        </div>
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; display: flex; align-items: center; gap: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #16a34a; background-color: #f0fdf4; padding: 10px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="check-circle" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 12px; display: block; margin-bottom: 2px;">Terminados</span>
                <h3 style="font-size: 22px; font-weight: 700; color: #16a34a; margin: 0;">{{ $kpi['terminados'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL - LISTADO --}}
    <div class="table-card-wrapper">
        <div class="table-card-header">
            <h2>Listado de Órdenes</h2>
            
            <div style="display: flex; align-items: center; gap: 12px;">
                <form method="GET" action="{{ route('admin.ordenes') }}" style="display: flex; align-items: center; gap: 12px;">
                    @if(request('estado'))
                        <input type="hidden" name="estado" value="{{ request('estado') }}">
                    @endif
                    <div style="position: relative; width: 320px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" name="search"
                            placeholder="Buscar por ID, cliente o especificaciones..."
                            style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                            value="{{ request('search') ?? '' }}">
                    </div>
                    @if(request('estado') || request('search'))
                        <a href="{{ route('admin.ordenes') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar filtros
                        </a>
                    @endif
                </form>
            </div>
        </div>
        
        <table class="custom-table" id="ordenesTable" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Especificaciones del Mueble</th>
                    <th>Fecha Entrega</th>
                    <th>Valor Cotizado</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownEstado', event)">
                        <div class="header-filter-trigger">
                            <span>Estado</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('estado') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownEstado" class="filter-dropdown-container">
                            @php
                                $baseParams = request()->except(['estado','page']);
                            @endphp
                            <a href="{{ route('admin.ordenes') . '?' . http_build_query(array_merge($baseParams, ['page' => 1])) }}" 
                               class="filter-dropdown-item {{ !request('estado') ? 'selected' : '' }}">
                               ⏳ Todos los estados
                            </a>
                                     @foreach(['En Espera', 'En Fabricación', 'Terminado', 'Cancelado'] as $estado)
                                        @php $params = array_merge($baseParams, ['estado' => $estado, 'page' => 1]); @endphp
                                         <a href="{{ route('admin.ordenes') . '?' . http_build_query($params) }}" 
                                             class="filter-dropdown-item {{ request('estado') === $estado ? 'selected' : '' }}">
                                             {{ $estado }}
                                         </a>
                                     @endforeach
                        </div>
                    </th>
                    <th style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenes ?? [] as $orden)
                    <tr class="orden-row" style="border-bottom: 1px solid #f9fafb;">
                        <td>
                            #{{ $orden->id_orden }}
                        </td>
                        <td class="search-cliente">
                            {{ $orden->nombre_cliente }}
                        </td>
                        <td style="padding: 14px 10px; text-align: center;">
                            <span class="search-especs" style="display: none;">{{ $orden->especificaciones_mueble }}</span>
                            <button type="button" class="btn-specs-viewer" title="Ver Especificaciones" data-especs-view="{{ $orden->especificaciones_mueble }}" style="background: none; border: none; color: #4b5563; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 6px; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.backgroundColor='transparent'">
                                <i data-lucide="file-text" style="width: 16px; height: 16px;"></i>
                            </button>
                        </td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            {{ $orden->fecha_entrega }} {{-- Adaptado --}}
                        </td>
                        <td style="padding: 14px 10px; color: #b45309; font-size: 14px; font-weight: 600;">
                            ${{ number_format($orden->valor_total_cotizado, 0, ',', '.') }}
                        </td>
                        <td style="padding: 14px 10px;">
                            @if($orden->estado_pedido === 'En Fabricación')
                                <span style="background-color: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">En Fabricación</span>
                            @elseif($orden->estado_pedido === 'En Espera')
                                <span style="background-color: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">En Espera</span>
                            @elseif($orden->estado_pedido === 'Terminado')
                                <span style="background-color: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">Terminado</span>
                            @else
                                <span style="background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">Cancelado</span>
                            @endif
                        </td>
                        <td style="padding: 14px 10px; text-align: center;">
                            <button type="button" class="btn-edit-orden"
                                    data-id="{{ $orden->id_orden }}"
                                    data-estado="{{ $orden->estado_pedido }}"
                                    data-especs="{{ addslashes($orden->especificaciones_mueble) }}"
                                    data-fecha="{{ $orden->fecha_entrega }}"
                                    data-valor="{{ (int) $orden->valor_total_cotizado }}"
                                    title="Editar Orden"
                                    style="background: white; border: 1px solid #e5e7eb; color: #4b5563; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="folder-open" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No hay órdenes de producción activas.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $paginator = $ordenes->appends(request()->query());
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

    {{-- MODAL 1: NUEVA ÓRDEN DE PRODUCCIÓN --}}
    <div class="modal-overlay" id="modalNuevaOrden">
        <div class="modal-container" style="max-width: 560px;">
            <div class="modal-header">
                <h2>Crear Orden de Producción</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('admin.ordenes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Seleccionar Cliente*</label>
                        <select name="id_cliente" required class="form-modal-control" style="background-color: #fff;">
                            <option value="">-- Elige un cliente --</option>
                            @foreach($clientes ?? [] as $c)
                                <option value="{{ $c->id_cliente }}">{{ $c->nombre_completo }} ({{ $c->cedula_nit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Especificaciones del Mueble (Medidas, Materiales, etc)*</label>
                        <textarea name="especificaciones_mueble" required placeholder="Ej: Juego de 50 sillas para comedor. Estructura en madera de roble..." class="form-modal-control" style="height: 100px; resize: none; font-family: inherit;"></textarea>
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha de Entrega*</label>
                            <input type="date" name="fecha_entrega" min="{{ date('Y-m-d') }}" required class="form-modal-control"> {{-- Adaptado name --}}
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Valor Cotizado ($)*</label>
                            <input type="number" name="valor_total_cotizado" required placeholder="Ej: 5200000" min="0" class="form-modal-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">Iniciar Orden</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: EDITAR / CAMBIAR ESTADO DE ORDEN --}}
    <div class="modal-overlay" id="modalEditarOrden">
        <div class="modal-container" style="max-width: 560px;">
            <div class="modal-header">
                <h2>Actualizar Estado de la Orden</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form id="formEditarOrden" method="POST" data-base-url="{{ route('admin.ordenes.update', ['id' => 'REGISTRO_ID']) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Estado de la Producción*</label>
                        <select name="estado_pedido" id="edit_estado" required class="form-modal-control" style="background-color: #fff; font-weight: 600;">
                            <option value="En Espera">En Espera</option>
                            <option value="En Fabricación">En Fabricación</option>
                            <option value="Terminado">Terminado</option>
                            <option value="Cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Especificaciones Actualizadas*</label>
                        <textarea name="especificaciones_mueble" id="edit_especs" required class="form-modal-control" style="height: 100px; resize: none; font-family: inherit;"></textarea>
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha Entrega*</label>
                            <input type="date" name="fecha_entrega" id="edit_fecha" min="{{ date('Y-m-d') }}" required class="form-modal-control"> {{-- Adaptado name e id --}}
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Valor Cotizado ($)*</label>
                            <input type="number" name="valor_total_cotizado" id="edit_valor" required min="0" class="form-modal-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal" style="background: #8c624e;">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERACTIVIDAD SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalNueva = document.getElementById('modalNuevaOrden');
            const modalEditar = document.getElementById('modalEditarOrden');
            const formEditar = document.getElementById('formEditarOrden');
            const urlBaseSegura = formEditar.getAttribute('data-base-url');
            
            // Abrir inserción
            document.getElementById('btnOpenModal').addEventListener('click', () => modalNueva.classList.add('show'));

            // Cargar datos en edición de forma segura
            document.querySelectorAll('.btn-edit-orden').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    
                    // Capturamos el valor original y le removemos los decimales (.00) si existen
                    let valorOriginal = this.getAttribute('data-valor') || '0';
                    let valorSinDecimales = valorOriginal.split('.')[0]; 
                    
                    document.getElementById('edit_estado').value = this.getAttribute('data-estado');
                    document.getElementById('edit_especs').value = this.getAttribute('data-especs');
                    document.getElementById('edit_fecha').value = this.getAttribute('data-fecha'); // Mapeará correctamente data-fecha
                    
                    // Pasamos el valor limpio de decimales al input de edición
                    document.getElementById('edit_valor').value = valorSinDecimales;
                    
                    formEditar.action = urlBaseSegura.replace('REGISTRO_ID', id);
                    modalEditar.classList.add('show');
                });
            });

            // Abrir modal de especificaciones desde el botón "Ver Especificaciones"
            // (se usa data-especs-view + getAttribute en vez de inyectar el texto
            // directo en el onclick, porque los saltos de línea reales rompían el
            // string de JavaScript y el recuadro nunca llegaba a abrirse)
            document.querySelectorAll('.btn-specs-viewer').forEach(btn => {
                btn.addEventListener('click', function() {
                    window.abrirModalEspecificaciones(this.getAttribute('data-especs-view'));
                });
            });

            // Cerrar modales
            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => {
                    modalNueva.classList.remove('show');
                    modalEditar.classList.remove('show');
                });
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();

            window.toggleFilterMenu = function(menuId, event) {
                event.stopPropagation();
                document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                    if (menu.id !== menuId) {
                        menu.classList.remove('show');
                    }
                });
                const menu = document.getElementById(menuId);
                if (menu) {
                    menu.classList.toggle('show');
                }
            }

            document.addEventListener('click', function() {
                document.querySelectorAll('.filter-dropdown-container').forEach(menu => menu.classList.remove('show'));
            });

            document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                menu.addEventListener('click', function(event) {
                    event.stopPropagation();
                });
            });

            // Función para abrir modal de especificaciones
            window.abrirModalEspecificaciones = function(textoEspecificaciones) {
                const contenedorEspecificaciones = document.getElementById('textEspecificaciones');
                const modal = document.getElementById('modalEspecificaciones');
                
                if (textoEspecificaciones && textoEspecificaciones.trim() !== '') {
                    contenedorEspecificaciones.textContent = textoEspecificaciones;
                    contenedorEspecificaciones.style.fontStyle = 'normal';
                    contenedorEspecificaciones.style.color = '#495057';
                } else {
                    contenedorEspecificaciones.textContent = 'Sin especificaciones registradas para esta orden.';
                    contenedorEspecificaciones.style.fontStyle = 'italic';
                    contenedorEspecificaciones.style.color = '#9ca3af';
                }
                
                modal.classList.add('show');
            };

            // Cerrar modal de especificaciones
            const modalEspecificaciones = document.getElementById('modalEspecificaciones');
            if (modalEspecificaciones) {
                document.querySelectorAll('#modalEspecificaciones .btnCloseModalGeneric, #modalEspecificaciones .btnCancelModalGeneric').forEach(button => {
                    button.addEventListener('click', () => modalEspecificaciones.classList.remove('show'));
                });
            }
        });
    </script>

    {{-- MODAL: VER ESPECIFICACIONES DEL MUEBLE --}}
    <div class="modal-overlay" id="modalEspecificaciones">
        <div class="modal-container" style="max-width: 600px;">
            <div class="modal-header">
                <h2>Especificaciones del Mueble</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 16px;">
                    <label style="font-weight: 600; margin-bottom: 10px; display: block; color: #4b5563; font-size: 14px;">Detalles y especificaciones completas:</label>
                    <div id="textEspecificaciones" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; padding: 14px; font-size: 14px; color: #495057; line-height: 1.6; white-space: pre-wrap; min-height: 150px; max-height: 400px; overflow-y: auto;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btnCancelModalGeneric">Cerrar</button>
            </div>
        </div>
    </div>

    {{-- ESTILOS CSS --}}
    <style>
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .modal-overlay.show { opacity: 1 !important; pointer-events: auto !important; }
        .modal-container { background: white; border-radius: 12px; width: 100%; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: relative; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h2 { font-size: 20px; font-weight: 700; color: #2d2522; margin: 0; }
        .btnCloseModalGeneric { background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; display: flex; align-items: center; }
        .form-modal-label { display: block; font-size: 14px; font-weight: 600; color: #4b5563; margin-bottom: 6px; }
        .form-modal-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; box-sizing: border-box; outline: none; }
        .form-modal-control:focus { border-color: #8c624e; box-shadow: 0 0 0 3px rgba(140, 98, 78, 0.1); }
        .modal-footer { display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f3f4f6; padding-top: 16px; margin-top: 10px; }
        .btnCancelModalGeneric { background: #f9fafb; border: 1px solid #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-submit-modal { background: #8c624e; border: none; color: white; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }

        .filterable-th { position: relative; cursor: pointer; }
        .header-filter-trigger { display: inline-flex; align-items: center; gap: 8px; }
        .filter-icon-indicator { width: 16px; height: 16px; color: #9ca3af; transition: color 0.2s ease; }
        .filter-icon-indicator.active-filter { color: #8c624e; }
        .filter-dropdown-container { display: none; position: absolute; top: 40px; left: 0; background: white; border: 1px solid #e5e7eb; border-radius: 10px; min-width: 220px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12); z-index: 9999; padding: 8px 0; }
        .filter-dropdown-container.show { display: block; }
        .filter-dropdown-item { display: block; padding: 10px 14px; font-size: 13px; color: #374151; text-decoration: none; }
        .filter-dropdown-item:hover { background: #f8fafc; }
        .filter-dropdown-item.selected { background: #f1f5f9; font-weight: 700; color: #111827; }
        
        .btn-specs-viewer { background: none; border: none; color: #4b5563; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 6px; transition: background-color 0.2s; }
        .btn-specs-viewer:hover { background-color: #f3f4f6; color: #8c624e; }
    </style>
@endsection