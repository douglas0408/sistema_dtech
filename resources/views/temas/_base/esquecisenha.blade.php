@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap ec-auth">
        <div class="ec-panel ec-auth-card">
            <h1>Recuperar senha</h1>
            <p class="ec-page-lead">Informe o e-mail cadastrado. Se existir, enviaremos uma nova senha.</p>
            @if(session('mensagem_erro'))
                <div class="ec-alert ec-alert-error">{{ session('mensagem_erro') }}</div>
            @endif
            @if(session('mensagem_sucesso'))
                <div class="ec-alert ec-alert-ok">{{ session('mensagem_sucesso') }}</div>
            @endif
            <form method="post" action="{{ $rota }}/esquecisenha" class="ec-form">
                @csrf
                <label class="ec-label">E-mail</label>
                <input class="ec-input" type="email" name="email" required placeholder="seu@email.com">
                <button type="submit" class="ec-btn ec-btn-block">Enviar</button>
            </form>
            <div class="ec-auth-links">
                <a href="{{ $rota }}/login">Voltar ao login</a>
            </div>
        </div>
    </div>
</section>
@endsection
