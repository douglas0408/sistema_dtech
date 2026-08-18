@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="card card-custom">
		<div class="card-header" style="display:flex;justify-content:space-between">
			<h3 class="card-title">Pedidos — {{ $cliente->nome }}</h3>
			<a href="/clientesMercado" class="btn btn-secondary btn-sm">Voltar</a>
		</div>
		<div class="card-body">
			<table class="table table-bordered">
				<thead><tr><th>#</th><th>Data</th><th>Total</th><th>Status</th><th></th></tr></thead>
				<tbody>
				@forelse($pedidos as $p)
					<tr>
						<td>{{ $p->id }}</td>
						<td>{{ $p->created_at }}</td>
						<td>R$ {{ number_format($p->valor_total,2,',','.') }}</td>
						<td>{{ $p->estado }}</td>
						<td><a href="/mercadoPedido/ver/{{ $p->id }}" class="btn btn-sm btn-info">Ver</a></td>
					</tr>
				@empty
					<tr><td colspan="5" class="text-center text-muted">Sem pedidos</td></tr>
				@endforelse
				</tbody>
			</table>
			@if(method_exists($pedidos,'links')){{ $pedidos->links() }}@endif
		</div>
	</div>
</div></div>
@endsection
