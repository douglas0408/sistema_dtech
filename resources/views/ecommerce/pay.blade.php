@extends(($default['template'] ?? 'ecommerce') . '.default')
@section('content')
@php
  $cfg = $default['config'] ?? null;
  $pk = $cfg->mercadopago_public_key ?? '';
  if (empty($pk)) { $pk = env('MERCADOPAGO_PUBLIC_KEY', ''); }
  $cli = $cliente ?? null;
  $nome = $cli->nome ?? '';
  $parts = preg_split('/\s+/', trim($nome), 2);
  $first = $parts[0] ?? '';
  $last = $parts[1] ?? ($parts[0] ?? '');
  $email = $cli->email ?? '';
  $cpf = $cli->cpf ?? '';
  $carrinhoId = $carrinho->id ?? ($pedido->id ?? '');
  $totalFmt = number_format((float)($total ?? 0), 2, '.', '');
  $totalBr = number_format((float)($total ?? 0), 2, ',', '.');
@endphp
<style>
.pay-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
.pay-tab{flex:1;min-width:120px;padding:12px 14px;border-radius:12px;border:1.5px solid var(--ec-border,#E4E8F0);background:#fff;font-weight:700;font-size:14px;cursor:pointer;color:#334155}
.pay-tab.is-on{background:var(--ec-primary,#4F46E5);color:#fff;border-color:transparent}
.pay-panel{display:none}
.pay-panel.is-on{display:block}
.pay-label{display:block;font-size:12px;font-weight:600;color:#475569;margin:10px 0 6px}
.pay-input{width:100%;border:1.5px solid #E2E8F0;border-radius:10px;min-height:44px;padding:10px 12px;font-size:15px}
.pay-hint{font-size:12px;color:#64748B;margin-top:8px}
.pay-total{font-size:28px;font-weight:800;color:#0f172a}
</style>

<section class="ec-page">
  <div class="ec-wrap" style="max-width:560px">
    <h1>Pagamento</h1>

    @if(session('mensagem_erro'))
      <div class="ec-alert ec-alert-error" style="margin-bottom:12px">
        @php $err = session('mensagem_erro'); @endphp
        {{ is_string($err) ? $err : (is_object($err) ? (json_encode($err) ?: 'Erro no pagamento') : 'Erro no pagamento') }}
      </div>
    @endif
    @if(session('mensagem_sucesso'))
      <div class="ec-alert ec-alert-ok" style="margin-bottom:12px">{{ session('mensagem_sucesso') }}</div>
    @endif

    <div class="ec-panel" style="margin-bottom:16px">
      <div style="font-size:13px;color:#64748B">Total do pedido</div>
      <div class="pay-total">R$ {{ $totalBr }}</div>
      @if(!empty($descricao))
        <div style="margin-top:6px;font-size:13px;color:#64748B">{{ $descricao }}</div>
      @endif
    </div>

    @if(empty($pk) && empty($cfg->mercadopago_access_token) && empty(env('MERCADOPAGO_ACCESS_TOKEN')))
      <div class="ec-alert ec-alert-error">Mercado Pago não configurado. Preencha as chaves em /configEcommerce ou no .env (MERCADOPAGO_PUBLIC_KEY e MERCADOPAGO_ACCESS_TOKEN).</div>
    @endif

    <div class="ec-panel">
      <div class="pay-tabs" id="payTabs" role="tablist">
        <button type="button" class="pay-tab is-on" data-tab="pix" id="btnTabPix">PIX</button>
        <button type="button" class="pay-tab" data-tab="cartao" id="btnTabCartao">Cartão</button>
        <button type="button" class="pay-tab" data-tab="boleto" id="btnTabBoleto">Boleto</button>
      </div>

      {{-- PIX --}}
      <div class="pay-panel is-on" id="panel-pix">
        <p class="pay-hint">Pagamento instantâneo. Após clicar, será gerado o QR Code PIX.</p>
        <form action="{{ url('/ecommercePay/pix') }}" method="post" id="formPix">
          @csrf
          <input type="hidden" name="carrinho_id" value="{{ $carrinhoId }}">
          <input type="hidden" name="description" value="{{ $descricao ?? 'Pedido loja' }}">
          <input type="hidden" name="transactionAmount" value="{{ $totalFmt }}">
          <input type="hidden" name="docType" value="CPF">

          <label class="pay-label">E-mail *</label>
          <input class="pay-input" type="email" name="payerEmail" value="{{ old('payerEmail', $email) }}" required>

          <label class="pay-label">Nome *</label>
          <input class="pay-input" type="text" name="payerFirstName" value="{{ old('payerFirstName', $first) }}" required>

          <label class="pay-label">Sobrenome *</label>
          <input class="pay-input" type="text" name="payerLastName" value="{{ old('payerLastName', $last) }}" required>

          <label class="pay-label">CPF *</label>
          <input class="pay-input" type="text" name="docNumber" value="{{ old('docNumber', $cpf) }}" required placeholder="000.000.000-00">

          <button type="submit" class="ec-btn" style="width:100%;margin-top:16px;min-height:48px;font-weight:800">Gerar PIX</button>
        </form>
      </div>

      {{-- CARTÃO --}}
      <div class="pay-panel" id="panel-cartao">
        <p class="pay-hint">Pagamento com cartão de crédito via Mercado Pago.</p>
        <form action="{{ url('/ecommercePay/cartao') }}" method="post" id="formCartao">
          @csrf
          <input type="hidden" name="carrinho_id" value="{{ $carrinhoId }}">
          <input type="hidden" name="description" value="{{ $descricao ?? 'Pedido loja' }}">
          <input type="hidden" name="transactionAmount" id="transactionAmount" value="{{ $totalFmt }}">
          <input type="hidden" name="token" id="token">
          <input type="hidden" name="paymentMethodId" id="paymentMethodId">
          <input type="hidden" name="docType" value="CPF">

          <label class="pay-label">E-mail *</label>
          <input class="pay-input" type="email" name="email" id="email" value="{{ old('email', $email) }}" required>

          <label class="pay-label">Nome impresso no cartão *</label>
          <input class="pay-input" type="text" id="cardholderName" name="cardholderName" data-checkout="cardholderName" required>

          <label class="pay-label">Número do cartão *</label>
          <input class="pay-input" type="text" id="cardNumber" data-checkout="cardNumber" inputmode="numeric" autocomplete="cc-number" required>

          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px">
            <div>
              <label class="pay-label">Mês</label>
              <input class="pay-input" type="text" id="cardExpirationMonth" data-checkout="cardExpirationMonth" placeholder="MM" maxlength="2" required>
            </div>
            <div>
              <label class="pay-label">Ano</label>
              <input class="pay-input" type="text" id="cardExpirationYear" data-checkout="cardExpirationYear" placeholder="AA" maxlength="2" required>
            </div>
            <div>
              <label class="pay-label">CVV</label>
              <input class="pay-input" type="text" id="securityCode" data-checkout="securityCode" maxlength="4" required>
            </div>
          </div>

          <label class="pay-label">CPF do titular *</label>
          <input class="pay-input" type="text" name="docNumber" id="docNumber" value="{{ old('docNumber', $cpf) }}" required>

          <label class="pay-label">Parcelas</label>
          <select class="pay-input" id="installments" name="installments">
            <option value="1">1x sem juros</option>
          </select>

          <button type="submit" class="ec-btn" style="width:100%;margin-top:16px;min-height:48px;font-weight:800" id="btnPagarCartao">Pagar com cartão</button>
        </form>
      </div>

      {{-- BOLETO --}}
      <div class="pay-panel" id="panel-boleto">
        <p class="pay-hint">Boleto bancário. A confirmação pode levar até 1–2 dias úteis.</p>
        <form action="{{ url('/ecommercePay/boleto') }}" method="post" id="formBoleto">
          @csrf
          <input type="hidden" name="carrinho_id" value="{{ $carrinhoId }}">
          <input type="hidden" name="description" value="{{ $descricao ?? 'Pedido loja' }}">
          <input type="hidden" name="transactionAmount" value="{{ $totalFmt }}">
          <input type="hidden" name="docType" value="CPF">

          <label class="pay-label">E-mail *</label>
          <input class="pay-input" type="email" name="payerEmail" value="{{ old('payerEmail', $email) }}" required>

          <label class="pay-label">Nome *</label>
          <input class="pay-input" type="text" name="payerFirstName" value="{{ old('payerFirstName', $first) }}" required>

          <label class="pay-label">Sobrenome *</label>
          <input class="pay-input" type="text" name="payerLastName" value="{{ old('payerLastName', $last) }}" required>

          <label class="pay-label">CPF *</label>
          <input class="pay-input" type="text" name="docNumber" value="{{ old('docNumber', $cpf) }}" required>

          <button type="submit" class="ec-btn" style="width:100%;margin-top:16px;min-height:48px;font-weight:800">Gerar boleto</button>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  function showTab(name){
    document.querySelectorAll('.pay-tab').forEach(function(b){
      b.classList.toggle('is-on', b.getAttribute('data-tab') === name);
    });
    document.querySelectorAll('.pay-panel').forEach(function(p){
      p.classList.toggle('is-on', p.id === 'panel-' + name);
    });
  }
  document.querySelectorAll('.pay-tab').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      showTab(btn.getAttribute('data-tab'));
    });
  });
  // PIX já é a aba padrão
  showTab('pix');
})();
</script>
@if(!empty($pk))
<script src="https://sdk.mercadopago.com/js/v2"></script>
<script>
(function(){
  var publicKey = @json($pk);
  if(!publicKey) return;
  try {
    var mp = new MercadoPago(publicKey, { locale: 'pt-BR' });
    var form = document.getElementById('formCartao');
    if(!form) return;
    form.addEventListener('submit', function(ev){
      // Se o token já foi preenchido, deixa seguir
      if(document.getElementById('token').value) return;
      ev.preventDefault();
      var btn = document.getElementById('btnPagarCartao');
      if(btn){ btn.disabled = true; btn.textContent = 'Processando...'; }

      var cardData = {
        cardNumber: (document.getElementById('cardNumber').value || '').replace(/\s+/g,''),
        cardholderName: document.getElementById('cardholderName').value,
        cardExpirationMonth: document.getElementById('cardExpirationMonth').value,
        cardExpirationYear: document.getElementById('cardExpirationYear').value,
        securityCode: document.getElementById('securityCode').value,
        identificationType: 'CPF',
        identificationNumber: (document.getElementById('docNumber').value || '').replace(/\D/g,'')
      };

      mp.createCardToken(cardData).then(function(res){
        document.getElementById('token').value = res.id;
        if(res.payment_method_id){
          document.getElementById('paymentMethodId').value = res.payment_method_id;
        }
        form.submit();
      }).catch(function(err){
        alert('Não foi possível tokenizar o cartão. Verifique os dados.');
        if(btn){ btn.disabled = false; btn.textContent = 'Pagar com cartão'; }
        console.error(err);
      });
    });
  } catch(e) { console.error(e); }
})();
</script>
@endif
@endsection
