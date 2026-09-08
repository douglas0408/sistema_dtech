@extends('default.layout')
@section('content')
<style>
.fc-wrap{padding:4px 0 24px;}
.fc-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:16px;}
.fc-head h3{margin:0;font-size:18px;font-weight:900;color:#1B1D29;}
.fc-head .sub{margin:2px 0 0;font-size:13px;font-weight:700;color:#7E8299;}
.fc-actions{display:flex;flex-wrap:wrap;gap:8px;}
.fc-actions .btn{border-radius:10px;font-weight:800;font-size:12px;padding:10px 14px;}
.fc-meta{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px;}
@media(max-width:900px){.fc-meta{grid-template-columns:1fr;}}
.fc-meta .cardx{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;padding:14px 16px;box-shadow:0 4px 14px rgba(27,29,41,.04);}
.fc-meta .cardx span{display:block;font-size:11px;font-weight:800;color:#7E8299;text-transform:uppercase;}
.fc-meta .cardx strong{display:block;margin-top:4px;font-size:15px;font-weight:900;color:#1B1D29;}
.fc-meta .cardx.total strong{color:#0BB783;font-size:18px;}
.fc-pag{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin-bottom:16px;}
.fc-pag .item{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;padding:14px;box-shadow:0 4px 14px rgba(27,29,41,.04);}
.fc-pag .item .nome{font-size:12px;font-weight:800;color:#7E8299;text-transform:uppercase;}
.fc-pag .item .val{font-size:18px;font-weight:900;color:#0BB783;margin-top:4px;}
.fc-section{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(27,29,41,.04);}
.fc-section .ttl{padding:12px 16px;border-bottom:1px solid #E4E8F0;font-weight:900;font-size:13px;color:#1B1D29;background:#F8F9FC;}
.fc-table{width:100%;border-collapse:collapse;}
.fc-table th{font-size:11px;text-transform:uppercase;color:#7E8299;padding:10px 12px;text-align:left;border-bottom:1px solid #E4E8F0;font-weight:800;}
.fc-table td{padding:11px 12px;border-bottom:1px solid #F1F3F8;font-size:13px;color:#1B1D29;}
.fc-table tr:hover td{background:#F8FBFF;}
.fc-empty{text-align:center;padding:28px;color:#7E8299;font-weight:700;}
.fc-badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:11px;font-weight:800;background:#E1F0FF;color:#3699FF;}
</style>

<input type="hidden" id="qz_printer_name" value="{{ isset($cfgCaixa) ? ($cfgCaixa->impressora_nome ?? '') : '' }}">
<input type="hidden" id="qz_paper_mm" value="{{ isset($cfgCaixa) ? ($cfgCaixa->impressora_modelo ?? 80) : 80 }}">
<input type="hidden" id="fechamento_id" value="{{ $aberturaId ?? ($abertura->id ?? 0) }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="card card-custom gutter-b">
	<div class="card-body fc-wrap">
		<div class="fc-head">
			<div>
				<h3><i class="la la-calculator text-primary"></i> Fechamento de caixa</h3>
				<p class="sub">Relatório de totalização do período</p>
			</div>
			<div class="fc-actions">
				<a href="/frenteCaixa/fechamentos" class="btn btn-light-dark">
					<i class="la la-arrow-left"></i> Voltar
				</a>
				<button type="button" class="btn btn-primary" onclick="imprimirFechamento('totais')">
					<i class="la la-print"></i> Imprimir totais
				</button>
				<button type="button" class="btn btn-success" onclick="imprimirFechamento('completo')">
					<i class="la la-print"></i> Imprimir completo
				</button>
			</div>
		</div>

		@php
			$totalGeral = $totalGeral ?? 0;
			if(!isset($totalGeral) || $totalGeral == 0){
				foreach($vendas as $__v){ $totalGeral += (float)$__v->valor_total; }
			}
		@endphp

		<div class="fc-meta">
			<div class="cardx">
				<span>Abertura</span>
				<strong>{{ $abertura ? \Carbon\Carbon::parse($abertura->created_at)->format('d/m/Y H:i:s') : '—' }}</strong>
			</div>
			<div class="cardx">
				<span>Fechamento</span>
				<strong>{{ $abertura ? \Carbon\Carbon::parse($abertura->updated_at)->format('d/m/Y H:i:s') : '—' }}</strong>
			</div>
			<div class="cardx total">
				<span>Total geral · {{ count($vendas) }} venda(s)</span>
				<strong>R$ {{ number_format($totalGeral, 2, ',', '.') }}</strong>
			</div>
		</div>

		<h4 style="font-size:13px;font-weight:900;color:#1B1D29;margin:0 0 10px;">Totais por forma de pagamento</h4>
		<div class="fc-pag">
			@php $temPag = false; @endphp
			@foreach($somaTiposPagamento as $key => $tp)
				@if($tp > 0)
					@php $temPag = true; @endphp
					<div class="item">
						<div class="nome">{{ \App\Models\VendaCaixa::getTipoPagamento($key) }}</div>
						<div class="val">R$ {{ number_format($tp, 2, ',', '.') }}</div>
					</div>
				@endif
			@endforeach
			@if(!$temPag)
				<div class="item"><div class="nome">Sem valores</div><div class="val">R$ 0,00</div></div>
			@endif
		</div>

		<div class="fc-section">
			<div class="ttl">Vendas do período</div>
			<div style="overflow-x:auto;">
				<table class="fc-table">
					<thead>
						<tr>
							<th>#</th>
							<th>Cliente</th>
							<th>Data</th>
							<th>Pagamento</th>
							<th>Estado</th>
							<th>Valor</th>
						</tr>
					</thead>
					<tbody>
						@forelse($vendas as $v)
						@php
							$cli = 'Consumidor';
							try { $cli = $v->cliente->razao_social ?? ($v->nome ?? 'Consumidor'); } catch(\Throwable $e) {}
							$pagLabel = '—';
							try {
								if(($v->tipo_pagamento ?? '') == '99'){
									$pagLabel = $v->multiplo();
								} else {
									$pagLabel = \App\Models\VendaCaixa::getTipoPagamento($v->tipo_pagamento ?? '');
								}
							} catch(\Throwable $e) {
								$pagLabel = $v->forma_pagamento ?? '—';
							}
						@endphp
						<tr>
							<td><strong>{{ $v->id }}</strong></td>
							<td>{{ $cli }}</td>
							<td>{{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y H:i') }}</td>
							<td><span class="fc-badge">{{ $pagLabel }}</span></td>
							<td>{{ $v->estado }}</td>
							<td style="font-weight:900;color:#0BB783;white-space:nowrap;">R$ {{ number_format($v->valor_total, 2, ',', '.') }}</td>
						</tr>
						@empty
						<tr><td colspan="6" class="fc-empty">Nenhuma venda neste fechamento.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
function waitQzReady(maxMs){
	maxMs = maxMs || 5000;
	return new Promise(function(resolve, reject){
		var t0 = Date.now();
		(function tick(){
			if(typeof qz !== 'undefined' && typeof QzPdv !== 'undefined' && typeof QzPdv.printPdfUrl === 'function'){
				return resolve(true);
			}
			if(Date.now() - t0 > maxMs){
				return reject(new Error('QZ Tray nao carregado (qz-tray.js / qz-pdv.js).'));
			}
			setTimeout(tick, 150);
		})();
	});
}

function imprimirFechamento(modo){
	modo = modo || 'totais';
	var id = (document.getElementById('fechamento_id') || {}).value || '';
	var nome = (document.getElementById('qz_printer_name') || {}).value || '';
	var papel = parseInt((document.getElementById('qz_paper_mm') || {}).value || 80, 10) || 80;
	if(!id){ alert('Fechamento invalido.'); return; }
	if(!nome){
		alert('Configure o nome da impressora em /frenteCaixa/config');
		return;
	}
	var url = window.location.origin + '/frenteCaixa/fechamentoPrint/' + id + '?modo=' + encodeURIComponent(modo) + '&raw=1';
	waitQzReady(5000)
		.then(function(){ return QzPdv.printPdfUrl(nome, url, papel); })
		.then(function(){
			if(typeof toastr !== 'undefined') toastr.success('Relatorio enviado a impressora.');
		})
		.catch(function(err){
			var msg = (err && err.message) ? err.message : String(err);
			try {
				if(typeof QzPdv !== 'undefined' && QzPdv.getLastError && QzPdv.getLastError()){
					msg = QzPdv.getLastError();
				}
			} catch(e) {}
			alert('Falha ao imprimir: ' + msg);
		});
}
</script>
@endsection
