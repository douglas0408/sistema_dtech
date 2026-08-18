@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">
	<div class="card card-custom gutter-b">
		<div class="card-header flex-wrap" style="display:flex;justify-content:space-between;align-items:center;gap:10px">
			<div class="card-title"><h3 class="card-label">Clientes do Mercado</h3></div>
			<div style="display:flex;gap:8px;flex-wrap:wrap">
				<form method="get" action="/clientesMercado/pesquisa" style="display:flex;gap:6px">
					<input type="text" name="pesquisa" class="form-control" placeholder="Nome, telefone, e-mail" value="{{ $pesquisa ?? '' }}" style="min-width:220px">
					<button class="btn btn-primary">Buscar</button>
				</form>
				<a href="/clientesMercado/new" class="btn btn-success">Novo cliente</a>
			</div>
		</div>
		<div class="card-body">
			@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
			@if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
			<div class="table-responsive">
				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>ID</th>
							<th>Nome</th>
							<th>Telefone</th>
							<th>E-mail</th>
							<th>Status</th>
							<th style="min-width:280px">Ações</th>
						</tr>
					</thead>
					<tbody>
					@forelse($clientes as $c)
						<tr>
							<td>{{ $c->id }}</td>
							<td>{{ $c->nome }} {{ $c->sobre_nome }}</td>
							<td>{{ $c->telefone ?: $c->celular }}</td>
							<td>{{ $c->email }}</td>
							<td>
								@if($c->ativo)
									<span class="label label-success label-inline">Ativo</span>
								@else
									<span class="label label-danger label-inline">Inativo</span>
								@endif
							</td>
							<td>
								<a href="/clientesMercado/edit/{{ $c->id }}" class="btn btn-sm btn-info" title="Editar"><i class="la la-edit"></i></a>
								<a href="/clientesMercado/alterarSenha/{{ $c->id }}" class="btn btn-sm btn-secondary" title="Senha"><i class="la la-key"></i></a>
								<a href="/clientesMercado/enderecos/{{ $c->id }}" class="btn btn-sm btn-primary" title="Endereços"><i class="la la-map-marker"></i></a>
								<a href="/clientesMercado/pedidos/{{ $c->id }}" class="btn btn-sm btn-success" title="Pedidos"><i class="la la-shopping-cart"></i></a>
								@if($c->ativo)
								<a href="/clientesMercado/alterarStatus/{{ $c->id }}" class="btn btn-sm btn-warning" onclick="return confirm('Desativar?')">Desativar</a>
								@else
								<a href="/clientesMercado/alterarStatus/{{ $c->id }}" class="btn btn-sm btn-success" onclick="return confirm('Ativar?')">Ativar</a>
								@endif
								<a href="/clientesMercado/delete/{{ $c->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Excluir cliente e endereços?')"><i class="la la-trash"></i></a>
							</td>
						</tr>
					@empty
						<tr><td colspan="6" class="text-center text-muted">Nenhum cliente</td></tr>
					@endforelse
					</tbody>
				</table>
			</div>
			@if(!empty($links) && method_exists($clientes, 'links'))
				{{ $clientes->links() }}
			@endif
		</div>
	</div>
</div>
</div>
@endsection
