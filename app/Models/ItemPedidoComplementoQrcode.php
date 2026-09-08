<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedidoComplementoQrcode extends Model
{
	protected $table = 'item_pedido_complementos_qrcode';

	protected $fillable = [
		'item_pedido', 'complemento_id', 'quantidade'
	];

	public function adicional()
	{
		return $this->belongsTo(ComplementoDelivery::class, 'complemento_id');
	}
}
