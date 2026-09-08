<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdutoDeliveryItemRemover extends Model
{
	protected $table = 'produto_delivery_itens_remover';

	protected $fillable = [
		'produto_delivery_id', 'nome'
	];

	public function produto(){
		return $this->belongsTo(ProdutoDelivery::class, 'produto_delivery_id');
	}
}
