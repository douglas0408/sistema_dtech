@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Tamanhos de Pizza</h3>
			<span class="subtitle">Total: {{ count($tamanhos) }} registro(s)</span>
		</div>
		<a href="/tamanhosPizza/new" class="btn btn-success">
			<i class="la la-plus"></i> Novo Tamanho
		</a>
	</div>

	<div class="card card-custom">
		<div class="card-body" style="padding:0 !important;">
			<div class="table-responsive">
				<table class="table table-hover mb-0">
					<thead>
						<tr>
							<th style="width:80px;">#</th>
							<th>Nome</th>
							<th>Pedaços</th>
							<th>Máx. sabores</th>
							<th style="width:220px;">Ações</th>
						</tr>
					</thead>
					<tbody>
						@forelse($tamanhos as $t)
						<tr>
							<td>{{ $t->id }}</td>
							<td><strong>{{ $t->nome }}</strong></td>
							<td>{{ $t->pedacos }}</td>
							<td>{{ $t->maximo_sabores }}</td>
							<td>
								<a class="btn btn-sm btn-info" href="/tamanhosPizza/bordas/{{ $t->id }}"><i class="la la-circle"></i> Bordas</a>
								<a class="btn btn-sm btn-primary" href="/tamanhosPizza/edit/{{ $t->id }}"><i class="la la-edit"></i></a>
								<a class="btn btn-sm btn-danger" href="#!" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/tamanhosPizza/delete/{{ $t->id }}"}})'><i class="la la-trash"></i></a>
							</td>
						</tr>
						@empty
						<tr><td colspan="5" class="text-center text-muted py-4">Nenhum tamanho cadastrado.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>

</div>
</div>
@endsection
