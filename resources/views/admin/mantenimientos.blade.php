@extends('layouts.admin')

@section('title', 'Mantenimientos Preventivos - Muebles Quinto')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/mantenimientos.css') }}">
@endsection

@section('content')

@php
        // Formatea un número quitando ceros decimales sobrantes (30.00 -> 30, 30.50 -> 30.5)
        $formatoDinamico = function ($valor) {
            return rtrim(rtrim(number_format((float) $valor, 2, '.', ','), '0'), '.');
        };

        // Escapa un texto para insertarlo de forma segura dentro de un string de
        // JavaScript dentro de un onclick (p. ej. onclick="fn('...')"). addslashes()
        // por sí solo NO escapa los saltos de línea reales, y un salto de línea sin
        // escapar dentro de comillas de JS rompe el script (Uncaught SyntaxError:
        // Invalid or unexpected token), lo que impedía abrir los modales de "Ver
        // Notas" y "Editar" cuando el texto tenía varias líneas.
        $escapeJs = function ($valor) {
            $valor = (string) $valor;
            $valor = addslashes($valor); // escapa comillas y backslashes existentes primero
            $valor = str_replace(["\r\n", "\r", "\n"], '\n', $valor); // luego, saltos de línea reales -> \n literal
            return $valor;
        };
    @endphp

<div class="mantenimientos-container">
    
    <div class="page-header">
        <div>
            <h2>Mantenimientos Preventivos</h2>
            <p class="subtext">Programación de mantenimientos de equipos</p>
        </div>
        <button type="button" class="btn-new-material" id="btnAbrirProgramar">
            <i data-lucide="plus"></i> Programar Mantenimiento
        </button>
    </div>

    <div class="summary-cards">
        <div class="card">
            <div class="card-icon-box box-orange">
                <i data-lucide="calendar"></i>
            </div>
            <div class="card-data">
                <span class="card-title">Total Programados</span>
                <span class="card-number">{{ $totalMantenimientos ?? 0 }}</span>
            </div>
        </div>
        <div class="card">
            <div class="card-icon-box box-yellow">
                <i data-lucide="clock"></i>
            </div>
            <div class="card-data">
                <span class="card-title">Próximos 7 Días</span>
                <span class="card-number">{{ $proximos7Dias ?? 0 }}</span>
            </div>
        </div>
    </div>

    @if(session('exito'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon"><i data-lucide="check-circle-2"></i></div>
            <div class="alert-message">{{ session('exito') }}</div>
            <button type="button" class="alert-close" onclick="document.getElementById('successAlert').remove()"><i data-lucide="x"></i></button>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('successAlert');
                if(el) { el.style.transition = "opacity 0.6s ease"; el.style.opacity = "0"; setTimeout(() => el.remove(), 600); }
            }, 5000);
        </script>
    @endif

    @if($errors->any())
        <div class="custom-alert-error" id="errorAlert">
            <div class="alert-icon"><i data-lucide="circle-x"></i></div>
            <div class="alert-message">
                @foreach ($errors->all() as $error)
                    {{ $error }}@if(!$loop->last)<br>@endif
                @endforeach
            </div>
            <button type="button" class="alert-close" onclick="document.getElementById('errorAlert').remove()"><i data-lucide="x"></i></button>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('errorAlert');
                if(el) { el.style.transition = "opacity 0.6s ease"; el.style.opacity = "0"; setTimeout(() => el.remove(), 600); }
            }, 5000);
        </script>
    @endif

    <div class="table-card-wrapper">
        <div class="table-card-header">
            <h2>Programación de Mantenimientos</h2>
            <form method="GET" action="{{ route('admin.mantenimientos.index') }}" style="display: flex; align-items: center; gap: 12px; margin-left: auto;">
                <div style="position: relative; width: 360px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" name="search" placeholder="Buscar por código interno o equipo" 
                           style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           value="{{ $buscar ?? request('search') ?? '' }}">
                </div>

                @if(request('search'))
                    <a href="{{ route('admin.mantenimientos.index') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Código Interno</th>
                        <th>Equipo</th>
                        <th>Fecha Programada</th>
                        <th>Fecha Finalización</th>
                        <th>Costo</th>
                        <th>Notas Técnicas</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($mantenimientos) && count($mantenimientos) > 0)
                        @foreach($mantenimientos as $mant)
                            <tr class="mantenimiento-row">
                                <td class="search-codigo">{{ $mant->codigo_interno }}</td>
                                <td class="search-equipo">{{ $mant->equipo_nombre }}</td>
                                <td>{{ $mant->fecha_programada }}</td>
                                <td>{{ $mant->fecha_finalizacion ?? 'Pendiente' }}</td>
                                <td>${{ $formatoDinamico($mant->costo) }}</td>
                                <td>
                                    <span class="search-notas" style="display:none;">{{ $mant->notas_tecnicas }}</span>
                                    <button class="btn-table-icon btn-note" 
                                            title="Ver Notas Técnicas"
                                            onclick="abrirModalNotas('{{ $escapeJs($mant->notas_tecnicas) }}')">
                                        <i data-lucide="file-text"></i>
                                    </button>
                                </td>
                                <td class="text-center">
                                    <div class="actions-wrapper">
                                        <button class="btn-table-icon btn-edit-row" 
                                                title="Editar Mantenimiento"
                                                onclick="abrirModalEditar('{{ $mant->id_mantenimiento }}', '{{ $mant->id_equipo }}', '{{ $mant->codigo_interno }} - {{ $mant->equipo_nombre }}', '{{ $mant->fecha_programada }}', '{{ $mant->fecha_finalizacion }}', '{{ $mant->costo }}', '{{ $escapeJs($mant->notas_tecnicas) }}')">
                                            <i data-lucide="edit-2"></i>
                                        </button>
                                        <button class="btn-table-icon btn-delete" 
                                                title="Eliminar Mantenimiento"
                                                onclick="abrirModalEliminar('{{ $mant->id_mantenimiento }}')">
                                            <i data-lucide="trash-2"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 24px; color: #6c757d;">
                                No hay mantenimientos preventivos programados actualmente.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @php
            $paginator = $mantenimientos->appends(request()->query());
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

