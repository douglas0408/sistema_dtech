<!DOCTYPE html>
<html lang="pt-BR" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="google" content="notranslate">
    <title>@isset($title){{ $title }}@else{{ $default['config']->nome ?? 'Loja' }}@endisset</title>
    @php
        $cfg = $default['config'] ?? null;
        $rota = $default['rota'] ?? '/loja';
        $carrinhoQtd = 0;
        if (!empty($default['carrinho']) && isset($default['carrinho']->itens)) {
            $carrinhoQtd = count($default['carrinho']->itens);
        }
        $curtidasQtd = $default['curtidas'] ?? 0;
        $logo = ($cfg && !empty($cfg->logo)) ? '/ecommerce/logos/'.$cfg->logo : '/ecommerce/logo.png';
        $cor = ($cfg && !empty($cfg->cor_principal)) ? $cfg->cor_principal : null;
        $active = $default['active'] ?? '';
        $telHref = ($cfg && !empty($cfg->telefone)) ? preg_replace('/\D+/', '', $cfg->telefone) : '';
        $temaCss = $default['theme_key'] ?? 'minimal';
    @endphp
    <link rel="shortcut icon" href="{{ $logo }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/ecommerce/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="/ecommerce/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/css/ecommerce-engine.css?v=32">
    <link rel="stylesheet" href="/temas/{{ $temaCss }}/theme.css?v=32">
    @if($cor)
    <style>:root { --ec-primary: {{ $cor }}; }</style>
    @endif
    @yield('css')
</head>
<body class="ec-body">

<header class="ec-head">
    <div class="ec-top">
        <div class="ec-wrap">
            <span>
                @if($cfg && !empty($cfg->funcionamento))
                    {{ $cfg->funcionamento }}
                @else
                    Bem-vindo à nossa loja
                @endif
            </span>
            <span>
                @if($cfg && !empty($cfg->telefone))
                    <a href="tel:{{ $telHref }}"><i class="fa fa-phone"></i> {{ $cfg->telefone }}</a>
                @endif
            </span>
        </div>
    </div>
    <div class="ec-wrap ec-head-row">
        <button type="button" class="ec-burger" id="ecOpen" aria-label="Abrir menu"><i></i><i></i><i></i></button>
        <a href="{{ $rota }}" class="ec-logo"><img src="{{ $logo }}" alt="{{ $cfg->nome ?? 'Loja' }}"></a>
        <form class="ec-search" action="{{ $rota }}/pesquisa" method="get" role="search">
            <input type="search" name="pesquisa" placeholder="O que você procura?" autocomplete="off">
            <button type="submit" aria-label="Buscar"><i class="fa fa-search"></i></button>
        </form>
        <nav class="ec-nav" aria-label="Principal">
            <a href="{{ $rota }}" class="@if($active === 'home') is-on @endif">Início</a>
            <a href="{{ $rota }}/categorias" class="@if($active === 'categorias') is-on @endif">Categorias</a>
            <a href="{{ $rota }}/contato" class="@if($active === 'contato') is-on @endif">Contato</a>
        </nav>
        <div class="ec-acts">
            <a class="ec-ico" href="{{ $rota }}/curtidas" title="Favoritos" aria-label="Favoritos">
                <i class="fa fa-heart"></i>
                @if($curtidasQtd > 0)<span class="ec-dot">{{ $curtidasQtd }}</span>@endif
            </a>
            <a class="ec-ico" href="{{ $rota }}/carrinho" title="Carrinho" aria-label="Carrinho">
                <i class="fa fa-shopping-bag"></i>
                @if($carrinhoQtd > 0)<span class="ec-dot">{{ $carrinhoQtd }}</span>@endif
            </a>
            <a class="ec-ico" href="{{ $rota }}/login" title="Minha conta" aria-label="Conta">
                <i class="fa fa-user"></i>
            </a>
        </div>
    </div>
</header>

