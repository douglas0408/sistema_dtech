<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedidoQrcode extends Model
{
	protected $table = 'item_pedidos_qrcode';

	protected $fillable = [
		'pedido_id', 'produto_id', 'quantidade', 'status', 'tamanho_pizza_id',
		'observacao', 'valor', 'impresso', 'usuario_id', 'lote_token',
		'enviado_cozinha_at', 'eh_reforco'
	];

	public function pedido()
	{
		return $this->belongsTo(PedidoQrcode::class, 'pedido_id');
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
		return $this->hasMany(ItemPedidoComplementoQrcode::class, 'item_pedido', 'id');
	}

	public function sabores()
	{
		return $this->hasMany(ItemPizzaPedidoQrcode::class, 'item_pedido', 'id');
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
