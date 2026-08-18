@extends('mercado.web.layout')
@section('content')
<h2 class="mw-title">Carrinho</h2>
@if(count($itens)==0)
<div class="mw-alert mw-alert-warn">Vazio.</div><a href="/mercado" class="mw-btn mw-btn-primary">Produtos</a>
@else
<div class="mw-section">
@foreach($itens as $i)
<div class="mw-line">
<div style="flex:1;text-align:left"><strong>{{ $i['nome'] }}</strong><div style="color:#0369A1;font-weight:700">R$ {{ number_format($i['valor'],2,',','.') }}</div></div>
<form method="post" action="/mercado/carrinho/update" class="mw-qty">@csrf
<input type="hidden" name="produto_id" value="{{ $i['produto_id'] }}">
<button type="submit" name="quantidade" value="{{ max(0,$i['quantidade']-1) }}">−</button>
<span style="font-weight:800">{{ $i['quantidade']+0 }}</span>
<button type="submit" name="quantidade" value="{{ $i['quantidade']+1 }}">+</button>
</form></div>
@endforeach
</div>
<div class="mw-section"><div class="mw-line"><span>Subtotal</span><strong>R$ {{ number_format($carrinhoTotal,2,',','.') }}</strong></div></div>
<a href="/mercado/checkout" class="mw-btn mw-btn-primary">Continuar</a>
@endif
@endsection
