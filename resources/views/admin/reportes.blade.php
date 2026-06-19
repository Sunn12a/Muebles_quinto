@extends('layouts.admin') {{-- O la ruta correcta donde tengas tu admin.blade.php --}}

@section('title', 'Reportes Administrativos - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}">
@endsection

@section('content')
<div class="reportes-container">
    
    <div class="reportes-header">
        <h1>Reportes Administrativos</h1>
        <p>Análisis de rendimiento, estadísticas financieras y control de producción</p>
    </div>

    <div class="kpis-grid">
        <div class="kpi-card income">
            <div class="kpi-icon-box">
                <i data-lucide="dollar-sign"></i>
            </div>
            <div class="kpi-data">
                <span class="kpi-title">INGRESOS DEL MES</span>
                <span class="kpi-value">${{ number_format($ingresosMes ?? 0, 2) }}</span>
                <span class="kpi-sub">Total de abonos recaudados</span>
            </div>
        </div>

        <div class="kpi-card production">
            <div class="kpi-icon-box">
                <i data-lucide="hammer"></i>
            </div>
            <div class="kpi-data">
                <span class="kpi-title">PRODUCCIÓN ACTIVA</span>
                <span class="kpi-value">{{ $produccionesActivas ?? 0 }} Órdenes</span>
                <span class="kpi-sub">En espera y fabricación</span>
            </div>
        </div>

        <div class="kpi-card expenses">
            <div class="kpi-icon-box">
                <i data-lucide="trending-down"></i>
            </div>
            <div class="kpi-data">
                <span class="kpi-title">GASTOS TOTALES DEL MES</span>
                <span class="kpi-value">${{ number_format($gastosMes ?? 0, 2) }}</span>
                <span class="kpi-sub">Materia prima y mantenimientos</span>
            </div>
        </div>
    </div>

    <div class="filters-section-card">
        <h2>Reportes y Consultas</h2>
        
        <form action="{{ route('admin.reportes.generar') }}" method="GET" class="reportes-filter-form">
            <div class="form-group-grid">
                
                <div class="form-field">
                    <label for="tipo_reporte">Tipo de Reporte</label>
                    <select name="tipo_reporte" id="tipo_reporte" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="ventas_cliente">Ventas por Cliente</option>
                        <option value="consumo_materiales">Consumo de Materiales</option>
                        <option value="desempenio_equipos">Desempeño de Equipos (Maquinaria)</option>
                        <option value="estado_pagos">Estado de Pagos (Finanzas)</option>
                        <option value="ordenes_completadas">Órdenes Completadas</option>
                        <option value="gastos_globales">Gastos Globales (Materia Prima + Reparaciones)</option>
                        <option value="ganancias_globales">Ganancias Globales (Historial de Abonos)</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="fecha_inicio">Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio">
                </div>

                <div class="form-field">
                    <label for="fecha_fin">Fecha Fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin">
                </div>

                <div class="form-field btn-submit-field">
                    <button type="submit" class="btn-generar-reporte">
                        Generar Reporte
                    </button>
                </div>

            </div>
        </form>
    </div>

@if(isset($resultados) && $resultados->count() > 0)
    <div class="report-results-card" style="margin-top: 2rem; background: #fff; padding: 1.5rem; border-radius: 12px; border: 1px solid #e9ecef; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
        <h3 style="color: #3e2723; margin-bottom: 1.25rem; font-weight: 600;">
            Resultados de la Consulta: {{ ucwords(str_replace('_', ' ', $tipo)) }}
        </h3>
        
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background-color: #efebe9; color: #5d4037;">
                    @if($tipo == 'ventas_cliente')
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Cliente</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Total Órdenes</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Total Facturado</th>
                    @elseif($tipo == 'consumo_materiales')
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Material / Insumo</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Unidad de Medida</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Total Consumido</th>
                    @elseif($tipo == 'desempenio_equipos')
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Equipo / Máquina</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Código Interno</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Cant. Mantenimientos</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Total Invertido</th>
                    @elseif($tipo == 'estado_pagos')
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">N° Orden</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Cliente</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Cotizado</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Total Abonado</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Saldo Restante</th>
                    @elseif($tipo == 'ordenes_completadas' || $tipo == 'ganancias_globales')
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Fecha</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Cliente</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Detalles</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Monto</th>
                    @elseif($tipo == 'gastos_globales')
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Fecha</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Concepto</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Detalle</th>
                        <th style="padding: 12px; border-bottom: 2px solid #d7ccc8;">Total</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($resultados as $row)
                    <tr style="border-bottom: 1px solid #e0e0e0; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#fafafa'" onmouseout="this.style.backgroundColor='transparent'">
                        @if($tipo == 'ventas_cliente')
                            <td style="padding: 12px;">{{ $row->identificador }}</td>
                            <td style="padding: 12px;">{{ $row->cantidad_ordenes }}</td>
                            <td style="padding: 12px; font-weight: bold; color: #2e7d32;">${{ number_format($row->total, 2) }}</td>
                        @elseif($tipo == 'consumo_materiales')
                            <td style="padding: 12px;">{{ $row->identificador }}</td>
                            <td style="padding: 12px;">{{ $row->unidad }}</td>
                            <td style="padding: 12px; font-weight: bold; color: #5d4037;">{{ number_format($row->total_cantidad, 2) }}</td>
                        @elseif($tipo == 'desempenio_equipos')
                            <td style="padding: 12px;">{{ $row->identificador }}</td>
                            <td style="padding: 12px;"><code>{{ $row->codigo }}</code></td>
                            <td style="padding: 12px;">{{ $row->total_mantenimientos }}</td>
                            <td style="padding: 12px; font-weight: bold; color: #c62828;">${{ number_format($row->total, 2) }}</td>
                        @elseif($tipo == 'estado_pagos')
                            <td style="padding: 12px;">#{{ $row->identificador }}</td>
                            <td style="padding: 12px;">{{ $row->cliente }}</td>
                            <td style="padding: 12px;">${{ number_format($row->total_cotizado, 2) }}</td>
                            <td style="padding: 12px; color: #2e7d32;">${{ number_format($row->total_abonado, 2) }}</td>
                            <td style="padding: 12px; font-weight: bold; color: {{ $row->saldo_pendiente > 0 ? '#e65100' : '#2e7d32' }}">
                                ${{ number_format($row->saldo_pendiente, 2) }}
                            </td>
                        @elseif($tipo == 'ordenes_completadas')
                            <td style="padding: 12px;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                            <td style="padding: 12px;">{{ $row->cliente }}</td>
                            <td style="padding: 12px;">{{ $row->detalle }}</td>
                            <td style="padding: 12px; font-weight: bold; color: #2e7d32;">${{ number_format($row->total, 2) }}</td>
                        @elseif($tipo == 'ganancias_globales')
                            <td style="padding: 12px;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                            <td style="padding: 12px;">{{ $row->cliente }}</td>
                            <td style="padding: 12px;">{{ $row->detalle_orden }}</td>
                            <td style="padding: 12px; font-weight: bold; color: #2e7d32;">${{ number_format($row->total, 2) }}</td>
                        @elseif($tipo == 'gastos_globales')
                            <td style="padding: 12px;">{{ \Carbon\Carbon::parse($row->fecha)->format('d/m/Y') }}</td>
                            <td style="padding: 12px;">
                                <span style="background: {{ $row->concepto == 'Materia Prima' ? '#fbe9e7' : '#efebe9' }}; color: {{ $row->concepto == 'Materia Prima' ? '#c62828' : '#5d4037' }}; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">
                                    {{ $row->concepto }}
                                </span>
                            </td>
                            <td style="padding: 12px;">{{ $row->detalle }}</td>
                            <td style="padding: 12px; font-weight: bold; color: #c62828;">${{ number_format($row->total, 2) }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@elseif(isset($resultados))
    <div class="report-results-card" style="margin-top: 2rem; background: #fff; padding: 2rem; border-radius: 12px; text-align: center; color: #757575; border: 1px solid #e9ecef;">
        <i data-lucide="folder-open" style="width: 40px; height: 40px; color: #bcaaa4; margin-bottom: 0.5rem;"></i>
        <p>No se encontraron registros para los filtros e intervalos seleccionados.</p>
    </div>
@endif

</div>
@endsection