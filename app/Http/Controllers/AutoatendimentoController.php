<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoAutoatendimento;
use App\Models\Mesa;
use App\Models\CategoriaProdutoDelivery;
use App\Models\ProdutoDelivery;
use App\Models\ItemPedidoDelivery;
use App\Models\DeliveryConfig;
use App\Models\TamanhoPizza;
use App\Models\ItemPedidoAutoatendimento;
use App\Models\ComplementoDelivery;
use App\Models\ItemPedidoComplementoAutoatendimento;
use App\Models\CategoriaAdicional;
use App\Models\ConfigAutoatendimento;

class AutoatendimentoController extends Controller
{
	protected $config = null;

	public function __construct(){
		try {
			$this->config = DeliveryConfig::first();
		} catch (\Throwable $e) {
			$this->config = null;
		}
		if($this->config == null){
			$this->config = (object)[
				'nome' => 'Autoatendimento',
				'link_logo' => '',
				'link' => '',
			];
		}
	}

	private function acharPedidoSessao(){
		$sess = session('comanda');
		if(!is_array($sess) || empty($sess['comanda'])) return null;
		$pedido = null;
		try {
			if(!empty($sess['pedido_id'])){
				$pedido = PedidoAutoatendimento::find($sess['pedido_id']);
			}
			if(!$pedido){
				$pedido = PedidoAutoatendimento::where('comanda', (string)$sess['comanda'])->first();
			}
		} catch (\Throwable $e) {
			$pedido = null;
		}
		return $pedido;
	}

	public function iniciar(Request $request){

		$senha = 0;
		try {
			if(method_exists(ConfigAutoatendimento::class, 'proximaSenha')){
				$senha = (int) ConfigAutoatendimento::proximaSenha();
			}
		} catch (\Throwable $e) {
			$senha = 0;
		}
		if($senha < 1){
			$senha = (int) date('His');
		}
		$comanda = 'AA-' . str_pad((string)$senha, 4, '0', STR_PAD_LEFT);

		$payload = [
			'comanda' => $comanda,
			'mesa_id' => NULL,
			'status' => false,
			'observacao' => '',
			'desativado' => false,
			'rua' => '',
			'numero' => '',
			'bairro_id' => null,
			'referencia' => '',
			'telefone' => '',
			'nome' => 'Senha ' . $senha,
			'fechar_mesa' => false,
			'referencia_cliente' => md5(date('d-m-Y H:i:s') . $senha),
			'mesa_ativa' => 0,
			'finalizado_atendimento' => false,
			'senha' => $senha,
		];

		try {
			$result = PedidoAutoatendimento::create($payload);
		} catch (\Throwable $e) {
			unset($payload['senha']);
			try {
				$result = PedidoAutoatendimento::create($payload);
			} catch (\Throwable $e2) {
				session()->flash('message_erro', 'Falha ao iniciar atendimento: '.$e2->getMessage());
				return redirect('/atendimento');
			}
		}

		session(['comanda' => [
			'nome' => 'Senha ' . $senha,
			'comanda' => (string) $comanda,
			'pedido_id' => $result->id,
			'senha' => $senha,
			'last_activity' => time(),
		]]);

		return redirect('/atendimento');
	}

	public function index(){
		session()->forget('tamanho_pizza');
		session()->forget('sabores');
		// session()->forget('comanda');

		$comanda = session('comanda');
		if(!$comanda){
			return view('auto_atendimento/abrir')
			->with('config', $this->config)
			->with('autoConfig', ConfigAutoatendimento::atual())
			->with('tela_inicio', true)
			->with('title', 'INICIAR COMANDA');
		}


		$categorias = CategoriaProdutoDelivery::all();
		$destaques = ProdutoDelivery::with(['produto','galeria'])
		->where('destaque', true)
		->where('status', true)
		->get();

		$dataHoje = date('Y-m-d');

		foreach($destaques as $d){

			$itens = ItemPedidoDelivery::
			selectRaw('DATE_FORMAT(created_at, "%Y-%m-%d") as data, quantidade')
			->where('produto_id', $d->id)
			->whereRaw('DATE_FORMAT(created_at, "%Y-%m-%d") = "' . $dataHoje . '"')
			->get();

			$soma = 0;
			foreach($itens as $i){

				$soma += 2;
			}

			if($d->limite_diario <= $soma){
				$d->block = true;
			}
		}

		return view('auto_atendimento/index')
		->with('autoConfig', ConfigAutoatendimento::atual())
		->with('categorias', $categorias)
		->with('destaques', $destaques)
		->with('config', $this->config)
		->with('tokenJs', true)
		->with('title', 'INICIO');
	}

