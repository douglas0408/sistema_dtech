<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ItemPedidoMercado extends Model
{
    protected $table = 'item_pedidos_mercado';
    protected $fillable = ['pedido_id','produto_mercado_id','nome_produto','quantidade','valor','observacao','status'];
    public function produto() { return $this->belongsTo(ProdutoMercado::class, 'produto_mercado_id'); }
}
