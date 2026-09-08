@extends('auto_atendimento.default')
@section('content')
@php
	$senha = $pedido->senha ?? null;
	$autoConfig = $autoConfig ?? null;
	$seg = $autoConfig ? $autoConfig->segundosRetorno() : 15;
	$impAtiva = $autoConfig ? $autoConfig->impressaoAtiva() : false;
	$printer = $autoConfig ? trim((string)($autoConfig->impressora_qz ?? '')) : '';
	if($printer === ''){
		try{
			$cx = \App\Models\ConfigCaixa::first();
			if($cx){
				$printer = trim((string)($cx->impressora_nome ?? $cx->impressora ?? $cx->printer ?? ''));
			}
		}catch(\Throwable $e){}
	}
	$itens = [];
	$total = 0;
	if ($pedido && $pedido->itens) {
		foreach ($pedido->itens as $it) {
			$nome = $it->produto->nome ?? 'Item';
			$qtd = (float) $it->quantidade;
			$val = (float) $it->valor;
			$sub = $qtd * $val;
			$total += $sub;
			$itens[] = ['nome' => $nome, 'qtd' => $qtd, 'valor' => $val, 'sub' => $sub];
		}
		if (method_exists($pedido, 'somaItems')) {
			try { $total = (float) $pedido->somaItems(); } catch (\Throwable $e) {}
		}
	}
@endphp
<div class="aa-main" style="max-width:520px;text-align:center;padding-top:36px">
	<div class="aa-card" style="padding:36px 24px">
		<div style="width:72px;height:72px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
			<i class="fa fa-check" style="font-size:2rem;color:#16a34a"></i>
		</div>
		<h2 style="margin:0 0 8px;font-weight:800">Pedido enviado!</h2>
		<p style="color:#64748b;font-weight:600;margin:0 0 20px">Aguarde a chamada da sua senha.</p>
		@if($senha)
			<div style="background:#0f172a;color:#fff;border-radius:20px;padding:24px;margin-bottom:20px">
				<div style="font-size:.95rem;opacity:.8;font-weight:700;letter-spacing:.08em;text-transform:uppercase">Sua senha</div>
				<div style="font-size:3.8rem;font-weight:800;line-height:1.1">{{ $senha }}</div>
			</div>
		@endif
		<p style="font-weight:700;color:#64748b;margin:0 0 8px">
			Voltando ao início em <span id="aa-countdown">{{ $seg }}</span>s…
		</p>
		<p id="aa-print-status" style="font-size:.9rem;color:#94a3b8;min-height:1.2em"></p>
		<a href="/atendimento" class="aa-btn aa-btn-lg aa-btn-primary" style="margin-top:12px">Voltar agora</a>
	</div>
</div>
@endsection

@section('scripts')
<script>
(function(){
	var seg = {{ (int)$seg }};
	var el = document.getElementById('aa-countdown');
	var tmr = setInterval(function(){
		seg--;
		if (el) el.textContent = String(Math.max(0, seg));
		if (seg <= 0) {
			clearInterval(tmr);
			window.location.href = (typeof path !== 'undefined' ? path : '/') + 'atendimento';
		}
	}, 1000);

	var printOn = {{ $impAtiva ? 'true' : 'false' }};
	var printer = @json($printer);
	var pedidoId = {{ (int)($pedido->id ?? 0) }};
	function setStatus(m){ var s=document.getElementById('aa-print-status'); if(s) s.textContent=m||''; }

	function loadScript(src){
		return new Promise(function(resolve, reject){
			var s = document.createElement('script');
			s.src = src;
			s.onload = function(){ resolve(); };
			s.onerror = function(){ reject(new Error('falha '+src)); };
			document.head.appendChild(s);
		});
	}

	function printRaw(text){
		return qz.websocket.connect().then(function(){
			var cfg = qz.configs.create(printer, { encoding: 'ISO-8859-1', forceRaw: true });
			return qz.print(cfg, [{ type: 'raw', format: 'plain', data: text }]);
		});
	}

	function run(){
		if(!printOn || !pedidoId){ return; }
		if(!printer){
			setStatus('Configure a impressora em /configAutoatendimento ou /frenteCaixa/config');
			return;
		}
		setStatus('Preparando impressao...');
		var p = Promise.resolve();
		if(typeof qz === 'undefined'){
			p = loadScript('/js/qz-tray.js').catch(function(){
				return loadScript('https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js');
			});
		}
		p.then(function(){
			if(typeof qz === 'undefined') throw new Error('QZ Tray nao encontrado neste totem');
			qz.security.setCertificatePromise(function(resolve, reject){
				fetch('/qz/digital-certificate.txt?v=' + Date.now(), {credentials:'same-origin', cache:'no-store'})
					.then(function(r){ if(!r.ok) throw new Error('cert '+r.status); return r.text(); })
					.then(resolve).catch(reject);
			});
			try{ qz.security.setSignatureAlgorithm('SHA512'); }catch(e){}
			qz.security.setSignaturePromise(function(toSign){
				return function(resolve, reject){
					var body = 'request=' + encodeURIComponent(toSign);
					if(typeof tk !== 'undefined') body += '&_token=' + encodeURIComponent(tk);
					fetch('/qz/sign', {
						method:'POST',
						credentials:'same-origin',
						headers:{
							'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8',
							'X-CSRF-TOKEN': (typeof tk!=='undefined'?tk:''),
							'X-Requested-With':'XMLHttpRequest',
							'Accept':'text/plain'
						},
						body: body
					}).then(function(r){ return r.text().then(function(t){ if(!r.ok) throw new Error('sign '+r.status); return t; }); })
					.then(resolve).catch(reject);
				};
			});
			var url = window.location.origin + '/atendimento/print/' + pedidoId + '?raw=1';
			return fetch(url, { credentials:'same-origin', cache:'no-store', headers:{'Accept':'text/plain'} })
				.then(function(r){ if(!r.ok) throw new Error('ticket HTTP '+r.status); return r.text(); })
				.then(function(text){ return printRaw(text); });
		}).then(function(){
			setStatus('');
		}).catch(function(e){
			setStatus('Falha impressao: ' + (e && e.message ? e.message : e));
		});
	}

	if(document.readyState === 'complete') run();
	else window.addEventListener('load', run);
})();
</script>
@endsection