	public function cardapio($id){
		$categoria = CategoriaProdutoDelivery::with(['produtos.produto','produtos.galeria'])->find($id);

		if(strpos(strtolower($categoria->nome), 'izza') !== false){

			$tamanhos = TamanhoPizza::all();
			return view('auto_atendimento/tipoPizza')
			->with('tamanhos', $tamanhos)
			->with('config', $this->config)
			->with('categoria', $categoria)
			->with('title', 'TIPO DA PIZZA'); 

		}else{
			return view('auto_atendimento/produtos')
			->with('produtos', $categoria->produtos)
			->with('categoria', $categoria)
			->with('config', $this->config)
			->with('title', 'PRODUTOS'); 
		}
	}

	public function adicionais($id){
		$produto = ProdutoDelivery::with(['produto', 'adicionais.complemento.categoria', 'galeria'])
			->where('id', $id)
			->first();
		if(!$produto){
			session()->flash('message_erro', 'Produto não encontrado.');
			return redirect('/atendimento');
		}

		$categorias = $this->preparaCategorias($produto->adicionais);

		$adicionaisTemp = [];
		foreach($produto->adicionais as $p){
			array_push($adicionaisTemp, $p->complemento_id);
			$p->complemento->categoria;
		}

		$itensRemover = $this->itensRemoverDoProduto($produto);

		$valorBase = $this->valorProdutoDelivery($produto);

		return view('auto_atendimento/acompanhamentos')
		->with('produto', $produto)
		->with('categorias', $categorias)
		->with('adicionaisTemp', $adicionaisTemp)
		->with('acompanhamento', false)
		->with('historico', true)
		->with('adicionais', $produto->adicionais)
		->with('itensRemover', $itensRemover)
		->with('valorBase', $valorBase)
		->with('config', $this->config)
		->with('title', 'ACOMPANHAMENTO/ADICIONAIS');

	}


	private function preparaCategorias($adicionais){
		$categorias = [];
		$categoriasAdicional = CategoriaAdicional::all();
		
		foreach($adicionais as $a){
			foreach($categoriasAdicional as $c){

				if($a->complemento->categoria_id == $c->id){
					if(!in_array($c, $categorias))
						array_push($categorias, $c);
				}
			}
		}

		return $categorias;
	}

