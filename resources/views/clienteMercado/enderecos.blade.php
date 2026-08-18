@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="card card-custom">
		<div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
			<h3 class="card-title">Endereços — {{ $cliente->nome }}</h3>
			<div>
				<a href="/clientesMercado/enderecosCreate/{{ $cliente->id }}" class="btn btn-success btn-sm">Novo endereço</a>
				<a href="/clientesMercado" class="btn btn-secondary btn-sm">Voltar</a>
			</div>
		</div>
		<div class="card-body">
			@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
			<table class="table table-bordered">
				<thead><tr><th>ID</th><th>Rua</th><th>Nº</th><th>Bairro</th><th>CEP</th><th>Ref.</th><th></th></tr></thead>
				<tbody>
				@forelse($enderecos as $e)
					<tr>
						<td>{{ $e->id }}</td>
						<td>{{ $e->rua }}</td>
						<td>{{ $e->numero }}</td>
						<td>{{ method_exists($e,'bairroComValor') ? $e->bairroComValor() : ($e->bairro ?? '') }}</td>
						<td>{{ $e->cep ?? '' }}</td>
						<td>{{ $e->referencia }}</td>
						<td>
							<a href="/clientesMercado/enderecosEdit/{{ $e->id }}" class="btn btn-sm btn-info"><i class="la la-edit"></i></a>
							<a href="/clientesMercado/enderecosDelete/{{ $e->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Remover?')"><i class="la la-trash"></i></a>
						</td>
					</tr>
				@empty
					<tr><td colspan="7" class="text-center text-muted">Nenhum endereço</td></tr>
				@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div></div>
@endsection
