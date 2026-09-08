<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedidoComplementoAutoatendimento extends Model
{
	protected $table = 'item_pedido_complementos_autoatendimento';

	protected $fillable = [
		'item_pedido_autoatendimento_id', 'complemento_id', 'quantidade',
	];

	public function adicional()
	{
		return $this->belongsTo(ComplementoDelivery::class, 'complemento_id');
	}

	public function item()
	{
		return $this->belongsTo(ItemPedidoAutoatendimento::class, 'item_pedido_autoatendimento_id');
	}
}
