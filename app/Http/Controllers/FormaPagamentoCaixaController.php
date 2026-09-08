<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormaPagamentoCaixa;

class FormaPagamentoCaixaController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			if(!session('user_logged')) return redirect('/login');
			return $next($request);
		});
	}

	public function save(Request $request){
		$usuarioId = function_exists('get_id_user') ? get_id_user() : 0;
		$id = $request->id ? (int)$request->id : 0;
		$nome = trim($request->nome ?? '');
		$codigo = trim($request->codigo ?? '99');
		$tecla = strtolower(substr(trim($request->tecla ?? ''), 0, 1));
		$ordem = (int)($request->ordem ?? 0);
		$ativo = $request->has('ativo') ? 1 : (($request->input('ativo') === '1') ? 1 : 0);
		if($request->input('ativo') === '1') $ativo = 1;

		if($nome === ''){
			session()->flash('mensagem_erro', 'Informe o nome da forma de pagamento.');
			return redirect()->back();
		}

		$data = [
			'usuario_id' => $usuarioId,
			'nome' => $nome,
			'codigo' => $codigo !== '' ? $codigo : '99',
			'tecla' => $tecla,
			'ordem' => $ordem,
			'ativo' => $ativo ? 1 : 0,
		];

		if($id > 0){
			$f = FormaPagamentoCaixa::where('id', $id)->where('usuario_id', $usuarioId)->first();
			if($f){
				foreach($data as $k=>$v){ if($k != 'usuario_id') $f->$k = $v; }
				$f->save();
				session()->flash('mensagem_sucesso', 'Forma de pagamento atualizada!');
			}
		}else{
			FormaPagamentoCaixa::create($data);
			session()->flash('mensagem_sucesso', 'Forma de pagamento cadastrada!');
		}
		return redirect('/frenteCaixa/config');
	}

	public function delete($id){
		$uid = function_exists('get_id_user') ? get_id_user() : 0;
		$f = FormaPagamentoCaixa::where('id', $id)->where('usuario_id', $uid)->first();
		if($f){
			$f->delete();
			session()->flash('mensagem_sucesso', 'Forma de pagamento removida!');
		}
		return redirect('/frenteCaixa/config');
	}
}
