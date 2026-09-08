<?php
namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\Mesa;
use App\Models\PedidoAutoatendimento;
use App\Models\ItemPedidoAutoatendimento;

class PdvWorkspaceController extends Controller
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

	public function comandas()
	{
		try {
			$comandas = Pedido::query()
				->where(function ($w) {
					$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
				})
				->where(function ($w) {
					$w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
				})
				->whereNotNull('comanda')
				->where('comanda', '!=', '')
				->orderBy('comanda')
				->limit(300)
				->get();
			$lista = [];
			foreach ($comandas as $p) {
				$lista[] = $this->mapPedido($p);
			}
			return response()->json($lista, 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	public function autoatendimento()
	{
		try {
			$lista = [];
			$ids = [];

			$q = Pedido::query()
				->where(function ($w) {
					$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
				})
				->where(function ($w) {
					$w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
				});

			$pedidos = (clone $q)->where(function ($w) {
				$w->where(function ($x) {
					$x->whereNotNull('mesa_id')->where('mesa_id', '>', 0);
				})
				->orWhere('comanda', 'like', 'AA-%')
				->orWhere('referencia', 'like', 'AA-%')
				->orWhere('observacao', 'like', '%Autoatendimento%')
				->orWhere('observacao', 'like', '%SENHA%');
			})
			->orderBy('id', 'desc')
			->limit(300)
			->get();

			foreach ($pedidos as $p) {
				$ids[$p->id] = true;
				$lista[] = $this->mapPedido($p);
			}

			try {
				$aas = PedidoAutoatendimento::query()
					->where(function ($w) {
						$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
					})
					->where(function ($w) {
						$w->where('finalizado_atendimento', 1)
							->orWhere('finalizado_atendimento', true)
							->orWhere('status', 1)
							->orWhere('status', true);
					})
					->orderBy('id', 'desc')
					->limit(100)
					->get();
				foreach ($aas as $aa) {
					$ref = 'AA-'.($aa->senha ?: $aa->id);
					$ja = Pedido::where('referencia', 'AA-'.$aa->id)->orWhere('comanda', $ref)->first();
					if ($ja && isset($ids[$ja->id])) continue;
					if ($ja) {
						$ids[$ja->id] = true;
						$lista[] = $this->mapPedido($ja);
						continue;
					}
					$soma = 0; $cnt = 0;
					try {
						foreach (ItemPedidoAutoatendimento::where('pedido_autoatendimento_id', $aa->id)->get() as $it) {
							$soma += (float)$it->quantidade * (float)$it->valor;
							$cnt++;
						}
					} catch (\Throwable $e) {}
					$lista[] = [
						'id' => $aa->id,
						'origem' => 'aa',
						'comanda' => $ref,
						'mesa_id' => $aa->mesa_id,
						'mesa_nome' => 'Senha '.($aa->senha ?: $aa->id),
						'soma' => round($soma, 2),
						'valor' => round($soma, 2),
						'itens_count' => $cnt,
						'created_at' => (string)($aa->created_at ?? ''),
					];
				}
			} catch (\Throwable $e) {}

			return response()->json($lista, 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	public function detalhe($id)
	{
		try {
			$pedido = Pedido::find($id);
			$itensSrc = null;
			$comanda = '';
			$mesaId = null;
			$obs = '';
			$pedidoId = $id;

			if ($pedido) {
				$itensSrc = ItemPedido::where('pedido_id', $pedido->id)->get();
				$comanda = $pedido->comanda ?? '';
				$mesaId = $pedido->mesa_id;
				$obs = $pedido->observacao ?? '';
				$pedidoId = $pedido->id;
			} else {
				$aa = class_exists(PedidoAutoatendimento::class) ? PedidoAutoatendimento::find($id) : null;
				if (!$aa) {
					return response()->json(['erro' => 'Pedido nao encontrado'], 404);
				}
				$itensSrc = ItemPedidoAutoatendimento::where('pedido_autoatendimento_id', $aa->id)->get();
				$comanda = 'AA-'.($aa->senha ?: $aa->id);
				$mesaId = $aa->mesa_id;
				$obs = $aa->observacao ?? '';
				$pedidoId = $aa->id;
			}

			$itens = [];
			$total = 0.0;
			foreach ($itensSrc as $it) {
				$nome = 'Item';
				$produtoId = $it->produto_id ?? null;
				try {
					if ($it->produto) {
						$nome = $it->produto->nome ?? $nome;
						if (isset($it->produto->produto) && $it->produto->produto) {
							$nome = $it->produto->produto->nome ?? $nome;
						}
					}
				} catch (\Throwable $e) {}
				$qtd = (float)($it->quantidade ?? 1);
				$valor = (float)($it->valor ?? 0);
				$sub = $qtd * $valor;
				$total += $sub;
				$itens[] = [
					'id' => $it->id,
					'produto_id' => $produtoId,
					'nome' => $nome,
					'quantidade' => $qtd,
					'valor' => $valor,
					'subtotal' => $sub,
					'observacao' => $it->observacao ?? '',
				];
			}

			$mesaNome = '';
			try {
				if ($mesaId) {
					$m = Mesa::find($mesaId);
					$mesaNome = $m ? ($m->nome ?? '') : '';
				}
			} catch (\Throwable $e) {}

			return response()->json([
				'id' => $pedidoId,
				'comanda' => $comanda,
				'mesa_id' => $mesaId,
				'mesa_nome' => $mesaNome ?: ($comanda ? $comanda : 'QRCode'),
				'valor_total' => round($total, 2),
				'itens' => $itens,
				'observacao' => $obs,
			], 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	/** Itens no formato que o PDV (montarComanda) espera */
	public function apontar($id)
	{
		try {
			$det = $this->detalhe($id);
			$json = json_decode($det->getContent(), true);
			if (!is_array($json) || empty($json['itens'])) {
				return response()->json([], 200);
			}
			$out = [];
			foreach ($json['itens'] as $it) {
				$valor = (float)($it['valor'] ?? 0);
				$out[] = [
					'sabores' => [],
					'produto' => [
						'nome' => $it['nome'] ?? 'Item',
						'valor_venda' => $valor,
					],
					'valorAdicional' => 0,
					'maiorValor' => null,
					'produto_id' => $it['produto_id'] ?? $it['id'],
					'quantidade' => $it['quantidade'] ?? 1,
					'item_pedido' => $it['id'] ?? null,
					'pedido_id' => $json['id'] ?? $id,
				];
			}
			return response()->json($out, 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	private function mapPedido($p)
	{
		$soma = 0.0;
		$itensCount = 0;
		try {
			$rows = ItemPedido::where('pedido_id', $p->id)->get(['quantidade', 'valor']);
			$itensCount = $rows->count();
			foreach ($rows as $i) {
				$soma += (float)($i->quantidade ?? 0) * (float)($i->valor ?? 0);
			}
		} catch (\Throwable $e) {}

		$mesaNome = null;
		try {
			if ($p->mesa_id) {
				$m = Mesa::find($p->mesa_id);
				$mesaNome = $m ? ($m->nome ?? null) : null;
			}
		} catch (\Throwable $e) {}

		$comanda = $p->comanda ?? '';
		if (!$mesaNome && $comanda && stripos($comanda, 'AA-') === 0) {
			$mesaNome = 'Senha '.substr($comanda, 3);
		}

		return [
			'id' => $p->id,
			'comanda' => $comanda,
			'mesa_id' => $p->mesa_id,
			'mesa_nome' => $mesaNome,
			'soma' => round($soma, 2),
			'valor' => round($soma, 2),
			'itens_count' => $itensCount,
			'created_at' => (string)($p->created_at ?? ''),
		];
	}
}
