@extends($default['template'] . '.default')
@section('content')

<section class="ec-hero">
    <div class="ec-wrap">
        @if(isset($carrossel) && count($carrossel) > 0)
            <div class="ec-hero-slider owl-carousel">
                @foreach($carrossel as $c)
                <div>
                    <div class="ec-hero-card" style="background-image:url('/ecommerce/carrossel/{{ $c->img }}');">
                        <div class="ec-hero-box">
                            @if(!empty($c->titulo))
                                <span class="ec-chip">{{ $c->titulo }}</span>
                            @endif
                            @if(!empty($c->descricao))
                                <h1>{{ $c->descricao }}</h1>
                            @endif
                            @if(!empty($c->nome_botao) && !empty($c->link_acao))
                                <a class="ec-btn" href="{{ $c->link_acao }}">{{ $c->nome_botao }}</a>
                            @else
                                <a class="ec-btn" href="{{ $rota }}/categorias">Ver produtos</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="ec-hero-card" style="background:linear-gradient(135deg,#0f172a,var(--ec-primary));">
                <div class="ec-hero-box">
                    <span class="ec-chip">Bem-vindo</span>
                    <h1>{{ $default['config']->nome ?? 'Nossa Loja' }}</h1>
                    <a class="ec-btn" href="{{ $rota }}/categorias">Explorar produtos</a>
                </div>
            </div>
        @endif
    </div>
</section>

@if(isset($default['categorias']) && count($default['categorias']) > 0)
<section class="ec-sec">
    <div class="ec-wrap">
        <div class="ec-sec-h">
            <h2>Categorias</h2>
            <a class="ec-more" href="{{ $rota }}/categorias">Ver todas</a>
        </div>
        <div class="ec-cats">
            @foreach($default['categorias'] as $c)
            <a class="ec-cat" href="{{ $rota }}/{{ $c->id }}/categorias">
                <div class="ec-cat-img" @if(!empty($c->img)) style="background-image:url('/ecommerce/categorias/{{ $c->img }}');" @endif></div>
                <span>{{ $c->nome }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($produtosEmDestaque) && count($produtosEmDestaque) > 0)
<section class="ec-sec">
    <div class="ec-wrap">
        <div class="ec-sec-h">
            <h2>Destaques</h2>
        </div>
        <div class="ec-grid">
            @foreach($produtosEmDestaque as $p)
            @php
                $nome = optional($p->produto)->nome ?? 'Produto';
                $img = (isset($p->galeria) && count($p->galeria) > 0) ? '/ecommerce/produtos/'.$p->galeria[0]->img : null;
            @endphp
            <article class="ec-card">
                <a class="ec-card-media" href="{{ $rota }}/{{ $p->id }}/verProduto" @if($img) style="background-image:url('{{ $img }}');" @endif>
                    <span class="ec-tag">Destaque</span>
                </a>
                <div class="ec-card-body">
                    <h3><a href="{{ $rota }}/{{ $p->id }}/verProduto">{{ $nome }}</a></h3>
                    <div class="ec-price">R$ {{ number_format($p->valor ?? 0, 2, ',', '.') }}</div>
                    <div class="ec-card-acts">
                        <a class="ec-heart" href="{{ $rota }}/{{ $p->id }}/curtirProduto" title="Favoritar" aria-label="Favoritar"><i class="fa fa-heart"></i></a>
                        <a class="ec-btn ec-btn-sm" href="{{ $rota }}/{{ $p->id }}/verProduto">Ver produto</a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="ec-band">
    <div class="ec-wrap">
        <div class="ec-band-in">
            <div>
                <strong>Frete e entrega</strong>
                <p>
                    @if(($default['config']->frete_gratis_valor ?? 0) > 0)
                        Frete grátis em compras acima de R$ {{ number_format($default['config']->frete_gratis_valor, 2, ',', '.') }}
                    @else
                        Consulte as condições de entrega no checkout
                    @endif
                </p>
            </div>
            <a class="ec-btn" href="{{ $rota }}/categorias">Comprar agora</a>
        </div>
    </div>
</section>

@endsection

@section('javascript')
<script>
(function ($) {
    if (!$ || !$.fn.owlCarousel) return;
    $('.ec-hero-slider').owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 5500,
        smartSpeed: 650,
        dots: true,
        nav: false
    });
})(window.jQuery);
</script>
@endsection
