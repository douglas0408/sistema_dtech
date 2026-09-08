@extends('auto_atendimento.default')
@section('content')
@php
	$prod = $produto ?? null;
	$nome = ($prod && $prod->produto) ? $prod->produto->nome : 'Item';
	$aaMoney = function($v){
		if($v === null || $v === '') return 0.0;
		if(is_numeric($v)) return (float)$v;
		$v = preg_replace('/[^0-9,\.\-]/', '', str_replace(['R$',' '], '', (string)$v));
		if(strpos($v, ',') !== false && strpos($v, '.') !== false){
			$v = str_replace('.', '', $v);
			$v = str_replace(',', '.', $v);
		}else{
			$v = str_replace(',', '.', $v);
		}
		return (float)$v;
	};
	$valor = $aaMoney($prod->valor ?? 0);
	if($valor <= 0 && $prod && $prod->produto){
		$valor = $aaMoney($prod->produto->valor_venda ?? ($prod->produto->valor ?? 0));
	}
	if($valor <= 0 && $prod){
		$valor = $aaMoney($prod->valor1 ?? $prod->preco ?? $prod->valor_delivery ?? 0);
	}
		if(isset($valorBase) && (float)$valorBase > 0){
		$valor = (float)$valorBase;
	}
	$listaAd = $adicionais ?? collect();
@endphp
<style>
	.aa-add-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:stretch}
	@media (max-width:800px){.aa-add-grid{grid-template-columns:1fr}}
	.aa-add-grid .aa-card{height:100%;margin:0}
	.aa-add-list{max-height:52vh;overflow:auto}
	.aa-add-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #f1f5f9;font-size:1.02rem;font-weight:600}
	.aa-add-row:last-child{border-bottom:0}
</style>
<div class="aa-main">
	<a href="javascript:history.back()" class="aa-btn aa-btn-ghost" style="margin-bottom:14px"><i class="fa fa-arrow-left"></i> Voltar</a>

	<div class="aa-add-grid">
		<div class="aa-card">
			<h2 style="margin:0 0 8px;font-weight:800;font-size:1.35rem">{{ $nome }}</h2>
			<div style="font-size:1.45rem;font-weight:800;color:#16a34a;margin-bottom:16px">
				R$ <span id="valor_exib">{{ number_format($valor, 2, ',', '.') }}</span>
			</div>
			<input type="hidden" id="produto_id" value="{{ $prod->id ?? '' }}">
			<input type="hidden" id="valor" value="{{ number_format($valor, 2, '.', '') }}">
			<input type="hidden" id="total_init" value="{{ number_format($valor, 2, '.', '') }}">
			<script>
				var VALOR_REAL = {{ json_encode($valor) }};
				if (typeof VALOR_REAL !== 'number' || isNaN(VALOR_REAL)) VALOR_REAL = 0;
				var HAS_REMOVER = {{ !empty($itensRemover) ? 'true' : 'false' }};
				var PRODUTO_AA_ID = {{ (int)($prod->id ?? 0) }};
			</script>
			<label style="font-weight:800;display:block;margin-bottom:8px">Quantidade</label>
			<input type="number" id="quantidade" value="1" min="1" step="1"
				style="width:100%;padding:14px;font-size:1.15rem;font-weight:700;border:2px solid #e2e8f0;border-radius:14px">
			<label style="font-weight:800;display:block;margin:14px 0 8px">Observação</label>
			<input type="text" id="observacao" placeholder="Ex: sem cebola"
				style="width:100%;padding:14px;font-size:1.05rem;border:2px solid #e2e8f0;border-radius:14px">
		</div>

		<div class="aa-card">
			<h3 style="font-weight:800;margin:0 0 10px">Adicionais</h3>
			@if($listaAd && count($listaAd))
				<div class="aa-add-list">
					@foreach($listaAd as $a)
						@php
							$tipoLa = strtolower((string)($a->tipo ?? ''));
							$comp = $a->complemento ?? null;
							if(!$comp) continue;
							$tipoComp = strtolower((string)($comp->tipo ?? ''));
							if($tipoLa === 'remover' || $tipoComp === 'remover') continue;
							$aid = $comp->id;
							$anome = method_exists($comp, 'nome') ? $comp->nome() : ($comp->nome ?? '');
							$aval = (float) ($comp->valor ?? 0);
						@endphp
						<label class="aa-add-row">
							<input type="checkbox" class="adicional-check" data-id="{{ $aid }}" data-valor="{{ number_format((float)$aval, 2, '.', '') }}" style="width:22px;height:22px">
							<span style="flex:1">{{ $anome }}</span>
							@if($aval > 0)
								<span style="color:#16a34a;font-weight:800;white-space:nowrap">+ R$ {{ number_format($aval, 2, ',', '.') }}</span>
							@endif
						</label>
					@endforeach
				</div>
			@else
				<p style="color:#64748b;font-weight:600;margin:0">Este item não possui adicionais.</p>
			@endif
		</div>
	</div>

	<button type="button" id="btn-add-item" class="aa-btn aa-btn-xl aa-btn-primary" style="margin-top:16px">
		Adicionar ao pedido — R$ <strong id="valor_total">{{ number_format($valor, 2, ',', '.') }}</strong>
	</button>
