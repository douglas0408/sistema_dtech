@extends('mercado.web.layout')
@section('content')
<div class="mw-alert mw-alert-ok">Pedido recebido!</div>
<div class="mw-section"><h3>Pedido #{{ $pedido->id }}</h3>
<div class="mw-line"><span>Status</span><strong>{{ strtoupper($pedido->estado) }}</strong></div>
<div class="mw-line"><span>Pagamento</span><strong>{{ $pedido->forma_pagamento }}</strong></div>
<div class="mw-line"><span>Total</span><strong style="color:#0369A1">R$ {{ number_format($pedido->valor_total,2,',','.') }}</strong></div>
</div>
<div class="mw-section"><h3>Itens</h3>
@foreach($pedido->itens as $i)
<div class="mw-line"><span>{{ $i->quantidade+0 }}x {{ $i->nome_produto }}</span><strong>R$ {{ number_format($i->quantidade*$i->valor,2,',','.') }}</strong></div>
@endforeach
</div>
<a href="/mercado" class="mw-btn mw-btn-primary">Nova compra</a>
@endsection
