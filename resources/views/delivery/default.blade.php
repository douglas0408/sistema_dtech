<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<title>{{ $title }}</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta charset="UTF-8" />
	<meta name="keywords" content="" />

	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);
		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>

	<link rel="stylesheet" href="/cssboot/bootstrap.css">
	<link href="/css/delivery-mobile.css?v=2" rel="stylesheet">
	<link href="/cssboot/css_slider.css" type="text/css" rel="stylesheet" media="all">
	<link rel="stylesheet" href="/cssboot/style.css" type="text/css" media="all" />
	<link href="/cssboot/font-awesome.min.css" rel="stylesheet">

	@if(isset($carrinho) || isset($historico))
	<link href="/css/delivery.css" rel="stylesheet">
	<link href="/css/card.css" rel="stylesheet">
	@endif

	@if(isset($historico))
	<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
	@endif

	<link href="//fonts.googleapis.com/css?family=Lato:300,400,700,900&amp;subset=latin-ext" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Barlow+Semi+Condensed:400,500,600,700&amp;display=swap" rel="stylesheet">

	<style type="text/css">
		:root {
			--primary: #e74c3c;
			--dark: #1a1a2e;
			--gray: #6c757d;
			--green: #28a745;
		}
		body {
			font-family: 'Lato', sans-serif;
		}
		.cod {
			width: 40px;
			height: 40px;
			text-align: center;
			margin-left: -5px;
		}

		/* ===== TOPO ===== */
		.brand-top {
			background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
			padding: 20px 14px 16px;
			text-align: center;
		}
		.brand-top .brand-name {
			display: block;
			font-family: 'Barlow Semi Condensed', 'Lato', sans-serif;
			font-size: 24px;
			font-weight: 700;
			color: #fff;
			letter-spacing: 1px;
			text-transform: uppercase;
			line-height: 1.25;
			margin: 0;
			word-break: break-word;
		}
		.brand-top .brand-actions {
			margin-top: 12px;
		}
		.btn-login-modern {
			display: inline-block;
			background: var(--green);
			color: #fff !important;
			border-radius: 20px;
			padding: 8px 20px !important;
			font-weight: 700;
			font-size: 12px;
			text-transform: uppercase;
			text-decoration: none;
			letter-spacing: 0.4px;
		}
		.btn-login-modern:hover {
			background: #218838;
			color: #fff !important;
			text-decoration: none;
		}
		.btn-logoff-modern {
			display: inline-block;
			background: #dc3545;
			color: #fff !important;
			border-radius: 20px;
			padding: 8px 20px !important;
			font-weight: 700;
			font-size: 12px;
			text-transform: uppercase;
			text-decoration: none;
			letter-spacing: 0.4px;
		}
		.btn-logoff-modern:hover {
			background: #c82333;
			color: #fff !important;
			text-decoration: none;
		}
		@media (min-width: 768px) {
			.brand-top {
				padding: 24px 16px 18px;
			}
			.brand-top .brand-name {
				font-size: 34px;
				letter-spacing: 1.5px;
			}
		}

		/* ===== MENU ===== */
		.nav-modern {
			background: #fff;
			box-shadow: 0 2px 12px rgba(0,0,0,0.08);
			padding: 0;
			position: sticky;
			top: 0;
			z-index: 1000;
		}
		.nav-modern .menu {
			list-style: none;
			margin: 0;
			padding: 6px 8px;
			display: flex;
			flex-wrap: nowrap;
			align-items: center;
			justify-content: center;
			gap: 2px;
			overflow-x: auto;
			-webkit-overflow-scrolling: touch;
			scrollbar-width: none;
		}
		.nav-modern .menu::-webkit-scrollbar {
			display: none;
		}
		.nav-modern .menu li {
			flex: 0 0 auto;
		}
		.nav-modern .menu li a {
			display: block;
			padding: 10px 12px;
			color: var(--dark);
			font-weight: 600;
			font-size: 12px;
			text-transform: uppercase;
			letter-spacing: 0.3px;
			text-decoration: none;
			border-radius: 8px;
			white-space: nowrap;
			transition: all 0.2s;
		}
		.nav-modern .menu li a:hover {
			background: var(--primary);
			color: #fff;
		}
		@media (min-width: 768px) {
			.nav-modern .menu {
				flex-wrap: wrap;
				padding: 8px 12px;
				gap: 4px;
			}
			.nav-modern .menu li a {
				padding: 8px 14px;
				font-size: 13px;
			}
		}

		/* ===== RODAPÉ ===== */
		.footer-modern {
			background: var(--dark);
			color: #ccc;
			padding: 16px 0 12px;
			margin-top: 30px;
			text-align: center;
		}
		.footer-modern .logo-footer {
			display: block;
			color: #fff;
			font-size: 14px;
			font-weight: 700;
			text-decoration: none;
			margin-bottom: 8px;
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}
		.footer-modern .contato-linha {
			font-size: 12px;
			color: #aaa;
			margin-bottom: 10px;
			line-height: 1.5;
		}
		.footer-modern .contato-linha .fa {
			color: var(--primary);
			margin-right: 4px;
		}
		.footer-modern .social-footer {
			text-align: left;
			max-width: 280px;
			margin: 0 auto;
		}
		.footer-modern .social-footer a {
			display: inline-flex;
			width: 30px;
			height: 30px;
			align-items: center;
			justify-content: center;
			border-radius: 50%;
			background: rgba(255,255,255,0.1);
			color: #fff;
			margin-right: 6px;
			font-size: 13px;
			transition: 0.2s;
			text-decoration: none;
		}
		.footer-modern .social-footer a:hover {
			background: var(--primary);
		}
		.cpy-modern {
			background: #111;
			color: #777;
			text-align: center;
			padding: 8px;
			font-size: 11px;
		}
		.cpy-modern a {
			color: var(--primary);
		}
	</style>

	<!-- OneSignal -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
	<script>
		window.OneSignal = window.OneSignal || [];
		OneSignal.push(function() {
			OneSignal.init({
				appId: "<?php echo getenv('ONE_SIGNAL_APP_ID'); ?>",
				welcomeNotification: {
					title: <?php echo json_encode(getenv('Mensagem_Push_Obrigado_Titulo') ?: 'Obrigado!'); ?>,
					message: <?php echo json_encode(getenv('Mensagem_Push_Obrigado') ?: 'Voce recebera avisos sobre seu pedido e promocões.'); ?>,
					// disable: true  // descomente para nao mostrar nenhuma mensagem apos permitir
				},
				promptOptions: {
					actionMessage: <?php echo json_encode(getenv('Mensagem_Inicial_Permissao_Push') ?: 'Seja Bem Vindo ao nosso Webapp de delivery, para que receba avisos sobre seu pedido e demais notificações durante seu pedido, precisamos que confirme abaixo nesta notificação.'); ?>,
					acceptButtonText: "Permitir",
					cancelButtonText: "Agora não",
					slidedown: {
						prompts: [{
							type: "push",
							autoPrompt: true,
							text: {
								actionMessage: <?php echo json_encode(getenv('Mensagem_Inicial_Permissao_Push') ?: 'Seja Bem Vindo ao nosso Webapp de delivery, para que receba avisos sobre seu pedido e demais notificações durante seu pedido, precisamos que confirme abaixo nesta notificação.'); ?>,
								acceptButton: "Permitir",
								cancelButton: "Agora não"
							}
						}]
					}
				},
				notifyButton: {
					enable: false
				}
			});
		});
	</script>
	<script type="text/javascript">
		window.OneSignal = window.OneSignal || [];
		OneSignal.push(function() {
			let path = window.location.protocol + '//' + window.location.host
			let user = $('#user').val() ? $('#user').val() : 0;
			function saveOsToken(token){
				if(!token){ return; }
				var js = { user: user, token: token };
				console.log('OneSignal token', js);
				$.get(path + '/autenticar/saveTokenWeb', js)
					.done(function(res){ console.log('token salvo', res); })
					.fail(function(err){ console.log('erro token', err); });
			}
			if(OneSignal.getUserId){
				OneSignal.getUserId().then(function(userId){ saveOsToken(userId); });
			}
			try{
				if(OneSignal.User && OneSignal.User.PushSubscription){
					var subId = OneSignal.User.PushSubscription.id;
					if(subId){ saveOsToken(subId); }
					OneSignal.User.PushSubscription.addEventListener('change', function(evt){
						if(evt && evt.current && evt.current.id){ saveOsToken(evt.current.id); }
					});
				}
			}catch(e){ console.log(e); }
			if(OneSignal.on){
				OneSignal.on('subscriptionChange', function(isSubscribed){
					if(isSubscribed && OneSignal.getUserId){
						OneSignal.getUserId().then(function(userId){ saveOsToken(userId); });
					}
				});
			}
		});
	</script>
