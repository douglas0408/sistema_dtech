@extends('delivery.default')
@section('content')

<style>
.acomp-wrap{max-width:920px;margin:0 auto;}
.acomp-hero{
	background:linear-gradient(135deg,#fff 0%,#f8f9fc 100%);
	border:1px solid #eee;border-radius:16px;padding:20px 22px;margin-bottom:20px;
	box-shadow:0 6px 20px rgba(0,0,0,.04);
}
.acomp-hero h3{font-size:20px;font-weight:800;color:#1a1a2e;margin:0 0 8px;text-transform:none;}
.acomp-hero .msg{font-size:15px;color:#4a5568;margin:0 0 10px;line-height:1.45;}
.acomp-hero .produto-nome{font-weight:800;color:#e74c3c;}
.acomp-hero .meta{font-size:13px;color:#6c757d;margin:0;}
.acomp-hero .preco{font-size:22px;font-weight:800;color:#e74c3c;margin-top:8px;}
.acomp-cat{border:1px solid #eee;border-radius:14px;margin-bottom:14px;overflow:hidden;background:#fff;}
.acomp-cat .cat-head{
	padding:12px 16px;background:#f8f9fc;font-weight:800;font-size:15px;color:#1a1a2e;
	border-bottom:1px solid #eee;display:flex;justify-content:space-between;align-items:center;
}
.acomp-cat .cat-head small{font-weight:600;color:#7E8299;font-size:12px;}
.acomp-item{
	display:flex;align-items:center;justify-content:space-between;gap:12px;
	padding:12px 16px;border-bottom:1px solid #f1f3f8;
}
.acomp-item:last-child{border-bottom:none;}
.acomp-item .info{flex:1;min-width:0;}
.acomp-item .nome{font-weight:700;font-size:14px;color:#1a1a2e;margin:0;}
.acomp-item .valor{font-size:13px;font-weight:700;color:#e74c3c;margin:2px 0 0;}
.acomp-item .limite{font-size:11px;color:#7E8299;margin-top:2px;}
.qty-box{display:inline-flex;align-items:center;border:1.5px solid #E4E8F0;border-radius:10px;overflow:hidden;background:#fff;}
.qty-box button{
	width:36px;height:36px;border:none;background:#F8F9FC;font-size:18px;font-weight:700;
	color:#3699FF;cursor:pointer;line-height:1;
}
.qty-box button:disabled{opacity:.35;cursor:not-allowed;}
.qty-box input{
	width:42px;height:36px;border:none;border-left:1px solid #E4E8F0;border-right:1px solid #E4E8F0;
	text-align:center;font-weight:800;font-size:14px;color:#1a1a2e;padding:0;
}
.acomp-footer{
	position:sticky;bottom:0;background:rgba(255,255,255,.97);border-top:1px solid #eee;
	padding:14px 0 8px;margin-top:18px;z-index:5;
}
.acomp-footer .row-fields{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:10px;}
.acomp-footer .field{flex:1 1 140px;}
.acomp-footer label{font-size:12px;font-weight:700;color:#7E8299;margin-bottom:4px;display:block;}
.acomp-footer input{border-radius:10px!important;border:1.5px solid #E4E8F0!important;min-height:42px;}
.btn-add-cart{
	width:100%;border:none;border-radius:12px;padding:14px 18px;font-weight:800;font-size:16px;
	background:linear-gradient(135deg,#FFA800,#F1A000);color:#fff;
	box-shadow:0 8px 20px rgba(255,168,0,.35);cursor:pointer;
}
.btn-add-cart:hover{filter:brightness(1.05);}
.empty-add{text-align:center;padding:24px;color:#999;font-weight:600;}
</style>

<div class="row" id="anime" style="display: none;">
	<div class="col s8 offset-s2">
		<lottie-player src="/anime/success.json" background="transparent" speed="0.8" style="width: 100%; height: auto;" autoplay></lottie-player>
	</div>
</div>

<div class="row" id="content" style="display: block;">
	<section class="portfolio py-4">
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
					<p class="msg">Você pode adicionar no seu item, alguns adicionais listados abaixo.</p>
					<h3>Produto: <span class="produto-nome">{{$produto->produto->nome}}</span></h3>
					@if($produto->descricao)
					<p class="meta"><strong>Descrição:</strong> {{$produto->descricao}}</p>
					@endif
					@if($produto->ingredientes)
					<p class="meta"><strong>Ingredientes:</strong> {{$produto->ingredientes}}</p>
					@endif
					<div class="preco">R$ <span id="valor_produto_txt">{{ number_format($produto->valor, 2, ',', '.') }}</span></div>
				</div>

				@if(count($adicionais) > 0)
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
									<p class="valor" style="color:#0BB783;">Grátis</p>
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
				@else
					<div class="empty-add">Esta categoria de produto não possui adicionais</div>
				@endif

				<div class="acomp-footer">
					<div class="row-fields">
						<div class="field" style="max-width:160px;">
							<label>Quantidade do item</label>
							<input type="number" class="form-control" value="1" min="1" id="quantidade">
						</div>
						<div class="field">
							<label>Observação</label>
							<input type="text" class="form-control" id="observacao" placeholder="Ex: sem cebola, ponto da carne...">
						</div>
					</div>
					<button onclick="adicionar()" type="button" class="btn-add-cart">
						<span class="fa fa-cart-plus mr-2"></span> ADICIONAR R$ <strong id="valor_total">{{ number_format($produto->valor, 2, ',', '.') }}</strong>
					</button>
				</div>
			</div>
		</div>
	</section>
</div>
@endsection
