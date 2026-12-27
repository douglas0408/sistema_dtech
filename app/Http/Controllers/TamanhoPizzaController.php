<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TamanhoPizza;
use App\Models\BordaPizza;
use App\Models\ComplementoDelivery;

class TamanhoPizzaController extends Controller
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
		$tamanhos = TamanhoPizza::paginate(20);
		return view('tamanhoPizza/list')
		->with('title', 'Tamanhos de Pizza')
		->with('tamanhos', $tamanhos);
	}

	public function new(){
		return view('tamanhoPizza/register')
		->with('title', 'Novo Tamanho de Pizza');
	}


	public function save(Request $request){
		$this->_validate($request);

		$res = TamanhoPizza::create($request->all());

		if($res){
			session()->flash('color', 'blue');
			session()->flash('message', 'Tamanho de pizza adicionado!');
		}else{
			session()->flash('color', 'red');
			session()->flash('message', 'Erro!');
		}
		return redirect('/tamanhosPizza');
	}

	public function edit($id){
		$tamanho = TamanhoPizza::
		where('id', $id)
		->first();

		return view('tamanhoPizza/register')
		->with('tamanho', $tamanho)
		->with('title', 'Editar Tamanho de Pizza');
	}

	public function update(Request $request){
		$this->_validate($request);
		$tamanho = TamanhoPizza::
		where('id', $request->id)
		->first();

		$tamanho->nome = $request->nome;
		$tamanho->pedacos = $request->pedacos;
		$tamanho->maximo_sabores = $request->maximo_sabores;

		if($tamanho->save()){
			session()->flash('color', 'green');
			session()->flash('message', 'Tamanho de pizza editado!');
		}else{
			session()->flash('color', 'red');
			session()->flash('message', 'Erro!');
		}

		return redirect('/tamanhosPizza');

	}


	private function _validate(Request $request){

		$rules = [
			'nome' => 'required|max:20',
			'pedacos' => 'required',
			'maximo_sabores' => 'required',
		];

		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'nome.max' => 'Maximo de 20 caracteres.',
			'pedacos.required' => 'O campo pedaços é obrigatório.',
			'maximo_sabores.required' => 'O campo maximo de sabores é obrigatório.',
		];
		$this->validate($request, $rules, $messages);
	}

	public function delete($id){
		$res = TamanhoPizza::
		where('id', $id)
		->delete();

		if($res){
			session()->flash('color', 'blue');
			session()->flash('message', 'Tamanho removido!');
		}else{

			session()->flash('color', 'red');
			session()->flash('message', 'Erro!');
		}
		return redirect('/tamanhosPizza');
	}

	public function bordas($id){
		BordaPizza::garantirTabela();
		$tamanho = TamanhoPizza::find($id);
		if(!$tamanho){
			session()->flash('color', 'red');
			session()->flash('message', 'Tamanho nao encontrado.');
			return redirect('/tamanhosPizza');
		}
		$bordas = BordaPizza::where('tamanho_id', $tamanho->id)->with('complemento')->get();
		$usados = [];
		foreach($bordas as $b){ $usados[] = (int)$b->complemento_id; }
		$ingredientes = ComplementoDelivery::orderBy('nome')->get();

		return view('tamanhoPizza/bordas')
		->with('tamanho', $tamanho)
		->with('bordas', $bordas)
		->with('ingredientes', $ingredientes)
		->with('usados', $usados)
		->with('title', 'Bordas do tamanho');
	}

	public function saveBorda(Request $request){
		BordaPizza::garantirTabela();
		$tamanho = TamanhoPizza::find($request->tamanho_id);
		if(!$tamanho){
			return redirect('/tamanhosPizza');
		}
		$complemento = ComplementoDelivery::find($request->complemento_id);
		if(!$complemento){
			session()->flash('color', 'red');
			session()->flash('message', 'Selecione a borda cadastrada nos ingredientes.');
			return redirect('/tamanhosPizza/bordas/'.$tamanho->id);
		}
		$valor = str_replace(',', '.', (string)$request->valor);
		if($valor === '' || !is_numeric($valor)) $valor = 0;

		$borda = BordaPizza::where('tamanho_id', $tamanho->id)
		->where('complemento_id', $complemento->id)
		->first();
		if(!$borda){
			$borda = new BordaPizza();
			$borda->tamanho_id = $tamanho->id;
			$borda->complemento_id = $complemento->id;
		}
		$borda->valor = $valor;
		$borda->save();

		session()->flash('color', 'green');
		session()->flash('message', 'Borda vinculada a este tamanho.');
		return redirect('/tamanhosPizza/bordas/'.$tamanho->id);
	}

	public function deleteBorda($id){
		$borda = BordaPizza::find($id);
		$tamanhoId = $borda ? $borda->tamanho_id : 0;
		if($borda) $borda->delete();
		session()->flash('color', 'blue');
		session()->flash('message', 'Borda removida deste tamanho.');
		return redirect($tamanhoId ? '/tamanhosPizza/bordas/'.$tamanhoId : '/tamanhosPizza');
	}
}
