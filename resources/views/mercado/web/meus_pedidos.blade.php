@extends('mercado.web.layout')
@section('content')
<h2 class="mw-title">Meus pedidos</h2>
@forelse($pedidos as $p)
<a href="/mercado/pedido/{{ $p->hash ?: $p->id }}" class="mw-section" style="display:block">
<div class="mw-line" style="padding-top:0"><strong>#{{ $p->id }}</strong><span style="color:#0369A1;font-weight:700">{{ strtoupper($p->estado) }}</span></div>
<div style="text-align:center;font-weight:800">R$ {{ number_format($p->valor_total,2,',','.') }}</div>
</a>
@empty
<div class="mw-alert mw-alert-warn">Nenhum pedido.</div>
@endforelse
@endsection
