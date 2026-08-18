<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AtivarClienteMercado extends Mailable
{
    use Queueable, SerializesModels;
    public $cliente;
    public $link;

    public function __construct($cliente, $link)
    {
        $this->cliente = $cliente;
        $this->link = $link;
    }

    public function build()
    {
        return $this->subject('Ative sua conta — Mercado')
            ->view('mail.ativar_cliente_mercado');
    }
}
