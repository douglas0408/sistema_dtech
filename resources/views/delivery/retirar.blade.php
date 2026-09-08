@extends('delivery.default')
@section('content')
<style>
.ret-wrap{max-width:720px;margin:0 auto;padding:8px 10px 24px}
.ret-card{background:#fff;border:1px solid #E8ECF3;border-radius:16px;padding:16px;margin-bottom:12px}
.ret-card h1{margin:0 0 6px;font-size:20px;font-weight:900;color:#1a1a2e}
.ret-card .ing{margin:0;color:#5E6278;font-size:13px;font-weight:600;line-height:1.35}
.ret-title{font-weight:900;font-size:16px;margin:4px 0 12px;color:#1a1a2e}
.ret-item{display:flex;align-items:center;gap:12px;padding:12px 4px;border-bottom:1px solid #F1F3F8;font-weight:700}
.ret-item:last-child{border-bottom:0}
.ret-item input{width:22px;height:22px}
.ret-btn{width:100%;margin-top:14px;padding:16px;border:none;border-radius:14px;background:#0BB783;color:#fff;font-weight:900;font-size:17px}
.ret-skip{display:block;text-align:center;margin-top:10px;font-weight:700;color:#7E8299}
</style>
<div class="ret-wrap">
	<input type="hidden" id="_token" value="{{ csrf_token() }}">
	<input type="hidden" id="produto_id" value="{{ $produto->id }}">
	<div class="ret-card">
		<h1>{{ $nomeProd }}</h1>
		@if($ingredientes !== '')
		<p class="ing">{{ $ingredientes }}</p>
		@endif
	</div>
	<div class="ret-card">
		<div class="ret-title">Deseja retirar algo deste item?</div>
		@foreach($itens as $it)
		<label class="ret-item">
			<input type="checkbox" class="ret-check" value="{{ $it->nome }}">
			<span>{{ $it->nome }}</span>
		</label>
		@endforeach
		<button type="button" class="ret-btn" id="btn-ret-add">Adicionar ao carrinho</button>
		<a class="ret-skip" href="/cardapio/acompanhamento/{{ $produto->id }}">Voltar aos adicionais</a>
	</div>
</div>
<script>
(function(){
	var pend = null;
	try { pend = JSON.parse(sessionStorage.getItem('dtech_pendente_item') || 'null'); } catch(e){ pend = null; }
	if (!pend || String(pend.produto_id) !== String(document.getElementById('produto_id').value)) {
		pend = {
			produto_id: document.getElementById('produto_id').value,
			quantidade: 1,
			observacao: '',
			valor: {{ json_encode((float)$valorBase) }},
			adicionais: []
		};
	}
	document.getElementById('btn-ret-add').addEventListener('click', function(){
		var retiros = [];
		document.querySelectorAll('.ret-check:checked').forEach(function(el){
			if (el.value) retiros.push(el.value);
		});
		var obs = pend.observacao || '';
		if (retiros.length) {
			var txt = 'Retirar: ' + retiros.join(', ');
			obs = obs ? (obs + ' | ' + txt) : txt;
		}
		var body = new FormData();
		body.append('_token', document.getElementById('_token').value);
		body.append('produto_id', pend.produto_id);
		body.append('quantidade', pend.quantidade || 1);
		body.append('observacao', obs);
		body.append('valor', pend.valor || 0);
		(pend.adicionais || []).forEach(function(a, i){
			body.append('adicionais['+i+'][id]', a.id);
			body.append('adicionais['+i+'][quantidade]', a.quantidade || 1);
		});
		fetch('/carrinho/add', { method:'POST', body: body, credentials:'same-origin', headers:{'X-Requested-With':'XMLHttpRequest'} })
		.then(function(r){
			if (r.ok || r.status === 200) {
				try { sessionStorage.removeItem('dtech_pendente_item'); } catch(e){}
				if (window.swal) swal('Sucesso','Item adicionado!','success').then(function(){ location.href='/cardapio'; });
				else { alert('Item adicionado'); location.href='/cardapio'; }
			} else {
				return r.text().then(function(t){
					if (window.swal) swal('Erro', t || 'Falha ao adicionar', 'error');
					else alert(t || 'Falha ao adicionar');
				});
			}
		}).catch(function(){ alert('Falha de rede'); });
	});
})();
</script>
@endsection
