@extends('delivery.default')
@section('content')
@php
	$prod = $produto;
	$nomeProd = $prod->produto->nome ?? ($prod->nome ?? 'Produto');
	$valorBase = (float) ($prod->valor ?? 0);
	$imgProd = (isset($prod->galeria) && count($prod->galeria) > 0)
		? '/imagens_produtos/'.$prod->galeria[0]->path
		: '/imagens/sem-imagem.png';
	$itensPorCat = [];
	try {
		foreach (($adicionais ?? []) as $la) {
			if (($la->tipo ?? 'adicional') === 'remover') continue;
			$comp = null;
			try { $comp = $la->complemento; } catch (\Throwable $e) {}
			if (!$comp && !empty($la->complemento_id)) {
				$comp = \App\Models\ComplementoDelivery::with('categoria')->find($la->complemento_id);
			}
			if (!$comp) continue;
			$catId = (int) ($comp->categoria_id ?? 0);
			$catNome = 'Adicionais';
			try {
				if ($comp->categoria) $catNome = $comp->categoria->nome ?? $catNome;
			} catch (\Throwable $e) {}
			$nomeC = $comp->nome ?? '';
			if (method_exists($comp, 'nome')) {
				try { $nomeC = $comp->nome(); } catch (\Throwable $e) {}
			}
			$min = (int) ($la->quantidade_minima ?? $comp->quantidade_minima ?? 0);
			$max = (int) ($la->quantidade_maxima ?? $comp->quantidade_maxima ?? 0);
			if ($max <= 0) $max = 10;
			if ($max < $min) $max = $min;
			if (!isset($itensPorCat[$catId])) {
				$itensPorCat[$catId] = ['nome' => $catNome, 'limite' => null, 'itens' => []];
				try {
					if ($comp->categoria && isset($comp->categoria->limite_escolha)) {
						$itensPorCat[$catId]['limite'] = $comp->categoria->limite_escolha;
					}
				} catch (\Throwable $e) {}
			}
			$itensPorCat[$catId]['itens'][] = [
				'id' => (int) $comp->id,
				'nome' => (string) $nomeC,
				'valor' => (float) ($comp->valor ?? 0),
				'min' => $min,
				'max' => $max,
				'categoria_id' => $catId,
			];
		}
	} catch (\Throwable $e) {}
	$temAdicionais = count($itensPorCat) > 0;
	$hasRemocoes = false;
	try {
		$hasRemocoes = \App\Models\ListaComplementoDelivery::where('produto_id', $prod->id)->where('tipo','remover')->exists();
		if (!$hasRemocoes) {
			$hasRemocoes = \App\Models\ProdutoDeliveryItemRemover::where('produto_delivery_id', $prod->id)->exists();
		}
	} catch (\Throwable $e) { $hasRemocoes = false; }
