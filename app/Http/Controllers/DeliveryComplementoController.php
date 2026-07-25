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
		$this->_validate($request);

		$data = $this->_prepare($request);
		$result = ComplementoDelivery::create($data);

		if($result){
			session()->flash("mensagem_sucesso", "Adicional cadastrado com sucesso.");
		}else{
			session()->flash('mensagem_erro', 'Erro ao cadastrar adicional.');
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
			session()->flash('mensagem_erro', 'Erro ao editar adicional.');
		}
		return redirect('/deliveryComplemento');
	}

	public function delete($id){
		try{
			$resp = ComplementoDelivery::find($id);
			if($resp){
				$resp->delete();
				session()->flash('mensagem_sucesso', 'Adicional removido!');
			}
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro ao remover: pode estar em uso.');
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
