<!DOCTYPE html>
<html lang="pt-BR" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="google" content="notranslate">
    <title>{{ $title ?? ($default['config']->nome ?? 'Loja') }}</title>
    @php
        $cfg = $default['config'] ?? null;
        $tema = $default['theme_key'] ?? ($cfg->tema_ecommerce ?? 'minimal');
        if (in_array($tema, ['ecommerce', ''])) $tema = 'minimal';
        if ($tema === 'ecommerce_one_tech') $tema = 'marketplace';
        $rota = $default['rota'] ?? '/loja';
        $carrinhoQtd = ($default['carrinho'] != null && isset($default['carrinho']->itens)) ? sizeof($default['carrinho']->itens) : 0;
        $curtidasQtd = $default['curtidas'] ?? 0;
        $logo = ($cfg && $cfg->logo) ? '/ecommerce/logos/'.$cfg->logo : '/ecommerce/logo.png';
        $cor = ($cfg && $cfg->cor_principal) ? $cfg->cor_principal : null;
    @endphp
    <link rel="shortcut icon" href="{{ $logo }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/ecommerce/assets/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="/ecommerce/assets/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="/ecommerce/assets/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="/css/ecommerce-store.css?v=10" type="text/css">
    @if($cor)
    <style>:root { --ec-primary: {{ $cor }}; }</style>
    @endif
    @yield('css')
</head>
<body class="ec-store" data-theme="{{ $tema }}">

<header class="ec-header">
    <div class="ec-header-top">
        <div class="ec-container">
            <span>@if($cfg && $cfg->funcionamento) {{ $cfg->funcionamento }} @else Bem-vindo à nossa loja @endif</span>
            <span class="ec-header-top-right">
                @if($cfg && $cfg->telefone)<a href="tel:{{ preg_replace('/\D/','',$cfg->telefone) }}"><i class="fa fa-phone"></i> {{ $cfg->telefone }}</a>@endif
                @if($cfg && $cfg->email)<a href="mailto:{{ $cfg->email }}"><i class="fa fa-envelope"></i> {{ $cfg->email }}</a>@endif
            </span>
        </div>
    </div>
    <div class="ec-header-main">
        <div class="ec-container ec-header-row">
            <button type="button" class="ec-menu-btn" id="ec-menu-open" aria-label="Menu"><span></span><span></span><span></span></button>
            <a href="{{ $rota }}" class="ec-logo">
                <img src="{{ $logo }}" alt="{{ $cfg->nome ?? 'Loja' }}">
            </a>
            <form class="ec-search" action="{{ $rota }}/pesquisa" method="get">
                <input type="text" name="pesquisa" placeholder="Buscar produtos..." autocomplete="off">
                <button type="submit" aria-label="Buscar"><i class="fa fa-search"></i></button>
            </form>
            <nav class="ec-nav-desktop">
                <a href="{{ $rota }}" class="@if(($default['active']??'')=='home') is-active @endif">Início</a>
                <a href="{{ $rota }}/categorias" class="@if(($default['active']??'')=='categorias') is-active @endif">Categorias</a>
                @if(!empty($default['postBlogExists']))
                <a href="{{ $rota }}/blog" class="@if(($default['active']??'')=='blog') is-active @endif">Blog</a>
                @endif
                <a href="{{ $rota }}/contato" class="@if(($default['active']??'')=='contato') is-active @endif">Contato</a>
            </nav>
            <div class="ec-header-actions">
                <a href="{{ $rota }}/curtidas" class="ec-icon-btn" title="Favoritos">
                    <i class="fa fa-heart"></i>
                    @if($curtidasQtd > 0)<span class="ec-badge">{{ $curtidasQtd }}</span>@endif
                </a>
                <a href="{{ $rota }}/carrinho" class="ec-icon-btn" title="Carrinho">
                    <i class="fa fa-shopping-bag"></i>
                    @if($carrinhoQtd > 0)<span class="ec-badge">{{ $carrinhoQtd }}</span>@endif
                </a>
                <a href="{{ $rota }}/login" class="ec-icon-btn" title="Minha conta"><i class="fa fa-user"></i></a>
            </div>
        </div>
    </div>
