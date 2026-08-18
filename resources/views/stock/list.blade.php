@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Estoque</h3>
			<span class="subtitle">Total: {{ count($estoque) }} item(ns)</span>
		</div>
		<div>
			<a href="/estoque/apontamento" class="btn btn-primary mr-2"><i class="la la-exchange"></i> Apontamento</a>
			<a href="/estoque/apontamentoManual" class="btn btn-info"><i class="la la-edit"></i> Manual</a>
		</div>
	</div>

	<div class="card card-custom">
		<div class="card-body" style="padding:0 !important;">
			<div class="table-responsive">
				<table class="table table-hover mb-0">
					<thead>
						<tr>
							<th>Produto</th>
							<th>Quantidade</th>
							<th>Valor compra</th>
							<th style="width:120px;">Ações</th>
						</tr>
					</thead>
					<tbody>
						@forelse($estoque as $e)
						<tr>
							<td><strong>{{ $e->produto->nome ?? '-' }}</strong></td>
							<td>{{ $e->quantidade }}</td>
							<td>R$ {{ number_format($e->valor_compra ?? $e->valorCompra ?? 0, 2, ',', '.') }}</td>
							<td>
								@if(isset($e->links) || true)
								<a class="btn btn-sm btn-primary" href="/estoque/apontamento"><i class="la la-plus"></i></a>
								@endif
							</td>
						</tr>
						@empty
						<tr><td colspan="4" class="text-center text-muted py-4">Nenhum item em estoque.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>

</div>
</div>
@endsection
