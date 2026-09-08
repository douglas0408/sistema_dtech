<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedidoAutoatendimento extends Model
{
	protected $table = 'item_pedidos_autoatendimento';

	protected $fillable = [
		'pedido_autoatendimento_id', 'produto_id', 'quantidade', 'status',
		'tamanho_pizza_id', 'observacao', 'valor', 'impresso', 'usuario_id',
	];

	public function pedido()
	{
		return $this->belongsTo(PedidoAutoatendimento::class, 'pedido_autoatendimento_id');
	}

	public function produto()
	{
		return $this->belongsTo(Produto::class, 'produto_id');
	}

	public function tamanho()
	{
		return $this->belongsTo(TamanhoPizza::class, 'tamanho_pizza_id');
	}

	public function itensAdicionais()
	{
		return $this->hasMany(ItemPedidoComplementoAutoatendimento::class, 'item_pedido_autoatendimento_id', 'id');
	}

	public function sabores()
	{
		return $this->hasMany(ItemPizzaPedidoAutoatendimento::class, 'item_pedido_autoatendimento_id', 'id');
	}

	public function nomeDoProduto()
	{
		$nome = 'Item';
		try {
			if ($this->produto) $nome = $this->produto->nome;
		} catch (\Throwable $e) {}
		if ($this->observacao != '') $nome .= ' | obs: '.$this->observacao;
		return $nome;
	}
}
