@extends('layouts.admin')

@section('title', 'Salidas de Inventario - Muebles Quinto')

@section('content')
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    .modulo-wrapper {
        padding: 30px;
        background-color: #fafafa;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    .modulo-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .modulo-titulo h2 {
        font-weight: 700;
        color: #3a2520;
        margin: 0;
        font-size: 26px;
    }
    .modulo-titulo p {
        font-size: 14px;
        color: #8a8a8a;
        margin: 4px 0 0 0;
    }

    .btn-muebles-primary {
        background-color: #8C5E47;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.2s;
        text-decoration: none;
    }
    .btn-muebles-primary:hover {
        background-color: #734d3a;
    }
    
    /* Botón de Icono en la Tabla (idéntico al de Mantenimientos) */
    .btn-tabla-icono {
        background-color: #ffffff;
        color: #4a5568;
        border: 1px solid #e2e8f0;
        padding: 8px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .btn-tabla-icono:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #1a202c;
    }

    .alerta-custom {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }
    .alerta-exito {
        background-color: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .alerta-error {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .kpi-contenedor {
        display: flex;
        gap: 24px;
        margin-bottom: 30px;
    }
    .kpi-tarjeta {
        background: #ffffff;
        padding: 24px;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 20px;
        flex: 1;
    }
    .kpi-icono-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .kpi-info {
        display: flex;
        flex-direction: column;
    }
    .kpi-label {
        font-size: 13px;
        color: #7a7a7a;
        font-weight: 500;
        margin-bottom: 4px;
    }
    .kpi-valor {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    .card-historial {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #ededed;
        padding: 24px;
    }
    .card-historial h4 {
        margin: 0 0 20px 0;
        font-size: 16px;
        font-weight: 600;
        color: #4a332d;
    }
    .tabla-muebles {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .tabla-muebles th {
        color: #666666;
        padding: 14px 16px;
        font-weight: 600;
        font-size: 13px;
        border-bottom: 1px solid #f0f0f0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .tabla-muebles td {
        padding: 16px;
        border-bottom: 1px solid #f6f6f6;
        font-size: 14px;
        color: #2c2c2c;
        vertical-align: middle;
    }

    /* Modales Estilo Captura de Pantalla */
    .modal-muebles {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }
    .modal-ventana {
        background: #ffffff;
        border-radius: 12px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }
    .modal-cabecera {
        padding: 20px 24px;
        border-bottom: 1px solid #edf2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-cabecera h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1a202c;
    }
    .modal-cerrar-x {
        background: none;
        border: none;
        color: #a0aec0;
        cursor: pointer;
        display: flex;
        align-items: center;
        padding: 0;
    }
    .modal-cerrar-x:hover {
        color: #4a5568;
    }
    .modal-cuerpo {
        padding: 24px;
    }
    .modal-pie {
        padding: 16px 24px;
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #edf2f7;
        background-color: #ffffff;
    }

    /* Componentes del Modal de Notas Técnicas/Especificaciones */
    .modal-label-descripcion {
        font-size: 13px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 12px;
        display: block;
    }
    .contenedor-texto-gris {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 18px;
        border-radius: 8px;
        font-size: 14px;
        color: #4a5568;
        line-height: 1.6;
        white-space: pre-wrap;
        min-height: 100px;
    }
    .btn-cerrar-ventana {
        background-color: #ffffff;
        color: #4a5568;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-cerrar-ventana:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
    }

    /* Estilos Formulario Registro */
    .form-grupo {
        margin-bottom: 16px;
    }
    .form-grupo label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #4A332D;
        font-size: 13px;
    }
    .input-muebles {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dcdcdc;
        border-radius: 6px;
        font-size: 14px;
        color: #333;
        box-sizing: border-box;
    }
    .input-muebles:focus {
        outline: none;
        border-color: #8C5E47;
    }
</style>

<div class="modulo-wrapper">
    
    @if(session('exito'))
        <div class="alerta-custom alerta-exito">
            <i data-lucide="check-circle" size="18"></i>
            {{ session('exito') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alerta-custom alerta-error">
            <i data-lucide="alert-triangle" size="18"></i>
            Ocurrió un inconveniente con los datos del formulario o el stock disponible.
        </div>
    @endif

    <div class="modulo-header">
        <div class="modulo-titulo">
            <h2>Salidas de Inventario</h2>
            <p>Asignación y consumo de materias primas por orden de trabajo</p>
        </div>
        <div>
            <button type="button" class="btn-muebles-primary" onclick="abrirModalFormulario()">
                <i data-lucide="plus" size="16"></i> Registrar Consumo
            </button>
        </div>
    </div>

    <div class="kpi-contenedor">
        <div class="kpi-tarjeta">
            <div class="kpi-icono-wrapper" style="background-color: #fff7ed; color: #c2410c;">
                <i data-lucide="calendar"></i>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Salidas Hoy</span>
                <h3 class="kpi-valor">{{ $salidasHoy }}</h3>
            </div>
        </div>
        
        <div class="kpi-tarjeta">
            <div class="kpi-icono-wrapper" style="background-color: #eff6ff; color: #1d4ed8;">
                <i data-lucide="layers"></i>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Salidas Este Mes</span>
                <h3 class="kpi-valor">{{ $salidasEsteMes }}</h3>
            </div>
        </div>
    </div>

    <div class="card-historial">
        <h4>Historial de Salidas</h4>
        <table class="tabla-muebles">
            <thead>
                <tr>
                    <th style="width: 15%;">ID Consumo</th>
                    <th style="width: 25%;">Material / Insumo</th>
                    <th style="width: 15%;">Cantidad Salida</th>
                    <th style="width: 25%;">Vínculo de Operación</th>
                    <th style="width: 20%; text-align: center;">Notas Técnicas</th>
                </tr>
            </thead>
            <tbody>
                @if($salidas->isEmpty())
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                            No hay registros de salidas de materiales actualmente.
                        </td>
                    </tr>
                @else
                    @foreach($salidas as $salida)
                        <tr>
                            <td style="color: #666;">#{{ $salida->id_consumo }}</td>
                            <td style="font-weight: 600;">{{ $salida->nombre_material }}</td>
                            <td><span style="font-weight: 700;">- {{ $salida->cantidad_descontada }}</span></td>
                            <td>
                                <span style="font-weight: 500;">Orden #{{ $salida->id_orden }}</span> 
                                <small style="color:#718096; display:block;">Status: {{ $salida->estado_pedido }}</small>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-tabla-icono" onclick="abrirModalEspecificaciones('{{ $salida->id_orden }}', '{{ addslashes($salida->especificaciones_mueble) }}')">
                                    <i data-lucide="file-text" size="16"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<div id="modalNuevoConsumo" class="modal-muebles">
    <div class="modal-ventana">
        <div class="modal-cabecera">
            <h5>Registrar Descuento de Insumo</h5>
            <button type="button" class="modal-cerrar-x" onclick="cerrarModalFormulario()">
                <i data-lucide="x" size="18"></i>
            </button>
        </div>
        <form action="{{ route('admin.salidas.store') }}" method="POST">
            @csrf
            <div class="modal-cuerpo">
                <div class="form-grupo">
                    <label for="id_material">Seleccionar Insumo de Inventario</label>
                    <select class="input-muebles" name="id_material" id="id_material" required>
                        <option value="" disabled selected>-- Elegir material disponible --</option>
                        @foreach($materiasPrimas as $mat)
                            <option value="{{ $mat->id_material }}">
                                {{ $mat->nombre_material }} (Disponibles: {{ $mat->stock_actual }} {{ $mat->unidad_medida }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="id_orden">Vincular a Orden de Producción Destino</label>
                    <select class="input-muebles" name="id_orden" id="id_orden" required>
                        <option value="" disabled selected>-- Elegir la orden de fabricación --</option>
                        @foreach($ordenesActivas as $orden)
                            <option value="{{ $orden->id_orden }}">
                                Orden #{{ $orden->id_orden }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="cantidad_descontada">Cantidad a Descontar</label>
                    <input type="number" step="0.01" class="input-muebles" name="cantidad_descontada" id="cantidad_descontada" placeholder="Ej: 3.50" required>
                </div>
            </div>
            <div class="modal-pie" style="gap: 12px; background-color: #fafafa; border-top: 1px solid #edf2f7;">
                <button type="button" class="btn-cerrar-ventana" onclick="cerrarModalFormulario()">Cancelar</button>
                <button type="submit" class="btn-muebles-primary">Descontar Inventario y Guardar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEspecificaciones" class="modal-muebles">
    <div class="modal-ventana">
        <div class="modal-cabecera">
            <h5 id="modalTituloDinamico">Notas Técnicas del Registro</h5>
            <button type="button" class="modal-cerrar-x" onclick="cerrarModalEspecificaciones()">
                <i data-lucide="x" size="18"></i>
            </button>
        </div>
        <div class="modal-cuerpo">
            <span class="modal-label-descripcion">Detalles y especificaciones de las tareas:</span>
            <div id="modalContenidoDinamico" class="contenedor-texto-gris"></div>
        </div>
        <div class="modal-pie">
            <button type="button" class="btn-cerrar-ventana" onclick="cerrarModalEspecificaciones()">Cerrar Ventana</button>
        </div>
    </div>
</div>

<script>
    // Renderizado de iconos vectoriales
    lucide.createIcons();

    // Control del Modal de Formulario
    function abrirModalFormulario() {
        document.getElementById('modalNuevoConsumo').style.display = 'flex';
    }
    function cerrarModalFormulario() {
        document.getElementById('modalNuevoConsumo').style.display = 'none';
    }

    // Control del Modal de Especificaciones Estilo Captura
    function abrirModalEspecificaciones(idOrden, especificaciones) {
        document.getElementById('modalTituloDinamico').innerText = 'Especificaciones de Orden #' + idOrden;
        document.getElementById('modalContenidoDinamico').innerText = especificaciones ? especificaciones : 'Sin especificaciones registradas.';
        document.getElementById('modalEspecificaciones').style.display = 'flex';
    }
    function cerrarModalEspecificaciones() {
        document.getElementById('modalEspecificaciones').style.display = 'none';
    }

    // Cierre al hacer click en el overlay oscuro
    window.onclick = function(event) {
        let mFormulario = document.getElementById('modalNuevoConsumo');
        let mEspecificaciones = document.getElementById('modalEspecificaciones');
        if (event.target == mFormulario) mFormulario.style.display = 'none';
        if (event.target == mEspecificaciones) mEspecificaciones.style.display = 'none';
    }
</script>
@endsection