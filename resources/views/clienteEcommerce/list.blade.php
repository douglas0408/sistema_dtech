@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">
		<div class="card card-custom gutter-b">
			<div class="card-header flex-wrap py-3">
				<div class="card-title">
					<h3 class="card-label">Clientes Ecommerce
						<span class="d-block text-muted pt-2 font-size-sm">Gerencie contas da loja online</span>
					</h3>
				</div>
				<div class="card-toolbar">
					<a href="/clienteEcommerce/new" class="btn btn-success font-weight-bold">
						<i class="la la-plus"></i> Novo cliente
					</a>
				</div>
			</div>
			<div class="card-body">
				@if(session('mensagem_sucesso'))
					<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
				@endif
				@if(session('mensagem_erro'))
					<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
				@endif

				<form method="get" action="/clienteEcommerce" class="mb-5">
					<div class="row align-items-end">
						<div class="col-md-8">
							<label>Pesquisar</label>
							<input type="text" name="pesquisa" class="form-control" value="{{ $pesquisa ?? '' }}" placeholder="Nome, e-mail, CPF ou telefone">
						</div>
						<div class="col-md-4">
							<button class="btn btn-primary btn-block" type="submit">Filtrar</button>
						</div>
					</div>
				</form>

				<div class="table-responsive">
					<table class="table table-bordered table-hover">
						<thead>
							<tr>
								<th>Nome</th>
								<th>CPF</th>
								<th>E-mail</th>
								<th>Telefone</th>
								<th>Status</th>
								<th style="width:280px">Ações</th>
							</tr>
						</thead>
						<tbody>
							@forelse($clientes as $c)
							<tr>
								<td>{{ $c->nome }} {{ $c->sobre_nome }}</td>
								<td>{{ $c->cpf }}</td>
								<td>{{ $c->email }}</td>
								<td>{{ $c->telefone }}</td>
								<td>
									@if((int)$c->status === 1)
										<span class="badge badge-success">Ativo</span>
									@else
										<span class="badge badge-warning">Inativo / Aguardando e-mail</span>
									@endif
								</td>
								<td>
									<a class="btn btn-sm btn-warning" title="Editar" href="/clienteEcommerce/edit/{{ $c->id }}"><i class="la la-edit"></i></a>
									<a class="btn btn-sm btn-info" title="Endereços" href="/enderecosEcommerce/{{ $c->id }}"><i class="la la-map"></i></a>
									<a class="btn btn-sm btn-primary" title="Alterar senha" href="/clienteEcommerce/alterarSenha/{{ $c->id }}"><i class="la la-key"></i></a>

									@if((int)$c->status === 1)
										<a class="btn btn-sm btn-secondary" title="Desativar"
											onclick='return confirm("Desativar este cliente? Ele não poderá fazer login na loja.")'
											href="/clienteEcommerce/alterarStatus/{{ $c->id }}"><i class="la la-ban"></i></a>
									@else
										<a class="btn btn-sm btn-success" title="Ativar"
											onclick='return confirm("Ativar este cliente agora?")'
											href="/clienteEcommerce/alterarStatus/{{ $c->id }}"><i class="la la-check"></i></a>
										<a class="btn btn-sm btn-light-primary" title="Reenviar e-mail de ativação"
											href="/clienteEcommerce/reenviarAtivacao/{{ $c->id }}"><i class="la la-envelope"></i></a>
									@endif

									<a class="btn btn-sm btn-danger" title="Remover"
										onclick='return confirm("Remover permanentemente este cliente?")'
										href="/clienteEcommerce/delete/{{ $c->id }}"><i class="la la-trash"></i></a>
								</td>
							</tr>
							@empty
							<tr>
								<td colspan="6" class="text-center text-muted">Nenhum cliente encontrado.</td>
							</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
