<?php
namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoQrcode;
use App\Models\ItemPedido;
use App\Models\ItemPedidoQrcode;
use App\Models\Mesa;
use App\Models\PedidoAutoatendimento;
use App\Models\ItemPedidoAutoatendimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PdvModulosLocalController extends Controller
{
	public function __construct()
	{
		$this->middleware(function ($request, $next) {
			if (!session('user_logged')) {
				return response()->json(['erro' => 'Nao autenticado'], 401);
			}
			return $next($request);
		});
	}

	private function abertos($q)
	{
		return $q->where(function ($w) {
			$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
		})->where(function ($w) {
			$w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
		});
	}

	public function qrcode()
	{
		try {
			$pedidos = PedidoQrcode::query()
				->where(function ($w) {
					$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
				})
				->where(function ($w) {
					$w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
				})
				->orderBy('id', 'desc')
				->limit(300)
				->get();
			$lista = [];
			foreach ($pedidos as $p) {
				$cmd = trim((string)($p->comanda ?? ''));
				if ($cmd !== '' && stripos($cmd, 'AA-') === 0) continue;
				$ref = trim((string)($p->referencia_cliente ?? $p->referencia ?? ''));
				$mesaAtiva = !empty($p->mesa_ativa);
				$obs = (string)($p->observacao ?? '');
				$ehQr = $mesaAtiva || $ref !== '' || stripos($cmd, 'QR-') === 0 || stripos($obs, '[QR]') !== false;
				if (!$ehQr) continue;
				$lista[] = $this->mapPedido($p, 'qr');
			}
			return response()->json(array_values($lista), 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	private function prontosAuto($q)
	{
		// Totem grava status=1 e finalizado_atendimento=1. No PDV ainda nao faturado = desativado 0.
		return $q->where(function ($w) {
			$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
		})->where(function ($w) {
			$w->where('finalizado_atendimento', 1)
				->orWhere('finalizado_atendimento', true)
				->orWhere('finalizado_atendimeto', 1)
				->orWhere('status', 1)
				->orWhere('status', true);
		});
	}

	public function autoatendimento()
	{
		try {
			$lista = [];
			$vistos = [];
			try {
				$pedidos = $this->prontosAuto(PedidoAutoatendimento::query())
					->orderBy('id', 'desc')->limit(300)->get();
				foreach ($pedidos as $p) {
					$lista[] = $this->mapPedido($p, 'auto');
					$vistos[$p->id] = true;
				}
			} catch (\Throwable $e) {}

			try {
				if (Schema::hasTable('pedidos_autoatendimento')) {
					$q = DB::table('pedidos_autoatendimento')
						->where(function ($w) {
							$w->where('desativado', 0)->orWhereNull('desativado');
						});
					$q->where(function ($w) {
						if (Schema::hasColumn('pedidos_autoatendimento', 'finalizado_atendimento')) {
							$w->where('finalizado_atendimento', 1)->orWhere('status', 1);
						} else {
							$w->where('status', 1);
						}
					});
					foreach ($q->orderBy('id', 'desc')->limit(300)->get() as $p) {
						if (isset($vistos[$p->id])) continue;
						$lista[] = $this->mapPedido($p, 'auto');
						$vistos[$p->id] = true;
					}
				}
			} catch (\Throwable $e) {}

			try {
				$extra = Pedido::withoutGlobalScopes()
					->where(function ($w) {
						$w->where('origem', 'auto')->orWhere('comanda', 'like', 'AA-%')
							->orWhere('observacao', 'like', '%Autoatendimento%');
					})
					->where(function ($w) {
						$w->where('desativado', 0)->orWhereNull('desativado');
					})
					->where(function ($w) {
						$w->where('status', 1)->orWhere('finalizado_atendimento', 1)->orWhere('finalizado_atendimeto', 1);
					})
					->orderBy('id', 'desc')->limit(300)->get();
				foreach ($extra as $p) {
					if (isset($vistos[$p->id])) continue;
					$lista[] = $this->mapPedido($p, 'auto');
					$vistos[$p->id] = true;
				}
			} catch (\Throwable $e) {}

			return response()->json(array_values($lista), 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	public function detalhe(Request $request, $id)
	{
		try {
			$tipo = (string)$request->get('tipo', '');
			$itensSrc = $this->coletarItensAuto($id);
			$aa = $this->acharAuto($id);
			if ($tipo === 'auto' || ($aa && count($itensSrc) > 0 && $tipo !== 'qrcode')) {
				$senha = '';
				try { $senha = $aa->senha ?? ''; } catch (\Throwable $e) {}
				$cmd = '';
				try { $cmd = $aa->comanda ?? ''; } catch (\Throwable $e) {}
				$itens = $this->serializaItens($itensSrc);
				$total = 0;
				foreach ($itens as $it) $total += (float)$it['subtotal'];
				return response()->json([
					'id' => (int)$id,
					'comanda' => $cmd ?: ('AA-'.($senha ?: $id)),
					'mesa_id' => null,
					'mesa_nome' => 'Senha '.($senha ?: $id),
					'mesa_ref' => $senha ?: $id,
					'valor_total' => round($total, 2),
					'soma' => round($total, 2),
					'valor' => round($total, 2),
					'itens' => $itens,
					'observacao' => (string)($aa->observacao ?? ''),
					'impresso' => $this->autoJaImpresso($id) ? 1 : 0,
					'indicar_mesa' => false,
					'tipo' => 'auto',
				], 200);
			}

			$pedido = null;
			try { $pedido = PedidoQrcode::find($id); } catch (\Throwable $e) {}
			if (!$pedido) {
				try { $pedido = Pedido::withoutGlobalScopes()->find($id); } catch (\Throwable $e) {}
			}
			if (!$pedido) return response()->json(['erro' => 'Pedido nao encontrado'], 404);

			$itensSrc = collect();
			try { $itensSrc = ItemPedidoQrcode::where('pedido_id', $pedido->id)->get(); } catch (\Throwable $e) {}
			if (!$itensSrc || count($itensSrc) == 0) {
				$itensSrc = ItemPedido::where('pedido_id', $pedido->id)->get();
			}
			$itens = $this->serializaItens($itensSrc);
			$total = 0;
			foreach ($itens as $it) $total += (float)$it['subtotal'];
			$mesaNome = $this->normalizaMesaNome(optional($pedido->mesa)->nome ?? '', $pedido->mesa_id);
			return response()->json([
				'id' => $pedido->id,
				'comanda' => $pedido->comanda ?? '',
				'mesa_id' => $pedido->mesa_id,
				'mesa_nome' => $mesaNome,
				'valor_total' => round($total, 2),
				'soma' => round($total, 2),
				'valor' => round($total, 2),
				'itens' => $itens,
				'observacao' => $pedido->observacao ?? '',
				'impresso' => $this->pedidoJaImpresso($pedido) ? 1 : 0,
				'indicar_mesa' => false,
			], 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	public function apontar($id)
	{
		try {
			return response()->json($this->itensParaPdv($id), 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	private function itensParaPdv($id)
	{
		$out = [];
		$aa = $this->acharAuto($id);
		$rows = $this->coletarItensAuto($id);
		if ($aa || count($rows) > 0) {
			foreach ($rows as $it) {
				$info = $this->infoItem($it);
				$out[] = [
					'sabores' => [],
					'produto' => ['nome' => $info['nome'], 'valor_venda' => $info['valor']],
					'valorAdicional' => $info['adicional'],
					'maiorValor' => null,
					'produto_id' => $info['produto_id'],
					'quantidade' => $info['qtd'],
					'item_pedido' => null,
					'pedido_id' => 0,
					'auto_id' => (int)$id,
				];
			}
			if ($out) return $out;
		}

		$pedido = null;
		try { $pedido = PedidoQrcode::find($id); } catch (\Throwable $e) {}
		if (!$pedido) {
			try { $pedido = Pedido::withoutGlobalScopes()->find($id); } catch (\Throwable $e) {}
		}
		if ($pedido) {
			$rows = collect();
			try { $rows = ItemPedidoQrcode::where('pedido_id', $pedido->id)->get(); } catch (\Throwable $e) {}
			if (!$rows || count($rows) == 0) {
				$rows = ItemPedido::where('pedido_id', $pedido->id)->get();
			}
			foreach ($rows as $it) {
				$info = $this->infoItem($it);
				$out[] = [
					'sabores' => [],
					'produto' => ['nome' => $info['nome'], 'valor_venda' => $info['valor']],
					'valorAdicional' => $info['adicional'],
					'maiorValor' => null,
					'produto_id' => $info['produto_id'],
					'quantidade' => $info['qtd'],
					'item_pedido' => $it->id,
					'pedido_id' => $pedido->id,
				];
			}
		}
		return $out;
	}

	public function contagens()
	{
		try {
			$comandas = 0; $qr = 0; $auto = 0;
			try {
				$comandas = $this->abertos(Pedido::query())
					->whereNotNull('comanda')->where('comanda', '!=', '')
					->where('comanda', 'not like', 'AA-%')
					->count();
			} catch (\Throwable $e) {}
			try {
				$qrJson = json_decode($this->qrcode()->getContent(), true);
				$qr = is_array($qrJson) && !isset($qrJson['erro']) ? count($qrJson) : 0;
			} catch (\Throwable $e) {}
			try {
				$autoJson = json_decode($this->autoatendimento()->getContent(), true);
				$auto = is_array($autoJson) && !isset($autoJson['erro']) ? count($autoJson) : 0;
			} catch (\Throwable $e) {}
			return response()->json([
				'ok' => true,
				'comandas' => (int)$comandas,
				'qrcode' => (int)$qr,
				'auto' => (int)$auto,
				'total' => (int)$comandas + (int)$qr + (int)$auto,
			], 200);
		} catch (\Throwable $e) {
			return response()->json(['ok' => false, 'total' => 0], 200);
		}
	}

	public function finalizarAuto($id)
	{
		try {
			$id = (int)$id;
			try {
				$aa = PedidoAutoatendimento::find($id);
				if ($aa) {
					try { $aa->desativado = 1; } catch (\Throwable $e) {}
					try { $aa->status = 1; } catch (\Throwable $e) {}
					try { $aa->finalizado_atendimento = 1; } catch (\Throwable $e) {}
					try { $aa->finalizado_atendimeto = 1; } catch (\Throwable $e) {}
					try { $aa->save(); } catch (\Throwable $e) {}
				}
			} catch (\Throwable $e) {}

			try {
				if (Schema::hasTable('pedidos_autoatendimento')) {
					$upd = ['status' => 1, 'desativado' => 1];
					if (Schema::hasColumn('pedidos_autoatendimento', 'finalizado_atendimento')) {
						$upd['finalizado_atendimento'] = 1;
					}
					DB::table('pedidos_autoatendimento')->where('id', $id)->update($upd);
				}
			} catch (\Throwable $e) {}

			try {
				Pedido::withoutGlobalScopes()
					->where(function ($w) use ($id) {
						$w->where('id', $id)->orWhere('comanda', 'AA-'.$id)->orWhere('comanda', 'like', 'AA-'.$id);
					})
					->where(function ($w) {
						$w->where('origem', 'auto')->orWhere('comanda', 'like', 'AA-%')
							->orWhere('observacao', 'like', '%[AA]%')
							->orWhere('observacao', 'like', '%Autoatendimento%');
					})
					->update(['status' => 1, 'desativado' => 1]);
			} catch (\Throwable $e) {}

			return response()->json(['ok' => true], 200);
		} catch (\Throwable $e) {
			return response()->json(['ok' => false, 'erro' => $e->getMessage()], 200);
		}
	}

	public function finalizarQr($id)
	{
		try {
			$id = (int)$id;
			try {
				$p = PedidoQrcode::find($id);
				if ($p) {
					try { $p->desativado = 1; } catch (\Throwable $e) {}
					try { $p->status = 1; } catch (\Throwable $e) {}
					try { $p->save(); } catch (\Throwable $e) {}
				}
			} catch (\Throwable $e) {}
			try {
				Pedido::withoutGlobalScopes()
					->where('id', $id)
					->where(function ($w) {
						$w->where('origem', 'qrcode')->orWhere('comanda', 'like', 'QR-%')
							->orWhere('observacao', 'like', '%[QR]%')
							->orWhere('mesa_ativa', 1);
					})
					->update(['status' => 1, 'desativado' => 1]);
			} catch (\Throwable $e) {}
			try {
				Pedido::withoutGlobalScopes()->where('id', $id)->update(['status' => 1, 'desativado' => 1]);
			} catch (\Throwable $e) {}
			return response()->json(['ok' => true], 200);
		} catch (\Throwable $e) {
			return response()->json(['ok' => false, 'erro' => $e->getMessage()], 200);
		}
	}

	public function marcarImpresso($id)
	{
		try {
			$id = (int)$id;
			foreach ([PedidoQrcode::class, PedidoAutoatendimento::class] as $cls) {
				try {
					$p = $cls::find($id);
					if ($p) { $p->imprimir = 1; $p->save(); }
				} catch (\Throwable $e) {}
			}
			try { Pedido::withoutGlobalScopes()->where('id', $id)->update(['imprimir' => 1]); } catch (\Throwable $e) {}
			try {
				if (Schema::hasTable('pedidos_autoatendimento')) {
					DB::table('pedidos_autoatendimento')->where('id', $id)->update(['imprimir' => 1]);
				}
			} catch (\Throwable $e) {}
			try { ItemPedidoQrcode::where('pedido_id', $id)->update(['impresso' => 1]); } catch (\Throwable $e) {}
			try { ItemPedidoAutoatendimento::where('pedido_autoatendimento_id', $id)->update(['impresso' => 1]); } catch (\Throwable $e) {}
			try { ItemPedidoAutoatendimento::where('pedido_id', $id)->update(['impresso' => 1]); } catch (\Throwable $e) {}
			try { ItemPedido::where('pedido_id', $id)->update(['impresso' => 1]); } catch (\Throwable $e) {}
		} catch (\Throwable $e) {}
		return response()->json(['ok' => true, 'impresso' => true], 200);
	}

	private function acharAuto($id)
	{
		try {
			$aa = PedidoAutoatendimento::find($id);
			if ($aa) return $aa;
		} catch (\Throwable $e) {}
		try {
			if (Schema::hasTable('pedidos_autoatendimento')) {
				$row = DB::table('pedidos_autoatendimento')->where('id', $id)->first();
				if ($row) return $row;
			}
		} catch (\Throwable $e) {}
		try {
			$p = Pedido::withoutGlobalScopes()
				->where('id', $id)
				->where(function ($w) {
					$w->where('origem', 'auto')->orWhere('comanda', 'like', 'AA-%')
						->orWhere('observacao', 'like', '%Autoatendimento%');
				})->first();
			if ($p) return $p;
		} catch (\Throwable $e) {}
		return null;
	}

	private function coletarItensAuto($id)
	{
		$mapa = [];
		$add = function ($rows) use (&$mapa) {
			foreach ($rows as $it) {
				$key = isset($it->id) ? ('id-'.$it->id) : spl_object_hash($it);
				$mapa[$key] = $it;
			}
		};
		try { $add(ItemPedidoAutoatendimento::with('produto')->where('pedido_autoatendimento_id', $id)->get()); } catch (\Throwable $e) {}
		try { $add(ItemPedidoAutoatendimento::with('produto')->where('pedido_id', $id)->get()); } catch (\Throwable $e) {}
		try {
			if (Schema::hasTable('item_pedidos_autoatendimento')) {
				$add(DB::table('item_pedidos_autoatendimento')->where(function ($w) use ($id) {
					$w->where('pedido_autoatendimento_id', $id)->orWhere('pedido_id', $id);
				})->get());
			}
		} catch (\Throwable $e) {}
		return array_values($mapa);
	}

	private function infoItem($it)
	{
		$nome = 'Item';
		$valor = 0.0;
		$qtd = 1.0;
		$produtoId = null;
		$adicional = 0.0;
		try { $qtd = (float)($it->quantidade ?? 1); if ($qtd <= 0) $qtd = 1; } catch (\Throwable $e) {}
		try { $valor = (float)($it->valor ?? 0); } catch (\Throwable $e) {}
		try { $produtoId = $it->produto_id ?? null; } catch (\Throwable $e) {}
		try {
			if (!empty($it->produto)) {
				$nome = $it->produto->nome ?? $nome;
				if ($valor <= 0) $valor = (float)($it->produto->valor_venda ?? $it->produto->valor ?? 0);
				if (!$produtoId) $produtoId = $it->produto->id ?? null;
				if (isset($it->produto->produto) && $it->produto->produto) {
					$nome = $it->produto->produto->nome ?? $nome;
					if ($valor <= 0) $valor = (float)($it->produto->produto->valor_venda ?? 0);
					if (!$produtoId) $produtoId = $it->produto->produto->id ?? null;
				}
			}
		} catch (\Throwable $e) {}
		if (($valor <= 0 || $nome === 'Item') && $produtoId) {
			try {
				$pr = \App\Models\Produto::find($produtoId);
				if ($pr) {
					if ($nome === 'Item') $nome = $pr->nome ?: $nome;
					if ($valor <= 0) $valor = (float)($pr->valor_venda ?? 0);
				}
			} catch (\Throwable $e) {}
			if ($valor <= 0 || $nome === 'Item') {
				try {
					if (class_exists('\\App\\Models\\ProdutoDelivery')) {
						$pd = \App\Models\ProdutoDelivery::with('produto')->find($produtoId);
						if ($pd) {
							if ($valor <= 0) $valor = (float)($pd->valor ?? 0);
							if ($pd->produto) {
								if ($nome === 'Item') $nome = $pd->produto->nome ?: $nome;
								if ($valor <= 0) $valor = (float)($pd->produto->valor_venda ?? 0);
								$produtoId = $pd->produto->id ?? $produtoId;
							}
						}
					}
				} catch (\Throwable $e) {}
			}
		}
		try {
			if (isset($it->itensAdicionais)) {
				foreach ($it->itensAdicionais as $a) {
					$adicional += (float)($a->adicional->valor ?? $a->valor ?? 0) * (float)($a->quantidade ?? 1);
				}
			}
		} catch (\Throwable $e) {}
		return [
			'nome' => $nome,
			'valor' => $valor + $adicional,
			'adicional' => $adicional,
			'qtd' => $qtd,
			'produto_id' => $produtoId,
			'subtotal' => ($valor + $adicional) * $qtd,
			'observacao' => (string)($it->observacao ?? ''),
		];
	}

	private function serializaItens($rows)
	{
		$itens = [];
		foreach ($rows as $it) {
			$info = $this->infoItem($it);
			$itens[] = [
				'id' => $it->id ?? null,
				'produto_id' => $info['produto_id'],
				'nome' => $info['nome'],
				'quantidade' => $info['qtd'],
				'valor' => $info['valor'],
				'subtotal' => $info['subtotal'],
				'observacao' => $info['observacao'],
			];
		}
		return $itens;
	}

	private function normalizaMesaNome($nome, $fallback = '')
	{
		$s = trim((string)$nome);
		$s = preg_replace('/^mesa\s+/i', '', $s);
		$s = trim((string)$s);
		if ($s === '') $s = trim((string)$fallback);
		$s = preg_replace('/^mesa\s+/i', '', $s);
		$s = trim((string)$s);
		if ($s === '') return '';
		return 'MESA '.mb_strtoupper($s, 'UTF-8');
	}

	private function somaItensPedido($p, $tipo = '')
	{
		$id = is_object($p) ? ($p->id ?? 0) : 0;
		if ($tipo === 'auto') {
			$soma = 0; $cnt = 0;
			foreach ($this->coletarItensAuto($id) as $it) {
				$info = $this->infoItem($it);
				$soma += $info['subtotal'];
				$cnt++;
			}
			return [round($soma, 2), $cnt];
		}
		$soma = 0.0; $itensCount = 0; $rows = collect();
		try {
			if ($tipo === 'qr') {
				$rows = ItemPedidoQrcode::where('pedido_id', $id)->get();
			}
			if (!$rows || count($rows) == 0) {
				$rows = ItemPedido::where('pedido_id', $id)->get();
			}
			foreach ($rows as $i) {
				$info = $this->infoItem($i);
				$soma += $info['subtotal'];
				$itensCount++;
			}
		} catch (\Throwable $e) {}
		return [round($soma, 2), (int)$itensCount];
	}

	private function mapPedido($p, $tipo = '')
	{
		list($soma, $itensCount) = $this->somaItensPedido($p, $tipo);
		$mesaNome = null;
		if ($tipo === 'auto') {
			$senha = '';
			try { $senha = $p->senha ?? ''; } catch (\Throwable $e) {}
			$cmd = '';
			try { $cmd = $p->comanda ?? ''; } catch (\Throwable $e) {}
			$mesaNome = 'Senha '.($senha ?: preg_replace('/^AA-/i', '', (string)$cmd) ?: $p->id);
		} else {
			try {
				if (!empty($p->mesa_id)) {
					$m = Mesa::find($p->mesa_id);
					$base = $m ? ($m->nome ?? $m->id) : $p->mesa_id;
					$mesaNome = $this->normalizaMesaNome($base, $p->mesa_id);
				}
			} catch (\Throwable $e) {}
			if ($tipo === 'qr' && !$mesaNome) {
				$mesaNome = $this->normalizaMesaNome($p->comanda ?? '', $p->id);
			}
		}
		$jaImp = false;
		try { $jaImp = $this->pedidoJaImpresso($p); } catch (\Throwable $e) {}
		return [
			'id' => $p->id,
			'comanda' => $p->comanda ?? '',
			'mesa_id' => $p->mesa_id ?? null,
			'mesa_nome' => $mesaNome,
			'soma' => $soma,
			'valor' => $soma,
			'valor_total' => $soma,
			'itens_count' => $itensCount,
			'tipo' => $tipo,
			'impresso' => $jaImp ? 1 : 0,
			'indicar_mesa' => false,
		];
	}

	private function pedidoJaImpresso($p)
	{
		try {
			if (!empty($p->imprimir) && $p->imprimir != 0 && $p->imprimir !== '0') return true;
		} catch (\Throwable $e) {}
		$id = is_object($p) ? ($p->id ?? 0) : 0;
		return $this->autoJaImpresso($id);
	}

	private function autoJaImpresso($id)
	{
		try {
			if (class_exists(ItemPedidoQrcode::class) && ItemPedidoQrcode::where('pedido_id', $id)->where('impresso', 1)->exists()) return true;
		} catch (\Throwable $e) {}
		try {
			if (ItemPedidoAutoatendimento::where('pedido_autoatendimento_id', $id)->where('impresso', 1)->exists()) return true;
			if (ItemPedidoAutoatendimento::where('pedido_id', $id)->where('impresso', 1)->exists()) return true;
		} catch (\Throwable $e) {}
		try {
			if (ItemPedido::where('pedido_id', $id)->where('impresso', 1)->exists()) return true;
		} catch (\Throwable $e) {}
		return false;
	}
}
