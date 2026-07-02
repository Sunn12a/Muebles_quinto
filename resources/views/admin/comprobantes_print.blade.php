<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante_{{ $comprobante->numero_comprobante_digital }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #2D3748;
            background-color: #F8FAFC;
            margin: 0;
            padding: 40px 20px;
            font-size: 14px;
            line-height: 1.5;
        }

        .invoice-card {
            max-width: 850px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            position: relative;
        }

        /* Detalle estético superior que simula el estilo del sistema */
        .top-brand-bar {
            height: 6px;
            background: linear-gradient(90deg, #4A332D 0%, #8C5E47 100%);
        }

        .invoice-body {
            padding: 40px;
        }

        .header-grid {
            display: table;
            width: 100%;
            margin-bottom: 32px;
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
            font-size: 26px;
            font-weight: 800;
            color: #4A332D;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            color: #718096;
            font-size: 13px;
            font-weight: 500;
            margin: 4px 0 0 0;
        }

        .badge-comprobante {
            background-color: #Fdf6f0;
            border: 1px solid #E2E8F0;
            padding: 6px 14px;
            border-radius: 8px;
            font-family: monospace;
            color: #8C5E47;
            font-weight: 700;
            font-size: 15px;
            display: inline-block;
            margin-top: 6px;
        }

        /* Bloques de información organizados como los Kpis superiores */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 32px;
            border-collapse: separate;
            border-spacing: 16px 0;
            margin-left: -16px;
            margin-right: -16px;
        }

        .info-column {
            display: table-cell;
            width: 50%;
            background: #Fdf6f0; /* Fondo beige suave usado en tus bloques */
            border: 1px solid #F0E6DF;
            padding: 20px;
            border-radius: 12px;
            vertical-align: top;
        }

        .column-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #8C5E47;
            letter-spacing: 1px;
            margin-bottom: 10px;
            border-bottom: 1px solid #EADCD3;
            padding-bottom: 6px;
        }

        .info-text {
            font-size: 13.5px;
            color: #4A5568;
            margin: 4px 0;
        }

        .info-text strong {
            color: #4A332D;
        }

        /* Diseño de Tabla Idéntico a tu Panel Principal */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-bottom: 32px;
        }

        .custom-table th {
            background-color: #4A332D;
            color: #ffffff;
            font-weight: 600;
            padding: 12px 16px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .custom-table th:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        .custom-table th:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .custom-table td {
            padding: 18px 16px;
            border-bottom: 1px solid #EDF2F7;
            color: #2D3748;
            font-size: 14px;
        }

        .order-badge {
            font-weight: 700;
            color: #4A332D;
        }

        .status-pill {
            background-color: #Eef5Ff;
            color: #3B82F6;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        /* Sección de Cierre y Totales */
        .footer-grid {
            display: table;
            width: 100%;
            margin-top: 16px;
        }

        .footer-left {
            display: table-cell;
            width: 60%;
            vertical-align: bottom;
            padding-right: 40px;
        }

        .footer-right {
            display: table-cell;
            width: 40%;
            text-align: right;
            vertical-align: top;
        }

        .total-box {
            background-color: #4A332D;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            display: inline-block;
            width: 100%;
            box-sizing: border-box;
            text-align: right;
        }

        .total-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #D3C7C4;
            display: block;
            margin-bottom: 4px;
        }

        .total-val {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
        }

        .legal-notice {
            font-size: 12px;
            color: #718096;
            line-height: 1.6;
            margin: 0;
        }

        .signatures-container {
            margin-top: 50px;
            width: 100%;
            display: table;
        }

        .signature-line {
            display: table-cell;
            width: 50%;
            text-align: center;
            font-size: 12px;
            color: #718096;
            padding-top: 40px;
        }
        
        .signature-line span {
            border-top: 1px solid #A0AEC0;
            padding-top: 8px;
            width: 200px;
            display: inline-block;
        }

        /* Ajustes específicos para cuando se mande a la Impresora o PDF */
        @media print {
            body {
                background-color: #ffffff;
                padding: 0;
            }
            .invoice-card {
                border: none;
                box-shadow: none;
                border-radius: 0;
            }
            .custom-table th {
                background-color: #4A332D !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .info-column {
                background-color: #Fdf6f0 !important;
                border: 1px solid #F0E6DF !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .total-box {
                background-color: #4A332D !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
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
                    <div style="font-size: 12px; color: #718096; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Comprobante de Salida Oficial</div>
                    <div class="badge-comprobante">{{ $comprobante->numero_comprobante_digital }}</div>
                    <div style="font-size: 12px; color: #718096; margin-top: 6px;">
                        Emisión: <strong>{{ date('d/m/Y H:i', strtotime($comprobante->fecha_emision)) }}</strong>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-column">
                    <div class="column-title">Datos del Cliente</div>
                    <div class="info-text">Receptor: <strong>{{ $comprobante->nombre_cliente }}</strong></div>
                    <div class="info-text">Estado financiero: <strong style="color: #16A34A;">Completamente Pagado ✓</strong></div>
                </div>
                <div class="info-column">
                    <div class="column-title">Detalles del Sistema</div>
                    <div class="info-text">Orden de Producción: <strong class="order-badge">#{{ $comprobante->id_orden }}</strong></div>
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

            <div class="signatures-container" style="margin-top:40px; text-align: center;">
                <div style="display:inline-flex; flex-direction:column; align-items:center; gap:8px;">
                    <img src="{{ asset('img/firma.png') }}" alt="Firma" style="max-width:220px; height:auto; display:block;">
                    <span style="border-top:1px solid #A0AEC0; padding-top:8px; width:220px; display:block; text-align:center; color:#718096;">Entregado por (Muebles Quinto)</span>
                </div>
            </div>

        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>