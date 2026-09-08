@extends('default.layout')
@section('content')
<style>
.fcr-page{max-width:820px;margin:0 auto;padding:8px 10px 28px}
.fcr-head{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:14px}
.fcr-head h3{margin:0;font-size:22px;font-weight:800}
.fcr-table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden}
.fcr-table th,.fcr-table td{padding:10px 12px;border-bottom:1px solid #F1F3F8;text-align:right}
.fcr-table th:first-child,.fcr-table td:first-child{text-align:left}
.fcr-table th{background:#F8F9FC;font-size:11px;text-transform:uppercase;color:#7E8299}
.falta{color:#F64E60;font-weight:800}
.sobra{color:#0BB783;font-weight:800}
.ok{color:#3699FF;font-weight:800}
.fcr-tot{margin-top:14px;background:#fff;border:1px solid #E8ECF3;border-radius:12px;padding:14px}
</style>
<input type="hidden" id="qz_printer_name" value="{{ isset($cfgCaixa) ? ($cfgCaixa->impressora_nome ?? '') : '' }}">
<input type="hidden" id="qz_paper_mm" value="{{ isset($cfgCaixa) ? ($cfgCaixa->impressora_modelo ?? 80) : 80 }}">
<input type="hidden" id="conf_id" value="{{ $conf->id }}">

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="fcr-page">
		<div class="fcr-head">
			<h3>Relatório de fechamento #{{ $conf->id }}</h3>
			<div>
				<button class="btn btn-primary" type="button" onclick="imprimirFechamentoQz()"><i class="la la-print"></i> Imprimir</button>
				<a class="btn btn-light" href="/frenteCaixa">PDV</a>
			</div>
		</div>
		<p id="qz-status" style="color:#7E8299;font-weight:700">Enviando para a impressora...</p>
		<p style="color:#7E8299;font-weight:600">{{ \Carbon\Carbon::parse($conf->created_at)->format('d/m/Y H:i') }}
			@if($conf->fundo_caixa>0)
			· Fundo R$ {{ number_format($conf->fundo_caixa, 2, ',', '.') }}
			@endif
		</p>
		<table class="fcr-table">
			<thead>
				<tr><th>Forma</th><th>Sistema</th><th>Informado</th><th>Diferença</th></tr>
			</thead>
			<tbody>
				@foreach($itens as $it)
				@php $d = (float)$it['diferenca']; @endphp
				<tr>
					<td><strong>{{ $it['nome'] }}</strong>@if(!empty($it['eh_dinheiro'])) <small>(caixa)</small>@endif</td>
					<td>R$ {{ number_format($it['sistema'], 2, ',', '.') }}</td>
					<td>R$ {{ number_format($it['informado'], 2, ',', '.') }}</td>
					<td class="{{ $d<0 ? 'falta' : ($d>0 ? 'sobra' : 'ok') }}">
						@if($d<0) Falta R$ {{ number_format(abs($d), 2, ',', '.') }}
						@elseif($d>0) Sobra R$ {{ number_format($d, 2, ',', '.') }}
						@else Conferido
						@endif
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		<div class="fcr-tot">
			<div>Total sistema: <strong>R$ {{ number_format($conf->valor_sistema, 2, ',', '.') }}</strong></div>
			<div>Total informado: <strong>R$ {{ number_format($conf->valor_informado, 2, ',', '.') }}</strong></div>
			<div>
				@if($conf->diferenca < 0)
				<span class="falta">Falta geral R$ {{ number_format(abs($conf->diferenca), 2, ',', '.') }}</span>
				@elseif($conf->diferenca > 0)
				<span class="sobra">Sobra geral R$ {{ number_format($conf->diferenca, 2, ',', '.') }}</span>
				@else
				<span class="ok">Caixa conferido sem diferença</span>
				@endif
			</div>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
function setSt(m){ var e=document.getElementById('qz-status'); if(e) e.textContent=m; }
function waitQz(maxMs){
	maxMs=maxMs||6000; var t0=Date.now();
	return new Promise(function(resolve,reject){
		(function tick(){
			if(typeof qz!=='undefined' && typeof QzPdv!=='undefined' && typeof QzPdv.printPdfUrl==='function') return resolve(true);
			if(Date.now()-t0>maxMs) return reject(new Error('QZ Tray nao carregado'));
			setTimeout(tick,150);
		})();
	});
}
function imprimirFechamentoQz(){
	var id=(document.getElementById('conf_id')||{}).value||'';
	var nome=(document.getElementById('qz_printer_name')||{}).value||'';
	var papel=parseInt((document.getElementById('qz_paper_mm')||{}).value||80,10)||80;
	if(!id){ setSt('Fechamento invalido'); return; }
	if(!nome){ setSt('Configure a impressora em /frenteCaixa/config'); alert('Configure o nome da impressora em /frenteCaixa/config'); return; }
	var url=window.location.origin+'/frenteCaixa/fechamentoConferenciaPrint/'+id+'?raw=1';
	setSt('Imprimindo no QZ Tray...');
	waitQz(7000)
		.then(function(){ return QzPdv.printPdfUrl(nome,url,papel); })
		.then(function(){ setSt('Relatorio enviado para a impressora.'); })
		.catch(function(err){
			var msg=(err&&err.message)?err.message:String(err);
			setSt('Falha QZ: '+msg);
			alert('Falha ao imprimir: '+msg);
		});
}
document.addEventListener('DOMContentLoaded', function(){ setTimeout(imprimirFechamentoQz, 300); });
</script>
@endsection
