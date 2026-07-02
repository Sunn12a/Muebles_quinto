@extends('layouts.admin')

@section('title', 'Reportes Administrativos - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}">
@endsection

@section('content')

@php
    $formatoDinamico = function ($valor) {
        return rtrim(rtrim(number_format((float) $valor, 2, '.', ','), '0'), '.');
    };
@endphp

<div class="reportes-container">
    
    <div class="reportes-header">
        <h1>Reportes Administrativos</h1>
        <p>Análisis de rendimiento, estadísticas financieras y control de producción</p>
    </div>

    <div class="kpis-grid">
        <div class="kpi-card income">
            <div class="kpi-icon-box"><i data-lucide="dollar-sign"></i></div>
            <div class="kpi-data">
                <span class="kpi-title">INGRESOS DEL MES</span>
                <span class="kpi-value">${{ number_format($ingresosMes ?? 0, 0, ',', '.') }}</span>
                <span class="kpi-sub">Total de abonos recaudados</span>
            </div>
        </div>
        <div class="kpi-card production">
            <div class="kpi-icon-box"><i data-lucide="hammer"></i></div>
            <div class="kpi-data">
                <span class="kpi-title">PRODUCCIÓN ACTIVA</span>
                <span class="kpi-value">{{ $produccionesActivas ?? 0 }} Órdenes</span>
                <span class="kpi-sub">En espera y fabricación</span>
            </div>
        </div>
        <div class="kpi-card expenses">
            <div class="kpi-icon-box"><i data-lucide="trending-down"></i></div>
            <div class="kpi-data">
                <span class="kpi-title">GASTOS TOTALES DEL MES</span>
                <span class="kpi-value">${{ number_format($gastosMes ?? 0, 0, ',', '.') }}</span>
                <span class="kpi-sub">Materia prima y mantenimientos</span>
            </div>
        </div>
    </div>

    <div class="filters-section-card">
        <h2>Reportes y Consultas</h2>
        <form action="{{ route('admin.reportes.generar') }}" method="GET" class="reportes-filter-form">
            <div class="form-group-grid">
                <div class="form-field">
                    <label for="tipo_reporte">Tipo de Reporte <span style="font-weight:400;color:#9e9e9e;">(opcional)</span></label>
                    <select name="tipo_reporte" id="tipo_reporte">
                        <option value="">— Todos (Ganancias y Gastos) —</option>
                        <option value="ventas_cliente"      {{ ($tipo ?? '') == 'ventas_cliente'      ? 'selected' : '' }}>Ventas por Cliente</option>
                        <option value="ingreso_materiales"  {{ ($tipo ?? '') == 'ingreso_materiales'  ? 'selected' : '' }}>Ingreso de Materiales</option>
                        <option value="desempenio_equipos"  {{ ($tipo ?? '') == 'desempenio_equipos'  ? 'selected' : '' }}>Desempeño de Equipos (Maquinaria)</option>
                        <option value="estado_pagos"        {{ ($tipo ?? '') == 'estado_pagos'        ? 'selected' : '' }}>Estado de Pagos (Finanzas)</option>
                        <option value="ordenes_completadas" {{ ($tipo ?? '') == 'ordenes_completadas' ? 'selected' : '' }}>Órdenes Completadas</option>
                        <option value="gastos_globales"     {{ ($tipo ?? '') == 'gastos_globales'     ? 'selected' : '' }}>Gastos Globales (Materia Prima + Reparaciones)</option>
                        <option value="ganancias_globales"  {{ ($tipo ?? '') == 'ganancias_globales'  ? 'selected' : '' }}>Ganancias Globales (Historial de Abonos)</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="fecha_inicio">Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ $fechaInicio ?? '' }}">
                </div>
                <div class="form-field">
                    <label for="fecha_fin">Fecha Fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" value="{{ $fechaFin ?? '' }}">
                </div>
                <div class="form-field btn-submit-field">
                    <button type="submit" class="btn-generar-reporte">Generar Reporte</button>
                </div>
            </div>
        </form>
    </div>