<div class="modal-overlay" id="modalProgramar">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Programar Mantenimiento Preventivo</h3>
            <button class="btn-close-modal" onclick="cerrarModal('modalProgramar')">&times;</button>
        </div>
        <form action="{{ route('admin.mantenimientos.store') }}" method="POST" id="formProgramar">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="id_equipo">Equipo*</label>
                    <select name="id_equipo" id="id_equipo" required>
                        <option value="" disabled selected>Seleccionar equipo</option>
                        @if(isset($equipos))
                            @foreach($equipos as $equipo)
                                <option value="{{ $equipo->id_equipo }}">{{ $equipo->codigo_interno }} - {{ $equipo->nombre }}</option>
                            @endforeach
                        @endif
                    </select>
                    <small style="color:#6c757d; display:block; margin-top:4px;">
                        No aparecen equipos "En Reparación" ni equipos que ya tengan un mantenimiento pendiente de finalizar.
                    </small>
                </div>

                <div class="form-group">
                    <label for="fecha_programada">Fecha Programada*</label>
                    <input type="date" name="fecha_programada" id="fecha_programada" min="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label for="costo">Costo Estimado*</label>
                    <input type="number" name="costo" id="costo" placeholder="Ej: 120000" min="0" required>
                </div>

                <div class="form-group">
                    <label for="notas_tecnicas">Notas Técnicas</label>
                    <textarea name="notas_tecnicas" id="notas_tecnicas" rows="3" placeholder="Descripción de las tareas de mantenimiento a realizar..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="cerrarModal('modalProgramar')">Cancelar</button>
                <button type="submit" class="btn-guardar">Programar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalEliminar">
    <div class="modal-box modal-danger-box">
        <div class="modal-header">
            <h3>¿Confirmar Eliminación?</h3>
            <button class="btn-close-modal" onclick="cerrarModal('modalEliminar')">&times;</button>
        </div>
        <form action="#" method="POST" id="formEliminar">
            @csrf
            @method('DELETE')
            <div class="modal-body text-center">
                <div class="alert-icon-circle">
                    <i data-lucide="triangle-alert"></i>
                </div>
                <p>¿Estás seguro de que deseas eliminar este mantenimiento programado? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer justify-center">
                <button type="button" class="btn-cancelar" onclick="cerrarModal('modalEliminar')">Cancelar</button>
                <button type="submit" class="btn-danger">Confirmar Eliminar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalNotas">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Notas Técnicas del Registro</h3>
            <button class="btn-close-modal" onclick="cerrarModal('modalNotas')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label style="font-weight: 600; margin-bottom: 10px;">Detalles y especificaciones de las tareas:</label>
                <div id="textNotasTecnicas" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; padding: 14px; font-size: 14px; color: #495057; line-height: 1.5; white-space: pre-wrap; min-height: 100px;">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancelar" onclick="cerrarModal('modalNotas')">Cerrar Ventana</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalEditar">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Editar Mantenimiento Programado</h3>
            <button class="btn-close-modal" onclick="cerrarModal('modalEditar')">&times;</button>
        </div>
        <form action="#" method="POST" id="formEditar">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_id_equipo">Equipo*</label>
                    <select name="id_equipo" id="edit_id_equipo" required>
                        <option value="" disabled>Seleccionar equipo</option>
                        {{-- Se usa la lista completa de maquinaria (no la filtrada de "disponibles para
                             programar") para que el equipo actualmente asignado a este mantenimiento
                             siempre aparezca seleccionable, aunque esté "En Reparación" o tenga este
                             mismo mantenimiento como pendiente. El servidor valida igualmente si el
                             cambio de equipo es válido al guardar. --}}
                        @foreach($equiposEdicion as $equipo)
                            <option value="{{ $equipo->id_equipo }}">
                                {{ $equipo->codigo_interno }} - {{ $equipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit_fecha_programada">Fecha Programada*</label>
                    <input type="date" name="fecha_programada" id="edit_fecha_programada" min="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label for="edit_fecha_finalizacion">Fecha de Finalización</label>
                    <input type="date" name="fecha_finalizacion" id="edit_fecha_finalizacion">
                </div>

                <div class="form-group">
                    <label for="edit_costo">Costo*</label>
                    <input type="number" name="costo" id="edit_costo" min="0" required>
                </div>

                <div class="form-group">
                    <label for="edit_notas_tecnicas">Notas Técnicas</label>
                    <textarea name="notas_tecnicas" id="edit_notas_tecnicas" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="cerrarModal('modalEditar')">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        const btnAbrirProgramar = document.getElementById('btnAbrirProgramar');
        const modalProgramar = document.getElementById('modalProgramar');

        if(btnAbrirProgramar) {
            btnAbrirProgramar.addEventListener('click', function() {
                modalProgramar.classList.add('show');
            });
        }

        const overlays = document.querySelectorAll('.modal-overlay');
        overlays.forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if(e.target === this) {
                    cerrarModal(this.id);
                }
            });
        });

        // Búsqueda: ahora es server-side vía GET form (ver input en table-card-header).
    });

    function cerrarModal(idModal) {
        document.getElementById(idModal).classList.remove('show');
    }

    function abrirModalEliminar(id) {
        const formEliminar = document.getElementById('formEliminar');
        formEliminar.action = `/admin/mantenimientos/${id}`;
        document.getElementById('modalEliminar').classList.add('show');
    }

    function abrirModalNotas(textoNotas) {
        const contenedorNotas = document.getElementById('textNotasTecnicas');
        
        if (textoNotas && textoNotas.trim() !== '') {
            contenedorNotas.textContent = textoNotas;
            contenedorNotas.style.fontStyle = 'normal';
            contenedorNotas.style.color = '#495057';
        } else {
            contenedorNotas.textContent = 'Sin notas técnicas registradas para este mantenimiento.';
            contenedorNotas.style.fontStyle = 'italic';
            contenedorNotas.style.color = '#9ca3af';
        }
        
        document.getElementById('modalNotas').classList.add('show');
    }

    function abrirModalEditar(id, idEquipo, nombreEquipo, fechaProg, fechaFin, costo, notas) {
        document.getElementById('edit_id_equipo').value = idEquipo;
        document.getElementById('edit_fecha_programada').value = fechaProg;
        document.getElementById('edit_fecha_finalizacion').value = fechaFin ? fechaFin : '';
        document.getElementById('edit_costo').value = parseFloat(costo) || 0;
        document.getElementById('edit_notas_tecnicas').value = notas;
        
        const formEditar = document.getElementById('formEditar');
        formEditar.action = `/admin/mantenimientos/${id}`;
        
        document.getElementById('modalEditar').classList.add('show');
    }
</script>
@endsection