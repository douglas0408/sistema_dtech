@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">
		<div class="card card-custom" style="max-width:520px;margin:0 auto">
			<form method="post" action="/clienteEcommerce/alterarSenha">
				@csrf
				<input type="hidden" name="id" value="{{ $cliente->id }}">
				<div class="card-header"><h3 class="card-title">Alterar senha — {{ $cliente->nome }}</h3></div>
				<div class="card-body">
					@if(session('mensagem_erro'))
						<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
					@endif
					<p class="text-muted">E-mail: {{ $cliente->email }}</p>
					<div class="form-group">
						<label>Nova senha</label>
						<input type="password" name="senha" class="form-control" required minlength="4" autocomplete="new-password">
					</div>
					<div class="form-group">
						<label>Repita a senha</label>
						<input type="password" name="repita_senha" class="form-control" required minlength="4" autocomplete="new-password">
					</div>
				</div>
				<div class="card-footer">
					<a href="/clienteEcommerce" class="btn btn-secondary">Cancelar</a>
					<button type="submit" class="btn btn-primary">Salvar senha</button>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
