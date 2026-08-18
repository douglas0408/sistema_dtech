<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<meta name="theme-color" content="#0EA5E9">
<title>{{ $title ?? ($config->nome_exibicao ?? 'Mercado') }}</title>
<style>
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#F1F5F9;color:#0F172A;padding-bottom:76px}
a{color:inherit;text-decoration:none}
.mw-top{position:sticky;top:0;z-index:50;background:linear-gradient(135deg,#0EA5E9,#0284C7);color:#fff;padding:14px 16px 16px;box-shadow:0 4px 16px rgba(2,132,199,.25);text-align:center}
.mw-top h1{margin:0;font-size:1.25rem;font-weight:800}
.mw-top .sub,.mw-top .tel{opacity:.92;font-size:12px;margin-top:4px}
.mw-top .row-actions{display:flex;justify-content:center;gap:12px;margin-top:8px;font-size:12px}
.mw-search{margin:12px auto 0;max-width:420px;display:flex;gap:8px}
.mw-search input{flex:1;border:0;border-radius:12px;padding:12px 14px;font-size:15px;text-align:center}
.mw-search button{border:0;border-radius:12px;background:#0369A1;color:#fff;padding:0 14px;font-weight:700}
.mw-wrap{max-width:560px;margin:0 auto;padding:12px}
.mw-banner{width:100%;border-radius:14px;overflow:hidden;margin:0 auto 14px;border:1px solid #E2E8F0;background:#fff}
.mw-banner img{width:100%;height:auto;display:block;max-height:180px;object-fit:cover}
.mw-cats{display:flex;gap:8px;overflow-x:auto;padding:2px 0 12px;-webkit-overflow-scrolling:touch}
.mw-cat{flex:0 0 auto;padding:8px 14px;border-radius:999px;background:#fff;border:1.5px solid #E2E8F0;font-size:13px;font-weight:600;white-space:nowrap}
.mw-cat.active{background:#0EA5E9;border-color:#0EA5E9;color:#fff}
.mw-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
@media(min-width:480px){.mw-grid{grid-template-columns:1fr 1fr 1fr}}
.mw-card{background:#fff;border-radius:14px;border:1px solid #E2E8F0;overflow:hidden;display:flex;flex-direction:column}
.mw-card img,.mw-card .ph{width:100%;height:110px;object-fit:cover;background:#E2E8F0}
.mw-card .ph{display:flex;align-items:center;justify-content:center;color:#94A3B8;font-size:12px}
.mw-card .bd{padding:10px;display:flex;flex-direction:column;gap:6px;flex:1;text-align:center}
.mw-card .nm{font-size:13px;font-weight:700;line-height:1.25;min-height:32px}
.mw-card .pr{font-size:15px;font-weight:800;color:#0369A1}
.mw-btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:12px;padding:12px 16px;font-weight:700;font-size:14px;cursor:pointer;width:100%}
.mw-btn-primary{background:#0EA5E9;color:#fff}
.mw-btn-soft{background:#E0F2FE;color:#0369A1}
.mw-nav{position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid #E2E8F0;display:flex;justify-content:space-around;padding:8px 4px calc(8px + env(safe-area-inset-bottom));z-index:60;max-width:560px;margin:0 auto}
.mw-nav a{flex:1;text-align:center;font-size:11px;font-weight:600;color:#64748B;padding:4px}
.mw-nav a.on{color:#0EA5E9}
.mw-nav .badge{display:inline-block;background:#EF4444;color:#fff;border-radius:999px;font-size:10px;padding:1px 6px}
.mw-alert{padding:12px;border-radius:12px;margin:10px 0;font-size:14px;text-align:center}
.mw-alert-ok{background:#DCFCE7;color:#166534}
.mw-alert-err{background:#FEE2E2;color:#991B1B}
.mw-alert-warn{background:#FEF3C7;color:#92400E}
.mw-input{width:100%;border:1.5px solid #E2E8F0;border-radius:12px;padding:12px 14px;font-size:15px;margin-bottom:10px;background:#fff}
.mw-label{font-size:12px;font-weight:700;color:#475569;margin:0 0 4px;display:block}
.mw-section{background:#fff;border-radius:14px;border:1px solid #E2E8F0;padding:14px;margin-bottom:12px}
.mw-section h3{margin:0 0 10px;font-size:15px;font-weight:800;text-align:center}
.mw-line{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F1F5F9;gap:8px}
.mw-line:last-child{border-bottom:0}
.mw-qty{display:flex;align-items:center;gap:8px}
.mw-qty button{width:36px;height:36px;border-radius:10px;border:1px solid #E2E8F0;background:#F8FAFC;font-size:18px;font-weight:700}
.mw-closed{background:#FEF3C7;color:#92400E;text-align:center;padding:8px;font-size:13px;font-weight:600}
.mw-radio{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px}
.mw-radio label{flex:1;min-width:90px;border:1.5px solid #E2E8F0;border-radius:12px;padding:12px;text-align:center;font-weight:700;font-size:13px;background:#fff}
.mw-radio input{display:none}
.mw-radio label:has(input:checked){border-color:#0EA5E9;background:#E0F2FE;color:#0369A1}
h2.mw-title{margin:0 0 12px;font-size:1.15rem;font-weight:800;text-align:center}
</style>
</head>
<body>
@if(isset($aberto) && !$aberto)
<div class="mw-closed">Mercado fechado no momento.</div>
@endif
<header class="mw-top">
	<h1>{{ $config->nome_exibicao ?? 'Mercado' }}</h1>
	@if(!empty($config->funcionamento))<div class="sub">{{ $config->funcionamento }}</div>@endif
	@if(!empty($config->telefone))<div class="tel">{{ $config->telefone }}</div>@endif
	@if(!empty($cliente))
	<div class="row-actions"><span>Olá, {{ $cliente['nome'] }}</span><a href="/mercado/logout">Sair</a></div>
	@endif
	@if(!empty($showSearch))
	<form class="mw-search" method="get" action="/mercado">
		<input type="search" name="busca" value="{{ $busca ?? '' }}" placeholder="Buscar produto...">
		<button type="submit">Buscar</button>
	</form>
	@endif
</header>
<div class="mw-wrap">
	@if(session('mensagem_sucesso'))<div class="mw-alert mw-alert-ok">{{ session('mensagem_sucesso') }}</div>@endif
	@if(session('mensagem_erro'))<div class="mw-alert mw-alert-err">{{ session('mensagem_erro') }}</div>@endif
	@yield('content')
</div>
<nav class="mw-nav">
	<a href="/mercado" class="{{ request()->is('mercado') && !request()->is('mercado/*') ? 'on' : '' }}">Início</a>
	<a href="/mercado/carrinho" class="{{ request()->is('mercado/carrinho') ? 'on' : '' }}">Carrinho @if(($carrinhoQtd??0)>0)<span class="badge">{{ (int)$carrinhoQtd }}</span>@endif</a>
	<a href="/mercado/meus-pedidos" class="{{ request()->is('mercado/meus-pedidos') ? 'on' : '' }}">Pedidos</a>
	<a href="{{ !empty($cliente) ? '/mercado/checkout' : '/mercado/login' }}" class="{{ request()->is('mercado/login')||request()->is('mercado/checkout') ? 'on' : '' }}">{{ !empty($cliente)?'Conta':'Entrar' }}</a>
</nav>
@yield('scripts')
</body>
</html>
