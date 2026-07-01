@extends('layouts.admin')

@section('title', 'Salidas de Inventario - Muebles Quinto')

@section('content')
    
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
            }, 4000);
        </script>
    @endif

    {{-- MOSTRAR ERRORES DE VALIDACIÓN O STOCK INSUFICIENTE --}}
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

    {{-- ENCABEZADO IDÉNTICO A ENTRADAS --}}
    <div class="view-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div class="view-title">
            <h1>Salidas de Inventario</h1>
            <p style="color: #6b7280; margin: 5px 0 0 0; font-size: 14px;">Asignación y consumo de materias primas por orden de trabajo</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material" 
                style="background-color: #8c624e; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='#765241'"
                onmouseout="this.style.backgroundColor='#8c624e'">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Nueva Salida
        </button>
    </div>

    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #8c624e; background-color: #fdfaf8; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="calendar-days" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Salidas Hoy</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ $salidasHoy ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #2563eb; background-color: #eff6ff; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="calendar" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Salidas Este Mes</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ $salidasEsteMes ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL HISTORIAL --}}
    <div class="table-card-container" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.03);">
        <div class="table-card-header" style="margin-bottom:14px;">
            <h2>Historial de Salidas</h2>
            <div style="display: flex; align-items: center; gap: 12px;">
                <form method="GET" action="{{ route('admin.salidas.index') }}" style="display: flex; align-items: center; gap: 12px;">
                    <div style="position: relative; width: 360px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" name="search"
                            placeholder="Buscar por material, orden o ID..."
                            style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                            value="{{ $buscar ?? request('search') ?? '' }}">
                    </div>

                    @if(request('search') || request('id_orden'))
                        <a href="{{ route('admin.salidas.index') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <table class="custom-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr>
                    <th>ID Consumo</th>
                    <th>Material / Insumo</th>
                    <th>Cantidad Salida</th>
                    <th>Vínculo de Operación</th>
                    <th>Especificaciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salidas ?? [] as $salida)
                    <tr class="salida-row" style="border-bottom: 1px solid #f9fafb;">
                        <td style="padding: 14px 10px;">
                            <span style="background: white; border: 1px solid #d1d5db; color: #374151; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-family: monospace; font-weight: 500;">
                                #{{ $salida->id_consumo }}
                            </span>
                        </td>
                        <td class="search-material">
                            {{ $salida->nombre_material }}
                        </td>
                        <td>
                            -{{ $formatoDinamico($salida->cantidad_descontada) }}
                        </td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            <span style="font-weight: 500;">Orden #{{ $salida->id_orden }}</span>
                            <small style="color: #6b7280; display: block; font-size: 11px;">Status: {{ $salida->estado_pedido ?? 'Activo' }}</small>
                        </td>
                        <td style="padding: 14px 10px; text-align: center;">
                            <span class="search-especs" style="display:none;">{{ $salida->especificaciones_mueble }}</span>
                            <button type="button" class="btn-view-notes" 
                                    data-id="{{ $salida->id_orden }}"
                                    data-notes="{{ $salida->especificaciones_mueble }}"
                                    title="Ver Notas Técnicas"
                                    style="background: #ffffff; border: 1px solid #e5e7eb; color: #4b5563; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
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
                <h2>Registrar Descuento de Insumo</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('admin.salidas.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Seleccionar Insumo de Inventario*</label>
                        <select name="id_material" id="selectMaterial" required class="form-modal-control">
                            <option value="">-- Elegir material disponible --</option>
                            @foreach($materiasPrimas ?? [] as $material)
                                <option value="{{ $material->id_material }}"
                                        data-stock="{{ $material->stock_actual }}"
                                        data-nombre="{{ $material->nombre_material }}"
                                        {{ old('id_material') == $material->id_material ? 'selected' : '' }}>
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
                                <option value="{{ $orden->id_orden }}" {{ old('id_orden') == $orden->id_orden ? 'selected' : '' }}>
                                    Orden #{{ $orden->id_orden }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label class="form-modal-label">Cantidad a Descontar*</label>
                        <input type="number" id="inputCantidad" name="cantidad_descontada" min="0.01" step="any" required placeholder="Ej: 3.50" class="form-modal-control" value="{{ old('cantidad_descontada') }}">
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

    {{-- MODAL 2: VER ESPECIFICACIONES / NOTAS TÉCNICAS --}}
    <div class="modal-overlay" id="modalEspecificaciones">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2 id="modalTituloDinamico">Notas Técnicas del Registro</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <label class="form-modal-label" style="margin-bottom: 12px;">Detalles y especificaciones de la orden:</label>
                <div id="modalContenidoDinamico" style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 18px; border-radius: 8px; font-size: 14px; color: #4b5563; line-height: 1.6; white-space: pre-wrap; min-height: 100px;">
                    Cargando información...
                </div>
            </div>
            <div class="modal-footer" style="background: white;">
                <button type="button" class="btnCancelModalGeneric" style="background: #ffffff; border: 1px solid #e5e7eb; color: #4b5563;">Cerrar Ventana</button>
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

            // Escuchar clicks para abrir el modal de Notas Técnicas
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
                    // Sin material elegido: sin restricción
                    inputCantidad.removeAttribute('max');
                    inputCantidad.setCustomValidity('');
                    return;
                }

                if (stock === 0) {
                    // Sin stock en absoluto: bloquear cualquier valor
                    inputCantidad.max = 0;
                    inputCantidad.setCustomValidity('No hay stock de ' + nombre + ' ahora mismo (disponible: 0).');
                } else if (inputCantidad.value !== '' && cant > stock) {
                    // Stock insuficiente para la cantidad pedida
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

            // Cerrar modales limpiamente usando las clases correspondientes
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
                // Reutilizamos la validación nativa del formulario (required, min, stock, etc.)
                if (!formSalida.reportValidity()) {
                    return; // Hay campos inválidos: el navegador ya muestra su propio aviso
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

            // Forzar renderizado correcto de iconos Lucide
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>

    <script>
        // --- Control de Menús Flotantes de Filtro (Embudo) ---
        function toggleFilterMenu(id, event) {
            if (event) event.stopPropagation();
            document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                if (menu.id !== id) menu.classList.remove('show');
            });
            const menuActual = document.getElementById(id);
            if (menuActual) menuActual.classList.toggle('show');
        }

        // Cerrar menús al hacer clic afuera
        document.addEventListener('click', function () {
            document.querySelectorAll('.filter-dropdown-container').forEach(menu => {
                menu.classList.remove('show');
            });
        });
    </script>

    {{-- ESTILOS CSS REUTILIZABLES PARA LOS MODALES DE SISTEMA --}}
    <style>
        /* Filtros en cabecera */
        .filterable-th { position: relative; cursor: pointer; }
        .header-filter-trigger { display: inline-flex; align-items: center; gap: 8px; }
        .filter-icon-indicator { color: #9ca3af; width: 16px; height: 16px; }
        .filter-icon-indicator.active-filter { color: #2563eb; }
        .filter-dropdown-container { display: none; position: absolute; top: 36px; left: 0; background: white; border: 1px solid #e5e7eb; border-radius: 8px; min-width: 220px; box-shadow: 0 6px 20px rgba(2,6,23,0.08); z-index: 9999; padding: 8px 0; }
        .filter-dropdown-container.show { display: block; }
        .filter-dropdown-item { display: block; padding: 8px 12px; color: #374151; text-decoration: none; font-size: 14px; }
        .filter-dropdown-item:hover { background: #f8fafc; }
        .filter-dropdown-item.selected { background: #eef2ff; font-weight: 700; }

        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .modal-overlay.show { opacity: 1 !important; pointer-events: auto !important; }
        .modal-container { background: white; border-radius: 12px; width: 100%; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: relative; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h2 { font-size: 20px; font-weight: 700; color: #2d2522; margin: 0; }
        .btnCloseModalGeneric { background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; display: flex; align-items: center; }
        .form-modal-label { display: block; font-size: 14px; font-weight: 600; color: #4b5563; margin-bottom: 6px; }
        .form-modal-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; box-sizing: border-box; outline: none; }
        .form-modal-control:focus { border-color: #8c624e; box-shadow: 0 0 0 3px rgba(140, 98, 78, 0.1); }
        .modal-footer { display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f3f4f6; padding-top: 16px; margin-top: 10px; }
        .btnCancelModalGeneric { background: #f9fafb; border: 1px solid #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btnCancelModalGeneric:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .btnModificarDatosSalida { background: #f9fafb; border: 1px solid #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btnModificarDatosSalida:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .btn-submit-modal { background: #8c624e; border: none; color: white; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }

        /* --- Estilos del modal de confirmación de salida --- */
        .modal-container.modal-confirm-box { max-width: 420px; }
        .modal-body-confirm { text-align: center; padding: 4px 4px 10px 4px; }
        .alert-icon-circle-confirm {
            width: 56px; height: 56px; border-radius: 50%;
            background-color: #f0fdf4; color: #16a34a;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px auto;
        }
        .alert-icon-circle-confirm svg { width: 28px; height: 28px; }
        .modal-body-confirm p { color: #4b5563; font-size: 14px; margin: 0; }
        .resumen-confirm-box {
            text-align: left; background-color: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 8px; padding: 16px; margin-top: 14px; font-size: 14px; color: #374151;
        }
        .btn-confirmar-exito {
            background: #16a34a; border: none; color: white; padding: 10px 20px;
            border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.2s;
        }
        .btn-confirmar-exito:hover { background-color: #15803d; }
    </style>
@endsection