@extends('layouts.admin')

@section('title', 'Comprobantes de Salida - Muebles Quinto')

@section('content')
    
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
            <h1>Comprobantes de Salida</h1>
            <p>Emisión de comprobantes para órdenes terminadas y pagadas</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material" 
                style="background-color: #8c624e; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='#765241'"
                onmouseout="this.style.backgroundColor='#8c624e'">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Nuevo Comprobante
        </button>
    </div>


    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #8c624e; background-color: #fdfaf8; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="file-text" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Total Comprobantes</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ $totalComprobantes ?? 0 }}</h3>
            </div>
        </div>

        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #16a34a; background-color: #f0fdf4; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="file-check-2" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Órdenes con Comprobante</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #16a34a; margin: 0;">{{ $ordenesConComprobante ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL - REGISTRO --}}
    <div class="table-card-wrapper">
        <div class="table-card-header">
            <h2>Registro de Comprobantes</h2>

            <div style="display: flex; align-items: center; gap: 12px;">
                <form method="GET" action="{{ route('admin.comprobantes') }}" style="display: flex; align-items: center; gap: 12px;">
                    <div style="position: relative; width: 340px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" name="search"
                            placeholder="Buscar por orden, cliente o N° comprobante..."
                            style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                            value="{{ request('search') ?? '' }}">
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.comprobantes') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="custom-table" id="comprobantesTable">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Cliente</th>
                        <th>Descripción</th>
                        <th>N° Comprobante Digital</th>
                        <th>Fecha Emisión</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comprobantes ?? [] as $comp)
                        <tr class="comprobante-row" style="border-bottom: 1px solid #f9fafb;">
                            <td class="search-orden">#{{ $comp->id_orden }}</td>
                            <td class="search-cliente">{{ $comp->nombre_cliente }}</td>
                            <td style="padding: 14px 10px; text-align: center;">
                                <span class="search-descripcion" style="display: none;">{{ $comp->especificaciones_mueble }}</span>
                                <button type="button" class="btn-desc-viewer" title="Ver Descripción" data-descripcion="{{ $comp->especificaciones_mueble }}" style="background: none; border: none; color: #4b5563; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 6px; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.backgroundColor='transparent'">
                                    <i data-lucide="file-text" style="width: 16px; height: 16px;"></i>
                                </button>
                            </td>
                            <td style="padding: 14px 10px;">
                                <span class="search-numero-comprobante" style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 4px 10px; border-radius: 6px; font-family: monospace; color: #4a5568; font-weight: 600; font-size: 13px;">
                                    {{ $comp->numero_comprobante_digital }}
                                </span>
                            </td>
                            <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">{{ date('d/m/Y', strtotime($comp->fecha_emision)) }}</td>
                            <td style="text-align:center;">
                                <div class="actions-container" style="justify-content:center;">
                                    <a href="{{ route('admin.comprobantes.imprimir', $comp->id_comprobante) }}" target="_blank" title="Ver / Imprimir Comprobante" style="background: white; border: 1px solid #e5e7eb; color: #4b5563; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 1px 2px rgba(0,0,0,0.05); text-decoration: none;">
                                        <i data-lucide="printer" style="width: 15px; height: 15px;"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #9ca3af;">
                                <i data-lucide="file-question" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                                <p style="margin: 0; font-size: 14px;">No se encontraron comprobantes de salida registrados.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>



        @php
            $paginator = $comprobantes->appends(request()->query());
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


    {{-- MODAL: REGISTRAR COMPROBANTE --}}
    <div class="modal-overlay" id="modalNuevoComprobante">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Emitir Comprobante de Salida</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>

            <div style="background-color: #fff7ed; border: 1px solid #ffedd5; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; display: flex; gap: 10px; align-items: flex-start;">
                <i data-lucide="alert-circle" style="width: 18px; height: 18px; color: #ea580c; flex-shrink: 0; margin-top: 2px;"></i>
                <p style="margin: 0; font-size: 13px; color: #92400e; line-height: 1.5; font-weight: 500;">
                    Solo se pueden emitir comprobantes para órdenes con estado <strong>Terminado</strong> y saldo completamente pagado.
                </p>
            </div>

            <form action="{{ route('admin.comprobantes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Orden de Producción*</label>
                        <select name="id_orden" required class="form-modal-control" style="background-color: #fff;">
                            <option value="">-- Selecciona una orden --</option>
                            @if(isset($ordenesDisponibles))
                                @foreach($ordenesDisponibles as $orden)
                                    <option value="{{ $orden->id_orden }}">Orden #{{ $orden->id_orden }} - {{ $orden->nombre_completo }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Número Comprobante Digital</label>
                            <input type="text" value="{{ $siguienteComprobante }}" readonly 
                                   style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #6b7280; outline: none; box-sizing: border-box; background-color: #f3f4f6; cursor: not-allowed; font-weight: 500;">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha de Emisión*</label>
                            <input type="text" value="{{ date('d/m/Y H:i') }}" readonly
                                style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #6b7280; outline: none; box-sizing: border-box; background-color: #f3f4f6; cursor: not-allowed; font-weight: 500;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">Emitir Comprobante</button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERACTIVIDAD Y SCRIPTS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('modalNuevoComprobante');
            
            document.getElementById('btnOpenModal').addEventListener('click', () => modal.classList.add('show'));

            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => modal.classList.remove('show'));
            });

            // Función para abrir modal de descripción
            function abrirModalDescripcion(textoDescripcion) {
                const contenedorDescripcion = document.getElementById('textDescripcion');
                const modal = document.getElementById('modalDescripcion');

                if (textoDescripcion && textoDescripcion.trim() !== '') {
                    contenedorDescripcion.textContent = textoDescripcion;
                    contenedorDescripcion.style.fontStyle = 'normal';
                    contenedorDescripcion.style.color = '#495057';
                } else {
                    contenedorDescripcion.textContent = 'Sin descripción registrada para este comprobante.';
                    contenedorDescripcion.style.fontStyle = 'italic';
                    contenedorDescripcion.style.color = '#9ca3af';
                }

                modal.classList.add('show');
            }

            // Se enlaza el evento por JS (en vez de onclick inline) y se lee la
            // descripción desde el atributo data-descripcion, que Blade ya
            // escapa de forma segura para HTML (incluye saltos de línea sin
            // romper el atributo ni el JS).
            document.querySelectorAll('.btn-desc-viewer').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    abrirModalDescripcion(btn.dataset.descripcion || '');
                });
            });

            // Cerrar modal de descripción
            const modalDescripcion = document.getElementById('modalDescripcion');
            if (modalDescripcion) {
                document.querySelectorAll('#modalDescripcion .btnCloseModalGeneric, #modalDescripcion .btnCancelModalGeneric').forEach(button => {
                    button.addEventListener('click', () => modalDescripcion.classList.remove('show'));
                });
            }

            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>

    {{-- MODAL: VER DESCRIPCIÓN DEL COMPROBANTE --}}
    <div class="modal-overlay" id="modalDescripcion">
        <div class="modal-container" style="max-width: 600px;">
            <div class="modal-header">
                <h2>Descripción del Comprobante</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 16px;">
                    <label style="font-weight: 600; margin-bottom: 10px; display: block; color: #4b5563; font-size: 14px;">Detalles y descripción completa:</label>
                    <div id="textDescripcion" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; padding: 14px; font-size: 14px; color: #495057; line-height: 1.6; white-space: pre-wrap; min-height: 150px; max-height: 400px; overflow-y: auto;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btnCancelModalGeneric">Cerrar</button>
            </div>
        </div>
    </div>

    {{-- ESTILOS CSS --}}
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
        .btn-desc-viewer { background: none; border: none; color: #4b5563; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 6px; transition: background-color 0.2s; }
        .btn-desc-viewer:hover { background-color: #f3f4f6; color: #8c624e; }
    </style>
@endsection