@extends('default.layout')
@section('content')
<style>
.vl-page{padding:4px 0 20px;}
.vl-head{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;margin-bottom:14px;}
.vl-head h3{margin:0;font-size:18px;font-weight:800;color:#1B1D29;}
.vl-info{font-size:13px;font-weight:700;color:#F64E60;margin:0;}
.vl-actions{display:flex;flex-wrap:wrap;gap:8px;}
.vl-actions .btn{border-radius:10px;font-weight:800;font-size:12px;padding:9px 12px;}
.vl-filter{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;padding:14px;margin-bottom:14px;box-shadow:0 4px 14px rgba(27,29,41,.04);}
.vl-filter .form-control{min-height:42px;border-radius:10px;}
.vl-table-wrap{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(27,29,41,.04);}
.vl-table{width:100%;border-collapse:collapse;}
.vl-table th{background:#F8F9FC;font-size:11px;text-transform:uppercase;color:#7E8299;padding:12px 10px;text-align:left;border-bottom:1px solid #E4E8F0;font-weight:800;}
.vl-table td{padding:12px 10px;border-bottom:1px solid #F1F3F8;font-size:13px;vertical-align:middle;color:#1B1D29;}
.vl-table tr:hover td{background:#F8FBFF;}
.vl-badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;}
.vl-badge-ok{background:#E8FFF3;color:#0BB783;}
.vl-badge-rej{background:#FFE2E5;color:#F64E60;}
.vl-badge-disp{background:#E1F0FF;color:#3699FF;}
.vl-valor{font-weight:900;color:#0BB783;white-space:nowrap;}
.vl-btn{border:0;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:5px;text-decoration:none;color:#fff;}
.vl-btn-print{background:#3699FF;}
.vl-btn-det{background:#1B1D29;}
.vl-btn-print:hover,.vl-btn-det:hover{opacity:.92;color:#fff;text-decoration:none;}
.vl-empty{text-align:center;padding:40px 16px;color:#7E8299;font-weight:700;}
.vl-btns{display:flex;flex-wrap:wrap;gap:6px;}
@media(max-width:900px){
	.vl-hide-sm{display:none;}
	.vl-table td,.vl-table th{padding:10px 8px;}
}
/* Modal detalhes */
#modal-detalhe-venda .modal-content{border-radius:16px;border:0;}
#modal-detalhe-venda .modal-header{border-bottom:1px solid #E4E8F0;padding:16px 18px;}
#modal-detalhe-venda .modal-title{font-weight:900;font-size:16px;}
#modal-detalhe-venda .modal-body{padding:16px 18px;}
.vd-meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;}
@media(max-width:575px){.vd-meta{grid-template-columns:1fr;}}
.vd-meta .item{background:#F8F9FC;border-radius:12px;padding:10px 12px;}
.vd-meta .item span{display:block;font-size:11px;font-weight:800;color:#7E8299;text-transform:uppercase;}
.vd-meta .item strong{font-size:14px;font-weight:800;color:#1B1D29;}
.vd-itens{width:100%;border-collapse:collapse;}
.vd-itens th{font-size:11px;text-transform:uppercase;color:#7E8299;padding:8px 6px;border-bottom:2px solid #E4E8F0;text-align:left;}
.vd-itens td{padding:10px 6px;border-bottom:1px solid #F1F3F8;font-size:13px;}
.vd-total{text-align:right;font-size:18px;font-weight:900;color:#0BB783;margin-top:12px;}
</style>

<input type="hidden" id="qz_printer_name" value="{{ isset($cfgCaixa) ? ($cfgCaixa->impressora_nome ?? '') : '' }}">
<input type="hidden" id="qz_paper_mm" value="{{ isset($cfgCaixa) ? ($cfgCaixa->impressora_modelo ?? 80) : 80 }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="card card-custom gutter-b">
	<div class="card-body vl-page">
		<div class="vl-head">
			<div>
				<h3><i class="la la-cash-register text-primary"></i> Vendas do PDV</h3>
				<p class="vl-info">{{ $info ?? '' }}</p>
			</div>
			<div class="vl-actions">
				<a href="/frenteCaixa" class="btn btn-primary"><i class="la la-plus"></i> Nova venda</a>
				<a href="#!" onclick="modalWhatsApp()" class="btn btn-light-success"><i class="la la-whatsapp"></i> WhatsApp</a>
				<a href="/relatorios/filtroVendaDiaria?data_inicial={{ date('d-m-Y') }}&total_resultados=" class="btn btn-light-danger"><i class="la la-file"></i> Relatório</a>
				<a href="#!" data-toggle="modal" data-target="#modal-somas" class="btn btn-light-info"><i class="la la-chart-bar"></i> Soma</a>
				<a href="/frenteCaixa/fechamentos" class="btn btn-light-warning"><i class="la la-archive"></i> Caixas fechados</a>
			</div>
		</div>

		<div class="vl-filter">
			<form method="get" action="/frenteCaixa/filtro" class="row align-items-end">
				<div class="col-md-4 col-sm-6 mb-2">
					<label class="font-weight-bold">Data inicial</label>
					<input type="text" name="data_inicial" class="form-control date-input" value="{{ $dataInicial ?? date('d/m/Y') }}" placeholder="dd/mm/aaaa">
				</div>
				<div class="col-md-4 col-sm-6 mb-2">
					<label class="font-weight-bold">Data final</label>
					<input type="text" name="data_final" class="form-control date-input" value="{{ $dataFinal ?? date('d/m/Y') }}" placeholder="dd/mm/aaaa">
				</div>
				<div class="col-md-4 col-sm-12 mb-2">
					<button type="submit" class="btn btn-primary" style="width:100%;border-radius:10px;min-height:42px;font-weight:800;">
						<i class="la la-filter"></i> Filtrar
					</button>
				</div>
			</form>
		</div>

		<div class="vl-table-wrap">
			<div style="overflow-x:auto;">
				<table class="vl-table">
					<thead>
						<tr>
							<th>#</th>
							<th>Cliente</th>
							<th class="vl-hide-sm">Data</th>
							<th class="vl-hide-sm">Pagamento</th>
							<th>Estado</th>
							<th>Valor</th>
							<th>Ações</th>
						</tr>
					</thead>
					<tbody>
						@forelse($vendas as $v)
						@php
							$cli = 'Consumidor';
							try { $cli = $v->cliente->razao_social ?? ($v->nome ?? 'Consumidor'); } catch(\Throwable $e) { $cli = $v->nome ?? 'Consumidor'; }
							$est = strtoupper($v->estado ?? '');
							$badge = 'vl-badge-disp';
							if($est === 'APROVADO') $badge = 'vl-badge-ok';
							if($est === 'REJEITADO') $badge = 'vl-badge-rej';
							$tipoLabel = '';
							try { $tipoLabel = \App\Models\VendaCaixa::getTipoPagamento($v->tipo_pagamento) ?: ($v->forma_pagamento ?? '—'); } catch(\Throwable $e) { $tipoLabel = $v->forma_pagamento ?? '—'; }
						@endphp
						<tr>
							<td><strong>{{ $v->id }}</strong></td>
							<td>{{ $cli }}</td>
							<td class="vl-hide-sm">{{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y H:i') }}</td>
							<td class="vl-hide-sm">{{ $tipoLabel }}</td>
							<td><span class="vl-badge {{ $badge }}">{{ $est ?: '—' }}</span></td>
							<td class="vl-valor">R$ {{ number_format($v->valor_total, 2, ',', '.') }}</td>
							<td>
								<div class="vl-btns">
									<button type="button" class="vl-btn vl-btn-det" onclick="verDetalheVenda({{ $v->id }})">
										<i class="la la-eye"></i> Detalhes
									</button>
									<button type="button" class="vl-btn vl-btn-print" onclick="imprimirVendaQz({{ $v->id }})">
										<i class="la la-print"></i> Imprimir
									</button>
								</div>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="7" class="vl-empty">Nenhuma venda encontrada neste período.</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

{{-- Modal detalhes --}}
<div class="modal fade" id="modal-detalhe-venda" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Detalhes da venda <span id="vd-id"></span></h5>
				<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
			</div>
			<div class="modal-body">
				<div id="vd-loading" class="text-center py-4 text-muted">Carregando...</div>
				<div id="vd-content" style="display:none;">
					<div class="vd-meta">
						<div class="item"><span>Cliente</span><strong id="vd-cliente">—</strong></div>
						<div class="item"><span>Data</span><strong id="vd-data">—</strong></div>
						<div class="item"><span>Pagamento</span><strong id="vd-pag">—</strong></div>
						<div class="item"><span>Estado</span><strong id="vd-estado">—</strong></div>
						<div class="item"><span>Usuário</span><strong id="vd-user">—</strong></div>
						<div class="item"><span>Observação</span><strong id="vd-obs">—</strong></div>
					</div>
					<table class="vd-itens">
						<thead>
							<tr>
								<th>Produto</th>
								<th style="width:70px;">Qtd</th>
								<th style="width:90px;">Valor</th>
								<th style="width:100px;">Subtotal</th>
							</tr>
						</thead>
						<tbody id="vd-itens-body"></tbody>
					</table>
					<div class="vd-total">Total: <span id="vd-total">R$ 0,00</span></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" onclick="imprimirVendaQz(window._vdIdAtual)">
					<i class="la la-print"></i> Imprimir
				</button>
				<button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Fechar</button>
			</div>
		</div>
	</div>
</div>

{{-- Modal WhatsApp (mantido) --}}
<div class="modal fade" id="modal-whatsApp" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">x</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="form-group validated col-sm-6 col-12">
						<label class="col-form-label">WhatsApp</label>
						<input type="text" id="celular" name="celular" class="form-control" value="">
					</div>
				</div>
				<div class="row">
					<div class="form-group validated col-sm-12">
						<label class="col-form-label">Texto</label>
						<input type="text" id="texto" name="texto" class="form-control" value="">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
				<button type="button" class="btn btn-success font-weight-bold" onclick="enviarWhatsApp()">Enviar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-somas" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title font-weight-bold">Soma por forma de pagamento</h5>
				<button type="button" class="close" data-dismiss="modal">x</button>
			</div>
			<div class="modal-body">
				@foreach($somaTiposPagamento as $key => $s)
					@if($s > 0)
					<h4>{{ \App\Models\VendaCaixa::getTipoPagamento($key) }} = <strong class="text-danger">R$ {{ number_format($s, 2, ',', '.') }}</strong></h4>
					@endif
				@endforeach
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
			</div>
		</div>
	</div>
</div>

{{-- Mesmo carregamento do PDV --}}
<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
// Fallback se CDN falhar: tenta mirror
(function(){
	if(typeof qz === 'undefined'){
		var s = document.createElement('script');
		s.src = 'https://cdnjs.cloudflare.com/ajax/libs/qz-tray/2.2.3/qz-tray.js';
		s.onload = function(){ console.log('[QZ] carregado via cloudflare fallback'); };
		s.onerror = function(){ console.error('[QZ] falha ao carregar qz-tray.js'); };
		document.head.appendChild(s);
	}
})();
</script>
<script>
window._vdIdAtual = null;

function moneyBR(v){
	v = parseFloat(v||0);
	return 'R$ ' + v.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function verDetalheVenda(id){
	window._vdIdAtual = id;
	$('#vd-loading').show();
	$('#vd-content').hide();
	$('#vd-id').text('#' + id);
	$('#modal-detalhe-venda').modal('show');

	fetch('/frenteCaixa/detalheVenda/' + id, {
		credentials: 'same-origin',
		headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
	})
	.then(function(r){ return r.json(); })
	.then(function(j){
		$('#vd-loading').hide();
		if(!j || !j.ok){
			alert((j && j.msg) || 'Não foi possível carregar a venda.');
			return;
		}
		$('#vd-cliente').text(j.cliente || '—');
		$('#vd-data').text(j.data || '—');
		$('#vd-pag').text(j.tipo_pagamento_label || j.forma_pagamento || '—');
		$('#vd-estado').text(j.estado || '—');
		$('#vd-user').text(j.usuario || '—');
		$('#vd-obs').text(j.observacao || '—');
		$('#vd-total').text(moneyBR(j.valor_total));
		var tb = document.getElementById('vd-itens-body');
		tb.innerHTML = '';
		(j.itens || []).forEach(function(it){
			var tr = document.createElement('tr');
			var obs = it.observacao ? ('<div style="font-size:11px;color:#7E8299;">' + it.observacao + '</div>') : '';
			tr.innerHTML = '<td><strong>' + (it.produto||'') + '</strong>' + obs + '</td>' +
				'<td>' + it.quantidade + '</td>' +
				'<td>' + moneyBR(it.valor) + '</td>' +
				'<td><strong>' + moneyBR(it.subtotal) + '</strong></td>';
			tb.appendChild(tr);
		});
		$('#vd-content').show();
	})
	.catch(function(err){
		$('#vd-loading').hide();
		console.error(err);
		alert('Erro ao carregar detalhes da venda.');
	});
}

function waitQzReady(maxMs){
	maxMs = maxMs || 4000;
	return new Promise(function(resolve, reject){
		var t0 = Date.now();
		(function tick(){
			if(typeof qz !== 'undefined' && typeof QzPdv !== 'undefined' && typeof QzPdv.printCupom === 'function'){
				return resolve(true);
			}
			if(Date.now() - t0 > maxMs){
				return reject(new Error('Biblioteca qz-tray.js nao carregada. Verifique internet/CDN e se /js/qz-pdv.js existe.'));
			}
			setTimeout(tick, 150);
		})();
	});
}

function imprimirVendaQz(id){
	if(!id) return;
	var nome = (document.getElementById('qz_printer_name') || {}).value || '';
	var papel = parseInt((document.getElementById('qz_paper_mm') || {}).value || 80, 10) || 80;
	if(!nome){
		alert('Configure o nome da impressora em /frenteCaixa/config para imprimir pelo QZ Tray.');
		return;
	}
	waitQzReady(5000)
		.then(function(){
			return QzPdv.printCupom(nome, id, papel, 'nao_fiscal');
		})
		.then(function(){
			if(typeof toastr !== 'undefined') toastr.success('Cupom enviado à impressora.');
			else console.log('Cupom impresso', id);
		})
		.catch(function(err){
			var msg = (err && err.message) ? err.message : String(err);
			try {
				if(typeof QzPdv !== 'undefined' && typeof QzPdv.getLastError === 'function' && QzPdv.getLastError()){
					msg = QzPdv.getLastError();
				}
			} catch(e) {}
			alert('Falha ao imprimir: ' + msg);
		});
}

function modalWhatsApp(){
	$('#modal-whatsApp').modal('show');
}
</script>
@endsection
