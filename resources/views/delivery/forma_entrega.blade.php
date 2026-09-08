@extends('delivery.default')
@section('content')
<style>
/* Checkout grande — mesmo espírito do carrinho */
.ck-wrap{
	width:100%;
	max-width:640px;
	margin:0 auto;
	padding:12px 12px 24px;
	box-sizing:border-box;
}
.ck-total{
	background:#111827;
	color:#fff;
	border-radius:16px;
	padding:18px 16px;
	text-align:center;
	margin-bottom:16px;
}
.ck-total span{
	display:block;
	font-size:13px;
	font-weight:800;
	opacity:.9;
	text-transform:uppercase;
	letter-spacing:.5px;
}
.ck-total strong{
	display:block;
	font-size:32px;
	font-weight:900;
	margin-top:6px;
	line-height:1.1;
}
.ck-title{
	font-size:26px;
	font-weight:900;
	text-align:center;
	color:#111827;
	margin:8px 0 6px;
	line-height:1.2;
}
.ck-sub{
	font-size:16px;
	font-weight:700;
	color:#6b7280;
	text-align:center;
	margin:0 0 18px;
	line-height:1.35;
}
.ck-ops{
	display:grid;
	grid-template-columns:1fr;
	gap:14px;
	margin-bottom:18px;
}
@media(min-width:520px){
	.ck-ops{grid-template-columns:1fr 1fr;}
}
.ck-op{
	border:3px solid #E5E7EB;
	border-radius:18px;
	padding:22px 16px;
	background:#fff;
	text-align:center;
	cursor:pointer;
	min-height:130px;
	display:flex;
	flex-direction:column;
	align-items:center;
	justify-content:center;
	user-select:none;
	box-shadow:0 4px 14px rgba(0,0,0,.05);
}
.ck-op .ico{font-size:42px;line-height:1;margin-bottom:10px;}
.ck-op .ttl{font-size:20px;font-weight:900;color:#111827;margin:0;}
.ck-op .desc{font-size:15px;font-weight:700;color:#6b7280;margin:6px 0 0;}
.ck-op.active{
	border-color:#0BB783;
	background:#F0FDF9;
	box-shadow:0 0 0 4px rgba(11,183,131,.18);
}
.ck-panel{display:none;margin-top:6px;}
.ck-panel.show{display:block;}
.ck-label{
	font-size:15px;
	font-weight:900;
	color:#111827;
	margin:0 0 10px;
}
.addr-list{display:grid;grid-template-columns:1fr;gap:12px;margin-bottom:14px;}
.addr-card{
	border:3px solid #E5E7EB;
	border-radius:16px;
	padding:16px;
	cursor:pointer;
	background:#fff;
	min-height:78px;
}
.addr-card .rua{font-size:18px;font-weight:900;margin:0 0 6px;color:#111827;}
.addr-card .comp,.addr-card .ref{font-size:14px;font-weight:700;color:#6b7280;margin:0;line-height:1.35;}
.addr-card.active{border-color:#3699FF;background:#F0F7FF;}
.ck-form{
	background:#F8FAFC;
	border:2px solid #E5E7EB;
	border-radius:16px;
	padding:16px;
	margin-top:10px;
}
.ck-form h4{font-size:18px;font-weight:900;text-align:center;margin:0 0 14px;}
.ck-form label,.ck-field label{
	display:block;
	font-size:14px;
	font-weight:900;
	margin-bottom:6px;
	color:#374151;
}
.ck-form input,.ck-form select,
.ck-field input{
	width:100%;
	min-height:56px;
	font-size:18px;
	font-weight:700;
	border-radius:14px;
	border:2px solid #E5E7EB;
	padding:12px 14px;
	box-sizing:border-box;
	margin-bottom:14px;
	background:#fff;
}
.ck-row2{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:420px){.ck-row2{grid-template-columns:1fr;}}
.ck-field{margin-bottom:4px;}
.ck-info{
	background:#FFF8E1;
	border-radius:14px;
	padding:14px 16px;
	font-size:15px;
	font-weight:800;
	color:#B78103;
	margin:10px 0;
	display:none;
}
.ck-info.show{display:block;}
#cep-status{font-size:13px;font-weight:800;margin:-6px 0 10px;}
/* Botões grandes — padrão carrinho */
.ck-actions{
	display:flex;
	flex-direction:column;
	gap:12px;
	margin-top:18px;
	padding:4px 0 8px;
}
.ck-btn{
	display:flex;
	flex-direction:column;
	align-items:center;
	justify-content:center;
	text-align:center;
	width:100%;
	min-height:96px;
	padding:18px 14px;
	border-radius:16px;
	font-weight:900;
	font-size:18px;
	line-height:1.25;
	border:0;
	cursor:pointer;
	color:#fff !important;
	text-decoration:none !important;
	box-shadow:0 8px 20px rgba(0,0,0,.12);
}
.ck-btn .fa{font-size:24px;margin-bottom:8px;display:block;}
.ck-btn strong{display:block;margin-top:4px;font-size:18px;}
.ck-btn-add{background:#E1F0FF;color:#3699FF !important;min-height:64px;font-size:16px;box-shadow:none;}
.ck-btn-save{background:#0BB783;min-height:64px;font-size:16px;}
.ck-btn-next{background:#3699FF;}
.ck-btn-pay{background:#0BB783;}
.ck-btn-back{
	background:#F3F4F6;
	color:#374151 !important;
	min-height:64px;
	font-size:16px;
	box-shadow:none;
}
</style>

<div class="ck-wrap">
	<div class="ck-total">
		<span>Total dos itens</span>
		<strong>R$ {{ number_format($total, 2, ',', '.') }}</strong>
	</div>

	<h3 class="ck-title">Forma de entrega</h3>
	<p class="ck-sub">Escolha retirar no balcão ou receber no endereço</p>

	<input type="hidden" id="_token" value="{{ csrf_token() }}">
	<input type="hidden" id="cliente_id" value="{{ $cliente->id }}">
	<input type="hidden" id="pedido_id" value="{{ $pedido->id }}">
	<input type="hidden" id="usar_bairros" value="{{ $usar_bairros }}">
	<input type="hidden" id="total-init" value="{{ $total }}">
	<input type="hidden" id="entrega_modo" value="">
	<input type="hidden" id="lat" value="">
	<input type="hidden" id="lng" value="">
	<input type="hidden" id="lat_padrao" value="{{ getenv('LATITUDE_PADRAO') }}">
	<input type="hidden" id="lng_padrao" value="{{ getenv('LONGITUDE_PADRAO') }}">

	<div class="ck-ops">
		<div class="ck-op we-op" id="op-balcao" role="button" tabindex="0">
			<div class="ico">🏪</div>
			<p class="ttl">Retirar no Balcão</p>
			<p class="desc">Você busca o pedido no local</p>
		</div>
		<div class="ck-op we-op" id="op-entrega" role="button" tabindex="0">
			<div class="ico">🛵</div>
			<p class="ttl">Receber no Endereço</p>
			<p class="desc">Delivery no local informado</p>
		</div>
	</div>

	<div class="ck-panel we-panel" id="panel-entrega" data-tem-endereco="{{ count($enderecos) > 0 ? 1 : 0 }}">
		@if(count($enderecos) > 0)
		<p class="ck-label">Seus endereços</p>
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
		<p class="ck-sub" style="color:#B78103;text-align:left;">Você ainda não possui endereços cadastrados.</p>
		@endif

		<button type="button" class="ck-btn ck-btn-add" id="btn-add-endereco">＋ Adicionar novo endereço</button>
		<div class="ck-form" id="form-novo-endereco" style="display:none;">
			<h4>Cadastrar endereço</h4>
			<label for="cep">CEP</label>
			<input type="text" id="cep" inputmode="numeric" placeholder="00000-000" maxlength="9" autocomplete="postal-code">
			<div id="cep-status"></div>
			<label for="rua">Rua</label>
			<input type="text" id="rua" class="fr" placeholder="Nome da rua" autocomplete="street-address">
			<div class="ck-row2">
				<div>
					<label for="numero">Número</label>
					<input type="text" id="numero" class="fr" placeholder="Nº">
				</div>
				<div>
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
			<label for="referencia">Referência / complemento</label>
			<input type="text" id="referencia" class="fr" placeholder="Apto, bloco, ponto de referência">
			<button type="button" class="ck-btn ck-btn-save" id="salvar_endereco" disabled>Salvar endereço</button>
		</div>
	</div>

	<div class="ck-info" id="acrescimo-entrega">Taxa de entrega: R$ <strong id="valor-entrega">0,00</strong></div>
	<div class="ck-info" id="entrega-distante">Este endereço excede o limite de entrega.</div>

	<div class="ck-field">
		<label for="telefone">Celular para contato</label>
		<input type="text" id="telefone" value="{{ $ultimoPedido != null ? $ultimoPedido->telefone : $cliente->celular }}" placeholder="(00) 00000-0000" inputmode="tel">
	</div>
	<div class="ck-field">
		<label for="observacao">Observação do pedido (opcional)</label>
		<input type="text" id="observacao" placeholder="Ex: sem cebola, interfone 12">
	</div>
	<div class="ck-field">
		<label for="cupom">Cupom de desconto (opcional)</label>
		<input type="text" id="cupom" value="{{ $cupom > 0 ? $cupom : '' }}" placeholder="Código">
	</div>
	<div class="ck-info" id="desconto" style="background:#E8FFF3;color:#0BB783;">Valor do cupom: <strong id="valor-cupom"></strong></div>
	<div class="ck-info" id="cupom-invalido" style="background:#FFE2E5;color:#F64E60;">Cupom inválido</div>

	<div class="ck-actions">
		<button type="button" class="ck-btn ck-btn-next" id="btn-ir-pagamento">
			<span class="fa fa-arrow-right"></span>
			Continuar para pagamento
		</button>
	</div>
</div>

<script src="/jsd/forma_pagamento_entrega.js"></script>
<script src="/jsd/forma_entrega_step.js"></script>
<script>
/* compat classes */
$(function(){
	$(document).on('click', '#op-balcao, #op-entrega', function(){
		$('.ck-op').removeClass('active');
		$(this).addClass('active');
		if(this.id === 'op-entrega'){ $('#panel-entrega').addClass('show').show(); }
		else { $('#panel-entrega').removeClass('show').hide(); }
	});
	$(document).on('click', '.addr-card', function(){
		$('.addr-card').removeClass('active');
		$(this).addClass('active');
	});
});
</script>
@endsection
