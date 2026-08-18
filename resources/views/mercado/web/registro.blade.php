@extends('mercado.web.layout')
@section('content')
<h2 class="mw-title">Criar conta</h2>
<div class="mw-section">
<form method="post" action="/mercado/registro">
@csrf
<label class="mw-label">Nome completo *</label>
<input class="mw-input" name="nome" required value="{{ old('nome') }}">
<label class="mw-label">E-mail * (para ativação)</label>
<input class="mw-input" type="email" name="email" required value="{{ old('email') }}">
<label class="mw-label">Telefone *</label>
<input class="mw-input" type="tel" name="telefone" required value="{{ old('telefone') }}">
<label class="mw-label">Senha *</label>
<input class="mw-input" type="password" name="senha" required minlength="4">
<button class="mw-btn mw-btn-primary" type="submit">Cadastrar</button>
</form>
</div>
<p style="text-align:center;font-size:13px;color:#64748B;margin:12px 0">Você receberá um e-mail para ativar a conta antes de fazer pedidos.</p>
<a href="/mercado/login" class="mw-btn mw-btn-soft">Já tenho conta</a>
@endsection
