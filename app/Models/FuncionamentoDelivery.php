<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuncionamentoDelivery extends Model
{
	protected $fillable = [
		'ativo', 'dia', 'inicio_expediente', 'fim_expediente'
	];

	public static function dias(){
		return [
			'DOMINGO',
			'SEGUNDA',
			'TERÇA',
			'QUARTA',
			'QUINTA',
			'SEXTA',
			'SABADO'
		];
	}

	public static function textoHorarios($funcs){
		$parts = [];
		foreach($funcs as $f){
			if(!(int)$f->ativo) continue;
			$ini = $f->inicio_expediente;
			$fim = $f->fim_expediente;
			if($ini && $fim) $parts[] = $ini.' às '.$fim;
		}
		if(!count($parts)) return 'Delivery fechado neste dia';
		return 'Delivery das '.implode(' e das ', $parts);
	}

	/** Usar no webapp no lugar de where(dia)->first() */
	public static function verificarAgora(){
		$atual = strtotime(date('H:i'));
		$dias = self::dias();
		$w = (int)date('w');
		$hoje = $dias[$w] ?? $dias[0];
		$funcs = self::where('dia', $hoje)->orderBy('inicio_expediente')->get();
		if($funcs->count() < 1){
			return ['status' => false, 'funcionamento' => null, 'texto' => 'Horário não configurado'];
		}
		foreach($funcs as $func){
			if(!(int)$func->ativo) continue;
			$ini = strtotime($func->inicio_expediente);
			$fim = strtotime($func->fim_expediente);
			if($ini && $fim && $atual >= $ini && $atual < $fim){
				return ['status' => true, 'funcionamento' => $func, 'texto' => self::textoHorarios($funcs)];
			}
		}
		return ['status' => false, 'funcionamento' => $funcs->first(), 'texto' => self::textoHorarios($funcs)];
	}
}
