@extends('ecommerce.default')
@section('content')
<section style="padding:28px 0 48px;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-5 col-md-7 col-12">
				<div class="ec-auth-card checkout__form">
					<h4 style="font-weight:900;margin-bottom:6px;">Entrar</h4>
					<p style="color:#64748b;font-size:14px;margin-bottom:18px;">Acesse sua conta da loja</p>

					@if(session('mensagem_erro'))
					<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
					@endif
					@if(session('mensagem_sucesso'))
					<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
					@endif

					<form method="post" action="{{ $rota }}/login">
						@csrf
						<div class="checkout__input">
							<label>E-mail</label>
							<input autocomplete="username" name="email" type="email" required value="{{ old('email') }}">
						</div>
						<div class="checkout__input">
							<label>Senha</label>
							<input name="senha" type="password" required autocomplete="current-password">
						</div>
						<button type="submit" class="site-btn" style="width:100%;">Entrar</button>
						<div style="margin-top:14px;display:flex;flex-direction:column;gap:8px;text-align:center;">
							<a href="{{$rota}}/esquecisenha">Esqueci minha senha</a>
							<a href="{{$rota}}/cadastro" style="font-weight:800;">Criar conta</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