</head>

<body>

	{{-- TOPO --}}
	<div class="brand-top" id="home">
		@if(isset($config) && !empty($config->nome_exibicao_web))
		<h1 class="brand-name">{{ $config->nome_exibicao_web }}</h1>
		@else
		<h1 class="brand-name">Delivery</h1>
		@endif

		<div class="brand-actions">
			@if(session('cliente_log'))
			<input type="hidden" value="{{ session('cliente_log')['id'] }}" id="user">
			<a href="/autenticar/logoff" class="btn-logoff-modern">
				<span class="fa fa-sign-out"></span> Logoff
			</a>
			@else
			<a href="/autenticar" class="btn-login-modern">
				<span class="fa fa-sign-in"></span> Efetuar Login
			</a>
			@endif
		</div>
	</div>

	{{-- MENU --}}
	<div class="nav-modern">
		<ul class="menu" id="menuNav">
			<li><a href="/">Início</a></li>
			<li><a href="/cardapio">Cardápio</a></li>
			<li><a href="/carrinho">Carrinho</a></li>
			<li><a href="/carrinho/historico">Meus Pedidos</a></li>
			<li><a href="/carrinho/cupons">Cupons</a></li>
			<li><a href="/info">Minhas Informações</a></li>
		</ul>
	</div>

	<input type="hidden" id="log" value="{{ session('cliente_log') ? session('cliente_log')['id'] : 0 }}">

	@yield('content')

	{{-- RODAPÉ --}}
	<footer class="footer-modern">
		<div class="container">
			<a class="logo-footer" href="/">
				@if(isset($config) && !empty($config->nome_exibicao_web))
				{{ $config->nome_exibicao_web }}
				@endif
			</a>

			@if(isset($config))
			<div class="contato-linha">
				@if($config->endereco)
				<span class="fa fa-map-marker"></span> {{ $config->endereco }}
				@endif
				@if($config->telefone)
				&nbsp;·&nbsp;
				<span class="fa fa-phone"></span> +55 {{ $config->telefone }}
				@endif
			</div>
			@endif

			<div class="social-footer">
				@if(isset($config))
					@if($config->link_face)
					<a href="{{ $config->link_face }}" target="_blank"><span class="fa fa-facebook-f"></span></a>
					@endif
					@if($config->link_twiteer)
					<a href="{{ $config->link_twiteer }}" target="_blank"><span class="fa fa-twitter"></span></a>
					@endif
					@if($config->link_google)
					<a href="{{ $config->link_google }}" target="_blank"><span class="fa fa-google-plus"></span></a>
					@endif
					@if($config->link_instagram)
					<a href="{{ $config->link_instagram }}" target="_blank"><span class="fa fa-instagram"></span></a>
					@endif
				@endif
			</div>
		</div>
	</footer>

	<div class="cpy-modern">
		© {{ date('Y') }} DTech · Desenvolvido por
		<a href="https://dtechinformatica.com.br" target="_blank">DTech Informática</a>
	</div>

	<a href="#home" class="move-top text-center">
		<span class="fa fa-level-up" aria-hidden="true"></span>
	</a>

	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

	<?php $path = getenv('PATH_URL')."/"; ?>
	<script type="text/javascript">
		const path = "{{ $path }}";
	</script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

	@if(isset($historico))
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
	@else
	<script type="text/javascript" src="/js/jquery-3.2.1.min.js"></script>
	<script type="text/javascript" src="/js/jquery.mask.min.js"></script>
	<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
	<script type="text/javascript">
		$('#quantidade').mask('00', {reverse: true});
		$('#telefone').mask('00 00000-0000', {reverse: true});
		$(".qtd").mask('00', {reverse: true});
		$('#troco_para').mask('000000,00', {reverse: true});
		$('#cod1').mask('0', {reverse: true});
		$('#cod2').mask('0', {reverse: true});
		$('#cod3').mask('0', {reverse: true});
		$('#cod4').mask('0', {reverse: true});
		$('#cod5').mask('0', {reverse: true});
		$('#cod6').mask('0', {reverse: true});
		$('#cpf').mask('000.000.000-00', {reverse: true});
	</script>
	@endif

	@if(isset($acompanhamento))
	<script src="/jsd/acompanhamento.js" type="text/javascript"></script>
	@endif

	@if(isset($acompanhamentoPizza))
	<script src="/jsd/acompanhamentoPizza.js" type="text/javascript"></script>
	@endif

	@if(isset($carrinho))
	<script src="/jsd/carrinho.js" type="text/javascript"></script>
	@endif

	@if(isset($forma_pagamento))
	<script type="text/javascript" src="https://stc.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js"></script>
	<script src="/jsd/card.js" type="text/javascript"></script>
	<script src="/jsd/forma_pagamento.js" type="text/javascript"></script>
	<script type="text/javascript">
		new Card({
			form: document.querySelector('form'),
			container: '.card-wrapper',
			width: 300,
			placeholders: {
				number: '•••• •••• •••• ••••',
				name: 'Nome Completo',
				expiry: '••/••••',
				cvc: 'CVC'
			},
			debug: true,
			formSelectors: {
				numberInput: 'input#number',
				expiryInput: 'input#validade',
				cvcInput: 'input#cvc',
				nameInput: 'input#nome'
			},
		});
	</script>
	@endif

	<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

	@if(isset($cadastro_ative))
	<script src="/jsd/cadastro_ative.js" type="text/javascript"></script>
	@endif

	@if(isset($pizzaJs))
	<script src="/jsd/pizza.js" type="text/javascript"></script>
	@endif

	@if(isset($login_ative))
	<script src="/jsd/login_ative.js" type="text/javascript"></script>
	@endif

	@if(isset($pass))
	<script src="/jsd/pass.js" type="text/javascript"></script>
	@endif

	@if(isset($mapaJs))
	<script src="https://maps.googleapis.com/maps/api/js?key={{ getenv('API_KEY_MAPS') }}" async defer></script>
	@endif

	@if(isset($tokenJs))
	<script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-app.js"></script>
	@endif

</body>
</html>