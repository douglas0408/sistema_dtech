@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap">
        <h1>Favoritos</h1>
        @if(empty($produtos) || count($produtos) == 0)
            <div class="ec-panel ec-empty"><p>Você ainda não favoritou produtos.</p>
            <a class="ec-btn" href="{{ $rota }}/categorias">Ver produtos</a></div>
        @else
            <div class="ec-grid">
                @foreach($produtos as $p)
                @php
                    $nome = optional($p->produto)->nome ?? 'Produto';
                    $img = (isset($p->galeria) && count($p->galeria) > 0) ? '/ecommerce/produtos/'.$p->galeria[0]->img : null;
                @endphp
                <article class="ec-card">
                    <a class="ec-card-media" href="{{ $rota }}/{{ $p->id }}/verProduto" @if($img) style="background-image:url('{{ $img }}');" @endif></a>
                    <div class="ec-card-body">
                        <h3><a href="{{ $rota }}/{{ $p->id }}/verProduto">{{ $nome }}</a></h3>
                        <div class="ec-price">R$ {{ number_format($p->valor ?? 0, 2, ',', '.') }}</div>
                        <a class="ec-btn ec-btn-sm" href="{{ $rota }}/{{ $p->id }}/verProduto">Ver produto</a>
                    </div>
                </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
