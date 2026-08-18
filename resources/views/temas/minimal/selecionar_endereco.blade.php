@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap">
        <h1>Selecionar endereço e frete</h1>
        @if(session('mensagem_erro'))
            <div class="ec-alert ec-alert-error">{{ session('mensagem_erro') }}</div>
        @endif
        @if(session('mensagem_sucesso'))
            <div class="ec-alert ec-alert-ok">{{ session('mensagem_sucesso') }}</div>
        @endif

        @php
            $cfg = $default['config'] ?? null;
            $modo = $cfg->modo_frete ?? 'fixo';
        @endphp
        <p style="font-size:13px;color:var(--ec-muted);margin-bottom:14px">
            Modo de frete:
            <strong>{{ $modo === 'correios_api' ? 'API Correios' : 'Frete fixo' }}</strong>
            · Subtotal: <strong>R$ {{ number_format($total ?? 0, 2, ',', '.') }}</strong>
        </p>

        @if(empty($enderecos) || count($enderecos)==0)
            <div class="ec-panel ec-empty">
                <p>Nenhum endereço cadastrado.</p>
                <a class="ec-btn" href="{{ $rota }}/cadastroEndereco">Cadastrar endereço</a>
            </div>
        @else
            <div class="ec-panel">
                @foreach($enderecos as $e)
                @php
                    $precoPac = $e->preco ?? '0,00';
                    $precoSedex = $e->preco_sedex ?? '0,00';
                    $gratis = !empty($e->frete_gratis);
                    $payload = [
                        'id' => $e->id,
                        'rua' => $e->rua,
                        'numero' => $e->numero,
                        'bairro' => $e->bairro,
                        'cidade' => $e->cidade,
                        'cep' => $e->cep,
                        'uf' => $e->uf ?? '',
                        'preco' => $precoPac,
                        'prazo' => $e->prazo ?? '-',
                        'preco_sedex' => $precoSedex,
                        'prazo_sedex' => $e->prazo_sedex ?? '-',
                        'frete_gratis' => $gratis ? 1 : 0,
                    ];
                @endphp
                <div style="padding:16px 0;border-bottom:1px solid var(--ec-border)">
                    <strong style="display:block;font-size:15px">{{ $e->rua }}, {{ $e->numero }} — {{ $e->bairro }}</strong>
                    <div style="font-size:13px;color:var(--ec-muted);margin-top:4px">
                        {{ $e->cidade }}/{{ $e->uf ?? '' }} · CEP {{ $e->cep }}
                    </div>

                    @if(!empty($e->frete_erro))
                        <div class="ec-alert ec-alert-error" style="margin-top:10px">Não foi possível calcular o frete para este endereço.</div>
                    @else
                        @if($gratis)
                            <div style="margin-top:10px;font-weight:700;color:#047857">Frete grátis</div>
                        @else
                            <div style="margin-top:12px;display:grid;gap:8px">
                                <label style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1.5px solid var(--ec-border);border-radius:10px;cursor:pointer">
                                    <input type="radio" name="tipo_frete_{{ $e->id }}" value="pac" checked onchange="document.getElementById('tipo_{{ $e->id }}').value=this.value">
                                    <span style="flex:1"><strong>PAC</strong> · {{ $e->prazo ?? '-' }} dias úteis</span>
                                    <strong>R$ {{ $precoPac }}</strong>
                                </label>
                                <label style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1.5px solid var(--ec-border);border-radius:10px;cursor:pointer">
                                    <input type="radio" name="tipo_frete_{{ $e->id }}" value="sedex" onchange="document.getElementById('tipo_{{ $e->id }}').value=this.value">
                                    <span style="flex:1"><strong>SEDEX</strong> · {{ $e->prazo_sedex ?? '-' }} dias úteis</span>
                                    <strong>R$ {{ $precoSedex }}</strong>
                                </label>
                            </div>
                        @endif

                        <form method="post" action="{{ url('/loja/pagamento') }}" style="margin-top:12px">
                            @csrf
                            <input type="hidden" name="pedido_id" value="{{ $carrinho->id ?? '' }}">
                            <input type="hidden" name="tipo" id="tipo_{{ $e->id }}" value="{{ $gratis ? 'pac' : 'pac' }}">
                            <input type="hidden" name="endereco" value="{{ json_encode($payload, JSON_UNESCAPED_UNICODE) }}">
                            <button type="submit" class="ec-btn" style="width:100%">Usar este endereço</button>
                        </form>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
        <a class="ec-btn ec-btn-ghost" style="margin-top:14px;display:inline-block" href="{{ $rota }}/carrinho">Voltar ao carrinho</a>
    </div>
</section>
@endsection
