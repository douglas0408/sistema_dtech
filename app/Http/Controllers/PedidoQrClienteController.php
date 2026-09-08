<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesa;
use App\Models\PedidoQrcode as Pedido;
use App\Models\ItemPedidoQrcode as ItemPedido;
use App\Models\Produto;

class PedidoQrClienteController extends Controller
{
	const LOCK = '[QR-LOCK]';

	private function sessaoOk()
	{
		return session('qr_mesa_id') && session('qr_token');
	}

	private function recusar($msg = null, $code = 403)
	{
		if (request()->ajax() || request()->wantsJson()) {
			return response()->json(['erro' => $msg ?: 'Escaneie o QR Code da mesa.'], $code);
		}
		return response()->view('pedidoQr.bloqueado', [
			'msg' => $msg ?: 'Esta pagina so funciona depois de apontar a camera no QR Code fixado na mesa.'
		], $code);
	}

	private function pedidoAtual()
	{
		$id = session('qr_pedido_id');
		if ($id) {
			$p = Pedido::find($id);
			if ($p) return $p;
		}
		$mesaId = session('qr_mesa_id');
		if (!$mesaId) return null;
		try {
			return Pedido::where('desativado', false)->where('mesa_id', $mesaId)->orderBy('id', 'desc')->first();
		} catch (\Throwable $e) {
			return null;
		}
	}

	public function open($id)
	{
		try {
			$mesa = Mesa::find($id);
			if (!$mesa) return $this->recusar('Mesa nao encontrada.', 404);
			$token = session('qr_token') ?: bin2hex(random_bytes(8));
			session([
				'qr_mesa_id' => (int) $mesa->id,
				'qr_mesa_nome' => $mesa->nome ?? ('MESA '.$mesa->id),
				'qr_token' => $token,
			]);
			$pedido = $this->acharOuCriarPedido($mesa, $token);
			if ($pedido) session(['qr_pedido_id' => $pedido->id]);
			return redirect('/pedido');
		} catch (\Throwable $e) {
			return $this->recusar('Falha ao abrir mesa: '.$e->getMessage(), 200);
		}
	}

	private function acharOuCriarPedido($mesa, $token)
	{
		$codigoQr = 'QR-'.$mesa->id;
		try {
			$cands = Pedido::where('desativado', false)
				->where(function ($w) use ($codigoQr) {
					$w->where('comanda', $codigoQr)
						->orWhere('comanda', 'like', $codigoQr.'-%');
				})
				->orderBy('id', 'desc')
				->limit(20)
				->get();
			foreach ($cands as $p) {
				$cmd = trim((string)($p->comanda ?? ''));
				$obs = (string)($p->observacao ?? '');
				if (stripos($cmd, 'QR-') !== 0) continue;
				if (!empty($p->status)) continue;
				$this->marcarQr($p, $token, $codigoQr);
				return $p;
			}
		} catch (\Throwable $e) {}

		$base = [
			'comanda' => 'QR-'.$mesa->id,
			'observacao' => '[QR]',
			'status' => 0,
			'nome' => $mesa->nome ?? '',
			'rua' => '',
			'numero' => '',
			'referencia' => '',
			'telefone' => '',
			'fechar_mesa' => 0,
			'desativado' => 0,
			'imprimir' => 0,
			'mesa_id' => $mesa->id,
		];
		try {
			return Pedido::create($base);
		} catch (\Throwable $e) {
			$p = new Pedido();
			foreach ($base as $k => $v) { try { $p->{$k} = $v; } catch (\Throwable $ex) {} }
			foreach (['mesa_ativa' => 1, 'referencia_cliente' => $token, 'referencia_cliete' => $token] as $k => $v) {
				try { $p->{$k} = $v; } catch (\Throwable $ex) {}
			}
			try { $p->save(); return $p; } catch (\Throwable $e2) { return null; }
		}
	}

	private function marcarQr($pedido, $token, $codigoQr = null)
	{
		try {
			if ($codigoQr && stripos((string)($pedido->comanda ?? ''), 'QR-') !== 0) {
				$pedido->comanda = $codigoQr;
			}
		} catch (\Throwable $e) {}
		try {
			if (empty($pedido->observacao)) $pedido->observacao = '[QR]';
			elseif (stripos((string)$pedido->observacao, '[QR]') === false) $pedido->observacao = '[QR] '.$pedido->observacao;
		} catch (\Throwable $e) {}
		foreach (['referencia_cliente', 'referencia_cliete'] as $f) {
			try { if (empty($pedido->{$f})) $pedido->{$f} = $token; } catch (\Throwable $e) {}
		}
		try { $pedido->mesa_ativa = 1; } catch (\Throwable $e) {}
		try { $pedido->save(); } catch (\Throwable $e) {}
	}

