@extends('auto_atendimento.default')
@section('content')
@php
	$cfg = $autoConfig ?? null;
	$din = $cfg ? (int)($cfg->paga_dinheiro ?? 1) : 1;
	$car = $cfg ? (int)($cfg->paga_cartao ?? 1) : 1;
	$pix = $cfg ? (int)($cfg->paga_pix ?? 1) : 1;
	$qr  = $cfg ? (int)($cfg->pix_qrcode ?? 0) : 0;
@endphp
<div class="aa-main" style="max-width:720px">
	<h2 style="text-align:center;font-weight:800;margin:8px 0 8px">Pagamento</h2>
	<p style="text-align:center;font-size:1.4rem;font-weight:800;color:#16a34a;margin:0 0 18px">
		Total R$ {{ number_format((float)$total, 2, ',', '.') }}
	</p>
	@if(session('message_erro'))
		<div class="aa-alert err">{{ session('message_erro') }}</div>
	@endif

	<form method="post" action="/atendimento/pagamento/confirmar" id="form-pag">
		@csrf
		<input type="hidden" name="forma" id="forma" value="">
		<input type="hidden" name="pix_id" id="pix_id" value="">
		<div style="display:grid;gap:12px">
			@if($din)
			<button type="button" class="aa-btn aa-btn-xl aa-btn-dark" onclick="pagar('dinheiro')">Dinheiro</button>
			@endif
			@if($car)
			<button type="button" class="aa-btn aa-btn-xl aa-btn-primary" onclick="pagar('cartao')">Cartao</button>
			@endif
			@if($pix)
			<button type="button" class="aa-btn aa-btn-xl aa-btn-warn" onclick="pagarPix()">PIX</button>
			@endif
		</div>
	</form>

	<div id="pix-box" style="display:none;margin-top:18px;background:#fff;border-radius:16px;padding:18px;text-align:center;box-shadow:0 8px 24px rgba(15,23,42,.08)">
		<p style="font-weight:800;margin:0 0 8px">Escaneie o QR Code PIX</p>
		<img id="pix-img" alt="QR PIX" style="max-width:280px;width:100%;background:#fff">
		<p id="pix-st" style="color:#64748b;font-weight:700">Gerando QR...</p>
	</div>

	<a href="/atendimento/ver" class="aa-btn aa-btn-lg aa-btn-ghost" style="margin-top:16px">Voltar ao pedido</a>
</div>
@endsection
@section('scripts')
<script>
var PIX_QR = {{ $qr ? 1 : 0 }};
var TOTAL = {{ (float)$total }};
var PIX_TIMEOUT = {{ (int)($pixTimeout ?? 120) }};
function pagar(forma){
	document.getElementById('forma').value = forma;
	document.getElementById('form-pag').submit();
}
function pagarPix(){
	if(!PIX_QR){
		pagar('pix');
		return;
	}
	var box = document.getElementById('pix-box');
	box.style.display = 'block';
	document.getElementById('pix-st').textContent = 'Gerando QR...';
	fetch('/atendimento/pix/criar', {
		method:'POST',
		credentials:'same-origin',
		headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
		body: JSON.stringify({valor: TOTAL})
	}).then(function(r){ return r.json(); }).then(function(j){
		if(j.erro){ document.getElementById('pix-st').textContent = j.erro; return; }
		document.getElementById('pix_id').value = j.payment_id || '';
		if(j.qr_code_base64){
			document.getElementById('pix-img').src = 'data:image/png;base64,'+j.qr_code_base64;
		}
		document.getElementById('pix-st').textContent = 'Aguardando pagamento...';
		pollPix(j.payment_id);
	}).catch(function(){ document.getElementById('pix-st').textContent = 'Falha ao gerar PIX'; });
}
function pollPix(id){
	if(!id) return;
	var max = Math.max(15, parseInt(PIX_TIMEOUT, 10) || 120);
	var n = 0;
	var t = setInterval(function(){
		n += 2;
		fetch('/atendimento/pix/status/'+id, {credentials:'same-origin', headers:{'Accept':'application/json'}})
			.then(function(r){ return r.json(); })
			.then(function(j){
				if(j.approved){
					clearInterval(t);
					document.getElementById('forma').value = 'pix';
					document.getElementById('pix_id').value = id;
					window.location.href = '/atendimento/finalizar';
				}
			}).catch(function(){});
		var resto = max - n;
		if(resto > 0){
			document.getElementById('pix-st').textContent = 'Aguardando pagamento... '+resto+'s';
		}
		if(n >= max){
			clearInterval(t);
			document.getElementById('pix-st').textContent = 'Tempo esgotado. Encerrando atendimento...';
			setTimeout(function(){ window.location.href = '/atendimento/encerrarInatividade'; }, 1200);
		}
	}, 2000);
}
</script>
@endsection
