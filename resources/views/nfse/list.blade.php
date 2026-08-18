@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
	<div class="card-header">
		<div class="card-title"><h3 class="card-label">NFS-e emitidas (padrão nacional)</h3></div>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>Nº</th>
						<th>Série</th>
						<th>OS</th>
						<th>Cliente</th>
						<th>Valor</th>
						<th>ISS</th>
						<th>Status</th>
						<th>Emissão</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					@forelse($nfses as $n)
					<tr>
						<td>{{ $n->numero }}</td>
						<td>{{ $n->serie }}</td>
						<td>#{{ $n->ordem_servico_id }}</td>
						<td>{{ optional($n->cliente)->razao_social }}</td>
						<td>R$ {{ number_format($n->valor_liquido, 2, ',', '.') }}</td>
						<td>R$ {{ number_format($n->valor_iss, 2, ',', '.') }}</td>
						<td>{{ $n->statusLabel() }}</td>
						<td>{{ $n->data_emissao }}</td>
						<td>
							<a href="/nfse/ver/{{ $n->id }}" class="btn btn-sm btn-info">Ver</a>
							<a href="/nfse/xml/{{ $n->id }}" class="btn btn-sm btn-secondary">XML</a>
						</td>
					</tr>
					@empty
					<tr><td colspan="9">Nenhuma NFS-e emitida ainda.</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection
