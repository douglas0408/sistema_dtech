@extends('delivery.default')
@section('content')
<style>
.passo{max-width:720px;margin:0 auto;}
.passo-item{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px solid #e6e6e6;border-radius:10px;padding:12px 14px;margin:0 0 8px;background:#fff;cursor:pointer;}
.passo-item.ativo{border-color:#28a745;background:#f4fff6;}
.passo-nome{font-weight:700;font-size:16px;}
.passo-preco{font-weight:700;white-space:nowrap;}
</style>
<div class="container py-4 passo">
	<h3 class="mb-1">Adicionais</h3>
	<p class="mb-2">
		@foreach($saboresIncluidos as $s)
		{{ $s->produto->nome ?? '' }}@if(!$loop->last) · @endif
		@endforeach
	</p>
	<p>Pizza: <strong>R$ {{ number_format($maiorValor, 2, ',', '.') }}</strong></p>
	<p style="color:#666;">Marque só o que quiser. Se não quiser nenhum, é só continuar.</p>

	<form method="get" action="/pizza/adicionais" id="form-adicionais">
		<input type="hidden" name="passo" value="{{ !empty($temBorda) ? 'seguir' : 'final' }}">
		@foreach($adicionais as $a)
		<label class="passo-item">
			<span>
				<input type="checkbox" name="adicionais[]" value="{{ $a->complemento_id }}" data-valor="{{ $a->complemento->valor }}" onchange="somaAdicional()">
				<span class="passo-nome">{{ $a->complemento->nome() }}</span>
			</span>
			<span class="passo-preco">R$ {{ number_format($a->complemento->valor, 2, ',', '.') }}</span>
		</label>
		@endforeach

		@if(empty($temBorda))
		<div class="form-group mt-3">
			<label>Quantidade</label>
			<input type="number" name="quantidade" value="1" min="1" class="form-control">
		</div>
		<div class="form-group">
			<label>Observação</label>
			<input type="text" name="observacao" class="form-control" placeholder="Opcional">
		</div>
		@endif

		<button type="submit" class="btn btn-success btn-lg btn-block mt-3">
			@if(!empty($temBorda)) Escolher Borda @else Adicionar ao carrinho @endif
			<strong id="total-passo">R$ {{ number_format($maiorValor, 2, ',', '.') }}</strong>
		</button>
	</form>
</div>
<script>
function somaAdicional(){
	var base = {{ (float)$maiorValor }};
	var extra = 0;
	document.querySelectorAll('#form-adicionais input[type=checkbox]:checked').forEach(function(el){
		el.closest('.passo-item').classList.add('ativo');
		extra += parseFloat(el.getAttribute('data-valor') || '0');
	});
	document.querySelectorAll('#form-adicionais input[type=checkbox]:not(:checked)').forEach(function(el){
		el.closest('.passo-item').classList.remove('ativo');
	});
	var qtd = 1;
	var q = document.querySelector('#form-adicionais [name=quantidade]');
	if(q) qtd = parseInt(q.value || '1', 10) || 1;
	var total = (base + extra) * qtd;
	document.getElementById('total-passo').textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
}
</script>
@endsection
