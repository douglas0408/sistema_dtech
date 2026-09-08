@extends('delivery.default')
@section('content')

<style id="wa-fp-fix">
#anime, lottie-player { display: none !important; height: 0 !important; overflow: hidden !important; }
.wa-fp-total{
	text-align:center;background:#111827;color:#fff;border-radius:14px;
	padding:14px 16px;margin:8px 8px 16px;
}
.wa-fp-total span{display:block;font-size:13px;font-weight:700;opacity:.85;text-transform:uppercase;}
.wa-fp-total strong{display:block;font-size:28px;font-weight:900;margin-top:4px;}
.ent-wrap, .pay-wrap, #content > .container, section.blog_w3ls .container {
	max-width: 520px !important; margin-left: auto !important; margin-right: auto !important;
	width: 100% !important; padding-left: 12px !important; padding-right: 12px !important;
	box-sizing: border-box !important;
}
.ent-title{font-size:22px!important;font-weight:900!important;text-align:center!important;}
.ent-sub{font-size:14px!important;text-align:center!important;}
.ent-ops{display:grid!important;grid-template-columns:1fr!important;gap:12px!important;}
@media(min-width:480px){.ent-ops{grid-template-columns:1fr 1fr!important;}}
.ent-op{min-height:110px!important;padding:16px!important;border-radius:16px!important;}
.ent-op .ico{font-size:34px!important;}
.ent-op .ttl{font-size:17px!important;font-weight:900!important;}
#form-novo-endereco, .form-addr{
	background:#F8FAFC;border:1.5px solid #E5E7EB;border-radius:16px;padding:14px !important;margin-top:10px;
}
.form-addr h4{font-size:17px!important;font-weight:900!important;text-align:center;margin:0 0 12px!important;}
.form-addr .fg{margin-bottom:12px!important;}
.form-addr label{font-size:13px!important;font-weight:800!important;display:block;margin-bottom:4px;}
.form-addr input, .form-addr select, .form-addr .fr,
#telefone, #observacao, #cupom, #troco_para{
	min-height:48px!important;font-size:16px!important;border-radius:12px!important;width:100%!important;box-sizing:border-box!important;
}
.form-addr .row2{display:grid!important;grid-template-columns:1fr 1fr!important;gap:10px!important;}
@media(max-width:400px){.form-addr .row2{grid-template-columns:1fr!important;}}
.addr-list{display:grid!important;grid-template-columns:1fr!important;gap:10px!important;}
.addr-card{padding:14px!important;border-radius:14px!important;border:2px solid #E5E7EB!important;}
.addr-card .rua{font-size:16px!important;font-weight:900!important;}
#btn-add-endereco, .btn-salvar-end{
	width:100%!important;min-height:50px!important;font-size:15px!important;font-weight:800!important;border-radius:12px!important;
}
.btn-salvar-end{background:#0BB783!important;color:#fff!important;border:0!important;}
.pay-card{min-height:60px!important;padding:14px 16px!important;}
.pay-card .lbl{font-size:16px!important;font-weight:900!important;}
.btn-finalizar-modern{min-height:56px!important;font-size:18px!important;}
#map, .map-box, #toggle-mapa, #gal2, .pop-overlay{display:none!important;}
.form-group .col-lg-4, .form-group .col-10, .form-group .col-12, .form-group .col-8{
	max-width:100%!important;flex:0 0 100%!important;width:100%!important;padding-left:0!important;padding-right:0!important;
}
</style>


<style type="text/css">

.pulsate {
	-webkit-animation: pulsate 3s ease-out;
	-webkit-animation-iteration-count: infinite; 
	opacity: 0.5;
}
@-webkit-keyframes pulsate {
	0% { 
		opacity: 0.5;
	}
	50% { 
		opacity: 1.0;
	}
	100% { 
		opacity: 0.5;
	}
}
#map{
	width: 100%;
	height: 500px;
	background: #999;
}

.margin{
	margin-top: 10px;
}



@media only screen and (max-width: 400px) {
	#endereco-modal{
		width: 100%; height: 100%; margin-left: 0px;
	}

	.modal-body { height: 500px; margin-left: 0px;}
	.popup{
		margin-left: 0px;
	}
}
@media only screen and (min-width: 401px) and (max-width: 1699px){
	#endereco-modal{
		width: 100%;
	}

	.modal-body{
		height: 600px;
		overflow-y: auto;
		width: 380px;
		margin-left: 0px;

	}

}


