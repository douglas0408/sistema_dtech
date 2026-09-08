<?php
namespace App\Http\Controllers;

use App\Models\ProdutoDelivery;
use App\Models\ComplementoDelivery;
use App\Models\ProdutoDeliveryItemRemover;

class DeliveryAdicionaisApiController extends Controller
{
	public function produto($id)
	{
		$produto = ProdutoDelivery::with(['adicionais'])->find($id);
		if (!$produto) {
			return response()->json(['adicionais' => [], 'ingredientes' => '', 'itens_remover' => []]);
		}
		$lista = [];
		try {
			foreach ($produto->adicionais as $la) {
				if (($la->tipo ?? 'adicional') === 'remover') continue;
				$comp = null;
				try { $comp = $la->complemento; } catch (\Throwable $e) {}
				if (!$comp && !empty($la->complemento_id)) {
					$comp = ComplementoDelivery::with('categoria')->find($la->complemento_id);
				}
				if (!$comp) continue;
				$catNome = 'Adicionais';
				try {
					if ($comp->categoria) $catNome = $comp->categoria->nome ?? $catNome;
				} catch (\Throwable $e) {}
				$nome = $comp->nome ?? '';
				if (method_exists($comp, 'nome')) {
					try { $nome = $comp->nome(); } catch (\Throwable $e) {}
				}
				$lista[] = [
					'id' => (int) $comp->id,
					'nome' => (string) $nome,
					'valor' => (float) ($comp->valor ?? 0),
					'categoria' => (string) $catNome,
					'min' => (int) ($la->quantidade_minima ?? $comp->quantidade_minima ?? 0),
					'max' => (int) (($la->quantidade_maxima ?? $comp->quantidade_maxima ?? 0) > 0 ? ($la->quantidade_maxima ?? $comp->quantidade_maxima) : 10),
					'quantidade_minima' => (int) ($comp->quantidade_minima ?? 0),
					'quantidade_maxima' => (int) (($comp->quantidade_maxima ?? 0) > 0 ? $comp->quantidade_maxima : 10),
				];
			}
		} catch (\Throwable $e) {}

		$retirar = [];
		try {
			foreach($produto->adicionais as $la){
				if(($la->tipo ?? '') !== 'remover') continue;
				$comp = null;
				try { $comp = $la->complemento; } catch (\Throwable $e) {}
				if(!$comp && !empty($la->complemento_id)){
					$comp = ComplementoDelivery::find($la->complemento_id);
				}
				if($comp) $retirar[] = method_exists($comp,'nome') ? $comp->nome() : ($comp->nome ?? '');
			}
			if(!$retirar){
				$retirar = \App\Models\ProdutoDeliveryItemRemover::where('produto_delivery_id', $produto->id)->orderBy('nome')->pluck('nome')->toArray();
			}
		} catch (\Throwable $e) {}

		$ing = trim((string)($produto->ingredientes ?? ''));
		if($ing === '') $ing = trim((string)($produto->descricao ?? ''));

		return response()->json([
			'adicionais' => $lista,
			'ingredientes' => $ing,
			'itens_remover' => $retirar,
		]);
	}
}
