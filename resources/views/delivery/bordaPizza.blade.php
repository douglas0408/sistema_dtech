@extends('delivery.default')
@section('content')
<style>
.passo{max-width:720px;margin:0 auto;}
.passo-item{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px solid #e6e6e6;border-radius:10px;padding:12px 14px;margin:0 0 8px;background:#fff;cursor:pointer;}
.passo-item.ativo{border-color:#c0392b;background:#fff6f6;}
.passo-nome{font-weight:700;font-size:16px;}
.passo-preco{font-weight:700;white-space:nowrap;}
</style>
<div class="container py-4 passo">
	<h3 class="mb-1">Borda</h3>
	<p class="mb-2">
		@foreach($saboresIncluidos as $s)
		{{ $s->produto->nome ?? '' }}@if(!$loop->last) · @endif
		@endforeach
	</p>
	<p>Pizza: <strong>R$ {{ number_format($maiorValor, 2, ',', '.') }}</strong></p>
	<p style="color:#666;">Escolha uma borda deste tamanho, ou siga sem borda.</p>

	<form method="get" action="/pizza/adicionais" id="form-borda">
		<input type="hidden" name="passo" value="final">
		<label class="passo-item ativo">
			<span>
				<input type="radio" name="borda_id" value="0" data-valor="0" checked onchange="somaBorda()">
				<span class="passo-nome">Sem borda</span>
			</span>
			<span class="passo-preco">R$ 0,00</span>
		</label>
		@foreach($bordas as $b)
		<label class="passo-item">
			<span>
				<input type="radio" name="borda_id" value="{{ $b->complemento_id }}" data-valor="{{ $b->valor }}" onchange="somaBorda()">
				<span class="passo-nome">{{ optional($b->complemento)->nome() }}</span>
			</span>
			<span class="passo-preco">R$ {{ number_format($b->valor, 2, ',', '.') }}</span>
		</label>
		@endforeach

		<div class="form-group mt-3">
			<label>Quantidade</label>
			<input type="number" name="quantidade" value="1" min="1" class="form-control" onchange="somaBorda()">
		</div>
		<div class="form-group">
			<label>Observação</label>
			<input type="text" name="observacao" class="form-control" placeholder="Opcional">
		</div>
		<button type="submit" class="btn btn-success btn-lg btn-block">
			Adicionar ao carrinho <strong id="total-borda">R$ {{ number_format($maiorValor, 2, ',', '.') }}</strong>
		</button>
	</form>
</div>
<script>
function somaBorda(){
	var base = {{ (float)$maiorValor }};
	var extra = 0;
	document.querySelectorAll('#form-borda input[type=radio]').forEach(function(el){
		var box = el.closest('.passo-item');
		if(el.checked){
			box.classList.add('ativo');
			extra = parseFloat(el.getAttribute('data-valor') || '0');
		}else{
			box.classList.remove('ativo');
		}
	});
	var qtd = parseInt(document.querySelector('#form-borda [name=quantidade]').value || '1', 10) || 1;
	var total = (base + extra) * qtd;
	document.getElementById('total-borda').textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
}
</script>
@endsection
