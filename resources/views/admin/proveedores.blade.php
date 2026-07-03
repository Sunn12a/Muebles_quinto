@extends('layouts.admin')

@section('title', 'Gestión de Proveedores - Muebles Quinto')

@section('content')

    <style>
        .badge-estado {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-estado.normal {
            background-color: rgba(46, 204, 113, 0.15);
            color: #1e8449;
        }
        .badge-estado.bloqueado {
            background-color: rgba(231, 76, 60, 0.15);
            color: #c0392b;
        }
    </style>
    
    @if(session('exito'))
        <div class="custom-alert-success" id="successAlert">
            <div class="alert-icon">
                <i data-lucide="check-circle-2"></i>
            </div>
            <div class="alert-message">
                {{ session('exito') }}
            </div>
            <button type="button" class="alert-close" onclick="document.getElementById('successAlert').remove()">
                <i data-lucide="x"></i>
            </button>
        </div>
        
        <script>
            setTimeout(() => {
                const alertElement = document.getElementById('successAlert');
                if(alertElement) {
                    alertElement.style.transition = "opacity 0.6s ease";
                    alertElement.style.opacity = "0";
                    setTimeout(() => alertElement.remove(), 600);
                }
            }, 5000);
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

    <div class="view-header-row">
        <div class="view-title">
            <h1>Directorio de Proveedores</h1>
            <p>Administración de contactos, aserraderos y proveedores de insumos</p>
        </div>
        <button type="button" id="btnOpenModal" class="btn-new-material">
            <i data-lucide="user-plus"></i>
            Nuevo Proveedor
        </button>
    </div>

    <div class="cards-container">
        
        <div class="stat-card">
            <div class="card-icon-box box-total">
                <i data-lucide="handshake"></i>
            </div>
            <div class="card-info-box">
                <span class="card-label">Total Proveedores</span>
                <span class="card-val">{{ $totalProveedores ?? 0 }}</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="card-icon-box box-normal">
                <i data-lucide="package"></i>
            </div>
            <div class="card-info-box">
                <span class="card-label">Proveedores Insumos / Materia Prima</span>
                <span class="card-val" style="color: #2ecc71;">{{ $proveedoresMateriales ?? 0 }}</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="card-icon-box box-warning" style="background-color: rgba(241, 196, 15, 0.1); color: #f1c40f;">
                <i data-lucide="wrench"></i>
            </div>
            <div class="card-info-box">
                <span class="card-label">Proveedores Maquinaria / Herramientas</span>
                <span class="card-val" style="color: #f1c40f;">{{ $proveedoresMaquinaria ?? 0 }}</span>
            </div>
        </div>

    </div>

    <div class="table-card-wrapper">
        <div class="table-card-header">
            <h2>Listado de Proveedores Registrados</h2>
            
            <form method="GET" action="{{ route('admin.proveedores') }}" style="display: flex; align-items: center; gap: 12px;">
                <div style="position: relative; width: 360px;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #9ca3af;"></i>
                    <input type="text" name="search" placeholder="Buscar por nombre, NIT/RUT o estado" 
                           style="width: 100%; padding: 8px 12px 8px 36px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           value="{{ $buscar ?? request('search') ?? '' }}">
                </div>

                @if(request('search'))
                    <a href="{{ route('admin.proveedores') }}" style="padding: 8px 12px; background-color: #f1f5f9; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Limpiar Filtros
                    </a>
                @endif
            </form>
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nombre del Proveedor</th>
                    <th>NIT / RUT</th>
                    <th>Teléfono</th>
                    <th>Correo Electrónico</th>
                    <th>Dirección</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveedores as $prov)
                    <tr class="proveedor-row">
                        <td class="search-nombre">{{ $prov->nombre_proveedor }}</td>
                        <td class="search-nit">{{ $prov->nit_cc ?? 'N/A' }}</td>
                        <td class="search-telefono">{{ $prov->telefono ?? 'N/A' }}</td>
                        <td class="search-correo">{{ $prov->correo ?? 'N/A' }}</td>
                        <td>{{ $prov->direccion ?? 'N/A' }}</td>
                        <td>
                            @if($prov->estado === 'Inactivo')
                                <span class="badge-estado bloqueado">Inactivo</span>
                            @else
                                <span class="badge-estado normal">Activo</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions-container">
                                <button type="button" 
                                        class="action-square-btn" 
                                        title="Editar"
                                        data-id="{{ $prov->id_proveedor }}"
                                        data-nombre="{{ $prov->nombre_proveedor }}"
                                        data-nit="{{ $prov->nit_cc ?? '' }}" {{-- 💡 El ?? '' evita que PHP rompa si la columna no existe --}}
                                        data-telefono="{{ $prov->telefono ?? '' }}"
                                        data-correo="{{ $prov->correo ?? '' }}"
                                        data-direccion="{{ $prov->direccion ?? '' }}"
                                        data-estado="{{ $prov->estado ?? 'Activo' }}"
                                        onclick="abrirModalEditar(this)">
                                    <i data-lucide="pencil"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-gray);">
                            No se encontraron registros de proveedores en el sistema.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @php
            $paginator = $proveedores->appends(request()->query());
        @endphp
        <div class="custom-pagination-container">
            <div class="pagination-info-text">
                Mostrando del <b>{{ $paginator->firstItem() ?? 0 }}</b> al <b>{{ $paginator->lastItem() ?? 0 }}</b> de <b>{{ $paginator->total() }}</b> proveedores
            </div>
            
            @if ($paginator->hasPages())
                <ul class="custom-pagination-list">
                    {{-- Botón Anterior --}}
                    @if ($paginator->onFirstPage())
                        <li class="pagination-node disabled"><span>Anterior</span></li>
                    @else
                        <li class="pagination-node"><a href="{{ $paginator->previousPageUrl() }}">Anterior</a></li>
                    @endif

                    {{-- Páginas Secuenciales --}}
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

    <div id="modalProveedor" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Registrar Nuevo Proveedor</h2>
                <button type="button" class="modal-close-btn" id="btnCloseModal" title="Cerrar">
                    <i data-lucide="x"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.proveedores.store') }}" method="POST">
                @csrf
                <div class="modal-body-grid">
                    <div class="form-group span-2">
                        <label for="nombre_proveedor">Nombre Comercial / Razón Social*</label>
                        <input type="text" id="nombre_proveedor" name="nombre_proveedor" placeholder="Ej. Aserradero El Bosque" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nit_cc">Identificación (NIT / RUT)*</label>
                        <input type="text" id="nit_cc" name="nit_cc" placeholder="Ej. 900123456-1" 
                               pattern="\d{4,10}-\d{1}" 
                               title="Debe tener entre 4 y 10 dígitos, un guion y un dígito verificador (Ej: 900123456-1)" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono">Teléfono de Contacto*</label>
                        <input type="text" id="telefono" name="telefono" placeholder="Ej. +573124567890" 
                               pattern="\+?\d{7,14}" 
                               title="Solo se permiten números (entre 7 y 14 dígitos). Puede iniciar opcionalmente con el símbolo +." required>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="correo">Correo Electrónico*</label>
                        <input type="email" id="correo" name="correo"
                               pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                               title="Ingrese un correo con dominio completo (Ej: proveedor@empresa.com)"
                               placeholder="proveedor@empresa.com" required>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="direccion">Dirección Física*</label>
                        <input type="text" id="direccion" name="direccion" placeholder="Ej. Zona Industrial Calle 5 #10-20" required>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" id="btnCancelModal">Cancelar</button>
                    <button type="submit" class="btn-modal-submit">Guardar Proveedor</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditarProveedor" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Editar Datos del Proveedor</h2>
                <button type="button" class="modal-close-btn" id="btn_edit_close" title="Cerrar">
                    <i data-lucide="x"></i>
                </button>
            </div>
            
            <form id="formEditarProveedor" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body-grid">
                    <div class="form-group span-2">
                        <label for="edit_nombre_proveedor">Nombre Comercial / Razón Social*</label>
                        <input type="text" id="edit_nombre_proveedor" name="nombre_proveedor" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_nit_cc">Identificación (NIT / RUT)*</label>
                        <input type="text" id="edit_nit_cc" name="nit_cc" 
                               pattern="\d{4,10}-\d{1}" 
                               title="Debe tener entre 4 y 10 dígitos, un guion y un dígito verificador (Ej: 900123456-1)" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_telefono">Teléfono de Contacto*</label>
                        <input type="text" id="edit_telefono" name="telefono" 
                               pattern="\+?\d{7,14}" 
                               title="Solo se permiten números (entre 7 y 14 dígitos). Puede iniciar opcionalmente con el símbolo +." required>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="edit_correo">Correo Electrónico*</label>
                        <input type="email" id="edit_correo" name="correo"
                               pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                               title="Ingrese un correo con dominio completo (Ej: proveedor@empresa.com)"
                               required>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="edit_direccion">Dirección Física*</label>
                        <input type="text" id="edit_direccion" name="direccion" required>
                    </div>

                    <div class="form-group span-2">
                        <label for="edit_estado_proveedor">Estado*</label>
                        <select name="estado" id="edit_estado_proveedor" required>
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" id="btn_edit_cancel">Cancelar</button>
                    <button type="submit" class="btn-modal-submit">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Búsqueda: ahora es server-side vía GET form (ver input en table-card-header).

            // --- Control Modal Registrar ---
            const btnOpenModal = document.getElementById('btnOpenModal');
            const modalProveedor = document.getElementById('modalProveedor');
            const btnCloseModal = document.getElementById('btnCloseModal');
            const btnCancelModal = document.getElementById('btnCancelModal');

            if (btnOpenModal && modalProveedor) {
                btnOpenModal.addEventListener('click', () => modalProveedor.classList.add('show'));
                if (btnCloseModal) btnCloseModal.addEventListener('click', () => modalProveedor.classList.remove('show'));
                if (btnCancelModal) btnCancelModal.addEventListener('click', () => modalProveedor.classList.remove('show'));
                modalProveedor.addEventListener('click', (e) => {
                    if (e.target === modalProveedor) modalProveedor.classList.remove('show');
                });
            }

            // --- Control Modal Editar (Cierre) ---
            const modalEditar = document.getElementById('modalEditarProveedor');
            const btnEditClose = document.getElementById('btn_edit_close');
            const btnEditCancel = document.getElementById('btn_edit_cancel');

            if (modalEditar) {
                if (btnEditClose) btnEditClose.addEventListener('click', () => modalEditar.classList.remove('show'));
                if (btnEditCancel) btnEditCancel.addEventListener('click', () => modalEditar.classList.remove('show'));
                modalEditar.addEventListener('click', (e) => {
                    if (e.target === modalEditar) modalEditar.classList.remove('show');
                });
            }
        });

        // --- Rellenar y Desplegar Modal Editar ---
        function abrirModalEditar(btn) {
            try {
                const id = btn.getAttribute('data-id');
                const nombre = btn.getAttribute('data-nombre');
                const nit = btn.getAttribute('data-nit');
                const telefono = btn.getAttribute('data-telefono');
                const correo = btn.getAttribute('data-correo');
                const direccion = btn.getAttribute('data-direccion');
                const estado = btn.getAttribute('data-estado');

                const form = document.getElementById('formEditarProveedor');
                if (form) {
                    form.action = `/admin/proveedores/${id}`;
                }

                document.getElementById('edit_nombre_proveedor').value = nombre || '';
                document.getElementById('edit_nit_cc').value = nit || '';
                document.getElementById('edit_telefono').value = telefono || '';
                document.getElementById('edit_correo').value = correo || '';
                document.getElementById('edit_direccion').value = direccion || '';
                document.getElementById('edit_estado_proveedor').value = estado || 'Activo';

                const modal = document.getElementById('modalEditarProveedor');
                if (modal) {
                    modal.classList.add('show');
                }
            } catch (error) {
                console.error("Error abriendo el modal de edición de proveedores:", error);
            }
        }
    </script>
@endsection