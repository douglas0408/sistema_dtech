<?php
// Cole este método DENTRO da classe PedidoDeliveryController (antes do } final).
// Se o método já existir, substitua.

	/**
	 * Marca pedido delivery como FATURADO (fd) após finalizar no PDV/caixa.
	 * GET /pedidosDelivery/marcarFaturado/{id}
	 */
	public function marcarFaturado($id)
	{
		$id = (int) $id;
		if ($id <= 0) {
			return response()->json(['ok' => false, 'erro' => 'ID invalido'], 400);
		}
		$pedido = \App\Models\PedidoDelivery::find($id);
		if (!$pedido) {
			return response()->json(['ok' => false, 'erro' => 'Pedido nao encontrado'], 404);
		}
		try {
			\DB::table('pedido_deliveries')->where('id', $id)->update([
				'estado' => 'fd',
				'updated_at' => date('Y-m-d H:i:s')
			]);
		} catch (\Throwable $e) {
			$pedido->estado = 'fd';
			$pedido->save();
		}
		$pedido = \App\Models\PedidoDelivery::find($id);
		return response()->json([
			'ok' => true,
			'id' => $id,
			'estado' => $pedido ? $pedido->estado : 'fd'
		]);
	}
