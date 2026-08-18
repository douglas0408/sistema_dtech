@extends($default['template'] . '.default')
@section('content')
@php
    $cfg = $default['config'] ?? null;
    $mapa = '';
    if ($cfg && !empty($cfg->src_mapa)) {
        $raw = trim((string) $cfg->src_mapa);
        // evita iframe inválido (ex: "." ou path relativo que embute a própria loja)
        if ($raw !== '' && $raw !== '.' && $raw !== '/' && (stripos($raw, 'http://') === 0 || stripos($raw, 'https://') === 0)) {
            $mapa = $raw;
        }
    }
@endphp
<section class="ec-page">
    <div class="ec-wrap">
        <h1>Contato</h1>
        <p class="ec-page-lead">Fale conosco. Respondemos o mais rápido possível.</p>

        <div class="ec-contact-grid">
            <div class="ec-panel">
                <h2 class="ec-h2">Informações</h2>
                <ul class="ec-info-list">
                    @if($cfg && !empty($cfg->telefone))
                    <li>
                        <span class="ec-info-ico"><i class="fa fa-phone"></i></span>
                        <div>
                            <strong>Telefone</strong>
                            <p>{{ $cfg->telefone }}</p>
                        </div>
                    </li>
                    @endif
                    @if($cfg && !empty($cfg->email))
                    <li>
                        <span class="ec-info-ico"><i class="fa fa-envelope"></i></span>
                        <div>
                            <strong>E-mail</strong>
                            <p>{{ $cfg->email }}</p>
                        </div>
                    </li>
                    @endif
                    @if($cfg)
                    <li>
                        <span class="ec-info-ico"><i class="fa fa-map-marker"></i></span>
                        <div>
                            <strong>Endereço</strong>
                            <p>{{ $cfg->rua }}, {{ $cfg->numero }} — {{ $cfg->bairro }}<br>
                            {{ $cfg->cidade }}/{{ $cfg->uf }}</p>
                        </div>
                    </li>
                    @endif
                    @if($cfg && !empty($cfg->funcionamento))
                    <li>
                        <span class="ec-info-ico"><i class="fa fa-clock-o"></i></span>
                        <div>
                            <strong>Funcionamento</strong>
                            <p>{{ $cfg->funcionamento }}</p>
                        </div>
                    </li>
                    @endif
                </ul>
            </div>

            <div class="ec-panel">
                <h2 class="ec-h2">Envie uma mensagem</h2>
                @if(isset($errors) && $errors->any())
                    <div class="ec-alert ec-alert-error">
                        Verifique os campos do formulário.
                    </div>
                @endif
                <form method="post" action="/ecommerceContato" class="ec-form">
                    @csrf
                    <input type="hidden" name="empresa_id" value="{{ $cfg->empresa_id ?? '' }}">
                    <label class="ec-label">Nome</label>
                    <input class="ec-input" type="text" name="nome" value="{{ old('nome') }}" placeholder="Seu nome" required>
                    @if(isset($errors) && $errors->has('nome'))
                        <span class="ec-field-error">{{ $errors->first('nome') }}</span>
                    @endif

                    <label class="ec-label">E-mail</label>
                    <input class="ec-input" type="email" name="email" value="{{ old('email') }}" placeholder="seu@email.com" required>
                    @if(isset($errors) && $errors->has('email'))
                        <span class="ec-field-error">{{ $errors->first('email') }}</span>
                    @endif

                    <label class="ec-label">Mensagem</label>
                    <textarea class="ec-input ec-textarea" name="texto" rows="5" placeholder="Como podemos ajudar?" required>{{ old('texto') }}</textarea>
                    @if(isset($errors) && $errors->has('texto'))
                        <span class="ec-field-error">{{ $errors->first('texto') }}</span>
                    @endif

                    <button type="submit" class="ec-btn" style="width:100%;margin-top:8px">Enviar mensagem</button>
                </form>
            </div>
        </div>

        @if($mapa !== '')
        <div class="ec-map-wrap">
            <iframe src="{{ $mapa }}" title="Mapa" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        @endif
    </div>
</section>
@endsection
