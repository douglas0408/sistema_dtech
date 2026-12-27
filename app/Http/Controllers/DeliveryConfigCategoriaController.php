<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaProdutoDelivery;
use App\Models\ListaComplementoDelivery;
use App\Models\ComplementoDelivery;
use App\Models\ProdutoDelivery;
use App\Models\TamanhoPizza;

class DeliveryConfigCategoriaController extends Controller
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
		$categorias = CategoriaProdutoDelivery::orderBy('nome')->get();
		$existeCategoriaPizza = $this->existeCategoriaPizza($categorias);
		return view('categoriaDelivery/list')
		->with('categorias', $categorias)
		->with('existeCategoriaPizza', $existeCategoriaPizza)
		->with('title', 'Categorias de Delivery');
	}

	private function existeCategoriaPizza($categorias){
		$tamanhoFirst = count(TamanhoPizza::all()) > 0 ? true : false;
		foreach($categorias as $c){
			if(strpos(strtolower($c->nome), 'izza') !== false){
				if(!$tamanhoFirst) return true;
			}
		}
		return false;
	}

	public function new(){
		return view('categoriaDelivery/register')
		->with('title', 'Cadastrar Categoria para Delivery');
	}

	public function request(Request $request){
		// rota legada mantida
		return redirect('/deliveryCategoria');
	}

	public function save(Request $request){
		$category = new CategoriaProdutoDelivery();
		$this->_validate($request);

		$file = $request->file('file');
		$extensao = $file->getClientOriginalExtension();
		$nomeImagem = md5($file->getClientOriginalName().microtime()).".".$extensao;
		$request->merge(['path' => $nomeImagem]);

		$upload = $file->move(public_path('imagens_categorias'), $nomeImagem);

		if(!$upload){
			session()->flash('mensagem_erro', 'Erro ao realizar upload da imagem.');
		}else{
			$result = $category->create($request->only(['nome', 'descricao', 'path']));
			if($result){
				session()->flash("mensagem_sucesso", "Categoria cadastrada com sucesso.");
			}else{
				session()->flash('mensagem_erro', 'Erro ao cadastrar categoria.');
			}
		}
		return redirect('/deliveryCategoria');
	}

	public function edit($id){
		$resp = CategoriaProdutoDelivery::find($id);
		if(!$resp){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/deliveryCategoria');
		}

		return view('categoriaDelivery/register')
		->with('categoria', $resp)
		->with('title', 'Editar Categoria de Delivery');
	}

	public function additional($id){
		$adicionais = ComplementoDelivery::orderBy('nome')->get();
		$resp = CategoriaProdutoDelivery::find($id);
		if(!$resp){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/deliveryCategoria');
		}

		return view('categoriaDelivery/additional')
		->with('categoria', $resp)
		->with('adicionais', $adicionais)
		->with('title', 'Adicionais da Categoria');
	}

	public function update(Request $request){
		$id = $request->input('id');
		$resp = CategoriaProdutoDelivery::find($id);
		if(!$resp){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/deliveryCategoria');
		}

		$this->_validate($request, false);

		$resp->nome = $request->input('nome');
		$resp->descricao = $request->input('descricao') ?? '';

		if($request->hasFile('file')){
			$public = getenv('SERVIDOR_WEB') ? 'public/' : '';
			if(!empty($resp->path) && file_exists($public.'imagens_categorias/'.$resp->path)){
				@unlink($public.'imagens_categorias/'.$resp->path);
			}
			$file = $request->file('file');
			$extensao = $file->getClientOriginalExtension();
			$nomeImagem = md5($file->getClientOriginalName().microtime()).".".$extensao;
			$file->move(public_path('imagens_categorias'), $nomeImagem);
			$resp->path = $nomeImagem;
		}

		$result = $resp->save();
		if($result){
			session()->flash('mensagem_sucesso', 'Categoria editada com sucesso!');
		}else{
			session()->flash('mensagem_erro', 'Erro ao editar categoria!');
		}
		return redirect('/deliveryCategoria');
	}

	public function delete($id){
		$categoria = CategoriaProdutoDelivery::find($id);
		if(!$categoria){
			session()->flash('mensagem_erro', 'Registro nao encontrado!');
			return redirect('/deliveryCategoria');
		}

		$public = getenv('SERVIDOR_WEB') ? 'public/' : '';
		if(!empty($categoria->path) && file_exists($public.'imagens_categorias/'.$categoria->path)){
			@unlink($public.'imagens_categorias/'.$categoria->path);
		}
		if($categoria->delete()){
			session()->flash('mensagem_sucesso', 'Registro removido!');
		}else{
			session()->flash('mensagem_erro', 'Erro!');
		}
		return redirect('/deliveryCategoria');
	}

	public function removeAditional($id){
		$additional = ListaComplementoDelivery::where('id', $id)->first();
		if(!$additional){
			session()->flash('mensagem_erro', 'Registro nao encontrado!');
			return redirect('/deliveryCategoria');
		}
		$catId = $additional->categoria_id;
		if($additional->delete()){
			session()->flash('mensagem_sucesso', 'Registro removido!');
		}else{
			session()->flash('mensagem_erro', 'Erro!');
		}
		return redirect('/deliveryCategoria/additional/'.$catId);
	}

	private function _validate(Request $request, $fileExist = true){
		$rules = [
			'nome' => 'required|max:50',
			'descricao' => 'required|max:120',
			'file' => $fileExist ? 'required' : ''
		];

		$messages = [
			'nome.required' => 'O campo nome e obrigatorio.',
			'nome.max' => '50 caracteres maximos permitidos.',
			'descricao.required' => 'O campo descricao e obrigatorio.',
			'descricao.max' => '120 caracteres maximos permitidos.',
			'file.required' => 'O campo imagem e obrigatorio.'
		];
		$this->validate($request, $rules, $messages);
	}

	private function _validateAdd(Request $request){
		$rules = [
			'adicional' => 'required',
		];
		$messages = [
			'adicional.required' => 'Erro, Campo obrigatorio, invalido ou complemento ja esta presente.'
		];
		$this->validate($request, $rules, $messages);
	}

	public function saveAditional(Request $request){
		$adicional = $request->input('adicional');
		$request->merge(['adicional' => $adicional]);

		$tst = ComplementoDelivery::where('id', $adicional)->first();
		if(!$tst){
			$request->merge(['adicional' => '']);
		}

		$res = ListaComplementoDelivery::where('categoria_id', $request->categoria)
		->where('complemento_id', $adicional)
		->first();

		if($res){
			$request->merge(['adicional' => '']);
		}

		$this->_validateAdd($request);

		ListaComplementoDelivery::create([
			'categoria_id' => $request->categoria,
			'complemento_id' => $adicional
		]);

		session()->flash('mensagem_sucesso', 'Adicional atribuido!');
		return redirect('/deliveryCategoria/additional/'.$request->categoria);
	}

	public function ingredientes($id){
		$categoria = CategoriaProdutoDelivery::find($id);
		if(!$categoria){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/deliveryCategoria');
		}
		$produtos = ProdutoDelivery::where('categoria_id', $categoria->id)->orderBy('id')->get();
		$adicionais = ComplementoDelivery::with('categoria')->orderBy('nome')->get();

		return view('categoriaDelivery/ingredientes')
		->with('categoria', $categoria)
		->with('produtos', $produtos)
		->with('adicionais', $adicionais)
		->with('title', 'Ingredientes da categoria');
	}

	public function salvarIngredientesLote(Request $request){
		$categoria = CategoriaProdutoDelivery::find($request->categoria_id);
		if(!$categoria){
			session()->flash('mensagem_erro', 'Categoria nao encontrada.');
			return redirect('/deliveryCategoria');
		}

		$ids = $request->input('adicionais', []);
		if(!is_array($ids) || count($ids) == 0){
			$um = (int)$request->input('adicional');
			if($um > 0) $ids = [$um];
		}
		$ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
		if(count($ids) == 0){
			session()->flash('mensagem_erro', 'Selecione o ingrediente para adicionar.');
			return redirect('/deliveryCategoria/ingredientes/'.$categoria->id);
		}

		$produtos = ProdutoDelivery::where('categoria_id', $categoria->id)->get();
		if(count($produtos) == 0){
			session()->flash('mensagem_erro', 'Esta categoria nao tem produtos.');
			return redirect('/deliveryCategoria/ingredientes/'.$categoria->id);
		}

		$incluidos = 0;
		$jaTinham = 0;
		foreach($produtos as $produto){
			foreach($ids as $complementoId){
				$existe = ListaComplementoDelivery::where('produto_id', $produto->id)
				->where('complemento_id', $complementoId)
				->first();
				if($existe){
					$jaTinham++;
					continue;
				}
				ListaComplementoDelivery::create([
					'produto_id' => $produto->id,
					'complemento_id' => $complementoId,
					'tipo' => 'adicional',
					'quantidade_minima' => 0,
					'quantidade_maxima' => 10
				]);
				$incluidos++;
			}
		}

		session()->flash('mensagem_sucesso', 'Ingrediente aplicado em lote. Inclusoes: '.$incluidos.'. Ja existiam: '.$jaTinham.'.');
		return redirect('/deliveryCategoria/ingredientes/'.$categoria->id);
	}
}
