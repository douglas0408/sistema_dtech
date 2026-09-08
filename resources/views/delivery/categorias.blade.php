@extends('delivery.default')
@section('content')

<section class="wa-menu-page">
	<div class="wa-menu-head">
		<h1>Categorias</h1>
		<p>Escolha uma categoria para ver os produtos</p>
	</div>
	<div class="wa-list wa-list-grid wa-list-grid-cats">
		@foreach($categorias as $c)
		<a href="/cardapio/{{ $c->id }}" class="wa-item-card wa-grid-card wa-cat-grid-card">
			<div class="wa-item-photo">
				<img loading="lazy" src="/imagens_categorias/{{ $c->path }}" alt="{{ $c->nome }}">
			</div>
			<div class="wa-item-body">
				<div class="wa-item-title">{{ $c->nome }}</div>
				@if(!empty($c->descricao))
				<div class="wa-item-desc">{{ \Illuminate\Support\Str::limit($c->descricao, 60) }}</div>
				@endif
				<span class="wa-item-cta">Ver produtos <i class="fa fa-angle-right"></i></span>
			</div>
		</a>
		@endforeach
	</div>
</section>

@endsection
