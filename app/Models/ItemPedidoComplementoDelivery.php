<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedidoComplementoDelivery extends Model
{
    protected $fillable = [
		'item_pedido_id', 'complemento_id', 'quantidade', 'valor'
	];

	public function adicional(){
        return $this->belongsTo(ComplementoDelivery::class, 'complemento_id');
    }

	public function valorCobrado(){
		if(array_key_exists('valor', $this->attributes) && $this->attributes['valor'] !== null && $this->attributes['valor'] !== ''){
			return (float)$this->attributes['valor'];
		}
		return (float)($this->adicional->valor ?? 0);
	}
}
