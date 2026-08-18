@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap">
        <h1>{{ optional($categoria)->nome ?? 'Produtos' }}</h1>
        <p class="ec-page-lead"><a class="ec-more" href="{{ $rota }}/categorias">← Voltar às categorias</a></p>
        @if(empty($produtos) || count($produtos) == 0)
            <div class="ec-panel ec-empty"><p>Nenhum produto nesta categoria.</p>
            <a class="ec-btn" href="{{ $rota }}/categorias">Ver categorias</a></div>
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
                        <div class="ec-card-acts">
                            <a class="ec-heart" href="{{ $rota }}/{{ $p->id }}/curtirProduto"><i class="fa fa-heart"></i></a>
                            <a class="ec-btn ec-btn-sm" href="{{ $rota }}/{{ $p->id }}/verProduto">Ver produto</a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
