<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#111827">
	<title>{{ $title ?? 'Autoatendimento' }} {{ isset($config) && $config ? '— '.$config->nomeExib(0) : '' }}</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
	<style>
		:root{
			--aa-bg:#0f172a; --aa-card:#fff; --aa-primary:#16a34a; --aa-primary-d:#15803d;
			--aa-accent:#f59e0b; --aa-text:#0f172a; --aa-muted:#64748b; --aa-radius:18px;
		}
		*{box-sizing:border-box}
		html,body{margin:0;padding:0;min-height:100%;font-family:Inter,system-ui,sans-serif;background:#f1f5f9;color:var(--aa-text)}
		body.aa-inicio{background:#0f172a;overflow-x:hidden}
		a{text-decoration:none;color:inherit}

		/* Header (oculto na tela inicial) */
		.aa-header{background:#111827;color:#fff;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;position:sticky;top:0;z-index:50;box-shadow:0 4px 20px rgba(0,0,0,.25)}
		.aa-header .brand{font-weight:800;font-size:1.15rem;letter-spacing:.02em}
		.aa-header nav{display:flex;gap:8px;flex-wrap:wrap}
		.aa-header nav a{background:rgba(255,255,255,.1);color:#fff;padding:10px 14px;border-radius:12px;font-weight:700;font-size:.9rem}
		.aa-header nav a:hover{background:rgba(255,255,255,.2)}
		.aa-header nav a.danger{background:#dc2626}

		.aa-main{max-width:1200px;margin:0 auto;padding:16px 14px 24px}

		/* Botões grandes */
		.aa-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;border:0;border-radius:14px;font-weight:800;cursor:pointer;padding:16px 22px;font-size:1.05rem;transition:.15s}
		.aa-btn-lg{padding:20px 28px;font-size:1.2rem;width:100%;border-radius:16px}
		.aa-btn-xl{padding:24px 28px;font-size:1.35rem;width:100%;border-radius:18px}
		.aa-btn-primary{background:var(--aa-primary);color:#fff}
		.aa-btn-primary:hover{background:var(--aa-primary-d)}
		.aa-btn-dark{background:#111827;color:#fff}
		.aa-btn-warn{background:var(--aa-accent);color:#111}
		.aa-btn-ghost{background:#e2e8f0;color:#0f172a}

		.aa-card{background:var(--aa-card);border-radius:var(--aa-radius);box-shadow:0 8px 30px rgba(15,23,42,.08);padding:18px;border:1px solid #e2e8f0}
		.aa-grid{display:grid;gap:14px}
		.aa-grid-2{grid-template-columns:repeat(2,1fr)}
		.aa-grid-3{grid-template-columns:repeat(3,1fr)}
		@media(max-width:720px){.aa-grid-3,.aa-grid-2{grid-template-columns:1fr 1fr}}
		@media(max-width:420px){.aa-grid-3{grid-template-columns:1fr}}

		.aa-main{max-width:1200px}
		.aa-grid{gap:18px}
		.aa-cat,.aa-prod{
			display:flex;flex-direction:column;align-items:stretch;text-align:center;
			padding:12px;border-radius:20px;background:#fff;border:3px solid #e2e8f0;
			min-height:220px;transition:.15s;overflow:hidden;
		}
		.aa-cat:active,.aa-prod:active{transform:scale(.98)}
		.aa-cat .img-wrap,.aa-prod .img-wrap{
			width:100%;height:160px;border-radius:14px;overflow:hidden;margin-bottom:12px;
			background:#f1f5f9;display:flex;align-items:center;justify-content:center;
		}
		.aa-cat .img-wrap img,.aa-prod .img-wrap img{
			width:100%;height:100%;object-fit:cover;display:block;
		}
		.aa-cat span,.aa-prod span{font-weight:800;font-size:1.15rem;line-height:1.3;padding:0 4px}
		.aa-prod .price{color:var(--aa-primary);font-weight:800;margin-top:8px;font-size:1.2rem}
		@media(min-width:900px){
			.aa-cat .img-wrap,.aa-prod .img-wrap{height:200px}
			.aa-cat,.aa-prod{min-height:280px;padding:16px}
			.aa-cat span,.aa-prod span{font-size:1.25rem}
		}

		/* FAB inferior */
		.aa-fab{position:fixed;left:0;right:0;bottom:0;z-index:60;background:rgba(15,23,42,.92);backdrop-filter:blur(8px);padding:12px 14px calc(12px + env(safe-area-inset-bottom));display:flex;gap:10px;justify-content:center}
		.aa-fab a{flex:1;max-width:200px;text-align:center;padding:14px 10px;border-radius:14px;font-weight:800;color:#fff;font-size:.95rem}
		.aa-fab a.menu{background:#2563eb}
		.aa-fab a.cart{background:var(--aa-primary)}
		.aa-fab a.end{background:#dc2626}

		/* Tela inicial fullscreen */
		.aa-hero{position:relative;min-height:100vh;min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:20px}
		.aa-hero-bg{position:absolute;inset:0;overflow:hidden;z-index:0}
		.aa-hero-bg .slide{position:absolute;inset:0;background-size:cover;background-position:center;opacity:0;transition:opacity 1s ease}
		.aa-hero-bg .slide.active{opacity:1}
		.aa-hero-bg .overlay{position:absolute;inset:0;background:linear-gradient(180deg,rgba(15,23,42,.55),rgba(15,23,42,.75))}
		.aa-hero-card{position:relative;z-index:2;width:100%;max-width:520px;background:rgba(255,255,255,.96);border-radius:24px;padding:28px 22px;box-shadow:0 25px 60px rgba(0,0,0,.35)}
		.aa-hero-card h1{margin:0 0 6px;font-size:1.75rem;font-weight:800;text-align:center}
		.aa-hero-card p.sub{margin:0 0 22px;text-align:center;color:var(--aa-muted);font-weight:600}
		.aa-field{margin-bottom:16px}
		.aa-field label{display:block;font-weight:700;margin-bottom:8px;font-size:.95rem}
		.aa-field input{width:100%;padding:16px 14px;border:2px solid #e2e8f0;border-radius:14px;font-size:1.1rem;font-weight:600}
		.aa-field input:focus{outline:none;border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.2)}
		.aa-alert{padding:12px 14px;border-radius:12px;margin-bottom:14px;font-weight:700}
		.aa-alert.ok{background:#dcfce7;color:#166534}
		.aa-alert.err{background:#fee2e2;color:#991b1b}
	</style>
</head>
<body class="@if(!empty($tela_inicio)) aa-inicio @endif">

@if(empty($tela_inicio))
<header class="aa-header">
	<div class="brand">
		{{ isset($config) && $config ? $config->nomeExib(0) : 'Pedido' }}
	</div>
	@if(session('comanda'))
	<nav>
		<a href="/atendimento"><i class="fa fa-cutlery"></i> Cardápio</a>
		<a href="/atendimento/ver"><i class="fa fa-shopping-cart"></i> Meu pedido</a>
	</nav>
	@endif
</header>
@endif

@yield('content')



<?php $path = getenv('PATH_URL') ? rtrim(getenv('PATH_URL'),'/').'/' : '/'; ?>
<script>const path = @json($path); const tk = @json(csrf_token());</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
@if(isset($acompanhamento))
<script src="/jsd_atendimento/acompanhamento.js"></script>
@endif
@if(isset($acompanhamentoPizza))
<script src="/jsd_atendimento/acompanhamentoPizza.js"></script>
@endif
@if(isset($carrinho))
<script src="/jsd_atendimento/carrinho.js"></script>
@endif
@if(isset($finalizarJs))
{{-- opcional --}}
@endif
@yield('scripts')

@if(session('comanda') && empty($tela_inicio) && empty($aaPausaInatividade))
@php
	$__aaSeg = 300;
	try {
		$__aaSeg = \App\Models\ConfigAutoatendimento::atual()->inatividadeSegundos();
	} catch (\Throwable $e) {}
@endphp
<script>
(function(){
	var seg = {{ (int)$__aaSeg }};
	var ms = Math.max(10, seg) * 1000;
	var timer = null;
	function reset(){
		if(timer) clearTimeout(timer);
		timer = setTimeout(function(){
			window.location.href = (typeof path!=='undefined'?path:'/') + 'atendimento/encerrarInatividade';
		}, ms);
		try {
			if(window.jQuery){
				jQuery.get((typeof path!=='undefined'?path:'/') + 'atendimento/pingAtividade');
			}
		} catch(e){}
	}
	['click','touchstart','keydown','mousemove','scroll'].forEach(function(ev){
		document.addEventListener(ev, reset, {passive:true});
	});
	reset();
})();
</script>
@endif

</body>
</html>
