@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="card card-custom" style="max-width:520px;margin:0 auto">
		<div class="card-header"><h3 class="card-title">Alterar senha — {{ $cliente->nome }}</h3></div>
		<form method="post" action="/clientesMercado/alterarSenha">
			@csrf
			<input type="hidden" name="id" value="{{ $cliente->id }}">
			<div class="card-body">
				@if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
				<div class="form-group">
					<label>Nova senha</label>
					<input type="password" name="senha" class="form-control" required minlength="4">
				</div>
				<div class="form-group">
					<label>Repita a senha</label>
					<input type="password" name="repita_senha" class="form-control" required minlength="4">
				</div>
			</div>
			<div class="card-footer">
				<button class="btn btn-success">Salvar senha</button>
				<a href="/clientesMercado" class="btn btn-secondary">Voltar</a>
			</div>
		</form>
	</div>
</div></div>
@endsection
