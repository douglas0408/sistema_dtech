@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
	<div class="card-header">
		<div class="card-title">
			<h3 class="card-label">Emitir NFS-e (padrão nacional) — OS #{{ $ordem->id }}</h3>
		</div>
		<div class="card-toolbar">
			<a href="/ordemServico/servicosordem/{{ $ordem->id }}" class="btn btn-sm btn-light">Voltar à OS</a>
		</div>
	</div>
	<div class="card-body">
		@if(count($erros))
			<div class="alert alert-danger">
				<strong>Não é possível emitir ainda:</strong>
				<ul class="mb-0">
					@foreach($erros as $e)
						<li>{{ $e }}</li>
					@endforeach
				</ul>
			</div>
			<p class="text-muted">Ajuste os cadastros em <a href="/servicos">/servicos</a> e <a href="/configNF">/configNF</a>.</p>
		@else
			<div class="row mb-4">
				<div class="col-md-6">
					<h5>Tomador (cliente)</h5>
					<p class="mb-1"><strong>{{ $ordem->cliente->razao_social ?? '' }}</strong></p>
					<p class="mb-1">Doc: {{ $ordem->cliente->cpf_cnpj ?? '' }}</p>
					<p class="mb-1">{{ $ordem->cliente->rua ?? '' }}, {{ $ordem->cliente->numero ?? '' }}</p>
				</div>
				<div class="col-md-6">
					<h5>Prestador</h5>
					<p class="mb-1"><strong>{{ $config->razao_social ?? '' }}</strong></p>
					<p class="mb-1">CNPJ: {{ $config->cnpj ?? '' }} | IM: {{ $config->inscricao_municipal ?? '' }}</p>
					<p class="mb-1">Município IBGE: {{ $config->codMun ?? '' }} — {{ $config->municipio ?? '' }}/{{ $config->UF ?? '' }}</p>
					<p class="mb-1">Série NFS-e: {{ $config->numero_serie_nfse ?? '1' }} | Próximo nº: {{ ((int)($config->ultimo_numero_nfse ?? 0))+1 }}</p>
					<p class="mb-1">Ambiente: {{ ((int)($config->nfse_ambiente ?? 2)) === 1 ? 'Produção' : 'Homologação' }}</p>
				</div>
			</div>

			@if($preview)
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>Serviço</th>
							<th>LC 116</th>
							<th>Qtd</th>
							<th>Valor</th>
							<th>Alíq. ISS</th>
							<th>ISS</th>
						</tr>
					</thead>
					<tbody>
						@foreach($preview['dps']['serv']['itens'] as $it)
						<tr>
							<td>{{ $it['discriminacao'] }}</td>
							<td>{{ $it['codigo_lc116'] }}</td>
							<td>{{ number_format($it['quantidade'], 2, ',', '.') }}</td>
							<td>R$ {{ number_format($it['valor'], 2, ',', '.') }}</td>
							<td>{{ number_format($it['aliquota_iss'], 2, ',', '.') }}%</td>
							<td>R$ {{ number_format($it['valor_iss'], 2, ',', '.') }}</td>
						</tr>
						@endforeach
					</tbody>
					<tfoot>
						<tr>
							<th colspan="3">Totais</th>
							<th>R$ {{ number_format($preview['totais']['valor_servicos'], 2, ',', '.') }}</th>
							<th>{{ number_format($preview['totais']['aliquota_iss'], 2, ',', '.') }}%</th>
							<th>R$ {{ number_format($preview['totais']['valor_iss'], 2, ',', '.') }}</th>
						</tr>
						<tr>
							<th colspan="5">Valor líquido</th>
							<th>R$ {{ number_format($preview['totais']['valor_liquido'], 2, ',', '.') }}</th>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="mb-3">
				<label class="font-weight-bold">Discriminação</label>
				<pre class="bg-light p-3" style="white-space:pre-wrap">{{ $preview['totais']['discriminacao'] }}</pre>
			</div>
			<form method="post" action="/nfse/emitir/{{ $ordem->id }}">
				@csrf
				<button type="submit" class="btn btn-success btn-lg">
					Confirmar e gerar NFS-e
				</button>
				<a href="/ordemServico/servicosordem/{{ $ordem->id }}" class="btn btn-secondary btn-lg">Cancelar</a>
			</form>
			@endif
		@endif
	</div>
</div>
@endsection
