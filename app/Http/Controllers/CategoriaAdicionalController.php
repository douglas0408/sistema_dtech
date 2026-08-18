<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaAdicional;

class CategoriaAdicionalController extends Controller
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
		$categorias = CategoriaAdicional::with('adicionais')->orderBy('nome')->get();

		return view('categoriaAdicional/list')
			->with('categorias', $categorias)
			->with('title', 'Categorias de Adicional');
	}

	public function new(){
		return redirect('/categoriasAdicional');
	}

	public function edit($id){
		$resp = CategoriaAdicional::find($id);
		if(!$resp){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/categoriasAdicional');
		}

		$categorias = CategoriaAdicional::with('adicionais')->orderBy('nome')->get();

		return view('categoriaAdicional/list')
			->with('categorias', $categorias)
			->with('categoria', $resp)
			->with('title', 'Editar Categoria de Adicional');
	}

	public function save(Request $request){
		$this->_validate($request);

		try{
			$request->merge(['adicional' => $request->adicional ? true : false]);
			CategoriaAdicional::create([
				'nome' => $request->input('nome'),
				'limite_escolha' => $request->input('limite_escolha'),
				'adicional' => $request->adicional ? true : false,
			]);
			session()->flash('mensagem_sucesso', 'Categoria adicionada com sucesso!');
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro: ' . $e->getMessage());
		}

		$voltar = $request->input('voltar', '/categoriasAdicional');
		return redirect($voltar ?: '/categoriasAdicional');
	}

	public function update(Request $request){
		$this->_validate($request);

		$resp = CategoriaAdicional::find($request->id);
		if(!$resp){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/categoriasAdicional');
		}

		$resp->nome = $request->input('nome');
		$resp->limite_escolha = $request->input('limite_escolha');
		$resp->adicional = $request->adicional ? true : false;

		if($resp->save()){
			session()->flash('mensagem_sucesso', 'Categoria editada com sucesso!');
		}else{
			session()->flash('mensagem_erro', 'Erro ao editar categoria!');
		}

		$voltar = $request->input('voltar', '/categoriasAdicional');
		return redirect($voltar ?: '/categoriasAdicional');
	}

	private function _validate(Request $request, $fileExist = true){
		$rules = [
			'nome' => 'required|max:50',
			'limite_escolha' => 'required|numeric|min:1',
		];

		$messages = [
			'nome.required' => 'O campo nome e obrigatorio.',
			'nome.max' => 'Maximo de 50 caracteres.',
			'limite_escolha.required' => 'O campo limite e obrigatorio.',
			'limite_escolha.min' => 'O limite minimo e 1.',
		];
		$this->validate($request, $rules, $messages);
	}

	public function delete($id){
		try{
			$cat = CategoriaAdicional::find($id);
			if(!$cat){
				session()->flash('mensagem_erro', 'Categoria nao encontrada.');
				return redirect('/categoriasAdicional');
			}
			$cat->delete();
			session()->flash('mensagem_sucesso', 'Categoria removida com sucesso!');
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro ao remover: ' . $e->getMessage());
		}
		return redirect('/categoriasAdicional');
	}
}