	public function index()
	{
		if (!$this->sessaoOk()) return $this->recusar();
		return view('pedidoQr.index')
			->with('mesaNome', session('qr_mesa_nome'))
			->with('categorias', $this->categorias())
			->with('qtdCarrinho', $this->contarItens())
			->with('title', session('qr_mesa_nome'));
	}

	public function meuPedido()
	{
		if (!$this->sessaoOk()) return $this->recusar();
		$dados = $this->montarCarrinho();
		return view('pedidoQr.meuPedido')
			->with('mesaNome', session('qr_mesa_nome'))
			->with('itens', $dados['itens'])
			->with('total', $dados['total'])
			->with('qtdCarrinho', $dados['qtd'])
			->with('pendentes', $dados['pendentes']);
	}

	public function produtos($categoriaId = 0)
	{
		if (!$this->sessaoOk()) return response()->json(['erro' => 'Sem sessao QR'], 403);
		$lista = [];
		try {
			$cls = '\\App\\Models\\ProdutoDelivery';
			if (!class_exists($cls)) return response()->json(['erro' => 'Cadastro delivery indisponivel'], 200);
			$q = $cls::query();
			try { $q->with(['galeria', 'produto', 'categoria']); } catch (\Throwable $e) {}
			try { $q->where(function ($w) { $w->where('status', 1)->orWhere('status', true); }); } catch (\Throwable $e) {}
			if ((int)$categoriaId > 0) {
				try { $q->where('categoria_id', (int)$categoriaId); } catch (\Throwable $e) {}
			}
			foreach ($q->orderBy('id')->limit(400)->get() as $d) {
				$nome = 'Produto';
				$valor = 0;
				$produtoId = $d->produto_id ?? $d->id;
				try {
					if (!empty($d->produto)) {
						$nome = $d->produto->nome ?? $nome;
						$valor = (float)($d->produto->valor_venda ?? $d->produto->valor ?? 0);
						$produtoId = $d->produto->id ?? $produtoId;
					}
				} catch (\Throwable $e) {}
				if (!empty($d->nome)) $nome = $d->nome;
				$img = '';
				try {
					if (!empty($d->galeria) && count($d->galeria) > 0) {
						$path = $d->galeria[0]->path ?? $d->galeria[0]->imagem ?? '';
						if ($path !== '') $img = '/imagens_produtos/'.$path;
					}
				} catch (\Throwable $e) {}
				$lista[] = [
					'id' => $produtoId,
					'delivery_id' => $d->id,
					'nome' => $nome,
					'valor' => $valor,
					'imagem' => $img,
					'categoria_id' => $d->categoria_id ?? 0,
				];
			}
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 200);
		}
		return response()->json($lista, 200);
	}

	public function add(Request $request)
	{
		if (!$this->sessaoOk()) return response()->json(['erro' => 'Escaneie o QR Code da mesa.'], 403);
		$pedido = $this->pedidoAtual();
		if (!$pedido) return response()->json(['erro' => 'Pedido da mesa nao encontrado.'], 404);
		$p = Produto::find((int) $request->input('produto_id'));
		if (!$p) return response()->json(['erro' => 'Produto nao encontrado.'], 404);
		$qtd = (float) str_replace(',', '.', $request->input('quantidade', 1));
		if ($qtd <= 0) $qtd = 1;
		try {
			ItemPedido::create([
				'pedido_id' => $pedido->id,
				'produto_id' => $p->id,
				'quantidade' => $qtd,
				'status' => false,
				'tamanho_pizza_id' => null,
				'observacao' => '',
				'valor' => (float) ($p->valor_venda ?? $p->valor ?? 0),
				'impresso' => false,
				'usuario_id' => 1,
			]);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 200);
		}
		return response()->json(['ok' => true, 'qtd' => $this->contarItens()], 200);
	}

	public function remover($id)
	{
		if (!$this->sessaoOk()) return response()->json(['erro' => 'Sem sessao QR'], 403);
		$pedido = $this->pedidoAtual();
		if (!$pedido) return response()->json(['erro' => 'Pedido nao encontrado.'], 404);
		$item = ItemPedido::where('id', $id)->where('pedido_id', $pedido->id)->first();
		if (!$item) return response()->json(['erro' => 'Item nao encontrado.'], 404);
		if ($this->itemTravado($item)) {
			return response()->json(['erro' => 'Este item ja foi enviado e nao pode ser removido.'], 200);
		}
		try { $item->delete(); } catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 200);
		}
		return response()->json(['ok' => true, 'qtd' => $this->contarItens()], 200);
	}

	public function enviar()
	{
		if (!$this->sessaoOk()) return response()->json(['erro' => 'Sem sessao QR'], 403);
		$pedido = $this->pedidoAtual();
		if (!$pedido) return response()->json(['erro' => 'Pedido nao encontrado.'], 404);
		$qtd = 0;
		try {
			foreach (ItemPedido::where('pedido_id', $pedido->id)->get() as $item) {
				if ($this->itemTravado($item)) continue;
				$obs = trim((string)($item->observacao ?? ''));
				$item->observacao = trim(self::LOCK.' '.$obs);
				try { $item->status = false; } catch (\Throwable $e) {}
				try { $item->impresso = false; } catch (\Throwable $e) {}
				$item->save();
				$qtd++;
			}
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 200);
		}
		if ($qtd === 0) return response()->json(['erro' => 'Nao ha itens novos para enviar.'], 200);
		return response()->json(['ok' => true, 'enviados' => $qtd], 200);
	}

	public function resumo()
	{
		if (!$this->sessaoOk()) return response()->json(['erro' => 'Sem sessao QR'], 403);
		return response()->json($this->montarCarrinho(), 200);
	}

	private function itemTravado($item)
	{
		$obs = (string)($item->observacao ?? '');
		return stripos($obs, self::LOCK) !== false;
	}

	private function contarItens()
	{
		$p = $this->pedidoAtual();
		if (!$p) return 0;
		try { return (int) ItemPedido::where('pedido_id', $p->id)->count(); } catch (\Throwable $e) { return 0; }
	}

	private function montarCarrinho()
	{
		$itens = [];
		$total = 0;
		$pendentes = 0;
		$pedido = $this->pedidoAtual();
		if ($pedido) {
			try {
				$rows = ItemPedido::where('pedido_id', $pedido->id)->orderBy('id')->get();
				foreach ($rows as $it) {
					$nome = 'Item';
					try { if ($it->produto) $nome = $it->produto->nome ?? $nome; } catch (\Throwable $e) {}
					$qtd = (float)($it->quantidade ?? 1);
					$valor = (float)($it->valor ?? 0);
					$sub = $qtd * $valor;
					$total += $sub;
					$lock = $this->itemTravado($it);
					if (!$lock) $pendentes++;
					$itens[] = [
						'id' => $it->id,
						'nome' => $nome,
						'quantidade' => $qtd,
						'valor' => $valor,
						'subtotal' => $sub,
						'enviado' => $lock,
					];
				}
			} catch (\Throwable $e) {}
		}
		return ['itens' => $itens, 'total' => $total, 'qtd' => count($itens), 'pendentes' => $pendentes];
	}

	private function categorias()
	{
		$ids = [];
		try {
			if (class_exists('\\App\\Models\\ProdutoDelivery')) {
				$ids = \App\Models\ProdutoDelivery::query()
					->where(function ($w) { $w->where('status', 1)->orWhere('status', true); })
					->whereNotNull('categoria_id')->where('categoria_id', '>', 0)
					->distinct()->pluck('categoria_id')->all();
			}
		} catch (\Throwable $e) {}
		foreach ([
			'App\\Models\\CategoriaProdutoDelivery',
			'App\\Models\\CategoriaDelivery',
			'App\\Models\\CategoriaProduto',
			'App\\Models\\Categoria',
		] as $cls) {
			try {
				if (!class_exists($cls)) continue;
				$q = $cls::orderBy('nome');
				if ($ids) $q->whereIn('id', $ids);
				$rows = $q->get();
				if ($rows && count($rows)) return $rows;
			} catch (\Throwable $e) {}
		}
		return collect();
	}
}
