@extends('layouts.operario')

@section('title', 'Dashboard Operario - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/operario_dashboard.css') }}">
@endsection

@section('content')

@if(session('error'))
    <div class="custom-alert-error" id="errorAlert">
        <div class="alert-icon">
            <i data-lucide="circle-x"></i>
        </div>
        <div class="alert-message">
            {{ session('error') }}
        </div>
        <button type="button" class="alert-close" onclick="document.getElementById('errorAlert').remove()">
            <i data-lucide="x"></i>
        </button>
    </div>
    <script>
            setTimeout(() => {
                const alertElement = document.getElementById('errorAlert');
                if(alertElement) {
                    alertElement.style.transition = "opacity 0.6s ease";
                    alertElement.style.opacity = "0";
                    setTimeout(() => alertElement.remove(), 600);
                }
            }, 5000);
    </script>
@endif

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
            <h2 class="panel-title">Órdenes a realizar <span style="font-size: 13px; font-weight: 400; color: #9ca3af;">(5 más próximas)</span></h2>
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
                                <td title="{{ $orden->especificaciones_mueble }}">
                                    {{ Str::limit($orden->especificaciones_mueble, 50, '...') }}
                                </td>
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
                    @endforelse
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