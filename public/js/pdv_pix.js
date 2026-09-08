(function(){
	var CFG = { loaded:false, mp_ok:false, pix_qrcode:0, pix_timeout_seg:120 };
	var busy = false, timer = null, poll = null, paymentId = null, remain = 0;

	function csrf(){
		var m = document.querySelector('meta[name="csrf-token"]');
		if(m && m.content) return m.content;
		var i = document.querySelector('input[name="_token"], #_token');
		return i ? (i.value || '') : '';
	}
	function loadCfg(){
		return fetch('/frenteCaixa/pix/config', {credentials:'same-origin'})
			.then(function(r){ return r.json(); })
			.then(function(j){
				CFG.loaded = true;
				CFG.mp_ok = !!j.mp_ok;
				CFG.pix_qrcode = parseInt(j.pix_qrcode||0,10);
				CFG.pix_timeout_seg = parseInt(j.pix_timeout_seg||120,10);
				return CFG;
			}).catch(function(){ CFG.loaded = true; return CFG; });
	}
	function isPix(tipo, nome){
		var t = String(tipo||'');
		var n = String(nome||'').toLowerCase();
		return t === '17' || n.indexOf('pix') >= 0;
	}
	function closeOv(){
		var el = document.getElementById('pdv-pix-ov');
		if(el) el.parentNode.removeChild(el);
		if(timer){ clearInterval(timer); timer = null; }
		if(poll){ clearInterval(poll); poll = null; }
		busy = false;
	}
	function showOv(data){
		closeOv();
		var ov = document.createElement('div');
		ov.id = 'pdv-pix-ov';
		ov.className = 'pdv-pix-ov';
		var img = data.qr_code_base64
			? '<img alt="QR PIX" src="data:image/png;base64,'+data.qr_code_base64+'">'
			: '<div style="padding:40px;color:#7E8299">QR indisponivel</div>';
		ov.innerHTML = '<div class="pdv-pix-box">'
			+'<h4>PIX — Mercado Pago</h4>'
			+'<div class="val">R$ '+Number(data.valor).toFixed(2).replace('.',',')+'</div>'
			+ img
			+'<div class="time" id="pdv-pix-time"></div>'
			+'<div class="copia">'+(data.qr_code||'')+'</div>'
			+'<button type="button" class="btn btn-light-danger" id="pdv-pix-cancel">Cancelar PIX</button>'
			+'</div>';
		document.body.appendChild(ov);
		document.getElementById('pdv-pix-cancel').onclick = function(){ cancelPay('cancelado'); };
	}
	function tick(){
		remain -= 1;
		var el = document.getElementById('pdv-pix-time');
		if(el) el.textContent = remain > 0 ? ('Aguardando pagamento: '+remain+'s') : 'Tempo esgotado';
		if(remain <= 0){ cancelPay('timeout'); }
	}
	function consultar(onApproved){
		if(!paymentId) return;
		fetch('/frenteCaixa/pix/status/'+encodeURIComponent(paymentId), {credentials:'same-origin'})
			.then(function(r){ return r.json(); })
			.then(function(j){
				var st = String(j.status||'');
				if(st === 'approved'){ onApproved(); }
				if(st === 'cancelled' || st === 'rejected'){ cancelPay(st); }
			}).catch(function(){});
	}
	function cancelPay(why){
		var id = paymentId;
		paymentId = null;
		closeOv();
		if(id){
			fetch('/frenteCaixa/pix/cancelar/'+encodeURIComponent(id), {
				method:'POST',
				credentials:'same-origin',
				headers:{'X-CSRF-TOKEN':csrf(),'Accept':'application/json'}
			}).catch(function(){});
		}
		if(typeof swal === 'function'){
			swal('PIX', why === 'timeout' ? 'Tempo esgotado. Pagamento PIX cancelado.' : 'Pagamento PIX cancelado.', 'warning');
		}
	}
	function cobrar(tipo, nome, orig){
		if(busy) return;
		if(!CFG.mp_ok){
			if(typeof swal === 'function') swal('PIX', 'Configure MERCADOPAGO_ACCESS_TOKEN no .env', 'warning');
			return;
		}
		function moneyOf(v){
			if(typeof pdvParseMoney === 'function') return pdvParseMoney(v||'');
			v=String(v||'').replace(/R\$\s?/g,'').replace(/\./g,'').replace(',','.');
			var n=parseFloat(v); return isNaN(n)?0:n;
		}
		var rest = typeof pdvRestante === 'function' ? pdvRestante() : 0;
		var total = typeof pdvTotalLiquido === 'function' ? pdvTotalLiquido() : 0;
		if(total <= 0){
			total = moneyOf(($('#total-venda').text()||$('#total_venda').text()||''));
		}
		var valor = moneyOf($('#pdv-pay-valor').val()||'');
		if(valor <= 0) valor = rest > 0 ? rest : total;
		if(valor <= 0){
			if(typeof swal === 'function') swal('Atenção', 'Informe um valor para o PIX.', 'warning');
			return;
		}
		if(rest > 0 && valor > rest + 0.009) valor = rest;
		busy = true;
		fetch('/frenteCaixa/pix/criar', {
			method:'POST',
			credentials:'same-origin',
			headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf(),'Accept':'application/json'},
			body: JSON.stringify({valor: valor, transaction_amount: valor})
		}).then(function(r){ return r.json().then(function(j){ return {ok:r.ok, j:j}; }); })
		.then(function(pack){
			if(!pack.ok || !pack.j.payment_id){
				busy = false;
				throw new Error(pack.j.erro || 'Falha ao gerar PIX');
			}
			paymentId = pack.j.payment_id;
			pack.j.valor = valor;
			showOv(pack.j);
			remain = CFG.pix_timeout_seg || 120;
			tick();
			timer = setInterval(tick, 1000);
			poll = setInterval(function(){
				consultar(function(){
					if(timer) clearInterval(timer);
					if(poll) clearInterval(poll);
					closeOv();
					busy = false;
					if($('#pdv-pay-valor').length) $('#pdv-pay-valor').val(valor.toFixed(2).replace('.',','));
					orig.call(null, tipo, nome);
				});
			}, 2500);
		}).catch(function(err){
			busy = false;
			closeOv();
			if(typeof swal === 'function') swal('PIX', err.message || String(err), 'error');
		});
	}

	function cleanupPixRow(){
		document.querySelectorAll('.fp-pix-extra').forEach(function(el){
			if(el.parentNode) el.parentNode.removeChild(el);
		});
	}

	function hookPdv(){
		if(typeof window.pdvAddPagamento !== 'function') return;
		if(window.pdvAddPagamento._pixOk) return;
		var orig = window.pdvAddPagamento;
		window.pdvAddPagamento = function(tipo, nome){
			if(isPix(tipo, nome) && CFG.pix_qrcode && CFG.mp_ok){
				return cobrar(tipo, nome, orig);
			}
			return orig.apply(this, arguments);
		};
		window.pdvAddPagamento._pixOk = true;
	}

	function init(){
		loadCfg().then(function(){
			hookPdv();
			/* enhanceConfig removido da linha da tabela */ cleanupPixRow();
		});
	}
	if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
	setTimeout(init, 600);
})();
