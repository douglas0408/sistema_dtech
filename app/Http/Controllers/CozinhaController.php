<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\ItemPedido;
use App\Models\ItemPedidoDelivery;
use App\Models\TelaPedido;
use App\Models\DeliveryConfig;

class CozinhaController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				return redirect("/login");
			}
			return $next($request);
		});
	}

	private function separarDelivery(){
		$config = DeliveryConfig::first();
		if(!$config) return false;
		return $config->separar_cozinha_delivery == 1
			|| $config->separar_cozinha_delivery === true
			|| $config->separar_cozinha_delivery === '1';
	}

	private function alertasDelivery(){
		$config = DeliveryConfig::first();
		return [
			'amarelo' => (int)($config->alerta_amarelo_delivery ?? 10),
			'vermelho' => (int)($config->alerta_vermelho_delivery ?? 20),
		];
	}

	public function index($id = NULL){
		$tela = 'Todos';
		$modoDelivery = false;

		if($id === 'delivery' || $id === 'Delivery'){
			$tela = 'Delivery';
			$modoDelivery = true;
			$id = 'delivery';
		}elseif($id != null){
			$t = TelaPedido::find($id);
			$tela = $t ? $t->nome : 'Todos';
		}

		return view('controleCozinha/index')
			->with('cozinhaJs', true)
			->with('id', $id)
			->with('tela', $tela)
			->with('modoDelivery', $modoDelivery)
			->with('title', 'Controle de Pedidos');
	}

	
		private function contadoresGlobais(){
		try {
			$contDelivery = ItemPedidoDelivery::where(function($q){
					$q->where('status', 0)->orWhere('status', false);
				})
				->whereHas('pedido', function($q){
					$q->where('estado', 'ap');
				})
				->get()
				->pluck('pedido_id')
				->unique()
				->count();
		} catch (\Exception $e) {
			$contDelivery = 0;
		}

		try {
			$contComanda = ItemPedido::where(function($q){
				$q->where('status', 0)->orWhere('status', false);
			})->count();
		} catch (\Exception $e) {
			$contComanda = 0;
		}

		return [
			'contDelivery' => (int)$contDelivery,
			'contComanda' => (int)$contComanda,
		];
	}

