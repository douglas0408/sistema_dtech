<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>{{ $mesaNome }}</title>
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
<div class="top"><h1>{{ $mesaNome }}</h1></div>
<div class="cats" id="cats">
	@forelse($categorias as $i => $c)
		<button type="button" class="cat {{ $i===0 ? 'on' : '' }}" data-id="{{ $c->id }}">{{ $c->nome }}</button>
	@empty
		<span class="empty">Nenhuma categoria com produtos.</span>
	@endforelse
</div>
<div class="grid" id="grid"><div class="empty">Carregando produtos...</div></div>
<nav class="foot">
	<a href="{{ url('/pedido') }}" class="on">Cardapio</a>
	<a href="{{ url('/pedido/meu') }}">Meu Pedido <span class="badge" id="badge">{{ $qtdCarrinho }}</span></a>
</nav>
<script>
(function(){
	var path = '{{ url("/") }}/';
	var grid = document.getElementById('grid');
	var cats = document.getElementById('cats');
	function badge(n){
		var b = document.getElementById('badge');
		if (b) b.textContent = n || 0;
	}
	function load(cat){
		grid.innerHTML = '<div class="empty">Carregando produtos...</div>';
		fetch(path + 'pedido/produtos/' + (cat || 0), {credentials:'same-origin'})
			.then(function(r){ return r.json(); })
			.then(function(lista){
				if (lista && lista.erro) { grid.innerHTML = '<div class="empty">'+lista.erro+'</div>'; return; }
				if (!lista || !lista.length) { grid.innerHTML = '<div class="empty">Nenhum produto nesta categoria.</div>'; return; }
				var html = '';
				for (var i=0;i<lista.length;i++){
					var p = lista[i];
					var img = p.imagem ? '<img src="'+p.imagem+'" alt="">' : '<div class="ph"></div>';
					html += '<div class="card">'+img+'<div class="n">'+p.nome+'</div><button type="button" data-id="'+p.id+'">Adicionar</button></div>';
				}
				grid.innerHTML = html;
			})
			.catch(function(){ grid.innerHTML = '<div class="empty">Falha ao carregar produtos.</div>'; });
	}
	cats.addEventListener('click', function(e){
		var b = e.target.closest('.cat'); if (!b) return;
		var all = cats.querySelectorAll('.cat');
		for (var i=0;i<all.length;i++) all[i].classList.remove('on');
		b.classList.add('on');
		load(b.getAttribute('data-id'));
	});
	grid.addEventListener('click', function(e){
		var b = e.target.closest('button[data-id]'); if (!b) return;
		var card = b.closest('.card');
		fetch(path + 'pedido/add', {
			method: 'POST', credentials: 'same-origin',
			headers: {'Content-Type':'application/x-www-form-urlencoded','X-CSRF-TOKEN':'{{ csrf_token() }}'},
			body: 'produto_id=' + encodeURIComponent(b.getAttribute('data-id')) + '&quantidade=1'
		}).then(function(r){ return r.json(); }).then(function(j){
			if (j && j.ok) {
				if (card) { card.classList.remove('pulse'); void card.offsetWidth; card.classList.add('pulse'); }
				b.textContent = 'Adicionado';
				setTimeout(function(){ b.textContent = 'Adicionar'; }, 700);
				badge(j.qtd);
			} else {
				alert((j && j.erro) || 'Nao foi possivel adicionar');
			}
		}).catch(function(){ alert('Falha ao adicionar'); });
	});
	var first = cats.querySelector('.cat.on');
	if (first) load(first.getAttribute('data-id'));
	else grid.innerHTML = '<div class="empty">Nenhuma categoria com produtos.</div>';
})();
</script>
</body>
</html>
