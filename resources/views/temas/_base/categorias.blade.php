@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap">
        <h1>Categorias</h1>
        <p class="ec-page-lead">Escolha uma categoria para ver os produtos.</p>
        @if(empty($categorias) || count($categorias) == 0)
            <div class="ec-panel ec-empty"><p>Nenhuma categoria cadastrada.</p></div>
        @else
            <div class="ec-cats">
                @foreach($categorias as $c)
                <a class="ec-cat" href="{{ $rota }}/{{ $c->id }}/categorias">
                    <div class="ec-cat-img" @if(!empty($c->img)) style="background-image:url('/ecommerce/categorias/{{ $c->img }}');" @endif></div>
                    <span>{{ $c->nome }}</span>
                </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
