@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Contas a Pagar</h3>
			<span class="subtitle">Total: {{ count($contas) }} registro(s)</span>
		</div>
		<a href="/contasPagar/new" class="btn btn-success"><i class="la la-plus"></i> Nova Conta</a>
	</div>

	<div class="card card-custom">
		<div class="card-body" style="padding:0 !important;">
			<div class="table-responsive">
				<table class="table table-hover mb-0">
					<thead>
						<tr>
							<th>#</th>
							<th>Categoria</th>
							<th>Valor</th>
							<th>Pago</th>
							<th>Vencimento</th>
							<th>Status</th>
							<th style="width:150px;">Ações</th>
						</tr>
					</thead>
					<tbody>
						@forelse($contas as $c)
						<tr>
							<td>{{ $c->id }}</td>
							<td>{{ $c->categoria->nome ?? '-' }}</td>
							<td>R$ {{ number_format($c->valor_integral ?? 0, 2, ',', '.') }}</td>
							<td>R$ {{ number_format($c->valor_pago ?? 0, 2, ',', '.') }}</td>
							<td>{{ isset($c->data_vencimento) ? \Carbon\Carbon::parse($c->data_vencimento)->format('d/m/Y') : '-' }}</td>
							<td>
								@if(!empty($c->status))
								<span class="label label-light-success">Pago</span>
								@else
								<span class="label label-light-danger">Pendente</span>
								@endif
							</td>
							<td>
								@if(empty($c->status))
								<a href="/contasPagar/pagar/{{ $c->id }}" class="btn btn-sm btn-success" title="Pagar"><i class="la la-check"></i></a>
								@endif
								<a href="/contasPagar/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i></a>
								<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover?", "warning").then((sim)=>{if(sim){location.href="/contasPagar/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
							</td>
						</tr>
						@empty
						<tr><td colspan="7" class="text-center text-muted py-4">Nenhuma conta encontrada.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
	@if(method_exists($contas, 'links'))
	<div class="mt-3">{{ $contas->links() }}</div>
	@endif

</div>
</div>
@endsection
