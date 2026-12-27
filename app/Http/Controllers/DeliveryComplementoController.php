<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplementoDelivery;
use App\Models\CategoriaAdicional;
use App\Models\ProdutoDelivery;
use App\Models\ListaComplementoDelivery;

class DeliveryComplementoController extends Controller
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

	public function index(){
		$complementos = ComplementoDelivery::with('categoria')
			->orderBy('nome')
			->get();
		$categorias = CategoriaAdicional::orderBy('nome')->get();

		return view('complementoDelivery/list')
			->with('complementos', $complementos)
			->with('categorias', $categorias)
			->with('title', 'Adicionais do Delivery');
	}

	/** Cadastro e edição ficam na mesma tela */
	public function new(){
		return redirect('/deliveryComplemento');
	}

	public function edit($id){
		return redirect('/deliveryComplemento');
	}

	public function save(Request $request){
		if((int)$request->input('id') > 0){
			return $this->update($request);
		}
		$this->_validate($request);

		$data = $this->_prepare($request);
		$result = ComplementoDelivery::create($data);

		if($result){
			session()->flash("mensagem_sucesso", "Adicional cadastrado com sucesso.");
		}else{
			session()->flash('mensagem_erro', 'Erro ao cadastrar.');
		}
		return redirect('/deliveryComplemento');
	}

	public function update(Request $request){
		$this->_validate($request, false);

		$id = (int) $request->input('id');
		$resp = ComplementoDelivery::find($id);
		if(!$resp){
			session()->flash('mensagem_erro', 'Adicional não encontrado.');
			return redirect('/deliveryComplemento');
		}

		$data = $this->_prepare($request);
		$resp->nome = $data['nome'];
		$resp->categoria_id = $data['categoria_id'];
		$resp->valor = $data['valor'];
		$resp->quantidade_minima = $data['quantidade_minima'];
		$resp->quantidade_maxima = $data['quantidade_maxima'];

		if($resp->save()){
			session()->flash('mensagem_sucesso', 'Adicional atualizado com sucesso!');
		}else{
			session()->flash('mensagem_erro', 'Erro ao editar.');
		}
		return redirect('/deliveryComplemento');
	}


	/** Atualiza apenas min/max rapidamente (AJAX) */
	public function updateQty(Request $request){
		try {
			$id = (int) $request->input('id');
			$resp = ComplementoDelivery::find($id);
			if(!$resp){
				return response()->json(['ok' => false, 'msg' => 'Adicional não encontrado.'], 404);
			}

			$min = (int) $request->input('quantidade_minima', $resp->quantidade_minima ?? 0);
			$max = (int) $request->input('quantidade_maxima', $resp->quantidade_maxima ?? 10);
			if($min < 0) $min = 0;
			if($max < 1) $max = 1;
			if($max < $min) $max = $min > 0 ? $min : 1;

			$resp->quantidade_minima = $min;
			$resp->quantidade_maxima = $max;
			$resp->save();

			return response()->json([
				'ok' => true,
				'id' => $resp->id,
				'quantidade_minima' => (int) $resp->quantidade_minima,
				'quantidade_maxima' => (int) $resp->quantidade_maxima,
				'msg' => 'Quantidades atualizadas.',
			]);
		} catch (\Throwable $e) {
			return response()->json(['ok' => false, 'msg' => $e->getMessage()], 500);
		}
	}

	public function delete($id){
		try{
			$resp = ComplementoDelivery::find($id);
			if(!$resp){
				session()->flash('mensagem_erro', 'Adicional não encontrado.');
				return redirect('/deliveryComplemento');
			}

			// remove vínculos com produtos para permitir exclusão
			try {
				ListaComplementoDelivery::where('complemento_id', $id)->delete();
			} catch (\Throwable $e) {}

			$resp->delete();
			session()->flash('mensagem_sucesso', 'Adicional removido com sucesso!');
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro ao remover: ' . $e->getMessage());
		}
		return redirect('/deliveryComplemento');
	}

	public function all(){
		$complementos = ComplementoDelivery::all();
		$arr = array();
		foreach($complementos as $c){
			$arr[$c->id.'_'.$c->nome.'_'.$c->valor] = false;
		}

		$produto = ProdutoDelivery::where('id', $_GET['produto_id'])->first();
		$adicionais = $produto->adicionais;

		foreach($adicionais as $a){
			try{
				$t = ComplementoDelivery::where('id', $a->complemento_id)->first();
				$arr[$t->id.'_'.$t->nome.'_'.$t->valor] = true;
			}catch(\Exception $e){}
		}

		return response()->json($arr, 200);
	}

	public function allPedidoLocal(){
		$complementos = ComplementoDelivery::all();
		$arr = array();
		foreach($complementos as $c){
			$arr[$c->id.'_'.$c->nome.'_'.$c->valor] = false;
		}
		return response()->json($arr, 200);
	}

	public function request(Request $request){
		try{
			$produto = $request->produto;
			$adicionais = $this->validaSelecionados($request);

			ListaComplementoDelivery::where('produto_id', $produto)->delete();

			foreach($adicionais as $a){
				ListaComplementoDelivery::create([
					'produto_id' => $produto,
					'complemento_id' => $a
				]);
			}
			session()->flash("mensagem_sucesso", "Adicionais definidos com sucesso!");
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro: ' . $e->getMessage());
		}

		return redirect('/deliveryProduto');
	}


	public function adicionais($produtoId){
		$produto = ProdutoDelivery::with(['produto', 'adicionais.complemento'])->find($produtoId);
		if(!$produto){
			session()->flash('mensagem_erro', 'Produto nao encontrado.');
			return redirect('/deliveryProduto');
		}
		$categorias = CategoriaAdicional::with('adicionais')->orderBy('nome')->get();
		$adicionados = [];
		$removers = [];
		$mins = [];
		$maxs = [];
		foreach($produto->adicionais as $a){
			$tipo = $a->tipo ?? 'adicional';
			if($tipo === 'remover'){
				$removers[] = (int)$a->complemento_id;
			} else {
				$adicionados[] = (int)$a->complemento_id;
				$mins[$a->complemento_id] = (int)($a->quantidade_minima ?? 0);
				$maxs[$a->complemento_id] = (int)($a->quantidade_maxima ?? 10);
			}
		}
		return view('complementoDelivery/adicionais')
			->with(compact('produto', 'categorias', 'adicionados', 'removers', 'mins', 'maxs'))
			->with('title', 'Ingredientes do produto');
	}

	public function saveAdicionais(Request $request){
		try{
			$produto = ProdutoDelivery::find($request->id);
			if(!$produto){
				session()->flash('mensagem_erro', 'Produto nao encontrado.');
				return redirect('/deliveryProduto');
			}
			ListaComplementoDelivery::where('produto_id', $produto->id)->delete();
			$complementos = ComplementoDelivery::all();
			foreach($complementos as $c){
				if($request->input('ad_'.$c->id)){
					$min = (int)$request->input('min_'.$c->id, 0);
					$max = (int)$request->input('max_'.$c->id, 10);
					if($max < 1) $max = 1;
					if($min < 0) $min = 0;
					if($min > $max) $min = 0;
					ListaComplementoDelivery::create([
						'produto_id' => $produto->id,
						'complemento_id' => $c->id,
						'tipo' => 'adicional',
						'quantidade_minima' => $min,
						'quantidade_maxima' => $max,
					]);
				}
				if($request->input('rm_'.$c->id)){
					ListaComplementoDelivery::create([
						'produto_id' => $produto->id,
						'complemento_id' => $c->id,
						'tipo' => 'remover',
						'quantidade_minima' => 0,
						'quantidade_maxima' => 1,
					]);
				}
			}
			session()->flash("mensagem_sucesso", "Ingredientes do produto salvos!");
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro: '.$e->getMessage());
		}
		return redirect('/deliveryProduto');
	}

	private function validaSelecionados($request){
		$complementos = ComplementoDelivery::all();
		$temp = [];
		foreach($complementos as $c){
			if($request->input('ad_'.$c->id)){
				$temp[] = $c->id;
			}
		}
		return $temp;
	}

	private function _prepare(Request $request){
		$valor = str_replace(",", ".", $request->input('valor', '0'));
		if($valor === '' || $valor === null) $valor = 0;
		$min = (int)($request->quantidade_minima ?? 0);
		$max = (int)($request->quantidade_maxima ?? 10);
		if($max < 1) $max = 1;
		if($min < 0) $min = 0;
		if($min > $max) $min = 0;

		return [
			'nome' => trim($request->input('nome')),
			'categoria_id' => (int)$request->input('categoria_id'),
			'valor' => $valor,
			'quantidade_minima' => $min,
			'quantidade_maxima' => $max,
		];
	}

	private function _validate(Request $request, $checkNomeUnico = true){
		$rules = [
			'nome' => 'required|max:50',
			'valor' => 'required',
			'categoria_id' => 'required',
		];
		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'nome.max' => 'Máximo de 50 caracteres.',
			'valor.required' => 'O campo valor é obrigatório.',
			'categoria_id.required' => 'Selecione a categoria.',
		];
		$this->validate($request, $rules, $messages);
	}
}