	public function encerrar(){
		$value = session('comanda');
		$comanda = $value['comanda'];

		$pedido = PedidoAutoatendimento::where('comanda', $comanda)->first();
		if($pedido != null){
			$pedido->desativado = 1;
			$pedido->save();
		}
		session()->forget('comanda');
		session()->flash("message_sucesso_swal", "Atendimento encerrado!!");
		session()->flash("message_sucesso", "Atendimento encerrado!!");
		return redirect('atendimento');
	}

	
	public function addProd(Request $request){
		$adicionais = $request['adicionais'];
		$produto_id = $request['produto_id'];
		$quantidade = $request['quantidade'];
		$observacao = $request['observacao'];
		$valor = $request['valor'];

		$sess = session('comanda');
		if(!is_array($sess) || empty($sess['comanda'])){
			return response()->json('Por favor inicie novamente o autoatendimento!!', 401);
		}

		$pedido = null;
		if(!empty($sess['pedido_id'])){
			$pedido = PedidoAutoatendimento::find($sess['pedido_id']);
		}
		if(!$pedido){
			$pedido = PedidoAutoatendimento::where('comanda', (string)$sess['comanda'])->first();
		}
		if(!$pedido){
			session()->forget('comanda');
			return response()->json('Por favor inicie novamente o autoatendimento!!', 401);
		}

		$produto = ProdutoDelivery::with('produto')->find($produto_id);
		if(!$produto || !$produto->produto){
			return response()->json('Produto inválido ou sem vínculo com o cadastro principal.', 422);
		}

		// Valor: request ou cadastro (nunca NaN)
		$valorNum = $valor;
		if(is_string($valorNum)){
			$valorNum = str_replace(['R$',' '], '', $valorNum);
			$valorNum = str_replace(',', '.', $valorNum);
		}
		$valorNum = (float) $valorNum;
		if(!is_finite($valorNum) || $valorNum <= 0){
			$valorNum = (float) ($produto->valor ?? 0);
			if($valorNum <= 0){
				$valorNum = (float) ($produto->produto->valor_venda ?? 0);
			}
		}

		try{
			$res = ItemPedidoAutoatendimento::create([
				'pedido_autoatendimento_id' => $pedido->id,
				'produto_id' => $produto->produto->id,
				'quantidade' => $quantidade,
				'status' => false,
				'observacao' => $observacao ?? '',
				'tamanho_pizza_id' => NULL,
				'valor' => $valorNum,
				'impresso' => false
			]);

			if(is_array($adicionais) && sizeof($adicionais) > 0){
				foreach($adicionais as $ad){
					$adicional = ComplementoDelivery::where('id', $ad['id'] ?? $ad)->first();
					if(!$adicional) continue;
					ItemPedidoComplementoAutoatendimento::create([
						'item_pedido_autoatendimento_id' => $res->id,
						'complemento_id' => $adicional->id,
						'quantidade' => str_replace(",", ".", $quantidade),
					]);
				}
			}

			return response()->json($pedido, 200);
		}catch(\Throwable $e){
			return response()->json('Erro ao adicionar item: '.$e->getMessage(), 500);
		}
	}

	public function ver(){
		$comanda = session('comanda');
		if(isset($comanda['comanda'])){
			$pedido = !empty($comanda['pedido_id']) ? PedidoAutoatendimento::find($comanda['pedido_id']) : null;
			if(!$pedido){ $pedido = PedidoAutoatendimento::where('comanda', (string)$comanda['comanda'])->first(); }

			return view('auto_atendimento/carrinho')
			->with('pedido', $pedido)
			->with('carrinho', true)
			->with('config', $this->config)
			->with('title', 'ITENS');
		}else{
			session()->forget('tamanho_pizza');
			session()->flash("message_erro", "Inicie o atendimento!!");
			return redirect('/atendimento');
		}
	}

	
	public function finalizar(){
		if(!session('aa_pagamento_ok')){
			return redirect('/atendimento/pagamento');
		}
		$comanda = session('comanda');
		if(isset($comanda['comanda'])){
			$pedido = !empty($comanda['pedido_id']) ? PedidoAutoatendimento::find($comanda['pedido_id']) : null;
			if(!$pedido){
				$pedido = PedidoAutoatendimento::where('comanda', (string)$comanda['comanda'])->first();
			}
			if(!$pedido){
				session()->flash("message_erro", "Pedido não encontrado!");
				return redirect('/atendimento');
			}

			$pedido->load(['itens.produto', 'itens.itensAdicionais.adicional']);
			if(empty($pedido->senha)){
				try{ $pedido->senha = \App\Models\ConfigAutoatendimento::proximaSenha(); }
				catch(\Throwable $e){ $pedido->senha = (int)date('s') + 1; }
			}
			$pedido->imprimir = true;
			$pedido->observacao = 'Senha '.($pedido->senha ?? ($comanda['senha'] ?? ''));
			$pedido->finalizado_atendimento = true;
			$pedido->status = true;
			$pag = session('aa_pagamento_ok');
			if(is_array($pag)){
				try{ $pedido->forma_pagamento = $pag['forma'] ?? ''; }catch(\Throwable $e){}
				try{ $pedido->pix_payment_id = $pag['pix_id'] ?? null; }catch(\Throwable $e){}
			}
			$pedido->save();
			session()->forget('comanda');
			session()->forget('aa_pagamento_ok');

			$autoConfig = ConfigAutoatendimento::atual();

			return view('auto_atendimento/pedido_finalizado')
				->with('title', 'Pedido Finalizado')
				->with('config', $this->config)
				->with('autoConfig', $autoConfig)
				->with('finalizarJs', true)
				->with('tela_inicio', false)
				->with('pedido', $pedido);
		}else{
			session()->flash("message_erro", "Nenhum atendimento ativo!");
			return redirect('/atendimento');
		}
	}


