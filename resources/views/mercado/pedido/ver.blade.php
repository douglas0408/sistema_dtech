@extends('default.layout')
@section('content')
<div class="content"><div class="container" style="max-width:900px">
<div class="d-flex justify-content-between mb-3">
<h2 style="font-weight:800;margin:0">Pedido #{{ $pedido->id }}</h2>
<a href="/mercadoPedido" class="btn btn-secondary">Voltar</a>
</div>
@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
<div class="card p-4 mb-3">
<p><strong>Status:</strong> {{ $pedido->estado }}</p>
<p><strong>Telefone:</strong> {{ $pedido->telefone }}</p>
<p><strong>Cliente:</strong> {{ $pedido->cliente->nome ?? '—' }}</p>
<p><strong>Pagamento:</strong> {{ $pedido->forma_pagamento }} ({{ $pedido->status_pagamento ?? '' }})</p>
<p><strong>Entrega:</strong> {{ $pedido->tipo_entrega ?? '' }} — {{ $pedido->endereco_texto }}</p>
<p><strong>Total:</strong> R$ {{ number_format($pedido->valor_total??0,2,',','.') }}</p>
</div>
@php
try { $motoboys = \App\Models\MotoboyMercado::where('ativo',1)->orderBy('nome')->get(); } catch(\Throwable $e){ $motoboys=collect([]); }
@endphp
@if(count($motoboys))
<form method="get" action="/mercadoPedido/status/{{ $pedido->id }}" class="card p-3 mb-3">
<label>Motoboy</label>
<select name="motoboy_id" class="form-control mb-2">
<option value="">—</option>
@foreach($motoboys as $m)
<option value="{{ $m->id }}" @if(($pedido->motoboy_id??'')==$m->id) selected @endif>{{ $m->nome }}</option>
@endforeach
</select>
<button class="btn btn-info btn-sm">Salvar motoboy</button>
</form>
@endif
<div class="card mb-3"><div class="card-header">Itens</div>
<table class="table mb-0">
@foreach($pedido->itens ?? [] as $i)
<tr><td>{{ $i->nome_produto }}</td><td>{{ $i->quantidade }}</td><td>R$ {{ number_format($i->valor,2,',','.') }}</td></tr>
@endforeach
</table></div>
<div class="d-flex flex-wrap" style="gap:8px">
<a class="btn btn-warning" href="/mercadoPedido/status/{{ $pedido->id }}?tipo=ap">Aprovar</a>
<a class="btn btn-danger" href="/mercadoPedido/status/{{ $pedido->id }}?tipo=rp">Reprovar</a>
<a class="btn btn-success" href="/mercadoPedido/status/{{ $pedido->id }}?tipo=fz">Finalizar</a>
</div>
</div></div>
@endsection
