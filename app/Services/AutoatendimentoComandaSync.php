<?php
namespace App\Services;

use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\DeliveryConfig;
use App\Models\PedidoAutoatendimento;

class AutoatendimentoComandaSync
{
	public static function enviar(PedidoAutoatendimento $aa)
	{
		$aa->load(['itens.produto', 'itens.itensAdicionais.adicional']);
		$senha = $aa->senha ?: $aa->id;
		$comanda = 'AA-'.(string)$senha;

		$existente = null;
		try{
			$existente = Pedido::where('referencia', 'AA-'.$aa->id)->first();
		}catch(\Throwable $e){}
		if(!$existente){
			try{
				$existente = Pedido::where('observacao', 'like', '%AA-'.$aa->id.'%')->first();
			}catch(\Throwable $e){}
		}
		if($existente){
			return $existente;
		}

		$cfg = null;
		try{ $cfg = DeliveryConfig::first(); }catch(\Throwable $e){}
		$modoImpressao = $cfg && method_exists($cfg, 'isModoImpressao')
			? $cfg->isModoImpressao()
			: (($cfg->modo_controle_pedido ?? 'tela') === 'impressao');

		$data = [
			'comanda' => $comanda,
			'mesa_id' => null,
			'status' => 0,
			'observacao' => 'Autoatendimento senha '.$senha.' AA-'.$aa->id,
			'desativado' => 0,
			'rua' => '',
			'numero' => '',
			'bairro_id' => null,
			'referencia' => 'AA-'.$aa->id,
			'telefone' => '',
			'nome' => 'Senha '.$senha,
			'fechar_mesa' => 0,
		];
		$pedido = null;
		try{
			$pedido = Pedido::create($data);
		}catch(\Throwable $e){
			unset($data['referencia'], $data['fechar_mesa'], $data['bairro_id']);
			$pedido = Pedido::create($data);
		}

		$token = $modoImpressao ? null : ('aa_'.time().'_'.$pedido->id);
		foreach($aa->itens as $it){
			$pid = $it->produto_id ?: ($it->produto->id ?? null);
			if(!$pid) continue;
			$itemData = [
				'pedido_id' => $pedido->id,
				'produto_id' => $pid,
				'quantidade' => $it->quantidade ?: 1,
				'status' => $modoImpressao ? 1 : 0,
				'tamanho_pizza_id' => $it->tamanho_pizza_id ?? null,
				'observacao' => $it->observacao ?: '',
				'valor' => $it->valor ?: 0,
				'impresso' => $modoImpressao ? 1 : 0,
				'usuario_id' => 1,
			];
			try{
				$item = ItemPedido::create($itemData + ['lote_token' => $token]);
			}catch(\Throwable $e){
				try{ $item = ItemPedido::create($itemData); }
				catch(\Throwable $e2){ continue; }
			}
			if($token && empty($item->lote_token)){
				try{ $item->lote_token = $token; $item->save(); }catch(\Throwable $e){}
			}
			self::copiaAdicionais($it, $item);
		}
		return $pedido;
	}

	private static function copiaAdicionais($origem, $item)
	{
		if(!$item || empty($origem->itensAdicionais)) return;
		foreach($origem->itensAdicionais as $a){
			$cid = $a->complemento_id ?? ($a->adicional->id ?? null);
			if(!$cid) continue;
			$row = [
				'item_pedido_id' => $item->id,
				'complemento_id' => $cid,
				'quantidade' => $a->quantidade ?? 1,
			];
			try{
				if(class_exists('\\App\\Models\\ItemPedidoComplemento')){
					\App\Models\ItemPedidoComplemento::create($row);
				}
			}catch(\Throwable $e){
				try{
					\Illuminate\Support\Facades\DB::table('item_pedido_complementos')->insert($row + [
						'created_at' => now(), 'updated_at' => now(),
					]);
				}catch(\Throwable $e2){}
			}
		}
	}
}
