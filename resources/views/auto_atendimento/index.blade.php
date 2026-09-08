@extends('auto_atendimento.default')
@section('content')
<style>
.aa-destaque-wrap{margin:0 0 18px}
.aa-destaque-link{display:block;text-decoration:none;color:inherit}
.aa-destaque-banner{
	position:relative;overflow:hidden;border-radius:16px;
	height:min(42vw, 280px);min-height:180px;max-height:320px;
	background:#0f172a;box-shadow:0 10px 28px rgba(15,23,42,.28);
}
.aa-destaque-banner img.aa-destaque-img{
	position:absolute;inset:0;width:100%;height:100%;
	object-fit:cover;object-position:center;display:block;
}
.aa-destaque-overlay{position:absolute;inset:0;z-index:2;display:flex;flex-direction:column;justify-content:flex-end}
.aa-destaque-bottom{
	display:flex;align-items:center;justify-content:space-between;gap:10px;
	padding:10px 12px;
	background:rgba(0,0,0,.55);
	border-top:1px solid rgba(255,255,255,.18);
	backdrop-filter:blur(4px);
}
.aa-destaque-nome{
	margin:0;font-size:clamp(.95rem,3vw,1.2rem);font-weight:800;color:#fff;
	text-shadow:0 1px 3px rgba(0,0,0,.9);
	overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:calc(100% - 130px);
}
.aa-destaque-add{
	flex:0 0 auto;display:inline-flex;align-items:center;justify-content:center;gap:6px;
	padding:8px 14px;min-height:36px;border-radius:999px;
	background:#e74c3c;color:#fff;font-weight:800;font-size:.9rem;
	border:1px solid rgba(255,255,255,.3);box-shadow:0 4px 12px rgba(0,0,0,.35);
}
.aa-destaque-link:active .aa-destaque-banner{transform:scale(.995)}
.aa-cat-title{margin:8px 0 16px;font-size:1.5rem;font-weight:800;text-align:center}
</style>
<div class="aa-main">
	@if(session()->has('message_sucesso'))
		<div class="aa-alert ok">{{ session('message_sucesso') }}</div>
	@endif
	@if(session()->has('message_erro'))
		<div class="aa-alert err">{{ session('message_erro') }}</div>
	@endif

	@if(isset($destaques) && count($destaques))
		@foreach($destaques as $d)
			@if(isset($d->block)) @continue @endif
			@php
				$p = $d->produto ?? null;
				$nomeDest = $p->nome ?? ($d->nome ?? 'Destaque');
				$imgDest = '/imagens/sem-imagem.png';
				try {
					if(isset($d->galeria) && count($d->galeria) > 0 && !empty($d->galeria[0]->path)){
						$imgDest = '/imagens_produtos/'.$d->galeria[0]->path;
					}
				} catch (\Throwable $e) {}
			@endphp
			<div class="aa-destaque-wrap">
				<a href="/atendimento/adicionais/{{ $d->id }}" class="aa-destaque-link" title="Adicionar {{ $nomeDest }}">
					<div class="aa-destaque-banner">
						<img class="aa-destaque-img" src="{{ $imgDest }}" alt="{{ $nomeDest }}"
							onerror="this.onerror=null;this.src='/imagens/sem-imagem.png';">
						<div class="aa-destaque-overlay">
							<div class="aa-destaque-bottom">
								<span class="aa-destaque-nome">{{ $nomeDest }}</span>
								<span class="aa-destaque-add"><i class="fa fa-cart-plus"></i> Adicionar</span>
							</div>
						</div>
					</div>
				</a>
			</div>
		@endforeach
	@endif

	<h2 class="aa-cat-title">Escolha a categoria</h2>
	<div class="aa-grid aa-grid-3">
		@foreach($categorias as $c)
			@if(isset($c->status) && !$c->status) @continue @endif
			<a class="aa-cat" href="/atendimento/cardapio/{{ $c->id }}">
				<div class="img-wrap">
					@if(!empty($c->path))
						<img src="/imagens_categorias/{{ $c->path }}" alt="{{ $c->nome }}"
							onerror="this.onerror=null;this.src='/imagens/sem-imagem.png';">
					@else
						<img src="/imagens/sem-imagem.png" alt="">
					@endif
				</div>
				<span>{{ $c->nome }}</span>
			</a>
		@endforeach
	</div>
</div>
@endsection
