@extends('layouts.admin')

@section('title', 'Comprobantes de Salida - Muebles Quinto')

@section('content')
<div class="container-fluid py-4">
    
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

    @if(session('error'))
        <div class="custom-alert-error" id="errorAlert">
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

    <div class="d-flex justify-content-between align-items-center mb-4" style="display: flex !important; justify-content: space-between !important; align-items: center !important; margin-bottom: 24px; width: 100%;">
        <div>
            <h2 style="font-weight: 700; color: #4A332D; margin: 0; font-size: 28px;">Comprobantes de Salida</h2>
            <p style="color: #6c757d; margin: 4px 0 0 0; font-size: 14px;">Emisión de comprobantes para órdenes terminadas y pagadas</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="abrirModal()" style="background-color: #8C5E47; color: white; border: none; font-weight: 600; padding: 10px 16px; border-radius: 8px; white-space: nowrap;">
            <i data-lucide="plus" style="width: 18px; height: 18px; vertical-align: middle; margin-right: 4px;"></i> Nuevo Comprobante
        </button>
    </div>

    <div style="display: grid !important; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)) !important; gap: 24px; margin-bottom: 24px;">
        
        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 16px; border: 1px solid #f0f0f0;">
            <div style="background-color: #Fdf6f0; color: #8C5E47; padding: 16px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="file-text" style="width: 28px; height: 28px;"></i>
            </div>
            <div>
                <span style="color: #6c757d; font-size: 14px; font-weight: 500;">Total Comprobantes</span>
                <h3 style="margin: 4px 0 0 0; font-size: 28px; font-weight: 700; color: #333;">{{ $totalComprobantes ?? 0 }}</h3>
            </div>
        </div>

        <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 16px; border: 1px solid #f0f0f0;">
            <div style="background-color: #Eef5Ff; color: #3B82F6; padding: 16px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="file-check-2" style="width: 28px; height: 28px;"></i>
            </div>
            <div>
                <span style="color: #6c757d; font-size: 14px; font-weight: 500;">Órdenes con Comprobante</span>
                <h3 style="margin: 4px 0 0 0; font-size: 28px; font-weight: 700; color: #333;">{{ $ordenesConComprobante ?? 0 }}</h3>
            </div>
        </div>

    </div>

    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border: 1px solid #f0f0f0;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h4 style="margin: 0; font-weight: 600; color: #4A332D; font-size: 16px;">Registro de Comprobantes</h4>
            <div style="position: relative; display: flex; align-items: center;">
                <i data-lucide="search" style="position: absolute; left: 12px; color: #A0AEC0; width: 16px; height: 16px;"></i>
                <input type="text" placeholder="Buscar comprobante o cliente..." style="padding: 8px 12px 8px 36px; border: 1px solid #E2E8F0; border-radius: 8px; width: 260px; font-size: 14px; outline: none;">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 1px solid #E2E8F0; color: #4A5568; font-weight: 600;">
                        <th style="padding: 12px 8px;">ID</th>
                        <th style="padding: 12px 8px;">Orden</th>
                        <th style="padding: 12px 8px;">Cliente</th>
                        <th style="padding: 12px 8px;">Descripción</th>
                        <th style="padding: 12px 8px;">N° Comprobante Digital</th>
                        <th style="padding: 12px 8px;">Fecha Emisión</th>
                        <th style="padding: 12px 8px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody style="color: #2D3748;">
                    @forelse($comprobantes ?? [] as $comp)
                        <tr style="border-bottom: 1px solid #EDF2F7; vertical-align: middle;">
                            <td style="padding: 16px 8px; color: #718096;">#{{ $comp->id_comprobante }}</td>
                            <td style="padding: 16px 8px; font-weight: 600;">#{{ $comp->id_orden }}</td>
                            <td style="padding: 16px 8px; font-weight: 600;">{{ $comp->nombre_cliente }}</td>
                            <td style="padding: 16px 8px; color: #4A5568;">{{ Str::limit($comp->especificaciones_mueble, 40) }}</td>
                            <td style="padding: 16px 8px;">
                                <span style="background-color: #F8FAFC; border: 1px solid #E2E8F0; padding: 4px 10px; border-radius: 6px; font-family: monospace; color: #4A5568; font-weight: 600;">
                                    {{ $comp->numero_comprobante_digital }}
                                </span>
                            </td>
                            <td style="padding: 16px 8px; color: #4A5568;">{{ date('Y-m-d', strtotime($comp->fecha_emision)) }}</td>
                            <td style="padding: 16px 8px; text-align: center;">
                                <div style="display: flex; justify-content: center; gap: 8px;">
                                    <a href="{{ route('admin.comprobantes.imprimir', $comp->id_comprobante) }}" target="_blank" title="Ver / Imprimir Comprobante" style="text-decoration: none; background: none; border: 1px solid #E2E8F0; padding: 6px; border-radius: 6px; cursor: pointer; color: #4A5568; display: inline-flex; align-items: center; justify-content: center;">
                                        <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 32px; color: #A0AEC0;">
                                <i data-lucide="file-question" style="width: 40px; height: 40px; margin-bottom: 8px; display: block; margin-left: auto; margin-right: auto;"></i>
                                No se encontraron comprobantes de salida registrados.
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
</div>

