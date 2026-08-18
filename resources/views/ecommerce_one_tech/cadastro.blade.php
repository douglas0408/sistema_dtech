@extends('ecommerce_one_tech.default')
@section('content')
<div class="container" style="padding:40px 15px 60px;">
	<div class="row justify-content-center">
		<div class="col-lg-6 col-md-8">
			<div class="contact_form" style="background:#fff;border-radius:14px;padding:28px;border:1px solid #e2e8f0;">
				<div class="contact_form_title" style="margin-bottom:12px;">Criar conta</div>
				<p style="color:#64748b;margin-bottom:20px;">Cadastre-se para comprar com mais rapidez.</p>

				@if(session('mensagem_erro'))
				<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
				@endif
				@if($errors->any())
				<div class="alert alert-danger">
					<ul style="margin:0;padding-left:18px;">
						@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
					</ul>
				</div>
				@endif

				<form method="post" action="{{ $rota }}/cadastro">
					@csrf
					<div class="row">
						<div class="col-md-6 mb-3">
							<input class="form-control input_field" type="text" name="nome" value="{{ old('nome') }}" placeholder="Nome *" required>
						</div>
						<div class="col-md-6 mb-3">
							<input class="form-control input_field" type="text" name="sobre_nome" value="{{ old('sobre_nome') }}" placeholder="Sobrenome *" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<input class="form-control input_field" type="text" name="cpf" id="ec_cpf" value="{{ old('cpf') }}" placeholder="CPF *" required>
						</div>
						<div class="col-md-6 mb-3">
							<input class="form-control input_field" type="text" name="telefone" id="ec_tel" value="{{ old('telefone') }}" placeholder="Telefone">
						</div>
					</div>
					<div class="mb-3">
						<input class="form-control input_field" type="email" name="email" value="{{ old('email') }}" placeholder="E-mail *" required>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<input class="form-control input_field" type="password" name="senha" placeholder="Senha *" required minlength="4">
						</div>
						<div class="col-md-6 mb-3">
							<input class="form-control input_field" type="password" name="senha_confirmation" placeholder="Confirmar senha *" required minlength="4">
						</div>
					</div>
					<button type="submit" class="btn btn-primary btn-block" style="width:100%;min-height:46px;font-weight:700;">Criar minha conta</button>
					<p style="margin-top:16px;text-align:center;">Já tem conta? <a href="{{ $rota }}/login"><strong>Fazer login</strong></a></p>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection
@section('javascript')
<script>
(function(){
	function onlyDigits(v){ return (v||'').replace(/\D/g,''); }
	function maskCpf(v){
		v = onlyDigits(v).slice(0,11);
		if(v.length > 9) return v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
		if(v.length > 6) return v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
		if(v.length > 3) return v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
		return v;
	}
	function maskTel(v){
		v = onlyDigits(v).slice(0,11);
		if(v.length > 10) return v.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
		if(v.length > 6) return v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
		if(v.length > 2) return v.replace(/(\d{2})(\d{0,5})/, '($1) $2');
		return v;
	}
	var cpf = document.getElementById('ec_cpf');
	var tel = document.getElementById('ec_tel');
	if(cpf){ cpf.addEventListener('input', function(){ this.value = maskCpf(this.value); }); }
	if(tel){ tel.addEventListener('input', function(){ this.value = maskTel(this.value); }); }
})();
</script>
@endsection
