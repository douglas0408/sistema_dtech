@extends('default.layout')
@section('content')
<style>
.escfff,.row:has(.alert-danger){position:fixed !important;right:18px !important;top:16px !important;bottom:auto !important;left:auto !important;height:auto !important;width:auto !important;max-width:340px !important;margin:0 !important;padding:0 !important;background:transparent !important;z-index:20000 !important;}
.escfff .container{width:auto !important;max-width:none !important;padding:0 !important;}
.escfff .alert{margin:0 !important;border-radius:16px !important;box-shadow:0 16px 36px rgba(0,0,0,.28);}
</style>
<style type="text/css">
	.ativo{
		background-color: #3699FF !important;
		color: #fff !important;
		border-radius: 20px !important;
		padding: 8px 18px !important;
		margin: 4px 3px !important;
		font-weight: 600;
		font-size: 12px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}
	.desativo{
		background-color: #EBEDF3 !important;
		color: #3F4254 !important;
		border-radius: 20px !important;
		padding: 8px 18px !important;
		margin: 4px 3px !important;
		font-weight: 600;
		font-size: 12px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}
	.desativo:hover{
		background-color: #D1D3E0 !important;
	}

	.produto-card{
		border: 1px solid #EBEDF3;
		border-radius: 10px;
		background: #fff;
		padding: 8px 6px;
		text-align: center;
		cursor: pointer;
		height: 100%;
		transition: all 0.2s ease;
	}
	.produto-card:hover{
		border-color: #3699FF;
		box-shadow: 0 4px 12px rgba(54,153,255,0.15);
		transform: translateY(-2px);
	}
	.produto-card img{
		width: 58px;
		height: 58px;
		object-fit: cover;
		border-radius: 8px;
		margin-bottom: 6px;
	}
	.produto-card .nome{
		font-size: 11px;
		font-weight: 600;
		color: #181C32;
		line-height: 1.25;
		min-height: 28px;
		margin-bottom: 3px;
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
	}
	.produto-card .preco{
		font-size: 12px;
		font-weight: 700;
		color: #1BC5BD;
	}

	.section-title{
		font-size: 14px;
		font-weight: 700;
		margin-bottom: 10px;
		color: #181C32;
		text-transform: uppercase;
		letter-spacing: 0.8px;
	}

	.titulo-principal{
		font-size: 20px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 1px;
		color: #181C32;
	}

	.btn-acao{
		font-size: 12px;
		padding: 7px 10px;
		white-space: nowrap;
		font-weight: 600;
		text-transform: uppercase;
	}

	/* Lançamento moderno */
	.frente-lancamento{border:1px solid #E4E8F0;border-radius:14px;background:#fff;padding:16px;margin-bottom:4px;}
	.frente-lancamento .fl-title{font-size:15px;font-weight:800;color:#1a1a2e;margin:0 0 10px;display:flex;flex-wrap:wrap;align-items:center;gap:8px;}
	.frente-lancamento .fl-title .hint{font-size:12px;font-weight:600;color:#A1A5B7;}
	.fl-grid{display:grid;grid-template-columns:repeat(12,1fr);gap:12px;align-items:end;}
	.fl-field label{display:block;font-size:11px;font-weight:700;color:#7E8299;margin-bottom:4px;text-transform:uppercase;letter-spacing:.3px;}
	.fl-span-5{grid-column:span 5;}
	.fl-span-3{grid-column:span 3;}
	.fl-span-2{grid-column:span 2;}
	.fl-span-4{grid-column:span 4;}
	.fl-span-6{grid-column:span 6;}
	.fl-span-12{grid-column:span 12;}
	@media (max-width:991px){
		.fl-span-5,.fl-span-3,.fl-span-2,.fl-span-4,.fl-span-6{grid-column:span 12;}
	}
	.btn-add-item{
		min-height:42px;width:100%;padding:0 14px;border:none;border-radius:10px;background:#0BB783;color:#fff!important;
		font-weight:800;font-size:13px;cursor:pointer;
	}
	.btn-add-item.disabled, .btn-add-item:disabled{opacity:.5;pointer-events:none;}
	.btn-add-adicional-ui, .btn-add-sabor-ui{
		min-height:42px;width:100%;display:inline-flex;align-items:center;justify-content:center;gap:4px;
		border-radius:10px;background:#3699FF;color:#fff!important;font-weight:800;font-size:12px;border:none;padding:0 10px;
	}
	.btn-toggle-cats{
		width:100%;border:2px dashed #B5B5C3;border-radius:12px;padding:12px;background:#F8F9FC;
		font-weight:800;font-size:13px;color:#3F4254;cursor:pointer;margin-top:14px;
	}
	.btn-toggle-cats:hover{border-color:#3699FF;color:#3699FF;}
	#box-categorias-prods{display:none;margin-top:12px;padding-top:12px;border-top:1px solid #EEF1F6;}
	#box-categorias-prods.show{display:block;}
	.fl-block{margin-top:14px;padding-top:12px;border-top:1px solid #EEF1F6;}


	.frente-shell{display:grid !important;grid-template-columns:minmax(0,1fr) 270px !important;gap:8px !important;align-items:start !important;}
	.frente-main{min-width:0;margin-right:0 !important;}
	.frente-itens{
		position:sticky !important;top:64px;width:auto !important;max-width:none !important;right:auto !important;
		max-height:calc(100vh - 80px);overflow:auto;background:#fff;z-index:1;
		border:1px solid #E4E6EF;border-radius:8px;padding:8px;box-shadow:none;
	}
	.frente-itens .btn-salvar-lado{width:100%;margin-top:8px;font-weight:800;}
	.frente-lista{list-style:none;margin:0;padding:0;}
	.frente-lista li{display:grid;grid-template-columns:minmax(0,1fr) 28px 62px 26px;gap:2px 6px;align-items:center;padding:5px 0;border-bottom:1px solid #F3F6F9;font-size:12px;}
	.frente-lista .nm{font-weight:700;color:#181C32;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
	.frente-lista .qt,.frente-lista .vl{text-align:right;font-weight:700;}
	.frente-lista .extra{grid-column:1 / -1;color:#7E8299;font-size:11px;line-height:1.2;}
	.frente-lista .del{color:#F64E60;font-weight:800;text-decoration:none;text-align:center;}
	.frente-topo{display:flex;align-items:flex-end;gap:16px;flex-wrap:nowrap;margin:0 0 6px;}
	.par-campo{min-width:0;}
	.par-campo.cli{flex:1 1 340px;max-width:460px;}
	.par-campo.end{flex:1 1 300px;max-width:420px;}
	.par-campo .col-form-label{padding:0 0 2px;margin:0;font-size:11px;line-height:1.1;height:14px;display:block;}
	.par-linha{display:flex;align-items:center;gap:8px;}
	.par-linha .form-control,.par-linha .cli-fixo,.par-linha .select2-container{flex:1 1 auto;width:auto !important;min-width:0;}
	.frente-topo .btn-padrao{margin:0 !important;height:43px !important;min-height:43px !important;max-height:43px !important;box-sizing:border-box !important;padding:0 14px !important;line-height:41px !important;display:inline-flex !important;align-items:center;justify-content:center;flex:0 0 auto;}
	.cli-fixo,.frente-topo .form-control,.frente-topo .select2-container,.frente-topo .select2-container .select2-selection--single{height:43px !important;min-height:43px !important;max-height:43px !important;box-sizing:border-box !important;}
	.frente-page .select2-container .select2-selection__rendered{white-space:nowrap !important;overflow:hidden !important;text-overflow:ellipsis !important;}
	.frente-topo .select2-container .select2-selection__rendered{line-height:41px !important;}
	.cli-fixo{display:flex;align-items:center;border:1px solid #E4E6EF;border-radius:6px;padding:0 8px;background:#F3F6F9;font-weight:700;font-size:12px;overflow:hidden;white-space:nowrap;}
	#btn-modo-cardapio,.btn-add-item,.btn-add-adicional-ui,.btn-add-sabor-ui,#btn-pag-dinheiro,#btn-pag-cartao,#btn-pag-pix,#btn-pag-nao,.mb-btn,.frente-itens .btn-salvar-lado,.nota-btn,.ad-btn{height:36px;min-height:36px;max-height:36px;box-sizing:border-box;align-items:center;justify-content:center;font-size:12px !important;font-weight:800;line-height:36px !important;padding:0 10px !important;border-radius:8px !important;white-space:nowrap;}
	.ads-botoes{display:flex;flex-wrap:wrap;gap:4px;align-content:flex-start;max-height:112px;overflow:auto;}
	.ad-btn{border:1px solid #E4E6EF;background:#fff;color:#3F4254;cursor:pointer;}
	.ad-btn:hover,.ad-btn.on{background:#3699FF;color:#fff;border-color:#3699FF;}
	.ad-btn:disabled{opacity:.45;pointer-events:none;}
	.ads-legado{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);}
	.ads-col{position:relative;}
	.frente-page > .card-body{padding:8px 10px !important;}
	.frente-page .card.card-custom{margin-bottom:6px !important;}
	.frente-page .card-body{padding:8px 10px !important;}
	.frente-page .form-group{margin-bottom:6px;}
	.frente-page .fl-title{display:none;}
	.frente-page .fl-block{margin-top:6px;padding-top:0;border-top:0;}
	.frente-page .frente-lancamento{padding:0;border:0;margin:0;}
	.fl-linha{display:flex;gap:6px;align-items:flex-end;margin-top:6px;}
	.fl-linha .fl-field{flex:1;min-width:0;}
	.fl-linha .btn-add-adicional-ui{min-height:32px;width:auto;padding:0 10px;}
	#btn-modo-cardapio{border:none;border-radius:10px;background:#3699FF;color:#fff;font-weight:800;padding:10px 14px;cursor:pointer;}
	html.modo-cardapio #btn-modo-cardapio{background:#1B1D29;}
	html.modo-cardapio #modo-nome{display:none;}
	#box-categorias-prods{display:none;margin-top:14px;}
	html.modo-cardapio #box-categorias-prods{display:block;}
	#box-categorias-prods .cats{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;}
	#box-categorias-prods .label{display:inline-flex!important;align-items:center;justify-content:center;min-height:46px;min-width:110px;white-space:normal;text-align:center;border-radius:12px!important;}
	#atalho_add.is-on .produto-card{border-color:#0BB783;box-shadow:0 0 0 2px #0BB783;}
	.ads-grid{display:flex;flex-wrap:wrap;gap:8px;}
	.ad-card{border:1px solid #E4E6EF;background:#fff;border-radius:12px;padding:8px 10px;font-weight:800;font-size:12px;cursor:pointer;min-width:96px;text-align:center;}
	.ad-card small{display:block;font-weight:700;color:#1BC5BD;}
	.ad-card.on{border-color:#3699FF;background:#E1F0FF;}
	.nota-row{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;}
	.nota-btn{border:1px solid #E4E6EF;background:#fff;border-radius:10px;font-weight:800;padding:8px 12px;cursor:pointer;min-width:52px;}
	.nota-btn.on{background:#3699FF;color:#fff;border-color:#3699FF;}
	.frente-total{background:#fff;margin:6px 0 0;padding-top:4px;font-size:13px;font-weight:800;}
	.frente-frete{margin:0 0 6px;font-size:14px;font-weight:800;color:#3F4254;}
	.frente-frete strong{color:#1BC5BD;}


	.lanca-par{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(230px,.85fr);gap:8px 12px;align-items:start;margin-top:6px;}
	.ads-col{min-width:0;}
	.ads-topo{display:flex;gap:6px;align-items:flex-end;}
	.ads-topo .fl-field{flex:1;min-width:0;}
	.ads-topo .select2-container{width:100% !important;}
	#bloco-adicionais #adicioanais-html{display:block !important;width:100% !important;min-height:0;margin:4px 0 0;padding:0;border:0;background:transparent;}
	#adicioanais-html .row{display:flex !important;flex-direction:column !important;align-items:stretch !important;gap:3px;margin:0 !important;width:100% !important;}
	#adicioanais-html [class*="col-"]{width:100% !important;max-width:none !important;flex:none !important;padding:0 !important;}
	#adicioanais-html .card,#adicioanais-html .card-custom{margin:0 !important;border-radius:6px !important;box-shadow:none !important;background:#E8F5E9 !important;border:1px solid #C9F7F5 !important;min-height:0 !important;}
	#adicioanais-html .card-header{min-height:0 !important;height:auto !important;padding:1px 6px !important;border:0 !important;background:transparent !important;}
	#adicioanais-html .card-title{margin:0 !important;}
	#adicioanais-html .card-label,#adicioanais-html h4{font-size:12px !important;line-height:1.2 !important;margin:0 !important;font-weight:700 !important;color:#181C32 !important;}
	#adicioanais-html .card-toolbar{margin:0 !important;}
	#adicioanais-html .la-times{display:none !important;}
	#adicioanais-html .btn{font-size:0 !important;}
	#adicioanais-html .btn:after{content:"×";font-size:14px;font-weight:800;color:#F64E60;}
	#btn-pag-dinheiro,#btn-pag-cartao,#btn-pag-pix{min-width:96px;}
	#box-troco-para.no-lugar{display:flex;align-items:center;gap:4px;min-height:36px;}
	#box-troco-para .nota-btn{min-width:40px;}
	.frente-toast{position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:10000;background:#0BB783;color:#fff;font-weight:700;font-size:13px;padding:8px 16px;border-radius:999px;box-shadow:0 8px 20px rgba(11,183,131,.28);pointer-events:none;opacity:1;transition:opacity .35s ease;}
</style>

<div class="card card-custom gutter-b frente-page">
	<div class="card-body">

		<div class="d-flex justify-content-between align-items-center mb-1">
			<h3 class="titulo-principal mb-0" style="font-size:15px;">Frente de Pedido de Delivery</h3>
		</div>

		<input type="hidden" id="clientes" value="{{json_encode($clientes)}}" name="">
		<input type="hidden" value="{{getenv('DIVISAO_VALOR_PIZZA')}}" id="DIVISAO_VALOR_PIZZA">

		<div class="frente-shell">
		<div class="frente-main">
		{{-- CLIENTE E ENDEREÇO --}}
		<div class="frente-topo">
			<div class="par-campo cli">
				<label class="col-form-label">CLIENTE</label>
				<div class="par-linha">
					@if(!isset($pedido))
					<select class="form-control select2" id="kt_select2_3" name="cliente">
						<option value="null">Selecione o cliente</option>
						@foreach($clientes as $c)
						<option value="{{$c->id}}">{{$c->id}} - {{$c->nome}} ({{$c->celular}})</option>
						@endforeach
					</select>
					<a href="#" data-toggle="modal" data-target="#modal-cliente" class="btn btn-success btn-padrao" title="Adicionar novo cliente">Novo cliente</a>
					@else
					<div class="cli-fixo" title="{{$pedido->cliente->nome}} {{$pedido->cliente->sobre_nome}}">{{$pedido->cliente->nome}} {{$pedido->cliente->sobre_nome}}</div>
					<a href="/pedidosDelivery/frente" class="btn btn-light-danger btn-padrao">Novo cliente</a>
					@endif
				</div>
			</div>
			<div class="par-campo end">
				<label class="col-form-label">ENDEREÇO</label>
				<div class="par-linha">
					<select class="form-control custom-select" @if(!isset($pedido)) disabled @endif id="endereco" name="cliente">
						<option value="NULL">Balcão</option>
						@if(isset($pedido))
						@foreach($pedido->cliente->enderecos as $e)
						<option value="{{$e->id}}"
							@if(isset($pedido) && $pedido->endereco_id == $e->id) selected @endif>
							{{$e->rua}}, {{$e->numero}} - {{$e->bairro()}}
						</option>
						@endforeach
						@endif
					</select>
					<a data-toggle="modal" data-target="#modal-endereco" href="#" class="btn btn-info btn-padrao @if(!isset($pedido)) disabled @endif" title="Adicionar novo endereço">Novo endereço</a>
				</div>
			</div>
		</div>

		{{-- LANÇAMENTO DE ITENS --}}
		<div class="card card-custom gutter-b">
			<div class="card-body">
				<form id="formItem" class="col s12" method="post" action="/pedidosDelivery/saveItemCaixa" onsubmit="return frentePodeAdicionarItem();">
					<input type="hidden" id="token" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" id="pedido_id" name="pedido_id" value="{{{ isset($pedido) ? $pedido->id : 0 }}}">
					<input type="hidden" name="id" value="{{{ isset($pedido) ? $pedido->id : 0 }}}">
					<input type="hidden" id="produtos" value="{{json_encode($produtos)}}" name="">
					<input type="hidden" id="adicionais" value="{{json_encode($adicionais)}}" name="">
					<input type="hidden" id="categorias" value="{{json_encode($categorias)}}" name="">
					<input type="hidden" id="pizzas" value="{{json_encode($pizzas)}}" name="">

					<div class="frente-lancamento">
					<div class="lanca-par">
						<div>
						<div id="modo-nome">
						<div class="fl-field">
								<label for="kt_select2_1">Produto</label>
								<select class="form-control select2" style="width: 100%" @if(!isset($pedido)) disabled @endif id="kt_select2_1" name="produto">
									<option value="null">Digite para buscar o produto...</option>
									@foreach($produtos as $p)
									<option value="{{$p->id}}">{{$p->id}} - {{$p->produto->nome}}</option>
									@endforeach
								</select>
						</div>
						</div>
						<div class="fl-field" style="margin-top:6px;">
							<label for="observacao">Observação do item</label>
							<input type="text" name="observacao" class="form-control" id="observacao" placeholder="Ex: Sem cebola" @if(!isset($pedido)) disabled @endif>
						</div>
						</div>
						<div class="ads-col" id="bloco-adicionais">
							<label>Adicionais</label>
							<div class="ads-botoes">
								@foreach($adicionais as $a)
								@php
									$nomeAd = isset($a->nome) ? (string) $a->nome : '';
									$nomeAd = html_entity_decode(strip_tags($nomeAd), ENT_QUOTES, 'UTF-8');
									if (strpos($nomeAd, '>') !== false) {
										$nomeAd = trim(substr($nomeAd, strrpos($nomeAd, '>') + 1));
									}
									$nomeAd = trim(preg_replace('/[\x00-\x1F\x7F]/', '', $nomeAd));
								@endphp
								@if($nomeAd !== '')
								<button type="button" class="ad-btn" @if(!isset($pedido)) disabled @endif onclick="frenteAddAdicional('{{$a->id}}', this)">{{$nomeAd}}</button>
								@endif
								@endforeach
							</div>
							<div class="ads-legado">
								<select class="form-control select2" @if(!isset($pedido)) disabled @endif id="kt_select2_2">
									<option value="">Escolha um adicional</option>
									@foreach($adicionais as $a)
									@php
										$nomeAd = isset($a->nome) ? (string) $a->nome : '';
										$nomeAd = html_entity_decode(strip_tags($nomeAd), ENT_QUOTES, 'UTF-8');
										if (strpos($nomeAd, '>') !== false) {
											$nomeAd = trim(substr($nomeAd, strrpos($nomeAd, '>') + 1));
										}
										$nomeAd = trim(preg_replace('/[\x00-\x1F\x7F]/', '', $nomeAd));
									@endphp
									@if($nomeAd !== '')
									<option value="{{$a->id}}">{{$nomeAd}} - R$ {{number_format((float)$a->valor, 2, ',', '.')}}</option>
									@endif
									@endforeach
								</select>
								<div id="btn-add-adicional">
									<a href="#!" class="btn-add-adicional-ui">Incluir</a>
								</div>
							</div>
							<div id="adicioanais-html"><div class="row"></div></div>
						</div>
					</div>

						<div class="fl-grid" style="margin-top:10px;">
							<div class="fl-field fl-span-3" id="tamanhos-pizza" style="display:none;">
								<label for="seleciona_tamanho">Tamanho da pizza</label>
								<select class="custom-select form-control" id="seleciona_tamanho" name="seleciona_tamanho">
									@foreach($tamanhos as $t)
									<option value="{{$t->id}}">{{$t->nome}}</option>
									@endforeach
								</select>
							</div>

							<div class="fl-field fl-span-3" id="sabores-pizza" style="display:none;">
								<label for="sabores">Sabor</label>
								<select class="custom-select form-control" id="sabores" name="sabores">
									<option></option>
								</select>
							</div>

							<div class="fl-field fl-span-2" id="btn-add-sabor" style="display:none;">
								<label>&nbsp;</label>
								<a href="#!" class="btn-add-sabor-ui" title="Incluir sabor na pizza">
									<i class="la la-plus"></i> Incluir sabor
								</a>
							</div>

							<input type="hidden" name="tamanho_pizza_id" id="tamanho_pizza_id">
							<input type="hidden" name="sabores_escolhidos" id="sabores_escolhidos">
							<input type="hidden" name="adicioanis_escolhidos" id="adicioanis_escolhidos">
						</div>

						<div id="sabores-html" style="display:none;"><div class="row"></div></div>

						<div class="fl-linha">
							<div class="fl-grid" style="width:100%;">
								<div class="fl-field fl-span-2">
									<label for="quantidade">Quantidade</label>
									<input type="text" value="1.000" name="quantidade" class="form-control @if($errors->has('quantidade')) is-invalid @endif" id="quantidade" @if(!isset($pedido)) disabled @endif>
									@if($errors->has('quantidade'))
									<div class="invalid-feedback">{{ $errors->first('quantidade') }}</div>
									@endif
								</div>
								<div class="fl-field fl-span-2">
									<label for="valor">Valor unitário</label>
									<input type="text" value="0" name="valor" class="form-control @if($errors->has('valor')) is-invalid @endif" id="valor" @if(!isset($pedido)) disabled @endif>
									@if($errors->has('valor'))
									<div class="invalid-feedback">{{ $errors->first('valor') }}</div>
									@endif
								</div>
								<div class="fl-field fl-span-3">
									<label>&nbsp;</label>
									<button value="0" type="submit" class="btn-add-item @if(!isset($pedido)) disabled @endif">
										<i class="la la-cart-plus"></i> Adicionar item ao pedido
									</button>
								</div>
							</div>
						</div>

						<div id="box-categorias-prods">
							<div class="section-title">Categorias</div>
							<div class="cats">
								<a href="#!" id="cat_todos" onclick="categoria('todos')" class="label label-xl label-inline ativo">Mais vendidos</a>
								@foreach(collect($categorias)->sortBy('nome') as $c)
								<a href="#!" id="cat_{{$c->id}}" onclick="categoria('{{$c->id}}')" class="label label-xl label-inline desativo">{{$c->nome}}</a>
								@endforeach
							</div>
							<div class="section-title">Produtos rápidos</div>
							<div class="row" id="prods">
								@foreach(collect($destaques)->sortBy(function($p){ return $p->produto->nome ?? ''; }) as $p)
								<div class="col-4 col-sm-3 col-md-2 col-lg-2 col-xl-1 mb-2" id="atalho_add" onclick="adicionarProdutoRapido('{{$p->id}}')">
									<div class="produto-card">
										@if($p->imagem)
										<img src="/imgs_produtos/{{$p->imagem}}" alt="{{$p->produto->nome}}">
										@else
										<img src="/imgs/no_image.png" alt="Sem imagem">
										@endif
										<div class="nome">{{$p->produto->nome}}</div>
										<div class="preco">R$ {{number_format($p->valor, 2, ',', '.')}}</div>
									</div>
								</div>
								@endforeach
							</div>
							<div id="frente-ads-cards" style="display:none;"></div>
						</div>
					</div>
				</form>
			</div>
		</div>

		{{-- FINALIZAR --}}
		@if(isset($pedido))
		<form id="form-finalizar" method="get" action="/pedidosDelivery/frenteComPedidoFinalizar">
			<div class="card card-custom gutter-b">
				<div class="card-body">
					<div class="section-title">Finalizar Pedido</div>
					<div class="row align-items-center">
						<div class="form-group validated col-sm-2 col-lg-2 col-6">
							<label class="col-form-label">Taxa de Entrega</label>
							<input type="text" id="taxa_entrega" name="taxa_entrega" value="{{{ $pedido->endereco_id != NULL ? $valorEntrega : 0 }}}" class="form-control money">
						</div>
						<div class="form-group validated col-sm-3 col-lg-3 col-6">
							<label class="col-form-label">Telefone</label>
							<input type="text" id="telefone" name="telefone" value="{{$pedido->cliente->celular}}" class="form-control">
						</div>
						<div class="form-group validated col-sm-6 col-lg-6 col-12">
<label class="col-form-label">Pagamento</label>
<input type="hidden" name="forma_pagamento" id="forma_pagamento" value="">
<div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
<button type="button" id="btn-pag-dinheiro" class="btn btn-outline-success" onclick="selPagFrente('dinheiro')">DINHEIRO</button>
<span id="box-troco-para" class="no-lugar" style="display:none;">
<input type="hidden" id="troco_para" name="troco_para" value="">
<button type="button" class="nota-btn" onclick="selNotaFrente(10, this)">10</button>
<button type="button" class="nota-btn" onclick="selNotaFrente(20, this)">20</button>
<button type="button" class="nota-btn" onclick="selNotaFrente(50, this)">50</button>
<button type="button" class="nota-btn" onclick="selNotaFrente(100, this)">100</button>
<button type="button" class="nota-btn" onclick="selNotaFrente(200, this)">200</button>
</span>
<button type="button" id="btn-pag-cartao" class="btn btn-outline-primary" style="font-weight:700;min-width:110px;" onclick="selPagFrente('cartao')">CARTÃO</button>
<button type="button" id="btn-pag-pix" class="btn btn-outline-info" style="font-weight:700;min-width:90px;" onclick="selPagFrente('pix')">PIX</button>
<button type="button" id="btn-pag-nao" class="btn btn-outline-secondary" onclick="selPagFrente('nao_informado')">NÃO INFORMADO</button>
</div>
@php
	$informaMb = isset($config) && !empty($config->informar_motoboy_frente);
	$motoboysFrente = $informaMb ? \App\Models\Motoboy::orderBy('nome')->get() : collect();
@endphp
@if($informaMb)
<div style="margin-top:8px;">
	<label class="col-form-label" style="display:block;margin-bottom:4px;">Motoboy</label>
	<input type="hidden" name="motoboy_id" id="motoboy_id" value="">
	<div style="display:flex;gap:6px;flex-wrap:wrap;">
		@foreach($motoboysFrente as $mb)
		<button type="button" class="btn btn-outline-dark mb-btn" onclick="selMotoboyFrente({{ (int)$mb->id }}, this)">{{ $mb->nome }}</button>
		@endforeach
	</div>
</div>
@endif
</div>
<input type="hidden" value="{{$pedido->id}}" name="pedido_id">
						<script>
						function selPagFrente(tipo){
var hid=document.getElementById('forma_pagamento');
hid.value=tipo;
var btnDin=document.getElementById('btn-pag-dinheiro');
if(btnDin) btnDin.style.display=tipo==='dinheiro'?'none':'';
document.getElementById('btn-pag-cartao').className=tipo==='cartao'?'btn btn-primary':'btn btn-outline-primary';
document.getElementById('btn-pag-pix').className=tipo==='pix'?'btn btn-info':'btn btn-outline-info';
var btnNao=document.getElementById('btn-pag-nao');
if(btnNao) btnNao.className=tipo==='nao_informado'?'btn btn-secondary':'btn btn-outline-secondary';
var box=document.getElementById('box-troco-para');
var troco=document.getElementById('troco_para');
if(box) box.style.display=tipo==='dinheiro'?'flex':'none';
if(tipo!=='dinheiro'){
 if(troco) troco.value='';
 document.querySelectorAll('.nota-btn').forEach(function(n){ n.classList.remove('on'); });
}
var btn=document.getElementById('btn-salvar-pedido');
if(btn && !btn.getAttribute('data-sem-item')) btn.disabled=false;
}
function selMotoboyFrente(id, el){
 var h=document.getElementById('motoboy_id');
 if(h) h.value=String(id);
 document.querySelectorAll('.mb-btn').forEach(function(b){ b.className='btn btn-outline-dark mb-btn'; });
 if(el) el.className='btn btn-dark mb-btn';
}
function frenteTotalPedido(){
 var base = 0;
 var el = document.getElementById('frente-total-valor');
 if(el) base = parseFloat(el.getAttribute('data-valor') || '0') || 0;
 var taxa = 0;
 var taxaEl = document.getElementById('taxa_entrega');
 if(taxaEl && taxaEl.value){
  var s = String(taxaEl.value).trim();
  if(s.indexOf(',') >= 0) s = s.replace(/\./g,'').replace(',','.');
  taxa = parseFloat(s) || 0;
 }
 return Math.round((base + taxa) * 100) / 100;
}
function frenteMoeda(v){
 return 'R$ ' + Number(v || 0).toFixed(2).replace('.',',');
}
function frenteAtualizarTotalFrete(){
 var el = document.getElementById('frente-total-frete');
 if(!el) return;
 el.textContent = frenteMoeda(frenteTotalPedido());
}
function selNotaFrente(v, el){
 var total = frenteTotalPedido();
 if(Number(v) < total){
  if(typeof frenteAviso === 'function') frenteAviso('O troco precisa ser maior que o total do pedido ('+frenteMoeda(total)+').');
  return;
 }
 document.querySelectorAll('.nota-btn').forEach(function(n){ n.classList.remove('on'); });
 if(el) el.classList.add('on');
 var t=document.getElementById('troco_para');
 if(!t) return;
 t.value=String(v)+',00';
 if(window.jQuery){ try{ jQuery(t).val(t.value).trigger('input').trigger('change'); }catch(e){} }
}
(function(){
var form=document.getElementById('forma_pagamento');
if(form && form.form){
form.form.addEventListener('submit', function(e){
if(!form.value){
e.preventDefault();
alert('Selecione a forma de pagamento.');
return;
}
if(form.value === 'dinheiro'){
 var troco = document.getElementById('troco_para');
 var bruto = troco && troco.value ? String(troco.value) : '';
 var nota = 0;
 if(bruto){
  var s = bruto.trim();
  if(s.indexOf(',') >= 0) s = s.replace(/\./g,'').replace(',','.');
  nota = parseFloat(s) || 0;
 }
 var total = frenteTotalPedido();
 if(bruto && nota < total){
  e.preventDefault();
  if(typeof frenteAviso === 'function') frenteAviso('O troco precisa ser maior que o total do pedido ('+frenteMoeda(total)+').');
  return;
 }
}
var mb = document.getElementById('motoboy_id');
if(mb && !String(mb.value || '').trim()){
 e.preventDefault();
 if(typeof frenteAviso === 'function') frenteAviso('Informe o motoboy.');
 else alert('Informe o motoboy.');
}
});
}
document.addEventListener('DOMContentLoaded', function(){
frenteAtualizarTotalFrete();
var taxaEl = document.getElementById('taxa_entrega');
if(taxaEl){
 ['input','change','keyup','blur'].forEach(function(ev){
  taxaEl.addEventListener(ev, frenteAtualizarTotalFrete);
 });
}
var btn=document.getElementById('btn-salvar-pedido');
if(btn && !btn.disabled){
btn.disabled=true;
}else if(btn && btn.disabled){
btn.setAttribute('data-sem-item','1');
}
});
})();
</script>
					</div>
				</div>
			</div>
						</form>
		@endif
		</div>
		<div class="frente-itens">
			<div style="font-size:12px;font-weight:800;margin-bottom:4px;">ITENS</div>
			<ul class="frente-lista" id="body">
			<?php $soma = 0; ?>
			@if(isset($pedido))
				@foreach($pedido->itens as $i)
				<?php $valorVenda = $i->valorProduto(); $soma += $i->quantidade * $valorVenda; ?>
				<li>
					<span class="nm">{{$i->produto->produto->nome}}</span>
					<span class="qt">{{$i->quantidade + 0}}</span>
					<span class="vl">{{number_format($valorVenda * $i->quantidade, 2, ',', '.')}}</span>
					<a class="del" href="#!" onclick='swal("Atenção!", "Deseja excluir este registro do pedido?", "warning").then((sim) => {if(sim){ location.href="/pedidosDelivery/deleteItem/{{$i->id}}" }else{return false} })'>×</a>
					@if(count($i->itensAdicionais) > 0 || !empty($i->tamanho) || count($i->sabores) > 0 || $i->observacao)
					<span class="extra">
						@if(!empty($i->tamanho)){{$i->tamanho->nome}} @endif
						@foreach($i->sabores as $s) · {{$s->produto->produto->nome}} @endforeach
						@foreach($i->itensAdicionais as $a) · {{$a->adicional->nome()}} @endforeach
						@if($i->observacao) · {{$i->observacao}} @endif
					</span>
					@endif
				</li>
				@endforeach
			@else
				<li><span class="extra">Nenhum item</span></li>
			@endif
			</ul>
			<div class="frente-total">TOTAL <strong class="text-success" id="frente-total-valor" data-valor="{{ number_format($soma, 2, '.', '') }}">R$ {{number_format($soma, 2, ',', '.')}}</strong></div>
			<div class="frente-frete">TOTAL COM FRETE <strong id="frente-total-frete">R$ {{ number_format($soma + ((isset($pedido) && $pedido->endereco_id != NULL) ? (float)str_replace(',', '.', (string)$valorEntrega) : 0), 2, ',', '.') }}</strong></div>
			@if(isset($pedido))
			<button type="submit" form="form-finalizar" id="btn-salvar-pedido" class="btn btn-success btn-salvar-lado" @if(sizeof($pedido->itens) == 0) disabled @endif>
				Salvar Pedido
			</button>
			@endif
		</div>
		</div>

	</div>
</div>

{{-- MODAIS --}}
<div class="modal fade" id="modal-endereco" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
			</div>
			<form method="post" action="/pedidosDelivery/novoEnderecoClienteCaixa">
				@csrf
				<div class="modal-body">
					<div class="row">
						<input type="hidden" id="pedido_id" name="pedido_id" class="form-control" @if(isset($pedido))value="{{$pedido->id}}" @endif>
						<div class="form-group validated col-sm-8 col-lg-8">
							<label class="col-form-label">Rua</label>
							<input type="text" id="rua" name="rua" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-2 col-lg-2">
							<label class="col-form-label">Número</label>
							<input type="text" required id="numero" name="numero" class="form-control" value="">
						</div>
						@if($config->usar_bairros)
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Bairro</label>
							<select name="bairro_id" class="custom-select form-control">
								@foreach($bairros as $b)
								<option value="{{$b->id}}">{{$b->nome}} R$ {{$b->valor_entrega}}</option>
								@endforeach
							</select>
						</div>
						@else
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Bairro</label>
							<input type="text" name="bairro" id="bairro" class="form-control">
						</div>
						@endif
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Referência</label>
							<input type="" id="referencia" name="referencia" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
					<button type="submit" id="btn-cancelar-3" class="btn btn-light-success font-weight-bold spinner-white spinner-right">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-cliente" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
			</div>
			<form method="post" action="/pedidosDelivery/novoClienteDeliveryCaixa">
				@csrf
				<div class="modal-body">
					<div class="row">
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Nome</label>
							<input type="text" id="nome" name="nome" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Sobre nome</label>
							<input type="text" id="sobre_nome" name="sobre_nome" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label">Celular</label>
							<input type="text" id="celular" name="celular" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label">Senha</label>
							<input type="password" id="senha" name="senha" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label">Código (opcional)</label>
							<input type="password" id="referencia" name="referencia" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
					<button type="submit" id="btn-cancelar-3" class="btn btn-light-success font-weight-bold spinner-white spinner-right">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>


<script>
window.FRENTE_ADS = {};
(function(){
	try {
		var produtos = JSON.parse(document.getElementById('produtos').value || '[]');
		produtos.forEach(function(p){
			var ids = [];
			(p.adicionais || []).forEach(function(a){
				var id = a.complemento_id || a.adicional_id || (a.pivot && a.pivot.complemento_id) || null;
				if (id) ids.push(parseInt(id, 10));
			});
			if (p.id) window.FRENTE_ADS[p.id] = ids;
		});
	} catch (e) {}
})();
function frenteTemMapaAds(){
	var m = window.FRENTE_ADS || {};
	for (var k in m) { if (m[k] && m[k].length) return true; }
	return false;
}
function frenteMostrarAdicionais(id){
	var bloco = document.getElementById('bloco-adicionais');
	var box = document.getElementById('frente-ads-cards');
	var cardapio = document.documentElement.classList.contains('modo-cardapio');
	if (!id || id === '0' || id === 'null') {
		if (bloco) bloco.style.display = 'flex';
		if (box) { box.style.display = 'none'; box.innerHTML = ''; }
		return;
	}
	var ids = (window.FRENTE_ADS && (window.FRENTE_ADS[id] || window.FRENTE_ADS[String(id)])) || [];
	if (!frenteTemMapaAds()) {
		if (bloco) bloco.style.display = 'flex';
		if (box) { box.style.display = 'none'; box.innerHTML = ''; }
		return;
	}
	if (bloco) bloco.style.display = 'flex';
	if (!box) return;
	if (!cardapio || !ids.length) { box.style.display = 'none'; box.innerHTML = ''; return; }
	var all = [];
	try { all = JSON.parse(document.getElementById('adicionais').value || '[]'); } catch (e) {}
	var htmlAds = '<div class="section-title">Adicionais deste item</div><div class="ads-grid">';
	var algum = false;
	var lista = ids.slice();
	lista.forEach(function(aid){
		var a = null;
		for (var i = 0; i < all.length; i++) { if (String(all[i].id) === String(aid)) { a = all[i]; break; } }
		if (!a) return;
		algum = true;
		htmlAds += '<button type="button" class="ad-card" data-id="'+a.id+'">'+(a.nome||('Adicional '+a.id))+'<small>R$ '+(a.valor||0)+'</small></button>';
	});
	htmlAds += '</div>';
	if (!algum) {
		if (bloco && cardapio) bloco.style.display = 'block';
		box.style.display = 'none'; box.innerHTML = ''; return;
	}
	box.innerHTML = htmlAds;
	box.style.display = 'block';
	box.querySelectorAll('.ad-card').forEach(function(btn){
		btn.addEventListener('click', function(){
			var aid = btn.getAttribute('data-id');
			if (window.jQuery) jQuery('#kt_select2_2').val(aid).trigger('change');
			var wrap = document.getElementById('btn-add-adicional');
			var alvo = wrap ? (wrap.querySelector('a') || wrap) : null;
			if (alvo) alvo.click();
			btn.classList.add('on');
		});
	});
}
window.frenteEscolherProduto = function(id){
	id = String(id);
	if (window.jQuery) {
		var $s = jQuery('#kt_select2_1');
		if ($s.length) $s.val(id).trigger('change');
	}
	document.querySelectorAll('[id="atalho_add"]').forEach(function(el){
		el.classList.toggle('is-on', el.getAttribute('data-pid') === id);
	});
	frenteMostrarAdicionais(id);
};
function frenteDecorarProds(){
	document.querySelectorAll('[id="atalho_add"]').forEach(function(el){
		if (el.getAttribute('data-frente') === '1') return;
		var oc = el.getAttribute('onclick') || '';
		var m = oc.match(/(\d+)/);
		if (!m) return;
		el.setAttribute('data-pid', m[1]);
		el.setAttribute('data-frente', '1');
		el.onclick = function(ev){ if (ev) ev.preventDefault(); frenteEscolherProduto(m[1]); };
	});
}
(function(){
	var KEY = 'dtech_frente_modo_cardapio';
	var btn = document.getElementById('btn-modo-cardapio');
	function aplicar(on){
		document.documentElement.classList.toggle('modo-cardapio', !!on);
		if (btn) btn.textContent = on ? 'Modo cardápio (ativo)' : 'Modo cardápio';
		try { localStorage.setItem(KEY, on ? '1' : '0'); } catch (e) {}
		var sel = document.getElementById('kt_select2_1');
		if (sel && sel.value && sel.value !== 'null') frenteMostrarAdicionais(sel.value);
	}
	try { localStorage.setItem(KEY, '0'); document.documentElement.classList.remove('modo-cardapio'); } catch (e) {}
	if (window.jQuery) {
		jQuery(document).on('change', '#kt_select2_1', function(){
			var id = jQuery(this).val();
			if (!id || id === 'null') { frenteMostrarAdicionais(0); return; }
			frenteMostrarAdicionais(id);
		});
	}
	function ligar(){
		frenteDecorarProds();
		var prods = document.getElementById('prods');
		if (prods && window.MutationObserver && !prods.__frenteObs) {
			prods.__frenteObs = new MutationObserver(function(){ frenteDecorarProds(); });
			prods.__frenteObs.observe(prods, { childList: true, subtree: true });
		}
	}
	if (document.readyState === 'complete') ligar();
	else window.addEventListener('load', ligar);
})();
</script>


<script>
function frenteAviso(msg){
	var t = document.createElement('div');
	t.className = 'frente-toast';
	t.textContent = msg;
	document.body.appendChild(t);
	setTimeout(function(){ t.style.opacity = '0'; }, 2200);
	setTimeout(function(){ if (t.parentNode) t.parentNode.removeChild(t); }, 2600);
}
function frenteProdutoOk(){
	var sel = document.getElementById('kt_select2_1');
	var v = sel ? String(sel.value || '').trim() : '';
	var id = v.split('-')[0];
	return /^\d+$/.test(id);
}
function frentePodeAdicionarItem(){
	if (frenteProdutoOk()) return true;
	frenteAviso('Adicione um produto antes de adicionar.');
	return false;
}
function frenteAddAdicional(id, el){
	if (!frenteProdutoOk()) {
		frenteAviso('Adicione um produto antes de adicionar.');
		return;
	}
	if (window.jQuery) {
		jQuery('#kt_select2_2').val(String(id)).trigger('change');
	} else {
		var sel = document.getElementById('kt_select2_2');
		if (sel) sel.value = String(id);
	}
	var wrap = document.getElementById('btn-add-adicional');
	var alvo = wrap ? wrap.querySelector('a') : null;
	if (alvo) alvo.click();
	if (el) el.classList.add('on');
}
function frenteLimparAdicionais(){
	var caixa = document.getElementById('adicioanais-html');
	if (!caixa) return;
	caixa.querySelectorAll('.card-label, h4, option').forEach(function(n){
		var t = (n.textContent || '');
		var c = t.replace(/[\u0000-\u001F\u007F\uFFFD]/g, '').replace(/>|&|</gi, ' ').replace(/\s+/g, ' ').trim();
		if (c && c !== t.trim()) n.textContent = c;
	});
	var sel = document.getElementById('kt_select2_2');
	if (!sel) return;
	Array.prototype.forEach.call(sel.options, function(op){
		if (!op.value) return;
		var t = op.text || '';
		var c = t.replace(/[\u0000-\u001F\u007F\uFFFD]/g, '').replace(/>|&|</gi, ' ').replace(/\s+/g, ' ').trim();
		var p = c.split('>');
		if (p.length > 1) c = p[p.length - 1].trim();
		if (c && c !== t) op.text = c;
	});
}
function frentePlaceholderAdicional(){
	if (!window.jQuery || !jQuery.fn.select2) return;
	var $el = jQuery('#kt_select2_2');
	if (!$el.length) return;
	var ph = 'Escolha um adicional';
	var $opt = $el.find('option[value=""]');
	if ($opt.length) $opt.text(ph);
	else $el.prepend('<option value="">'+ph+'</option>');
	try { if ($el.data('select2')) $el.select2('destroy'); } catch (e) {}
	$el.select2({ placeholder: ph, allowClear: true, width: '100%' });
	frenteLimparAdicionais();
	var caixa = document.getElementById('adicioanais-html');
	if (caixa && window.MutationObserver && !caixa.__frenteAds) {
		caixa.__frenteAds = new MutationObserver(frenteLimparAdicionais);
		caixa.__frenteAds.observe(caixa, { childList: true, subtree: true });
	}
}
window.addEventListener('load', function(){
	frentePlaceholderAdicional();
	setTimeout(frentePlaceholderAdicional, 500);
});
</script>

@endsection