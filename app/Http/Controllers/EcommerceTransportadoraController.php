<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EcommerceTransportadora;

class EcommerceTransportadoraController extends Controller
{
	public function __construct()
	{
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if (!$value) {
				return redirect('/login');
			}
			return $next($request);
		});
	}

	public function index()
	{
		$itens = EcommerceTransportadora::orderBy('ordem')->orderBy('nome')->get();
		return view('ecommerceTransportadora/list')
			->with('itens', $itens)
			->with('title', 'Transportadoras alternativas');
	}

	public function save(Request $request)
	{
		$request->validate([
			'nome' => 'required|max:80',
			'valor' => 'required',
			'prazo_dias' => 'required|integer|min:1|max:90',
		], [
			'nome.required' => 'Informe o nome da transportadora.',
			'valor.required' => 'Informe o valor do frete.',
		]);

		$valor = function_exists('__replace') ? __replace($request->valor) : str_replace(['.', ','], ['', '.'], $request->valor);

		if ($request->id) {
			$t = EcommerceTransportadora::find($request->id);
			if (!$t) {
				session()->flash('mensagem_erro', 'Registro não encontrado.');
				return redirect('/ecommerceTransportadora');
			}
		} else {
			$t = new EcommerceTransportadora();
		}

		$t->nome = $request->nome;
		$t->valor = $valor;
		$t->prazo_dias = (int)$request->prazo_dias;
		$t->ativo = $request->input('ativo') ? 1 : 0;
		$t->ordem = (int)($request->ordem ?? 0);
		$t->save();

		session()->flash('mensagem_sucesso', 'Transportadora salva!');
		return redirect('/ecommerceTransportadora');
	}

	public function delete($id)
	{
		$t = EcommerceTransportadora::find($id);
		if ($t) {
			$t->delete();
			session()->flash('mensagem_sucesso', 'Removida.');
		}
		return redirect('/ecommerceTransportadora');
	}
}
