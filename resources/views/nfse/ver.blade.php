@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
	<div class="card-header">
		<div class="card-title">
			<h3 class="card-label">NFS-e #{{ $nfse->numero }} / Série {{ $nfse->serie }}</h3>
		</div>
		<div class="card-toolbar">
			<a href="/nfse/xml/{{ $nfse->id }}" class="btn btn-sm btn-primary">Baixar XML</a>
			<a href="/ordemServico/servicosordem/{{ $nfse->ordem_servico_id }}" class="btn btn-sm btn-light">Ver OS</a>
			<a href="/nfse" class="btn btn-sm btn-secondary">Lista</a>
		</div>
	</div>
	<div class="card-body">
		<div class="row">
			<div class="col-md-6">
				<p><strong>Status:</strong> {{ $nfse->statusLabel() }}</p>
				<p><strong>Protocolo:</strong> {{ $nfse->protocolo ?: '—' }}</p>
				<p><strong>Cód. verificação:</strong> {{ $nfse->codigo_verificacao }}</p>
				<p><strong>Emissão:</strong> {{ $nfse->data_emissao }}</p>
				<p><strong>Ambiente:</strong> {{ (int)$nfse->ambiente === 1 ? 'Produção' : 'Homologação' }}</p>
			</div>
			<div class="col-md-6">
				<p><strong>Valor serviços:</strong> R$ {{ number_format($nfse->valor_servicos, 2, ',', '.') }}</p>
				<p><strong>Base cálculo:</strong> R$ {{ number_format($nfse->base_calculo, 2, ',', '.') }}</p>
				<p><strong>Alíquota ISS:</strong> {{ number_format($nfse->aliquota_iss, 2, ',', '.') }}%</p>
				<p><strong>Valor ISS:</strong> R$ {{ number_format($nfse->valor_iss, 2, ',', '.') }}</p>
				<p><strong>Líquido:</strong> R$ {{ number_format($nfse->valor_liquido, 2, ',', '.') }}</p>
			</div>
		</div>
		@if($nfse->mensagem)
			<div class="alert alert-info">{{ $nfse->mensagem }}</div>
		@endif
		<label class="font-weight-bold">Discriminação</label>
		<pre class="bg-light p-3" style="white-space:pre-wrap">{{ $nfse->discriminacao }}</pre>
	</div>
</div>
@endsection
