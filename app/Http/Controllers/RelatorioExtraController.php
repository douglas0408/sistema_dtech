<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VendaCaixa;
use App\Models\Venda;
use App\Models\PedidoDelivery;

class RelatorioExtraController extends RelatorioController
{
	public function formasPagamento(Request $request){
		$d1 = $request->data_inicial;
		$d2 = $request->data_final;
		if($d1 && $d2){
			$ini = date('Y-m-d', strtotime(str_replace('/', '-', $d1)));
			$fim = date('Y-m-d', strtotime('+1 day', strtotime(str_replace('/', '-', $d2))));
		}else{
			$ini = date('Y-m-d', strtotime('-30 days'));
			$fim = date('Y-m-d', strtotime('+1 day'));
			$d1 = date('d/m/Y', strtotime($ini));
			$d2 = date('d/m/Y');
		}

		$map = [];
		$add = function($tipo, $valor) use (&$map){
			$tipo = trim((string)$tipo);
			if($tipo === '') $tipo = 'Nao informado';
			if(!isset($map[$tipo])) $map[$tipo] = ['tipo' => $tipo, 'qtd' => 0, 'total' => 0];
			$map[$tipo]['qtd']++;
			$map[$tipo]['total'] += (float)$valor;
		};

		$caixas = VendaCaixa::whereBetween('created_at', [$ini, $fim])->get();
		foreach($caixas as $v){
			$usou = false;
			foreach([1,2,3] as $i){
				$tp = $v->{'tipo_pagamento_'.$i} ?? '';
				$vl = (float)($v->{'valor_pagamento_'.$i} ?? 0);
				if($tp !== '' && $vl > 0){
					$add($tp, $vl);
					$usou = true;
				}
			}
			if(!$usou){
				$add($v->tipo_pagamento ?: $v->forma_pagamento, $v->valor_total);
			}
		}
		try{
			$vendas = Venda::whereBetween('created_at', [$ini, $fim])->get();
			foreach($vendas as $v){
				$add($v->tipo_pagamento ?: $v->forma_pagamento, $v->valor_total);
			}
		}catch(\Throwable $e){}

		$linhas = array_values($map);
		usort($linhas, function($a,$b){ return $b['total'] <=> $a['total']; });
		$total = 0; $qtd = 0;
		foreach($linhas as $l){ $total += $l['total']; $qtd += $l['qtd']; }

		$html = view('relatorios/relatorio_formas_pagamento')
			->with('linhas', $linhas)
			->with('total', $total)
			->with('qtd', $qtd)
			->with('data_inicial', $d1)
			->with('data_final', $d2);
		return $this->emitirPublic($request, $html, 'relatorio_formas_pagamento.pdf');
	}

	public function pedidosDeliveryResumo(Request $request){
		$d1 = $request->data_inicial;
		$d2 = $request->data_final;
		if($d1 && $d2){
			$ini = date('Y-m-d', strtotime(str_replace('/', '-', $d1)));
			$fim = date('Y-m-d', strtotime('+1 day', strtotime(str_replace('/', '-', $d2))));
		}else{
			$ini = date('Y-m-d', strtotime('-30 days'));
			$fim = date('Y-m-d', strtotime('+1 day'));
			$d1 = date('d/m/Y', strtotime($ini));
			$d2 = date('d/m/Y');
		}
		$nomes = [
			'nv' => 'Novos',
			'ap' => 'Aprovados',
			'rp' => 'Reprovados',
			'rc' => 'Recusados',
			'fz' => 'Finalizados',
			'fd' => 'Faturados',
		];
		$map = [];
		$pedidos = PedidoDelivery::whereBetween('created_at', [$ini, $fim])->get();
		foreach($pedidos as $p){
			$st = $p->estado ?: 'nv';
			if(!isset($map[$st])) $map[$st] = ['status' => $nomes[$st] ?? $st, 'codigo' => $st, 'qtd' => 0, 'total' => 0];
			$map[$st]['qtd']++;
			$map[$st]['total'] += (float)($p->valor_total ?? 0);
		}
		$linhas = array_values($map);
		$total = 0; $qtd = 0;
		foreach($linhas as $l){ $total += $l['total']; $qtd += $l['qtd']; }

		$html = view('relatorios/relatorio_delivery_resumo')
			->with('linhas', $linhas)
			->with('total', $total)
			->with('qtd', $qtd)
			->with('data_inicial', $d1)
			->with('data_final', $d2);
		return $this->emitirPublic($request, $html, 'relatorio_delivery.pdf');
	}

	public function emitirPublic(Request $request, $html, $arquivo){
		return $this->emitirRelatorio($request, $html, $arquivo);
	}
}
