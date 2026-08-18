@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap">
        <h1>Carrinho</h1>
        @if(session('mensagem_sucesso'))
            <div class="ec-alert ec-alert-ok">{{ session('mensagem_sucesso') }}</div>
        @endif
        @if(session('mensagem_erro'))
            <div class="ec-alert ec-alert-error">{{ session('mensagem_erro') }}</div>
        @endif

        @if(empty($default['carrinho']) || empty($default['carrinho']->itens) || count($default['carrinho']->itens) == 0)
            <div class="ec-panel ec-empty">
                <p>Seu carrinho está vazio.</p>
                <a class="ec-btn" href="{{ $rota }}">Continuar comprando</a>
            </div>
        @else
            <div class="ec-panel">
                @foreach($default['carrinho']->itens as $item)
                @php
                    $pe = $item->produto ?? null;
                    $nome = ($pe && $pe->produto) ? $pe->produto->nome : ($pe->nome ?? 'Item');
                    $img = ($pe && isset($pe->galeria) && count($pe->galeria) > 0) ? '/ecommerce/produtos/'.$pe->galeria[0]->img : null;
                    $qtd = $item->quantidade ?? 1;
                    $sub = ($item->valor ?? 0) * $qtd;
                @endphp
                <div style="display:flex;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--ec-border)">
                    <div style="width:72px;height:72px;border-radius:12px;background:#1e293b center/cover;flex-shrink:0;@if($img)background-image:url('{{ $img }}')@endif"></div>
                    <div style="flex:1;min-width:0">
                        <strong style="display:block;font-size:14px">{{ $nome }}</strong>
                        <span style="font-size:13px;color:var(--ec-muted)">Qtd: {{ $qtd }}</span>
                    </div>
                    <div class="ec-price" style="font-size:15px">R$ {{ number_format($sub, 2, ',', '.') }}</div>
                </div>
                @endforeach
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:18px;padding-top:8px">
                    <strong style="font-size:16px">Total</strong>
                    <div class="ec-price" style="font-size:24px">R$ {{ number_format($default['carrinho']->somaItens(), 2, ',', '.') }}</div>
                </div>
                <a class="ec-btn" style="width:100%;margin-top:18px" href="{{ $rota }}/checkout">Finalizar compra</a>
                <a class="ec-btn ec-btn-ghost" style="width:100%;margin-top:10px;text-align:center" href="{{ $rota }}">Continuar Comprando</a>
            </div>
        @endif
    </div>
</section>
@endsection
