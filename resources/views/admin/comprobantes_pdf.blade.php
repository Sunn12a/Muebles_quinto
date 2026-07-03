<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante_{{ $comprobante->numero_comprobante_digital }}</title>
    <style>
        /* dompdf no soporta bien fuentes remotas de Google Fonts ni gradientes:
           usamos DejaVu Sans (viene incluida con dompdf y soporta tildes/ñ) y
           colores sólidos en vez del gradiente que usa comprobantes_print. */
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #2D3748;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.5;
        }

        .invoice-card {
            width: 100%;
            background: #ffffff;
        }

        .top-brand-bar {
            height: 6px;
            background-color: #6b4534;
        }

        .invoice-body {
            padding: 30px 36px;
        }

        .header-grid {
            display: table;
            width: 100%;
            margin-bottom: 28px;
        }

        .header-left {
            display: table-cell;
            vertical-align: middle;
        }

        .header-right {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 700;
            color: #4A332D;
            margin: 0;
        }

        .brand-subtitle {
            color: #718096;
            font-size: 12px;
            font-weight: 500;
            margin: 4px 0 0 0;
        }

        .badge-comprobante {
            background-color: #Fdf6f0;
            border: 1px solid #E2E8F0;
            padding: 6px 14px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            color: #8C5E47;
            font-weight: 700;
            font-size: 14px;
            display: inline-block;
            margin-top: 6px;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 28px;
        }

        .info-column {
            display: table-cell;
            width: 50%;
            background-color: #Fdf6f0;
            border: 1px solid #F0E6DF;
            padding: 16px;
        }

        .info-column.left {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            border-right: none;
        }

        .info-column.right {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .column-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #8C5E47;
            letter-spacing: 1px;
            margin-bottom: 8px;
            border-bottom: 1px solid #EADCD3;
            padding-bottom: 6px;
        }

        .info-text {
            font-size: 12.5px;
            color: #4A5568;
            margin: 4px 0;
        }

        .info-text strong {
            color: #4A332D;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-bottom: 28px;
        }

        .custom-table th {
            background-color: #4A332D;
            color: #ffffff;
            font-weight: 600;
            padding: 10px 14px;
            font-size: 11px;
            text-transform: uppercase;
        }

        .custom-table td {
            padding: 14px;
            border-bottom: 1px solid #EDF2F7;
            color: #2D3748;
            font-size: 12.5px;
        }

        .order-badge {
            font-weight: 700;
            color: #4A332D;
        }

        .status-pill {
            background-color: #Eef5Ff;
            color: #3B82F6;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .footer-grid {
            display: table;
            width: 100%;
            margin-top: 14px;
        }

        .footer-left {
            display: table-cell;
            width: 58%;
            vertical-align: bottom;
            padding-right: 30px;
        }

        .footer-right {
            display: table-cell;
            width: 42%;
            text-align: right;
            vertical-align: top;
        }

        .total-box {
            background-color: #4A332D;
            color: #ffffff;
            padding: 14px 18px;
            border-radius: 10px;
            width: 100%;
            text-align: right;
        }

        .total-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #D3C7C4;
            display: block;
            margin-bottom: 4px;
        }

        .total-val {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }

        .legal-notice {
            font-size: 10.5px;
            color: #718096;
            line-height: 1.6;
            margin: 0;
        }

    </style>
</head>
<body>

    <div class="invoice-card">
        <div class="top-brand-bar"></div>

        <div class="invoice-body">

            <div class="header-grid">
                <div class="header-left">
                    <h1 class="brand-title">MUEBLES QUINTO</h1>
                    <p class="brand-subtitle">Diseño Exclusivo y Carpintería de Alta Calidad</p>
                </div>
                <div class="header-right">
                    <div style="font-size: 10.5px; color: #718096; font-weight: 600; text-transform: uppercase;">Comprobante de Salida Oficial</div>
                    <div class="badge-comprobante">{{ $comprobante->numero_comprobante_digital }}</div>
                    <div style="font-size: 11px; color: #718096; margin-top: 6px;">
                        Emisión: <strong>{{ date('d/m/Y H:i', strtotime($comprobante->fecha_emision)) }}</strong>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-column left">
                    <div class="column-title">Datos del Cliente</div>
                    <div class="info-text">Receptor: <strong>{{ $comprobante->nombre_cliente }}</strong></div>
                    <div class="info-text">Estado financiero: <strong style="color: #16A34A;">Completamente Pagado</strong></div>
                </div>
                <div class="info-column right">
                    <div class="column-title">Detalles del Sistema</div>
                    <div class="info-text">Orden de Producción: <span class="order-badge">#{{ $comprobante->id_orden }}</span></div>
                    <div class="info-text">Estado interno: <span class="status-pill">Terminado</span></div>
                </div>
            </div>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 20%;">Código</th>
                        <th style="width: 60%;">Descripción de Bienes Fabricados</th>
                        <th style="width: 20%; text-align: right;">Estado de Cuenta</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-weight: 600; color: #718096;">OP-{{ str_pad($comprobante->id_orden, 4, '0', STR_PAD_LEFT) }}</td>
                        <td style="font-weight: 500; color: #2D3748;">{{ $comprobante->especificaciones_mueble }}</td>
                        <td style="text-align: right; font-weight: 700; color: #16A34A;">Liquidado (100%)</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer-grid">
                <div class="footer-left">
                    <p class="legal-notice">
                        Este documento oficial certifica que el mobiliario descrito anteriormente fue construido y verificado bajo los estándares de calidad de <strong>Muebles Quinto</strong>, y ha sido despachado sin presentar ningún tipo de saldo o gravamen pendiente de pago.
                    </p>
                </div>
                <div class="footer-right">
                    <div class="total-box">
                        <span class="total-label">Valor Total del Mueble</span>
                        <span class="total-val">${{ number_format($comprobante->valor_total_cotizado, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <table role="presentation" style="margin: 40px auto 0 auto; border-collapse: collapse;">
                <tr>
                    <td style="text-align: center; padding-bottom: 6px;">
                        <img src="{{ public_path('img/firma.png') }}" alt="Firma" style="width:180px;">
                    </td>
                </tr>
                <tr>
                    <td style="border-top: 1px solid #A0AEC0; padding-top: 8px; width: 200px; text-align: center; font-size: 11px; color: #718096;">
                        Entregado por (Muebles Quinto)
                    </td>
                </tr>
            </table>

        </div>
    </div>

</body>
</html>