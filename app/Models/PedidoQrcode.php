<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoQrcode extends Model
{
	protected $table = 'pedidos';

	protected $fillable = [
		'comanda', 'status', 'desativado', 'observacao', 'rua', 'numero', 'bairro_id',
		'referencia', 'telefone', 'nome', 'mesa_id', 'referencia_cliete', 'mesa_ativa',
		'fechar_mesa', 'imprimir', 'finalizado_atendimeto', 'origem'
	];

	protected static function boot()
	{
		parent::boot();
		static::addGlobalScope('origem_qr', function ($q) {
			if (!Pedido::tabelaTemOrigem()) {
				$q->where(function ($w) {
					$w->where('comanda', 'like', 'QR-%')
						->orWhere('observacao', 'like', '%[QR]%');
				});
				return;
			}
			$q->where('origem', 'qrcode');
		});
		static::creating(function ($m) {
			$m->origem = 'qrcode';
			if (empty($m->observacao) || stripos((string)$m->observacao, '[QR]') === false) {
				$m->observacao = trim('[QR] '.(string)$m->observacao);
			}
			if (empty($m->comanda) || stripos((string)$m->comanda, 'QR-') !== 0) {
				$m->comanda = 'QR-'.($m->mesa_id ?: uniqid());
			}
		});
	}

	public function itens()
	{
		return $this->hasMany(ItemPedidoQrcode::class, 'pedido_id', 'id');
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
						$total += (float)($a->adicional->valor ?? 0) * (float)$i->quantidade;
					}
				}
			} catch (\Throwable $e) {}
		}
		return $total;
	}
}
