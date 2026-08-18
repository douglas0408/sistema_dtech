@extends($default['template'] . '.default')
@section('content')
@php
  $qr = $pedido->qr_code_base64 ?? null;
  $code = $pedido->qr_code ?? null;
  $status = $pedido->status_pagamento ?? '';
  $forma = $pedido->forma_pagamento ?? '';
@endphp
<section class="ec-page">
  <div class="ec-wrap" style="max-width:520px;text-align:center">
    <h1>Pedido registrado</h1>
    <div class="ec-panel" style="padding:20px">
      <p style="margin:0 0 8px;color:#64748B">Pedido #{{ $pedido->id ?? '' }}</p>
      <p style="font-weight:700;margin:0 0 12px">Status: {{ $status ?: 'aguardando pagamento' }}</p>
      <p style="margin:0 0 16px">Forma: <strong>{{ $forma }}</strong></p>

      @if($qr)
        <p style="font-weight:700;margin-bottom:10px">Escaneie o QR Code PIX</p>
        <img src="data:image/png;base64,{{ $qr }}" alt="QR Code PIX" style="max-width:240px;width:100%;border-radius:12px;border:1px solid #E4E8F0">
      @endif
      @if($code)
        <p style="margin-top:14px;font-size:13px;color:#64748B">Ou copie o código:</p>
        <textarea readonly id="pixCopy" style="width:100%;min-height:90px;border-radius:10px;border:1.5px solid #E2E8F0;padding:10px;font-size:12px">{{ $code }}</textarea>
        <button type="button" class="ec-btn" style="width:100%;margin-top:10px" onclick="navigator.clipboard.writeText(document.getElementById('pixCopy').value);this.textContent='Copiado!';">Copiar código PIX</button>
      @endif

      @if(!empty($pedido->link_boleto))
        <a class="ec-btn" style="display:inline-block;margin-top:12px" href="{{ $pedido->link_boleto }}" target="_blank" rel="noopener">Abrir boleto</a>
      @endif

      <a class="ec-btn ec-btn-ghost" style="display:inline-block;margin-top:16px" href="{{ $rota ?? '/loja' }}">Voltar à loja</a>
    </div>
  </div>
</section>
@endsection
