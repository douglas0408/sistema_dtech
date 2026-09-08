<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemPedido;
use App\Models\ItemPedidoDelivery;
use App\Models\TelaPedido;

/**
 * Legado: gerava PDF em public/impressao/{Tela}/.
 * DESATIVADO — impressão somente via QZ Tray (ESC/POS).
 * Endpoints mantidos para não quebrar pollers antigos; não grava arquivo em disco.
 */
class GeraArquivoController extends Controller
{
	public function pedidos(Request $request)
	{
		// Não cria pastas e não grava PDF.
		// Apenas limpa flag de itens legados com imprimir=1 para não reprocessar em loop.
		try {
			$itens = ItemPedido::join('pedidos', 'pedidos.id', '=', 'item_pedidos.pedido_id')
				->where('pedidos.imprimir', true)
				->where('item_pedidos.impresso', false)
				->select('item_pedidos.*')
				->get();

			foreach ($itens as $i) {
				try {
					$i->impresso = true;
					$i->save();
				} catch (\Throwable $e) {}
			}
		} catch (\Throwable $e) {
			return response()->json([], 200);
		}

		return response()->json([], 200);
	}

	public function pedidosDelivery(Request $request)
	{
		try {
			$itens = ItemPedidoDelivery::where('impresso', false)->limit(200)->get();
			foreach ($itens as $i) {
				// Não marca todos delivery como impresso automaticamente —
				// só evita gravar PDF. Se o legado setava impresso aqui ao gerar arquivo,
				// o fluxo QZ já marca nos endpoints de print.
			}
		} catch (\Throwable $e) {}

		return response()->json([], 200);
	}
}
