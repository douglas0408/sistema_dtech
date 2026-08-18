@extends('mercado.web.layout')
@section('content')
@if(!empty($banner))
<div class="mw-banner"><img src="/imagens_mercado/{{ $banner }}" alt="Promoção"></div>
@endif
@if(count($categorias))
<div class="mw-cats">
	<a class="mw-cat {{ empty($categoria_id)?'active':'' }}" href="/mercado">Todos</a>
	@foreach($categorias as $c)
	<a class="mw-cat {{ ($categoria_id??'')==$c->id?'active':'' }}" href="/mercado?categoria_id={{ $c->id }}">{{ $c->nome }}</a>
	@endforeach
</div>
@endif
@if(count($destaques) && empty($busca) && empty($categoria_id))
<h3 style="text-align:center;font-weight:800;font-size:15px">Destaques</h3>
<div class="mw-grid" style="margin-bottom:16px">
@foreach($destaques as $p)
<div class="mw-card">
<a href="/mercado/produto/{{ $p->id }}">@if($p->imagem)<img src="/imagens_produtos_mercado/{{ $p->imagem }}">@else<div class="ph">Sem foto</div>@endif</a>
<div class="bd"><div class="nm">{{ $p->nome }}</div><div class="pr">R$ {{ number_format($p->valor,2,',','.') }}</div>
<form method="post" action="/mercado/carrinho/add">@csrf<input type="hidden" name="produto_id" value="{{ $p->id }}"><input type="hidden" name="quantidade" value="1">
<button class="mw-btn mw-btn-primary" style="padding:8px">Adicionar</button></form></div></div>
@endforeach
</div>
@endif
<h3 style="text-align:center;font-weight:800;font-size:15px">Produtos</h3>
@if(count($produtos)==0)<div class="mw-alert mw-alert-warn">Nenhum produto.</div>@endif
<div class="mw-grid">
@foreach($produtos as $p)
<div class="mw-card">
<a href="/mercado/produto/{{ $p->id }}">@if($p->imagem)<img src="/imagens_produtos_mercado/{{ $p->imagem }}">@else<div class="ph">Sem foto</div>@endif</a>
<div class="bd"><div class="nm">{{ $p->nome }}</div><div class="pr">R$ {{ number_format($p->valor,2,',','.') }}</div>
<form method="post" action="/mercado/carrinho/add">@csrf<input type="hidden" name="produto_id" value="{{ $p->id }}"><input type="hidden" name="quantidade" value="1">
<button class="mw-btn mw-btn-primary" style="padding:8px">Adicionar</button></form></div></div>
@endforeach
</div>
@endsection
