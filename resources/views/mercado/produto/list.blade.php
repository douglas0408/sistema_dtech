@extends('default.layout')
@section('content')
<div class="content"><div class="container-fluid">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h2 style="font-weight:800;margin:0">Produtos do Mercado</h2>
		<a href="/mercadoProduto/new" class="btn btn-primary">Novo produto</a>
	</div>
	@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
	@if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
	<form method="get" class="mb-3 form-inline">
		<input type="text" name="pesquisa" class="form-control mr-2" placeholder="Buscar..." value="{{ request('pesquisa') }}">
		<button class="btn btn-secondary">Pesquisar</button>
	</form>
	<div class="table-responsive card">
		<table class="table table-hover mb-0">
			<thead><tr>
				<th>ID</th><th>Foto</th><th>Nome</th><th>Categoria</th><th>Produto sistema</th><th>Valor</th><th>Status</th><th>Destaque</th><th></th>
			</tr></thead>
			<tbody>
			@foreach($produtos as $p)
			<tr>
				<td>{{ $p->id }}</td>
				<td>@if($p->imagem)<img src="/imagens_produtos_mercado/{{ $p->imagem }}" style="height:40px;border-radius:6px">@endif</td>
				<td>{{ $p->nome }}</td>
				<td>{{ $p->categoria->nome ?? '—' }}</td>
				<td>{{ $p->produto->nome ?? ($p->produto_id ? '#'.$p->produto_id : '—') }}</td>
				<td>R$ {{ number_format($p->valor,2,',','.') }}</td>
				<td>
					<a href="/mercadoProduto/status/{{ $p->id }}" class="badge badge-{{ $p->status?'success':'secondary' }}">{{ $p->status?'Ativo':'Inativo' }}</a>
				</td>
				<td>
					<a href="/mercadoProduto/destaque/{{ $p->id }}" class="badge badge-{{ $p->destaque?'warning':'light' }}">{{ $p->destaque?'Sim':'Não' }}</a>
				</td>
				<td>
					<a href="/mercadoProduto/edit/{{ $p->id }}" class="btn btn-sm btn-outline-primary">Editar</a>
					<a href="/mercadoProduto/delete/{{ $p->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remover?')">Excluir</a>
				</td>
			</tr>
			@endforeach
			</tbody>
		</table>
	</div>
	@if(method_exists($produtos,'links'))<div class="mt-3">{{ $produtos->appends(request()->query())->links() }}</div>@endif
</div></div>
@endsection
