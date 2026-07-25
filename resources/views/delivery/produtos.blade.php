@extends('delivery.default')
@section('content')

<style>
	.prod-page-title {
		font-size: 22px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #1a1a2e;
		margin-bottom: 6px;
	}
	.prod-page-desc {
		color: #6c757d;
		font-size: 14px;
		margin-bottom: 24px;
	}
	.prod-card {
		background: #fff;
		border: 1px solid #eee;
		border-radius: 14px;
		overflow: hidden;
		height: 100%;
		transition: all 0.2s ease;
		text-decoration: none !important;
		color: inherit;
		display: flex;
		flex-direction: column;
	}
	.prod-card:hover {
		box-shadow: 0 8px 24px rgba(0,0,0,0.1);
		transform: translateY(-3px);
		color: inherit;
	}
	.prod-card.disabled {
		opacity: 0.55;
		pointer-events: none;
	}
	.prod-card .img-wrap {
		width: 100%;
		aspect-ratio: 1 / 1;
		overflow: hidden;
		background: #f5f5f5;
	}
	.prod-card .img-wrap img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
	}
	.prod-card .info {
		padding: 12px 14px 16px;
		flex: 1;
		display: flex;
		flex-direction: column;
	}
	.prod-card .nome {
		font-size: 14px;
		font-weight: 700;
		color: #1a1a2e;
		line-height: 1.3;
		margin-bottom: 6px;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}
	.prod-card .preco {
		font-size: 16px;
		font-weight: 700;
		color: #e74c3c;
		margin-top: auto;
	}
	.prod-card .alerta {
		font-size: 11px;
		color: #dc3545;
		font-weight: 600;
		margin-top: 4px;
	}
	@media (max-width: 575px) {
		.prod-card .nome { font-size: 13px; }
		.prod-card .preco { font-size: 14px; }
		.prod-card .info { padding: 10px; }
	}
</style>

<div class="container py-4">
	<div class="text-center mb-4">
		<h3 class="prod-page-title">{{ $categoria->nome }}</h3>
		@if($categoria->descricao)
		<p class="prod-page-desc">{{ $categoria->descricao }}</p>
		@endif
	</div>

	<?php $ativo = false; ?>

	<div class="row">
		@foreach($produtos as $p)
			@if($p->status)
			<div class="col-6 col-md-4 col-lg-3 mb-3">
				<a class="prod-card @if(!$p->itemPedido()) disabled @endif"
					@if($p->itemPedido())
						href="/cardapio/acompanhamento/{{ $p->id }}"
					@else
						href="#!"
					@endif>

					<div class="img-wrap">
						@if(count($p->galeria) > 0)
						<img src="/imagens_produtos/{{ $p->galeria[0]->path }}"
							alt="{{ $p->produto->nome }}"
							loading="lazy"
							onerror="deliveryImgFail(this)">
						<div class="delivery-no-photo delivery-no-photo-fail" style="display:none;">
							<span class="delivery-no-photo-icon"><i class="fa fa-image"></i></span>
							<span class="delivery-no-photo-text">FOTO INDICADA<br>NÃO ENCONTRADA</span>
						</div>
						@else
						<div class="delivery-no-photo">
							<span class="delivery-no-photo-icon"><i class="fa fa-image"></i></span>
							<span class="delivery-no-photo-text">PRODUTO SEM FOTO</span>
						</div>
						@endif
					</div>

					<div class="info">
						<?php $ativo = true; ?>
						<div class="nome">{{ $p->produto->nome }}</div>
						<div class="preco">R$ {{ number_format($p->valor, 2, ',', '.') }}</div>
						@if(!$p->itemPedido())
						<div class="alerta">Limite diário atingido</div>
						@endif
					</div>
				</a>
			</div>
			@endif
		@endforeach
	</div>

	@if(!$ativo)
	<div class="text-center py-5">
		<h4 style="color:#999; text-transform:uppercase; font-size:15px;">
			Esta categoria ainda não possui produtos
		</h4>
	</div>
	@endif
</div>

@endsection