@endphp
<style>
.acomp-page{
	max-width: 560px;
	margin: 0 auto;
	padding: 12px 14px 28px;
}
.acomp-card-prod{
	background: #fff;
	border-radius: 18px;
	overflow: hidden;
	box-shadow: 0 6px 24px rgba(0,0,0,.08);
	margin-bottom: 16px;
	text-align: center;
}
.acomp-card-prod .foto{
	width: 100%;
	aspect-ratio: 16/10;
	object-fit: cover;
	display: block;
	background: #f0f2f5;
}
.acomp-card-prod .info{
	padding: 14px 16px 16px;
}
.acomp-card-prod .nome{
	margin: 0 0 6px;
	font-size: 1.25rem;
	font-weight: 900;
	color: #1a1a2e;
	line-height: 1.25;
}
.acomp-card-prod .preco{
	font-size: 1.35rem;
	font-weight: 900;
	color: #e74c3c;
}
.acomp-section-title{
	text-align: center;
	font-size: 1rem;
	font-weight: 800;
	color: #3F4254;
	margin: 8px 0 12px;
	text-transform: uppercase;
	letter-spacing: .3px;
}
.btn-show-adicionais{
	width: 100%;
	border: 2px dashed #B5B5C3;
	border-radius: 14px;
	padding: 16px;
	background: #F8F9FC;
	font-weight: 800;
	font-size: 15px;
	color: #3F4254;
	margin-bottom: 12px;
	cursor: pointer;
}
.btn-show-adicionais:active{ background:#EEF6FF; border-color:#3699FF; color:#3699FF; }
#adicionais-box{ display:none; }
#adicionais-box.show{ display:block; }
.acomp-cat{
	border: 1.5px solid #E8ECF3;
	border-radius: 14px;
	margin-bottom: 12px;
	background: #fff;
	overflow: hidden;
}
.acomp-cat .cat-head{
	padding: 12px 14px;
	background: #F8F9FC;
	font-weight: 800;
	font-size: 15px;
	border-bottom: 1px solid #EEF1F6;
	display: flex;
	justify-content: space-between;
	align-items: center;
}
.acomp-cat .cat-head small{ color:#8950FC; font-weight:700; }
.acomp-item{
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	padding: 12px 14px;
	border-bottom: 1px solid #F1F3F8;
}
.acomp-item:last-child{ border-bottom: none; }
.acomp-item .nome{ font-weight: 800; font-size: 16px; margin: 0; color:#1a1a2e; }
.acomp-item .valor{ font-weight: 800; color:#e74c3c; margin: 2px 0 0; font-size:14px; }
.acomp-item .valor.gratis{ color:#0BB783; }
.qty-box{
	display: inline-flex;
	align-items: center;
	border: 1.5px solid #E4E8F0;
	border-radius: 12px;
	overflow: hidden;
	flex-shrink: 0;
}
.qty-box button{
	width: 48px;
	height: 48px;
	border: none;
	background: #F3F6F9;
	font-size: 24px;
	font-weight: 700;
	color: #3699FF;
	cursor: pointer;
	line-height: 1;
}
.qty-box input{
	width: 48px;
	height: 48px;
	border: none;
	border-left: 1px solid #E4E8F0;
	border-right: 1px solid #E4E8F0;
	text-align: center;
	font-weight: 800;
	font-size: 17px;
	padding: 0;
}
.acomp-footer{
	margin-top: 16px;
	background: #fff;
	border: 1.5px solid #E8ECF3;
	border-radius: 16px;
	padding: 16px;
	box-shadow: 0 4px 16px rgba(0,0,0,.05);
}
.acomp-footer label{
	display: block;
	font-weight: 700;
	font-size: 13px;
	color: #5E6278;
	margin-bottom: 4px;
}
.acomp-footer .form-control{
	height: 48px;
	border-radius: 12px;
	font-size: 16px;
	margin-bottom: 12px;
	border: 1.5px solid #E4E8F0;
}
.btn-add-cart{
	width: 100%;
	margin-top: 4px;
	padding: 18px 16px;
	border: none;
	border-radius: 14px;
	background: linear-gradient(135deg, #0BB783, #09A073);
	color: #fff;
	font-weight: 900;
	font-size: 17px;
	letter-spacing: .3px;
	box-shadow: 0 6px 18px rgba(11,183,131,.35);
	cursor: pointer;
}
.btn-add-cart:active{ transform: scale(.98); }
.ingredientes{
	margin:6px 0 0;font-size:13px;line-height:1.35;color:#5E6278;font-weight:600;
}
.acomp-card-prod .ingredientes{ color:#5E6278; }

</style>

<div class="acomp-page">
	<input type="hidden" id="produto_id" value="{{ $prod->id }}">
	<input type="hidden" id="_token" value="{{ csrf_token() }}">
	<input type="hidden" id="total_init" value="{{ number_format($valorBase, 2, '.', '') }}">
	<input type="hidden" id="valor_produto" value="{{ number_format($valorBase, 2, '.', '') }}">

	<div class="acomp-card-prod">
		<img class="foto" src="{{ $imgProd }}" alt="{{ $nomeProd }}" loading="lazy">
		<div class="info">
			<h1 class="nome">{{ $nomeProd }}</h1>
			@php $ingredientes = trim((string)($prod->ingredientes ?? '')); @endphp
			@if($ingredientes !== '')
			<p class="ingredientes">{{ $ingredientes }}</p>
			@endif
			<div class="preco">R$ <span id="valor_produto_txt">{{ number_format($valorBase, 2, ',', '.') }}</span></div>
		</div>
	</div>

	@if($temAdicionais)
	<p class="acomp-section-title">Personalize seu pedido</p>
	<button type="button" class="btn-show-adicionais" id="btn-show-adicionais">
		＋ Clique para escolher os adicionais
	</button>
	<div id="adicionais-box">
		@foreach($itensPorCat as $cat)
		<div class="acomp-cat">
			<div class="cat-head">
				<span>{{ $cat['nome'] }}</span>

			</div>
			@foreach($cat['itens'] as $a)
			<div class="acomp-item" data-id="{{ $a['id'] }}" data-valor="{{ $a['valor'] }}" data-min="{{ $a['min'] }}" data-max="{{ $a['max'] }}">
				<div class="info">
					<p class="nome">{{ $a['nome'] }}</p>
					@if($a['valor'] > 0)
					<p class="valor">+ R$ {{ number_format($a['valor'], 2, ',', '.') }}</p>
					@else
					<p class="valor gratis">Grátis</p>
					@endif
				</div>
				<div class="qty-box">
					<button type="button" class="btn-qty-minus" data-id="{{ $a['id'] }}" aria-label="Diminuir">−</button>
					<input type="number" class="qty-input" id="qty_{{ $a['id'] }}" value="{{ $a['min'] > 0 ? $a['min'] : 0 }}" min="0" max="{{ $a['max'] }}" readonly>
					<button type="button" class="btn-qty-plus" data-id="{{ $a['id'] }}" aria-label="Aumentar">+</button>
				</div>
			</div>
			@endforeach
		</div>
		@endforeach
	</div>
	@endif

	<div class="acomp-footer">
		<label>Quantidade</label>
		<input type="number" class="form-control" value="1" min="1" id="quantidade">
		<label>Observação</label>
		<input type="text" class="form-control" id="observacao" placeholder="Ex: sem cebola">
		<button type="button" class="btn-add-cart" id="btn-add-cart" data-next="{{ !empty($hasRemocoes) ? 'retirar' : 'cart' }}">
			<span class="fa fa-cart-plus"></span>
			ADICIONAR R$ <strong id="valor_total">{{ number_format($valorBase, 2, ',', '.') }}</strong>
		</button>
	</div>
</div>

<script>
(function(){
	var VALOR = parseFloat(document.getElementById('valor_produto').value) || 0;
	function fmt(n){ return n.toFixed(2).replace('.', ','); }
	function recalc(){
		var extra = 0;
		document.querySelectorAll('.acomp-item').forEach(function(it){
			var id = it.getAttribute('data-id');
			var v = parseFloat(it.getAttribute('data-valor')) || 0;
			var q = parseInt((document.getElementById('qty_'+id)||{}).value, 10) || 0;
			extra += v * q;
		});
		var qtd = parseFloat(document.getElementById('quantidade').value) || 1;
		var total = (VALOR + extra) * qtd;
		var el = document.getElementById('valor_total');
		if (el) el.textContent = fmt(total);
	}
	document.addEventListener('click', function(e){
		var plus = e.target.closest && e.target.closest('.btn-qty-plus');
		var minus = e.target.closest && e.target.closest('.btn-qty-minus');
		if (plus || minus) {
			var id = (plus||minus).getAttribute('data-id');
			var inp = document.getElementById('qty_'+id);
			if (!inp) return;
			var item = inp.closest('.acomp-item');
			var max = parseInt(item.getAttribute('data-max'),10)||10;
			var min = parseInt(item.getAttribute('data-min'),10)||0;
			var v = parseInt(inp.value,10)||0;
			if (plus) v = Math.min(max, v+1);
			if (minus) v = Math.max(0, v-1);
			inp.value = v;
			recalc();
		}
	});
	var qEl = document.getElementById('quantidade');
	if (qEl) qEl.addEventListener('input', recalc);
	var btnShow = document.getElementById('btn-show-adicionais');
	var box = document.getElementById('adicionais-box');
	if (btnShow && box) {
		btnShow.addEventListener('click', function(){
			box.classList.add('show');
			btnShow.style.display = 'none';
		});
	}
	var btnCart = document.getElementById('btn-add-cart');
	if (btnCart && btnCart.getAttribute('data-next') === 'retirar') {
		btnCart.textContent = 'Continuar';
	}
	document.getElementById('btn-add-cart').addEventListener('click', function(){
		var adicionais = [];
		document.querySelectorAll('.acomp-item').forEach(function(it){
			var id = it.getAttribute('data-id');
			var q = parseInt((document.getElementById('qty_'+id)||{}).value, 10) || 0;
			if (q > 0) adicionais.push({ id: id, quantidade: q });
		});
		var qtd = document.getElementById('quantidade').value || 1;
		var obs = (document.getElementById('observacao') && document.getElementById('observacao').value) || '';
		var next = (document.getElementById('btn-add-cart').getAttribute('data-next') || 'cart');
		if (next === 'retirar') {
			try {
				sessionStorage.setItem('dtech_pendente_item', JSON.stringify({
					produto_id: document.getElementById('produto_id').value,
					quantidade: qtd,
					observacao: obs,
					valor: VALOR,
					adicionais: adicionais
				}));
			} catch(e) {}
			location.href = '/cardapio/retirar/' + document.getElementById('produto_id').value;
			return;
		}
		var body = new FormData();
		body.append('_token', document.getElementById('_token').value);
		body.append('produto_id', document.getElementById('produto_id').value);
		body.append('quantidade', qtd);
		body.append('observacao', obs);
		body.append('valor', VALOR);
		adicionais.forEach(function(a, i){
			body.append('adicionais['+i+'][id]', a.id);
			body.append('adicionais['+i+'][quantidade]', a.quantidade);
		});
		fetch('/carrinho/add', { method:'POST', body: body, credentials:'same-origin', headers:{'X-Requested-With':'XMLHttpRequest'} })
		.then(function(r){
			if (r.ok || r.status === 200) {
				if (window.swal) swal('Sucesso','Item adicionado!','success').then(function(){ location.href='/cardapio'; });
				else { alert('Item adicionado'); location.href='/cardapio'; }
			} else {
				return r.text().then(function(t){
					if (window.swal) swal('Erro', t || 'Falha ao adicionar', 'error');
					else alert(t || 'Falha ao adicionar');
				});
			}
		}).catch(function(){ alert('Falha de rede'); });
	});
	recalc();
})();
</script>
@endsection
