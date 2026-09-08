@extends('delivery.default')
@section('content')
<style>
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
	margin-bottom:14px;
}
.ck-total span{display:block;font-size:13px;font-weight:800;opacity:.9;text-transform:uppercase;letter-spacing:.5px;}
.ck-total strong{display:block;font-size:32px;font-weight:900;margin-top:6px;line-height:1.1;}
.ck-resumo{
	background:#F8FAFC;
	border:2px solid #E5E7EB;
	border-radius:16px;
	padding:14px 16px;
	margin-bottom:14px;
	font-size:16px;
	font-weight:800;
	color:#374151;
}
.ck-resumo div{display:flex;justify-content:space-between;margin:6px 0;}
.ck-title{
	font-size:26px;
	font-weight:900;
	text-align:center;
	color:#111827;
	margin:10px 0 16px;
}
.pay-options{display:grid;gap:14px;}
.pay-card{
	border:3px solid #E5E7EB;
	border-radius:18px;
	padding:18px 16px;
	background:#fff;
	display:flex;
	align-items:center;
	gap:14px;
	cursor:pointer;
	min-height:84px;
	margin:0;
	box-shadow:0 4px 14px rgba(0,0,0,.04);
}
.pay-card input[type="radio"]{
	width:26px;height:26px;accent-color:#0BB783;flex-shrink:0;margin:0;position:static;
}
.pay-card .lbl{flex:1;font-size:19px;font-weight:900;color:#111827;line-height:1.25;}
.pay-card .tag{
	font-size:12px;font-weight:800;color:#6b7280;background:#F3F4F6;
	padding:6px 10px;border-radius:999px;white-space:nowrap;
}
.pay-card.active, .pay-card:has(input:checked){
	border-color:#0BB783;
	background:#F0FDF9;
	box-shadow:0 0 0 4px rgba(11,183,131,.15);
}
.pay-extra{display:none;background:#F8FAFC;border-radius:14px;padding:14px;margin:10px 0 4px;}
.pay-extra.show{display:block;}
.pay-extra label{font-size:14px;font-weight:900;display:block;margin-bottom:6px;}
.pay-extra input{
	width:100%;min-height:56px;font-size:18px;font-weight:700;border-radius:14px;
	border:2px solid #E5E7EB;padding:12px 14px;box-sizing:border-box;
}
.mp-card-fields{display:none;margin-top:10px;}
.mp-card-fields.show{display:block;}
.mp-card-fields input{
	width:100%;min-height:56px;font-size:18px;font-weight:700;border-radius:14px;
	border:2px solid #E5E7EB;padding:12px 14px;box-sizing:border-box;margin-bottom:10px;
}
.mp-card-fields .row-mp{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
#mp-pix-box{text-align:center;display:none;margin-top:12px;padding:16px;border-radius:16px;background:#fff;border:2px solid #E4E8F0;}
#mp-pix-box img{max-width:220px;margin:10px auto;display:block;}
#mp-pix-code{word-break:break-all;font-size:13px;background:#F3F6F9;padding:12px;border-radius:10px;font-weight:700;}
.ck-actions{display:flex;flex-direction:column;gap:12px;margin-top:18px;padding:4px 0 8px;}
.ck-btn{
	display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;
	width:100%;min-height:96px;padding:18px 14px;border-radius:16px;font-weight:900;font-size:18px;
	line-height:1.25;border:0;cursor:pointer;color:#fff !important;text-decoration:none !important;
	box-shadow:0 8px 20px rgba(0,0,0,.12);
}
.ck-btn .fa{font-size:24px;margin-bottom:8px;display:block;}
.ck-btn strong{display:block;margin-top:4px;font-size:18px;}
.ck-btn-pay{background:#0BB783;}
.ck-btn-back{background:#F3F4F6;color:#374151 !important;min-height:64px;font-size:16px;box-shadow:none;}
</style>

<div class="ck-wrap">
	<div class="ck-total">
		<span>Total a pagar</span>
		<strong id="total">R$ {{ number_format($totalPagar, 2, ',', '.') }}</strong>
	</div>

	<div class="ck-resumo">
		<div><span>Itens</span><span>R$ {{ number_format($total, 2, ',', '.') }}</span></div>
		@if($valorEntrega > 0)
		<div><span>Entrega</span><span>R$ {{ number_format($valorEntrega, 2, ',', '.') }}</span></div>
		@else
		<div><span>Entrega</span><span>{{ ($entrega['endereco_id'] ?? '') === 'balcao' ? 'Retirada no balcão' : 'Grátis / inclusa' }}</span></div>
		@endif
		@if($desconto > 0)
		<div style="color:#0BB783;"><span>Desconto</span><span>- R$ {{ number_format($desconto, 2, ',', '.') }}</span></div>
		@endif
	</div>

	<h3 class="ck-title">Forma de pagamento</h3>

	<input type="hidden" id="_token" value="{{ csrf_token() }}">
	<input type="hidden" id="pedido_id" value="{{ $pedido->id }}">
	<input type="hidden" id="total-init" value="{{ $totalPagar }}">
	<input type="hidden" id="mp_public_key" value="{{ getenv('MERCADOPAGO_PUBLIC_KEY') }}">
	<input type="hidden" id="mp_enabled" value="{{ (strlen(getenv('MERCADOPAGO_ACCESS_TOKEN') ?: '') > 10 && strlen(getenv('MERCADOPAGO_PUBLIC_KEY') ?: '') > 10) ? '1' : '0' }}">
	<input type="hidden" id="entrega_endereco_id" value="{{ $entrega['endereco_id'] ?? '' }}">
	<input type="hidden" id="entrega_telefone" value="{{ $entrega['telefone'] ?? '' }}">
	<input type="hidden" id="entrega_observacao" value="{{ $entrega['observacao'] ?? '' }}">
	<input type="hidden" id="entrega_valor" value="{{ $valorEntrega }}">
	<input type="hidden" id="entrega_desconto" value="{{ $desconto }}">
	<input type="hidden" id="entrega_cupom" value="{{ $entrega['cupom'] ?? '' }}">

	<div class="pay-options">
		<label class="pay-card" id="card-dinheiro" for="dinheiro">
			<input type="radio" name="gridRadios" id="dinheiro" value="dinheiro">
			<span class="lbl">1 · Dinheiro</span>
			<span class="tag">Troco opcional</span>
		</label>
		<div class="pay-extra" id="div_do_troco">
			<label for="troco_para">Troco para (opcional)</label>
			<input type="text" id="troco_para" placeholder="Ex: 50,00">
			<small style="font-size:13px;font-weight:700;color:#6b7280;">Se não precisar de troco, deixe em branco.</small>
		</div>

		<label class="pay-card" id="card-cartao" for="cartao_mp">
			<input type="radio" name="gridRadios" id="cartao_mp" value="cartao">
			<span class="lbl">2 · Cartão Crédito/Débito</span>
			<span class="tag">Mercado Pago</span>
		</label>
		<div class="pay-extra mp-card-fields" id="div_cartao_mp">
			<label>Número do cartão</label>
			<input type="text" id="cardNumber" inputmode="numeric" placeholder="Número do cartão" autocomplete="cc-number">
			<label>Nome no cartão</label>
			<input type="text" id="cardholderName" placeholder="Como está no cartão" autocomplete="cc-name">
			<div class="row-mp">
				<div>
					<label>Validade</label>
					<input type="text" id="cardExpiration" placeholder="MM/AA" autocomplete="cc-exp">
				</div>
				<div>
					<label>CVV</label>
					<input type="text" id="securityCode" inputmode="numeric" placeholder="CVV" autocomplete="cc-csc">
				</div>
			</div>
			<label>CPF do titular</label>
			<input type="text" id="identificationNumber" inputmode="numeric" placeholder="CPF">
		</div>

		<label class="pay-card" id="card-pix" for="pix_mp">
			<input type="radio" name="gridRadios" id="pix_mp" value="pix">
			<span class="lbl">3 · PIX</span>
			<span class="tag">Carteira digital</span>
		</label>
	</div>

	<div id="mp-pix-box">
		<p style="font-weight:900;font-size:16px;margin:0;">Pague com PIX</p>
		<p style="font-size:14px;font-weight:700;color:#6b7280;">Escaneie o QR Code ou copie o código</p>
		<img id="mp-pix-qr" src="" alt="QR Code PIX">
		<div id="mp-pix-code"></div>
		<button type="button" id="mp-copy-pix" class="ck-btn ck-btn-back" style="margin-top:10px;">Copiar código PIX</button>
		<p id="mp-pix-status" style="font-weight:800;color:#3699FF;font-size:15px;">Aguardando pagamento...</p>
	</div>

	<div class="ck-actions">
		<button type="button" class="ck-btn ck-btn-pay" id="finalizar-venda">
			<span class="fa fa-check"></span>
			FINALIZAR PEDIDO
			<strong id="total-btn">R$ {{ number_format($totalPagar, 2, ',', '.') }}</strong>
		</button>
		<a href="/carrinho/forma_pagamento" class="ck-btn ck-btn-back">
			← Voltar e alterar entrega
		</a>
	</div>
</div>

<script src="/jsd/forma_pagamento_pagina.js"></script>
<script src="https://sdk.mercadopago.com/js/v2"></script>
<script src="/jsd/forma_pagamento_mp.js"></script>
@endsection