private function pedidoInteiroProducao(){
		$config = DeliveryConfig::first();
		if(!$config) return false;
		return $config->pedido_inteiro_producao == 1
			|| $config->pedido_inteiro_producao === true
			|| $config->pedido_inteiro_producao === '1';
	}


	private function metaProducao($tela, $telaId, $isDelivery){
		$config = DeliveryConfig::first();
		$largura = (int)($config->largura_card_producao ?? 2);
		if($largura < 1) $largura = 1;
		if($largura > 5) $largura = 5;

		$prioridade = 1;
		if($isDelivery || $tela === 'delivery'){
			$prioridade = (int)($config->prioridade_fila_delivery ?? 1);
		}elseif($telaId > 0){
			$tp = TelaPedido::find($telaId);
			$prioridade = (int)($tp->prioridade_fila ?? 1);
		}
		if($prioridade < 0) $prioridade = 0;
		if($prioridade > 10) $prioridade = 10;

		return [
			'prioridade' => $prioridade,
			'largura_card' => $largura,
		];
	}

	public function buscar(Request $request){
		$separar = $this->separarDelivery();
		$tela = trim((string)$request->tela);
		$modoDeliveryOnly = ($tela === 'delivery');
		$telaId = is_numeric($tela) ? (int)$tela : 0;
		$pedidoInteiroMode = $this->pedidoInteiroProducao();

		// ---- ITENS COMANDA ----
		$itens = collect();
		try {
			$q = ItemPedido::with(['produto', 'pedido', 'pedido.mesa', 'itensAdicionais', 'sabores', 'tamanho'])
				->where(function($w){
					$w->where('status', 0)->orWhere('status', false);
				});

			// Só restringe enviado_producao se a coluna existir e o modo pedido inteiro estiver ativo
			try {
				if($pedidoInteiroMode && \Schema::hasColumn('item_pedidos', 'enviado_producao')){
					$q->where('enviado_producao', 1);
				}
			} catch (\Exception $e) {}

			$itens = $q->orderBy('created_at', 'asc')->get();
		} catch (\Exception $e) {
			try {
				$itens = ItemPedido::where('status', 0)->orderBy('created_at', 'asc')->get();
			} catch (\Exception $e2) {
				$itens = collect();
			}
		}

		// ---- ITENS DELIVERY ----
		$itensDelivery = collect();
		try {
			$itensDelivery = ItemPedidoDelivery::with(['produto.produto', 'pedido', 'itensAdicionais', 'sabores', 'tamanho'])
				->where(function($w){
					$w->where('status', 0)->orWhere('status', false);
				})
				->orderBy('created_at', 'asc')
				->get();
		} catch (\Exception $e) {
			$itensDelivery = collect();
		}

		$tipoTela = ($telaId > 0) ? TelaPedido::find($telaId) : null;
		$alertasDel = $this->alertasDelivery();
		$arr = [];
		$gruposComanda = [];

		// ========== COMANDA / MESA ==========
		if(!($separar && $modoDeliveryOnly)){
			foreach($itens as $i){
				try {
					$pTemp = $i->produto;
					if(!$pTemp) continue;
					$pedido = $i->pedido;
					if(!$pedido) continue;

					// Filtro de tela do produto
					$prodTela = isset($pTemp->tela_id) ? (int)$pTemp->tela_id : 0;
					if($telaId > 0 && $prodTela > 0 && $prodTela != $telaId){
						continue;
					}

					$comanda = $pedido->comanda ?? '';
					$mesa = '';
					try {
						if(!empty($pedido->mesa_id) && $pedido->mesa){
							$mesa = $pedido->mesa->nome ?? '';
						}
					} catch (\Exception $e) {}

					$adicionais = '';
					try {
						foreach($i->itensAdicionais as $a){
							if(isset($a->adicional)){
								$adicionais .= ($a->adicional->nome ?? '') . ' | ';
							}
						}
						$adicionais = trim($adicionais, ' |');
					} catch (\Exception $e) {}

					$saboresPizza = '';
					try {
						foreach($i->sabores as $s){
							$saboresPizza .= ($s->produto->produto->nome ?? '') . ' | ';
						}
						$saboresPizza = trim($saboresPizza, ' |');
					} catch (\Exception $e) {}

					$tamanhoPizza = false;
					try {
						if($i->tamanho){
							$tamanhoPizza = method_exists($i->tamanho, 'nome') ? $i->tamanho->nome() : ($i->tamanho->nome ?? false);
						}
					} catch (\Exception $e) {}

					$dataFmt = \Carbon\Carbon::parse($i->created_at)->format('d/m H:i');
					$dif = (int)((time() - strtotime($i->created_at))/60);
					$cor = 'white';
					if($tipoTela && $dif > (int)$tipoTela->alerta_amarelo) $cor = 'yellow';
					if($tipoTela && $dif > (int)$tipoTela->alerta_vermelho) $cor = 'red';

					$lote = 'item_' . $i->id;
					try {
						if(!empty($i->lote_producao)) $lote = $i->lote_producao;
					} catch (\Exception $e) {}

					$gkey = ((int)$i->pedido_id) . '_' . $lote;
					if(!isset($gruposComanda[$gkey])){
						$gruposComanda[$gkey] = [
							'agrupado' => 1,
							'pedido_id' => (int)$i->pedido_id,
							'lote' => $lote,
							'comanda' => $comanda,
							'mesa' => $mesa,
							'data' => $dataFmt,
							'cor' => $cor,
							'observacao' => '',
							'itens' => [],
							'created_at' => (string)$i->created_at,
							'tipo' => 'comanda',
						];
					}
					$gruposComanda[$gkey]['itens'][] = [
						'id' => $i->id,
						'nome' => $pTemp->nome ?? '',
						'quantidade' => $i->quantidade,
						'adicionais' => $adicionais,
						'saboresPizza' => $saboresPizza,
						'tamanhoPizza' => $tamanhoPizza,
						'observacao' => $i->observacao ?? '',
					];
				} catch (\Exception $e) {
					continue;
				}
			}
		}

		// ========== DELIVERY AGRUPADO ==========
		if($separar && $modoDeliveryOnly){
			$grupos = [];
			foreach($itensDelivery as $i){
				try {
					$pedido = $i->pedido;
					if(!$pedido) continue;
					if(trim((string)($pedido->estado ?? '')) !== 'ap') continue;

					$pedidoId = (int)$i->pedido_id;
					if(!isset($grupos[$pedidoId])){
						$dif = (int)((time() - strtotime($i->created_at))/60);
						$cor = 'white';
						if($dif > $alertasDel['amarelo']) $cor = 'yellow';
						if($dif > $alertasDel['vermelho']) $cor = 'red';
						$grupos[$pedidoId] = [
							'agrupado' => 1,
							'pedido_id' => $pedidoId,
							'lote' => 'del_'.$pedidoId,
							'comanda' => null,
							'mesa' => '',
							'cliente' => $pedido->cliente->nome ?? ($pedido->nome ?? ''),
							'data' => \Carbon\Carbon::parse($i->created_at)->format('d/m H:i'),
							'cor' => $cor,
							'observacao' => $pedido->observacao ?? '',
							'itens' => [],
							'created_at' => (string)$i->created_at,
							'tipo' => 'delivery',
						];
					}
					$nome = '';
					try {
						$nome = $i->produto->produto->nome ?? ($i->produto->nome ?? '');
					} catch (\Exception $e) {}
					$grupos[$pedidoId]['itens'][] = [
						'id' => $i->id,
						'nome' => $nome,
						'quantidade' => $i->quantidade,
						'adicionais' => '',
						'saboresPizza' => '',
						'tamanhoPizza' => false,
						'observacao' => $i->observacao ?? '',
					];
				} catch (\Exception $e) {
					continue;
				}
			}
			$lista = array_values($grupos);
			usort($lista, function($a, $b){
				return strcmp((string)($a['created_at'] ?? ''), (string)($b['created_at'] ?? ''));
			});
			$cont = $this->contadoresGlobais();
			$meta = $this->metaProducao($tela, $telaId, true);
			return response()->json([
				'itens' => $lista,
				'contDelivery' => $cont['contDelivery'],
				'contComanda' => $cont['contComanda'],
				'prioridade' => $meta['prioridade'],
				'largura_card' => $meta['largura_card'],
			], 200);
		}

		// ========== DELIVERY ITEM A ITEM (tela Todos ou separar OFF) ==========
		if(!$separar || $telaId == 0){
			foreach($itensDelivery as $i){
				try {
					$pedido = $i->pedido;
					if(!$pedido) continue;
					if(trim((string)($pedido->estado ?? '')) !== 'ap') continue;

					$prodBase = null;
					try {
						$prodBase = ($i->produto && $i->produto->produto) ? $i->produto->produto : null;
					} catch (\Exception $e) {}

					$nome = $prodBase->nome ?? '';
					if($telaId > 0 && $prodBase && $prodBase->tela_id && (int)$prodBase->tela_id != $telaId){
						continue;
					}

					$dif = (int)((time() - strtotime($i->created_at))/60);
					$cor = 'white';
					if($tipoTela && $dif > (int)$tipoTela->alerta_amarelo) $cor = 'yellow';
					if($tipoTela && $dif > (int)$tipoTela->alerta_vermelho) $cor = 'red';
					if(!$tipoTela){
						if($dif > $alertasDel['amarelo']) $cor = 'yellow';
						if($dif > $alertasDel['vermelho']) $cor = 'red';
					}

					$arr[] = [
						'agrupado' => 0,
						'id' => $i->id,
						'pedido_id' => (int)$i->pedido_id,
						'comanda' => null,
						'mesa' => '',
						'nome' => $nome,
						'quantidade' => $i->quantidade,
						'data' => \Carbon\Carbon::parse($i->created_at)->format('d/m H:i'),
						'cor' => $cor,
						'adicionais' => '',
						'saboresPizza' => '',
						'tamanhoPizza' => false,
						'observacao' => $i->observacao ?? '',
						'created_at' => (string)$i->created_at,
						'tipo' => 'delivery',
					];
				} catch (\Exception $e) {
					continue;
				}
			}
		}

		// Junta grupos de comanda
		foreach($gruposComanda as $g){
			$arr[] = $g;
		}

		// Fila: mais antigo na frente
		usort($arr, function($a, $b){
			$ca = is_array($a) ? ($a['created_at'] ?? '') : '';
			$cb = is_array($b) ? ($b['created_at'] ?? '') : '';
			return strcmp((string)$ca, (string)$cb);
		});

		$cont = $this->contadoresGlobais();
		$meta = $this->metaProducao($tela, $telaId, false);
		return response()->json([
			'itens' => array_values($arr),
			'contDelivery' => $cont['contDelivery'],
			'contComanda' => $cont['contComanda'],
			'prioridade' => $meta['prioridade'],
			'largura_card' => $meta['largura_card'],
		], 200);
	}

	public function concluido(Request $request){
		$id = (int)$request->id;
		$ehDelivery = ($request->ehDelivery == 1 || $request->ehDelivery === true || $request->ehDelivery === '1');

		if($ehDelivery){
			$ok = \DB::table('item_pedido_deliveries')->where('id', $id)->update(['status' => 1]);
			return response()->json(['ok' => $ok > 0], 200);
		}

		$ok = \DB::table('item_pedidos')->where('id', $id)->update(['status' => 1]);
		return response()->json(['ok' => $ok > 0], 200);
	}

	public function concluidoPedido(Request $request){
		$pedidoId = (int)($request->pedido_id ?? $request->id);
		$tipo = strtolower(trim((string)($request->tipo ?? 'delivery')));

		// Lista de itens do card (obrigatório para não marcar outras telas)
		$itemIds = $request->item_ids ?? $request->itens_ids ?? null;
		if(is_string($itemIds)){
			$itemIds = array_filter(array_map('intval', explode(',', $itemIds)));
		}elseif(is_array($itemIds)){
			$itemIds = array_filter(array_map('intval', $itemIds));
		}else{
			$itemIds = [];
		}

		// Comanda / mesa — marca SOMENTE os itens do card (daquela tela)
		if($tipo === 'comanda' || $tipo === 'mesa' || $request->ehDelivery == 0 || $request->ehDelivery === '0'){
			if(count($itemIds) > 0){
				$qtd = \DB::table('item_pedidos')
					->whereIn('id', $itemIds)
					->where('status', 0)
					->update(['status' => 1]);
			}else{
				// Sem lista de itens: NÃO marca o pedido inteiro (evita afetar outras telas)
				return response()->json(['ok' => false, 'erro' => 'Itens não informados'], 422);
			}
			return response()->json(['ok' => true, 'qtd' => $qtd, 'tipo' => 'comanda'], 200);
		}

		// Delivery — se vier item_ids, usa; senão marca itens do pedido delivery
		if(count($itemIds) > 0){
			$qtd = \DB::table('item_pedido_deliveries')
				->whereIn('id', $itemIds)
				->where('status', 0)
				->update(['status' => 1]);
		}else{
			$qtd = \DB::table('item_pedido_deliveries')
				->where('pedido_id', $pedidoId)
				->where('status', 0)
				->update(['status' => 1]);
		}

		return response()->json(['ok' => true, 'qtd' => $qtd, 'tipo' => 'delivery'], 200);
	}

	public function desfazer(Request $request){
		$pedidoId = $request->pedido_id ? (int)$request->pedido_id : null;
		$tipo = strtolower(trim((string)($request->tipo ?? '')));
		$ehDelivery = ($request->ehDelivery == 1 || $request->ehDelivery === '1' || $tipo === 'delivery');
		if($tipo === 'comanda' || $tipo === 'mesa'){
			$ehDelivery = false;
		}

		// Desfaz pedido inteiro (card agrupado)
		if($pedidoId){
			if($ehDelivery){
				$qtd = \DB::table('item_pedido_deliveries')
					->where('pedido_id', $pedidoId)
					->update(['status' => 0]);
			}else{
				$qtd = \DB::table('item_pedidos')
					->where('pedido_id', $pedidoId)
					->update(['status' => 0]);
			}
			// fallback: se não atualizou nada no tipo informado, tenta o outro
			if($qtd == 0){
				\DB::table('item_pedidos')->where('pedido_id', $pedidoId)->update(['status' => 0]);
				\DB::table('item_pedido_deliveries')->where('pedido_id', $pedidoId)->update(['status' => 0]);
			}
			return response()->json(['ok' => true, 'pedido_id' => $pedidoId], 200);
		}

		// Desfaz item individual
		$id = (int)$request->id;
		if(!$id){
			return response()->json(['erro' => 'Item não informado'], 404);
		}

		if($ehDelivery){
			$qtd = \DB::table('item_pedido_deliveries')->where('id', $id)->update(['status' => 0]);
		}else{
			$qtd = \DB::table('item_pedidos')->where('id', $id)->update(['status' => 0]);
		}

		if($qtd == 0){
			// tenta o outro tipo
			\DB::table('item_pedidos')->where('id', $id)->update(['status' => 0]);
			\DB::table('item_pedido_deliveries')->where('id', $id)->update(['status' => 0]);
		}

		return response()->json(['ok' => true, 'id' => $id], 200);
	}

	public function selecionar(){
		$telas = TelaPedido::orderBy('nome')->get();
		$separar = $this->separarDelivery();
		$config = DeliveryConfig::first();
		return view('controleCozinha/selecionar')
			->with('telas', $telas)
			->with('separar', $separar)
			->with('config', $config)
			->with('title', 'Controle de Cozinha');
	}

	// ===== CRUD de telas (centralizado em selecionar) =====
	public function salvarTela(Request $request){
		$request->validate([
			'nome' => 'required|max:20',
			'alerta_amarelo' => 'nullable|integer|min:0',
			'alerta_vermelho' => 'nullable|integer|min:0',
		]);

		TelaPedido::create([
			'nome' => $request->nome,
			'alerta_amarelo' => (int)($request->alerta_amarelo ?? 10),
			'alerta_vermelho' => (int)($request->alerta_vermelho ?? 20),
		]);

		session()->flash('mensagem_sucesso', 'Tela criada!');
		return redirect('/controleCozinha/selecionar');
	}

	public function atualizarTela(Request $request){
		$request->validate([
			'id' => 'required',
			'nome' => 'required|max:20',
			'alerta_amarelo' => 'nullable|integer|min:0',
			'alerta_vermelho' => 'nullable|integer|min:0',
		]);

		$tela = TelaPedido::find($request->id);
		if(!$tela){
			session()->flash('mensagem_erro', 'Tela não encontrada');
			return redirect('/controleCozinha/selecionar');
		}

		$tela->nome = $request->nome;
		$tela->alerta_amarelo = (int)($request->alerta_amarelo ?? 10);
		$tela->alerta_vermelho = (int)($request->alerta_vermelho ?? 20);
		$tela->save();

		session()->flash('mensagem_sucesso', 'Tela atualizada!');
		return redirect('/controleCozinha/selecionar');
	}

	public function excluirTela($id){
		TelaPedido::where('id', $id)->delete();
		session()->flash('mensagem_sucesso', 'Tela removida!');
		return redirect('/controleCozinha/selecionar');
	}

	public function salvarAlertasDelivery(Request $request){
		$config = DeliveryConfig::first();
		if(!$config){
			session()->flash('mensagem_erro', 'Configure o delivery primeiro');
			return redirect('/controleCozinha/selecionar');
		}

		$config->alerta_amarelo_delivery = (int)($request->alerta_amarelo_delivery ?? 10);
		$config->alerta_vermelho_delivery = (int)($request->alerta_vermelho_delivery ?? 20);
		$config->save();

		session()->flash('mensagem_sucesso', 'Alertas do Delivery salvos!');
		return redirect('/controleCozinha/selecionar');
	}
}
