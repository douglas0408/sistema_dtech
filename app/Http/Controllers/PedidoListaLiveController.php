<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PedidoListaLiveController extends Controller
{
	public function snapshot(Request $request)
	{
		try {
			$model = class_exists(\App\Models\Pedido::class)
				? \App\Models\Pedido::query()
				: \App\Pedido::query();

			$q = $model->where('desativado', false);
			try {
				if (Schema::hasColumn('pedidos', 'origem')) {
					$q->where(function ($w) {
						$w->where('origem', 'comanda')
							->orWhereNull('origem')
							->orWhere('origem', '');
					});
				}
			} catch (\Throwable $e) {}

			$ids = $q->orderBy('id')->pluck('id')->map(function ($i) {
				return (int) $i;
			})->values();

			$fechamento = [];
			try {
				$fechamento = (clone $model)
					->where('desativado', false)
					->where('fechar_mesa', true)
					->pluck('id')
					->map(function ($i) { return (int) $i; })
					->values();
			} catch (\Throwable $e) {}

			return response()->json([
				'ok' => true,
				'ids' => $ids,
				'count' => $ids->count(),
				'fechamento' => $fechamento,
				'sig' => md5(json_encode([$ids, $fechamento])),
			]);
		} catch (\Throwable $e) {
			return response()->json([
				'ok' => false,
				'ids' => [],
				'count' => 0,
				'sig' => '',
				'erro' => $e->getMessage(),
			], 200);
		}
	}
}
