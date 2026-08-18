@extends('default.layout')
@section('content')
<div class="content"><div class="container">
<h2 style="font-weight:800">Pedidos do Mercado</h2>
<form method="get" class="form-inline mb-3">
<input type="date" name="data_inicial" class="form-control mr-2" value="{{ $data_inicial }}">
<input type="date" name="data_final" class="form-control mr-2" value="{{ $data_final }}">
<button class="btn btn-primary">Filtrar</button>
</form>
@foreach([['Novos',$pedidosNovo],['Aprovados',$pedidosAprovado],['Reprovados',$pedidosReprovado],['Finalizados',$pedidosFinalizado]] as $bloco)
<div class="card mb-3"><div class="card-header font-weight-bold">{{ $bloco[0] }} ({{ count($bloco[1]) }})</div>
<table class="table mb-0"><thead><tr><th>#</th><th>Tel</th><th>Total</th><th>Pagamento</th><th></th></tr></thead>
<tbody>
@forelse($bloco[1] as $ped)
<tr><td>{{ $ped->id }}</td><td>{{ $ped->telefone }}</td><td>R$ {{ number_format($ped->valor_total??0,2,',','.') }}</td>
<td>{{ $ped->forma_pagamento }}</td>
<td><a href="/mercadoPedido/ver/{{ $ped->id }}">Ver</a></td></tr>
@empty
<tr><td colspan="5" class="text-center text-muted">Nenhum</td></tr>
@endforelse
</tbody></table></div>
@endforeach
@if(!empty($pedidosRecentes) && count($pedidosRecentes))
<div class="card"><div class="card-header">Recentes</div>
<table class="table mb-0">@foreach($pedidosRecentes as $ped)
<tr><td>{{ $ped->id }}</td><td>{{ $ped->estado }}</td><td>{{ $ped->telefone }}</td><td><a href="/mercadoPedido/ver/{{ $ped->id }}">Ver</a></td></tr>
@endforeach</table></div>
@endif
</div></div>
@endsection
