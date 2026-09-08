<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagamentoCaixa extends Model
{
	protected $table = 'formas_pagamento_caixa';

	protected $fillable = [
		'usuario_id', 'nome', 'codigo', 'tecla', 'ativo', 'ordem',
		'pix_qrcode', 'pix_timeout_seg',
	];

	public static function padroes($usuarioId)
	{
		return [
			['usuario_id' => $usuarioId, 'nome' => 'Dinheiro', 'codigo' => '01', 'tecla' => 'd', 'ativo' => 1, 'ordem' => 1],
			['usuario_id' => $usuarioId, 'nome' => 'Cartão de Débito', 'codigo' => '04', 'tecla' => 'e', 'ativo' => 1, 'ordem' => 2],
			['usuario_id' => $usuarioId, 'nome' => 'Cartão de Crédito', 'codigo' => '03', 'tecla' => 'c', 'ativo' => 1, 'ordem' => 3],
			['usuario_id' => $usuarioId, 'nome' => 'PIX', 'codigo' => '17', 'tecla' => 'p', 'ativo' => 1, 'ordem' => 4, 'pix_qrcode' => 0, 'pix_timeout_seg' => 120],
		];
	}

	public static function listarAtivas($usuarioId)
	{
		return self::where('usuario_id', $usuarioId)
			->where('ativo', 1)
			->orderBy('ordem')
			->orderBy('id')
			->get();
	}

	public static function pixAtivo($usuarioId)
	{
		$f = self::where('usuario_id', $usuarioId)
			->where('codigo', '17')
			->where('ativo', 1)
			->orderBy('id')
			->first();
		if(!$f) return null;
		return $f;
	}
}
