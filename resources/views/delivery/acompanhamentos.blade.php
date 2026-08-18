@extends('delivery.default')
@section('content')

<style>
.acomp-wrap{max-width:720px;margin:0 auto;padding:0 4px;}

/* Frase de efeito */
.acomp-hero{
	background:linear-gradient(135deg,#1a1a2e 0%,#16213e 55%,#0f3460 100%);
	border-radius:16px;padding:18px 16px;margin-bottom:14px;
	box-shadow:0 8px 24px rgba(15,52,96,.25);text-align:center;
}
.acomp-hero .frase{
	margin:0;font-size:18px;font-weight:800;color:#fff;line-height:1.3;
	text-transform:uppercase;letter-spacing:.3px;
}
.acomp-hero .produto-linha{
	margin:10px 0 0;font-size:14px;font-weight:600;color:rgba(255,255,255,.85);
}
.acomp-hero .produto-nome{color:#FFA800;font-weight:800;}
.acomp-hero .preco{
	margin-top:8px;font-size:22px;font-weight:800;color:#fff;
}

/* Categoria */
.acomp-cat{
	border:1px solid #E8ECF3;border-radius:14px;margin-bottom:10px;
	overflow:hidden;background:#fff;
	box-shadow:0 2px 10px rgba(0,0,0,.04);
}
.acomp-cat .cat-head{
	padding:10px 14px;background:#F8F9FC;font-weight:800;font-size:15px;color:#1a1a2e;
	border-bottom:1px solid #EEF1F6;display:flex;justify-content:space-between;align-items:center;
}
.acomp-cat .cat-head small{font-weight:700;color:#8950FC;font-size:12px;}

/* Itens mais próximos e legíveis */
.acomp-item{
	display:flex;align-items:center;justify-content:space-between;gap:10px;
	padding:10px 12px;border-bottom:1px solid #F1F3F8;
}
.acomp-item:last-child{border-bottom:none;}
.acomp-item .info{flex:1;min-width:0;}
.acomp-item .nome{
	font-weight:800;font-size:16px;color:#1a1a2e;margin:0;line-height:1.25;
}
.acomp-item .valor{
	font-size:15px;font-weight:800;color:#e74c3c;margin:2px 0 0;
}
.acomp-item .valor.gratis{color:#0BB783;}
.acomp-item .limite{font-size:11px;color:#A1A5B7;margin-top:1px;font-weight:600;}

/* Controles de quantidade - toque fácil no celular */
.qty-box{
	display:inline-flex;align-items:center;border:1.5px solid #E4E8F0;
	border-radius:12px;overflow:hidden;background:#fff;flex-shrink:0;
}
.qty-box button{
	width:44px;height:44px;border:none;background:#F3F6F9;font-size:22px;font-weight:700;
	color:#3699FF;cursor:pointer;line-height:1;padding:0;
}
.qty-box button:disabled{opacity:.35;cursor:not-allowed;}
.qty-box input{
	width:46px;height:44px;border:none;border-left:1px solid #E4E8F0;border-right:1px solid #E4E8F0;
	text-align:center;font-weight:800;font-size:16px;color:#1a1a2e;padding:0;
	-moz-appearance:textfield;
}
.qty-box input::-webkit-outer-spin-button,
.qty-box input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0;}

/* Rodapé sticky */
.acomp-footer{
	position:sticky;bottom:0;background:rgba(255,255,255,.98);border-top:1px solid #E8ECF3;
	padding:12px 0 10px;margin-top:12px;z-index:20;
	box-shadow:0 -6px 20px rgba(0,0,0,.06);
}
.acomp-footer .row-fields{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px;}
.acomp-footer .field{flex:1 1 120px;}
.acomp-footer label{font-size:12px;font-weight:700;color:#7E8299;margin-bottom:4px;display:block;}
.acomp-footer input{
	border-radius:10px!important;border:1.5px solid #E4E8F0!important;
	min-height:46px;font-size:16px!important;
}
.btn-add-cart{
	width:100%;border:none;border-radius:14px;padding:16px 18px;font-weight:800;font-size:17px;
	background:linear-gradient(135deg,#FFA800,#F1A000);color:#fff;
	box-shadow:0 8px 20px rgba(255,168,0,.35);cursor:pointer;
}
.btn-add-cart:hover{filter:brightness(1.05);}
.empty-add{text-align:center;padding:28px 16px;color:#999;font-weight:700;font-size:15px;}

@media (max-width:575px){
	.acomp-hero{padding:16px 14px;margin-bottom:12px;}
	.acomp-hero .frase{font-size:17px;}
	.acomp-item{padding:9px 10px;}
	.acomp-item .nome{font-size:16px;}
	.acomp-item .valor{font-size:15px;}
	.qty-box button{width:46px;height:46px;font-size:24px;}
	.qty-box input{width:48px;height:46px;font-size:17px;}
	.cat-head{font-size:15px;}
}

/* Toggle adicionais ocultos */
.btn-show-adicionais{
	width:100%;border:2px dashed #B5B5C3;border-radius:14px;padding:16px 14px;
	background:#F8F9FC;color:#3F4254;font-size:15px;font-weight:800;
	cursor:pointer;margin:4px 0 14px;transition:.15s;
	display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-show-adicionais:hover{border-color:#3699FF;color:#3699FF;background:#F3F9FF;}
.btn-show-adicionais .ico{font-size:20px;line-height:1;}
.btn-show-adicionais.hidden{display:none;}
#adicionais-box{display:none;}
#adicionais-box.show{display:block;}

</style>

<div class="row" id="anime" style="display: none;">
	<div class="col s8 offset-s2">
		<lottie-player src="/anime/success.json" background="transparent" speed="0.8" style="width: 100%; height: auto;" autoplay></lottie-player>
	</div>
</div>

<div class="row" id="content" style="display: block;">
	<section class="portfolio py-3">
		<div class="container">
			<div class="acomp-wrap">
				<input type="hidden" id="maximo_adicionais" value="{{$config->maximo_adicionais}}">
				<input type="hidden" id="produto_id" value="{{$produto->id}}">
				<input type="hidden" id="_token" value="{{ csrf_token() }}">
				<input type="hidden" id="total_init" value="{{ $produto->valor }}">
				<input type="hidden" id="valor_produto" value="{{ $produto->valor }}">
				<input type="hidden" value="{{json_encode($adicionais)}}" id="adicionais">
				<input type="hidden" value="{{json_encode($categorias)}}" id="categorias">

				<div class="acomp-hero">
					<p class="frase">CONFIRA SEU ITEM E ADICIONE AO CARRINHO</p>
					<p class="produto-linha">
						Item: <span class="produto-nome">{{ $produto->produto->nome ?? ($produto->nome ?? 'Produto') }}</span>
					</p>
					<div class="preco">R$ <span id="valor_produto_txt">{{ number_format($produto->valor, 2, ',', '.') }}</span></div>
				</div>

				@if(count($adicionais) > 0)
					<button type="button" class="btn-show-adicionais" id="btn-show-adicionais">
						<span class="ico">＋</span>
						<span>Clique aqui para exibir os adicionais</span>
					</button>

					<div id="adicionais-box">
						@foreach($categorias as $key => $c)
						@php
							$itensCat = [];
							foreach($c->adicionais as $a){
								if(in_array($a->id, $adicionaisTemp)) $itensCat[] = $a;
							}
						@endphp
						@if(count($itensCat) > 0)
						<div class="acomp-cat">
							<div class="cat-head">
								<span>{{$c->nome}}</span>
								@if(!empty($c->limite_escolha))
								<small>Até {{$c->limite_escolha}} opção(ões)</small>
								@endif
							</div>
							<div class="cat-body">
								@foreach($itensCat as $a)
								@php
									$min = isset($a->quantidade_minima) ? (int)$a->quantidade_minima : 0;
									$max = isset($a->quantidade_maxima) && (int)$a->quantidade_maxima > 0 ? (int)$a->quantidade_maxima : 10;
									if($max < $min) $max = $min;
								@endphp
								<div class="acomp-item" data-id="{{$a->id}}" data-nome="{{$a->nome}}" data-valor="{{$a->valor}}" data-categoria="{{$a->categoria_id}}" data-min="{{$min}}" data-max="{{$max}}">
									<div class="info">
										<p class="nome">{{$a->nome}}</p>
										@if($a->valor > 0)
										<p class="valor">+ R$ {{ number_format($a->valor, 2, ',', '.') }}</p>
										@else
										<p class="valor gratis">Grátis</p>
										@endif
										@if($max < 99)
										<p class="limite">Mín: {{$min}} · Máx: {{$max}}</p>
										@endif
									</div>
									<div class="qty-box">
										<button type="button" class="btn-qty-minus" data-id="{{$a->id}}" aria-label="Diminuir">−</button>
										<input type="number" class="qty-input" id="qty_{{$a->id}}" value="{{$min > 0 ? $min : 0}}" min="0" max="{{$max}}" readonly>
										<button type="button" class="btn-qty-plus" data-id="{{$a->id}}" aria-label="Aumentar">+</button>
									</div>
								</div>
								@endforeach
							</div>
						</div>
						@endif
						@endforeach
					</div>
				@endif

				<div class="acomp-footer">
					<div class="row-fields">
						<div class="field" style="max-width:140px;">
							<label>Quantidade</label>
							<input type="number" class="form-control" value="1" min="1" id="quantidade">
						</div>
						<div class="field">
							<label>Observação</label>
							<input type="text" class="form-control" id="observacao" placeholder="Ex: sem cebola...">
						</div>
					</div>
					<button onclick="adicionar()" type="button" class="btn-add-cart">
						<span class="fa fa-cart-plus"></span> ADICIONAR R$ <strong id="valor_total">{{ number_format($produto->valor, 2, ',', '.') }}</strong>
					</button>
				</div>
			</div>
		</div>
	</section>
</div>

<script>
(function(){
	var btn = document.getElementById('btn-show-adicionais');
	var box = document.getElementById('adicionais-box');
	if(!btn || !box) return;
	btn.addEventListener('click', function(){
		box.classList.add('show');
		btn.classList.add('hidden');
	});
})();
</script>

@endsection
