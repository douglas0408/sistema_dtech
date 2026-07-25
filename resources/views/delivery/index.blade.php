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

	.search-box {
		background: #fff;
		border-radius: 12px;
		padding: 16px;
		box-shadow: 0 2px 12px rgba(0,0,0,0.06);
		margin-bottom: 20px;
	}
	.search-box .form-control {
		height: 44px;
		border-radius: 8px;
		border: 1.5px solid #ddd;
	}
	.search-box .btn {
		height: 44px;
		border-radius: 8px;
		font-weight: 600;
		text-transform: uppercase;
	}

	.destaque-box {
		background: #fff;
		border-radius: 14px;
		overflow: hidden;
		box-shadow: 0 2px 12px rgba(0,0,0,0.06);
		margin-bottom: 24px;
	}
	.destaque-box .banner-info_agile_w3ls {
		padding: 20px;
	}
	.destaque-box h3 {
		font-size: 20px;
		font-weight: 700;
		color: #1a1a2e;
	}
	.destaque-box h3 span {
		color: #e74c3c;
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

	.cat-card {
		background: #fff;
		border: 1px solid #eee;
		border-radius: 14px;
		overflow: hidden;
		height: 100%;
		transition: all 0.2s ease;
	}
	.cat-card:hover {
		box-shadow: 0 8px 24px rgba(0,0,0,0.1);
		transform: translateY(-3px);
	}
	.cat-card .img-wrap {
		width: 100%;
		aspect-ratio: 16 / 10;
		overflow: hidden;
		background: #f5f5f5;
	}
	.cat-card .img-wrap img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
	}
	.cat-card .body {
		padding: 14px 16px 18px;
	}
	.cat-card .nome {
		font-size: 15px;
		font-weight: 700;
		color: #1a1a2e;
		margin-bottom: 6px;
	}
	.cat-card .desc {
		font-size: 13px;
		color: #6c757d;
		height: 40px;
		overflow: hidden;
		margin-bottom: 12px;
	}
	.cat-card .btn {
		font-weight: 600;
		text-transform: uppercase;
		font-size: 12px;
		border-radius: 8px;
	}

	.section-label {
		font-size: 13px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #6c757d;
		margin-bottom: 16px;
		text-align: center;
	}

	@media (max-width: 575px) {
		.prod-card .nome { font-size: 13px; }
		.prod-card .preco { font-size: 14px; }
		.prod-card .info { padding: 10px; }
	}
</style>

@if(session()->has('message_sucesso'))
<div class="container pt-3">
	<div class="alert alert-success">{{ session()->get('message_sucesso') }}</div>
</div>
@endif

@if(session()->has('message_erro'))
<div class="container pt-3">
	<div class="alert alert-danger">{{ session()->get('message_erro') }}</div>
</div>
@endif

{{-- BUSCA --}}
<section class="py-3">
	<div class="container">
		<form action="/filtroProduto" method="get" class="search-box">
			<div class="row align-items-center">
				<div class="col-12 col-md-9 mb-2 mb-md-0">
					<input type="text" class="form-control" name="pesquisa" placeholder="Pesquisar produto..." required>
				</div>
				<div class="col-12 col-md-3">
					<button type="submit" class="btn btn-success btn-block">
						<span class="fa fa-search"></span> Buscar
					</button>
				</div>
			</div>
		</form>
	</div>
</section>

{{-- DESTAQUES --}}
@foreach($destaques as $d)
@if(!isset($d->block))
<div class="container">
	<div class="destaque-box">
		<div class="row no-gutters align-items-center">
			<div class="col-xl-5 col-lg-6">
				<div class="banner-info_agile_w3ls">
					<h3><span>{{ $d->produto->nome }}</span></h3>
					<p>{{ $d->descricao }}</p>

					@if(count($d->pizza) == 0)
						@if($d->valor_anterior > 0)
						<h4 style="text-decoration: line-through; font-size:14px; color:#999;">
							de R$ {{ $d->valor_anterior }}
						</h4>
						<h3>Por R$ <span style="color: #e74c3c">{{ $d->valor }}</span></h3>
						@else
						<h3>R$ <span style="color: #e74c3c">{{ $d->valor }}</span></h3>
						@endif
					@else
						@foreach($d->pizza as $tp)
							@if($tp->valor > 0)
							<h4 style="font-size:14px;">
								{{ $tp->tamanho->nome() }}:
								<span style="color: #e74c3c">{{ number_format($tp->valor, 2, ',', '.') }}</span>
							</h4>
							@endif
						@endforeach
					@endif

					<a href="/cardapio/acompanhamento/{{ $d->id }}" class="button-w3ls active mt-3">
						Adicionar ao Carrinho
						<span class="fa fa-caret-right ml-1" aria-hidden="true"></span>
					</a>
				</div>
			</div>
			<div class="col-xl-7 col-lg-6 callbacks_container p-2">
				<div class="csslider infinity" id="slider1">
					@foreach($d->galeria as $key => $g)
					<input type="radio" name="slides" @if($key+1 == 1) checked="checked" @endif id="slides_{{ $key+1 }}" />
					@endforeach

					<ul class="banner_slide_bg">
						@foreach($d->galeria as $key => $g)
						<li>
							<img class="img-home" loading="lazy" src="/imagens_produtos/{{ $g->path }}" alt="{{ $d->produto->nome }}">
						</li>
						@endforeach
					</ul>
					<div class="arrows">
						@foreach($d->galeria as $key => $g)
						<label for="slides_{{ $key+1 }}"></label>
						@endforeach
					</div>
					<div class="navigation">
						<div>
							@foreach($d->galeria as $key => $g)
							<label for="slides_{{ $key+1 }}"></label>
							@endforeach
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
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
		<h4 style="color:#999; text-transform:uppercase; font-size:15px;">Nada encontrado</h4>
	</div>
	@endif
</div>

@else
{{-- CATEGORIAS --}}
<section class="py-4">
	<div class="container">
		<div class="section-label">Categorias</div>
		<div class="row">
			@foreach($categorias as $c)
			<div class="col-6 col-md-4 col-lg-3 mb-3">
				<div class="cat-card">
					<div class="img-wrap">
						<a href="/cardapio/{{ $c->id }}">
							@if(!empty($c->path))
							<img loading="lazy" src="/imagens_categorias/{{ $c->path }}" alt="{{ $c->nome }}" style="width:100%;height:100%;object-fit:cover;" onerror="deliveryImgFail(this)">
							<div class="delivery-no-photo delivery-no-photo-fail" style="display:none;">
							<span class="delivery-no-photo-icon"><i class="fa fa-image"></i></span>
							<span class="delivery-no-photo-text">FOTO INDICADA<br>NÃO ENCONTRADA</span>
						</div>
							@else
							<div class="delivery-no-photo">
								<span class="delivery-no-photo-icon"><i class="fa fa-image"></i></span>
								<span class="delivery-no-photo-text">CATEGORIA SEM FOTO</span>
							</div>
							@endif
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