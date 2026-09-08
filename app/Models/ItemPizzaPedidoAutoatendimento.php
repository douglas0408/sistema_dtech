<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPizzaPedidoAutoatendimento extends Model
{
	protected $table = 'item_pizza_pedidos_autoatendimento';

	protected $fillable = [
		'item_pedido', 'sabor_id'
	];

	public function produto()
	{
		return $this->belongsTo(ProdutoDelivery::class, 'sabor_id');
	}
}
