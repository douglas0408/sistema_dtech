<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URIs excluidas da verificacao CSRF.
     * @var array
     */
    protected $except = [
        // QZ Tray
        'frenteCaixa/qz/sign',
        'frenteCaixa/qz/gerarCertificado',
        'qz/*',
        'qz/sign',
        'atendimento/qz/sign',
        // App Garcom (com e sem barra inicial)
        'garcom/api',
        'garcom/api/*',
        'garcom/*',
        '/garcom/api',
        '/garcom/api/*',
        '/garcom/*',
    ];
}
