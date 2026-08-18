@extends($default['template'] . '.default')
@section('content')
<section class="ec-page">
    <div class="ec-wrap ec-auth ec-auth-wide">
        <div class="ec-panel ec-auth-card">
            <h1>Criar conta</h1>
            <p class="ec-page-lead">Preencha seus dados. Você receberá um e-mail para ativar a conta.</p>

            @if(session('mensagem_erro'))
                <div class="ec-alert ec-alert-error">{{ session('mensagem_erro') }}</div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="ec-alert ec-alert-error">
                    @foreach($errors->all() as $e)
                        <div>{{ $e }}</div>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ $rota }}/cadastro" class="ec-form" autocomplete="on">
                @csrf
                <div class="ec-form-row">
                    <div>
                        <label class="ec-label">Nome</label>
                        <input class="ec-input" type="text" name="nome" value="{{ old('nome') }}" required maxlength="50" placeholder="Nome">
                    </div>
                    <div>
                        <label class="ec-label">Sobrenome</label>
                        <input class="ec-input" type="text" name="sobre_nome" value="{{ old('sobre_nome') }}" required maxlength="50" placeholder="Sobrenome">
                    </div>
                </div>

                <label class="ec-label">CPF</label>
                <input class="ec-input" type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" required maxlength="14" inputmode="numeric" placeholder="000.000.000-00">

                <label class="ec-label">E-mail</label>
                <input class="ec-input" type="email" name="email" value="{{ old('email') }}" required maxlength="80" autocomplete="email" placeholder="seu@email.com">

                <label class="ec-label">Telefone (opcional)</label>
                <input class="ec-input" type="text" name="telefone" id="telefone" value="{{ old('telefone') }}" maxlength="20" inputmode="tel" placeholder="(00) 00000-0000">

                <div class="ec-form-row">
                    <div>
                        <label class="ec-label">Senha</label>
                        <input class="ec-input" type="password" name="senha" required minlength="4" maxlength="30" autocomplete="new-password" placeholder="Mín. 4 caracteres">
                    </div>
                    <div>
                        <label class="ec-label">Confirmar senha</label>
                        <input class="ec-input" type="password" name="senha_confirmation" required minlength="4" maxlength="30" autocomplete="new-password" placeholder="Repita a senha">
                    </div>
                </div>

                <button type="submit" class="ec-btn ec-btn-block">Criar conta</button>
            </form>

            <div class="ec-auth-links">
                <span></span>
                <a href="{{ $rota }}/login">Já tenho conta</a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script>
(function () {
    function maskCPF(v) {
        v = (v || '').replace(/\D/g, '').slice(0, 11);
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        return v;
    }
    function maskTel(v) {
        v = (v || '').replace(/\D/g, '').slice(0, 11);
        if (v.length > 10) return v.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
        if (v.length > 6) return v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
        if (v.length > 2) return v.replace(/(\d{2})(\d{0,5})/, '($1) $2');
        return v;
    }
    var cpf = document.getElementById('cpf');
    var tel = document.getElementById('telefone');
    if (cpf) {
        cpf.addEventListener('input', function () { this.value = maskCPF(this.value); });
        cpf.value = maskCPF(cpf.value);
    }
    if (tel) {
        tel.addEventListener('input', function () { this.value = maskTel(this.value); });
        tel.value = maskTel(tel.value);
    }
})();
</script>
@endsection
