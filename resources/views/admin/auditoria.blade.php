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
            <form method="GET" action="{{ route('admin.auditoria') }}" style="display: flex; align-items: center; gap: 12px; flex: 1;">
                <div style="position: relative; flex: 1; max-width: 400px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" name="buscar"
                        placeholder="Buscar por usuario..."
                        style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                        value="{{ $buscar ?? '' }}">
                </div>
                @if($buscar || $tablaFiltro || $tipoAccionFiltro)
                    <a href="{{ route('admin.auditoria') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </form>
        </div>

        <div class="responsive-table-wrapper">
            <table class="auditoria-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Usuario</th>
                        <th class="filterable-th" onclick="toggleFilterMenu('dropdownTipoAccion', event)">
                        <div class="header-filter-trigger">
                            <span>Tipo Acción</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ $tipoAccionFiltro ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownTipoAccion" class="filter-dropdown-container">
                            @php $baseAud = request()->except(['tipo_accion', 'page']); @endphp
                            <a href="{{ route('admin.auditoria') . '?' . http_build_query(array_merge($baseAud, ['page' => 1])) }}"
                            class="filter-dropdown-item {{ !$tipoAccionFiltro ? 'selected' : '' }}">Todas las acciones</a>
                            @foreach(['INSERT' => '🟢 INSERT', 'UPDATE' => '🟡 UPDATE', 'DELETE' => '🔴 DELETE', 'LOGIN' => '🔵 LOGIN', 'LOGOUT' => '⚪ LOGOUT'] as $val => $label)
                                @php $p = array_merge($baseAud, ['tipo_accion' => $val, 'page' => 1]); @endphp
                                <a href="{{ route('admin.auditoria') . '?' . http_build_query($p) }}"
                                class="filter-dropdown-item {{ $tipoAccionFiltro === $val ? 'selected' : '' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                    </th>
                    <th class="filterable-th" onclick="toggleFilterMenu('dropdownTabla', event)">
                        <div class="header-filter-trigger">
                            <span>Tabla Afectada</span>
                            <i data-lucide="filter" class="filter-icon-indicator {{ $tablaFiltro ? 'active-filter' : '' }}"></i>
                        </div>
                        <div id="dropdownTabla" class="filter-dropdown-container">
                            @php $baseTabla = request()->except(['tabla', 'page']); @endphp
                            <a href="{{ route('admin.auditoria') . '?' . http_build_query(array_merge($baseTabla, ['page' => 1])) }}"
                            class="filter-dropdown-item {{ !$tablaFiltro ? 'selected' : '' }}">Todas las tablas</a>
                            @foreach(['clientes', 'herramientas_maquinaria', 'mantenimientos_preventivos', 'materias_primas', 'ordenes_produccion', 'proveedores', 'transacciones_abonos', 'usuarios'] as $t)
                                @php $pt = array_merge($baseTabla, ['tabla' => $t, 'page' => 1]); @endphp
                                <a href="{{ route('admin.auditoria') . '?' . http_build_query($pt) }}"
                                class="filter-dropdown-item {{ $tablaFiltro === $t ? 'selected' : '' }}">{{ $t }}</a>
                            @endforeach
                        </div>
                    </th>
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
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });

    function toggleFilterMenu(id, event) {
        if (event) event.stopPropagation();
        document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
            if (menu.id !== id) menu.classList.remove('show');
        });
        const menu = document.getElementById(id);
        if (menu) menu.classList.toggle('show');
    }

    document.addEventListener('click', function() {
        document.querySelectorAll('.filter-dropdown-container').forEach(menu => menu.classList.remove('show'));
    });

    document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
        menu.addEventListener('click', function(e) { e.stopPropagation(); });
    });
</script>
@endsection