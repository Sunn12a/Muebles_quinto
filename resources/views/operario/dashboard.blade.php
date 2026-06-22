@extends('layouts.operario')

@section('title', 'Dashboard Operario - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/operario_dashboard.css') }}">
@endsection

@section('content')
<div class="operario-container">
    
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-info">
                <span class="metric-title">Órdenes en Espera</span>
                <span class="metric-value">{{ $ordenesEnEspera }}</span>
            </div>
            <div class="metric-icon icon-espera">
                <i data-lucide="clock"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-info">
                <span class="metric-title">En Fabricación</span>
                <span class="metric-value">{{ $ordenesEnFabricacion }}</span>
            </div>
            <div class="metric-icon icon-fabricacion">
                <i data-lucide="hammer"></i>
            </div>
        </div>

    </div>

    <div class="dashboard-main-content">
        
        <div class="panel-card table-panel">
            <h2 class="panel-title">Órdenes a realizar</h2>
            <div class="table-responsive">
                <table class="operario-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Especificaciones del Mueble</th>
                            <th>Fecha de Entrega</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ordenesARealizar as $orden)
                            <tr>
                                <td>{{ $orden->id_orden }}</td>
                                <td title="{{ $orden->especificaciones_mueble }}">{{ $orden->especificaciones_mueble }}</td>
                                <td>{{ \Carbon\Carbon::parse($orden->fecha_entrega)->format('d M, Y') }}</td>
                                <td>
                                    <span class="badge badge-{{ Str::slug($orden->estado_pedido) }}">
                                        {{ $orden->estado_pedido }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-row">No hay órdenes pendientes asignadas para fabricación.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-container">
                <div class="pagination-info">
                    Mostrando del <strong>{{ $ordenesARealizar->firstItem() ?? 0 }}</strong> 
                    al <strong>{{ $ordenesARealizar->lastItem() ?? 0 }}</strong> 
                    de <strong>{{ $ordenesARealizar->total() }}</strong> entradas registradas
                </div>

                @if ($ordenesARealizar->hasPages())
                    <ul class="custom-pagination">
                        {{-- Botón Anterior --}}
                        @if ($ordenesARealizar->onFirstPage())
                            <li class="disabled"><span>Anterior</span></li>
                        @else
                            <li><a href="{{ $ordenesARealizar->previousPageUrl() }}" rel="prev">Anterior</a></li>
                        @endif

                        {{-- Números de Página --}}
                        @foreach ($ordenesARealizar->getUrlRange(1, $ordenesARealizar->lastPage()) as $page => $url)
                            @if ($page == $ordenesARealizar->currentPage())
                                <li class="active"><span>{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        {{-- Botón Siguiente --}}
                        @if ($ordenesARealizar->hasMorePages())
                            <li><a href="{{ $ordenesARealizar->nextPageUrl() }}" rel="next">Siguiente</a></li>
                        @else
                            <li class="disabled"><span>Siguiente</span></li>
                        @endif
                    </ul>
                @endif
            </div>

        </div>

        <div class="side-panels">
            
            <div class="panel-card alerts-panel">
                <h3 class="panel-subtitle">Alertas Rápidas</h3>
                <div class="alerts-list">
                    @forelse($alertasProximas as $alerta)
                        <div class="alert-item">
                            <div class="alert-icon">
                                <i data-lucide="triangle-alert"></i>
                            </div>
                            <div class="alert-text">
                                {{ $alerta->mensaje_alerta }}
                            </div>
                        </div>
                    @empty
                        <p class="empty-alerts">No hay órdenes próximas a vencer (3 días límite).</p>
                    @endif
                </div>
            </div>

            <div class="panel-card chart-panel">
                <h3 class="panel-subtitle">Distribución de Órdenes</h3>
                <div class="chart-wrapper">
                    @php
                        $totalActivas = $ordenesEnEspera + $ordenesEnFabricacion;
                        $porcentajeEspera = $totalActivas > 0 ? ($ordenesEnEspera / $totalActivas) * 100 : 50;
                    @endphp
                    
                    @if($totalActivas > 0)
                        <div class="donut-chart" style="background: conic-gradient(#8B5E3C 0% {{ $porcentajeEspera }}%, #F5E6D3 {{ $porcentajeEspera }}% 100%);">
                            <div class="donut-hole">
                                <span class="donut-total">{{ $totalActivas }}</span>
                                <span class="donut-sub">Activas</span>
                            </div>
                        </div>
                        <div class="chart-legends">
                            <div class="legend-item">
                                <span class="legend-color color-espera"></span>
                                <span class="legend-text">En Espera ({{ $ordenesEnEspera }})</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color color-fab"></span>
                                <span class="legend-text">En Fabricación ({{ $ordenesEnFabricacion }})</span>
                            </div>
                        </div>
                    @else
                        <p class="empty-alerts">Sin órdenes activas para graficar.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>
@endsection