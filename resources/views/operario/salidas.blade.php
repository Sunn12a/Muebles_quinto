@extends('layouts.operario')

@section('title', 'Salidas de Inventario - Muebles Quinto')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/salidas.css') }}">

    @php
        $formatoDinamico = function ($valor) {
            return rtrim(rtrim(number_format((float) $valor, 2, '.', ','), '0'), '.');
        };
    @endphp

    {{-- ALERTAS FLOTANTES DE SISTEMA --}}
    @if(session('exito'))
        <div class="custom-alert-success" id="successAlert" style="margin-bottom: 20px;">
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


    @if(session('error'))
        <div class="custom-alert-error" id="errorAlert" style="margin-bottom: 20px;">
            <div class="alert-icon"><i data-lucide="circle-x"></i></div>
            <div class="alert-message">{{ session('error') }}</div>
            <button type="button" class="alert-close" onclick="document.getElementById('errorAlert').remove()"><i data-lucide="x"></i></button>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('errorAlert');
                if(el) { el.style.transition = "opacity 0.6s ease"; el.style.opacity = "0"; setTimeout(() => el.remove(), 600); }
            }, 5000);
        </script>
    @endif

    {{-- ENCABEZADO --}}
    <div class="view-header-row">
        <div class="view-title">
            <h1>Salidas de Inventario</h1>
            <p>Asignación y consumo de materias primas por orden de trabajo</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Nueva Salida
        </button>
    </div>

    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container">
        <div class="stat-card">
            <div class="card-icon-box hoy">
                <i data-lucide="calendar-days" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label">Salidas Hoy</span>
                <h3 class="card-value">{{ $salidasHoy ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="card-icon-box mes">
                <i data-lucide="calendar" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label">Salidas Este Mes</span>
                <h3 class="card-value">{{ $salidasEsteMes ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL HISTORIAL --}}
    <div class="table-card-container">
        <div class="table-card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <h2>Historial de Salidas</h2>
            <form method="GET" action="{{ route('operario.salidas.index') }}" style="display: flex; align-items: center; gap: 12px;">
                <div style="position: relative; width: 320px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" name="search"
                        placeholder="Buscar por material u orden"
                        style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                        value="{{ $buscar ?? request('search') ?? '' }}">
                </div>
                @if(request('search') || request('id_orden'))
                    <a href="{{ route('operario.salidas.index') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </form>
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 15%;">ID Consumo</th>
                    <th style="width: 30%;">Material / Insumo</th>
                    <th style="width: 15%;">Cantidad Salida</th>
                    <th style="width: 25%;">Vínculo de Operación</th>
                    <th style="width: 15%; text-align: center;">Notas Técnicas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salidas as $salida)
                    <tr>
                        <td>
                            <span class="badge-id">#{{ $salida->id_consumo }}</span>
                        </td>
                        <td class="text-material">{{ $salida->nombre_material }}</td>
                        <td class="text-cantidad">-{{ $formatoDinamico($salida->cantidad_descontada) }}</td>
                        <td class="vinculo-orden">
                            <span>Orden #{{ $salida->id_orden }}</span>
                            <small>Status: {{ $salida->estado_pedido ?? 'Activo' }}</small>
                        </td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-view-notes" 
                                    data-id="{{ $salida->id_orden }}"
                                    data-notes="{{ $salida->especificaciones_mueble }}"
                                    title="Ver Notas Técnicas">
                                <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="package-2" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No hay registros de salidas disponibles.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $paginator = $salidas->appends(request()->query());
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

    {{-- MODAL 1: REGISTRAR NUEVA SALIDA --}}
    <div class="modal-overlay" id="modalNuevaSalida">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Registrar Salida de Material</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('operario.salidas.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Seleccionar Insumo de Inventario*</label>
                        <select name="id_material" id="selectMaterial" required class="form-modal-control">
                            <option value="">-- Elegir material disponible --</option>
                            @foreach($materiasPrimas ?? [] as $material)
                                <option value="{{ $material->id_material }}"
                                        data-stock="{{ $material->stock_actual }}"
                                        data-nombre="{{ $material->nombre_material }}">
                                    {{ $material->nombre_material }} (Disponibles: {{ rtrim(rtrim(number_format((float) $material->stock_actual, 4, '.', ','), '0'), '.') }} {{ $material->unidad_medida ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Vincular a Orden de Producción Destino*</label>
                        <select name="id_orden" required class="form-modal-control">
                            <option value="">-- Elegir la orden de fabricación --</option>
                            @foreach($ordenesActivas ?? [] as $orden)
                                <option value="{{ $orden->id_orden }}">
                                    Orden #{{ $orden->id_orden }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label class="form-modal-label">Cantidad a Descontar*</label>
                        <input type="number" id="inputCantidad" name="cantidad_descontada" min="0.01" step="any" required placeholder="Ej: 3.50" class="form-modal-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="button" id="btnAbrirConfirmacionSalida" class="btn-submit-modal">Registrar Salida</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalConfirmarSalida">
        <div class="modal-container modal-confirm-box">
            <div class="modal-header">
                <h2>Confirmar Registro de Salida</h2>
                <button type="button" class="btnCloseModalGeneric" onclick="document.getElementById('modalConfirmarSalida').classList.remove('show')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body-confirm">
                <div class="alert-icon-circle-confirm">
                    <i data-lucide="check-circle-2"></i>
                </div>
                <p>Por favor revisa que los siguientes datos sean correctos antes de continuar:</p>
                <div class="resumen-confirm-box">
                    <p style="margin: 0 0 8px 0;"><strong>Material:</strong> <span id="confirmMaterial"></span></p>
                    <p style="margin: 0 0 8px 0;"><strong>Orden de destino:</strong> #<span id="confirmOrden"></span></p>
                    <p style="margin: 0;"><strong>Cantidad a descontar:</strong> <span id="confirmCantidad"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btnModificarDatosSalida" onclick="document.getElementById('modalConfirmarSalida').classList.remove('show'); document.getElementById('modalNuevaSalida').classList.add('show')">Modificar Datos</button>
                <button type="button" id="btnConfirmarEnvioSalida" class="btn-confirmar-exito">Confirmar Salida</button>
            </div>
        </div>
    </div>

    {{-- MODAL 2: VER ESPECIFICACIONES --}}
    <div class="modal-overlay" id="modalEspecificaciones">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2 id="modalTituloDinamico">Notas Técnicas del Registro</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <label class="form-modal-label" style="margin-bottom: 12px;">Detalles y especificaciones de las tareas:</label>
                <div id="modalContenidoDinamico" class="modal-body-gray-box">
                    Cargando información...
                </div>
            </div>
            <div class="modal-footer" style="background: white;">
                <button type="button" class="btnCancelModalGeneric">Cerrar Ventana</button>
            </div>
        </div>
    </div>

    {{-- CONFIGURACIÓN DE INTERACTIVIDAD DINÁMICA JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalNueva = document.getElementById('modalNuevaSalida');
            const modalNotas = document.getElementById('modalEspecificaciones');
            
            // Abrir Modal de creación
            document.getElementById('btnOpenModal').addEventListener('click', () => modalNueva.classList.add('show'));

            // Escuchar clicks para notas
            document.querySelectorAll('.btn-view-notes').forEach(btn => {
                btn.addEventListener('click', function() {
                    const idOrden = this.getAttribute('data-id');
                    const textoNotas = this.getAttribute('data-notes');

                    document.getElementById('modalTituloDinamico').innerText = 'Especificaciones de Orden #' + idOrden;
                    document.getElementById('modalContenidoDinamico').innerText = textoNotas ? textoNotas : 'Sin especificaciones o notas técnicas registradas actualmente.';

                    modalNotas.classList.add('show');
                });
            });

            // Validación de stock en tiempo real (tooltip nativo tipo campo requerido)
            const selectMaterial = document.getElementById('selectMaterial');
            const inputCantidad  = document.getElementById('inputCantidad');

            function actualizarValidacionStock() {
                const opcion    = selectMaterial.options[selectMaterial.selectedIndex];
                const sinElegir = !opcion || opcion.value === '';
                const stock     = sinElegir ? null : parseFloat(opcion.dataset.stock ?? 0);
                const nombre    = sinElegir ? 'este material' : (opcion.dataset.nombre ?? 'este material');
                const cant      = parseFloat(inputCantidad.value) || 0;

                if (stock === null) {
                    inputCantidad.removeAttribute('max');
                    inputCantidad.setCustomValidity('');
                    return;
                }

                if (stock === 0) {
                    inputCantidad.max = 0;
                    inputCantidad.setCustomValidity('No hay stock de ' + nombre + ' ahora mismo (disponible: 0).');
                } else if (inputCantidad.value !== '' && cant > stock) {
                    inputCantidad.max = stock;
                    inputCantidad.setCustomValidity('No hay tanto stock de ' + nombre + ' ahora mismo (disponible: ' + stock + ').');
                } else {
                    inputCantidad.max = stock;
                    inputCantidad.setCustomValidity('');
                }
            }

            selectMaterial.addEventListener('change', function() {
                inputCantidad.value = '';
                inputCantidad.setCustomValidity('');
                actualizarValidacionStock();
            });

            inputCantidad.addEventListener('input', actualizarValidacionStock);

            // Cerrar cualquier modal abierto
            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => {
                    modalNueva.classList.remove('show');
                    modalNotas.classList.remove('show');
                });
            });

            // --- Modal de confirmación antes de registrar la salida ---
            const formSalida = document.querySelector('#modalNuevaSalida form');
            const modalConfirmar = document.getElementById('modalConfirmarSalida');

            document.getElementById('btnAbrirConfirmacionSalida').addEventListener('click', function() {
                if (!formSalida.reportValidity()) {
                    return;
                }

                const opcionMaterial = selectMaterial.options[selectMaterial.selectedIndex];
                const selectOrden    = formSalida.querySelector('select[name="id_orden"]');
                const opcionOrden    = selectOrden.options[selectOrden.selectedIndex];

                document.getElementById('confirmMaterial').innerText = opcionMaterial.dataset.nombre ?? opcionMaterial.text;
                document.getElementById('confirmOrden').innerText    = opcionOrden.value;
                document.getElementById('confirmCantidad').innerText = inputCantidad.value;

                modalNueva.classList.remove('show');
                modalConfirmar.classList.add('show');
            });

            document.getElementById('btnConfirmarEnvioSalida').addEventListener('click', function() {
                this.disabled = true;
                this.textContent = 'Procesando...';
                formSalida.submit();
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
@endsection