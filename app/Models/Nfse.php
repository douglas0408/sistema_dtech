<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nfse extends Model
{
    protected $table = 'nfses';

    protected $fillable = [
        'ordem_servico_id', 'cliente_id', 'numero', 'serie', 'codigo_verificacao', 'chave',
        'status', 'valor_servicos', 'valor_deducoes', 'base_calculo', 'aliquota_iss',
        'valor_iss', 'valor_liquido', 'iss_retido', 'ambiente', 'discriminacao',
        'payload_json', 'xml', 'protocolo', 'mensagem', 'data_emissao',
    ];

    public function ordemServico()
    {
        return $this->belongsTo(OrdemServico::class, 'ordem_servico_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function statusLabel()
    {
        $map = [
            'rascunho' => 'Rascunho',
            'pendente_envio' => 'Pendente de envio',
            'autorizada' => 'Autorizada',
            'rejeitada' => 'Rejeitada',
            'cancelada' => 'Cancelada',
        ];
        return $map[$this->status] ?? $this->status;
    }
}