	public function pingAtividade(){
		$sess = session('comanda');
		if(is_array($sess)){
			$sess['last_activity'] = time();
			session(['comanda' => $sess]);
			return response()->json(['ok' => true]);
		}
		return response()->json(['ok' => false], 401);
	}

	/** Encerra por inatividade (chamado pelo JS) */
	public function encerrarInatividade(){
		$sess = session('comanda');
		if(is_array($sess) && !empty($sess['pedido_id'])){
			$pedido = PedidoAutoatendimento::find($sess['pedido_id']);
			if($pedido && !$pedido->finalizado_atendimento){
				$pedido->desativado = true;
				$pedido->observacao = trim(($pedido->observacao ?: '') . ' [encerrado por inatividade]');
				$pedido->save();
			}
		}
		session()->forget('comanda');
		return redirect('/atendimento');
	}


	private function itensRemoverDoProduto($produto){
		$lista = [];
		try{
			if(class_exists('\App\Models\ProdutoDeliveryItemRemover')){
				$rows = \App\Models\ProdutoDeliveryItemRemover::where('produto_delivery_id', $produto->id)->get();
				foreach($rows as $r){
					$n = trim((string)($r->nome ?? ''));
					if($n !== '') $lista[] = $n;
				}
			}
		}catch(\Throwable $e){}
		if(!$lista){
			try{
				foreach($produto->adicionais as $la){
					$tipo = strtolower((string)($la->tipo ?? ''));
					$comp = null;
					try{ $comp = $la->complemento; }catch(\Throwable $e){}
					if(!$comp) continue;
					$ct = strtolower((string)($comp->tipo ?? ''));
					if($tipo === 'remover' || $ct === 'remover'){
						$n = method_exists($comp, 'nome') ? $comp->nome() : ($comp->nome ?? '');
						$n = trim((string)$n);
						if($n !== '') $lista[] = $n;
					}
				}
			}catch(\Throwable $e){}
		}
		return array_values(array_unique($lista));
	}

	public function retirar($id){
		$produto = ProdutoDelivery::with(['produto', 'adicionais.complemento'])->find($id);
		if(!$produto){
			return redirect('/atendimento');
		}
		$itens = $this->itensRemoverDoProduto($produto);
		if(!count($itens)){
			return redirect('/atendimento/adicionais/'.$id);
		}
		$nome = ($produto->produto) ? $produto->produto->nome : 'Item';
		return view('auto_atendimento/retirar')
			->with('produto', $produto)
			->with('nome', $nome)
			->with('itensRemover', $itens)
			->with('config', $this->config)
			->with('title', 'Retirar ingredientes')
			->with('tela_inicio', false);
	}



	private function valorProdutoDelivery($produto){
		$pick = function($v){
			if($v === null || $v === '') return 0.0;
			if(is_numeric($v)) return (float)$v;
			$s = preg_replace('/[^0-9,\.\-]/', '', str_replace(['R$',' '], '', (string)$v));
			if(strpos($s, ',') !== false && strpos($s, '.') !== false){
				$s = str_replace('.', '', $s);
				$s = str_replace(',', '.', $s);
			}else{
				$s = str_replace(',', '.', $s);
			}
			return (float)$s;
		};
		$cands = [];
		try{ $cands[] = $produto->getOriginal('valor'); }catch(\Throwable $e){}
		try{ $cands[] = $produto->getAttributes()['valor'] ?? null; }catch(\Throwable $e){}
		$cands[] = $produto->valor ?? null;
		if($produto->produto){
			try{ $cands[] = $produto->produto->getOriginal('valor_venda'); }catch(\Throwable $e){}
			$cands[] = $produto->produto->valor_venda ?? null;
			$cands[] = $produto->produto->valor ?? null;
		}
		foreach($cands as $c){
			$n = $pick($c);
			if($n > 0) return round($n, 2);
		}
		return 0.0;
	}

}
