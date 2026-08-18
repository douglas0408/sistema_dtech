@extends('mercado.web.layout')
@section('content')
<h2 class="mw-title">Entrar</h2>
<div class="mw-section"><form method="post" action="/mercado/login">@csrf
<input type="hidden" name="redirect" value="{{ request('redirect','/mercado/checkout') }}">
<label class="mw-label">Telefone ou e-mail</label><input class="mw-input" name="telefone" required>
<label class="mw-label">Senha</label><input class="mw-input" type="password" name="senha" required>
<button class="mw-btn mw-btn-primary">Entrar</button></form></div>
<a href="/mercado/registro" class="mw-btn mw-btn-soft">Criar conta</a>
@endsection
