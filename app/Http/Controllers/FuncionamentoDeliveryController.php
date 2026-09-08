<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FuncionamentoDelivery;

class FuncionamentoDeliveryController extends Controller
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
		$lista = FuncionamentoDelivery::orderByRaw("FIELD(dia,'DOMINGO','SEGUNDA','TERÇA','QUARTA','QUINTA','SEXTA','SABADO')")
			->orderBy('inicio_expediente')
			->get();
		$porDia = [];
		foreach(FuncionamentoDelivery::dias() as $d){
			$porDia[$d] = [];
		}
		foreach($lista as $f){
			if(!isset($porDia[$f->dia])) $porDia[$f->dia] = [];
			$porDia[$f->dia][] = $f;
		}
		return view('funcionamentoDelivery/index')
			->with('porDia', $porDia)
			->with('dias', FuncionamentoDelivery::dias())
			->with('title', 'Horários de funcionamento');
	}

	public function save(Request $request){
		$dia = strtoupper(trim((string)$request->dia));
		$inicio = trim((string)$request->inicio);
		$fim = trim((string)$request->fim);
		if(!in_array($dia, FuncionamentoDelivery::dias(), true)){
			session()->flash('mensagem_erro', 'Dia inválido.');
			return redirect('/funcionamentoDelivery');
		}
		if(strlen($inicio) < 4 || strlen($fim) < 4){
			session()->flash('mensagem_erro', 'Informe início e fim no formato HH:MM.');
			return redirect('/funcionamentoDelivery');
		}
		if($request->id){
			$f = FuncionamentoDelivery::find($request->id);
			if(!$f){
				session()->flash('mensagem_erro', 'Período não encontrado.');
				return redirect('/funcionamentoDelivery');
			}
			$f->inicio_expediente = $inicio;
			$f->fim_expediente = $fim;
			$f->save();
			session()->flash('mensagem_sucesso', 'Período atualizado.');
		}else{
			FuncionamentoDelivery::create([
				'dia' => $dia,
				'ativo' => true,
				'inicio_expediente' => $inicio,
				'fim_expediente' => $fim,
			]);
			session()->flash('mensagem_sucesso', 'Período adicionado.');
		}
		return redirect('/funcionamentoDelivery');
	}

	public function edit($id){
		return $this->index()->with('editando', FuncionamentoDelivery::find($id));
	}

	public function alterarStatus($id){
		$f = FuncionamentoDelivery::find($id);
		if(!$f){
			session()->flash('mensagem_erro', 'Registro não encontrado.');
			return redirect('/funcionamentoDelivery');
		}
		$f->ativo = !$f->ativo;
		$f->save();
		session()->flash('mensagem_sucesso', $f->dia.' '.($f->ativo ? 'ativado' : 'desativado').'.');
		return redirect('/funcionamentoDelivery');
	}

	public function delete($id){
		$f = FuncionamentoDelivery::find($id);
		if($f) $f->delete();
		session()->flash('mensagem_sucesso', 'Período removido.');
		return redirect('/funcionamentoDelivery');
	}
}
