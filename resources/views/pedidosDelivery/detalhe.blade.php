@extends('default.layout')
@section('content')

@php
	$estados = [
		'nv' => ['Novo', 'novo'],
		'ap' => ['Aprovado', 'ok'],
		'rc' => ['Recusado', 'recusado'],
		'rp' => ['Reprovado', 'reprovado'],
		'fz' => ['Finalizado', 'finalizado'],
		'fd' => ['Finalizado', 'finalizado'],
	];
	$est = $estados[$pedido->estado] ?? ['Finalizado', 'finalizado'];
	$quando = \Carbon\Carbon::parse($pedido->data_registro)->format('d/m/Y H:i');
	$fone = $pedido->telefone ?: '';
	$pagNomes = [
		'dinheiro' => 'Dinheiro',
		'cartao' => 'Cartão',
		'credito' => 'Crédito',
		'debito' => 'Débito',
		'pix' => 'PIX',
		'pagseguro' => 'PagSeguro',
	];
	$pagNome = $pagNomes[strtolower((string) $pedido->forma_pagamento)] ?? strtoupper((string) $pedido->forma_pagamento);
	$qtdItens = count($pedido->itens);
@endphp

<style>
.pd{padding:2px 2px 20px;}
.pd-top{
	position:sticky;top:65px;z-index:90;
	background:#fff;border:1px solid #E4E8F0;border-radius:14px;
	padding:12px 14px;margin-bottom:12px;
	box-shadow:0 8px 22px rgba(27,29,41,.08);
	display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:10px 16px;
}
.pd-id{min-width:220px;}
.pd-back{font-size:12px;font-weight:700;color:#3699FF;text-decoration:none!important;}
.pd-back:hover{text-decoration:underline!important;}
.pd-title{display:flex;align-items:center;gap:8px;margin:2px 0 4px;}
.pd-title h2{margin:0;font-size:20px;font-weight:800;color:#1B1D29;}
.pd-badge{font-size:11px;font-weight:800;letter-spacing:.3px;text-transform:uppercase;padding:3px 8px;border-radius:20px;}
.pd-badge.novo{background:#E1F0FF;color:#3699FF;}
.pd-badge.ok{background:#C9F7F5;color:#0BB783;}
.pd-badge.recusado{background:#FFF4DE;color:#FFA800;}
.pd-badge.reprovado{background:#FFE2E5;color:#F64E60;}
.pd-badge.finalizado{background:#EEE5FF;color:#8950FC;}
.pd-meta{font-size:13px;color:#3F4254;line-height:1.45;}
.pd-meta span{color:#7E8299;}
.pd-actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center;justify-content:flex-end;flex:1;}
.pd-form{margin:0;}
.pd-actions .btn{border-radius:8px;font-weight:700;white-space:nowrap;}
.pd-total{
	background:#F3F6F9;border-radius:10px;padding:6px 12px;text-align:right;min-width:110px;
}
.pd-total small{display:block;font-size:10px;font-weight:800;color:#7E8299;letter-spacing:.4px;text-transform:uppercase;}
.pd-total strong{font-size:18px;color:#0BB783;font-weight:800;}
.pd-body{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:12px;align-items:start;}
.pd-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:12px 14px;}
.pd-card h3{margin:0 0 8px;font-size:13px;font-weight:800;color:#7E8299;text-transform:uppercase;letter-spacing:.4px;}
.pd-item{
	display:grid;grid-template-columns:42px minmax(0,1fr) auto auto;gap:8px;align-items:center;
	padding:7px 0;border-top:1px solid #F3F6F9;
}
.pd-item:first-of-type{border-top:0;}
.pd-qtd{font-weight:800;color:#3699FF;font-size:14px;}
.pd-nome{font-weight:700;color:#1B1D29;font-size:14px;line-height:1.25;}
.pd-extra{font-size:12px;color:#7E8299;line-height:1.3;margin-top:1px;}
.pd-preco{font-weight:800;color:#1B1D29;font-size:14px;white-space:nowrap;}
.pd-acoes{display:flex;gap:4px;}
.pd-ico{
	width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;
	text-decoration:none!important;font-size:15px;
}
.pd-ico.ok{background:#C9F7F5;color:#0BB783;}
.pd-ico.del{background:#FFE2E5;color:#F64E60;}
.pd-feito{width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;background:#F3F6F9;color:#0BB783;}
.pd-line{display:flex;justify-content:space-between;gap:10px;font-size:13px;padding:4px 0;color:#3F4254;}
.pd-line b{font-weight:800;color:#1B1D29;text-align:right;}
.pd-addr{font-size:13px;color:#3F4254;line-height:1.45;margin:0;}
.pd-note{font-size:13px;color:#3F4254;background:#FFF8DD;border-radius:8px;padding:8px 10px;margin-top:8px;}
.pd-side{display:flex;flex-direction:column;gap:12px;}
.pd-mini{font-size:12px;color:#7E8299;margin-top:8px;}
@media(max-width:991px){
	.pd-top{top:55px;}
	.pd-body{grid-template-columns:1fr;}
	.pd-actions{justify-content:flex-start;}
}
</style>

<div class="pd">
	<div class="pd-top">
		<div class="pd-id">
			<a class="pd-back" href="/pedidosDelivery"><i class="la la-arrow-left"></i> Pedidos</a>
			<div class="pd-title">
				<h2>Pedido #{{ $pedido->id }}</h2>
				<span class="pd-badge {{ $est[1] }}">{{ $est[0] }}</span>
			</div>
			<div class="pd-meta">
				<b>{{ $pedido->cliente->nome ?? 'Cliente' }}</b>
				@if($fone !== '')
				· <a href="tel:{{ preg_replace('/\D/', '', $fone) }}">{{ $fone }}</a>
				@endif
				<br>
				<span>{{ $quando }}</span>
				· {{ $pedido->app == 1 ? 'App' : 'Web' }}
				@if(!empty($pedido->motivoEstado))
				· <a href="#!" onclick='swal("", "{{ $pedido->motivoEstado }}", "info")'>Motivo</a>
				@endif
			</div>
		</div>

		<div class="pd-actions">
			<a class="btn btn-sm btn-primary" href="/pedidosDelivery/reimprimir/{{ $pedido->id }}">
				<i class="la la-print"></i> Imprimir
			</a>
			@if($pedido->endereco_id != null)
			<a class="btn btn-sm btn-light-success" target="_blank" href="/clientesDelivery/enderecosMap/{{ $pedido->endereco_id }}">
				<i class="la la-map-marker"></i> Mapa
			</a>
			@endif
			@if($pedido->app == 1)
			<a class="btn btn-sm btn-light-info cyan waves-light blue modal-trigger" href="#modal-push">
				<i class="la la-bell"></i> Push
			</a>
			@endif
			@if(!empty($smsAtivo))
			<a onclick="setaTelefone('{{ $pedido->telefone }}')" class="btn btn-sm btn-light-dark" href="#modal-sms" data-toggle="modal" data-target="#modal-sms">
				<i class="la la-send"></i> SMS
			</a>
			@endif

			@if($pedido->estado == 'nv')
			<form class="pd-form" action="/pedidosDelivery/alterarPedido" method="get">
				<input type="hidden" name="id" value="{{ $pedido->id }}">
				<input type="hidden" name="tipo" value="ap">
				<button class="btn btn-sm btn-success" type="submit">Aprovar</button>
			</form>
			@endif
			@if($pedido->estado == 'nv' || $pedido->estado == 'ap')
			<form class="pd-form" action="/pedidosDelivery/alterarPedido" method="get">
				<input type="hidden" name="id" value="{{ $pedido->id }}">
				<input type="hidden" name="tipo" value="rc">
				<button class="btn btn-sm btn-warning" type="submit">Recusar</button>
			</form>
			@endif
			@if($pedido->estado == 'nv')
			<form class="pd-form" action="/pedidosDelivery/alterarPedido" method="get">
				<input type="hidden" name="id" value="{{ $pedido->id }}">
				<input type="hidden" name="tipo" value="rp">
				<button class="btn btn-sm btn-danger" type="submit">Reprovar</button>
			</form>
			@endif
			@if($pedido->estado == 'ap')
			<form class="pd-form" action="/pedidosDelivery/alterarPedido" method="get">
				<input type="hidden" name="id" value="{{ $pedido->id }}">
				<input type="hidden" name="tipo" value="fz">
				<button class="btn btn-sm btn-info" type="submit">Finalizar</button>
			</form>
			@endif
			@if($pedido->estado == 'fz' && !$finazalido)
			<a class="btn btn-sm btn-success" href="/pedidosDelivery/irParaFrenteCaixa/{{ $pedido->id }}">Frente de caixa</a>
			@endif

			<div class="pd-total">
				<small>Total</small>
				<strong>R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</strong>
			</div>
		</div>
	</div>

	<div class="pd-body">
		<div class="pd-card">
			<h3>Itens · {{ $qtdItens }}</h3>
			@foreach($pedido->itens as $i)
			@php
				$nome = optional(optional($i->produto)->produto)->nome ?? 'Item';
				$temSabor = count($i->sabores) > 0;
				$maiorValor = 0;
				$somaValores = 0;
				if($temSabor){
					foreach($i->sabores as $it){
						$v = $it->maiorValor($it->produto->id, $i->tamanho_id);
						$somaValores += $v;
						if($v > $maiorValor) $maiorValor = $v;
					}
					if(getenv('DIVISAO_VALOR_PIZZA') == 1 && sizeof($i->sabores) > 0){
						$maiorValor = $somaValores / sizeof($i->sabores);
					}
					$unit = $maiorValor;
				}else{
					$unit = optional($i->produto)->valor ?? 0;
				}
				$totalItem = $unit * $i->quantidade;
				$nomesAd = [];
				foreach($i->itensAdicionais as $a){
					$totalItem += $i->quantidade * (optional($a->adicional)->valor ?? 0);
					if($a->adicional) $nomesAd[] = $a->adicional->nome();
				}
				$qtdNum = (float) $i->quantidade;
				$qtdTxt = ($qtdNum == (int) $qtdNum) ? (string) (int) $qtdNum : number_format($qtdNum, 2, ',', '.');
			@endphp
			<div class="pd-item">
				<div class="pd-qtd">{{ $qtdTxt }}x</div>
				<div>
					<div class="pd-nome">{{ $nome }}</div>
					@if($temSabor)
					<div class="pd-extra">
						@foreach($i->sabores as $s)
						{{ optional(optional($s->produto)->produto)->nome }}@if(!$loop->last) · @endif
						@endforeach
						@if($i->tamanho)
						· {{ $i->tamanho->nome() }}@if($i->tamanho->pedacos) {{ $i->tamanho->pedacos }} pedaços @endif
						@endif
					</div>
					@endif
					@if(count($nomesAd))
					<div class="pd-extra">+ {{ implode(' · ', $nomesAd) }}</div>
					@endif
				</div>
				<div class="pd-preco">R$ {{ number_format($totalItem, 2, ',', '.') }}</div>
				<div class="pd-acoes">
					@if(!(int) $i->status)
					<a class="pd-ico ok" title="Concluir item" onclick='swal("Atenção!", "Deseja marcar este item como concluido?", "warning").then((sim) => {if(sim){ location.href="/pedidosDelivery/alterarStatus/{{ $i->id }}" }else{return false} })' href="#!"><i class="la la-check"></i></a>
					@else
					<span class="pd-feito" title="Concluído"><i class="la la-check"></i></span>
					@endif
					<a class="pd-ico del" title="Excluir item" onclick='swal("Atenção!", "Deseja excluir este item do pedido?", "warning").then((sim) => {if(sim){ location.href="/pedidosDelivery/deleteItem/{{ $i->id }}" }else{return false} })' href="#!"><i class="la la-trash"></i></a>
				</div>
			</div>
			@endforeach
		</div>

		<div class="pd-side">
			<div class="pd-card">
				<h3>Resumo</h3>
				<div class="pd-line"><span>Entrega</span><b>R$ {{ number_format($pedido->calculaFrete(), 2, ',', '.') }}</b></div>
				<div class="pd-line"><span>Pagamento</span><b>{{ $pagNome }}</b></div>
				@if(strtolower((string) $pedido->forma_pagamento) == 'dinheiro' && $pedido->troco_para > 0)
				<div class="pd-line"><span>Troco para</span><b>R$ {{ number_format($pedido->troco_para, 2, ',', '.') }}</b></div>
				@endif
				<div class="pd-line"><span>Total</span><b>R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</b></div>
				@if($pedido->observacao != '')
				<div class="pd-note">{{ $pedido->observacao }}</div>
				@endif
				@if($finazalido)
				<div class="pd-mini">Pedido já lançado no frente de caixa.</div>
				@endif
			</div>

			<div class="pd-card">
				<h3>Entrega</h3>
				@if($pedido->endereco)
				<p class="pd-addr">
					{{ $pedido->endereco->rua }}@if($pedido->endereco->numero), {{ $pedido->endereco->numero }}@endif<br>
					{{ $pedido->endereco->bairroComValor() }}
					@if($pedido->endereco->referencia)
					<br>Ref: {{ $pedido->endereco->referencia }}
					@endif
				</p>
				@else
				<p class="pd-addr">Retirada no local.</p>
				@endif
			</div>

			@if(!empty($pedido->cupom))
			<div class="pd-card">
				<h3>Cupom {{ $pedido->cupom->codigo }}</h3>
				<div class="pd-line">
					<span>{{ $pedido->cupom->tipo == 'percentual' ? number_format($pedido->cupom->valor, 0).'%' : 'R$ '.number_format($pedido->cupom->valor, 2, ',', '.') }}</span>
					<b>- R$ {{ number_format($pedido->desconto, 2, ',', '.') }}</b>
				</div>
			</div>
			@endif

			@if($pedido->forma_pagamento == 'pagseguro')
			<div class="pd-card">
				<h3>PagSeguro</h3>
				@if($pedido->pagseguro->status == '1' || $pedido->pagseguro->status == '2')
				<div class="pd-note">Consulte a transação antes de seguir.</div>
				@endif
				<div class="pd-line"><span>Parcelas</span><b>{{ strtoupper($pedido->pagseguro->parcelas) }}</b></div>
				<div class="pd-line"><span>Código</span><b>{{ $pedido->pagseguro->codigo_transacao }}</b></div>
				<button id="btn-pgseguro" onclick="consultar('{{ $pedido->pagseguro->codigo_transacao }}')" class="btn btn-sm btn-danger spinner-white spinner-right mt-2">Consultar</button>
			</div>
			@endif
		</div>
	</div>
</div>

<input type="hidden" id="token" value="{{ csrf_token() }}">
<input type="hidden" id="cliente" value="{{ $pedido->cliente->id }}">

@if($pedido->endereco)
<div class="modal fade" id="modal-endereco" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">ENDEREÇO</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">
				
				<h5>Rua: <strong id="rua" class="text-danger">{{$pedido->endereco->rua}}, {{$pedido->endereco->numero}}</strong></h5>
				<h5>Bairro: <strong id="bairro" class="text-danger">{{$pedido->endereco->bairroComValor()}}</strong></h5>
				<h5>Referência: <strong id="referencia" class="text-danger">{{$pedido->endereco->referencia}}</strong></h5>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>

			</div>
		</div>
	</div>
</div>
@endif

<div id="modal-push" class="modal">
	<div class="row">
		<div class="col s2 offset-s5">
			<i class="material-icons large pink-text">notifications</i>
		</div>
	</div>
	<div class="modal-content">
		<div class="row">
			<div class="col s6 input-field">
				<input type="text" id="titulo-push">
				<label>Titulo Push</label>
			</div>
		</div>
		<div class="row">
			<div class="col s12 input-field">
				<input type="text" id="texto-push">
				<label>Texto Push</label>
			</div>
		</div>

		<div class="row">
			<div class="col s12 input-field">
				<input type="text" id="imagem-push">
				<label>URL Imagem (opcional)</label>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<a href="#!" id="btn-enviar-push" class="modal-action btn blue">Enviar Push</a>
		<a href="#!" class="modal-action modal-close btn grey">Fechar</a>
	</div>
</div>

<div class="modal fade" id="modal-consulta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">PAGSEGURO</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">
				
				<h5>Referencia: <strong id="referencia"></strong></h5>
				<h5>Status: <strong id="status"></strong></h5>
				<h5>Total: <strong id="total"></strong></h5>
				<h5>Taxa: <strong id="taxa"></strong></h5>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>

			</div>
		</div>
	</div>
</div>


		@if(!empty($smsAtivo))
<div class="modal fade" id="modal-sms" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">ENVIAR SMS</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">
				<p>Saldo: <strong class="red-text">{{$saldoSms}}</strong></p>

				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label class="col-form-label" id="">Telefone SMS</label>
						<div class="">
							<input type="text" id="telefone-sms" name="telefone-sms" class="form-control" value="">
						</div>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-12 col-lg-12">
						<label class="col-form-label" id="">Texto SMS</label>
						<div class="">
							<input type="text" id="texto-sms" name="texto-sms" class="form-control" value="Pedido saiu para entrega">
						</div>
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
				<button type="button" id="btn-enviar-sms" class="btn btn-light-success font-weight-bold spinner-white spinner-right">Enviar SMS</button>
			</div>
		</div>
	</div>
</div>
		@endif

		@if(!empty($smsAtivo))
<div id="modal-sms" class="modal">
	<div class="row">
		<div class="col s2 offset-s5">
			<i class="material-icons large orange-text">send</i>
		</div>

	</div>
	<div class="modal-content">
		<h4>Enviar SMS</h4>
		<p>Saldo: <strong class="red-text">{{$saldoSms}}</strong></p>
		<div class="row">
			<div class="col s6 input-field">
				<input type="tel" id="telefone-sms">
				<label>Telefone SMS</label>
			</div>
		</div>
		<div class="row">
			<div class="col s12 input-field">
				<input type="text" value="Pedido saiu para entrega" id="texto-sms">
				<label>Texto SMS</label>
			</div>
		</div>
		@if($saldoSms == 0)
		<p class="red-text">Saldo Vazio!!</p>
		@endif
	</div>
	<div class="modal-footer">
		<a href="#!" class="modal-action modal-close btn grey">Fechar</a>
		<a href="#!" id="btn-enviar-sms" class="modal-action btn blue @if($saldoSms == 0) disabled @endif">Enviar SMS</a>

	</div>
</div>
		@endif



<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
window.DELIVERY_IMPRESSORA = @json($impressora_nome ?? '');
window.DELIVERY_PAPEL_MM = @json((int)($impressora_modelo ?? 80));

function imprimirPedidoDeliveryQz(pedidoId){
	pedidoId = String(pedidoId || '').trim();
	if(!pedidoId){ return Promise.resolve(); }

	var nome = window.DELIVERY_IMPRESSORA || (typeof IMPRESSORA_NOME !== 'undefined' ? IMPRESSORA_NOME : '') || '';
	var papel = parseInt(window.DELIVERY_PAPEL_MM || (typeof IMPRESSORA_MODELO !== 'undefined' ? IMPRESSORA_MODELO : 80), 10) || 80;

	// Endpoint ESC/POS dedicado (QZ raw) 
	var url = window.location.origin + '/pedidosDelivery/print/' + pedidoId + '?raw=1&frente=1';

	if(!nome){
		alert('Configure a impressora em /frenteCaixa/config');
		return Promise.reject(new Error('Impressora vazia'));
	}
	if(typeof QzPdv === 'undefined' || typeof QzPdv.printPdfUrl !== 'function'){
		alert('QZ Tray / qz-pdv.js indisponivel. Verifique o certificado e o script.');
		return Promise.reject(new Error('QzPdv ausente'));
	}

	var btn = document.getElementById('btn-imprimir-pedido-delivery');
	var oldHtml = btn ? btn.innerHTML : '';
	if(btn){
		btn.disabled = true;
		btn.innerHTML = '<i class="la la-spinner"></i> Imprimindo...';
	}

	return QzPdv.printPdfUrl(nome, url, papel)
		.then(function(){
			if(btn){ btn.disabled = false; btn.innerHTML = oldHtml || '<i class="la la-print"></i> Imprimir Pedido'; }
		})
		.catch(function(err){
			console.error('[delivery print]', err);
			if(btn){ btn.disabled = false; btn.innerHTML = oldHtml || '<i class="la la-print"></i> Imprimir Pedido'; }
			alert('Falha QZ: ' + (err && err.message ? err.message : err));
		});
}

document.addEventListener('DOMContentLoaded', function(){
	@if(!empty($qz_print))
	setTimeout(function(){ imprimirPedidoDeliveryQz({{ $pedido->id }}); }, 500);
	@endif
});
</script>

@endsection
