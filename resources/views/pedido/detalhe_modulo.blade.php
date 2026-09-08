@extends('default.layout')
@section('content')
<?php
	$voltar = $tipo === 'qr' ? '/pedidos/controleQrCode' : '/pedidos/controleAutoatendimento';
	$mesa = '-';
	try { if ($pedido->mesa) $mesa = $pedido->mesa->nome; } catch (\Throwable $e) {}
?>
<div class="card" style="border-radius:12px">
	<div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
		<h3 class="mb-0">{{ $title }}</h3>
		<a class="btn btn-secondary" href="{{ $voltar }}">Voltar</a>
	</div>
	<div class="card-body">
		<p><strong>Codigo:</strong> {{ $pedido->comanda }} &nbsp; <strong>Mesa:</strong> {{ $mesa }}</p>
		<p><strong>Abertura:</strong> {{ optional($pedido->created_at)->format('d/m/Y H:i') }}</p>
		@if($pedido->observacao)<p><strong>Obs:</strong> {{ $pedido->observacao }}</p>@endif
		<table class="table">
			<thead><tr><th>Item</th><th>Qtd</th><th>Valor</th><th>Subtotal</th></tr></thead>
			<tbody>
			@forelse($itens as $it)
				<tr>
					<td>{{ $it['nome'] }} @if($it['obs'])<br><small>{{ $it['obs'] }}</small>@endif</td>
					<td>{{ number_format($it['qtd'], 2, ',', '.') }}</td>
					<td>R$ {{ number_format($it['valor'], 2, ',', '.') }}</td>
					<td>R$ {{ number_format($it['sub'], 2, ',', '.') }}</td>
				</tr>
			@empty
				<tr><td colspan="4">Sem itens.</td></tr>
			@endforelse
			</tbody>
		</table>
		<h4>Total: R$ {{ number_format($total, 2, ',', '.') }}</h4>
	</div>
</div>
@endsection
