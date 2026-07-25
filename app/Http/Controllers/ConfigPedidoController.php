<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeliveryConfig;
use App\Models\TelaPedido;

class ConfigPedidoController extends Controller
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
		$config = DeliveryConfig::first();
		$telas = TelaPedido::orderBy('nome')->get();
		return view('configPedido/index')
			->with('config', $config)
			->with('telas', $telas)
			->with('title', 'Configurações de Pedido');
	}

	public function save(Request $request){
		$config = DeliveryConfig::first();
		if($config){
			$p = (int)($request->prioridade_fila_delivery ?? 1);
			if($p < 0) $p = 0;
			if($p > 10) $p = 10;
			$l = (int)($request->largura_card_producao ?? 2);
			if($l < 1) $l = 1;
			if($l > 5) $l = 5;
			$config->prioridade_fila_delivery = $p;
			$config->largura_card_producao = $l;
			$config->save();
		}

		$prioridades = $request->prioridade_tela ?? [];
		if(is_array($prioridades)){
			foreach($prioridades as $telaId => $val){
				$tela = TelaPedido::find((int)$telaId);
				if($tela){
					$v = (int)$val;
					if($v < 0) $v = 0;
					if($v > 10) $v = 10;
					$tela->prioridade_fila = $v;
					$tela->save();
				}
			}
		}

		session()->flash('mensagem_sucesso', 'Configurações de pedido salvas!');
		return redirect('/configPedido');
	}
}
