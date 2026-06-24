@extends('layouts.admin')

@section('title', 'Registro de Pagos y Abonos - Muebles Quinto')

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
            <h1 style="font-size: 28px; font-weight: 700; color: #4a332d; margin: 0;">Registro de Pagos y Abonos</h1>
            <p style="color: #6b7280; margin: 5px 0 0 0; font-size: 14px;">Control de abonos por orden de producción</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material" 
                style="background-color: #8c624e; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='#765241'"
                onmouseout="this.style.backgroundColor='#8c624e'">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Registrar Abono
        </button>
    </div>

    {{-- TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #16a34a; background-color: #f0fdf4; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="dollar-sign" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Total Recaudado</span>
                <h3 style="font-size: 24px; font-weight: 700; color: #16a34a; margin: 0;">${{ number_format($kpis['recaudado'], 0, ',', '.') }}</h3>
            </div>
        </div>
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #ca8a04; background-color: #fef9c3; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="wallet" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Saldo Pendiente</span>
                <h3 style="font-size: 24px; font-weight: 700; color: #d97706; margin: 0;">${{ number_format($kpis['pendiente'], 0, ',', '.') }}</h3>
            </div>
        </div>
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="color: #2563eb; background-color: #eff6ff; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="receipt" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <span style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Total Abonos</span>
                <h3 style="font-size: 24px; font-weight: 700; color: #2563eb; margin: 0;">{{ $kpis['conteo'] }}</h3>
            </div>
        </div>
    </div>

    {{-- TABLA 1: ESTADO DE PAGO POR ORDEN --}}
    <div class="table-card-container" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.03); margin-bottom: 30px;">
        <div class="table-card-header" style="margin-bottom:14px; display:flex; align-items:center; justify-content:space-between;">
            <h2 style="font-size: 16px; font-weight: 600; color: #5c4033; margin: 0;">Estado de Pago por Orden</h2>

            <form action="{{ route('admin.abonos') }}" method="GET" class="table-controls-group">
                <div class="table-search-box" style="width:220px;">
                    <i data-lucide="search" class="search-icon"></i>
                    <input type="text" name="search" placeholder="Buscar por orden o cliente..." value="{{ request('search') ?? '' }}">
                </div>

                <div style="display:flex; gap:10px; align-items:center;">
                    <a href="{{ request()->url() }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">Limpiar Filtros</a>
                </div>
            </form>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 10%;">Orden</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownClienteAbonos', event)" style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 25%;">
                        <div class="header-filter-trigger">
                            <span>Cliente</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('id_cliente') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownClienteAbonos" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['id_cliente' => null, 'page' => 1]) }}" class="filter-dropdown-item {{ !request('id_cliente') ? 'selected' : '' }}">⏳ Todos los clientes</a>
                            @foreach($ordenes->unique('id_cliente') as $c)
                                <a href="{{ request()->fullUrlWithQuery(['id_cliente' => $c->id_cliente, 'page' => 1]) }}" class="filter-dropdown-item {{ request('id_cliente') == $c->id_cliente ? 'selected' : '' }}">{{ $c->nombre_cliente }}</a>
                            @endforeach
                        </div>
                    </th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 20%;">Valor Total Cotizado</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 18%;">Total Abonado</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 17%;">Saldo Pendiente</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownEstadoAbonos', event)" style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 10%;">
                        <div class="header-filter-trigger">
                            <span>Estado</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('estado') ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownEstadoAbonos" class="filter-dropdown-container">
                            <a href="{{ request()->fullUrlWithQuery(['estado' => null, 'page' => 1]) }}" class="filter-dropdown-item {{ !request('estado') ? 'selected' : '' }}">⏳ Todos los estados</a>
                            @php $estados = isset($estadosDisponibles) ? $estadosDisponibles : ['Pagado','Parcial','Pendiente']; @endphp
                            @foreach($estados as $estado)
                                <a href="{{ request()->fullUrlWithQuery(['estado' => $estado, 'page' => 1]) }}" class="filter-dropdown-item {{ request('estado') === $estado ? 'selected' : '' }}">{{ $estado }}</a>
                            @endforeach
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenes as $orden)
                    <tr style="border-bottom: 1px solid #f9fafb;">
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px; font-weight: 500;">#{{ $orden->id_orden }}</td>
                        <td style="padding: 14px 10px; color: #111827; font-size: 14px; font-weight: 600;">{{ $orden->nombre_cliente }}</td>
                        <td style="padding: 14px 10px; color: #111827; font-size: 14px;">${{ number_format($orden->valor_total_cotizado, 0, ',', '.') }}</td>
                        <td style="padding: 14px 10px; color: #16a34a; font-size: 14px; font-weight: 600;">${{ number_format($orden->total_abonado, 0, ',', '.') }}</td>
                        <td style="padding: 14px 10px; font-size: 14px; font-weight: 600; color: {{ $orden->saldo_pendiente > 0 ? '#ef4444' : '#6b7280' }};">
                            ${{ number_format($orden->saldo_pendiente, 0, ',', '.') }}
                        </td>
                        <td style="padding: 14px 10px;">
                            @if($orden->estado_pago === 'Pagado')
                                <span style="background-color: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">Pagado</span>
                            @elseif($orden->estado_pago === 'Parcial')
                                <span style="background-color: #fef9c3; color: #ca8a04; border: 1px solid #fef08a; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">Parcial</span>
                            @else
                                <span style="background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">Pendiente</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #9ca3af; font-size: 14px;">No hay órdenes registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $paginatorOrdenes = $ordenes->appends(request()->except('ordenes_page'));
        @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginatorOrdenes->firstItem() ?? 0 }}</b> al <b>{{ $paginatorOrdenes->lastItem() ?? 0 }}</b> de <b>{{ $paginatorOrdenes->total() }}</b> órdenes
            </div>

            @if ($paginatorOrdenes->hasPages())
                <ul class="custom-pagination-list">
                    {{-- Botón Anterior --}}
                    @if ($paginatorOrdenes->onFirstPage())
                        <li class="pagination-node disabled"><span>Anterior</span></li>
                    @else
                        <li class="pagination-node"><a href="{{ $paginatorOrdenes->previousPageUrl() }}">Anterior</a></li>
                    @endif

                    {{-- Iteración de Páginas Numéricas --}}
                    @foreach ($paginatorOrdenes->getUrlRange(max(1, $paginatorOrdenes->currentPage() - 2), min($paginatorOrdenes->lastPage(), $paginatorOrdenes->currentPage() + 2)) as $page => $url)
                        @if ($page == $paginatorOrdenes->currentPage())
                            <li class="pagination-node active"><span>{{ $page }}</span></li>
                        @else
                            <li class="pagination-node"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Botón Siguiente --}}
                    @if ($paginatorOrdenes->hasMorePages())
                        <li class="pagination-node"><a href="{{ $paginatorOrdenes->nextPageUrl() }}">Siguiente</a></li>
                    @else
                        <li class="pagination-node disabled"><span>Siguiente</span></li>
                    @endif
                </ul>
            @endif
        </div>
    </div>

    {{-- TABLA 2: HISTORIAL DE ABONOS --}}
    <div class="table-card-container" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.03);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 16px; font-weight: 600; color: #5c4033; margin: 0;">Historial de Abonos</h2>
            
            <div style="position: relative; width: 300px;">
                <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                <input type="text" id="tableSearch" placeholder="Buscar por cliente..." 
                       style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;">
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 15%;">ID Transacción</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 15%;">Orden</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 30%;">Cliente</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 20%;">Monto Abonado</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 20%;">Fecha de Pago</th>
                </tr>
            </thead>
            <tbody id="historialBody">
                @forelse($historialAbonos as $abono)
                    <tr class="abono-row" style="border-bottom: 1px solid #f9fafb;">
                        <td style="padding: 14px 10px; color: #6b7280; font-size: 14px;">#{{ $abono->id_transaccion }}</td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px; font-weight: 500;">#{{ $abono->id_orden }}</td>
                        <td class="search-cliente" style="padding: 14px 10px; color: #111827; font-size: 14px; font-weight: 600;">{{ $abono->nombre_cliente }}</td>
                        <td style="padding: 14px 10px; color: #111827; font-size: 14px; font-weight: 600;">${{ number_format($abono->monto_abonado, 0, ',', '.') }}</td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">{{ \Carbon\Carbon::parse($abono->fecha_pago)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="folder-open" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No se registran transacciones ni abonos.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $paginatorAbonos = $historialAbonos->appends(request()->except('abonos_page'));
        @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginatorAbonos->firstItem() ?? 0 }}</b> al <b>{{ $paginatorAbonos->lastItem() ?? 0 }}</b> de <b>{{ $paginatorAbonos->total() }}</b> abonos registrados
            </div>

            @if ($paginatorAbonos->hasPages())
                <ul class="custom-pagination-list">
                    {{-- Botón Anterior --}}
                    @if ($paginatorAbonos->onFirstPage())
                        <li class="pagination-node disabled"><span>Anterior</span></li>
                    @else
                        <li class="pagination-node"><a href="{{ $paginatorAbonos->previousPageUrl() }}">Anterior</a></li>
                    @endif

                    {{-- Iteración de Páginas Numéricas --}}
                    @foreach ($paginatorAbonos->getUrlRange(max(1, $paginatorAbonos->currentPage() - 2), min($paginatorAbonos->lastPage(), $paginatorAbonos->currentPage() + 2)) as $page => $url)
                        @if ($page == $paginatorAbonos->currentPage())
                            <li class="pagination-node active"><span>{{ $page }}</span></li>
                        @else
                            <li class="pagination-node"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Botón Siguiente --}}
                    @if ($paginatorAbonos->hasMorePages())
                        <li class="pagination-node"><a href="{{ $paginatorAbonos->nextPageUrl() }}">Siguiente</a></li>
                    @else
                        <li class="pagination-node disabled"><span>Siguiente</span></li>
                    @endif
                </ul>
            @endif
        </div>
    </div>

    {{-- MODAL: REGISTRAR ABONO --}}
    <div class="modal-overlay" id="modalNuevoAbono">
        <div class="modal-container" style="max-width: 500px;">
            <div class="modal-header">
                <h2>Registrar Abono</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('admin.abonos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Seleccionar Orden Pendiente</label>
                        <select name="id_orden" required class="form-modal-control" style="background-color: #fff;">
                            <option value="">-- Selecciona una orden --</option>
                            @foreach($ordenesConSaldo as $orden)
                                <option value="{{ $orden->id_orden }}">
                                    Orden #{{ $orden->id_orden }} - {{ $orden->nombre_cliente }} (Saldo: ${{ number_format($orden->saldo_pendiente, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Monto del Abono ($)</label>
                        <input type="number" name="monto_abonado" step="any" min="1" required placeholder="Ej: 1500000" class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label class="form-modal-label">Fecha del Pago</label>
                        <input type="date" name="fecha_pago" value="{{ date('Y-m-d') }}" required class="form-modal-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal" style="background-color: #8c624e;">Procesar Abono</button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERACTIVIDAD JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('modalNuevoAbono');
            
            // Abrir modal
            document.getElementById('btnOpenModal').addEventListener('click', () => modal.classList.add('show'));

            // Cerrar modal
            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => modal.classList.remove('show'));
            });

            // Buscador en Tiempo Real para el Historial de Abonos
            const searchInput = document.getElementById('tableSearch');
            const rows = document.querySelectorAll('.abono-row');

            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                rows.forEach(row => {
                    const cliente = row.querySelector('.search-cliente').textContent.toLowerCase();
                    if (cliente.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        // Filtrado desplegable (toggle) usado en otras vistas
        function toggleFilterMenu(menuId, event) {
            event.stopPropagation();
            // Cerramos otros menús
            document.querySelectorAll('.filter-dropdown-container').forEach(el => {
                if (el.id !== menuId) el.classList.remove('show');
            });
            const el = document.getElementById(menuId);
            if (!el) return;
            el.classList.toggle('show');
        }

        // Cerrar dropdowns al hacer clic fuera
        document.addEventListener('click', function(e) {
            document.querySelectorAll('.filter-dropdown-container').forEach(menu => menu.classList.remove('show'));
        });
    </script>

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
        .btn-submit-modal { border: none; color: white; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        /* Dropdown filters (shared styles) */
        .filterable-th { position: relative; cursor: pointer; }
        .header-filter-trigger { display: inline-flex; align-items: center; gap: 8px; }
        .filter-icon-indicator { color: #9ca3af; width: 16px; height: 16px; }
        .filter-icon-indicator.active-filter { color: #2563eb; }
        .filter-dropdown-container { display: none; position: absolute; top: 36px; left: 0; background: white; border: 1px solid #e5e7eb; border-radius: 8px; min-width: 220px; box-shadow: 0 6px 20px rgba(2,6,23,0.08); z-index: 9999; padding: 8px 0; }
        .filter-dropdown-container.show { display: block; }
        .filter-dropdown-item { display: block; padding: 8px 12px; color: #374151; text-decoration: none; font-size: 14px; }
        .filter-dropdown-item:hover { background: #f8fafc; }
        .filter-dropdown-item.selected { background: #eef2ff; font-weight: 700; }
    </style>
@endsection