</header>

<div class="ec-drawer-overlay" id="ec-drawer-overlay"></div>
<aside class="ec-drawer" id="ec-drawer">
    <div class="ec-drawer-head">
        <img src="{{ $logo }}" alt="" class="ec-drawer-logo">
        <button type="button" id="ec-menu-close" aria-label="Fechar">&times;</button>
    </div>
    <nav class="ec-drawer-nav">
        <a href="{{ $rota }}">Início</a>
        <a href="{{ $rota }}/categorias">Categorias</a>
        @if(!empty($default['postBlogExists']))<a href="{{ $rota }}/blog">Blog</a>@endif
        <a href="{{ $rota }}/contato">Contato</a>
        <a href="{{ $rota }}/carrinho">Carrinho ({{ $carrinhoQtd }})</a>
        <a href="{{ $rota }}/login">Minha conta</a>
    </nav>
</aside>

<main class="ec-main">
    @yield('content')
</main>

<footer class="ec-footer">
    <div class="ec-container">
        <div class="ec-footer-grid">
            <div>
                <h4>{{ $cfg->nome ?? 'Nossa Loja' }}</h4>
                <p>@if($cfg){{ $cfg->rua }}, {{ $cfg->numero }} — {{ $cfg->bairro }}<br>{{ $cfg->cidade }}/{{ $cfg->uf }} — CEP {{ $cfg->cep }}@endif</p>
                @if($cfg && $cfg->telefone)<p><i class="fa fa-phone"></i> {{ $cfg->telefone }}</p>@endif
            </div>
            <div>
                <h4>Links</h4>
                <a href="{{ $rota }}">Início</a>
                <a href="{{ $rota }}/categorias">Categorias</a>
                <a href="{{ $rota }}/contato">Contato</a>
                <a href="{{ $rota }}/login">Minha conta</a>
            </div>
            <div>
                <h4>Newsletter</h4>
                <p>Receba ofertas e novidades.</p>
                <form action="/ecommerceInformativo" method="post" class="ec-news-form">
                    @csrf
                    <input type="hidden" name="empresa_id" value="">
                    <input type="email" name="email_info" placeholder="Seu e-mail" required>
                    <button type="submit">Assinar</button>
                </form>
            </div>
        </div>
        <div class="ec-footer-bottom">
            &copy; {{ date('Y') }} {{ $cfg->nome ?? 'Loja' }}. Todos os direitos reservados.
        </div>
    </div>
</footer>

<nav class="ec-tabbar">
    <a href="{{ $rota }}" class="@if(($default['active']??'')=='home') is-active @endif"><i class="fa fa-home"></i><span>Início</span></a>
    <a href="{{ $rota }}/categorias" class="@if(($default['active']??'')=='categorias') is-active @endif"><i class="fa fa-th-large"></i><span>Categorias</span></a>
    <a href="{{ $rota }}/carrinho"><i class="fa fa-shopping-bag"></i><span>Carrinho</span>@if($carrinhoQtd>0)<em>{{ $carrinhoQtd }}</em>@endif</a>
    <a href="{{ $rota }}/login"><i class="fa fa-user"></i><span>Conta</span></a>
</nav>

<script src="/ecommerce/assets/js/jquery-3.3.1.min.js"></script>
<script src="/ecommerce/assets/js/bootstrap.min.js"></script>
<script src="/ecommerce/assets/js/owl.carousel.min.js"></script>
<script>
(function(){
  var openBtn = document.getElementById('ec-menu-open');
  var closeBtn = document.getElementById('ec-menu-close');
  var drawer = document.getElementById('ec-drawer');
  var overlay = document.getElementById('ec-drawer-overlay');
  function open(){ drawer.classList.add('is-open'); overlay.classList.add('is-open'); document.body.style.overflow='hidden'; }
  function close(){ drawer.classList.remove('is-open'); overlay.classList.remove('is-open'); document.body.style.overflow=''; }
  if(openBtn) openBtn.addEventListener('click', open);
  if(closeBtn) closeBtn.addEventListener('click', close);
  if(overlay) overlay.addEventListener('click', close);
})();
</script>
@yield('javascript')
</body>
</html>
