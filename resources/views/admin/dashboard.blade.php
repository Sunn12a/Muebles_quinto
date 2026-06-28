@extends('layouts.admin')

@section('title', 'Muebles Quinto - Dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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

<div class="dashboard-wrapper">
    <div class="view-header-row">
        <div class="view-title">
            <h1>Dashboard</h1>
            <p>Resumen general del sistema de gestión</p>
        </div>
    </div>

    <section class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-content">
                <span class="kpi-title">Inventario Total</span>
                <h2 class="kpi-value">{{ number_format($inventarioTotal ?? 0) }}</h2>
                <span class="kpi-trend trend-up">
                    <i data-lucide="trending-up"></i> Actualizado
                </span>
            </div>
            <div class="kpi-icon-box icon-beige">
                <i data-lucide="package"></i>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-content">
                <span class="kpi-title">Pedidos Activos</span>
                <h2 class="kpi-value">{{ $pedidosActivos ?? 0 }}</h2>
                <span class="kpi-trend trend-up">
                    <i data-lucide="wrench"></i> En taller
                </span>
            </div>
            <div class="kpi-icon-box icon-blue">
                <i data-lucide="clipboard-list"></i>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-content">
                <span class="kpi-title">Alertas de Stock</span>
                <h2 class="kpi-value">{{ $alertasStock ?? 0 }}</h2>
                <span class="kpi-trend {{ ($alertasStock ?? 0) > 0 ? 'trend-down' : 'trend-up' }}">
                    <i data-lucide="{{ ($alertasStock ?? 0) > 0 ? 'alert-triangle' : 'check-circle' }}"></i> 
                    {{ ($alertasStock ?? 0) > 0 ? 'Bajo el mínimo' : 'Todo correcto' }}
                </span>
            </div>
            <div class="kpi-icon-box icon-red">
                <i data-lucide="alert-triangle"></i>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-content">
                <span class="kpi-title">Abonos del Mes</span>
                <h2 class="kpi-value">${{ number_format($abonadoMes ?? 0, 0, ',', '.') }}</h2>
                <span class="kpi-trend trend-up">
                    <i data-lucide="trending-up"></i> Recaudado
                </span>
            </div>
            <div class="kpi-icon-box icon-green">
                <i data-lucide="dollar-sign"></i>
            </div>
        </div>
    </section>

    <section class="charts-grid">
        <div class="chart-card">
            <h3>Órdenes Creadas vs. Terminadas (6 meses)</h3>
            <div class="bar-chart-placeholder">
                <div class="chart-axis-y">
                    <span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0%</span>
                </div>
                <div class="bars-container">
                    @forelse($historicoOrdenes ?? [] as $reg)
                        @php
                            $maximo = max($reg->creadas, $reg->terminadas, 1);
                            $alturaCreadas = ($reg->creadas / $maximo) * 100;
                            $alturaTerminadas = ($reg->terminadas / $maximo) * 100;
                        @endphp
                        <div class="bar-group">
                            <div class="bars-pair">
                                <div class="bar bar-creada" style="height: {{ $alturaCreadas }}%;" title="Creadas: {{ $reg->creadas }}"></div>
                                <div class="bar bar-terminada" style="height: {{ $alturaTerminadas }}%;" title="Terminadas: {{ $reg->terminadas }}"></div>
                            </div>
                            <span>{{ ucfirst($reg->mes) }}</span>
                        </div>
                    @empty
                        <div class="empty-chart-msg">Sin datos históricos suficientes</div>
                    @endforelse
                </div>
            </div>
            <div class="chart-legends">
                <span class="legend"><span class="bullet bullet-creadas"></span> Creadas</span>
                <span class="legend"><span class="bullet bullet-terminadas"></span> Terminadas</span>
            </div>
        </div>

        <div class="chart-card">
            <h3>Estado de Pedidos</h3>
            <div class="pie-chart-placeholder">
                @php
                    $tTerminadas = $ordenesTerminadas ?? 0;
                    $tEspera = $ordenesEnEspera ?? 0;
                    $tFabricacion = $ordenesEnFabricacion ?? 0;
                    $totalPedidos = $tTerminadas + $tEspera + $tFabricacion;
                    
                    if ($totalPedidos > 0) {
                        $porcTerminado = round(($tTerminadas / $totalPedidos) * 100);
                        $porcEspera = round(($tEspera / $totalPedidos) * 100);
                        $arcoVerde = $porcTerminado;
                        $arcoNaranja = $arcoVerde + $porcEspera;
                        $estiloBackground = "conic-gradient(#11b880 0% {$arcoVerde}%, #e67e22 {$arcoVerde}% {$arcoNaranja}%, #8B5E3C {$arcoNaranja}% 100%)";
                    } else {
                        $estiloBackground = "#e2e8f0";
                    }
                @endphp
                
                <div class="pie-circle" style="background: {{ $estiloBackground }};"></div>
                
                <div class="pie-labels">
                    <p class="text-green"><strong>Terminado:</strong> {{ $tTerminadas }}</p>
                    <p class="text-orange"><strong>En Espera:</strong> {{ $tEspera }}</p>
                    <p class="text-brown"><strong>En Fabricación:</strong> {{ $tFabricacion }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="secondary-kpi-flex">
        <div class="kpi-card-detailed border-blue">
            <div class="kpi-det-icon bg-blue">
                <i data-lucide="clock"></i>
            </div>
            <div class="kpi-det-text">
                <span class="kpi-det-title text-blue-dark">En Espera</span>
                <span class="kpi-det-value text-blue-dark">{{ $ordenesEnEspera ?? 0 }}</span>
            </div>
        </div>

        <div class="kpi-card-detailed border-orange">
            <div class="kpi-det-icon bg-orange">
                <i data-lucide="hammer"></i>
            </div>
            <div class="kpi-det-text">
                <span class="kpi-det-title text-orange-dark">En Fabricación</span>
                <span class="kpi-det-value text-orange-dark">{{ $ordenesEnFabricacion ?? 0 }}</span>
            </div>
        </div>

        <div class="kpi-card-detailed border-beige">
            <div class="kpi-det-icon bg-beige">
                <i data-lucide="check-circle"></i>
            </div>
            <div class="kpi-det-text">
                <span class="kpi-det-title">Órdenes Terminadas</span>
                <span class="kpi-det-value text-brown">{{ $ordenesTerminadas ?? 0 }}</span>
            </div>
        </div>
    </section>

    <section class="details-grid">
        <div class="detail-card">
            <h3 class="panel-title">Pedidos Recientes</h3>
            <div class="list-container">
                @forelse($pedidosRecientes ?? [] as $pedido)
                    <div class="list-item">
                        <div class="item-main-info">
                            <h4>Orden #{{ $pedido->id_orden }}</h4>
                            <p class="client-name">{{ $pedido->cliente->nombre_completo ?? 'Cliente no registrado' }}</p>
                            <p class="product-desc">{{ Str::limit($pedido->especificaciones_mueble, 55) }}</p>
                        </div>
                        <div class="item-side-info">
                            <span class="price-tag">${{ number_format($pedido->valor_total_cotizado, 0, ',', '.') }}</span>
                            
                            @if($pedido->estado_pedido == 'Terminado')
                                <span class="status-badge badge-green">Terminado</span>
                            @elseif($pedido->estado_pedido == 'En Fabricación')
                                <span class="status-badge badge-orange">En Fabricación</span>
                            @elseif($pedido->estado_pedido == 'Cancelado')
                                <span class="status-badge badge-red">Cancelado</span>
                            @else
                                <span class="status-badge badge-blue">En Espera</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="empty-list-text">No hay órdenes de producción registradas.</p>
                @endforelse
            </div>
        </div>

        <div class="detail-card">
            <h3 class="panel-title">Estado de Equipos</h3>
            <div class="list-container">
                @forelse($estadoEquipos ?? [] as $equipo)
                    <div class="list-item eq-item">
                        <div class="eq-main-info">
                            <span class="indicator 
                                {{ $equipo->estado_operativo == 'Disponible' ? 'ind-green' : ($equipo->estado_operativo == 'En Reparación' ? 'ind-yellow' : 'ind-red') }}">
                            </span>
                            <div>
                                <h4>{{ $equipo->nombre }}</h4>
                                <p class="eq-status">{{ $equipo->estado_operativo }}</p>
                            </div>
                        </div>
                        <div class="eq-side-info">
                            <span class="maint-title">Próximo Mantenimiento</span>
                            <span class="maint-days {{ in_array($equipo->dias_restantes, ['Hoy', 'Vencido']) ? 'data-urgent' : '' }}">
                                {{ $equipo->dias_restantes ?? 'Sin programar' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="empty-list-text">No hay herramientas o maquinaria registradas.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection