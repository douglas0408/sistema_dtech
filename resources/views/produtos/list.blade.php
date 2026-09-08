@extends('default.layout')
@section('content')

<style>
	.produto-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		transition: all 0.2s ease;
	}
	.produto-card:hover {
		border-color: #3699FF;
		box-shadow: 0 6px 16px rgba(54,153,255,0.15);
		transform: translateY(-2px);
	}
	.produto-card img {
		width: 70px;
		height: 70px;
		object-fit: cover;
		border-radius: 10px;
	}
	.produto-card .nome {
		font-size: 13px;
		font-weight: 600;
		color: #181C32;
		line-height: 1.3;
		min-height: 34px;
		margin: 8px 0 4px;
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
	}
	.produto-card .preco {
		font-size: 14px;
		font-weight: 700;
		color: #1BC5BD;
	}
	.produto-card .info {
		font-size: 11px;
		color: #7E8299;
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
	.inativo-row {
		background: #FFEBEE !important;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- CABEÇALHO --}}
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
			<div>
				<h3 class="font-weight-bold mb-1" style="font-size: 20px; text-transform: uppercase;">Produtos</h3>
				<small class="text-muted">Total de registros: <strong>{{ count($produtos) }}</strong></small>
			</div>
			<div class="mt-2 mt-md-0">
				<a href="/produtos/new" class="btn btn-success btn-sm mr-2">
					<i class="la la-plus"></i> Novo Produto
				</a>
				<a href="/divisaoGrade" class="btn btn-info btn-sm">
					<i class="la la-th"></i> Divisão de Grade
				</a>
			</div>
		</div>

		{{-- FILTRO --}}
		<form method="get" action="/produtos/filtroCategoria" class="mb-4">
			<div class="row align-items-end">
				<div class="col-md-5 mb-2">
					<label class="font-weight-bold" style="font-size: 12px;">Pesquisar Produto</label>
					<input type="text" name="pesquisa" class="form-control" 
						value="{{ isset($pesquisa) ? $pesquisa : '' }}" 
						placeholder="Digite o nome do produto...">
				</div>
				<div class="col-md-4 mb-2">
					<label class="font-weight-bold" style="font-size: 12px;">Categoria</label>
					<select class="form-control select2" id="kt_select2_1" name="categoria">
						<option value="-">Todas</option>
						@foreach($categorias as $c)
						<option value="{{ $c->id }}" 
							@if(isset($categoria) && $c->nome == $categoria) selected @endif>
							{{ $c->nome }}
						</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-3 mb-2">
					<button type="submit" class="btn btn-primary btn-block">
						<i class="la la-search"></i> Filtrar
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
							<th>Nome</th>
							<th>Categoria</th>
							<th>Valor Venda</th>
							<th>Valor Compra</th>
							<th>Un. Compra</th>
							<th>Un. Venda</th>
							<th>Quantidade</th>
							<th>Grade</th>
							<th style="width: 220px;">Ações</th>
						</tr>
					</thead>
					<tbody>
						@foreach($produtos as $p)
						<tr class="@if($p->inativo) inativo-row @endif">
							<td>
								<strong>{{ $p->nome }}</strong>
								@if($p->inativo)
									<br><span class="badge badge-danger">Inativo</span>
								@endif
							</td>
							<td>{{ $p->categoria->nome ?? '--' }}</td>
							<td>
								@if($p->grade)
									{{ $p->valoresGrade() }}
								@else
									R$ {{ number_format($p->valor_venda, 2, ',', '.') }}
								@endif
							</td>
							<td>R$ {{ number_format($p->valor_compra, 2, ',', '.') }}</td>
							<td>{{ $p->unidade_compra }}</td>
							<td>{{ $p->unidade_venda }}</td>
							<td>
								@php
									$qtdEst = method_exists($p, 'estoqueAtual') ? $p->estoqueAtual() : ($p->estoque_atual ?? 0);
									$un = strtoupper($p->unidade_venda ?? '');
								@endphp
								@if(in_array($un, ['UN', 'UNID']))
									{{ number_format((float)$qtdEst, 0, ',', '.') }}
								@else
									{{ number_format((float)$qtdEst, 3, ',', '.') }}
								@endif
							</td>
							<td>
								@if($p->grade)
									<span class="badge badge-success">Sim</span>
								@else
									<span class="badge badge-secondary">Não</span>
								@endif
							</td>
							<td>
								<a href="/produtos/edit/{{ $p->id }}" class="btn btn-sm btn-primary mb-1" title="Editar">
									<i class="la la-edit"></i> Editar
								</a>

								<a href="#!" class="btn btn-sm btn-danger mb-1" title="Excluir"
									onclick="confirmarExclusao({{ $p->id }})">
									<i class="la la-trash"></i> Excluir
								</a>

								@if($p->grade)
								<a href="/produtos/grade/{{ $p->id }}" class="btn btn-sm btn-info mb-1" title="Grade">
									<i class="la la-th"></i> Grade
								</a>
								@endif

								@if($p->composto)
								<a href="/produtos/receita/{{ $p->id }}" class="btn btn-sm btn-warning mb-1" title="Receita">
									<i class="la la-list"></i> Receita
								</a>
								@endif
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
				@foreach($produtos as $p)
				<div class="col-6 col-sm-4 col-md-3 col-xl-2 mb-3">
					<div class="produto-card p-3 text-center h-100 @if($p->inativo) inativo-row @endif">
						
						@if($p->imagem)
							<img src="/imgs_produtos/{{ $p->imagem }}" alt="{{ $p->nome }}">
						@else
							<img src="/imgs/no_image.png" alt="Sem imagem">
						@endif

						<div class="nome">{{ $p->nome }}</div>

						<div class="preco mb-1">
							@if($p->grade)
								{{ $p->valoresGrade() }}
							@else
								R$ {{ number_format($p->valor_venda, 2, ',', '.') }}
							@endif
						</div>

						<div class="info mb-2">
							{{ $p->categoria->nome ?? '--' }}<br>
							Quantidade:
							@php $qtdEst = method_exists($p, 'estoqueAtual') ? $p->estoqueAtual() : ($p->estoque_atual ?? 0); @endphp
							{{ number_format((float)$qtdEst, (in_array(strtoupper($p->unidade_venda ?? ''), ['UN','UNID']) ? 0 : 3), ',', '.') }}
						</div>

						<div class="d-flex justify-content-center flex-wrap">
							<a href="/produtos/edit/{{ $p->id }}" class="btn btn-sm btn-primary m-1" title="Editar">
								<i class="la la-edit"></i> Editar
							</a>

							<a href="#!" class="btn btn-sm btn-danger m-1" title="Excluir"
								onclick="confirmarExclusao({{ $p->id }})">
								<i class="la la-trash"></i> Excluir
							</a>

							@if($p->grade)
							<a href="/produtos/grade/{{ $p->id }}" class="btn btn-sm btn-info m-1" title="Grade">
								<i class="la la-th"></i>
							</a>
							@endif
						</div>
					</div>
				</div>
				@endforeach
			</div>
		</div>

		{{-- PAGINAÇÃO --}}
		@if(isset($links))
		<div class="mt-4">
			{{ $produtos->links() }}
		</div>
		@endif

	</div>
</div>

<script>
	function confirmarExclusao(id) {
		swal({
			title: "Atenção!",
			text: "Deseja realmente excluir este produto?",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Sim, excluir!",
			cancelButtonText: "Cancelar"
		}).then(function(result) {
			if (result.value || result === true) {
				location.href = "/produtos/delete/" + id;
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