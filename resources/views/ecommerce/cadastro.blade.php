@extends('ecommerce.default')
@section('content')
<section style="padding:28px 0 48px;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-6 col-md-8 col-12">
				<div class="ec-auth-card checkout__form">
					<h4 style="font-weight:900;margin-bottom:6px;">Criar conta</h4>
					<p style="color:#64748b;font-size:14px;margin-bottom:18px;">Após o cadastro, você receberá um e-mail para ativar a conta.</p>

					@if(session('mensagem_erro'))
					<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
					@endif
					@if(session('mensagem_sucesso'))
					<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
					@endif
					@if($errors->any())
					<div class="alert alert-danger">
						<ul style="margin:0;padding-left:18px;">
							@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
						</ul>
					</div>
					@endif

					<form method="post" action="{{ $rota }}/cadastro" autocomplete="on">
						@csrf
						<div class="row">
							<div class="col-md-6">
								<div class="checkout__input">
									<label>Nome *</label>
									<input type="text" name="nome" value="{{ old('nome') }}" required maxlength="50">
								</div>
							</div>
							<div class="col-md-6">
								<div class="checkout__input">
									<label>Sobrenome *</label>
									<input type="text" name="sobre_nome" value="{{ old('sobre_nome') }}" required maxlength="50">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="checkout__input">
									<label>CPF *</label>
									<input type="text" name="cpf" id="ec_cpf" value="{{ old('cpf') }}" required maxlength="18" placeholder="000.000.000-00">
								</div>
							</div>
							<div class="col-md-6">
								<div class="checkout__input">
									<label>Telefone</label>
									<input type="text" name="telefone" id="ec_tel" value="{{ old('telefone') }}" maxlength="20" placeholder="(00) 00000-0000">
								</div>
							</div>
						</div>
						<div class="checkout__input">
							<label>E-mail *</label>
							<input type="email" name="email" value="{{ old('email') }}" required maxlength="80" autocomplete="email">
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="checkout__input">
									<label>Senha *</label>
									<input type="password" name="senha" required minlength="4" maxlength="30" autocomplete="new-password">
								</div>
							</div>
							<div class="col-md-6">
								<div class="checkout__input">
									<label>Confirmar senha *</label>
									<input type="password" name="senha_confirmation" required minlength="4" maxlength="30" autocomplete="new-password">
								</div>
							</div>
						</div>
						<button type="submit" class="site-btn" style="width:100%;margin-top:8px;">Criar conta e receber e-mail</button>
						<p style="margin-top:16px;text-align:center;font-size:14px;">
							Já tem conta? <a href="{{ $rota }}/login" style="font-weight:800;">Fazer login</a>
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('javascript')
<script>
(function(){
	function d(v){ return (v||'').replace(/\D/g,''); }
	function maskCpf(v){
		v=d(v).slice(0,11);
		if(v.length>9) return v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/,'$1.$2.$3-$4');
		if(v.length>6) return v.replace(/(\d{3})(\d{3})(\d{1,3})/,'$1.$2.$3');
		if(v.length>3) return v.replace(/(\d{3})(\d{1,3})/,'$1.$2');
		return v;
	}
	function maskTel(v){
		v=d(v).slice(0,11);
		if(v.length>10) return v.replace(/(\d{2})(\d{5})(\d{4})/,'($1) $2-$3');
		if(v.length>6) return v.replace(/(\d{2})(\d{4})(\d{0,4})/,'($1) $2-$3');
		if(v.length>2) return v.replace(/(\d{2})(\d{0,5})/,'($1) $2');
		return v;
	}
	var cpf=document.getElementById('ec_cpf'), tel=document.getElementById('ec_tel');
	if(cpf) cpf.addEventListener('input',function(){ this.value=maskCpf(this.value); });
	if(tel) tel.addEventListener('input',function(){ this.value=maskTel(this.value); });
})();
</script>
@endsection