@if(isset($resultados) && $resultados->count() > 0)

    @php
        // Determina qué filas del panel son relevantes según el tipo de reporte
        $mostrarIngresado = isset($totalesPanel) && in_array($tipo ?? '', ['global','ventas_cliente','ordenes_completadas','ganancias_globales','estado_pagos']);
        $mostrarGastado   = isset($totalesPanel) && in_array($tipo ?? '', ['global','ingreso_materiales','desempenio_equipos','gastos_globales','estado_pagos']);
    @endphp

    <div style="display:grid; grid-template-columns:1fr 280px; gap:1.5rem; margin-top:2rem; align-items:start;">

        {{-- ══ TABLA DE RESULTADOS ══ --}}
        <div style="background:#fff; padding:1.5rem; border-radius:12px; border:1px solid #e9ecef; box-shadow:0 4px 12px rgba(0,0,0,0.02); min-width:0;">

            <h3 style="color:#3e2723; margin:0 0 1.25rem 0; font-weight:600; font-size:1rem;">
                @php
                    $titulos = [
                        'global'             => 'Todos los movimientos (Ganancias y Gastos)',
                        'ventas_cliente'     => 'Ventas por Cliente',
                        'ingreso_materiales' => 'Ingreso de Materiales',
                        'desempenio_equipos' => 'Desempeño de Equipos',
                        'estado_pagos'       => 'Estado de Pagos',
                        'ordenes_completadas'=> 'Órdenes Completadas',
                        'gastos_globales'    => 'Gastos Globales',
                        'ganancias_globales' => 'Ganancias Globales',
                    ];
                @endphp
                {{ $titulos[$tipo] ?? ucwords(str_replace('_',' ',$tipo)) }}
            </h3>

            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                    <thead>
                        <tr style="background-color:#efebe9; color:#5d4037;">
                            @if($tipo == 'global')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Fecha</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Tipo</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Descripción</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Detalle</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Monto</th>
                            @elseif($tipo == 'ventas_cliente')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Cliente</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Total Órdenes</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Total Facturado</th>
                            @elseif($tipo == 'ingreso_materiales')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Material / Insumo</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Unidad</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Cantidad Ingresada</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Costo Total</th>
                            @elseif($tipo == 'desempenio_equipos')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Equipo / Máquina</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Código Interno</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Cant. Mantenimientos</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Total Invertido</th>
                            @elseif($tipo == 'estado_pagos')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">N° Orden</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Cliente</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Cotizado</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Total Abonado</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Saldo Restante</th>
                            @elseif($tipo == 'ordenes_completadas' || $tipo == 'ganancias_globales')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Fecha</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Cliente</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Detalles</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Monto</th>
                            @elseif($tipo == 'gastos_globales')
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Fecha</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Concepto</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Detalle</th>
                                <th style="padding:12px; border-bottom:2px solid #d7ccc8;">Total</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resultados as $row)
                            <tr style="border-bottom:1px solid #e0e0e0; transition:background 0.2s;"
                                onmouseover="this.style.backgroundColor='#fafafa'"
                                onmouseout="this.style.backgroundColor='transparent'">
                                @if($tipo == 'global')
                                    <td style="padding:12px; color:#718096; white-space:nowrap;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                                    <td style="padding:12px;">
                                        @if($row->tipo_movimiento == 'Ganancia')
                                            <span style="background:#e8f5e9; color:#2e7d32; padding:3px 8px; border-radius:4px; font-size:0.78rem; font-weight:700;">Ganancia</span>
                                        @else
                                            <span style="background:#fbe9e7; color:#c62828; padding:3px 8px; border-radius:4px; font-size:0.78rem; font-weight:700;">Gasto</span>
                                        @endif
                                    </td>
                                    <td style="padding:12px;">{{ $row->descripcion }}</td>
                                    <td style="padding:12px; color:#5d4037;">{{ $row->detalle }}</td>
                                    <td style="padding:12px; font-weight:700; color:{{ $row->tipo_movimiento == 'Ganancia' ? '#2e7d32' : '#c62828' }};">
                                        ${{ number_format($row->monto, 0, ',', '.') }}
                                    </td>
                                @elseif($tipo == 'ventas_cliente')
                                    <td style="padding:12px;">{{ $row->identificador }}</td>
                                    <td style="padding:12px;">{{ $row->cantidad_ordenes }}</td>
                                    <td style="padding:12px; font-weight:bold; color:#2e7d32;">${{ number_format($row->total, 0, ',', '.') }}</td>
                                @elseif($tipo == 'ingreso_materiales')
                                    <td style="padding:12px;">{{ $row->identificador }}</td>
                                    <td style="padding:12px;">{{ $row->unidad }}</td>
                                    <td style="padding:12px;">{{ $formatoDinamico($row->total_cantidad) }}</td>
                                    <td style="padding:12px; font-weight:bold; color:#c62828;">${{ number_format($row->total_costo, 0, ',', '.') }}</td>
                                @elseif($tipo == 'desempenio_equipos')
                                    <td style="padding:12px;">{{ $row->identificador }}</td>
                                    <td style="padding:12px;"><code>{{ $row->codigo }}</code></td>
                                    <td style="padding:12px;">{{ $row->total_mantenimientos }}</td>
                                    <td style="padding:12px; font-weight:bold; color:#c62828;">${{ number_format($row->total, 0, ',', '.') }}</td>
                                @elseif($tipo == 'estado_pagos')
                                    <td style="padding:12px;">#{{ $row->identificador }}</td>
                                    <td style="padding:12px;">{{ $row->cliente }}</td>
                                    <td style="padding:12px;">${{ number_format($row->total_cotizado, 0, ',', '.') }}</td>
                                    <td style="padding:12px; color:#2e7d32;">${{ number_format($row->total_abonado, 0, ',', '.') }}</td>
                                    <td style="padding:12px; font-weight:bold; color:{{ $row->saldo_pendiente > 0 ? '#e65100' : '#2e7d32' }}">
                                        ${{ number_format($row->saldo_pendiente, 0, ',', '.') }}
                                    </td>
                                @elseif($tipo == 'ordenes_completadas')
                                    <td style="padding:12px;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                                    <td style="padding:12px;">{{ $row->cliente }}</td>
                                    <td style="padding:12px;">{{ $row->detalle }}</td>
                                    <td style="padding:12px; font-weight:bold; color:#2e7d32;">${{ number_format($row->total, 0, ',', '.') }}</td>
                                @elseif($tipo == 'ganancias_globales')
                                    <td style="padding:12px;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                                    <td style="padding:12px;">{{ $row->cliente }}</td>
                                    <td style="padding:12px;">{{ $row->detalle_orden }}</td>
                                    <td style="padding:12px; font-weight:bold; color:#2e7d32;">${{ number_format($row->total, 0, ',', '.') }}</td>
                                @elseif($tipo == 'gastos_globales')
                                    <td style="padding:12px;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                                    <td style="padding:12px;">
                                        <span style="background:{{ $row->concepto == 'Materia Prima' ? '#fbe9e7' : '#efebe9' }}; color:{{ $row->concepto == 'Materia Prima' ? '#c62828' : '#5d4037' }}; padding:4px 8px; border-radius:4px; font-size:0.78rem; font-weight:bold;">
                                            {{ $row->concepto }}
                                        </span>
                                    </td>
                                    <td style="padding:12px;">{{ $row->detalle }}</td>
                                    <td style="padding:12px; font-weight:bold; color:#c62828;">${{ number_format($row->total, 0, ',', '.') }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación estilo comprobantes --}}
            @php $paginator = $resultados; @endphp
            <div class="custom-pagination-container">
                <div class="pagination-info-text">
                    Mostrando del <b>{{ $paginator->firstItem() ?? 0 }}</b> al <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> registros
                </div>
                @if($paginator->hasPages())
                    <ul class="custom-pagination-list">
                        @if($paginator->onFirstPage())
                            <li class="pagination-node disabled"><span>Anterior</span></li>
                        @else
                            <li class="pagination-node"><a href="{{ $paginator->previousPageUrl() }}">Anterior</a></li>
                        @endif
                        @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                            @if($page == $paginator->currentPage())
                                <li class="pagination-node active"><span>{{ $page }}</span></li>
                            @else
                                <li class="pagination-node"><a href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                        @if($paginator->hasMorePages())
                            <li class="pagination-node"><a href="{{ $paginator->nextPageUrl() }}">Siguiente</a></li>
                        @else
                            <li class="pagination-node disabled"><span>Siguiente</span></li>
                        @endif
                    </ul>
                @endif
            </div>
        </div>

        {{-- ══ PANEL DE TOTALES ══ --}}
        @if(isset($totalesPanel))
        <div style="background:#fff; border-radius:12px; border:1px solid #e9ecef; box-shadow:0 4px 12px rgba(0,0,0,0.02); overflow:hidden; position:sticky; top:1rem;">

            <div style="background:#efebe9; padding:1rem 1.25rem; border-bottom:1px solid #d7ccc8;">
                <h4 style="margin:0; font-size:0.9rem; font-weight:700; color:#3e2723; display:flex; align-items:center; gap:0.5rem;">
                    <i data-lucide="calculator" style="width:16px; height:16px;"></i>
                    Resumen del Período
                </h4>
                @if(($fechaInicio ?? '') || ($fechaFin ?? ''))
                    <p style="margin:4px 0 0 0; font-size:0.75rem; color:#8d6e63;">
                        {{ $fechaInicio ? \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') : '—' }}
                        →
                        {{ $fechaFin ? \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') : 'hoy' }}
                    </p>
                @endif
            </div>

            <div style="padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">

                {{-- Dinero ingresado (solo si aplica al tipo de reporte) --}}
                @if($mostrarIngresado)
                <div style="background:#f1f8e9; border-radius:8px; padding:1rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                        <i data-lucide="trending-up" style="width:15px; height:15px; color:#2e7d32; flex-shrink:0;"></i>
                        <span style="font-size:0.75rem; font-weight:700; color:#558b2f; text-transform:uppercase; letter-spacing:0.4px;">Dinero Ingresado</span>
                    </div>
                    <span style="font-size:1.4rem; font-weight:800; color:#2e7d32;">
                        ${{ number_format($totalesPanel['ingresado'], 0, ',', '.') }}
                    </span>
                    <p style="margin:4px 0 0 0; font-size:0.72rem; color:#689f38;">Abonos recibidos de clientes</p>
                </div>
                @endif

                {{-- Dinero gastado (solo si aplica al tipo de reporte) --}}
                @if($mostrarGastado)
                <div style="background:#fbe9e7; border-radius:8px; padding:1rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                        <i data-lucide="trending-down" style="width:15px; height:15px; color:#c62828; flex-shrink:0;"></i>
                        <span style="font-size:0.75rem; font-weight:700; color:#b71c1c; text-transform:uppercase; letter-spacing:0.4px;">Dinero Gastado</span>
                    </div>
                    <span style="font-size:1.4rem; font-weight:800; color:#c62828;">
                        ${{ number_format($totalesPanel['gastado'], 0, ',', '.') }}
                    </span>
                    <p style="margin:4px 0 0 0; font-size:0.72rem; color:#e53935;">Materiales y mantenimientos</p>
                </div>
                @endif

                <div style="height:1px; background:#e9ecef;"></div>

                {{-- Balance --}}
                <div style="background:{{ $totalesPanel['balance'] >= 0 ? '#e8f5e9' : '#fff3e0' }}; border-radius:8px; padding:1rem; border:2px solid {{ $totalesPanel['balance'] >= 0 ? '#a5d6a7' : '#ffcc80' }};">
                    <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                        <i data-lucide="{{ $totalesPanel['balance'] >= 0 ? 'circle-check' : 'circle-alert' }}"
                           style="width:15px; height:15px; color:{{ $totalesPanel['balance'] >= 0 ? '#2e7d32' : '#e65100' }}; flex-shrink:0;"></i>
                        <span style="font-size:0.75rem; font-weight:700; color:{{ $totalesPanel['balance'] >= 0 ? '#388e3c' : '#bf360c' }}; text-transform:uppercase; letter-spacing:0.4px;">Total</span>
                    </div>
                    <span style="font-size:1.5rem; font-weight:800; color:{{ $totalesPanel['balance'] >= 0 ? '#1b5e20' : '#bf360c' }};">
                        {{ $totalesPanel['balance'] >= 0 ? '+' : '' }}${{ number_format($totalesPanel['balance'], 0, ',', '.') }}
                    </span>
                    <p style="margin:4px 0 0 0; font-size:0.72rem; color:{{ $totalesPanel['balance'] >= 0 ? '#388e3c' : '#e64a19' }};">
                        {{ $totalesPanel['balance'] >= 0 ? 'Resultado positivo' : 'Resultado negativo' }}
                    </p>
                </div>

            </div>
        </div>
        @endif

    </div>

@elseif(isset($resultados))
    <div style="margin-top:2rem; background:#fff; padding:2rem; border-radius:12px; text-align:center; color:#757575; border:1px solid #e9ecef;">
        <i data-lucide="folder-open" style="width:40px; height:40px; color:#bcaaa4; margin-bottom:0.5rem; display:block; margin-left:auto; margin-right:auto;"></i>
        <p>No se encontraron registros para los filtros e intervalos seleccionados.</p>
    </div>
@endif

</div>
@endsection