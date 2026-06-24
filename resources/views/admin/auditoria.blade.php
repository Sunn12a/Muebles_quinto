@extends('layouts.admin')

@section('title', 'Bitácora de Auditoría - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/auditoria.css') }}">
@endsection

@section('content')
<div class="auditoria-container">
    <div class="auditoria-header">
        <h1>Bitácora de Auditoría</h1>
        <p>Registro inmutable de actividades del sistema</p>
    </div>

    <div class="auditoria-cards-grid">
        <div class="auditoria-card">
            <div class="card-icon-box icon-blue">
                <i data-lucide="history"></i>
            </div>
            <div class="card-info">
                <span class="card-title">Eventos Hoy</span>
                <span class="card-value value-blue">{{ $totalHoy }}</span>
            </div>
        </div>

        <div class="auditoria-card">
            <div class="card-icon-box icon-green">
                <i data-lucide="user-plus"></i>
            </div>
            <div class="card-info">
                <span class="card-title">INSERT</span>
                <span class="card-value value-green">{{ $insertsHoy }}</span>
            </div>
        </div>

        <div class="auditoria-card">
            <div class="card-icon-box icon-purple">
                <i data-lucide="save-plus"></i>
            </div>
            <div class="card-info">
                <span class="card-title">UPDATE</span>
                <span class="card-value value-purple">{{ $updatesHoy }}</span>
            </div>
        </div>

        <div class="auditoria-card">
            <div class="card-icon-box icon-red">
                <i data-lucide="trash-2"></i>
            </div>
            <div class="card-info">
                <span class="card-title">DELETE</span>
                <span class="card-value value-red">{{ $deletesHoy }}</span>
            </div>
        </div>
    </div>

    <div class="auditoria-table-container">
        
        <div class="table-actions-bar" style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
            <div style="position: relative; flex: 1; max-width: 400px;">
                <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                <input type="text" id="tableSearch" placeholder="Buscar por usuario o tipo de acción..." 
                       style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;">
            </div>
            <form action="{{ route('admin.auditoria') }}" method="GET" style="display: flex; align-items: center;">
                <select name="tabla" class="filter-select" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background-color: white;">
                    <option value="">Todas las tablas</option>
                    <option value="clientes" {{ $tablaFiltro == 'clientes' ? 'selected' : '' }}>clientes</option>
                    <option value="herramientas_maquinaria" {{ $tablaFiltro == 'herramientas_maquinaria' ? 'selected' : '' }}>herramientas_maquinaria</option>
                    <option value="mantenimientos_preventivos" {{ $tablaFiltro == 'mantenimientos_preventivos' ? 'selected' : '' }}>mantenimientos_preventivos</option>
                    <option value="materias_primas" {{ $tablaFiltro == 'materias_primas' ? 'selected' : '' }}>materias_primas</option>
                    <option value="ordenes_produccion" {{ $tablaFiltro == 'ordenes_produccion' ? 'selected' : '' }}>ordenes_produccion</option>
                    <option value="proveedores" {{ $tablaFiltro == 'proveedores' ? 'selected' : '' }}>proveedores</option>
                    <option value="transacciones_abonos" {{ $tablaFiltro == 'transacciones_abonos' ? 'selected' : '' }}>transacciones_abonos</option>
                    <option value="usuarios" {{ $tablaFiltro == 'usuarios' ? 'selected' : '' }}>usuarios</option>
                </select>
            </form>
        </div>

        <div class="responsive-table-wrapper">
            <table class="auditoria-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Usuario</th>
                        <th>Tipo Acción</th>
                        <th>Tabla Afectada</th>
                        <th>Acción Realizada</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $reg)
                        <tr class="auditoria-row">
                            <td class="text-muted">{{ $reg->fecha }}</td>
                            <td class="text-muted">{{ $reg->hora }}</td>
                            <td class="font-medium search-usuario">{{ $reg->nombre_usuario }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($reg->tipo_accion) }} search-tipo-accion" style="display: inline-block;">
                                    {{ $reg->tipo_accion }}
                                </span>
                            </td>
                            <td><span class="table-code-tag">{{ $reg->tabla_afectada }}</span></td>
                            <td class="text-description">{{ $reg->accion_realizada }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #718096; padding: 32px;">
                                <i data-lucide="info" style="vertical-align: middle; margin-right: 6px; width: 18px; height: 18px;"></i>
                                No se encontraron registros coincidentes en la bitácora de auditoría.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

@php
    $paginator = $registros->appends(request()->query());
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
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('tableSearch');
        const rows = document.querySelectorAll('.auditoria-row');

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            rows.forEach(row => {
                const usuario = row.querySelector('.search-usuario').textContent.toLowerCase();
                const tipoAccion = row.querySelector('.search-tipo-accion').textContent.toLowerCase();
                if (usuario.includes(query) || tipoAccion.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
@endsection