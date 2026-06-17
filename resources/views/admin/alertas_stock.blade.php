@extends('layouts.admin')

@section('title', 'Alertas de Stock - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/alertas_stock.css') }}">
@endsection

@section('content')
<div class="stock-alerts-container">
    
    <div class="page-header">
        <h1 class="page-title">Alertas de Stock Mínimo</h1>
        <p class="page-subtitle">Materiales con stock igual o inferior al mínimo establecido</p>
    </div>

    <div class="kpi-cards-grid">
        <div class="stat-card">
            <div class="card-icon-box box-danger">
                <i data-lucide="triangle-alert"></i>
            </div>
            <div class="card-info-box">
                <span class="card-label">Total Alertas</span>
                <span class="card-val">{{ $totalAlertas ?? 0 }}</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="card-icon-box box-danger">
                <i data-lucide="package"></i>
            </div>
            <div class="card-info-box">
                <span class="card-label">En Stock Cero</span>
                <span class="card-val red">{{ $enStockCero ?? 0 }}</span>
            </div>
        </div>
    </div>

    <div class="alerts-table-card">
        <div class="table-card-header">
            <i data-lucide="triangle-alert" class="header-icon"></i>
            <h2>Materiales Bajo Stock Mínimo</h2>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Unidad de Medida</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Diferencia</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($materialesBajoStock) && $materialesBajoStock->count() > 0)
                        @foreach($materialesBajoStock as $material)
                            @php
                                $diferencia = $material->stock_actual - $material->stock_minimo;
                            @endphp
                            <tr>
                                <td><strong>{{ $material->nombre_material }}</strong></td>
                                <td>{{ $material->unidad_medida }}</td>
                                <td class="text-danger font-semibold">{{ number_format($material->stock_actual, 0) }}</td>
                                <td>{{ number_format($material->stock_minimo, 0) }}</td>
                                <td class="text-danger font-semibold">{{ number_format($diferencia, 0) }}</td>
                                <td>
                                    <span class="badge-status-danger">Bajo mínimo</span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="table-empty-text">
                                No se encontraron materiales por debajo del stock mínimo.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection