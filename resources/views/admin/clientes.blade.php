@extends('layouts.admin')

@section('title', 'Gestión de Clientes - Muebles Quinto')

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
            <h1 style="font-size: 28px; font-weight: 700; color: #4a332d; margin: 0;">Gestión de Clientes</h1>
            <p style="color: #6b7280; margin: 5px 0 0 0; font-size: 14px;">Registro de clientes del taller</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material" 
                style="background-color: #8c624e; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                onmouseover="this.style.backgroundColor='#765241'"
                onmouseout="this.style.backgroundColor='#8c624e'">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
            Nuevo Cliente
        </button>
    </div>

    {{-- SECCIÓN DE TARJETAS KPI --}}
    <div class="cards-container" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #8c624e; background-color: #fdfaf8; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="users" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Total Clientes</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ count($clientes ?? []) }}</h3>
            </div>
        </div>

        {{-- 🌟 MODIFICADO: Tarjeta de Clientes Nuevos del Mes --}}
        <div class="stat-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div class="card-icon-box" style="color: #16a34a; background-color: #f0fdf4; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="user-plus" style="width: 26px; height: 26px;"></i>
            </div>
            <div class="card-info">
                <span class="card-label" style="color: #6b7280; font-size: 13px; display: block; margin-bottom: 4px;">Clientes nuevos del mes</span>
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #16a34a; margin: 0;">{{ $clientesMes ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL - DIRECTORIO --}}
    <div class="table-card-container" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.03);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 16px; font-weight: 600; color: #5c4033; margin: 0;">Directorio de Clientes</h2>
            
            {{-- Buscador dinámico en tiempo real --}}
            <div style="position: relative; width: 300px;">
                <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                <input type="text" id="tableSearch" placeholder="Buscar por nombre o cédula/NIT..." 
                       style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;">
            </div>
        </div>
        
        <table class="custom-table" id="clientesTable" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 18%;">Cédula / NIT</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 27%;">Nombre Completo</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 20%;">Teléfono</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 23%;">Correo Electrónico</th>
                    <th style="padding: 12px 10px; color: #4b5563; font-weight: 600; font-size: 14px; width: 12%; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes ?? [] as $cliente)
                    <tr class="client-row" style="border-bottom: 1px solid #f9fafb;">
                        {{-- 🌟 CORREGIDO: cedula_nit --}}
                        <td class="search-nit" style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            {{ $cliente->cedula_nit }}
                        </td>
                        <td class="search-name" style="padding: 14px 10px; color: #111827; font-size: 14px; font-weight: 600;">
                            {{ $cliente->nombre_completo }}
                        </td>
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            <span style="display: inline-flex; align-items: center; gap: 4px;">
                                <i data-lucide="phone" style="width: 14px; height: 14px; color: #9ca3af;"></i> {{ $cliente->telefono }}
                            </span>
                        </td>
                        {{-- 🌟 CORREGIDO: correo_electronico --}}
                        <td style="padding: 14px 10px; color: #4b5563; font-size: 14px;">
                            <span style="display: inline-flex; align-items: center; gap: 4px;">
                                <i data-lucide="mail" style="width: 14px; height: 14px; color: #9ca3af;"></i> {{ $cliente->correo_electronico }}
                            </span>
                        </td>
                        <td style="padding: 14px 10px; text-align: center; display: flex; justify-content: center; gap: 8px;">
                            {{-- Botón Editar --}}
                            <button type="button" class="btn-edit-cliente" 
                                    data-id="{{ $cliente->id_cliente }}"
                                    data-nit="{{ $cliente->cedula_nit }}"
                                    data-nombre="{{ $cliente->nombre_completo }}"
                                    data-telefono="{{ $cliente->telefono }}"
                                    data-correo="{{ $cliente->correo_electronico }}"
                                    title="Editar Cliente"
                                    style="background: #ffffff; border: 1px solid #e5e7eb; color: #4b5563; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                <i data-lucide="pencil" style="width: 15px; height: 15px;"></i>
                            </button>

                            {{-- Botón Eliminar --}}
                            <form action="{{ route('admin.clientes.destroy', $cliente->id_cliente) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este cliente?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Eliminar Cliente"
                                        style="background: #ffffff; border: 1px solid #fecaca; color: #ef4444; width: 34px; height: 34px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                    <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i data-lucide="users-2" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                            <p style="margin: 0; font-size: 14px;">No hay clientes registrados en el sistema.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL 1: REGISTRAR NUEVO CLIENTE --}}
    <div class="modal-overlay" id="modalNuevoCliente">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Registrar Nuevo Cliente</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('admin.clientes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Cédula o NIT</label>
                        <input type="text" name="cedula_nit" required placeholder="Ej: 900123456-1 o 1023456" class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Nombre Completo o Razón Social</label>
                        <input type="text" name="nombre_completo" required placeholder="Ej: Constructora López S.A." class="form-modal-control">
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Teléfono de Contacto</label>
                            <input type="text" name="telefono" required placeholder="Ej: 555-0101" class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Correo Electrónico</label>
                            <input type="email" name="correo_electronico" required placeholder="contacto@empresa.com" class="form-modal-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: EDITAR CLIENTE EXISTENTE --}}
    <div class="modal-overlay" id="modalEditarCliente">
        <div class="modal-container" style="max-width: 540px;">
            <div class="modal-header">
                <h2>Modificar Datos del Cliente</h2>
                <button type="button" class="btnCloseModalGeneric"><i data-lucide="x"></i></button>
            </div>
            <form id="formEditarCliente" method="POST" data-base-url="{{ route('admin.clientes.update', ['id' => 'REGISTRO_ID']) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Cédula o NIT</label>
                        <input type="text" name="cedula_nit" id="edit_cedula_nit" required class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Nombre Completo o Razón Social</label>
                        <input type="text" name="nombre_completo" id="edit_nombre_completo" required class="form-modal-control">
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Teléfono de Contacto</label>
                            <input type="text" name="telefono" id="edit_telefono" required class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Correo Electrónico</label>
                            <input type="email" name="correo_electronico" id="edit_correo_electronico" required class="form-modal-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal" style="background: #2563eb;">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERACTIVIDAD Y BUSCADOR EN TIEMPO REAL --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalNueva = document.getElementById('modalNuevoCliente');
            const modalEditar = document.getElementById('modalEditarCliente');
            const formEditar = document.getElementById('formEditarCliente');
            const urlBaseSegura = formEditar.getAttribute('data-base-url');
            
            // Abrir modal de inserción
            document.getElementById('btnOpenModal').addEventListener('click', () => modalNueva.classList.add('show'));

            // Lógica para rellenar campos y abrir modal de edición (Cero 404s)
            document.querySelectorAll('.btn-edit-cliente').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    
                    // 🌟 CORREGIDO: IDs correspondientes a los elementos del modal de edición
                    document.getElementById('edit_cedula_nit').value = this.getAttribute('data-nit');
                    document.getElementById('edit_nombre_completo').value = this.getAttribute('data-nombre');
                    document.getElementById('edit_telefono').value = this.getAttribute('data-telefono');
                    document.getElementById('edit_correo_electronico').value = this.getAttribute('data-correo');
                    
                    formEditar.action = urlBaseSegura.replace('REGISTRO_ID', id);
                    modalEditar.classList.add('show');
                });
            });

            // Cerrar modales de manera genérica
            document.querySelectorAll('.btnCloseModalGeneric, .btnCancelModalGeneric').forEach(button => {
                button.addEventListener('click', () => {
                    modalNueva.classList.remove('show');
                    modalEditar.classList.remove('show');
                });
            });

            // Lógica del Buscador en tiempo real (Sigue operando de fondo de forma visual)
            const searchInput = document.getElementById('tableSearch');
            const rows = document.querySelectorAll('.client-row');

            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const name = row.querySelector('.search-name').textContent.toLowerCase();
                    const nit = row.querySelector('.search-nit').textContent.toLowerCase();

                    if (name.includes(query) || nit.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>

    {{-- ESTILOS CSS DEL MODAL --}}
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