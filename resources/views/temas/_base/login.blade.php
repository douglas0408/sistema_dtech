@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap ec-auth">
        <div class="ec-panel ec-auth-card">
            <h1>Entrar</h1>
            <p class="ec-page-lead">Acesse sua conta para comprar e acompanhar pedidos.</p>

            @if(session('mensagem_erro'))
                <div class="ec-alert ec-alert-error">{{ session('mensagem_erro') }}</div>
            @endif
            @if(session('mensagem_sucesso'))
                <div class="ec-alert ec-alert-ok">{{ session('mensagem_sucesso') }}</div>
            @endif

            <form method="post" action="{{ $rota }}/login" class="ec-form" autocomplete="on">
                @csrf
                <label class="ec-label" for="email">E-mail</label>
                <input class="ec-input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="seu@email.com">

                <label class="ec-label" for="senha">Senha</label>
                <input class="ec-input" id="senha" type="password" name="senha" required autocomplete="current-password" placeholder="Sua senha">

                <button type="submit" class="ec-btn ec-btn-block">Entrar</button>
            </form>

            <div class="ec-auth-links">
                <a href="{{ $rota }}/esquecisenha">Esqueci minha senha</a>
                <a href="{{ $rota }}/cadastro">Criar conta</a>
            </div>
        </div>
    </div>
</section>
@endsection
