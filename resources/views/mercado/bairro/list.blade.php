@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="d-flex justify-content-between mb-3">
		<h2 style="font-weight:800">Bairros de entrega — Mercado</h2>
		<a href="/mercadoBairro/new" class="btn btn-primary">Novo bairro</a>
	</div>
	@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
	<table class="table table-hover card">
		<thead><tr><th>ID</th><th>Bairro</th><th>Taxa de entrega</th><th>Ativo</th><th></th></tr></thead>
		<tbody>
		@foreach($bairros as $b)
		<tr>
			<td>{{ $b->id }}</td>
			<td>{{ $b->nome }}</td>
			<td>R$ {{ number_format($b->valor_entrega,2,',','.') }}</td>
			<td>{{ $b->ativo ? 'Sim' : 'Não' }}</td>
			<td>
				<a href="/mercadoBairro/edit/{{ $b->id }}" class="btn btn-sm btn-outline-primary">Editar</a>
				<a href="/mercadoBairro/delete/{{ $b->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remover?')">Excluir</a>
			</td>
		</tr>
		@endforeach
		</tbody>
	</table>
</div></div>
@endsection
