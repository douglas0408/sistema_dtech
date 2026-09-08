<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FechamentoConferencia extends Model
{
	protected $table = 'fechamento_conferencias';

	protected $fillable = [
		'abertura_id', 'usuario_id', 'itens_json',
		'valor_sistema', 'valor_informado', 'diferenca', 'fundo_caixa'
	];

	public function itens(){
		$j = json_decode($this->itens_json ?: '[]', true);
		return is_array($j) ? $j : [];
	}
}
