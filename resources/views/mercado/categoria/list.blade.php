@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="d-flex justify-content-between mb-3">
		<h2 style="font-weight:800">Categorias do Mercado</h2>
		<a href="/mercadoCategoria/new" class="btn btn-primary">Nova</a>
	</div>
	@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
	<table class="table table-hover card">
		<thead><tr><th>ID</th><th>Nome</th><th>Status</th><th></th></tr></thead>
		<tbody>
		@foreach($categorias as $c)
		<tr>
			<td>{{ $c->id }}</td>
			<td>{{ $c->nome }}</td>
			<td>{{ $c->status ? 'Ativa' : 'Inativa' }}</td>
			<td>
				<a href="/mercadoCategoria/edit/{{ $c->id }}" class="btn btn-sm btn-outline-primary">Editar</a>
				<a href="/mercadoCategoria/delete/{{ $c->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remover?')">Excluir</a>
			</td>
		</tr>
		@endforeach
		</tbody>
	</table>
</div></div>
@endsection
