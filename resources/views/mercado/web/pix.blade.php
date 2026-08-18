@extends('mercado.web.layout')
@section('content')
<h2 class="mw-title">PIX</h2>
<p style="text-align:center">Pedido #{{ $pedido->id }} · R$ {{ number_format($pedido->valor_total,2,',','.') }}</p>
<div class="mw-section" style="text-align:center">
@if(!empty($qr_base64))<img src="data:image/png;base64,{{ $qr_base64 }}" style="max-width:240px;width:100%">@endif
@if(!empty($qr_code))<textarea class="mw-input" rows="3" readonly>{{ $qr_code }}</textarea>@endif
</div>
<a href="/mercado/pedido/{{ $pedido->hash }}" class="mw-btn mw-btn-primary">Ver pedido</a>
@endsection