<div class="ec-mask" id="ecMask"></div>
<aside class="ec-drawer" id="ecDrawer" aria-label="Menu">
    <div class="ec-drawer-h">
        <img src="{{ $logo }}" alt="">
        <button type="button" id="ecClose" aria-label="Fechar">&times;</button>
    </div>
    <a href="{{ $rota }}">Início</a>
    <a href="{{ $rota }}/categorias">Categorias</a>
    <a href="{{ $rota }}/carrinho">Carrinho @if($carrinhoQtd > 0)({{ $carrinhoQtd }})@endif</a>
    <a href="{{ $rota }}/curtidas">Favoritos</a>
    <a href="{{ $rota }}/login">Minha conta</a>
    <a href="{{ $rota }}/contato">Contato</a>
</aside>

<main>@yield('content')</main>

<footer class="ec-foot">
    <div class="ec-wrap">
        <div class="ec-foot-grid">
            <div>
                <h4>{{ $cfg->nome ?? 'Nossa Loja' }}</h4>
                @if($cfg)
                <p>{{ $cfg->rua }}, {{ $cfg->numero }} — {{ $cfg->bairro }}</p>
                <p>{{ $cfg->cidade }}/{{ $cfg->uf }} @if(!empty($cfg->cep))· CEP {{ $cfg->cep }}@endif</p>
                @endif
                @if($cfg && !empty($cfg->telefone))
                <p><i class="fa fa-phone"></i> {{ $cfg->telefone }}</p>
                @endif
            </div>
            <div>
                <h4>Institucional</h4>
                <a href="{{ $rota }}">Início</a>
                <a href="{{ $rota }}/categorias">Categorias</a>
                <a href="{{ $rota }}/contato">Contato</a>
                <a href="{{ $rota }}/login">Minha conta</a>
            </div>
            <div>
                <h4>Novidades</h4>
                <p>Receba ofertas e lançamentos no seu e-mail.</p>
                <form class="ec-news" action="/ecommerceInformativo" method="post">
                    @csrf
                    <input type="hidden" name="empresa_id" value="">
                    <input type="email" name="email_info" placeholder="Seu melhor e-mail" required>
                    <button type="submit">Assinar</button>
                </form>
            </div>
        </div>
        <div class="ec-copy">&copy; {{ date('Y') }} {{ $cfg->nome ?? 'Loja' }}. Todos os direitos reservados.</div>
    </div>
</footer>

<nav class="ec-tabs" aria-label="Atalhos mobile">
    <a href="{{ $rota }}" class="@if($active === 'home') is-on @endif"><i class="fa fa-home"></i><span>Início</span></a>
    <a href="{{ $rota }}/categorias" class="@if($active === 'categorias') is-on @endif"><i class="fa fa-th-large"></i><span>Categorias</span></a>
    <a href="{{ $rota }}/carrinho"><i class="fa fa-shopping-bag"></i><span>Carrinho</span>@if($carrinhoQtd > 0)<em>{{ $carrinhoQtd }}</em>@endif</a>
    <a href="{{ $rota }}/login"><i class="fa fa-user"></i><span>Conta</span></a>
</nav>

<script src="/ecommerce/assets/js/jquery-3.3.1.min.js"></script>
<script src="/ecommerce/assets/js/owl.carousel.min.js"></script>
<script>
(function () {
    var openBtn = document.getElementById('ecOpen');
    var closeBtn = document.getElementById('ecClose');
    var drawer = document.getElementById('ecDrawer');
    var mask = document.getElementById('ecMask');
    function openMenu() {
        if (drawer) drawer.classList.add('on');
        if (mask) mask.classList.add('on');
        document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
        if (drawer) drawer.classList.remove('on');
        if (mask) mask.classList.remove('on');
        document.body.style.overflow = '';
    }
    if (openBtn) openBtn.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (mask) mask.addEventListener('click', closeMenu);
})();
</script>
@yield('javascript')
</body>
</html>
