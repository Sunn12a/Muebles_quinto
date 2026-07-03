<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ComprobanteEmitidoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $comprobante;
    protected string $pdfContent;

    /**
     * @param object $comprobante  Fila con los datos del comprobante, la orden y el cliente
     * @param string $pdfContent   Contenido binario del PDF ya renderizado
     */
    public function __construct($comprobante, string $pdfContent)
    {
        $this->comprobante = $comprobante;
        $this->pdfContent  = $pdfContent;
    }

    public function build()
    {
        return $this->subject('Tu comprobante de compra - Muebles Quinto (' . $this->comprobante->numero_comprobante_digital . ')')
            ->view('emails.comprobante_emitido')
            ->attachData(
                $this->pdfContent,
                'Comprobante_' . $this->comprobante->numero_comprobante_digital . '.pdf',
                ['mime' => 'application/pdf']
            );
    }
}
