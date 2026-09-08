<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoAutoatendimento extends Model
{
	protected $table = 'pedidos_autoatendimento';

	protected $fillable = [
		'comanda', 'mesa_id', 'status', 'desativado', 'observacao',
		'rua', 'numero', 'bairro_id', 'referencia', 'telefone', 'nome',
		'fechar_mesa', 'referencia_cliente', 'mesa_ativa', 'imprimir',
		'finalizado_atendimento', 'senha',
	];

	public function itens()
	{
		return $this->hasMany(ItemPedidoAutoatendimento::class, 'pedido_autoatendimento_id', 'id');
	}

	public function mesa()
	{
		return $this->belongsTo(Mesa::class, 'mesa_id');
	}

	public function itensPendentes()
	{
		$cont = 0;
		try {
			foreach ($this->itens as $i) {
				if (!$i->status) $cont++;
			}
		} catch (\Throwable $e) {}
		return $cont;
	}

	public function somaItems()
	{
		$total = 0;
		foreach ($this->itens as $i) {
			$total += (float)$i->quantidade * (float)$i->valor;
			try {
				if (count($i->itensAdicionais) > 0) {
					foreach ($i->itensAdicionais as $a) {
						$total += (float)($a->adicional->valor ?? 0) * (float)$i->quantidade * (float)($a->quantidade ?? 1);
					}
				}
			} catch (\Throwable $e) {}
		}
		return $total;
	}
}
