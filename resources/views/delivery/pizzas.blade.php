@extends('delivery.default')
@section('content')

<style>
.sabor-linha{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px solid #e3e3e3;border-radius:8px;padding:10px 12px;margin:0 0 6px;background:#fff;}
.sabor-linha.na-pizza{border-color:#28a745;background:#f4fff6;}
.sabor-nome{font-weight:600;font-size:16px;line-height:1.2;}
.sabor-preco{color:#555;font-size:14px;white-space:nowrap;}
.montagem{border:1px solid #ddd;border-radius:10px;padding:12px 14px;margin:8px 0 16px;background:#fff;}
.slot{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 0;border-bottom:1px dashed #eee;}
.slot:last-child{border-bottom:0;}
.slot-vazio{color:#999;}
</style>

<div class="clearfix"></div>


<div class="main-banner-2">

</div>




<section class="portfolio py-5">
	<div class="container py-xl-5 py-lg-3">
		<div class="title-section text-center mb-md-5 mb-4">
			<h3 class="w3ls-title mb-3"><span>Pizzas</span></h3>
			<p class="titile-para-text mx-auto">Selecionado 

				<?php
				$t = '';
				$temp = explode("_", session('tamanho_pizza')['tamanho']);
				if(sizeof($temp) > 1){
					$t = "";
					foreach($temp as $tp){
						$t .= $tp . " ";
					}
				}else{
					$t = session('tamanho_pizza')['tamanho'];
				}
				?>
				{{$t}}

				- 
				{{session('tamanho_pizza')['sabores']}} {{session('tamanho_pizza')['sabores'] == 1 ? 
			'sabor' : 'sabores'}}</p>

		</div>
		<form action="/pizza/pesquisa" method="get">
			<div class="row">
				<div class="col-lg-12 form-group">
					<input type="text" class="form-control" name="pesquisa" placeholder="Pesquisar sabor" required="">
				</div>
				<input type="hidden" name="link" value="{{$_SERVER['REQUEST_URI']}}">
			</div>
			<button type="submit" class="btn submit-contact-main"><span class="fa fa-search mr-2"></span> Buscar</button>
		</form>
		<br>

		@php
			if (!function_exists('nomeSaborLista')) {
				function nomeSaborLista($nome){
					$nome = trim((string)$nome);
					$nome = preg_replace('/^\s*pizzas?\s+de\s+/iu', '', $nome);
					$nome = trim($nome);
					if($nome === '') return '';
					return mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8').mb_substr($nome, 1, null, 'UTF-8');
				}
			}
			$maxSabores = (int) session('tamanho_pizza')['sabores'];
			$qtdSabores = count($saboresIncluidos);
			$faltaSabores = max(0, $maxSabores - $qtdSabores);
			$idsNaPizza = [];
			foreach($saboresIncluidos as $inc){
				$idsNaPizza[] = (int)(is_array($inc) ? $inc['id'] : $inc->id);
			}
		@endphp

		<div class="montagem" id="sabores">
			<strong>Montagem da pizza: {{ $qtdSabores }} de {{ $maxSabores }}</strong>
			@if($faltaSabores > 0)
			<p style="margin:4px 0 8px;color:#c0392b;">Falta {{ $faltaSabores }} {{ $faltaSabores == 1 ? 'sabor' : 'sabores' }} para adicionar ao carrinho.</p>
			@else
			<p style="margin:4px 0 8px;color:#1e7e34;">Pizza completa. Pode adicionar ao carrinho.</p>
			@endif
			@for($slot = 0; $slot < $maxSabores; $slot++)
			<div class="slot">
				@if(isset($saboresIncluidos[$slot]))
				<?php $s = $saboresIncluidos[$slot]; $nomeInc = is_array($s) ? ($s['produto']['nome'] ?? '') : ($s->produto->nome ?? ''); $idInc = is_array($s) ? $s['id'] : $s->id; ?>
				<span>{{ $slot + 1 }}. {{ nomeSaborLista($nomeInc) }}</span>
				<a href="/pizza/removeSabor/{{ $idInc }}" class="btn btn-sm btn-outline-danger">Remover</a>
				@else
				<span class="slot-vazio">{{ $slot + 1 }}. Escolha um sabor na lista</span>
				@endif
			</div>
			@endfor
			<a href="/pizza/adicionais" class="btn btn-success btn-lg btn-block @if($faltaSabores > 0) disabled @endif" style="margin-top:10px;">
				<span class="fa fa-check mr-2"></span>
				@if(isset($proximoPizza) && $proximoPizza === 'adicionais') Escolher Adicionais
				@elseif(isset($proximoPizza) && $proximoPizza === 'borda') Escolher Borda
				@else Adicionar
				@endif
				<strong>R$ {{number_format($valorPizza, 2)}}</strong>
			</a>
		</div>

		@if(session()->has('message_sucesso'))
		<br>
		<div class="p-3 mb-2 bg-success text-white">{{ session()->get('message_sucesso') }}</div>
		@endif

		<?php $ativo = false; ?>
		<br>
		<div class="row">
			<div class="col-lg-12">
				<h3 class="w3ls-title mb-3">Selecione {{session('tamanho_pizza')['sabores'] == 1 ? 
					'o' : 'os'}} {{session('tamanho_pizza')['sabores'] == 1 ? 
				'sabor' : 'sabores'}}</h3>
				@if(getenv("DIVISAO_VALOR_PIZZA") == 0)
				<p style="color: red">*Prevalecerá o preço do sabor com maior valor</p>
				@endif
				@if(!isset($pesquisa))
				<p style="margin-bottom: 8px;">Você pode escolher sabores de qualquer categoria.</p>
				@endif
			</div>
		</div>
		@php
			$gruposPizza = [];
			foreach($pizzas as $p){
				if(!isset($p->produto) || !$p->produto || !$p->produto->status || $p->valor <= 0) continue;
				if(isset($pesquisa)){
					$cid = 0;
					$cnome = '';
				}else{
					$cat = $p->produto->categoria;
					$cid = $cat ? (int)$cat->id : 0;
					$cnome = $cat ? $cat->nome : 'Outros';
				}
				if(!isset($gruposPizza[$cid])) $gruposPizza[$cid] = ['nome' => $cnome, 'itens' => []];
				$gruposPizza[$cid]['itens'][] = $p;
			}
			foreach($gruposPizza as $cid => $grupo){
				usort($gruposPizza[$cid]['itens'], function($a, $b){
					$na = $a->produto->produto->nome ?? '';
					$nb = $b->produto->produto->nome ?? '';
					return strcasecmp($na, $nb);
				});
			}
			$catAtual = isset($categoria) ? (int)$categoria : 0;
			if($catAtual && isset($gruposPizza[$catAtual])){
				$primeiro = [$catAtual => $gruposPizza[$catAtual]];
				unset($gruposPizza[$catAtual]);
				$gruposPizza = $primeiro + $gruposPizza;
			}
		@endphp
		@if(!isset($pesquisa) && count($gruposPizza) > 1)
		<div style="display:flex; flex-wrap:wrap; gap:8px; margin: 8px 0 4px;">
			@foreach($gruposPizza as $cid => $grupo)
			<a href="#cat-pizza-{{$cid}}" class="btn btn-sm {{ (int)$cid === $catAtual ? 'btn-danger' : 'btn-outline-secondary' }}" style="margin:0 6px 6px 0;">{{ $grupo['nome'] }}</a>
			@endforeach
		</div>
		@endif
		<div class="row mt-4">

			@foreach($gruposPizza as $cid => $grupo)
			@if(!isset($pesquisa))
			<div class="col-12" id="cat-pizza-{{$cid}}" style="margin: 8px 0 4px;">
				<h4 class="w3ls-title mb-2"><span>{{ $grupo['nome'] }}</span></h4>
			</div>
			@endif
			@foreach($grupo['itens'] as $p)
			@php
				$nomeSabor = nomeSaborLista($p->produto->produto->nome ?? '');
				$jaNaPizza = in_array((int)$p->produto->id, $idsNaPizza, true);
			@endphp
			<div class="sabor-linha {{ $jaNaPizza ? 'na-pizza' : '' }}" id="pizza_{{$p->produto->id}}">
				<div>
					<div class="sabor-nome">{{ $nomeSabor }}</div>
					@if($jaNaPizza)<small style="color:#1e7e34;">Já está na pizza</small>@endif
				</div>
				<div style="display:flex;align-items:center;gap:8px;">
					<span class="sabor-preco">R$ {{ number_format($p->valor, 2, ',', '.') }}</span>
					@if($faltaSabores > 0)
					<form method="post" action="/pizza/adicionarSabor" style="margin:0;">
						@csrf
						<input type="hidden" name="pizza_id" value="{{ $p->produto->id }}">
						<input type="hidden" name="link" value="">
						<button type="submit" class="btn btn-sm btn-success">Adicionar</button>
					</form>
					@endif
				</div>
			</div>
			<?php $ativo = true; ?>
			@endforeach
			@endforeach


		</div>

		<div class="title-section text-center mb-md-5 mb-4">
			@if(isset($pesquisa) && count($pizzas) == 0)
			<h3 class="w3ls-title mb-3 "><span>Nada encontrado!</span></h3>

			@else
			@if(!$ativo)
			<h4 class="w3ls-title mb-3 "><span>Esta categoria ainda não possui produtos :(</span></h4>
			@endif
			@endif
		</div>


	</div>


</section>

<a href="/pizza/adicionais" type="button" id="finalizar-venda" class="btn btn-success btn-lg btn-block @if(count($saboresIncluidos) < session('tamanho_pizza')['sabores'] )
disabled
@endif">
<span class="fa fa-check mr-2"></span>
@if(isset($proximoPizza) && $proximoPizza === 'adicionais') Escolher Adicionais
@elseif(isset($proximoPizza) && $proximoPizza === 'borda') Escolher Borda
@else Adicionar
@endif
<strong id="total">R$ {{number_format($valorPizza, 2)}}</strong>
</a>
<br>


<div id="add-pizza" class="pop-overlay active">
	<div class="popup">

		<form method="post" action="/pizza/adicionarSabor">
			@csrf
			<section class="" id="blog">
				<div class="">
					<div class="title-section text-center mb-md-5 mb-4">
						<h3 class="w3ls-title mb-3">Adicionar sabor a pizza</h3>

					</div>
					<div class="row">
						<!-- blog grid -->
						<div class="col-lg-12 col-md-12">
							<div class="card border-0">
								<div class="card-header p-0">
									<a href="single.html">
										<img style="height: 200px; width: 100%" src="" id="img" class="card-img-bottom img-fluid" alt="image">
									</a>

								</div>
								<div class="card-body text-center pt-5 mt-2">
									<h5 class="blog-title card-title mb-2" id="sabor"></h5>
									<div class="blog_w3icon border-top border-bottom py-1 mb-3">
										<span id="descricao"></span>
									</div>
									<p id="ingredientes"></p>

									<input type="hidden" id="pizza_id" name="pizza_id" value="">
									<input type="hidden" id="link" name="link" value="{{isset($link) ? $link : ''}}">
									<button type="submit" class="btn btn-danger btn-block mb-4">Adicionar
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</form>


		<a class="close" href="#!">×</a>
	</div>
</div>

@endsection	

