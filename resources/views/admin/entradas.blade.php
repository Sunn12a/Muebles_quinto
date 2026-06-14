@extends('layouts.admin')

@section('title', 'Registro de Entradas de Inventario - Muebles Quinto')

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
            }, 4000);
        </script>
    @endif

    {{-- ENCABEZADO --}}
    <div class="view-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div class="view-title">
            <h1 style="font-size: 28px; font-weight: 700; color: #4a332d; margin: 0;">Registro de Entradas de Inventario</h1>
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
        <h2 style="font-size: 16px; font-weight: 600; color: #5c4033; margin-top: 0; margin-bottom: 20px;">Historial de Entradas</h2>
        
        <table class="custom-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 18%;">N° Documento</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 22%;">Fecha de Ingreso</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 35%;">Material</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 15%;">Cantidad</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 10%; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entradas ?? [] as $entrada)
                    <tr style="border-bottom: 1px solid #f9fafb;">
                        <td style="padding: 14px 10px;">
                            <span style="background: white; border: 1px solid #d1d5db; color: #374151; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-family: monospace; font-weight: 500;">
                                {{ $entrada->numero_documento }}
                            </span>
                        </td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            {{ \Carbon\Carbon::parse($entrada->fecha_ingreso)->format('Y-m-d') }}
                        </td>
                        <td style="padding: 14px 10px; color: #111827; font-size: 14px; font-weight: 500;">
                            {{ $entrada->nombre_material }}
                        </td>
                        <td style="padding: 14px 10px; color: #111827; font-weight: 700; font-size: 14px;">
                            {{ number_format($entrada->cantidad_ingresada, 0) }}
                        </td>
                        <td style="padding: 14px 10px; text-align: center;">
                            {{-- 🌟 CORRECCIÓN: Botón cuadradito tradicional blanco, con icono 'pencil' y sin cambio de color de fondo al pasar el mouse --}}
                            <button type="button" class="btn-edit-entrada" 
                                    data-id="{{ $entrada->id_factura }}"
                                    data-documento="{{ $entrada->numero_documento }}"
                                    data-fecha="{{ $entrada->fecha_ingreso }}"
                                    data-material="{{ $entrada->id_material }}"
                                    data-cantidad="{{ $entrada->cantidad_ingresada }}"
                                    title="Editar Entrada"
                                    style="background: #ffffff; border: 1px solid #e5e7eb; color: #4b5563; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                <i data-lucide="pencil" style="width: 15px; height: 15px;"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="package-2" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No hay registros de entradas disponibles.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
                            <label class="form-modal-label">Número de Documento (Factura)</label>
                            <input type="text" name="numero_documento" required placeholder="FAC-1234" class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha de Ingreso</label>
                            <input type="date" name="fecha_ingreso" value="{{ date('Y-m-d') }}" required class="form-modal-control">
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Material</label>
                        <select name="id_material" required class="form-modal-control">
                            <option value="">Seleccionar material</option>
                            @foreach($materiasPrimas ?? [] as $material)
                                <option value="{{ $material->id_material }}">{{ $material->nombre_material }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label class="form-modal-label">Cantidad Ingresada</label>
                        <input type="number" name="cantidad_ingresada" min="1" step="any" required placeholder="0" class="form-modal-control">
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
                            <label class="form-modal-label">Número de Documento (Factura)</label>
                            <input type="text" name="numero_documento" id="edit_numero_documento" required class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Fecha de Ingreso</label>
                            <input type="date" name="fecha_ingreso" id="edit_fecha_ingreso" required class="form-modal-control">
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Material</label>
                        <select name="id_material" id="edit_id_material" required class="form-modal-control">
                            @foreach($materiasPrimas ?? [] as $material)
                                <option value="{{ $material->id_material }}">{{ $material->nombre_material }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label class="form-modal-label">Cantidad Ingresada</label>
                        <input type="number" name="cantidad_ingresada" id="edit_cantidad_ingresada" min="1" step="any" required class="form-modal-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal" style="background: #2563eb;">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- CONFIGURACIÓN DE INTERACTIVIDAD DINÁMICA JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalNueva = document.getElementById('modalNuevaEntrada');
            const modalEditar = document.getElementById('modalEditarEntrada');
            const formEditar = document.getElementById('formEditarEntrada');
            
            // Guardamos la plantilla segura de la URL dada por Laravel
            const urlBaseSegura = formEditar.getAttribute('data-base-url');
            
            document.getElementById('btnOpenModal').addEventListener('click', () => modalNueva.classList.add('show'));

            document.querySelectorAll('.btn-edit-entrada').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');

                    document.getElementById('edit_numero_documento').value = this.getAttribute('data-documento');
                    document.getElementById('edit_fecha_ingreso').value = this.getAttribute('data-fecha');
                    document.getElementById('edit_id_material').value = this.getAttribute('data-material');
                    document.getElementById('edit_cantidad_ingresada').value = this.getAttribute('data-cantidad');

                    // Reemplaza de forma segura el marcador por el ID real
                    const urlBaseSegura = document.getElementById('formEditarEntrada').getAttribute('data-base-url');
                    document.getElementById('formEditarEntrada').action = urlBaseSegura.replace('REGISTRO_ID', id);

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