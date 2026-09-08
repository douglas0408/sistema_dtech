<?php
namespace App\Http\Controllers;

use App\Models\ItemPedidoAutoatendimento;
use App\Models\ItemPedidoComplementoAutoatendimento;
use App\Models\PedidoAutoatendimento;

class AutoatendimentoItemController extends Controller
{
	public function remover($id){
		$sess = session('comanda');
		if(!is_array($sess) || empty($sess['comanda'])){
			return redirect('/atendimento');
		}
		$pedido = !empty($sess['pedido_id']) ? PedidoAutoatendimento::find($sess['pedido_id']) : null;
		if(!$pedido){
			$pedido = PedidoAutoatendimento::where('comanda', (string)$sess['comanda'])->first();
		}
		if(!$pedido){
			return redirect('/atendimento/ver');
		}
		$item = ItemPedidoAutoatendimento::where('id', (int)$id)
			->where('pedido_autoatendimento_id', $pedido->id)
			->first();
		if($item){
			try{
				ItemPedidoComplementoAutoatendimento::where('item_pedido_autoatendimento_id', $item->id)->delete();
			}catch(\Throwable $e){}
			$item->delete();
		}
		return redirect('/atendimento/ver');
	}
}
