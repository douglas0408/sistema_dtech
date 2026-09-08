@extends('delivery.default')
@section('content')

<style>
	.img-home {
		width: 100%;
		height: 220px;
		object-fit: cover;
		border-radius: 12px;
	}
	@media (min-width: 576px) {
		.img-home { height: 300px; }
	}
	@media (min-width: 992px) {
		.img-home { height: 380px; }
	}
	@media (min-width: 1400px) {
		.img-home { height: 450px; }
	}


	.destaque-banner-link {
		display: block !important;
		text-decoration: none !important;
		color: inherit !important;
		cursor: pointer !important;
	}
	.destaque-banner-link:hover .destaque-banner {
		box-shadow: 0 10px 32px rgba(0,0,0,.28);
	}
	.destaque-banner-link:hover .btn-destaque-add {
		transform: scale(1.03);
	}
	/* Banner destaque — texto config no topo; nome+botão na base */
	.destaque-banner {
		position: relative !important;
		display: block !important;
		border-radius: 16px;
		overflow: hidden !important;
		margin: 0 auto 20px;
		max-width: 960px;
		width: 100%;
		aspect-ratio: 16 / 9;
		min-height: 220px;
		max-height: 420px;
		background: #1a1a2e;
		box-shadow: 0 8px 28px rgba(0,0,0,.18);
	}
	.destaque-banner .destaque-img {
		position: absolute !important;
		inset: 0;
		width: 100% !important;
		height: 100% !important;
		object-fit: cover !important;
		display: block;
		z-index: 1;
	}
	.destaque-banner .destaque-overlay {
		position: absolute !important;
		inset: 0 !important;
		z-index: 2;
		display: block !important;
		padding: 0 !important;
		margin: 0 !important;
		background: linear-gradient(
			180deg,
			rgba(0,0,0,.25) 0%,
			rgba(0,0,0,.08) 35%,
			rgba(0,0,0,.2) 60%,
			rgba(0,0,0,.75) 100%
		) !important;
		/* click via link pai */
	}
	
	/* Texto config — centro superior */
	.destaque-banner .destaque-texto-cfg {
		position: absolute !important;
		top: 14px;
		left: 50%;
		transform: translateX(-50%);
		z-index: 3;
		width: max-content;
		max-width: calc(100% - 24px);
		margin: 0 !important;
		font-size: clamp(1.15rem, 4vw, 1.6rem);
		font-weight: 900;
		line-height: 1.25;
		color: #fff;
		text-transform: uppercase;
		letter-spacing: .4px;
		text-align: center;
		text-shadow: 0 2px 8px rgba(0,0,0,.9), 0 0 2px #000;
		padding: 8px 14px;
		border-radius: 12px;
		background: rgba(0,0,0,.42);
		border: 1.5px solid rgba(255,255,255,.28);
		box-sizing: border-box;
	}
	/* Barra inferior: nome à esquerda, botão à direita */
	.destaque-banner .destaque-bottom {
		position: absolute !important;
		left: 0 !important;
		right: 0 !important;
		bottom: 0 !important;
		z-index: 4;
		display: flex !important;
		flex-direction: row !important;
		flex-wrap: nowrap !important;
		align-items: center !important;
		justify-content: space-between !important;
		gap: 10px;
		width: 100% !important;
		margin: 0 !important;
		padding: 10px 12px !important;
		box-sizing: border-box !important;
		background: rgba(0,0,0,.55) !important;
		border-top: 1px solid rgba(255,255,255,.18);
		backdrop-filter: blur(4px);
	}
	.destaque-banner .destaque-bottom-info {
		flex: 1 1 auto !important;
		min-width: 0 !important;
		max-width: calc(100% - 120px);
		text-align: left !important;
		display: flex !important;
		flex-direction: column !important;
		gap: 3px;
	}
	.destaque-banner .destaque-bottom .destaque-nome,
	.destaque-banner .destaque-nome {
		display: block !important;
		margin: 0 !important;
		font-size: clamp(0.9rem, 3vw, 1.15rem) !important;
		font-weight: 800 !important;
		line-height: 1.2 !important;
		color: #fff !important;
		text-align: left !important;
		text-shadow: 0 1px 3px rgba(0,0,0,.9);
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}
	.destaque-banner .destaque-bottom-precos {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		gap: 4px 6px;
	}
	.destaque-banner .destaque-preco {
		margin: 0;
		font-size: 0.8rem;
		font-weight: 800;
		color: #fff;
		padding: 2px 8px;
		border-radius: 999px;
		background: rgba(231,76,60,.92);
		border: 1px solid rgba(255,255,255,.3);
		white-space: nowrap;
	}
	.destaque-banner .destaque-preco.riscado {
		background: rgba(0,0,0,.45);
		text-decoration: line-through;
		opacity: .9;
		font-size: 0.75rem;
	}
	.destaque-banner .destaque-preco-sep {
		color: rgba(255,255,255,.75);
		font-weight: 700;
		font-size: 0.8rem;
	}
	.destaque-banner .destaque-bottom .btn-destaque-add,
	.destaque-banner .btn-destaque-add {
		flex: 0 0 auto !important;
		display: inline-flex !important;
		align-items: center !important;
		justify-content: center !important;
		gap: 5px;
		padding: 7px 12px !important;
		min-height: 34px !important;
		height: 34px !important;
		border-radius: 999px !important;
		font-weight: 800 !important;
		font-size: 0.75rem !important;
		text-transform: uppercase;
		letter-spacing: .3px;
		color: #fff !important;
		background: linear-gradient(135deg, #0BB783 0%, #09A073 100%) !important;
		border: 1.5px solid rgba(255,255,255,.4) !important;
		box-shadow: 0 2px 8px rgba(0,0,0,.3) !important;
		text-decoration: none !important;
		white-space: nowrap !important;
		margin: 0 !important;
		line-height: 1 !important;
	}
	.destaque-banner .btn-destaque-add:hover {
		transform: scale(1.03);
		color: #fff !important;
	}
	@media (max-width: 576px) {
		.destaque-banner {
			aspect-ratio: 4 / 3;
			border-radius: 14px;
			min-height: 200px;
		}
		.destaque-banner .destaque-bottom {
			padding: 8px 10px !important;
		}
		.destaque-banner .destaque-bottom .btn-destaque-add,
		.destaque-banner .btn-destaque-add {
			padding: 6px 10px !important;
			min-height: 32px !important;
			height: 32px !important;
			font-size: 0.7rem !important;
		}
		.destaque-banner .destaque-bottom-info {
			max-width: calc(100% - 100px);
		}
	}

	/* mobile tipografia controlada em delivery-mobile.css */
</style>

@if(session()->has('message_sucesso'))
<div class="container pt-3">
	<div class="alert alert-success text-center" style="text-align:center;font-weight:700;font-size:1.05rem;">
		{{ session()->get('message_sucesso') }}
	</div>
</div>
@endif

@if(session()->has('message_erro'))
<div class="container pt-3">
	<div class="alert alert-danger">{{ session()->get('message_erro') }}</div>
</div>
@endif

{{-- DESTAQUES --}}
@foreach($destaques as $d)
@if(!isset($d->block))
@php
	$imgDest = (isset($d->galeria) && count($d->galeria) > 0)
		? '/imagens_produtos/'.$d->galeria[0]->path
		: '/imagens/sem-imagem.png';
	$nomeDest = $d->produto->nome ?? 'Destaque';
@endphp
<div class="container px-2">
	<a href="/cardapio/acompanhamento/{{ $d->id }}" class="destaque-banner-link" title="Adicionar {{ $nomeDest }}">
		<div class="destaque-banner">
			<img class="destaque-img" src="{{ $imgDest }}" alt="{{ $nomeDest }}" loading="lazy">
			<div class="destaque-overlay">
				@php
					$txtBanner = trim($config->texto_banner_destaque ?? '');
				@endphp
				@if($txtBanner !== '')
				<div class="destaque-texto-cfg">{{ $txtBanner }}</div>
				@endif

				<div class="destaque-bottom">
					<div class="destaque-bottom-info">
						<span class="destaque-nome">{{ $nomeDest }}</span>
						<div class="destaque-bottom-precos">
							@if(count($d->pizza) == 0)
								@if($d->valor_anterior > 0)
								<span class="destaque-preco riscado">R$ {{ number_format((float)$d->valor_anterior, 2, ',', '.') }}</span>
								<span class="destaque-preco-sep">→</span>
								<span class="destaque-preco">R$ {{ number_format((float)$d->valor, 2, ',', '.') }}</span>
								@else
								<span class="destaque-preco">R$ {{ number_format((float)$d->valor, 2, ',', '.') }}</span>
								@endif
							@else
								@foreach($d->pizza as $tp)
									@if($tp->valor > 0)
									<span class="destaque-preco">{{ $tp->tamanho->nome() }} R$ {{ number_format($tp->valor, 2, ',', '.') }}</span>
									@endif
								@endforeach
							@endif
						</div>
					</div>
					<span class="btn-destaque-add">
						<span class="fa fa-cart-plus"></span> Adicionar
					</span>
				</div>
			</div>
		</div>
	</a>
</div>
@endif
@endforeach

{{-- PRODUTOS (busca) --}}
@if(isset($produtos))
<div class="container py-4">
	<?php $ativo = false; ?>
	<div class="row">
		@foreach($produtos as $p)
			@if($p->status)
			<div class="col-6 mb-0 wa-prod-col">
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
							loading="lazy">
						@else
						<img src="/imagens/sem-imagem.png" alt="Sem imagem" loading="lazy">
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
		<h4 style="color:#999; text-transform:uppercase; font-size:15px;">Nada encontrado</h4>
	</div>
	@endif
</div>

@else
{{-- CATEGORIAS --}}
<section class="py-4 wa-home-cats-section">
	<div class="container">
		<div class="section-label">Categorias</div>
		<div class="wa-home-cats-grid">
			@foreach($categorias as $c)
			<div class="wa-home-cat-item">
				<div class="cat-card">
					<div class="img-wrap">
						<a href="/cardapio/{{ $c->id }}">
							<img loading="lazy" src="/imagens_categorias/{{ $c->path }}" alt="{{ $c->nome }}">
						</a>
					</div>
					<div class="body">
						<div class="nome">{{ $c->nome }}</div>
						<div class="desc">{{ $c->descricao }}</div>
						<a href="/cardapio/{{ $c->id }}" class="btn btn-outline-danger btn-sm btn-block">
							Ver Produtos
							<span class="fa fa-caret-right ml-1"></span>
						</a>
					</div>
				</div>
			</div>
			@endforeach
		</div>
	</div>
</section>
@endif

@endsection