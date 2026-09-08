<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdutoDelivery;
use App\Models\ProdutoDeliveryItemRemover;

class DeliveryProdutoRemoverController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			// cadastro exige login; webapp do cliente nao
			if (strpos($request->path(), 'cardapio') === 0) {
				return $next($request);
			}
			$value = session('user_logged');
			if(!$value){
				return redirect('/login');
			}
			return $next($request);
		});
	}

	public function index($id){
		$produto = ProdutoDelivery::with('produto')->find($id);
		if(!$produto){
			session()->flash('mensagem_erro', 'Produto nao encontrado.');
			return redirect('/deliveryProduto');
		}
		$itens = ProdutoDeliveryItemRemover::where('produto_delivery_id', $id)->orderBy('nome')->get();
		return view('produtoDelivery/itens_remover')
			->with('produto', $produto)
			->with('itens', $itens)
			->with('title', 'Itens a remover');
	}

	public function save(Request $request){
		$produtoId = (int)$request->input('produto_id');
		$nome = trim((string)$request->input('nome'));
		$produto = ProdutoDelivery::find($produtoId);
		if(!$produto){
			session()->flash('mensagem_erro', 'Produto nao encontrado.');
			return redirect('/deliveryProduto');
		}
		if($nome === '' || mb_strlen($nome) > 120){
			session()->flash('mensagem_erro', 'Informe o nome do item (ate 120 caracteres).');
			return redirect('/deliveryProduto/itensRemover/'.$produtoId);
		}
		ProdutoDeliveryItemRemover::create([
			'produto_delivery_id' => $produtoId,
			'nome' => $nome,
		]);
		session()->flash('mensagem_sucesso', 'Item cadastrado.');
		return redirect('/deliveryProduto/itensRemover/'.$produtoId);
	}

	public function delete($id){
		$item = ProdutoDeliveryItemRemover::find($id);
		if(!$item){
			session()->flash('mensagem_erro', 'Item nao encontrado.');
			return redirect('/deliveryProduto');
		}
		$pid = $item->produto_delivery_id;
		$item->delete();
		session()->flash('mensagem_sucesso', 'Item removido.');
		return redirect('/deliveryProduto/itensRemover/'.$pid);
	}

	/** Webapp: passo para o cliente escolher o que retirar */
	public function webapp($id){
		$produto = ProdutoDelivery::with('produto')->find($id);
		if(!$produto){
			return redirect('/cardapio');
		}
		$itens = collect();
		try {
			$ids = \App\Models\ListaComplementoDelivery::where('produto_id', $id)->where('tipo','remover')->pluck('complemento_id');
			$comps = \App\Models\ComplementoDelivery::whereIn('id', $ids)->orderBy('nome')->get();
			foreach($comps as $c){
				$itens->push((object)['nome' => $c->nome()]);
			}
		} catch (\Throwable $e) {}
		if($itens->count() < 1){
			$itens = ProdutoDeliveryItemRemover::where('produto_delivery_id', $id)->orderBy('nome')->get();
		}
		if($itens->count() < 1){
			return redirect('/cardapio/acompanhamento/'.$id);
		}
		$nomeProd = $produto->produto->nome ?? 'Produto';
		$ingredientes = trim((string)($produto->ingredientes ?? ''));
		$valorBase = (float)($produto->valor ?? 0);
		return view('delivery/retirar')
			->with('produto', $produto)
			->with('itens', $itens)
			->with('nomeProd', $nomeProd)
			->with('ingredientes', $ingredientes)
			->with('valorBase', $valorBase)
			->with('title', 'Retirar itens');
	}
}
