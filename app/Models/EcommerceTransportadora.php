<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcommerceTransportadora extends Model
{
	protected $table = 'ecommerce_transportadoras';

	protected $fillable = [
		'nome', 'valor', 'prazo_dias', 'ativo', 'ordem',
	];

	protected $casts = [
		'ativo' => 'boolean',
		'valor' => 'float',
	];
}
