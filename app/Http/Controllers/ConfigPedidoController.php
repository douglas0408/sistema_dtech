<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\DeliveryConfig;
use App\Models\TelaPedido;
use App\Models\ConfigCaixa;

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
		$pdv = null;
		try { $pdv = ConfigCaixa::orderBy('id', 'desc')->first(); } catch (\Throwable $e) {}
		return view('configPedido/index')
			->with('config', $config)
			->with('telas', $telas)
			->with('pdv', $pdv)
			->with('title', 'Configurações de Pedido');
	}

	public function impressoraDelivery(){
		$nome = '';
		$origem = 'pdv';
		try {
			$cfg = DeliveryConfig::first();
			if ($cfg && Schema::hasColumn($cfg->getTable(), 'impressora_delivery')) {
				$n = trim((string)($cfg->impressora_delivery ?? ''));
				if ($n !== '' && strtoupper($n) !== '__PDV__') {
					$nome = $n;
					$origem = 'delivery';
				}
			}
		} catch (\Throwable $e) {}
		if ($nome === '') {
			try {
				$pdv = ConfigCaixa::orderBy('id', 'desc')->first();
				if ($pdv && !empty($pdv->impressora_nome)) {
					$nome = trim((string)$pdv->impressora_nome);
					$origem = 'pdv';
				}
			} catch (\Throwable $e) {}
		}
		return response()->json(['ok' => true, 'impressora' => $nome, 'origem' => $origem]);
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
			if (Schema::hasColumn($config->getTable(), 'impressora_delivery')) {
				$imp = trim((string)$request->input('impressora_delivery', ''));
				if ($imp === '__PDV__') $imp = '';
				$config->impressora_delivery = ($imp === '') ? null : mb_substr($imp, 0, 120);
			}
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

		$imps = $request->impressora_tela ?? [];
		if(is_array($imps) && Schema::hasColumn('tela_pedidos', 'impressora_nome')){
			foreach($imps as $telaId => $nome){
				$tela = TelaPedido::find((int)$telaId);
				if(!$tela) continue;
				$nome = trim((string)$nome);
				if($nome === '__PDV__') $nome = '';
				$tela->impressora_nome = ($nome === '') ? null : mb_substr($nome, 0, 120);
				$tela->save();
			}
		}

		session()->flash('mensagem_sucesso', 'Configurações de pedido salvas!');
		return redirect('/configPedido');
	}
}
