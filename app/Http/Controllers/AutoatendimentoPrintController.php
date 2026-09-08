<?php
namespace App\Http\Controllers;

use App\Models\PedidoAutoatendimento;
use App\Models\ConfigAutoatendimento;

class AutoatendimentoPrintController extends Controller
{
	public function raw($id){
		$pedido = PedidoAutoatendimento::with(['itens.produto', 'itens.itensAdicionais.adicional'])->find($id);
		if(!$pedido){
			return response('PEDIDO NAO ENCONTRADO', 404)->header('Content-Type', 'text/plain');
		}
		$cols = 48;
		$ESC = "\x1B"; $GS = "\x1D";
		$ascii = function($s){
			$map = ['Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','É'=>'E','Ê'=>'E','Í'=>'I','Ó'=>'O','Õ'=>'O','Ô'=>'O','Ú'=>'U','Ç'=>'C',
				'á'=>'A','à'=>'A','ã'=>'A','â'=>'A','é'=>'E','ê'=>'E','í'=>'I','ó'=>'O','õ'=>'O','ô'=>'O','ú'=>'U','ç'=>'C'];
			$s = strtr((string)$s, $map);
			$s = strtoupper($s);
			return trim(preg_replace('/[^\x20-\x7E\-]/', '', $s));
		};
		$line = str_repeat('-', $cols);
		$senha = $pedido->senha ?: '-';
		$out = $ESC.'@'.$ESC."a\x01".$ESC."!\x30";
		$out .= "SENHA ".$senha."\n";
		$out .= $ESC."!\x00".$ESC."a\x00";
		$out .= $line."\n";
		$out .= "AUTOATENDIMENTO\n";
		$out .= date('d/m/Y H:i')."\n";
		$pag = $ascii($pedido->forma_pagamento ?? '');
		if($pag !== '') $out .= "PAGAMENTO: ".$pag."\n";
		$out .= $line."\n";
		$total = 0;
		foreach($pedido->itens as $it){
			$nome = $ascii($it->produto->nome ?? 'ITEM');
			$qtd = (float)$it->quantidade;
			$val = (float)$it->valor;
			$sub = $qtd * $val;
			$total += $sub;
			$out .= $qtd.'X '.$nome."\n";
			$obs = $ascii($it->observacao ?? '');
			if($obs !== '') $out .= '  '.$obs."\n";
			try{
				foreach($it->itensAdicionais as $a){
					$an = $ascii($a->adicional->nome ?? '');
					if($an !== '') $out .= '  + '.$an."\n";
				}
			}catch(\Throwable $e){}
			$out .= '  R$ '.number_format($sub, 2, ',', '.')."\n";
		}
		if(method_exists($pedido, 'somaItems')){
			try{ $total = (float)$pedido->somaItems(); }catch(\Throwable $e){}
		}
		$out .= $line."\n";
		$out .= $ESC."a\x01";
		$out .= "TOTAL R$ ".number_format($total, 2, ',', '.')."\n";
		$out .= "AGUARDE A CHAMADA\n";
		$out .= $ESC."a\x00";
		$out .= "\n\n".$GS.'V'.chr(65).chr(4);
		return response($out)->header('Content-Type', 'text/plain; charset=ISO-8859-1');
	}
}
