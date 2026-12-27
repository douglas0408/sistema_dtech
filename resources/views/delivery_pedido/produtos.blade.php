@extends('delivery_pedido.default')
@section('content')
<section class="portfolio py-3">
<div class="container">
<div class="text-center mb-3">
<h3>{{$categoria->nome}}</h3>
<p>Toque no item para escolher adicionais e observação.</p>
</div>
<div class="row">
@foreach($produtos as $p)
@if($p->auto_atendimento)
<?php
$adds = [];
foreach($p->adicionais as $a){
  if(!$a->complemento) continue;
  $tipo = strtolower((string)($a->tipo ?? ''));
  if(strpos($tipo, 'remov') !== false) continue;
  $adds[] = ['id'=>$a->complemento->id,'nome'=>$a->complemento->nome,'valor'=>(float)$a->complemento->valor];
}
?>
<div class="col-6 col-md-4 mb-3">
<button type="button" onclick='abrirItem({{$p->id}}, @json($p->produto->nome), "{{$p->valor}}", @json($adds))' style="width:100%;border:1px solid #e6e8ee;border-radius:14px;background:#fff;padding:0;text-align:left;">
@if(count($p->galeria) > 0)
<img src="/imagens_produtos/{{$p->galeria[0]->path}}" alt="" style="height:130px;width:100%;object-fit:cover;border-radius:14px 14px 0 0;">
@endif
<div style="padding:10px 12px 12px;">
<strong style="display:block;min-height:38px;">{{$p->produto->nome}}</strong>
<span style="color:#1a73e8;font-weight:700;">R$ {{ number_format($p->valor, 2, ',', '.') }}</span>
<span style="display:block;margin-top:8px;background:#1a73e8;color:#fff;text-align:center;border-radius:8px;padding:6px 0;font-size:13px;">Escolher</span>
</div>
</button>
</div>
@endif
@endforeach
</div>
</div>
</section>
<div id="modal-item" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;overflow:auto;">
<div style="background:#fff;margin:24px auto;max-width:520px;border-radius:16px;padding:16px;">
<h4 id="modal-nome" style="margin:0 0 6px;"></h4>
<strong id="modal-total" style="color:#1a73e8;font-size:20px;"></strong>
<div id="modal-adds" style="margin-top:14px;"></div>
<label style="margin-top:12px;">Quantidade</label>
<input type="number" id="modal-qtd" class="form-control" value="1" min="1">
<label style="margin-top:10px;">Observação</label>
<input type="text" id="modal-obs" class="form-control" placeholder="Ex: sem cebola">
<input type="hidden" id="modal-id">
<input type="hidden" id="modal-base">
<input type="hidden" id="modal-token" value="{{ csrf_token() }}">
<button type="button" class="btn btn-primary btn-block" style="margin-top:14px;" onclick="confirmarItem()">Adicionar ao pedido</button>
<button type="button" class="btn btn-light btn-block" onclick="fecharItem()">Voltar</button>
</div>
</div>
<script>
var addsSel = [];
function money(v){ return 'R$ ' + Number(v).toFixed(2).replace('.', ','); }
function abrirItem(id, nome, valor, adds){
  addsSel = [];
  document.getElementById('modal-id').value = id;
  document.getElementById('modal-base').value = valor;
  document.getElementById('modal-nome').textContent = nome;
  document.getElementById('modal-qtd').value = 1;
  document.getElementById('modal-obs').value = '';
  var box = document.getElementById('modal-adds');
  box.innerHTML = '';
  if(!adds || !adds.length){
    box.innerHTML = '<p>Este item não tem adicionais. Você pode escrever uma observação.</p>';
  } else {
    adds.forEach(function(a){
      var b = document.createElement('button');
      b.type = 'button';
      b.textContent = a.nome + '  R$ ' + Number(a.valor).toFixed(2).replace('.', ',');
      b.style.cssText = 'width:100%;text-align:left;margin:0 0 8px;padding:12px;border:1px solid #d9dee7;border-radius:12px;background:#fff;';
      b.onclick = function(){ toggleAdd(b, a); };
      box.appendChild(b);
    });
  }
  soma();
  document.getElementById('modal-item').style.display = 'block';
}
function toggleAdd(btn, a){
  var i = addsSel.findIndex(function(x){ return String(x.id) === String(a.id); });
  if(i >= 0){ addsSel.splice(i, 1); btn.style.background = '#fff'; btn.style.borderColor = '#d9dee7'; }
  else { addsSel.push(a); btn.style.background = '#e8f1ff'; btn.style.borderColor = '#1a73e8'; }
  soma();
}
function soma(){
  var base = parseFloat(document.getElementById('modal-base').value || '0');
  var qtd = parseInt(document.getElementById('modal-qtd').value || '1', 10) || 1;
  addsSel.forEach(function(a){ base += parseFloat(a.valor || 0); });
  document.getElementById('modal-total').textContent = money(base * qtd);
}
document.getElementById('modal-qtd').addEventListener('input', soma);
function fecharItem(){ document.getElementById('modal-item').style.display = 'none'; }
function confirmarItem(){
  var body = new URLSearchParams();
  body.append('_token', document.getElementById('modal-token').value);
  body.append('produto_id', document.getElementById('modal-id').value);
  body.append('quantidade', document.getElementById('modal-qtd').value || '1');
  body.append('observacao', document.getElementById('modal-obs').value || '');
  body.append('valor', document.getElementById('modal-base').value);
  addsSel.forEach(function(a, i){
    body.append('adicionais['+i+'][id]', a.id);
    body.append('adicionais['+i+'][nome]', a.nome);
    body.append('adicionais['+i+'][valor]', a.valor);
  });
  fetch('/pedido/addProd', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'}, body: body.toString() })
    .then(function(r){ if(!r.ok) throw r; return r.json(); })
    .then(function(){ window.location.href = '/pedido/ver'; })
    .catch(function(){ alert('Não foi possível adicionar. Escaneie o QR Code da mesa novamente.'); });
}
</script>
@endsection
