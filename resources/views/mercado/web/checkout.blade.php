@extends('mercado.web.layout')
@section('content')
<h2 class="mw-title">Finalizar</h2>
<form method="post" action="/mercado/finalizar">@csrf
<div class="mw-section"><h3>Entrega</h3>
<div class="mw-radio">
<label><input type="radio" name="tipo_entrega" value="entrega" checked> Entregar</label>
<label><input type="radio" name="tipo_entrega" value="retirada"> Retirar</label>
</div>
@if(count($bairros))
<label class="mw-label">Bairro / taxa</label>
<select class="mw-input" name="bairro_id">
<option value="">Selecione</option>
@foreach($bairros as $b)
<option value="{{ $b->id }}">{{ $b->nome }} — R$ {{ number_format($b->valor_entrega,2,',','.') }}</option>
@endforeach
</select>
@endif
@foreach($enderecos as $e)
<label style="display:block;border:1.5px solid #E2E8F0;border-radius:12px;padding:10px;margin-bottom:8px;font-size:13px;text-align:left">
<input type="radio" name="endereco_id" value="{{ $e->id }}" {{ $e->padrao?'checked':'' }}>
<strong>{{ $e->rua }}, {{ $e->numero }}</strong><br>{{ $e->bairro }}
</label>
@endforeach
<details><summary style="font-weight:700;font-size:13px">Novo endereço</summary>
<input class="mw-input" name="rua" placeholder="Rua"><input class="mw-input" name="numero" placeholder="Nº">
<input class="mw-input" name="bairro" placeholder="Bairro"><input class="mw-input" name="cidade" placeholder="Cidade">
<input class="mw-input" name="uf" maxlength="2" placeholder="UF"><input class="mw-input" name="cep" placeholder="CEP">
</details>
</div>
<div class="mw-section"><h3>Pagamento</h3>
<div class="mw-radio">
<label><input type="radio" name="forma_pagamento" value="dinheiro" checked> Dinheiro</label>
<label><input type="radio" name="forma_pagamento" value="cartao"> Cartão</label>
<label><input type="radio" name="forma_pagamento" value="pix"> PIX</label>
</div>
<label class="mw-label">Troco para</label><input class="mw-input" name="troco_para">
<label class="mw-label">Observação</label><input class="mw-input" name="observacao">
</div>
<div class="mw-section"><div class="mw-line"><span>Total</span><strong style="color:#0369A1">R$ {{ number_format($carrinhoTotal,2,',','.') }}</strong></div></div>
<button class="mw-btn mw-btn-primary">Confirmar pedido</button>
</form>
@endsection
