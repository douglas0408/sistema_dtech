<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaProdutoEcommerce;
use App\Models\ProdutoEcommerce;
use Illuminate\Support\Str;

class CategoriaProdutoEcommerceController extends Controller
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
		$categorias = CategoriaProdutoEcommerce::
		all();

		return view('categoriasEcommerce/list')
		->with('categorias', $categorias)
		->with('title', 'Categorias');
	}

	public function new(){
		return view('categoriasEcommerce/register')
		->with('title', 'Cadastrar Categoria');
	}

	public function save(Request $request){

		$category = new CategoriaProdutoEcommerce();
		$this->_validate($request);

		$nomeImagem = "";
		if($request->hasFile('file')){
    		//unlink anterior
			$file = $request->file('file');
			$nomeImagem = Str::random(20).".png";
			$upload = $file->move(public_path('ecommerce/categorias'), $nomeImagem);
		}
		$request->merge(['img' => $nomeImagem]);
		$result = $category->create($request->all());

		if($result){
			session()->flash("mensagem_sucesso", "Cadastrado com sucesso!!");
		}else{
			session()->flash('mensagem_erro', 'Erro ao cadastrar categoria.');
		}

		return redirect('/categoriaEcommerce');
	}

	public function edit($id){
		$categoria = new CategoriaProdutoEcommerce(); 

		$resp = $categoria
		->where('id', $id)->first();  


		return view('categoriasEcommerce/register')
		->with('categoria', $resp)
		->with('title', 'Editar Categoria');
		
	}

	public function update(Request $request){
		$categoria = new CategoriaProdutoEcommerce();

		$id = $request->input('id');
		$resp = $categoria
		->where('id', $id)->first(); 

		$this->_validate($request, true);

		$nomeImagem = $resp->img;
		if($request->hasFile('file')){
    		//unlink anterior

			if($resp->img != "" && file_exists(public_path('ecommerce/categorias'). "/".$resp->img)){
				unlink(public_path('ecommerce/categorias'). "/".$resp->img);
			}
			$file = $request->file('file');
			$nomeImagem = Str::random(20).".png";
			$upload = $file->move(public_path('ecommerce/categorias'), $nomeImagem);
		}

		$resp->nome = $request->input('nome');
		$resp->img = $nomeImagem;

		$result = $resp->save();
		if($result){
			session()->flash('mensagem_sucesso', 'Categoria editada com sucesso!');
		}else{
			session()->flash('mensagem_erro', 'Erro ao editar categoria!');
		}

		return redirect('/categoriaEcommerce'); 
	}

	public function delete($id){
		try{
			$categoria = CategoriaProdutoEcommerce::where('id', $id)->first();
			if(!$categoria){
				session()->flash('mensagem_erro', 'Categoria não encontrada.');
				return redirect('/categoriaEcommerce');
			}

			// produtos desta categoria ficam sem categoria
			ProdutoEcommerce::where('categoria_id', $categoria->id)->update(['categoria_id' => null]);

			if($categoria->img != "" && file_exists(public_path("ecommerce/categorias/").$categoria->img)){
				unlink(public_path("ecommerce/categorias/").$categoria->img);
			}

			$categoria->delete();
			session()->flash('mensagem_sucesso', 'Categoria removida. Produtos vinculados ficaram sem categoria.');
			return redirect('/categoriaEcommerce');
		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro ao remover: '.$e->getMessage());
			return redirect('/categoriaEcommerce');
		}
	}


	private function _validate(Request $request, $update = false){
		$rules = [
			'nome' => 'required|max:50',
			'file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096'
		];

		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'file.mimes' => 'Imagem deve ser JPG, PNG ou WEBP.',
			'nome.max' => '50 caracteres maximos permitidos.'
		];
		$this->validate($request, $rules, $messages);
	}

}
