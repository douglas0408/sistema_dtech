@extends('delivery.default')
@section('content')

<style>
.reg-page{
	min-height:70vh;display:flex;align-items:center;justify-content:center;
	padding:24px 12px 40px;
}
.reg-card{
	width:100%;max-width:440px;background:#fff;border-radius:18px;
	box-shadow:0 12px 40px rgba(26,26,46,.08);border:1px solid #EEF1F6;
	padding:28px 22px 24px;
}
.reg-card h1{
	margin:0 0 6px;font-size:24px;font-weight:800;color:#1a1a2e;text-align:center;
}
.reg-card .sub{
	text-align:center;color:#7E8299;font-size:14px;margin:0 0 22px;font-weight:600;
}
.reg-alert{
	border-radius:12px;padding:12px 14px;margin-bottom:14px;font-weight:700;font-size:14px;
}
.reg-alert.erro{background:#FFF5F8;color:#F64E60;border:1px solid #FFD6DE;}
.reg-alert.ok{background:#E8FFF3;color:#0BB783;border:1px solid #C9F7E5;}
.reg-group{margin-bottom:14px;}
.reg-group label{
	display:block;font-size:12px;font-weight:800;color:#7E8299;margin-bottom:6px;
	text-transform:uppercase;letter-spacing:.3px;
}
.reg-group input{
	width:100%;min-height:48px;border:1.5px solid #E4E8F0;border-radius:12px;
	padding:10px 14px;font-size:16px;font-weight:600;color:#1a1a2e;
	outline:none;transition:border .15s,box-shadow .15s;background:#FBFCFD;
}
.reg-group input:focus{
	border-color:#3699FF;box-shadow:0 0 0 3px rgba(54,153,255,.15);background:#fff;
}
.reg-group .erro-msg{color:#F64E60;font-size:12px;font-weight:700;margin-top:6px;}
.reg-pass{position:relative;}
.reg-pass .toggle-pass{
	position:absolute;right:12px;top:50%;transform:translateY(-50%);
	border:none;background:transparent;color:#7E8299;font-size:18px;cursor:pointer;padding:4px;
}
.reg-btn{
	width:100%;min-height:52px;border:none;border-radius:14px;margin-top:8px;
	background:linear-gradient(135deg,#e74c3c,#c0392b);color:#fff;
	font-size:16px;font-weight:800;cursor:pointer;
	box-shadow:0 8px 20px rgba(231,76,60,.28);
}
.reg-btn:active{transform:scale(.99);}
.reg-footer{
	text-align:center;margin-top:18px;font-size:14px;color:#7E8299;font-weight:600;
}
.reg-footer a{color:#3699FF;font-weight:800;text-decoration:none;}
.reg-hint{font-size:12px;color:#A1A5B7;font-weight:600;margin-top:4px;}
@media(max-width:575px){
	.reg-card{padding:22px 16px 20px;border-radius:16px;}
	.reg-card h1{font-size:22px;}
	.reg-group input{min-height:50px;font-size:16px;}
}
</style>

<div class="reg-page">
	<div class="reg-card">
		<h1>Criar conta</h1>
		<p class="sub">Cadastre-se para pedir no delivery</p>

		@if(session()->has('message_erro'))
		<div class="reg-alert erro">{{ session()->get('message_erro') }}</div>
		@endif
		@if(session()->has('message_sucesso'))
		<div class="reg-alert ok">{{ session()->get('message_sucesso') }}</div>
		@endif

		<form action="/autenticar/registro" method="post" id="form-registro" autocomplete="on">
			@csrf

			<div class="reg-group">
				<label for="nome">Nome</label>
				<input type="text" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Seu nome" autocomplete="given-name" required>
				@if($errors->has('nome'))
				<div class="erro-msg">{{ $errors->first('nome') }}</div>
				@endif
			</div>

			<div class="reg-group">
				<label for="sobre_nome">Sobrenome</label>
				<input type="text" id="sobre_nome" name="sobre_nome" value="{{ old('sobre_nome') }}" placeholder="Seu sobrenome" autocomplete="family-name" required>
				@if($errors->has('sobre_nome'))
				<div class="erro-msg">{{ $errors->first('sobre_nome') }}</div>
				@endif
			</div>

			<div class="reg-group">
				<label for="telefone">Celular</label>
				<input type="tel" id="telefone" name="celular" value="{{ old('celular') }}"
					placeholder="(00) 00000-0000" inputmode="numeric" autocomplete="tel-national" maxlength="15" required>
				<div class="reg-hint">DDD + numero com 9 digitos</div>
				@if($errors->has('celular'))
				<div class="erro-msg">{{ $errors->first('celular') }}</div>
				@endif
			</div>

			<div class="reg-group">
				<label for="email">E-mail</label>
				<input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="seu@email.com" autocomplete="email" required>
				@if($errors->has('email'))
				<div class="erro-msg">{{ $errors->first('email') }}</div>
				@endif
			</div>

			<div class="reg-group">
				<label for="password1">Senha</label>
				<div class="reg-pass">
					<input type="password" id="password1" name="senha" value="{{ old('senha') }}" placeholder="Minimo 4 caracteres" autocomplete="new-password" minlength="4" maxlength="10" required>
					<button type="button" class="toggle-pass" data-target="password1" aria-label="Mostrar senha">👁</button>
				</div>
				@if($errors->has('senha'))
				<div class="erro-msg">{{ $errors->first('senha') }}</div>
				@endif
			</div>

			<div class="reg-group">
				<label for="password2">Confirmar senha</label>
				<div class="reg-pass">
					<input type="password" id="password2" name="senha_confirma" value="{{ old('senha_confirma') }}" placeholder="Repita a senha" autocomplete="new-password" minlength="4" maxlength="10" required>
					<button type="button" class="toggle-pass" data-target="password2" aria-label="Mostrar senha">👁</button>
				</div>
				@if($errors->has('senha_confirma'))
				<div class="erro-msg">{{ $errors->first('senha_confirma') }}</div>
				@endif
			</div>

			<button type="submit" class="reg-btn">Registrar-se</button>
		</form>

		<p class="reg-footer">
			Ja tem conta? <a href="/autenticar">Entrar</a>
		</p>
	</div>
</div>

<script>
(function(){
	// Garante mascara correta do celular (sem reverse)
	function applyPhoneMask(){
		var $el = $('#telefone');
		if(!$el.length || typeof $el.mask !== 'function') return;
		try { $el.unmask(); } catch(e){}
		$el.mask('(00) 00000-0000');
	}
	if(window.jQuery){
		$(function(){ applyPhoneMask(); setTimeout(applyPhoneMask, 300); });
	}

	// Mostrar / ocultar senha
	document.querySelectorAll('.toggle-pass').forEach(function(btn){
		btn.addEventListener('click', function(){
			var id = btn.getAttribute('data-target');
			var input = document.getElementById(id);
			if(!input) return;
			input.type = input.type === 'password' ? 'text' : 'password';
		});
	});
})();
</script>
@endsection
