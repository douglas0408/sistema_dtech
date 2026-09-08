<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8" />
	<title>Login | DTech Informática</title>
	<meta name="description" content="DTech Informática - Sistema de Gestão">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
	<link href="/metronic/css/plugins.bundle.css" rel="stylesheet" type="text/css" />
	<link href="/metronic/css/style.bundle.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="shortcut icon" href="/imgs/logocliente.png" />

	<style>
		* {
			font-family: 'Inter', sans-serif;
		}
		body {
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
			min-height: 100vh;
			margin: 0;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.login-wrapper {
			width: 100%;
			max-width: 420px;
			padding: 20px;
		}
		.login-card {
			background: #ffffff;
			border-radius: 16px;
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
			padding: 40px 35px;
			text-align: center;
		}
		.logo-area {
			margin-bottom: 28px;
		}
		.logo-area img {
			max-height: 95px;
			width: auto;
			margin-bottom: 14px;
		}
		.logo-area h1 {
			font-size: 22px;
			font-weight: 700;
			color: #0f172a;
			margin: 0;
			letter-spacing: -0.5px;
		}
		.logo-area p {
			font-size: 13px;
			color: #64748b;
			margin-top: 4px;
		}
		.form-group {
			text-align: left;
			margin-bottom: 18px;
		}
		.form-group label {
			font-size: 13px;
			font-weight: 600;
			color: #334155;
			margin-bottom: 6px;
			display: block;
		}
		.form-control {
			height: 48px;
			border-radius: 10px;
			border: 1.5px solid #e2e8f0;
			padding: 0 16px;
			font-size: 14px;
			transition: all 0.2s;
			width: 100%;
		}
		.form-control:focus {
			border-color: #3b82f6;
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
			outline: none;
		}
		.btn-login {
			width: 100%;
			height: 48px;
			background: #2563eb;
			border: none;
			border-radius: 10px;
			color: white;
			font-size: 15px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s;
			margin-top: 8px;
		}
		.btn-login:hover {
			background: #1d4ed8;
			transform: translateY(-1px);
			box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);
		}
		.error-msg {
			color: #dc2626;
			font-size: 13px;
			margin-top: 10px;
			font-weight: 500;
		}
		.support-area {
			margin-top: 25px;
			font-size: 13px;
			color: #64748b;
		}
		.support-area a {
			color: #16a34a;
			font-weight: 500;
			text-decoration: none;
		}
		.support-area a:hover {
			color: #15803d;
		}
		.footer-text {
			margin-top: 18px;
			font-size: 12px;
			color: #94a3b8;
		}
	</style>
</head>

<body>
	<div class="login-wrapper">
		<div class="login-card">

			{{-- LOGO EM DESTAQUE --}}
			<div class="logo-area">
				<img src="/imgs/dtech.png" alt="DTech Informática">
				<h1>DTech Informática</h1>
				<p>Sistema de Gestão</p>
			</div>

			{{-- FORMULÁRIO --}}
			<form method="post" action="/login/request" novalidate id="kt_login_signin_form">
				@csrf

				<div class="form-group">
					<label>Usuário</label>
					<input 
						type="text" 
						name="login" 
						class="form-control" 
						placeholder="Digite seu usuário"
						autocomplete="off"
						required
					>
				</div>

				<div class="form-group">
					<label>Senha</label>
					<input 
						type="password" 
						name="senha" 
						class="form-control" 
						placeholder="Digite sua senha"
						autocomplete="off"
						required
					>
				</div>

				<div class="form-group" style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
					<input type="checkbox" name="lembrar" id="lembrar" value="1" style="width:16px;height:16px;">
					<label for="lembrar" style="margin:0;font-weight:600;font-size:13px;cursor:pointer;">Manter conectado</label>
				</div>

				@if(session()->has('mensagem_login'))
					<p class="error-msg">{{ session()->get('mensagem_login') }}</p>
				@endif

				<button type="submit" class="btn-login">
					Acessar
				</button>
			</form>

			{{-- SUPORTE --}}
			<div class="support-area">
				Desenvolvido por DTech Informática<br>
				<a target="_blank" href="http://wa.me/55{{ getenv('CEL_SUPORTE') }}">
					<i class="fa fa-whatsapp"></i>
					Suporte {{ getenv('CEL_SUPORTE') }}
				</a>
			</div>

			<div class="footer-text">
				© {{ date('Y') }} DTech Informática
			</div>
		</div>
	</div>
</body>
</html>