<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comprobante de compra - Muebles Quinto</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f1ee; font-family: Arial, Helvetica, sans-serif; color:#2D3748;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f1ee; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">

                    {{-- Barra superior de marca --}}
                    <tr>
                        <td style="height:6px; background-color:#8C5E47; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>

                    {{-- Encabezado --}}
                    <tr>
                        <td style="padding:36px 40px 12px 40px; text-align:center;">
                            <h1 style="margin:0; font-size:22px; font-weight:800; color:#4A332D; letter-spacing:-0.5px;">MUEBLES QUINTO</h1>
                            <p style="margin:6px 0 0 0; font-size:13px; color:#8C5E47; font-weight:600;">Diseño Exclusivo y Carpintería de Alta Calidad</p>
                        </td>
                    </tr>

                    {{-- Cuerpo del mensaje --}}
                    <tr>
                        <td style="padding:16px 40px 8px 40px;">
                            <p style="font-size:15px; line-height:1.7; margin:0 0 16px 0;">
                                Hola <strong>{{ $comprobante->nombre_cliente }}</strong>,
                            </p>
                            <p style="font-size:15px; line-height:1.7; margin:0 0 16px 0;">
                                ¡Gracias por confiar en nosotros! Queremos contarte que tu mueble ya fue entregado
                                y su pago quedó completamente registrado en nuestro sistema. Adjunto a este
                                correo encontrarás el <strong>comprobante de salida oficial</strong> de tu compra,
                                listo para que lo guardes como respaldo.
                            </p>
                        </td>
                    </tr>

                    {{-- Tarjeta con resumen --}}
                    <tr>
                        <td style="padding:8px 40px 24px 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#Fdf6f0; border:1px solid #F0E6DF; border-radius:12px;">
                                <tr>
                                    <td style="padding:20px 22px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="font-size:12px; color:#8C5E47; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; padding-bottom:4px;">N.° de comprobante</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:16px; color:#4A332D; font-weight:700; font-family: 'Courier New', monospace; padding-bottom:14px;">{{ $comprobante->numero_comprobante_digital }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px; color:#4A5568; padding-bottom:4px;">
                                                    Orden de producción: <strong style="color:#4A332D;">#{{ $comprobante->id_orden }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px; color:#4A5568; padding-bottom:4px;">
                                                    Fecha de emisión: <strong style="color:#4A332D;">{{ date('d/m/Y H:i', strtotime($comprobante->fecha_emision)) }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size:13px; color:#4A5568;">
                                                    Valor total: <strong style="color:#16A34A;">${{ number_format($comprobante->valor_total_cotizado, 0, ',', '.') }}</strong>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Cierre --}}
                    <tr>
                        <td style="padding:0 40px 32px 40px;">
                            <p style="font-size:14px; line-height:1.7; margin:0 0 8px 0; color:#4A5568;">
                                Si tienes alguna pregunta sobre tu pedido o necesitas otra copia de este documento,
                                simplemente responde a este correo y con gusto te ayudaremos.
                            </p>
                            <p style="font-size:14px; line-height:1.7; margin:16px 0 0 0; color:#4A5568;">
                                Con aprecio,<br>
                                <strong style="color:#4A332D;">El equipo de Muebles Quinto</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Pie --}}
                    <tr>
                        <td style="background-color:#f7fafc; padding:18px 40px; border-top:1px solid #edf2f7; text-align:center;">
                            <p style="margin:0; font-size:11px; color:#a0aec0; line-height:1.6;">
                                Este es un mensaje automático generado al emitir tu comprobante de salida.
                                Por favor no compartas este correo ni el PDF adjunto con terceros.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
