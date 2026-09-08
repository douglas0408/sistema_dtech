<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Meu Pedido</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,Segoe UI,sans-serif;background:#111;color:#fff;padding-bottom:78px}
.top{padding:14px 16px;background:#1a1d24;position:sticky;top:0;z-index:5;text-align:center}
.top h1{margin:0;font-size:18px;font-weight:800}
.cats{display:flex;gap:8px;overflow:auto;padding:10px 16px;background:#16181e}
.cat{border:0;border-radius:999px;padding:8px 14px;background:#2a2f3a;color:#fff;white-space:nowrap;font-weight:700}
.cat.on{background:#e11d48}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:12px}
.card{background:#1c2028;border:2px solid #3a1018;border-radius:14px;overflow:hidden}
.card img,.ph{width:100%;height:110px;object-fit:cover;background:#2a2f3a;display:block}
.card .n{padding:8px;font-size:13px;font-weight:800;min-height:40px}
.card button{width:100%;border:0;background:#e11d48;color:#fff;font-weight:800;padding:10px}
.card.pulse{animation:pulse .45s ease}
@keyframes pulse{0%{transform:scale(1)}40%{transform:scale(.96);box-shadow:0 0 0 4px #e11d48}100%{transform:scale(1)}}
.empty{padding:30px;text-align:center;color:#9aa}
.foot{position:fixed;left:0;right:0;bottom:0;height:68px;background:#1a1d24;border-top:1px solid #2c313c;display:flex}
.foot a{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#c5c9d4;text-decoration:none;font-size:12px;font-weight:800}
.foot a.on{color:#fff}
.foot .badge{min-width:18px;height:18px;border-radius:9px;background:#e11d48;color:#fff;font-size:11px;display:inline-flex;align-items:center;justify-content:center;margin-left:6px;padding:0 5px}
.lista{padding:12px}
.item{background:#1c2028;border-radius:12px;padding:12px;margin-bottom:8px;display:flex;justify-content:space-between;gap:10px}
.item .nm{font-weight:800}
.item .st{color:#9aa;font-size:12px;margin-top:4px}
.item button{border:0;background:#3a1018;color:#fff;border-radius:8px;padding:8px 10px;font-weight:800}
.tot{padding:12px 16px;font-size:18px;font-weight:800;display:flex;justify-content:space-between}
.btn-env{margin:0 12px 16px;width:calc(100% - 24px);border:0;background:#16a34a;color:#fff;font-weight:800;border-radius:12px;padding:14px;font-size:16px}
.okbox{margin:12px;background:#16321f;border:1px solid #16a34a;border-radius:12px;padding:12px;display:none}

</style>
</head>
<body>
<div class="top"><h1>Meu Pedido</h1></div>
<div class="okbox" id="okbox">Pedido enviado. Os itens nao podem mais ser removidos.</div>
<div class="lista" id="lista">
@forelse($itens as $it)
	<div class="item" data-id="{{ $it['id'] }}">
		<div>
			<div class="nm">{{ $it['quantidade'] }}x {{ $it['nome'] }}</div>
			<div class="st">R$ {{ number_format($it['subtotal'], 2, ',', '.') }} @if($it['enviado']) · Enviado @else · Novo @endif</div>
		</div>
		@if(!$it['enviado'])
			<button type="button" class="rm" data-id="{{ $it['id'] }}">Remover</button>
		@endif
	</div>
@empty
	<div class="empty">Seu pedido ainda esta vazio.</div>
@endforelse
</div>
@if($qtdCarrinho > 0)
<div class="tot"><span>Total</span><span>R$ {{ number_format($total, 2, ',', '.') }}</span></div>
@endif
@if($pendentes > 0)
<button type="button" class="btn-env" id="enviar">Enviar pedido ({{ $pendentes }})</button>
@endif
<nav class="foot">
	<a href="{{ url('/pedido') }}">Cardapio</a>
	<a href="{{ url('/pedido/meu') }}" class="on">Meu Pedido <span class="badge">{{ $qtdCarrinho }}</span></a>
</nav>
<script>
(function(){
	var path = '{{ url("/") }}/';
	var token = '{{ csrf_token() }}';
	document.addEventListener('click', function(e){
		var rm = e.target.closest('.rm');
		if (rm) {
			if (!confirm('Remover este item?')) return;
			fetch(path + 'pedido/remover/' + rm.getAttribute('data-id'), {
				method:'POST', credentials:'same-origin',
				headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}
			}).then(function(r){ return r.json(); }).then(function(j){
				if (j && j.ok) location.reload();
				else alert((j && j.erro) || 'Nao foi possivel remover');
			});
		}
		if (e.target.id === 'enviar') {
			if (!confirm('Enviar o pedido? Depois disso nao sera possivel remover os itens.')) return;
			fetch(path + 'pedido/enviar', {
				method:'POST', credentials:'same-origin',
				headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}
			}).then(function(r){ return r.json(); }).then(function(j){
				if (j && j.ok) {
					document.getElementById('okbox').style.display = 'block';
					setTimeout(function(){ location.reload(); }, 700);
				} else {
					alert((j && j.erro) || 'Nao foi possivel enviar');
				}
			});
		}
	});
})();
</script>
</body>
</html>
