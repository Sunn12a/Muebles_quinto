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
                <i data-lucide="file-text"></i>
            </div>
            <div class="card-info">
                <span class="card-title">UPDATE</span>
                <span class="card-value value-purple">{{ $updatesHoy }}</span>
            </div>
        </div>

        <div class="auditoria-card">
            <div class="card-icon-box icon-red">
                <i data-lucide="settings"></i>
            </div>
            <div class="card-info">
                <span class="card-title">DELETE</span>
                <span class="card-value value-red">{{ $deletesHoy }}</span>
            </div>
        </div>
    </div>

    <div class="auditoria-table-container">
        
        <form action="{{ route('admin.auditoria') }}" method="GET" class="table-actions-bar">
            <div class="search-box-wrapper">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por usuario o acción..." class="search-input" onchange="this.form.submit()">
            </div>
            <div class="filter-dropdown-wrapper">
                <select name="tabla" class="filter-select" onchange="this.form.submit()">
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
            </div>
        </form>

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
                        <tr>
                            <td class="text-muted">{{ $reg->fecha }}</td>
                            <td class="text-muted">{{ $reg->hora }}</td>
                            <td class="font-medium">{{ $reg->nombre_usuario }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($reg->tipo_accion) }}">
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

<div class="auditoria-pagination">
    {{ $registros->links('pagination::bootstrap-4') }}
</div>
    </div>
</div>
@endsection