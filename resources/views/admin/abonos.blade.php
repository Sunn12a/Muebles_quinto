@extends('layouts.admin')

@section('title', 'Registro de Pagos y Abonos - Muebles Quinto')

@section('content')
    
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
    <div class="table-card-wrapper" style="margin-bottom: 30px;">
        <div class="table-card-header">
            <h2>Estado de Pago por Orden</h2>

            <div style="display:flex; gap:12px; align-items:center;">
                <form method="GET" action="{{ route('admin.abonos') }}" style="display: flex; align-items: center; gap: 12px;">
                    @if(request('estado'))
                        <input type="hidden" name="estado" value="{{ request('estado') }}">
                    @endif
                    <div style="position: relative; width: 340px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" name="search"
                            placeholder="Buscar por orden o cliente..."
                            style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                            value="{{ request('search') ?? '' }}">
                    </div>
                    @if(request('search') || request('estado'))
                        <a href="{{ route('admin.abonos') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <table class="custom-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th>Orden</th>
                    <th>Cliente</th>
                    <th>Valor Total Cotizado</th>
                    <th>Total Abonado</th>
                    <th>Saldo Pendiente</th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownEstadoPago', event)">
                        <div class="header-filter-trigger" style="display:inline-flex;align-items:center;gap:8px;">
                            <span>Estado</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ request('estado') ? 'active-filter' : '' }}" style="width:16px;height:16px;color:#9ca3af"></i>
                        </div>
                        <div id="dropdownEstadoPago" class="filter-dropdown-container">
                            @php $baseParamsAbonos = request()->except(['estado','ordenes_page']); @endphp
                            <a href="{{ route('admin.abonos') . '?' . http_build_query(array_merge($baseParamsAbonos, ['ordenes_page' => 1])) }}" class="filter-dropdown-item {{ !request('estado') ? 'selected' : '' }}">⏳ Todos los estados</a>
                            @foreach(['Pagado','Parcial','Pendiente'] as $est)
                                @php $p = array_merge($baseParamsAbonos, ['estado' => $est, 'ordenes_page' => 1]); @endphp
                                <a href="{{ route('admin.abonos') . '?' . http_build_query($p) }}" class="filter-dropdown-item {{ request('estado') === $est ? 'selected' : '' }}">{{ $est }}</a>
                            @endforeach
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenes as $orden)
                    <tr class="orden-status-row" style="border-bottom: 1px solid #f9fafb;">
                        <td class="search-orden">#{{ $orden->id_orden }}</td>
                        <td class="search-cliente">{{ $orden->nombre_cliente }}</td>
                        <td>${{ number_format($orden->valor_total_cotizado, 0, ',', '.') }}</td>
                        <td>${{ number_format($orden->total_abonado, 0, ',', '.') }}</td>
                        <td style="padding: 14px 10px; font-size: 14px; font-weight: 600; color: {{ $orden->saldo_pendiente > 0 ? '#ef4444' : '#6b7280' }};">
                            ${{ number_format($orden->saldo_pendiente, 0, ',', '.') }}
                        </td>
                        <th style="padding: 14px 10px;">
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
    <div class="table-card-wrapper">
        <div class="table-card-header">
            <h2>Historial de Abonos</h2>
            <form method="GET" action="{{ route('admin.abonos') }}" style="display: flex; align-items: center; gap: 12px;">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('estado'))
                    <input type="hidden" name="estado" value="{{ request('estado') }}">
                @endif
                <div style="position: relative; width: 300px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" name="buscar_historial"
                        placeholder="Buscar por orden o cliente..."
                        style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                        value="{{ request('buscar_historial') ?? '' }}">
                </div>
                @if(request('buscar_historial'))
                    <a href="{{ route('admin.abonos') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar
                    </a>
                @endif
            </form>
        </div>

        <table class="custom-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th>ID Transacción</th>
                    <th>Orden</th>
                    <th>Cliente</th>
                    <th>Monto Abonado</th>
                    <th>Fecha de Pago</th>
                </tr>
            </thead>
            <tbody id="historialBody">
                @forelse($historialAbonos as $abono)
                    <tr class="abono-row" style="border-bottom: 1px solid #f9fafb;">
                        <td>#{{ $abono->id_transaccion }}</td>
                        <td>#{{ $abono->id_orden }}</td>
                        <td class="search-cliente">{{ $abono->nombre_cliente }}</td>
                        <td>${{ number_format($abono->monto_abonado, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($abono->fecha_pago)->format('d/m/Y') }}</td>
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
                        <label class="form-modal-label">Seleccionar Orden Pendiente*</label>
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
                        <label class="form-modal-label">Monto del Abono ($)*</label>
                        <input type="number" name="monto_abonado" step="any" min="1" required placeholder="Ej: 1500000" class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label class="form-modal-label">Fecha del Pago*</label>
                        <input type="date" name="fecha_pago" value="{{ date('Y-m-d') }}" required class="form-modal-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="button" id="btnAbrirConfirmacionAbono" class="btn-submit-modal" style="background-color: #8c624e;">Procesar Abono</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalConfirmarAbono">
        <div class="modal-container modal-confirm-box">
            <div class="modal-header">
                <h2>Confirmar Registro de Abono</h2>
                <button type="button" class="btnCloseModalGeneric" onclick="document.getElementById('modalConfirmarAbono').classList.remove('show')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body-confirm">
                <div class="alert-icon-circle-confirm">
                    <i data-lucide="check-circle-2"></i>
                </div>
                <p>Por favor revisa que los siguientes datos sean correctos antes de continuar:</p>
                <div class="resumen-confirm-box">
                    <p style="margin: 0 0 8px 0;"><strong>Orden:</strong> <span id="confirmOrdenAbono"></span></p>
                    <p style="margin: 0 0 8px 0;"><strong>Monto a abonar:</strong> $<span id="confirmMontoAbono"></span></p>
                    <p style="margin: 0;"><strong>Fecha de pago:</strong> <span id="confirmFechaAbono"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btnModificarDatosAbono" onclick="document.getElementById('modalConfirmarAbono').classList.remove('show'); document.getElementById('modalNuevoAbono').classList.add('show')">Modificar Datos</button>
                <button type="button" id="btnConfirmarEnvioAbono" class="btn-confirmar-exito">Confirmar Abono</button>
            </div>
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

            // --- Modal de confirmación antes de registrar el abono ---
            const formAbono = modal.querySelector('form');
            const modalConfirmarAbono = document.getElementById('modalConfirmarAbono');
            const selectOrdenAbono = formAbono.querySelector('select[name="id_orden"]');
            const inputMontoAbono = formAbono.querySelector('input[name="monto_abonado"]');
            const inputFechaAbono = formAbono.querySelector('input[name="fecha_pago"]');

            document.getElementById('btnAbrirConfirmacionAbono').addEventListener('click', function() {
                if (!formAbono.reportValidity()) {
                    return;
                }

                const opcionOrden = selectOrdenAbono.options[selectOrdenAbono.selectedIndex];

                document.getElementById('confirmOrdenAbono').innerText  = opcionOrden.text;
                document.getElementById('confirmMontoAbono').innerText = inputMontoAbono.value;
                document.getElementById('confirmFechaAbono').innerText = inputFechaAbono.value;

                modal.classList.remove('show');
                modalConfirmarAbono.classList.add('show');
            });

            document.getElementById('btnConfirmarEnvioAbono').addEventListener('click', function() {
                this.disabled = true;
                this.textContent = 'Procesando...';
                formAbono.submit();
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

        /* --- Estilos del modal de confirmación de abono --- */
        .modal-container.modal-confirm-box { max-width: 420px; }
        .modal-body-confirm { text-align: center; padding: 4px 4px 10px 4px; }
        .alert-icon-circle-confirm {
            width: 56px; height: 56px; border-radius: 50%;
            background-color: #f0fdf4; color: #16a34a;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px auto;
        }
        .alert-icon-circle-confirm svg { width: 28px; height: 28px; }
        .modal-body-confirm p { color: #4b5563; font-size: 14px; margin: 0; }
        .resumen-confirm-box {
            text-align: left; background-color: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 8px; padding: 16px; margin-top: 14px; font-size: 14px; color: #374151;
        }
        .btn-confirmar-exito {
            background: #16a34a; border: none; color: white; padding: 10px 20px;
            border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.2s;
        }
        .btn-confirmar-exito:hover { background-color: #15803d; }
        .btnModificarDatosAbono { background: #f9fafb; border: 1px solid #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btnModificarDatosAbono:hover { background: #f1f5f9; border-color: #cbd5e1; }

        .filterable-th { position: relative; cursor: pointer; }
        .header-filter-trigger { display: inline-flex; align-items: center; gap: 8px; }
        .filter-icon-indicator { width: 16px; height: 16px; color: #9ca3af; transition: color 0.2s ease; }
        .filter-icon-indicator.active-filter { color: #8c624e; }
        .filter-dropdown-container { display: none; position: absolute; top: 40px; left: 0; background: white; border: 1px solid #e5e7eb; border-radius: 10px; min-width: 220px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12); z-index: 9999; padding: 8px 0; }
        .filter-dropdown-container.show { display: block; }
        .filter-dropdown-item { display: block; padding: 10px 14px; font-size: 13px; color: #374151; text-decoration: none; }
        .filter-dropdown-item:hover { background: #f8fafc; }
        .filter-dropdown-item.selected { background: #f1f5f9; font-weight: 700; color: #111827; }
    </style>
@endsection