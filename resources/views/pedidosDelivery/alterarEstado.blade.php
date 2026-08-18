@extends('default.layout')
@section('content')

@php
	$estadoAtual = [
		'nv' => ['label' => 'NOVO', 'class' => 'text-primary'],
		'ap' => ['label' => 'APROVADO', 'class' => 'text-success'],
		'rp' => ['label' => 'REPROVADO', 'class' => 'text-warning'],
		'rc' => ['label' => 'RECUSADO', 'class' => 'text-danger'],
		'fz' => ['label' => 'FINALIZADO', 'class' => 'text-info'],
		'fd' => ['label' => 'FATURADO', 'class' => 'text-success'],
	];
	$de = $estadoAtual[$pedido->estado] ?? ['label' => strtoupper($pedido->estado), 'class' => 'text-muted'];
	$para = $estadoAtual[$tipo] ?? ['label' => strtoupper($tipo), 'class' => 'text-muted'];

	$motivosRp = [
		'Produto indisponivel no momento',
		'Estabelecimento fechado / fora do horario',
		'Area de entrega nao atendida',
		'Dados do pedido incompletos ou incorretos',
		'Forma de pagamento nao aceita para este pedido',
		'Cliente solicitou o cancelamento',
		'Demora excessiva / loja sem capacidade no momento',
		'Outro motivo',
	];
	$motivosRc = [
		'Cliente nao atendeu / nao localizado',
		'Cliente desistiu na entrega',
		'Endereco incorreto ou incompleto',
		'Pedido recusado pelo cliente na entrega',
		'Problema no pagamento',
		'Outro motivo',
	];
	$motivosPadrao = [
		'Atualizacao de status do pedido',
		'Ajuste operacional interno',
		'Outro motivo',
	];

	if($tipo === 'rp') $listaMotivos = $motivosRp;
	elseif($tipo === 'rc') $listaMotivos = $motivosRc;
	else $listaMotivos = $motivosPadrao;

	$forma = strtolower((string)($pedido->forma_pagamento ?? ''));
	$pagoOnline = in_array($forma, ['cartao','credito','debito','pix'], true) && !empty($pedido->mp_payment_id);
	$isRecusa = in_array($tipo, ['rp','rc'], true);
@endphp

