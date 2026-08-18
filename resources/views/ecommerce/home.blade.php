@extends('ecommerce.default')
@section('content')

{{-- HERO --}}
<section class="ec-hero">
    <div class="ec-container">
        @if(isset($carrossel) && count($carrossel) > 0)
        <div class="ec-hero-slider owl-carousel">
            @foreach($carrossel as $c)
            <div class="ec-hero-slide">
                <div class="ec-hero-media" style="background-image:url('/ecommerce/carrossel/{{ $c->img }}');">
                    <div class="ec-hero-content">
                        @if(!empty($c->titulo))
                        <span class="ec-pill">{{ $c->titulo }}</span>
                        @endif
                        @if(!empty($c->descricao))
                        <h1>{{ $c->descricao }}</h1>
                        @endif
                        @if(!empty($c->nome_botao) && !empty($c->link_acao))
                        <a href="{{ $c->link_acao }}" class="ec-btn ec-btn-primary">{{ $c->nome_botao }}</a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="ec-hero-slide">
            <div class="ec-hero-media ec-hero-fallback">
                <div class="ec-hero-content">
                    <span class="ec-pill">Bem-vindo</span>
                    <h1>{{ $default['config']->nome ?? 'Nossa Loja' }}</h1>
                    <a href="{{ $rota }}/categorias" class="ec-btn ec-btn-primary">Ver produtos</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- CATEGORIAS --}}
@if(isset($default['categorias']) && count($default['categorias']) > 0)
<section class="ec-section">
    <div class="ec-container">
        <div class="ec-section-head">
            <h2>Categorias</h2>
            <a href="{{ $rota }}/categorias" class="ec-link">Ver todas</a>
        </div>
        <div class="ec-cat-row">
            @foreach($default['categorias'] as $c)
            <a href="{{ $rota }}/{{ $c->id }}/categorias" class="ec-cat-tile">
                <div class="ec-cat-thumb" style="background-image:url('/ecommerce/categorias/{{ $c->img }}');"></div>
                <span>{{ $c->nome }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- PRODUTOS EM DESTAQUE --}}
@if(isset($produtosEmDestaque) && count($produtosEmDestaque) > 0)
<section class="ec-section">
    <div class="ec-container">
        <div class="ec-section-head">
            <h2>Destaques</h2>
        </div>
        <div class="ec-product-grid">
            @foreach($produtosEmDestaque as $p)
            @php
                $nome = optional($p->produto)->nome ?? 'Produto';
                $img = (isset($p->galeria) && count($p->galeria) > 0) ? '/ecommerce/produtos/'.$p->galeria[0]->img : null;
                $preco = number_format($p->valor ?? 0, 2, ',', '.');
            @endphp
            <article class="ec-product-card">
                <a href="{{ $rota }}/{{ $p->id }}/verProduto" class="ec-product-media" @if($img) style="background-image:url('{{ $img }}');" @endif>
                    @if(!$img)<span class="ec-product-placeholder"><i class="fa fa-image"></i></span>@endif
                    <span class="ec-product-tag">Destaque</span>
                </a>
                <div class="ec-product-body">
                    <h3><a href="{{ $rota }}/{{ $p->id }}/verProduto">{{ $nome }}</a></h3>
                    <div class="ec-product-price">R$ {{ $preco }}</div>
                    <div class="ec-product-actions">
                        <a href="{{ $rota }}/{{ $p->id }}/curtirProduto" class="ec-btn-icon" title="Favoritar"><i class="fa fa-heart"></i></a>
                        <a href="{{ $rota }}/{{ $p->id }}/verProduto" class="ec-btn ec-btn-sm">Ver produto</a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FAIXA PROMO --}}
<section class="ec-promo-band">
    <div class="ec-container">
        <div class="ec-promo-inner">
            <div>
                <strong>Frete e entrega</strong>
                <p>@if(($default['config']->frete_gratis_valor ?? 0) > 0)
                    Frete grátis em compras acima de R$ {{ number_format($default['config']->frete_gratis_valor, 2, ',', '.') }}
                @else
                    Consulte condições de entrega no checkout
                @endif</p>
            </div>
            <a href="{{ $rota }}/categorias" class="ec-btn ec-btn-primary">Comprar agora</a>
        </div>
    </div>
</section>

@endsection

@section('javascript')
<script>
(function($){
  if (!$ || !$.fn.owlCarousel) return;
  $('.ec-hero-slider').owlCarousel({
    items: 1, loop: true, autoplay: true, autoplayTimeout: 5500,
    smartSpeed: 600, dots: true, nav: false, animateOut: 'fadeOut'
  });
})(window.jQuery);
</script>
@endsection
