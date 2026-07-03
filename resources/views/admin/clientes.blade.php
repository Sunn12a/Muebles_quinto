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
            <h1>Gestión de Clientes</h1>
            <p>Registro de clientes del taller</p>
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
                <h3 class="card-value" style="font-size: 26px; font-weight: 700; color: #111827; margin: 0;">{{ $totalClientes ?? 0 }}</h3>
            </div>
        </div>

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
    <div class="table-card-wrapper">
        <div class="table-card-header">
            <h2>Directorio de Clientes</h2>

            <div style="display: flex; align-items: center; gap: 12px;">
                <form method="GET" action="{{ route('admin.clientes') }}" style="display: flex; align-items: center; gap: 12px;">
                    <div style="position: relative; width: 360px;">
                        <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                        <input type="text" name="search"
                            placeholder="Buscar por cédula/NIT, nombre, teléfono o correo..."
                            style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                            value="{{ request('search') ?? '' }}">
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.clientes') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="custom-table" id="clientesTable">
                <thead>
                    <tr>
                        <th>Cédula / NIT</th>
                        <th>Nombre Completo</th>
                        <th>Teléfono</th>
                        <th>Correo Electrónico</th>
                        <th style="text-align: center;">Estado</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes ?? [] as $cliente)
                        <tr class="client-row">
                            <td class="search-nit">{{ $cliente->cedula_nit }}</td>
                            <td class="search-name">{{ $cliente->nombre_completo }}</td>
                            <td class="search-telefono">
                                <span style="display: inline-flex; align-items: center; gap: 6px;">
                                    <i data-lucide="phone" style="width: 14px; height: 14px; color: #9ca3af;"></i> {{ $cliente->telefono }}
                                </span>
                            </td>
                            <td class="search-correo">
                                <span style="display: inline-flex; align-items: center; gap: 6px;">
                                    <i data-lucide="mail" style="width: 14px; height: 14px; color: #9ca3af;"></i> {{ $cliente->correo_electronico }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                @if($cliente->estado === 'Inactivo')
                                    <span class="badge-estado bloqueado">Inactivo</span>
                                @else
                                    <span class="badge-estado normal">Activo</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                <div class="actions-container" style="justify-content:center;">
                                    <button type="button" class="btn-edit-cliente action-square-btn"
                                            data-id="{{ $cliente->id_cliente }}"
                                            data-nit="{{ $cliente->cedula_nit }}"
                                            data-nombre="{{ $cliente->nombre_completo }}"
                                            data-telefono="{{ $cliente->telefono }}"
                                            data-correo="{{ $cliente->correo_electronico }}"
                                            data-estado="{{ $cliente->estado }}"
                                            title="Editar Cliente">
                                        <i data-lucide="pencil"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #9ca3af;">
                                <i data-lucide="users-2" style="width: 40px; height: 40px; margin-bottom: 8px; stroke-width: 1.5;"></i>
                                <p style="margin: 0; font-size: 14px;">No hay clientes registrados en el sistema.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $paginator = $clientes->appends(request()->query());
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
                        <label class="form-modal-label">Cédula o NIT*</label>
                        <input type="text" name="cedula_nit" required 
                               pattern="(?:\d+|\d{4,10}-\d)" 
                               title="Ingrese solo números o un formato NIT válido (Ej: 900123456-1)" 
                               placeholder="Ej: 1023456 o 900123456-1" class="form-modal-control" value="{{ old('cedula_nit') }}">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Nombre Completo o Razón Social*</label>
                        <input type="text" name="nombre_completo" required placeholder="Ej: Juan Pérez" class="form-modal-control" value="{{ old('nombre_completo') }}">
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Teléfono de Contacto*</label>
                            <input type="text" name="telefono" required 
                                   pattern="\+?\d{7,14}" 
                                   title="Ingrese solo números entre 7 y 14 dígitos" 
                                   placeholder="Ej: 3157654321" class="form-modal-control" value="{{ old('telefono') }}">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Correo Electrónico</label>
                            <input type="email" name="correo_electronico"
                                   pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                                   title="Ingrese un correo con dominio completo (Ej: contacto@empresa.com)"
                                   placeholder="contacto@empresa.com" class="form-modal-control" value="{{ old('correo_electronico') }}">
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

            <form id="formEditarCliente" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Cédula o NIT*</label>
                        <input type="text" name="cedula_nit" id="edit_cedula_nit" required 
                               pattern="(?:\d+|\d{4,10}-\d)" 
                               title="Ingrese solo números o un formato NIT válido (Ej: 900123456-1)" class="form-modal-control">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Nombre Completo o Razón Social*</label>
                        <input type="text" name="nombre_completo" id="edit_nombre_completo" required class="form-modal-control">
                    </div>
                    <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                        <div style="flex: 1;">
                            <label class="form-modal-label">Teléfono de Contacto*</label>
                            <input type="text" name="telefono" id="edit_telefono" required 
                                   pattern="\+?\d{7,14}" 
                                   title="Ingrese solo números entre 7 y 14 dígitos" class="form-modal-control">
                        </div>
                        <div style="flex: 1;">
                            <label class="form-modal-label">Correo Electrónico</label>
                            <input type="email" name="correo_electronico" id="edit_correo_electronico"
                                   pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                                   title="Ingrese un correo con dominio completo (Ej: contacto@empresa.com)"
                                   class="form-modal-control">
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-modal-label">Estado*</label>
                        <select name="estado" id="edit_estado" required class="form-modal-control">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btnCancelModalGeneric">Cancelar</button>
                    <button type="submit" class="btn-submit-modal">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERACTIVIDAD Y BUSCADOR --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalNueva = document.getElementById('modalNuevoCliente');
            const modalEditar = document.getElementById('modalEditarCliente');
            const formEditar = document.getElementById('formEditarCliente');

            document.getElementById('btnOpenModal').addEventListener('click', () => modalNueva.classList.add('show'));

            document.querySelectorAll('.btn-edit-cliente').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    
                    document.getElementById('edit_cedula_nit').value = this.getAttribute('data-nit');
                    document.getElementById('edit_nombre_completo').value = this.getAttribute('data-nombre');
                    document.getElementById('edit_telefono').value = this.getAttribute('data-telefono');
                    document.getElementById('edit_correo_electronico').value = this.getAttribute('data-correo');
                    document.getElementById('edit_estado').value = this.getAttribute('data-estado');
                    
                    // Seteamos la ruta dinámicamente de forma limpia apuntando a la URL del backend de Laravel
                    formEditar.action = `/admin/clientes/${id}`;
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

    <style>
        /* Badges de Estado (idénticos a los de Gestión de Usuarios) */
        .badge-estado {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .badge-estado.normal {
            background-color: #ebf8ff;
            color: #2b6cb0;
        }
        .badge-estado.bloqueado {
            background-color: #fff5f5;
            color: #c53030;
        }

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
.pagination-info span {
    font-weight: 700;
    color: #111827;
}

.pagination-buttons {
    display: flex;
    gap: 5px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination-buttons li a, 
.pagination-buttons li span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 14px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    background: #ffffff;
    transition: all 0.2s;
}

.pagination-buttons li a:hover {
    background: #f9fafb;
    border-color: #d1d5db;
}

.pagination-buttons li.active span {
    background: #8c624e; /* Café característico */
    color: white;
    border-color: #8c624e;
}

.pagination-buttons li.disabled span {
    color: #d1d5db;
    background: #f9fafb;
    cursor: not-allowed;
}    
    
    </style>
@endsection