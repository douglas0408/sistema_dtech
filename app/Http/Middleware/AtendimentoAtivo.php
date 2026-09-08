<?php
namespace App\Http\Middleware;

use Closure;
use App\Models\PedidoAutoatendimento;

class AtendimentoAtivo
{
	public function handle($request, Closure $next)
	{
		$sess = session('comanda');
		if (!is_array($sess) || empty($sess['comanda'])) {
			return response()->json('Atendimento não iniciado!!', 404);
		}

		$pedido = null;
		try {
			if (!empty($sess['pedido_id'])) {
				$pedido = PedidoAutoatendimento::find($sess['pedido_id']);
			}
			if (!$pedido) {
				$pedido = PedidoAutoatendimento::where('comanda', (string) $sess['comanda'])->first();
			}
		} catch (\Throwable $e) {
			$pedido = null;
		}

		if (!$pedido) {
			session()->forget('comanda');
			return response()->json('Por favor inicie novamente o autoatendimento!!', 404);
		}

		$request->attributes->set('pedido_autoatendimento', $pedido);
		return $next($request);
	}
}
