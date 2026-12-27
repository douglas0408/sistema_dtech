@extends('delivery_pedido.default')
@section('content')
<section class="portfolio py-3">
<div class="container" style="max-width:720px;">
<input type="hidden" id="produto_id" value="{{$produto->id}}">
<input type="hidden" id="_token" value="{{ csrf_token() }}">
<input type="hidden" id="valor_base" value="{{$produto->valor}}">
<input type="hidden" id="maximo_adicionais" value="{{$config->maximo_adicionais ?? 10}}">

<div class="text-center mb-3">
<h3 style="margin-bottom:4px;">{{$produto->produto->nome}}</h3>
<strong id="valor_total" style="font-size:22px;color:#1a73e8;">R$ {{ number_format($produto->valor, 2, ',', '.') }}</strong>
@if($produto->descricao)
<p style="margin:8px 0 0;color:#667;">{{$produto->descricao}}</p>
@endif
</div>

<h5 style="margin:18px 0 10px;">Adicionais</h5>
@if(count($adicionais) > 0)
<div id="lista-adicionais">
@foreach($adicionais as $a)
<button type="button" class="btn-adicional" data-id="{{$a->complemento->id}}" data-nome="{{$a->complemento->nome}}" data-valor="{{$a->complemento->valor}}" onclick="toggleAdicional(this)" style="width:100%;text-align:left;margin:0 0 8px;padding:12px 14px;border:1px solid #d9dee7;border-radius:12px;background:#fff;">
<strong>{{$a->complemento->nome}}</strong>
<span style="float:right;color:#1a73e8;">R$ {{ number_format($a->complemento->valor, 2, ',', '.') }}</span>
</button>
@endforeach
</div>
@else
<p style="color:#667;">Este item não tem adicionais. Você ainda pode escrever uma observação.</p>
@endif

<div style="margin-top:16px;">
<label>Quantidade</label>
<input type="number" id="quantidade" class="form-control" value="1" min="1" onchange="somaTotal()" onkeyup="somaTotal()">
</div>
<div style="margin-top:12px;">
<label>Observação</label>
<input type="text" id="observacao" class="form-control" placeholder="Ex: sem cebola, ponto da carne">
</div>

<button type="button" onclick="adicionarQr()" class="btn btn-primary btn-lg btn-block" style="margin-top:18px;border-radius:12px;">Adicionar ao pedido</button>
<a href="javascript:history.back()" class="btn btn-light btn-block" style="margin-top:8px;">Voltar</a>
</div>
</section>
<script>
var adicionaisQr = [];
function money(v){ return 'R$ ' + Number(v).toFixed(2).replace('.', ','); }
function toggleAdicional(btn){
  var id = btn.getAttribute('data-id');
  var max = parseInt(document.getElementById('maximo_adicionais').value || '10', 10);
  var idx = adicionaisQr.findIndex(function(a){ return String(a.id) === String(id); });
  if(idx >= 0){
    adicionaisQr.splice(idx, 1);
    btn.style.background = '#fff';
    btn.style.borderColor = '#d9dee7';
  } else {
    if(adicionaisQr.length >= max){
      alert('Máximo de ' + max + ' adicionais.');
      return;
    }
    adicionaisQr.push({ id: id, nome: btn.getAttribute('data-nome'), valor: btn.getAttribute('data-valor') });
    btn.style.background = '#e8f1ff';
    btn.style.borderColor = '#1a73e8';
  }
  somaTotal();
}
function somaTotal(){
  var base = parseFloat(document.getElementById('valor_base').value || '0');
  var qtd = parseInt(document.getElementById('quantidade').value || '1', 10);
  if(!qtd || qtd < 1) qtd = 1;
  adicionaisQr.forEach(function(a){ base += parseFloat(a.valor || 0); });
  document.getElementById('valor_total').textContent = money(base * qtd);
}
function adicionarQr(){
  var qtd = parseInt(document.getElementById('quantidade').value || '1', 10);
  if(!qtd || qtd < 1){ alert('Informe a quantidade.'); return; }
  var body = new URLSearchParams();
  body.append('_token', document.getElementById('_token').value);
  body.append('produto_id', document.getElementById('produto_id').value);
  body.append('quantidade', qtd);
  body.append('observacao', document.getElementById('observacao').value || '');
  body.append('valor', document.getElementById('valor_base').value);
  adicionaisQr.forEach(function(a, i){
    body.append('adicionais['+i+'][id]', a.id);
    body.append('adicionais['+i+'][nome]', a.nome);
    body.append('adicionais['+i+'][valor]', a.valor);
  });
  fetch('/pedido/addProd', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'}, body: body.toString() })
    .then(function(r){ if(!r.ok) throw r; return r.json(); })
    .then(function(){ window.location.href = '/pedido/ver'; })
    .catch(function(){ alert('Não foi possível adicionar o item. Escaneie o QR Code da mesa novamente.'); });
}
</script>
@endsection
