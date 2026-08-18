@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="d-flex justify-content-between mb-3">
		<h2 style="font-weight:800">Motoboys do Mercado</h2>
		<a href="/mercadoMotoboy/new" class="btn btn-primary">Novo motoboy</a>
	</div>
	@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
	<table class="table table-hover card">
		<thead><tr><th>ID</th><th>Nome</th><th>Telefone</th><th>Ativo</th><th></th></tr></thead>
		<tbody>
		@foreach($motoboys as $m)
		<tr>
			<td>{{ $m->id }}</td>
			<td>{{ $m->nome }}</td>
			<td>{{ $m->telefone }}</td>
			<td>{{ $m->ativo ? 'Sim' : 'Não' }}</td>
			<td>
				<a href="/mercadoMotoboy/edit/{{ $m->id }}" class="btn btn-sm btn-outline-primary">Editar</a>
				<a href="/mercadoMotoboy/delete/{{ $m->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remover?')">Excluir</a>
			</td>
		</tr>
		@endforeach
		</tbody>
	</table>
</div></div>
@endsection
