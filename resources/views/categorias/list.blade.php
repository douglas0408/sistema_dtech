@extends('default.layout')
@section('content')

<style>
	.categoria-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		padding: 20px;
		height: 100%;
		transition: all 0.2s ease;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
	}
	.categoria-card:hover {
		border-color: #3699FF;
		box-shadow: 0 6px 16px rgba(54,153,255,0.12);
		transform: translateY(-2px);
	}
	.categoria-card .nome {
		font-size: 16px;
		font-weight: 700;
		color: #181C32;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		margin-bottom: 15px;
	}
	.categoria-card .acoes {
		display: flex;
		gap: 8px;
	}
	.section-title {
		font-size: 20px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- CABEÇALHO --}}
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-5">
			<div>
				<h3 class="section-title mb-1">Categorias</h3>
				<small class="text-muted">Total: <strong>{{ count($categorias) }}</strong></small>
			</div>
			<div class="mt-2 mt-md-0">
				<a href="/categorias/new" class="btn btn-success">
					<i class="la la-plus"></i> NOVA CATEGORIA
				</a>
			</div>
		</div>

		{{-- LISTA EM CARDS --}}
		<div class="row">
			@forelse($categorias as $c)
			<div class="col-sm-6 col-md-4 col-xl-3 mb-4">
				<div class="categoria-card">
					<div class="nome">{{ $c->nome }}</div>

					<div class="acoes">
						<a href="/categorias/edit/{{ $c->id }}" class="btn btn-sm btn-primary">
							<i class="la la-edit"></i> EDITAR
						</a>

						<a href="#!" class="btn btn-sm btn-danger" onclick="confirmarExclusao({{ $c->id }})">
							<i class="la la-trash"></i> EXCLUIR
						</a>
					</div>
				</div>
			</div>
			@empty
			<div class="col-12">
				<div class="alert alert-light text-center">
					Nenhuma categoria cadastrada.
				</div>
			</div>
			@endforelse
		</div>

	</div>
</div>

<script>
	function confirmarExclusao(id) {
		swal({
			title: "Atenção!",
			text: "Deseja realmente excluir esta categoria?",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Sim, excluir!",
			cancelButtonText: "Cancelar"
		}).then(function(result) {
			if (result.value || result === true) {
				location.href = "/categorias/delete/" + id;
			}
		});
	}
</script>

@endsection