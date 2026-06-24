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
                                <td>{{ $material->nombre_material }}</td>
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

        {{-- PAGINACIÓN (mismo patrón que EntradaController) --}}
        @php $paginator = $materialesBajoStock; @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginator->firstItem() ?? 0 }}</b> al <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> alertas registradas
            </div>
            @if ($paginator->hasPages())
                <ul class="custom-pagination-list">
                    @if ($paginator->onFirstPage())
                        <li class="pagination-node disabled"><span>Anterior</span></li>
                    @else
                        <li class="pagination-node"><a href="{{ $paginator->appends(request()->query())->previousPageUrl() }}">Anterior</a></li>
                    @endif

                    @foreach ($paginator->appends(request()->query())->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-node active"><span>{{ $page }}</span></li>
                        @else
                            <li class="pagination-node"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <li class="pagination-node"><a href="{{ $paginator->appends(request()->query())->nextPageUrl() }}">Siguiente</a></li>
                    @else
                        <li class="pagination-node disabled"><span>Siguiente</span></li>
                    @endif
                </ul>
            @endif
        </div>

    </div>

</div>
@endsection