@extends('delivery.default')
@section('content')

<section class="wa-menu-page">
	<div class="wa-menu-head">
		<h1>{{ $categoria->nome }}</h1>
		@if($categoria->descricao)
		<p>{{ $categoria->descricao }}</p>
		@endif
	</div>

	<?php $ativo = false; ?>
	<?php $isPizza = (isset($categoria) && strpos(strtolower($categoria->nome ?? ''), 'izza') !== false); ?>
	<div class="wa-list wa-list-grid wa-list-grid-prods">
		@foreach($produtos as $p)
			@if($p->status)
			<?php
				$ativo = true;
				$img = (count($p->galeria) > 0)
					? '/imagens_produtos/'.$p->galeria[0]->path
					: '/imagens/sem-imagem.png';
				$pode = $p->itemPedido();
				$listaAdds = [];
				try {
					$rels = $p->adicionais;
					if($rels){
						foreach($rels as $la){
							if(($la->tipo ?? 'adicional') === 'remover') continue;
							$comp = null;
							try { $comp = $la->complemento; } catch (\Throwable $e) { $comp = null; }
							if(!$comp && !empty($la->complemento_id)){
								$comp = \App\Models\ComplementoDelivery::find($la->complemento_id);
							}
							if(!$comp) continue;
							$catNome = 'Adicionais';
							try {
								if($comp->categoria) $catNome = $comp->categoria->nome ?? $catNome;
							} catch (\Throwable $e) {}
							$nome = $comp->nome ?? '';
							if(method_exists($comp, 'nome')){
								try { $nome = $comp->nome(); } catch (\Throwable $e) {}
							}
							$min = (int)($la->quantidade_minima ?? $comp->quantidade_minima ?? 0);
							$max = (int)($la->quantidade_maxima ?? $comp->quantidade_maxima ?? 0);
							if($max <= 0) $max = 10;
							if($max < $min) $max = $min > 0 ? $min : 10;
							$listaAdds[] = [
								'id' => (int) $comp->id,
								'nome' => (string) $nome,
								'valor' => (float) ($comp->valor ?? 0),
								'categoria' => (string) $catNome,
								'min' => $min,
								'max' => $max,
							];
						}
					}
				} catch (\Throwable $e) {}
				$hasAdds = count($listaAdds) > 0;
				$addsB64 = base64_encode(json_encode($listaAdds, JSON_UNESCAPED_UNICODE));
				$retirarLista = [];
				try {
					$vinc = \App\Models\ListaComplementoDelivery::where('produto_id', $p->id)->where('tipo','remover')->pluck('complemento_id');
					$retirarLista = \App\Models\ComplementoDelivery::whereIn('id', $vinc)->orderBy('nome')->pluck('nome')->toArray();
					if(!$retirarLista){
						$retirarLista = \App\Models\ProdutoDeliveryItemRemover::where('produto_delivery_id', $p->id)->orderBy('nome')->pluck('nome')->toArray();
					}
				} catch (\Throwable $e) { $retirarLista = []; }
				$hasRetirar = count($retirarLista) > 0;
				$retirarB64 = base64_encode(json_encode($retirarLista, JSON_UNESCAPED_UNICODE));
			?>
			<div class="wa-item-card wa-grid-card @if(!$pode) is-disabled @endif"
				data-produto-id="{{ $p->id }}"
				data-nome="{{ $p->produto->nome }}"
				data-valor="{{ number_format((float)$p->valor, 2, '.', '') }}"
				data-img="{{ $img }}"
				data-has-adds="{{ $hasAdds ? '1' : '0' }}"
				data-pizza="{{ $isPizza ? '1' : '0' }}"
				data-adicionais-b64="{{ $addsB64 }}"
				data-ingredientes="{{ e(trim((string)($p->ingredientes ?? $p->descricao ?? ''))) }}"
				data-has-retirar="{{ $hasRetirar ? '1' : '0' }}"
				data-retirar-b64="{{ $retirarB64 }}">
				<div class="wa-item-photo">
					<img src="{{ $img }}" alt="{{ $p->produto->nome }}" loading="lazy" class="wa-fly-src">
				</div>
				<div class="wa-item-body">
					<div class="wa-item-title">{{ $p->produto->nome }}</div>
					<div class="wa-item-price">R$ {{ number_format($p->valor, 2, ',', '.') }}</div>
					@if(!$pode)
					<div class="wa-item-alert">Limite diário atingido</div>
					@else
					<button type="button" class="wa-item-cta wa-btn-add"
						data-produto-id="{{ $p->id }}"
						data-valor="{{ number_format((float)$p->valor, 2, '.', '') }}"
						data-img="{{ $img }}"
						data-has-adds="{{ $hasAdds ? '1' : '0' }}"
						data-has-retirar="{{ $hasRetirar ? '1' : '0' }}"
						data-pizza="{{ $isPizza ? '1' : '0' }}">
						@if($hasAdds || $hasRetirar || $isPizza)
							Escolher <i class="fa fa-angle-right"></i>
						@else
							Adicionar <i class="fa fa-plus"></i>
						@endif
					</button>
					@endif
				</div>
			</div>
			@endif
		@endforeach
	</div>

	@if(!$ativo)
	<div class="wa-empty">Esta categoria ainda não possui produtos</div>
	@endif
</section>

<div id="wa-add-modal" class="wa-add-modal" aria-hidden="true">
	<div class="wa-add-backdrop"></div>
	<div class="wa-add-sheet" role="dialog" aria-modal="true">
		<div class="wa-add-head">
			<div>
				<strong id="wa-add-titulo">Escolha os adicionais</strong>
				<div class="wa-add-produto" id="wa-add-nome">Produto</div>
				<div class="wa-add-ingredientes" id="wa-add-ingredientes"></div>
				<div class="wa-add-base" id="wa-add-base">R$ 0,00</div>
			</div>
			<button type="button" class="wa-add-close" id="wa-add-close" aria-label="Fechar">&times;</button>
		</div>
		<div class="wa-add-body" id="wa-add-body">
			<div class="wa-add-loading" id="wa-add-loading" style="display:none;text-align:center;padding:20px;color:#6b7280;font-weight:700;">Carregando adicionais...</div>
		</div>
		<div class="wa-add-body" id="wa-add-retirar" style="display:none"></div>
		<div class="wa-add-foot">
			<div class="wa-add-total">Total <strong id="wa-add-total">R$ 0,00</strong></div>
			<button type="button" class="wa-add-confirm" id="wa-add-confirm">
				Adicionar ao carrinho <i class="fa fa-shopping-bag"></i>
			</button>
		</div>
	</div>
</div>

@endsection