<div id="customModalComprobante" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4); z-index: 9999; align-items: center; justify-content: center; padding: 20px; font-family: system-ui, -apple-system, sans-serif;">
    
    <div style="background: #ffffff; border-radius: 12px; width: 100%; max-width: 520px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); padding: 24px; position: relative; animation: modalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <button type="button" onclick="cerrarModal()" style="position: absolute; top: 20px; right: 20px; background: none; border: none; font-size: 22px; color: #9CA3AF; cursor: pointer; line-height: 1; padding: 0;">&times;</button>
        
        <h3 style="margin: 0 0 16px 0; font-size: 18px; font-weight: 600; color: #1F2937;">Emitir Comprobante de Salida</h3>
        
        <div style="background-color: #FFF9E6; border: 1px solid #FFEBA3; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; display: flex; gap: 10px; align-items: flex-start;">
            <div style="color: #D97706; background-color: #FFF1C2; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 11px; font-weight: bold; margin-top: 2px;">!</div>
            <p style="margin: 0; font-size: 13.5px; color: #B45309; line-height: 1.5; font-weight: 500;">
                Solo se pueden emitir comprobantes para órdenes con estado <strong style="color: #92400E; font-weight: 700;">Terminado</strong> y saldo completamente pagado.
            </p>
        </div>
        
        <form action="{{ route('admin.comprobantes.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label for="id_orden" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">Orden de Producción</label>
                <div style="position: relative;">
                    <select name="id_orden" id="id_orden" required style="width: 100%; padding: 10px 12px; border: 1px solid #E5E7EB; border-radius: 6px; font-size: 14px; color: #4B5563; background-color: #ffffff; outline: none; box-sizing: border-box; appearance: none; -webkit-appearance: none; cursor: pointer;">
                        <option value="" disabled selected>Seleccionar orden elegible</option>
                        @if(isset($ordenesDisponibles))
                            @foreach($ordenesDisponibles as $orden)
                                <option value="{{ $orden->id_orden }}">Orden #{{ $orden->id_orden }} - {{ $orden->nombre_completo }}</option>
                            @endforeach
                        @endif
                    </select>
                    <div style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); pointer-events: none; color: #9CA3AF; font-size: 12px;">▼</div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 28px;">
                
                <div>
                    <label for="numero_comprobante_digital" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">Número Comprobante Digital</label>
                    <input type="text" 
                        name="numero_comprobante_digital" 
                        id="numero_comprobante_digital" 
                        value="{{ $siguienteComprobante }}" 
                        readonly 
                        style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; color: #6B7280; outline: none; box-sizing: border-box; background-color: #F3F4F6; cursor: not-allowed; font-weight: 500;" 
                        title="Este número es generado automáticamente por el sistema.">
                </div>
                
                <div>
                    <label for="fecha_emision" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">Fecha de Emisión</label>
                    <input type="datetime-local" name="fecha_emision" id="fecha_emision" value="{{ date('Y-m-d\TH:i') }}" required style="width: 100%; padding: 10px 12px; border: 1px solid #E5E7EB; border-radius: 6px; font-size: 14px; color: #1F2937; outline: none; box-sizing: border-box; background-color: #ffffff;">
                </div>
                
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" onclick="cerrarModal()" style="background-color: #ffffff; border: 1px solid #E5E7EB; color: #4B5563; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.2s;">Cancelar</button>
                <button type="submit" style="background-color: #8C5E47; border: none; color: #ffffff; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity 0.2s;">Emitir Comprobante</button>
            </div>
            
        </form>
    </div>
</div>

<script>
    function abrirModal() {
        document.getElementById('customModalComprobante').style.display = 'flex';
    }

    function cerrarModal() {
        document.getElementById('customModalComprobante').style.display = 'none';
    }

    // Cierra el modal de forma intuitiva si el usuario hace clic en la zona oscura exterior
    window.addEventListener('click', function(event) {
        const modalBg = document.getElementById('customModalComprobante');
        if (event.target === modalBg) {
            cerrarModal();
        }
    });
</script>

<style>
    @keyframes modalSlideUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection