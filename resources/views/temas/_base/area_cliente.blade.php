@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap">
        <h1>Minha conta</h1>
        @if(session('mensagem_sucesso'))
            <div class="ec-alert ec-alert-ok">{{ session('mensagem_sucesso') }}</div>
        @endif
        <div class="ec-panel">
            <p><strong>Nome:</strong> {{ $cliente->nome ?? '' }} {{ $cliente->sobre_nome ?? '' }}</p>
            <p><strong>E-mail:</strong> {{ $cliente->email ?? '' }}</p>
            <p><strong>Telefone:</strong> {{ $cliente->telefone ?? '—' }}</p>
            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px">
                <a class="ec-btn" href="{{ $rota }}/carrinho">Ir ao carrinho</a>
                <a class="ec-btn ec-btn-ghost" href="{{ $rota }}">Continuar comprando</a>
            </div>
        </div>
    </div>
</section>
@endsection
