@extends('layouts.admin')

@section('title', 'Entradas de Inventario - Muebles Quinto')

@section('content')

    @php
        // Formatea un número quitando ceros decimales sobrantes (30.00 -> 30, 30.50 -> 30.5)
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
                const errorAlertElement = document.getElementById('errorAlert');
                if(errorAlertElement) {
                    errorAlertElement.style.transition = "opacity 0.6s ease";
                    errorAlertElement.style.opacity = "0";
                    setTimeout(() => errorAlertElement.remove(), 600);
                }
            }, 5000);
        </script>
    @endif

    {{-- ENCABEZADO --}}
    <div class="view-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div class="view-title">
            <h1>Entradas de Inventario</h1>
            <p style="color: #6b7280; margin: 5px 0 0 0; font-size: 14px;">Control de recepciones de materiales</p>
        </div>
        {{-- 🌟 CORRECCIÓN: Se agrega hover dinámico al botón de Nueva Entrada --}}
        <button type="button" id="btnOpenModal" class="btn-new-material" 
                style="background-color: #8c624e; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='#765241'"
                onmouseout="this.style.backgroundColor='#8c624e'">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Nueva Entrada
        </button>
    </div>

    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #8c624e; background-color: #fdfaf8; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="calendar-days" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Entradas Hoy</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ $entradasHoy ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #2563eb; background-color: #eff6ff; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="calendar" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Entradas Este Mes</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ $entradasMes ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL HISTORIAL --}}
    <div class="table-card-container" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.03);">
        <div class="table-card-header" style="margin-bottom:14px;">
            <h2>Historial de Entradas</h2>
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="position: relative; width: 360px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" id="tableSearch" name="search" placeholder="Buscar por N° documento o material..." 
                           style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           value="{{ $buscar ?? request('search') ?? '' }}">
                </div>

                @if(request('search'))
                    <a href="{{ route('admin.entradas') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </div>
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>N° Documento</th>
                    <th>Fecha de Ingreso</th>
                    
                    <th>Material</th>
                    
                    <th>Cantidad</th>
                    <th>Precio Unitario</th> <th>Subtotal</th>        <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entradas ?? [] as $entrada)
                    <tr class="entrada-row">
                        <td>
                            <span class="search-numdoc" style="background: white; border: 1px solid #d1d5db; color: #374151; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-family: monospace; font-weight: 500;">
                                {{ $entrada->numero_documento }}
                            </span>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($entrada->fecha_ingreso)->format('Y-m-d') }}
                        </td>
                        <td class="search-material">
                            {{ $entrada->nombre_material }}
                        </td>
                        <td>
                            {{ $formatoDinamico($entrada->cantidad_ingresada) }}
                        </td>

                        <td>${{ $formatoDinamico($entrada->precio_unitario) }}</td>
                        <td>${{ $formatoDinamico($entrada->subtotal) }}</td>

                        <td>
                            <button type="button" class="btn-edit-entrada" 
                                    data-id="{{ $entrada->id_factura }}"
                                    data-documento="{{ $entrada->numero_documento }}"
                                    data-fecha="{{ $entrada->fecha_ingreso }}"
                                    data-material="{{ $entrada->id_material }}"
                                    data-cantidad="{{ $entrada->cantidad_ingresada }}"
                                    data-precio="{{ $entrada->precio_unitario }}" title="Editar Entrada"
                                    style="background: #ffffff; border: 1px solid #e5e7eb; color: #4b5563; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                <i data-lucide="pencil" style="width: 15px; height: 15px;"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="package-2" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No hay registros de entradas disponibles.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php $paginator = $entradas; @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginator->firstItem() ?? 0 }}</b> al <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> entradas registradas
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

    {{-- MODAL 1: REGISTRAR NUEVA ENTRADA --}}
    <div class="modal-overlay" id="modalNuevaEntrada">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Registrar Entrada de Inventario</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('admin.entradas.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Número de Documento (Factura)*</label>
                            <input type="text" name="numero_documento" required placeholder="FAC-1234" class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha de Ingreso*</label>
                            <input type="date" name="fecha_ingreso" value="{{ date('Y-m-d') }}" required class="form-modal-control">
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Material*</label>
                        <select name="id_material" required class="form-modal-control">
                            <option value="">Seleccionar material</option>
                            @foreach($materiasPrimas ?? [] as $material)
                                <option value="{{ $material->id_material }}">{{ $material->nombre_material }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label class="form-modal-label">Cantidad Ingresada*</label>
                        <input type="number" name="cantidad_ingresada" min="1" step="any" required placeholder="0" class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Precio Unitario ($)*</label>
                        <input type="number" name="precio_unitario" id="precio_unitario" step="0.01" min="0" required placeholder="0.00" class="form-modal-control" oninput="calcularSubtotalCrear()">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Subtotal Calculado ($)</label>
                        <input type="text" id="subtotal_crear" readonly style="background-color: #f3f4f6;" class="form-modal-control" placeholder="$0.00">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">Registrar Entrada</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: EDITAR ENTRADA EXISTENTE --}}
    <div class="modal-overlay" id="modalEditarEntrada">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Modificar Entrada de Inventario</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            {{-- 🌟 CORRECCIÓN: Agregamos el 'data-base-url' seguro para que jamás dé error 404 --}}
            {{-- Buscaremos el form del modal de edición y lo dejaremos así --}}
            <form id="formEditarEntrada" method="POST" data-base-url="{{ route('admin.entradas.update', ['id' => 'REGISTRO_ID']) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Número de Documento (Factura)*</label>
                            <input type="text" name="numero_documento" id="edit_numero_documento" required class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha de Ingreso*</label>
                            <input type="date" name="fecha_ingreso" id="edit_fecha_ingreso" required class="form-modal-control">
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Material*</label>
                        <select name="id_material" id="edit_id_material" required class="form-modal-control">
                            @foreach($materiasPrimas ?? [] as $material)
                                <option value="{{ $material->id_material }}">{{ $material->nombre_material }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label class="form-modal-label">Cantidad Ingresada*</label>
                        <input type="number" name="cantidad_ingresada" id="edit_cantidad_ingresada" min="1" step="any" required class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Precio Unitario ($)*</label>
                        <input type="number" name="precio_unitario" id="edit_precio_unitario" step="0.01" min="0" required class="form-modal-control" oninput="calcularSubtotalEditar()">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Subtotal Calculado ($)</label>
                        <input type="text" id="edit_subtotal" readonly style="background-color: #f3f4f6;" class="form-modal-control" placeholder="$0.00">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- CONFIGURACIÓN DE INTERACTIVIDAD DINÁMICA JS --}}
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

        // --- Operaciones Dinámicas de Subtotales en Vivo ---
        function formatoDinamicoJS(valor) {
            // Igual que el helper de PHP: 30.00 -> "30", 30.50 -> "30.5"
            return parseFloat(valor.toFixed(2)).toString();
        }

        function calcularSubtotalCrear() {
            const cant = parseFloat(document.getElementsByName('cantidad_ingresada')[0].value) || 0;
            const precio = parseFloat(document.getElementById('precio_unitario').value) || 0;
            document.getElementById('subtotal_crear').value = '$' + formatoDinamicoJS(cant * precio);
        }

        function calcularSubtotalEditar() {
            const cant = parseFloat(document.getElementById('edit_cantidad_ingresada').value) || 0;
            const precio = parseFloat(document.getElementById('edit_precio_unitario').value) || 0;
            document.getElementById('edit_subtotal').value = '$' + formatoDinamicoJS(cant * precio);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modalNueva = document.getElementById('modalNuevaEntrada');
            const modalEditar = document.getElementById('modalEditarEntrada');
            const formEditar = document.getElementById('formEditarEntrada');
            
            document.getElementById('btnOpenModal').addEventListener('click', () => {
                modalNueva.classList.add('show');
            });

            // Escuchar cambios de cantidad en el modal de creación para actualizar subtotal
            document.getElementsByName('cantidad_ingresada')[0].addEventListener('input', calcularSubtotalCrear);

            document.querySelectorAll('.btn-edit-entrada').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const precio = this.getAttribute('data-precio') || 0;

                    document.getElementById('edit_numero_documento').value = this.getAttribute('data-documento');
                    document.getElementById('edit_fecha_ingreso').value = this.getAttribute('data-fecha');
                    document.getElementById('edit_id_material').value = this.getAttribute('data-material');
                    document.getElementById('edit_cantidad_ingresada').value = this.getAttribute('data-cantidad');
                    document.getElementById('edit_precio_unitario').value = precio;

                    // Forzar cálculo de subtotal inicial al abrir
                    calcularSubtotalEditar();

                    const urlBaseSegura = formEditar.getAttribute('data-base-url');
                    formEditar.action = urlBaseSegura.replace('REGISTRO_ID', id);

                    modalEditar.classList.add('show');
                });
            });

            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => {
                    modalNueva.classList.remove('show');
                    modalEditar.classList.remove('show');
                });
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();

            // Buscador dinámico en tiempo real (N° documento y Material) — sigue patrón de `ordenes.blade.php`
            (function() {
                const searchInput = document.getElementById('tableSearch');
                const rows = document.querySelectorAll('.entrada-row');
                if (!searchInput) return;

                searchInput.addEventListener('input', function() {
                    const q = this.value.toLowerCase().trim();
                    rows.forEach(row => {
                        const numdoc = (row.querySelector('.search-numdoc')?.textContent || '').toLowerCase();
                        const material = (row.querySelector('.search-material')?.textContent || '').toLowerCase();
                        if (numdoc.includes(q) || material.includes(q)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            })();
        });
    </script>

    {{-- ESTILOS CSS REUTILIZABLES PARA LOS MODALES --}}
    <style>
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
        .btnCancelModalGeneric { background: #f9fafb; border: 1px solid #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-submit-modal { background: #8c624e; border: none; color: white; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
    </style>
@endsection