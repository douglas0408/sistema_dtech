@extends('default.layout')
@section('content')

<style>
	.cliente-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		padding: 20px;
		height: 100%;
		transition: all 0.2s ease;
	}
	.cliente-card:hover {
		border-color: #3699FF;
		box-shadow: 0 6px 16px rgba(54,153,255,0.12);
		transform: translateY(-2px);
	}
	.cliente-card .nome {
		font-size: 15px;
		font-weight: 700;
		color: #181C32;
		text-transform: uppercase;
		letter-spacing: 0.3px;
		margin-bottom: 8px;
	}
	.cliente-card .info {
		font-size: 12px;
		color: #7E8299;
		line-height: 1.6;
	}
	.section-title {
		font-size: 20px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
	.view-toggle .btn {
		border-radius: 8px;
		font-weight: 600;
		text-transform: uppercase;
		font-size: 12px;
	}
	.table thead th {
		font-size: 11px;
		text-transform: uppercase;
		font-weight: 700;
		color: #7E8299;
		border-top: none;
	}
	.table tbody td {
		vertical-align: middle;
		font-size: 13px;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- CABEÇALHO --}}
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
			<div>
				<h3 class="section-title mb-1">Clientes</h3>
				<small class="text-muted">Total de registros: <strong>{{ count($clientes) }}</strong></small>
			</div>
			<div class="mt-2 mt-md-0">
				<a href="/clientes/new" class="btn btn-success">
					<i class="la la-plus"></i> NOVO CLIENTE
				</a>
			</div>
		</div>

		{{-- FILTRO --}}
		<form method="get" action="/clientes/pesquisa" class="mb-4">
			<div class="row align-items-end">
				<div class="col-md-8 mb-2">
					<label class="font-weight-bold" style="font-size: 12px; text-transform: uppercase;">Pesquisar Cliente</label>
					<input type="text" name="pesquisa" class="form-control" placeholder="Digite o nome do cliente...">
				</div>
				<div class="col-md-4 mb-2">
					<button type="submit" class="btn btn-primary btn-block">
						<i class="la la-search"></i> FILTRAR
					</button>
				</div>
			</div>
		</form>

		{{-- TOGGLE TABELA / GRADE --}}
		<div class="view-toggle mb-4">
			<div class="btn-group">
				<button type="button" class="btn btn-light-primary active" id="btn-tabela" onclick="mostrarTabela()">
					<i class="la la-table"></i> Tabela
				</button>
				<button type="button" class="btn btn-light-primary" id="btn-grade" onclick="mostrarGrade()">
					<i class="la la-th-large"></i> Grade
				</button>
			</div>
		</div>

		{{-- ==================== VISÃO TABELA ==================== --}}
		<div id="view-tabela">
			<div class="table-responsive">
				<table class="table table-hover table-bordered">
					<thead class="thead-light">
						<tr>
							<th>Razão Social</th>
							<th>CPF/CNPJ</th>
							<th>IE/RG</th>
							<th>Cidade</th>
							<th>Telefone</th>
							<th>Email</th>
							<th>Cadastro</th>
							<th>Aniversário</th>
							<th style="width: 180px;">Ações</th>
						</tr>
					</thead>
					<tbody>
						@foreach($clientes as $c)
						<tr>
							<td><strong>{{ $c->razao_social }}</strong></td>
							<td>{{ $c->cpf_cnpj }}</td>
							<td>{{ $c->ie_rg }}</td>
							<td>{{ $c->cidade->nome ?? '--' }} ({{ $c->cidade->uf ?? '' }})</td>
							<td>{{ $c->telefone }}</td>
							<td>{{ $c->email }}</td>
							<td>{{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y') }}</td>
							<td>{{ $c->data_aniversario != "" ? $c->data_aniversario : '--' }}</td>
							<td>
								<a href="/clientes/edit/{{ $c->id }}" class="btn btn-sm btn-primary mb-1">
									<i class="la la-edit"></i> EDITAR
								</a>
								<a href="#!" class="btn btn-sm btn-danger mb-1" onclick="confirmarExclusao({{ $c->id }})">
									<i class="la la-trash"></i> EXCLUIR
								</a>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>

		{{-- ==================== VISÃO GRADE ==================== --}}
		<div id="view-grade" style="display: none;">
			<div class="row">
				@foreach($clientes as $c)
				<div class="col-sm-6 col-md-4 col-xl-3 mb-4">
					<div class="cliente-card">
						<div class="nome">{{ $c->razao_social }}</div>
						<div class="info">
							<strong>CPF/CNPJ:</strong> {{ $c->cpf_cnpj }}<br>
							<strong>IE/RG:</strong> {{ $c->ie_rg }}<br>
							<strong>Cidade:</strong> {{ $c->cidade->nome ?? '--' }} ({{ $c->cidade->uf ?? '' }})<br>
							<strong>Telefone:</strong> {{ $c->telefone }}<br>
							<strong>Email:</strong> {{ $c->email }}<br>
							<strong>Cadastro:</strong> {{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y') }}<br>
							<strong>Aniversário:</strong> {{ $c->data_aniversario != "" ? $c->data_aniversario : '--' }}
						</div>
						<div class="mt-3 d-flex flex-wrap">
							<a href="/clientes/edit/{{ $c->id }}" class="btn btn-sm btn-primary m-1">
								<i class="la la-edit"></i> EDITAR
							</a>
							<a href="#!" class="btn btn-sm btn-danger m-1" onclick="confirmarExclusao({{ $c->id }})">
								<i class="la la-trash"></i> EXCLUIR
							</a>
						</div>
					</div>
				</div>
				@endforeach
			</div>
		</div>

		{{-- PAGINAÇÃO --}}
		@if(isset($links))
		<div class="mt-4">
			{{ $clientes->links() }}
		</div>
		@endif

	</div>
</div>

<script>
	function confirmarExclusao(id) {
		swal({
			title: "Atenção!",
			text: "Deseja realmente excluir este cliente?",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Sim, excluir!",
			cancelButtonText: "Cancelar"
		}).then(function(result) {
			if (result.value || result === true) {
				location.href = "/clientes/delete/" + id;
			}
		});
	}

	function mostrarTabela() {
		document.getElementById('view-tabela').style.display = 'block';
		document.getElementById('view-grade').style.display = 'none';
		document.getElementById('btn-tabela').classList.add('active');
		document.getElementById('btn-grade').classList.remove('active');
	}

	function mostrarGrade() {
		document.getElementById('view-tabela').style.display = 'none';
		document.getElementById('view-grade').style.display = 'block';
		document.getElementById('btn-grade').classList.add('active');
		document.getElementById('btn-tabela').classList.remove('active');
	}
</script>

@endsection