</style>



<div class="row" id="content" style="display: block;">
	<div class="container">
		<div class="wa-fp-total">
			<span>Total do pedido</span>
			<strong>R$ {{ number_format($total, 2, ',', '.') }}</strong>
		</div>
	</div>


	<!-- <input id="nome-cliente" type="hidden" value="{{$pedido->cliente->nome}} {{$pedido->cliente->sobre_nome}}" name=""> -->
	<input type="hidden" id="email-cliente" value="{{$cliente->email}}">

	
<style>
.ent-wrap{max-width:820px;margin:0 auto 8px;}
.ent-title{font-size:20px;font-weight:800;color:#1a1a2e;margin:0 0 6px;text-align:center;}
.ent-sub{text-align:center;color:#7E8299;font-size:14px;margin:0 0 16px;font-weight:600;}
.ent-ops{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;}
@media(max-width:575px){.ent-ops{grid-template-columns:1fr;}}
.ent-op{border:2px solid #E4E8F0;border-radius:16px;padding:18px 14px;background:#fff;cursor:pointer;text-align:center;transition:.15s;user-select:none;}
.ent-op:hover{border-color:#3699FF;}
.ent-op.active{border-color:#0BB783;background:#E8FFF3;box-shadow:0 0 0 3px rgba(11,183,131,.18);}
.ent-op .ico{font-size:28px;line-height:1;margin-bottom:8px;}
.ent-op .ttl{font-weight:800;font-size:16px;color:#1a1a2e;margin:0;}
.ent-op .desc{font-size:12px;color:#7E8299;font-weight:600;margin:4px 0 0;}
.ent-badge{display:none;margin-top:8px;font-size:11px;font-weight:800;color:#0BB783;text-transform:uppercase;letter-spacing:.4px;}
.ent-op.active .ent-badge{display:inline-block;}
.ent-panel{display:none;margin-top:8px;}
.ent-panel.show{display:block;}
.addr-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px;margin-bottom:14px;}
.addr-card{border:1.5px solid #E4E8F0;border-radius:14px;padding:14px;background:#fff;cursor:pointer;transition:.15s;}
.addr-card:hover{border-color:#3699FF;}
.addr-card.active{border-color:#0BB783;background:#E8FFF3;box-shadow:0 0 0 2px rgba(11,183,131,.2);}
.addr-card .rua{font-weight:800;font-size:14px;color:#1a1a2e;margin:0;}
.addr-card .comp{font-size:13px;color:#5E6278;margin:4px 0 0;font-weight:600;}
.addr-card .ref{font-size:12px;color:#A1A5B7;margin:4px 0 0;}
.form-addr{border:1px solid #EEF1F6;border-radius:16px;padding:16px;background:#FBFCFD;margin-top:8px;}
.form-addr h4{font-size:15px;font-weight:800;margin:0 0 12px;color:#1a1a2e;}
.form-addr .fg{margin-bottom:10px;}
.form-addr label{font-size:12px;font-weight:800;color:#7E8299;display:block;margin-bottom:4px;}
.form-addr input,.form-addr select{width:100%;min-height:46px;border:1.5px solid #E4E8F0;border-radius:10px;padding:8px 12px;font-size:16px;font-weight:600;}
.form-addr .row2{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
@media(max-width:575px){.form-addr .row2{grid-template-columns:1fr;}}
.btn-salvar-end{width:100%;min-height:48px;border:none;border-radius:12px;font-weight:800;font-size:15px;background:linear-gradient(135deg,#3699FF,#2A7DE1);color:#fff;cursor:pointer;margin-top:6px;}
.btn-salvar-end:disabled{opacity:.45;cursor:not-allowed;}
.btn-map-toggle{width:100%;min-height:42px;border:1.5px dashed #B5B5C3;border-radius:10px;background:#fff;color:#5E6278;font-weight:700;font-size:13px;cursor:pointer;margin:8px 0;}
.map-box{display:none;margin-top:8px;}
.map-box.show{display:block;}
#map{width:100%;height:260px;border-radius:12px;background:#e9ecef;}
.ent-hint{font-size:12px;color:#A1A5B7;font-weight:600;margin-top:4px;}
#cep-status{font-size:12px;font-weight:700;margin-top:4px;}
</style>


<style id="wa-entrega-mobile">
/* Entrega + pagamento maiores no celular */
.ent-wrap{max-width:720px;margin:0 auto;padding:8px 10px 20px;}
.ent-title{font-size:24px!important;font-weight:900!important;color:#111827!important;margin:8px 0 6px!important;text-align:center;}
.ent-sub{font-size:15px!important;font-weight:600!important;color:#6b7280!important;text-align:center;margin:0 0 16px!important;}
.ent-ops{display:grid!important;grid-template-columns:1fr!important;gap:12px!important;margin-bottom:16px!important;}
@media(min-width:520px){.ent-ops{grid-template-columns:1fr 1fr!important;}}
.ent-op{
	border:2px solid #E5E7EB!important;border-radius:16px!important;padding:18px 14px!important;
	background:#fff!important;text-align:center!important;cursor:pointer!important;
	min-height:120px!important;display:flex!important;flex-direction:column!important;
	align-items:center!important;justify-content:center!important;position:relative!important;
}
.ent-op .ico{font-size:36px!important;line-height:1!important;margin-bottom:8px!important;}
.ent-op .ttl{font-size:18px!important;font-weight:900!important;color:#111827!important;margin:0 0 4px!important;}
.ent-op .desc{font-size:14px!important;font-weight:600!important;color:#6b7280!important;margin:0!important;}
.ent-op.active,.ent-op.selected{border-color:#0BB783!important;box-shadow:0 0 0 3px rgba(11,183,131,.18)!important;background:#F0FDF9!important;}
.ent-badge{display:none;font-size:11px;font-weight:800;color:#0BB783;margin-top:8px;}
.ent-op.active .ent-badge,.ent-op.selected .ent-badge{display:inline-block;}
.addr-card{
	border:2px solid #E5E7EB!important;border-radius:14px!important;padding:14px!important;
	min-height:72px!important;
}
.addr-card .rua{font-size:16px!important;font-weight:900!important;margin:0 0 4px!important;}
.addr-card .comp,.addr-card .ref{font-size:13px!important;font-weight:600!important;color:#6b7280!important;margin:0!important;}
.addr-card.selected,.addr-card.active{border-color:#3699FF!important;background:#F0F7FF!important;}
.form-addr h4{font-size:18px!important;font-weight:900!important;}
.form-addr label{font-size:13px!important;font-weight:800!important;color:#374151!important;}
.form-addr input,.form-addr select,.form-addr .fr{
	min-height:48px!important;font-size:16px!important;border-radius:12px!important;width:100%!important;
}
.btn-map-toggle,.btn-salvar-end,#btn-add-endereco{
	min-height:48px!important;font-size:15px!important;font-weight:800!important;border-radius:12px!important;
	width:100%!important;padding:12px 14px!important;
}
.btn-salvar-end{background:#0BB783!important;color:#fff!important;border:0!important;}
#telefone,#observacao,#cupom,#troco_para{
	min-height:48px!important;font-size:16px!important;border-radius:12px!important;
}
.pay-card{min-height:64px!important;padding:16px!important;}
.pay-card .lbl{font-size:16px!important;}
.btn-finalizar-modern{min-height:56px!important;font-size:18px!important;padding:18px!important;}
#toggle-mapa,.map-box,#map{display:none!important;}
.ent-panel p{font-size:15px!important;}
label.mb-2{font-size:14px!important;font-weight:800!important;}
</style>

<section class="blog_w3ls py-4">
	<div class="container">
		<div class="ent-wrap">
			<h3 class="ent-title">Forma de Entrega</h3>
			<p class="ent-sub">Escolha retirar no balcão ou receber no endereço</p>

			<input type="hidden" id="lat_padrao" value="{{ getenv('LATITUDE_PADRAO') }}">
			<input type="hidden" id="lng_padrao" value="{{ getenv('LONGITUDE_PADRAO') }}">
			<input type="hidden" id="usar_bairros" value="{{ $usar_bairros }}">
			<input type="hidden" id="cliente_id" value="{{ $cliente->id }}">
			<input type="hidden" id="_token" value="{{ csrf_token() }}">
			<input type="hidden" id="entrega_modo" value="">

			<div class="ent-ops">
				<div class="ent-op" id="op-balcao" role="button" tabindex="0">
					<div class="ico">🏪</div>
					<p class="ttl">Retirar no Balcão</p>
					<p class="desc">Você busca o pedido no local</p>
					<span class="ent-badge">Selecionado</span>
				</div>
				<div class="ent-op" id="op-entrega" role="button" tabindex="0">
					<div class="ico">🛵</div>
					<p class="ttl">Receber no Endereço</p>
					<p class="desc">Delivery no local informado</p>
					<span class="ent-badge">Selecionado</span>
				</div>
			</div>

			<div class="ent-panel" id="panel-entrega" data-tem-endereco="{{ count($enderecos) > 0 ? 1 : 0 }}">
				@if(count($enderecos) > 0)
				<p style="font-weight:800;font-size:14px;margin:0 0 8px;">Seus endereços</p>
				<div class="addr-list" id="lista-enderecos">
					@foreach($enderecos as $e)
					<div class="addr-card" data-id="{{ $e->id }}" id="endereco_select_{{ $e->id }}">
						<p class="rua">{{ $e->rua }}, {{ $e->numero }}</p>
						<p class="comp">{{ $e->bairroComValor() }}@if(!empty($e->cep)) · CEP {{ $e->cep }}@endif</p>
						<p class="ref">Ref: {{ $e->referencia }}</p>
					</div>
					@endforeach
				</div>
				@else
				<p class="text-warning" style="font-weight:700;">Você ainda não possui endereços cadastrados.</p>
				@endif

				<button type="button" class="btn-map-toggle" id="btn-add-endereco" style="margin-bottom:10px;">＋ Adicionar novo endereço</button>
				<div class="form-addr" id="form-novo-endereco" style="display:none;">
					<h4>Cadastrar endereço</h4>
					<div class="fg">
						<label for="cep">CEP</label>
						<input type="text" id="cep" inputmode="numeric" placeholder="00000-000" maxlength="9" autocomplete="postal-code">
						<div id="cep-status"></div>
					</div>
					<div class="fg">
						<label for="rua">Rua</label>
						<input type="text" id="rua" class="fr" placeholder="Nome da rua" autocomplete="street-address">
					</div>
					<div class="row2">
						<div class="fg">
							<label for="numero">Número</label>
							<input type="text" id="numero" class="fr" placeholder="Nº">
						</div>
						<div class="fg">
							<label for="bairro">Bairro</label>
							@if($usar_bairros == 1)
							<select id="bairro" class="fr">
								<option value="">Selecione o bairro...</option>
								@foreach($bairros as $b)
								<option value="id:{{ $b->id }}">{{ $b->nome }} - R$ {{ number_format($b->valor_entrega, 2, ',', '.') }}</option>
								@endforeach
							</select>
							@else
							<input type="text" id="bairro" class="fr" placeholder="Bairro">
							@endif
						</div>
					</div>
					<div class="fg">
						<label for="referencia">Referência / complemento</label>
						<input type="text" id="referencia" class="fr" placeholder="Apto, bloco, ponto de referência">
					</div>

					{{-- Mapa removido: cadastro apenas por CEP/endereço --}}
					<input type="hidden" id="lat" value="">
					<input type="hidden" id="lng" value="">

					<button type="button" class="btn-salvar-end" id="salvar_endereco" disabled>Salvar endereço</button>
				</div>
			</div>
		</div>
	</div>
</section>

	<hr>

	<div class="container">
		<div id="acrescimo-entrega" style="display: none" class="form-group"><br>
			<h4 style="margin-left: 10px;">Acrescimo de entrega R$ <strong id="valor-entrega" style="color: red;">
				
			</strong></h4>
			<h5 id="frete-gratuito" style="margin-left: 10px; display: none; color: blue;">Seu frete é gratuito para este endereço</h5>

		</div>

		<h5 id="entrega-distante" style="margin-left: 10px; display: none; color: red;">Este endereço excede o limite de nossas entregas: maximo {{$maximo_km_entrega}} KM</h5>

		<div class="form-group">
			<div class="col-lg-4 col-md-6 col-10">
				<label class="mb-2">Celular para contato</label>
				<input type="text" value="{{$ultimoPedido != null ? $ultimoPedido->telefone : $cliente->celular}}" class="form-control" id="telefone" required="">
			</div>
		</div>

		<div class="form-group">
			<div class="col-lg-12 col-md-12 col-12">
				<label class="mb-2">Observação do Pedido (opcional)</label>
				<input type="text" class="form-control" id="observacao" required="">
			</div>
		</div>

		<br>
		<div class="form-group">
			<div class="col-lg-4 col-md-4 col-8">
				<label style="color: red" class="mb-2">Cupom de Desconto (opcional)</label>
				<input type="text" class="form-control" id="cupom" value="{{$cupom > 0 ? $cupom : ''}}" required="">
			</div>
		</div>

		<div id="desconto" style="display: none" class="col-lg-4 col-md-4 col-8">
			<h4>Valor do cupom: <strong style="color: green" id="valor-cupom"></strong></h4><br>
		</div>

		<div id="cupom-invalido" style="display: none" class="col-lg-4 col-md-4 col-8">
			<h4 style="color: red">Cupom inválido</h4><br>
		</div>
	</div>

	<section class="blog_w3ls py-5">
		<div class="container pb-xl-5 pb-lg-3">
			<div class="title-section text-center mb-md-5 mb-4">
				<h3 class="w3ls-title mb-3">Forma de Pagamento</h3>

			</div>
			<div class="container">

				
<style>
.pay-wrap{max-width:720px;margin:16px auto 0;}
.pay-title{font-size:18px;font-weight:800;color:#1a1a2e;margin:0 0 12px;}
.pay-options{display:grid;gap:10px;}
.pay-card{
	border:1.5px solid #E4E8F0;border-radius:14px;padding:14px 16px;background:#fff;
	display:flex;align-items:center;gap:12px;cursor:pointer;transition:.15s;
	position:relative;
}
.pay-card:hover{border-color:#3699FF;}
.pay-card.active{border-color:#3699FF;box-shadow:0 0 0 3px rgba(54,153,255,.15);background:#F3F9FF;}
/* Radio alinhado, sem sobrepor o texto */
.pay-card input[type="radio"]{
	position:static !important;
	width:20px !important;
	height:20px !important;
	min-width:20px;
	margin:0 !important;
	flex-shrink:0;
	accent-color:#3699FF;
	float:none !important;
}
.pay-card .form-check-input{
	position:static !important;
	margin-top:0 !important;
	margin-left:0 !important;
}
.pay-card .lbl{flex:1;font-weight:800;font-size:15px;color:#1a1a2e;line-height:1.3;}
.pay-card .tag{font-size:11px;font-weight:700;color:#7E8299;white-space:nowrap;}
.pay-card img{width:40px;height:auto;flex-shrink:0;}
.pay-extra{margin-top:10px;padding:12px;border-radius:12px;background:#F8F9FC;border:1px solid #EEF1F6;display:none;}
.pay-extra label{font-size:12px;font-weight:700;color:#7E8299;display:block;margin-bottom:4px;}
.pay-extra input,.pay-extra select{min-height:46px;border-radius:10px!important;font-size:16px!important;width:100%;}
.btn-finalizar-modern{
	width:100%;border:none;border-radius:14px;padding:16px;font-weight:800;font-size:17px;
	background:linear-gradient(135deg,#0BB783,#0A9B6F);color:#fff;margin-top:14px;
	box-shadow:0 8px 20px rgba(11,183,131,.3);cursor:pointer;
}
#mp-pix-box{text-align:center;display:none;margin-top:14px;padding:16px;border-radius:14px;background:#fff;border:1px solid #E4E8F0;}
#mp-pix-box img{max-width:220px;margin:10px auto;display:block;}
#mp-pix-code{word-break:break-all;font-size:12px;background:#F3F6F9;padding:10px;border-radius:8px;}
.mp-card-fields{display:none;margin-top:10px;}
.mp-card-fields .row-mp{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
@media(max-width:575px){.mp-card-fields .row-mp{grid-template-columns:1fr;}.pay-card .tag{display:none;}}

/* Endereco / balcao cards clicaveis */
.card.med-blog{cursor:pointer;transition:background .15s,box-shadow .15s;}
.card.med-blog:hover{box-shadow:0 4px 14px rgba(0,0,0,.08);}
#endereco_select_balcao.selected-end,
.card.med-blog.selected-end{background:#81c784 !important;}

/* Modal endereco mapa */
#gal2.pop-overlay:target,
#gal2.show-map{
	display:block !important;
	visibility:visible !important;
	opacity:1 !important;
	z-index:9999;
}
#map{width:100%;height:280px;background:#e9ecef;border-radius:10px;}
</style>

<div class="pay-wrap">
	<p class="pay-title">Forma de pagamento</p>
	<div class="pay-options">
		<label class="pay-card" id="card-dinheiro" for="dinheiro">
			<input type="radio" name="gridRadios" id="dinheiro" value="dinheiro">
			<span class="lbl">1 · Dinheiro</span>
			<span class="tag">Troco opcional</span>
			<img src="/imgs/100-real.png" alt="Dinheiro">
		</label>
		<div class="pay-extra" id="div_do_troco">
			<label for="troco_para">Troco para (opcional)</label>
			<input type="text" class="form-control" id="troco_para" placeholder="Ex: {{ $total%10 == 0 ? $total : ((int)($total/10) +1)*10 }},00">
			<small class="text-muted">Se nao precisar de troco, deixe em branco.</small>
		</div>

		<label class="pay-card" id="card-cartao" for="cartao_mp">
			<input type="radio" name="gridRadios" id="cartao_mp" value="cartao">
			<span class="lbl">2 · Cartao Credito/Debito</span>
			<span class="tag">Mercado Pago</span>
			<img src="/imgs/debit-card.png" alt="Cartao">
		</label>
		<div class="pay-extra mp-card-fields" id="div_cartao_mp">
			<div class="form-group">
				<label>Numero do cartao</label>
				<input type="text" class="form-control" id="mp_card_number" maxlength="19" placeholder="ACCT-000003" autocomplete="cc-number">
			</div>
			<div class="row-mp">
				<div class="form-group">
					<label>Validade (MM/AA)</label>
					<input type="text" class="form-control" id="mp_card_exp" maxlength="5" placeholder="12/28" autocomplete="cc-exp">
				</div>
				<div class="form-group">
					<label>CVV</label>
					<input type="text" class="form-control" id="mp_card_cvv" maxlength="4" placeholder="123" autocomplete="cc-csc">
				</div>
			</div>
			<div class="form-group">
				<label>Nome no cartao</label>
				<input type="text" class="form-control" id="mp_card_name" placeholder="Como esta no cartao">
			</div>
			<div class="row-mp">
				<div class="form-group">
					<label>CPF do titular</label>
					<input type="text" class="form-control" id="mp_doc_number" placeholder="000.000.000-00">
				</div>
				<div class="form-group">
					<label>Parcelas</label>
					<select class="form-control" id="mp_installments">
						<option value="1">1x</option>
					</select>
				</div>
			</div>
		</div>

		<label class="pay-card" id="card-pix" for="pix_mp">
			<input type="radio" name="gridRadios" id="pix_mp" value="pix">
			<span class="lbl">3 · Carteira Digital (PIX)</span>
			<span class="tag">Mercado Pago</span>
			<img src="/imgs/debit-card.png" alt="PIX" style="opacity:.85">
		</label>
	</div>

	<input type="hidden" id="mp_public_key" value="{{ getenv('MERCADOPAGO_PUBLIC_KEY') }}">
	<input type="hidden" id="mp_enabled" value="{{ (strlen(getenv('MERCADOPAGO_ACCESS_TOKEN') ?: '') > 10 && strlen(getenv('MERCADOPAGO_PUBLIC_KEY') ?: '') > 10) ? '1' : '0' }}">

	<div id="mp-pix-box">
		<p style="font-weight:800;margin:0;">Pague com PIX</p>
		<p class="text-muted" style="font-size:13px;">Escaneie o QR Code ou copie o codigo</p>
		<img id="mp-pix-qr" src="" alt="QR Code PIX">
		<div id="mp-pix-code"></div>
		<button type="button" class="btn btn-outline-primary btn-sm mt-2" id="mp-copy-pix">Copiar codigo PIX</button>
		<p class="mt-2" id="mp-pix-status" style="font-weight:700;color:#3699FF;">Aguardando pagamento...</p>
	</div>
</div>


			</div>

		</div>
	</section>

	<input type="hidden" id="pedido_id" value="{{$pedido->id}}">
	<input type="hidden" id="total-init" value="{{$total}}">

	<button type="button" id="finalizar-venda" class="btn-finalizar-modern">
		<span class="fa fa-check"></span> FINALIZAR <strong id="total"></strong>
	</button>
	<br>
</div>

<!-- formulario de endereco agora e inline -->
<div id="modal-pagseguro" class="pop-overlay">
	<div style="overflow-y: scroll; overflow-x: scroll;" class="popup">
		<div class="row" id="div-cartao-antigo" @if(sizeof($cartoes) > 0) style="display: block" @else style="display: none" @endif>
			<div class="col-sm-12">
				<h6>Cartões utilizados em compras anteriores:</h6>
			</div><br>

			@foreach($cartoes as $c)
			<div class="col-sm-12">
				<div class="row">
					<div class="col-sm-4">

						<input class="form-check-input" type="radio" name="escolha-cartao" value="{{$c}}">
						<img width="100" src="https://stc.pagseguro.uol.com.br/public/img/payment-methods-flags/68x30/{{$c['bandeira']}}.png">

					</div>
					<div class="col-sm-8" >

						
						<label class="form-check-label" style="color: #555; margin-top: 8px; ">
							Número: {{$c['numero_cartao']}}
						</label><br>
						<label class="form-check-label" style="color: #555;">
							CPF: {{$c['cpf']}}
						</label>
					</div>

				</div>
			</div>

			@endforeach
			<hr>
			<div class="col-sm-12">
				<div class="row">
					<div class="col-sm-4">

						<input class="form-check-input" type="radio" name="escolha-cartao" value="null">
						<img width="70" src="/imgs/credit-card.png">

					</div>
					<div class="col-sm-8">

						<label class="form-check-label" style="font-size: 25px; margin-top: 10px; color: #555;">
							Novo Cartão
						</label><br>
						
					</div>

				</div>
			</div>

		</div><br>
		<div class="modal-body" id="div-pagar" @if(sizeof($cartoes) > 0) style="display: none" @else style="display: block" @endif>
			<div class="card-wrapper" style="margin-left: -20px;"></div>
			
			<form style="margin-top: 20px;">

				<div class="row">

					<div class="col-lg-12 col-md-12">
						<label class="">Número do Cartão</label>
						<input type="tel" class="form-control" id="number" name="number">
					</div>

					<div class="col-lg-12 col-md-12 margin">
						<label class="">Nome Impresso no Cartão</label>
						<input type="text" value="{{$pedido->cliente->nome}} {{$pedido->cliente->sobre_nome}}" class="form-control" id="nome" name="name">
					</div>

					<div class="col-lg-12 col-md-12 margin">
						<label class="">CPF</label>
						<input type="tel" class="form-control" id="cpf" name="cpf">
					</div>

					<div class="col-lg-12 col-md-12 margin">
						<label class="">Validade</label>
						<input type="tel" placeholder="**/****" class="form-control" id="validade" name="validade">
					</div>

					<div class="col-lg-12 col-md-12 margin">
						<label class="">CVC</label>
						<input type="tel" class="form-control" id="cvc" name="cvc">
					</div>

					<div class="col-lg-12 col-md-12 margin">
						<label>Parcelamento</label>
						<select id="fator" class="form-control">
						</select>

					</div>

				</div><br>

				<a style="color: #fff" type="button" id="finalizar-venda-cartao" class="btn btn-success btn-lg btn-block">
					<span class="fa fa-check mr-2"></span> FINALIZAR  <strong id="total-cartao"></strong> <i id="icon-spin" style="display: none;" class="fa fa-spinner fa-spin"></i>
				</a><br>
			</form>
		</div>
		<a class="close" href="#!"><i id="icon-spin" class="fa fa-close"></i></a>
		<a style="margin-right: 30px;" class="close" id="voltar"><i id="icon-spin" class="fa fa-arrow-circle-left"></i></a>
	</div>
</div>



<script src="https://sdk.mercadopago.com/js/v2"></script>
<script src="/jsd/forma_pagamento_mp.js"></script>
<script src="/jsd/forma_pagamento_entrega.js"></script>
@endsection
	