</div>
<div id="content"></div>
<div id="anime" style="display:none"></div>
@endsection

@section('scripts')
<script>
(function(){
	if (typeof VALOR_REAL !== 'number' || isNaN(VALOR_REAL) || VALOR_REAL <= 0) {
		VALOR_REAL = parseFloat(document.getElementById('valor').value) || parseFloat(document.getElementById('total_init').value) || 0;
	}
	window.adicionais = [];

	function sync(){
		window.adicionais = [];
		var extra = 0;
		document.querySelectorAll('.adicional-check:checked').forEach(function(el){
			var id = el.getAttribute('data-id');
			var raw = (el.getAttribute('data-valor') || '0').toString().replace('R$','').replace(/\s/g,'');
			if(raw.indexOf(',') >= 0){ raw = raw.replace(/\./g,'').replace(',', '.'); }
			var v = parseFloat(raw);
			if (isNaN(v)) v = 0;
			window.adicionais.push({id: id});
			extra += v;
		});
		var q = parseFloat(document.getElementById('quantidade').value) || 1;
		if (q < 1) q = 1;
		var total = (VALOR_REAL + extra) * q;
		if (isNaN(total)) total = 0;
		var fmt = total.toFixed(2).replace('.', ',');
		var el1 = document.getElementById('valor_exib');
		var el2 = document.getElementById('valor_total');
		if (el1) el1.textContent = fmt;
		if (el2) el2.textContent = fmt;
	}

	document.addEventListener('change', function(e){
		if (e.target && (e.target.classList.contains('adicional-check') || e.target.id === 'quantidade')) sync();
	});
	document.addEventListener('input', function(e){
		if (e.target && e.target.id === 'quantidade') sync();
	});

	function adicionarItem(){
		var quantidade = document.getElementById('quantidade').value;
		if (!quantidade || parseFloat(quantidade) < 1) {
			if (window.swal) swal('Erro', 'Informe a quantidade', 'error');
			return;
		}
		sync();
		var payload = {
			_token: (typeof tk !== 'undefined' ? tk : ''),
			produto_id: document.getElementById('produto_id').value,
			adicionais: window.adicionais,
			quantidade: quantidade,
			observacao: document.getElementById('observacao').value || '',
			valor: VALOR_REAL
		};
		var url = (typeof path !== 'undefined' ? path : '/') + 'atendimento/addProd';
		if (HAS_REMOVER) {
			try { sessionStorage.setItem('aa_pendente_item', JSON.stringify(payload)); } catch(e){}
			location.href = (typeof path !== 'undefined' ? path : '/') + 'atendimento/retirar/' + PRODUTO_AA_ID;
			return;
		}
		if (window.jQuery) {
			jQuery.post(url, payload)
			.done(function(){
				if (window.swal) {
					swal('Sucesso!', 'Item adicionado :)', 'success').then(function(){
						location.href = (typeof path !== 'undefined' ? path : '/') + 'atendimento';
					});
				} else {
					location.href = (typeof path !== 'undefined' ? path : '/') + 'atendimento';
				}
			})
			.fail(function(err){
				var msg = 'Falha ao adicionar';
				try {
					if (err.responseJSON) msg = typeof err.responseJSON === 'string' ? err.responseJSON : (err.responseJSON.message || msg);
				} catch(e){}
				if (err.status === 401 || err.status === 404) {
					if (window.swal) swal('Atenção!', msg, 'warning').then(function(){
						location.href = (typeof path !== 'undefined' ? path : '/') + 'atendimento';
					});
					else location.href = (typeof path !== 'undefined' ? path : '/') + 'atendimento';
				} else {
					if (window.swal) swal('Erro', msg, 'error');
					else alert(msg);
				}
			});
		}
	}

	window.adicionar = adicionarItem;
	var btn = document.getElementById('btn-add-item');
	if (btn) btn.addEventListener('click', function(e){ e.preventDefault(); adicionarItem(); });
	sync();
})();
</script>
@endsection
