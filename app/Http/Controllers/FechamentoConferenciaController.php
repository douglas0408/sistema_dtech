<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AberturaCaixa;
use App\Models\VendaCaixa;
use App\Models\FormaPagamentoCaixa;
use App\Models\FechamentoConferencia;
use App\Models\ConfigCaixa;

class FechamentoConferenciaController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				return redirect('/login');
			}
			return $next($request);
		});
	}

	public function form(){
		$ctx = $this->periodoAberto();
		if(!$ctx['abertura']){
			return redirect('/frenteCaixa')->with('erro', 'O caixa esta fechado!!');
		}
		$formas = $this->formas();
		$somas = $this->somarPorForma($ctx['vendas'], $formas);
		$fundo = (float)($ctx['abertura']->valor ?? $ctx['abertura']->valor_abertura ?? 0);
		return view('frontBox/fechar_caixa')
			->with('abertura', $ctx['abertura'])
			->with('vendas', $ctx['vendas'])
			->with('somas', $somas)
			->with('fundo', $fundo)
			->with('title', 'Fechar caixa');
	}

	public function salvar(Request $request){
		$pend = $this->pedidosAbertosResumo();
		if(!empty($pend['total'])){
			$msg = 'Nao e possivel fechar o caixa. Existem '.$pend['total'].' pedido(s) em aberto (comandas/QR/autoatendimento). Baixe ou finalize antes.';
			if($request->expectsJson() || $request->ajax()){
				return response()->json(['ok'=>false,'erro'=>$msg,'pendentes'=>$pend], 422);
			}
			return redirect()->back()->with('erro', $msg);
		}
		$ctx = $this->periodoAberto();
		$abertura = $ctx['abertura'];
		if(!$abertura){
			return redirect('/frenteCaixa')->with('erro', 'O caixa esta fechado!!');
		}
		$formas = $this->formas();
		$somas = $this->somarPorForma($ctx['vendas'], $formas);
		$fundo = (float)($abertura->valor ?? $abertura->valor_abertura ?? 0);

		$itens = [];
		$totSis = 0;
		$totInf = 0;
		foreach($somas as $code => $row){
			$sis = (float)$row['sistema'];
			if($code === '01'){
				$sis = $sis + $fundo;
			}
			$inf = $this->parseMoney($request->input('inf_'.$code, '0'));
			$dif = $inf - $sis;
			$itens[] = [
				'codigo' => $code,
				'nome' => $row['nome'],
				'sistema' => round($sis, 2),
				'informado' => round($inf, 2),
				'diferenca' => round($dif, 2),
				'eh_dinheiro' => $code === '01',
			];
			$totSis += $sis;
			$totInf += $inf;
		}

		$conf = FechamentoConferencia::create([
			'abertura_id' => $abertura->id,
			'usuario_id' => function_exists('get_id_user') ? get_id_user() : 0,
			'itens_json' => json_encode($itens, JSON_UNESCAPED_UNICODE),
			'valor_sistema' => round($totSis, 2),
			'valor_informado' => round($totInf, 2),
			'diferenca' => round($totInf - $totSis, 2),
			'fundo_caixa' => $fundo,
		]);

		$ultima = VendaCaixa::orderBy('id', 'desc')->first();
		$abertura->ultima_venda = $ultima ? $ultima->id : 0;
		$abertura->save();

		return redirect('/frenteCaixa/fechamentoConferencia/'.$conf->id);
	}

	public function relatorio($id){
		$conf = FechamentoConferencia::find($id);
		if(!$conf){
			return redirect('/frenteCaixa/fechamentos');
		}
		$cfg = null;
		try {
			$uid = $conf->usuario_id ?: (function_exists('get_id_user') ? get_id_user() : 0);
			$cfg = ConfigCaixa::where('usuario_id', $uid)->first();
			if(!$cfg) $cfg = ConfigCaixa::orderBy('id','desc')->first();
		} catch (\Throwable $e) {}
		return view('frontBox/fechamento_conferencia')
			->with('conf', $conf)
			->with('itens', $conf->itens())
			->with('cfgCaixa', $cfg)
			->with('title', 'Relatorio de fechamento');
	}

	private function periodoAberto(){
		$abertura = AberturaCaixa::where('ultima_venda', 0)->orderBy('id', 'desc')->first();
		$ultimaFechada = AberturaCaixa::where('ultima_venda', '>', 0)->orderBy('id', 'desc')->first();
		$ultimaVenda = VendaCaixa::orderBy('id', 'desc')->first();
		$vendas = collect();
		if($ultimaVenda){
			$ini = $ultimaFechada ? ((int)$ultimaFechada->ultima_venda + 1) : 0;
			$vendas = VendaCaixa::whereBetween('id', [$ini, $ultimaVenda->id])->get();
		}
		return compact('abertura', 'vendas');
	}

	private function formas(){
		$uid = function_exists('get_id_user') ? get_id_user() : 0;
		$lista = collect();
		try {
			if(class_exists(FormaPagamentoCaixa::class)){
				$lista = FormaPagamentoCaixa::listarAtivas($uid);
			}
		} catch (\Throwable $e) {}
		if(!$lista || $lista->count() < 1){
			$lista = collect([
				(object)['nome'=>'Dinheiro','codigo'=>'01'],
				(object)['nome'=>'Cartão de Débito','codigo'=>'04'],
				(object)['nome'=>'Cartão de Crédito','codigo'=>'03'],
				(object)['nome'=>'PIX','codigo'=>'17'],
			]);
		}
		return $lista;
	}

	private function somarPorForma($vendas, $formas){
		$map = [];
		foreach($formas as $f){
			$code = $this->normCode($f->codigo ?? '');
			if($code === '') continue;
			$map[$code] = ['nome' => $f->nome, 'codigo' => $code, 'sistema' => 0.0];
		}
		$labels = [
			'01' => 'Dinheiro', '03' => 'Cartão de Crédito', '04' => 'Cartão de Débito',
			'17' => 'PIX', '99' => 'Outros',
		];
		foreach($vendas as $v){
			$parts = [];
			for($i=1;$i<=3;$i++){
				$tp = $v->{'tipo_pagamento_'.$i} ?? null;
				$vl = (float)($v->{'valor_pagamento_'.$i} ?? 0);
				if($tp !== null && $tp !== '' && $vl > 0){
					$parts[] = [$this->normCode($tp), $vl];
				}
			}
			if(!$parts){
				$parts[] = [$this->normCode($v->tipo_pagamento ?? '99'), (float)($v->valor_total ?? 0)];
			}
			$troco = (float) str_replace(',', '.', (string)($v->troco ?? 0));
			if($troco < 0) $troco = 0;
			$venda = (float) str_replace(',', '.', (string)($v->valor_total ?? 0));
			$aplicouTroco = false;
			foreach($parts as [$code, $vl]){
				if($code === '') $code = '99';
				if($code === '01' && !$aplicouTroco){
					if($troco <= 0.009 && $venda > 0 && $vl > $venda + 0.009){
						$troco = $vl - $venda;
					}
					if($troco > 0.009 && $vl > $troco){
						$vl -= $troco;
					}
					if($vl < 0) $vl = 0;
					$aplicouTroco = true;
				}
				if(!isset($map[$code])){
					$map[$code] = ['nome' => $labels[$code] ?? $code, 'codigo' => $code, 'sistema' => 0.0];
				}
				$map[$code]['sistema'] += $vl;
			}
		}
		return $map;
	}

	private function normCode($tp){
		$s = strtoupper(trim((string)$tp));
		if($s === 'DINHEIRO' || $s === 'D') return '01';
		if($s === 'CREDITO' || $s === 'CRÉDITO' || $s === 'C') return '03';
		if($s === 'DEBITO' || $s === 'DÉBITO' || $s === 'E') return '04';
		if($s === 'PIX' || $s === 'P') return '17';
		$d = preg_replace('/\D+/', '', $s);
		if($d !== '') return str_pad(substr($d, -2), 2, '0', STR_PAD_LEFT);
		return $s;
	}

	public function printRaw($id){
		$conf = FechamentoConferencia::find($id);
		if(!$conf){
			return response("FECHAMENTO NAO ENCONTRADO\n", 404)->header('Content-Type', 'text/plain; charset=utf-8');
		}
		$ESC = "\x1B";
		$GS = "\x1D";
		$init = $ESC."@";
		$center = $ESC."a\x01";
		$left = $ESC."a\x00";
		$boldOn = $ESC."E\x01";
		$boldOff = $ESC."E\x00";
		$cut = $GS."V\x00";
		$lines = [];
		$lines[] = $init.$center.$boldOn."FECHAMENTO DE CAIXA".$boldOff;
		$lines[] = $center."RELATORIO #".$conf->id;
		$lines[] = $center.\Carbon\Carbon::parse($conf->created_at)->format('d/m/Y H:i');
		$lines[] = $left.str_repeat('-', 32);
		if((float)$conf->fundo_caixa > 0){
			$lines[] = $this->par("FUNDO", $this->brl($conf->fundo_caixa));
		}
		foreach($conf->itens() as $it){
			$nome = mb_strtoupper($it['nome'] ?? '', 'UTF-8');
			$lines[] = $boldOn.$nome.$boldOff;
			$lines[] = $this->par("SISTEMA", $this->brl($it['sistema'] ?? 0));
			$lines[] = $this->par("INFORMADO", $this->brl($it['informado'] ?? 0));
			$d = (float)($it['diferenca'] ?? 0);
			if($d < 0) $lab = "FALTA ".$this->brl(abs($d));
			elseif($d > 0) $lab = "SOBRA ".$this->brl($d);
			else $lab = "CONFERIDO";
			$lines[] = $lab;
			$lines[] = str_repeat('-', 32);
		}
		$lines[] = $this->par("TOTAL SISTEMA", $this->brl($conf->valor_sistema));
		$lines[] = $this->par("TOTAL INFORMADO", $this->brl($conf->valor_informado));
		$dg = (float)$conf->diferenca;
		if($dg < 0) $lines[] = $boldOn."FALTA GERAL ".$this->brl(abs($dg)).$boldOff;
		elseif($dg > 0) $lines[] = $boldOn."SOBRA GERAL ".$this->brl($dg).$boldOff;
		else $lines[] = $boldOn."CAIXA CONFERIDO".$boldOff;
		$lines[] = "";
		$lines[] = $center."OPERADOR CIENTE";
		$lines[] = "";
		$lines[] = "";
		$out = implode("\n", $lines)."\n\n".$cut;
		return response($out)->header('Content-Type', 'text/plain; charset=utf-8');
	}

	private function brl($n){
		return 'R$ '.number_format((float)$n, 2, ',', '.');
	}

	private function par($l, $v){
		$l = mb_substr($l, 0, 16, 'UTF-8');
		return str_pad($l, 16).$v;
	}

	private function parseMoney($v){
		$v = trim((string)$v);
		if($v === '') return 0;
		$v = str_replace(['R$',' '], '', $v);
		if(strpos($v, ',') !== false){
			$v = str_replace('.', '', $v);
			$v = str_replace(',', '.', $v);
		}
		return (float)$v;
	}

	public function pedidosPendentes()
	{
		$r = $this->pedidosAbertosResumo();
		return response()->json($r, 200);
	}

	private function pedidosAbertosResumo()
	{
		$out = ['total' => 0, 'comandas' => 0, 'qrcode' => 0, 'auto' => 0, 'itens' => []];
		try {
			$abertos = \App\Models\Pedido::query()
				->where(function ($w) {
					$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
				})
				->where(function ($w) {
					$w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
				});
			$cmds = (clone $abertos)->whereNotNull('comanda')->where('comanda','!=','')->where('comanda','not like','AA-%')->limit(20)->get(['id','comanda']);
			$out['comandas'] = (clone $abertos)->whereNotNull('comanda')->where('comanda','!=','')->where('comanda','not like','AA-%')->count();
			foreach ($cmds as $p) $out['itens'][] = 'Comanda '.($p->comanda ?: $p->id);
			$out['qrcode'] = (clone $abertos)->whereNotNull('mesa_id')->where('mesa_id','>',0)->where(function($w){ $w->whereNull('comanda')->orWhere('comanda','not like','AA-%'); })->count();
			$out['auto'] = (clone $abertos)->where(function($w){ $w->where('comanda','like','AA-%')->orWhere('referencia','like','AA-%'); })->count();
		} catch (\Throwable $e) {}
		try {
			$out['auto'] += \App\Models\PedidoAutoatendimento::query()
				->where(function ($w) {
					$w->where('desativado', 0)->orWhereNull('desativado');
				})
				->where(function ($w) {
					$w->where('finalizado_atendimento', 1)->orWhere('status', 1);
				})
				->count();
		} catch (\Throwable $e) {}
		$out['total'] = (int)$out['comandas'] + (int)$out['qrcode'] + (int)$out['auto'];
		return $out;
	}

}
