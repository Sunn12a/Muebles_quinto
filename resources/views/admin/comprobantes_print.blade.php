<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante_{{ $comprobante->numero_comprobante_digital }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            margin: 0;
            padding: 40px;
            font-size: 14px;
            line-height: 1.6;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
            border-radius: 8px;
            background: #fff;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #4A332D;
            margin: 0;
        }
        .subtitle {
            font-size: 12px;
            color: #777;
            margin: 2px 0 0 0;
        }
        .invoice-details {
            text-align: right;
        }
        .invoice-details h2 {
            margin: 0 0 5px 0;
            color: #8C5E47;
            font-size: 20px;
        }
        .info-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .info-box {
            width: 50%;
            vertical-align: top;
        }
        .info-title {
            font-weight: bold;
            color: #4A332D;
            border-bottom: 2px solid #8C5E47;
            padding-bottom: 5px;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-size: 12px;
            width: 90%;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .details-table th {
            background-color: #Fdf6f0;
            color: #4A332D;
            font-weight: 600;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #E2E8F0;
        }
        .details-table td {
            padding: 12px;
            border-bottom: 1px solid #EEF2F6;
            vertical-align: top;
        }
        .total-row {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #4A332D;
            padding-top: 20px;
        }
        .total-amount {
            color: #8C5E47;
            font-size: 20px;
            border-bottom: 2px double #8C5E47;
            padding-bottom: 4px;
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        /* Configuración de salida de impresión limpia */
        @media print {
            body { padding: 0; background: none; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td>
                    <div class="brand">MUEBLES QUINTO</div>
                    <div class="subtitle">Carpintería Fina & Diseño de Interiores</div>
                    <div class="subtitle">Comprobante Oficial de Entrega de Producto</div>
                </td>
                <td class="invoice-details">
                    <h2>COMPROBANTE</h2>
                    <strong>Código:</strong> {{ $comprobante->numero_comprobante_digital }}<br>
                    <strong>Fecha:</strong> {{ date('d/m/Y g:i A', strtotime($comprobante->fecha_emision)) }}<br>
                </td>
            </tr>
        </table>

        <table class="info-section">
            <tr>
                <td class="info-box">
                    <div class="info-title">Cliente Receptor</div>
                    <strong>Nombre completo:</strong> {{ $comprobante->nombre_cliente }}<br>
                    <strong>Estado de Cuenta:</strong> Completamente Pagado ✓
                </td>
                <td class="info-box">
                    <div class="info-title">Referencia de Producción</div>
                    <strong>Orden de Producción:</strong> #{{ $comprobante->id_orden }}<br>
                    <strong>Estado del Pedido:</strong> Terminado & Verificado
                </td>
            </tr>
        </table>

        <table class="details-table">
            <thead>
                <tr>
                    <th style="width: 20%;">Código Item</th>
                    <th style="width: 60%;">Descripción e Especificaciones del Mueble Fabricado</th>
                    <th style="width: 20%; text-align: right;">Estado de Pago</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>OP-{{ str_pad($comprobante->id_orden, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $comprobante->especificaciones_mueble }}</td>
                    <td style="text-align: right; font-weight: 600; color: #16A34A;">Liquidado (100%)</td>
                </tr>
            </tbody>
        </table>

        <div class="total-row">
            <span>VALOR TOTAL CUBIERTO: </span>
            <span class="total-amount">${{ number_format($comprobante->valor_total_cotizado, 2) }}</span>
        </div>

        <div class="footer">
            <p>Este documento certifica que el producto descrito ha salido de los talleres de <strong>Muebles Quinto</strong> en perfectas condiciones y con sus obligaciones financieras saldadas en su totalidad.</p>
            <p>© {{ date('Y') }} Muebles Quinto. Todos los derechos reservados.</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Disparar diálogo nativo inmediatamente al cargar
            window.print();
        };
    </script>
</body>
</html>