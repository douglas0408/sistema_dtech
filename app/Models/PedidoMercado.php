<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PedidoMercado extends Model
{
    protected $table = 'pedidos_mercado';
    protected $fillable = [
        'cliente_id', 'valor_total', 'taxa_entrega', 'desconto', 'forma_pagamento',
        'troco_para', 'observacao', 'telefone', 'estado', 'motivo_estado',
        'endereco_texto', 'bairro', 'data_registro', 'endereco_id', 'tipo_entrega',
        'hash', 'transacao_id', 'status_pagamento', 'bairro_id', 'motoboy_id',
    ];
    public function itens() { return $this->hasMany(ItemPedidoMercado::class, 'pedido_id'); }
    public function cliente() { return $this->belongsTo(ClienteMercado::class, 'cliente_id'); }
    public function endereco() { return $this->belongsTo(EnderecoMercado::class, 'endereco_id'); }
    public function motoboy() { return $this->belongsTo(MotoboyMercado::class, 'motoboy_id'); }
}