<style>
.alt-box{max-width:720px;margin:0 auto;}
.alt-card{
	background:#fff;border:1px solid #E4E8F0;border-radius:16px;
	box-shadow:0 8px 24px rgba(0,0,0,.06);overflow:hidden;
}
.alt-head{padding:18px 20px;border-bottom:1px solid #EEF1F6;background:#F8F9FC;}
.alt-head h3{margin:0;font-size:18px;font-weight:800;color:#1a1a2e;}
.alt-head .sub{margin:6px 0 0;font-size:13px;color:#7E8299;font-weight:600;}
.alt-body{padding:18px 20px 22px;}
.estado-line{font-size:15px;font-weight:700;color:#3F4254;margin:0 0 14px;line-height:1.5;}
.alerta-estorno{
	border-radius:12px;padding:14px 16px;margin-bottom:16px;
	background:#FFF4DE;border:1px solid #FFE2A8;color:#7A4D00;
	font-size:14px;font-weight:700;line-height:1.45;
}
.alerta-estorno strong{color:#FFA800;}
.alerta-estorno .det{
	margin-top:8px;font-size:13px;font-weight:600;color:#5C4A1F;
}
.motivo-list{display:flex;flex-direction:column;gap:8px;margin:8px 0 12px;}
.motivo-opt{
	display:flex;align-items:flex-start;gap:10px;padding:12px 14px;
	border:1.5px solid #E4E8F0;border-radius:12px;cursor:pointer;background:#fff;
	transition:.12s;
}
.motivo-opt:hover{border-color:#3699FF;background:#F8FBFF;}
.motivo-opt.active{border-color:#3699FF;background:#F1F8FF;box-shadow:0 0 0 3px rgba(54,153,255,.12);}
.motivo-opt input{margin-top:3px;}
.motivo-opt span{font-size:14px;font-weight:700;color:#1a1a2e;line-height:1.35;}
#motivo-outro-wrap{display:none;margin-top:8px;}
#motivo-outro-wrap.show{display:block;}
.btn-confirmar{
	width:100%;min-height:48px;border:none;border-radius:12px;font-size:15px;font-weight:800;
	color:#fff;cursor:pointer;margin-top:8px;
}
.btn-rp{background:#F64E60;}
.btn-rc{background:#FFA800;}
.btn-ap{background:#0BB783;}
.btn-fz{background:#3699FF;}
.btn-nv{background:#7E8299;}
.hint{font-size:12px;color:#A1A5B7;font-weight:600;margin:0 0 6px;}
</style>

<div class="alt-box">
	<div class="alt-card">
		<div class="alt-head">
			<h3>Alteração do pedido <span class="text-danger">#{{ $pedido->id }}</span></h3>
			<p class="sub">Confirme a mudança de status com atenção</p>
		</div>
		<div class="alt-body">
			<p class="estado-line">
				De <strong class="{{ $de['class'] }}">{{ $de['label'] }}</strong>
				para <strong class="{{ $para['class'] }}">{{ $para['label'] }}</strong>
			</p>

			@if($isRecusa && $pagoOnline)
			<div class="alerta-estorno">
				<strong>Atenção — devolução do pagamento</strong><br>
				Este pedido foi pago com <strong>{{ strtoupper($forma === 'pix' ? 'PIX' : 'Cartão') }}</strong> pelo Mercado Pago.
				Ao confirmar a {{ $tipo === 'rp' ? 'reprovação' : 'recusa' }}, o sistema irá
				<strong>solicitar a devolução (estorno) do valor</strong> ao cliente.
				<div class="det">
					Valor do pedido: R$ {{ number_format($pedido->valor_total ?? 0, 2, ',', '.') }}
					@if(!empty($pedido->mp_payment_id))
					· Pagamento MP: {{ $pedido->mp_payment_id }}
					@endif
				</div>
			</div>
			@elseif($isRecusa)
			<div class="alerta-estorno" style="background:#F3F6F9;border-color:#E4E8F0;color:#3F4254;">
				<strong>Pedido sem pagamento online</strong><br>
				Não há estorno automático (pagamento em dinheiro ou sem cobrança Mercado Pago).
			</div>
			@endif

			@if($tipo == 'fz')
			<p class="text-info" style="font-weight:700;">Você será redirecionado para a frente de caixa após confirmar.</p>
			@endif

			<form action="/pedidosDelivery/confirmarAlteracao" method="get" id="form-alterar-estado">
				<input type="hidden" name="tipo" value="{{ $tipo }}">
				<input type="hidden" name="id" value="{{ $pedido->id }}">
				<input type="hidden" name="motivoEstado" id="motivoEstado" value="">

				@if($isRecusa || $tipo === 'ap')
				<p class="hint">Selecione o motivo</p>
				<div class="motivo-list" id="motivo-list">
					@foreach($listaMotivos as $i => $m)
					<label class="motivo-opt {{ $i === 0 ? 'active' : '' }}">
						<input type="radio" name="motivo_opt" value="{{ $m }}" {{ $i === 0 ? 'checked' : '' }}>
						<span>{{ $m }}</span>
					</label>
					@endforeach
				</div>
				<div id="motivo-outro-wrap">
					<label class="hint">Descreva o motivo</label>
					<textarea class="form-control" id="motivo_outro" rows="3" placeholder="Escreva o motivo..."></textarea>
				</div>
				@else
				<div class="form-group">
					<label class="hint">Motivo (opcional)</label>
					<textarea class="form-control" name="motivoEstado" id="motivoEstadoLivre" rows="3" placeholder="Opcional"></textarea>
				</div>
				@endif

				@if($tipo == 'fz' && $pedido->endereco)
				<div class="row">
					<div class="form-group validated col-sm-5 col-lg-5">
						<label class="col-form-label">Motoboy</label>
						<select name="motoboy_id" class="form-control custom-select">
							@foreach($motoboys as $m)
							<option value="{{ $m->id }}">{{ $m->nome }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label class="col-form-label">Valor de repasse</label>
						<input type="text" class="form-control money" required name="valor_repasse" value="{{ $valorRepasse }}">
					</div>
				</div>
				@endif

				<button type="submit" class="btn-confirmar
					@if($tipo == 'rp') btn-rp
					@elseif($tipo == 'rc') btn-rc
					@elseif($tipo == 'ap') btn-ap
					@elseif($tipo == 'fz') btn-fz
					@else btn-nv
					@endif">
					@if($isRecusa && $pagoOnline)
						Confirmar e devolver valor ao cliente
					@elseif($isRecusa)
						Confirmar {{ $tipo === 'rp' ? 'reprovação' : 'recusa' }}
					@else
						Confirmar alteração
					@endif
				</button>
			</form>
		</div>
	</div>
</div>

<script>
(function(){
	var list = document.getElementById('motivo-list');
	var outroWrap = document.getElementById('motivo-outro-wrap');
	var outroTxt = document.getElementById('motivo_outro');
	var hidden = document.getElementById('motivoEstado');
	var livre = document.getElementById('motivoEstadoLivre');
	var form = document.getElementById('form-alterar-estado');

	function syncMotivo(){
		if(livre){
			if(hidden) hidden.value = livre.value || '';
			return;
		}
		var sel = document.querySelector('input[name="motivo_opt"]:checked');
		if(!sel) return;
		var v = sel.value;
		if(v === 'Outro motivo'){
			outroWrap && outroWrap.classList.add('show');
			if(hidden) hidden.value = (outroTxt && outroTxt.value.trim()) ? outroTxt.value.trim() : 'Outro motivo';
		}else{
			outroWrap && outroWrap.classList.remove('show');
			if(hidden) hidden.value = v;
		}
	}

	if(list){
		list.querySelectorAll('.motivo-opt').forEach(function(lab){
			lab.addEventListener('click', function(){
				list.querySelectorAll('.motivo-opt').forEach(function(x){ x.classList.remove('active'); });
				lab.classList.add('active');
				setTimeout(syncMotivo, 0);
			});
		});
		list.querySelectorAll('input[name="motivo_opt"]').forEach(function(r){
			r.addEventListener('change', syncMotivo);
		});
	}
	if(outroTxt) outroTxt.addEventListener('input', syncMotivo);
	if(livre) livre.addEventListener('input', syncMotivo);
	syncMotivo();

	if(form){
		form.addEventListener('submit', function(e){
			syncMotivo();
			@if($isRecusa && $pagoOnline)
			if(!confirm('Confirma a recusa/reprovação?\n\nO valor pago pelo cliente será estornado pelo Mercado Pago.')){
				e.preventDefault();
				return false;
			}
			@endif
			var m = (hidden && hidden.value) ? hidden.value.trim() : '';
			if(list && !m){
				e.preventDefault();
				alert('Selecione ou informe o motivo.');
				return false;
			}
		});
	}
})();
</script>
@endsection
