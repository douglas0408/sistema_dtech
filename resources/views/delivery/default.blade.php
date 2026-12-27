<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<title>{{ $title ?? "Delivery" }}</title>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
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
	<link href="/css/delivery-mobile.css?v=18" rel="stylesheet">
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
			/* app shell base */
		}
		body.app-shell-placeholder {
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
			justify-content: center !important;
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



	<!-- OneSignal: um unico pedido de permissao -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
	<style>
		#dtech-push-banner{
			display:none;position:fixed;left:12px;right:12px;top:14px;top:calc(14px + env(safe-area-inset-top, 0px));z-index:99999;
			background:#1B1B2F;color:#fff;border-radius:14px;padding:14px 16px;
			box-shadow:0 10px 30px rgba(0,0,0,.28);font-family:system-ui,-apple-system,sans-serif;
		}
		#dtech-push-banner strong{display:block;font-size:15px;margin-bottom:6px}
		#dtech-push-banner p{margin:0 0 10px;font-size:13px;line-height:1.35;opacity:.95}
		#dtech-push-banner .row{display:flex;gap:8px;flex-wrap:wrap}
		#dtech-push-banner button{
			border:0;border-radius:10px;padding:10px 14px;font-weight:700;font-size:13px;cursor:pointer
		}
		#dtech-push-banner .ok{background:#2ECC71;color:#0b2e18}
		#dtech-push-banner .no{background:#3A3A55;color:#fff}
		#dtech-push-banner .hint{font-size:12px;opacity:.85;margin-top:8px}
	</style>
	<div id="dtech-push-banner" role="dialog" aria-live="polite">
		<strong>Ative as notificações</strong>
		<p id="dtech-push-banner-text">Assim você recebe avisos quando o pedido for aprovado e atualizado.</p>
		<div class="row">
			<button type="button" class="ok" id="dtech-push-permitir">Permitir notificações</button>
			<button type="button" class="no" id="dtech-push-depois">Agora não</button>
		</div>
		<p class="hint" id="dtech-push-hint" style="display:none"></p>
	</div>
	<script>
		window.OneSignal = window.OneSignal || [];
		(function(){
			var PUSH_MSG = <?php echo json_encode(getenv('Mensagem_Inicial_Permissao_Push') ?: 'Seja Bem Vindo ao nosso Webapp de delivery, para que receba avisos sobre seu pedido e demais notificações durante seu pedido, precisamos que confirme abaixo nesta notificação. Após isso, escolha os produtos desejados, finalize seu pedido que teremos o prazer em atender você!'); ?>;
			var path = window.location.protocol + '//' + window.location.host;
			var LS_DISMISS = 'dtech_push_dismiss_until';
			var LS_TOKEN = 'dtech_os_token';
			var LS_TOKEN_USER = 'dtech_os_token_user';
			var promptLock = false;
			var osReady = false;
			var lastSavedKey = '';

			function isMobile(){
				try { return /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent||''); } catch(e){ return false; }
			}
			function isIOS(){
				try {
					return /iPhone|iPad|iPod/i.test(navigator.userAgent||'') ||
						(navigator.platform==='MacIntel' && navigator.maxTouchPoints>1);
				} catch(e){ return false; }
			}
			function notificationPermission(){
				try {
					if(typeof Notification === 'undefined') return 'unsupported';
					return Notification.permission;
				} catch(e){ return 'unsupported'; }
			}
			function clienteId(){
				var el = document.getElementById('user');
				if(el && el.value) return parseInt(el.value, 10) || 0;
				try {
					if(window.jQuery && jQuery('#user').length) return parseInt(jQuery('#user').val(), 10) || 0;
				} catch(e){}
				return 0;
			}
			function readStoredToken(){
				try { return localStorage.getItem(LS_TOKEN) || ''; } catch(e){ return ''; }
			}
			function storeTokenLocal(token, uid){
				try {
					if(token) localStorage.setItem(LS_TOKEN, String(token));
					if(uid > 0) localStorage.setItem(LS_TOKEN_USER, String(uid));
				} catch(e){}
			}
			function dismissedRecently(){
				try {
					var until = parseInt(localStorage.getItem(LS_DISMISS) || '0', 10);
					return until && Date.now() < until;
				} catch(e){ return false; }
			}
			function dismissBanner(hours){
				try {
					if(hours > 0) localStorage.setItem(LS_DISMISS, String(Date.now() + hours*3600*1000));
					else localStorage.removeItem(LS_DISMISS);
				} catch(e){}
				hideBanner();
			}
			function hideBanner(){
				var b = document.getElementById('dtech-push-banner');
				if(b) b.style.display = 'none';
			}
			function showBanner(mode){
				var b = document.getElementById('dtech-push-banner');
				var t = document.getElementById('dtech-push-banner-text');
				var h = document.getElementById('dtech-push-hint');
				var btn = document.getElementById('dtech-push-permitir');
				if(!b) return;
				if(mode === 'blocked'){
					t.textContent = 'As notificações deste site estão bloqueadas no navegador/celular.';
					h.style.display = 'block';
					if(isIOS()){
						h.textContent = 'iPhone/iPad: Ajustes → Safari → Sites → Notificações. Depois abra de novo e toque em Permitir.';
					} else if(isMobile()){
						h.textContent = 'Android: cadeado ou ⋮ ao lado do endereço → Notificações → Permitir. Depois atualize a página.';
					} else {
						h.textContent = 'Cadeado ao lado do endereço → Notificações → Permitir. Depois atualize a página.';
					}
					btn.textContent = 'Já ativei — tentar de novo';
				} else if(mode === 'unsupported'){
					t.textContent = 'Este navegador não suporta notificações push.';
					h.style.display = 'block';
					h.textContent = isIOS() ? 'No iPhone, use o Safari atualizado.' : 'Tente Chrome ou Safari.';
					btn.textContent = 'Entendi';
				} else {
					t.textContent = PUSH_MSG;
					h.style.display = isMobile() ? 'block' : 'none';
					if(isMobile()) h.textContent = 'Toque em Permitir uma vez para receber avisos do pedido.';
					btn.textContent = 'Permitir notificações';
				}
				b.style.display = 'block';
			}

			function saveOsToken(token, force){
				if(!token || String(token).length < 8) return;
				token = String(token);
				var uid = clienteId();
				storeTokenLocal(token, uid);
				var key = token + '|' + uid;
				if(!force && key === lastSavedKey){
					try {
						var lastAt = parseInt(sessionStorage.getItem('dtech_os_last_save')||'0',10);
						if(Date.now() - lastAt < 30000) return;
					} catch(e){}
				}
				lastSavedKey = key;
				try { sessionStorage.setItem('dtech_os_last_save', String(Date.now())); } catch(e){}
				var js = { user: uid, token: token, rotate: 1 };
				console.log('OneSignal token persist', js);
				if(window.jQuery){
					jQuery.get(path + '/autenticar/saveTokenWeb', js)
						.done(function(res){ console.log('token salvo', res); })
						.fail(function(err){ console.log('erro token', err); });
				} else {
					fetch(path + '/autenticar/saveTokenWeb?user='+encodeURIComponent(js.user)+'&token='+encodeURIComponent(js.token)+'&rotate=1', {credentials:'same-origin'})
						.then(function(r){ return r.json(); })
						.then(function(res){ console.log('token salvo', res); })
						.catch(function(err){ console.log('erro token', err); });
				}
			}

			function rebindStoredToken(){
				var t = readStoredToken();
				if(t && clienteId() > 0) saveOsToken(t, true);
			}

			function collectAndSaveToken(){
				if(!osReady) return;
				OneSignal.push(function(){
					try {
						if(OneSignal.getUserId){
							OneSignal.getUserId().then(function(userId){ if(userId) saveOsToken(userId); });
						}
					} catch(e){}
					try {
						if(OneSignal.User && OneSignal.User.PushSubscription && OneSignal.User.PushSubscription.id){
							saveOsToken(OneSignal.User.PushSubscription.id);
						}
					} catch(e){}
				});
			}

			/** UM unico pedido de permissao nativa (sem duplicar). */
			function requestPermissionOnce(){
				if(promptLock) return Promise.resolve(notificationPermission());
				var p = notificationPermission();
				if(p === 'granted') return Promise.resolve('granted');
				if(p === 'denied') return Promise.resolve('blocked');
				if(p === 'unsupported') return Promise.resolve('unsupported');

				promptLock = true;
				return new Promise(function(resolve){
					var finished = false;
					function done(state){
						if(finished) return;
						finished = true;
						promptLock = false;
						resolve(state);
					}
					OneSignal.push(function(){
						try {
							if(OneSignal.Notifications && OneSignal.Notifications.requestPermission){
								OneSignal.Notifications.requestPermission().then(function(result){
									var ok = (result === true || result === 'granted');
									done(ok ? 'granted' : (notificationPermission() === 'denied' ? 'blocked' : 'default'));
								}).catch(function(){
									done(notificationPermission() === 'denied' ? 'blocked' : 'default');
								});
								return;
							}
						} catch(e){}
						try {
							if(OneSignal.registerForPushNotifications){
								OneSignal.registerForPushNotifications();
								setTimeout(function(){
									var np = notificationPermission();
									done(np === 'granted' ? 'granted' : (np === 'denied' ? 'blocked' : 'default'));
								}, 2000);
								return;
							}
						} catch(e){}
						try {
							if(typeof Notification !== 'undefined' && Notification.requestPermission){
								var ret = Notification.requestPermission(function(result){
									done(result === 'granted' ? 'granted' : (result === 'denied' ? 'blocked' : 'default'));
								});
								if(ret && typeof ret.then === 'function'){
									ret.then(function(result){
										done(result === 'granted' ? 'granted' : (result === 'denied' ? 'blocked' : 'default'));
									}).catch(function(){ done('default'); });
								}
								return;
							}
						} catch(e){}
						done('default');
					});
				});
			}

			function onUserAccept(){
				var p = notificationPermission();
				if(p === 'blocked'){ showBanner('blocked'); return; }
				if(p === 'unsupported'){ showBanner('unsupported'); return; }
				if(p === 'granted'){
					collectAndSaveToken();
					rebindStoredToken();
					hideBanner();
					dismissBanner(0);
					return;
				}
				requestPermissionOnce().then(function(state){
					if(state === 'granted'){
						setTimeout(function(){ collectAndSaveToken(); rebindStoredToken(); }, 800);
						hideBanner();
						dismissBanner(0);
					} else if(state === 'blocked'){
						showBanner('blocked');
					} else {
						showBanner('ask');
					}
				});
			}

			OneSignal.push(function(){
				OneSignal.init({
					appId: "<?php echo getenv('ONE_SIGNAL_APP_ID'); ?>",
					welcomeNotification: { disable: true },
					autoResubscribe: true,
					promptOptions: {
						slidedown: {
							prompts: [{ type: "push", autoPrompt: false }]
						}
					},
					notifyButton: { enable: false }
				}).then(function(){
					osReady = true;
					try {
						if(OneSignal.on){
							OneSignal.on('subscriptionChange', function(isSubscribed){
								if(isSubscribed){
									collectAndSaveToken();
									hideBanner();
									dismissBanner(0);
								}
							});
						}
					} catch(e){}
					try {
						if(OneSignal.User && OneSignal.User.PushSubscription && OneSignal.User.PushSubscription.addEventListener){
							OneSignal.User.PushSubscription.addEventListener('change', function(evt){
								if(evt && evt.current && evt.current.id){
									saveOsToken(evt.current.id);
									hideBanner();
								}
							});
						}
					} catch(e){}

					var p = notificationPermission();
					if(p === 'granted'){
						collectAndSaveToken();
						rebindStoredToken();
						return;
					}
					if(p === 'blocked'){
						if(!dismissedRecently()) showBanner('blocked');
						return;
					}
					if(p === 'unsupported') return;
					// Apenas nosso banner — SEM prompt nativo automatico
					if(!dismissedRecently()){
						setTimeout(function(){ showBanner('ask'); }, 1200);
					}
				}).catch(function(err){
					console.log('OneSignal init', err);
				});
			});

			document.addEventListener('DOMContentLoaded', function(){
				var btnOk = document.getElementById('dtech-push-permitir');
				var btnNo = document.getElementById('dtech-push-depois');
				if(btnOk){
					btnOk.addEventListener('click', function(){
						if((btnOk.textContent||'').indexOf('Entendi') === 0){
							hideBanner();
							return;
						}
						if(notificationPermission() === 'blocked'){
							collectAndSaveToken();
							setTimeout(function(){ window.location.reload(); }, 300);
							return;
						}
						onUserAccept();
					});
				}
				if(btnNo){
					btnNo.addEventListener('click', function(){ dismissBanner(12); });
				}
				setTimeout(function(){ rebindStoredToken(); }, 2500);
			});

			document.addEventListener('visibilitychange', function(){
				if(document.visibilityState === 'visible' && notificationPermission() === 'granted'){
					collectAndSaveToken();
					rebindStoredToken();
				}
			});

			setInterval(function(){
				try {
					if(notificationPermission() === 'granted'){
						collectAndSaveToken();
						if(clienteId() > 0) rebindStoredToken();
					}
				} catch(e){}
			}, 60000);
		})();
	</script>

</head>

<body class="wa-app">

	{{-- TOPO: apenas nome do negócio --}}
	<div class="brand-top" id="home">
		@if(isset($config) && !empty($config->nome_exibicao_web))
		<h1 class="brand-name">{{ $config->nome_exibicao_web }}</h1>
		@else
		<h1 class="brand-name">Delivery</h1>
		@endif
	</div>

	{{-- MENU --}}
	<div class="nav-modern wa-nav-main">
		<ul class="menu" id="menuNav">
			<li><a href="/">Início</a></li>
			<li><a href="/cardapio">Cardápio</a></li>
			@if(session('cliente_log'))
			<input type="hidden" value="{{ session('cliente_log')['id'] }}" id="user">
			<li><a href="/info">Meus Dados</a></li>
			<li><a href="/autenticar/logoff" class="menu-sair"><span class="fa fa-sign-out"></span> Sair</a></li>
			@else
			<li><a href="/autenticar" class="menu-login"><span class="fa fa-sign-in"></span> Efetuar Login</a></li>
			@endif
		</ul>
	</div>

	<input type="hidden" id="log" value="{{ session('cliente_log') ? session('cliente_log')['id'] : 0 }}">

	@php
		$waCartCount = 0;
		$waCartTotal = 0;
		try {
			$cli = session('cliente_log');
			if($cli && !empty($cli['id'])){
				$waPedidoAberto = \App\Models\PedidoDelivery::with([
					'itens.produto',
					'itens.itensAdicionais.adicional',
					'itens.sabores.produto.produto',
					'itens.tamanho',
				])
					->where('estado', 'nv')
					->where('valor_total', 0)
					->where('cliente_id', $cli['id'])
					->orderBy('id', 'desc')
					->first();
				if($waPedidoAberto && $waPedidoAberto->itens){
					foreach($waPedidoAberto->itens as $waIt){
						$q = (float) ($waIt->quantidade ?? 1);
						if($q <= 0) $q = 1;
						$waCartCount += $q;
						$unit = 0;
						try {
							if(method_exists($waIt, 'valorProduto')){
								$unit = (float) $waIt->valorProduto();
							}
						} catch (\Throwable $eVp) { $unit = 0; }
						if($unit <= 0){
							$unit = (float) ($waIt->valor ?? 0);
							if($unit <= 0){
								$unit = (float) (optional($waIt->produto)->valor ?? 0);
							}
							try {
								if(isset($waIt->itensAdicionais) && $waIt->itensAdicionais){
									foreach($waIt->itensAdicionais as $waAd){
										$unit += (float) (optional($waAd->adicional)->valor ?? 0);
									}
								}
							} catch (\Throwable $e3) {}
						}
						$waCartTotal += $unit * $q;
					}
				}
			}
		} catch (\Throwable $e) {
			$waCartCount = 0;
			$waCartTotal = 0;
		}
		$waOnCartPage = request()->is('carrinho') || request()->is('carrinho/*');
	@endphp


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

	
	{{-- Carrinho flutuante: só logado, canto superior direito --}}
	@if(empty($waOnCartPage) && session('cliente_log'))
	<a href="/carrinho" id="wa-float-cart" class="wa-float-cart {{ ($waCartCount ?? 0) > 0 ? 'has-items' : '' }}"
		aria-label="Carrinho de compras"
		data-count="{{ (int)($waCartCount ?? 0) }}">
		<span class="wa-float-icon"><i class="fa fa-shopping-bag"></i></span>
		<span class="wa-float-badge" id="wa-float-badge">{{ (int)($waCartCount ?? 0) }}</span>
		<span class="wa-float-label">
			<span class="wa-float-label-txt">Carrinho</span>
			<span class="wa-float-label-val" id="wa-float-total">R$ {{ number_format($waCartTotal ?? 0, 2, ',', '.') }}</span>
		</span>
	</a>
	@endif
	<script>
	(function(){
		var totalEl = document.getElementById('wa-float-total');
		if(!totalEl) return;
		fetch('/carrinho/resumo', {credentials:'same-origin', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}})
		.then(function(r){ return r.ok ? r.json() : null; })
		.then(function(d){
			if(!d) return;
			if(d.total_fmt) totalEl.textContent = d.total_fmt;
			else if(typeof d.total !== 'undefined'){
				totalEl.textContent = 'R$ ' + Number(d.total).toFixed(2).replace('.', ',');
			}
			var badge = document.getElementById('wa-float-badge');
			var fab = document.getElementById('wa-float-cart');
			if(badge && typeof d.count !== 'undefined') badge.textContent = String(parseInt(d.count,10)||0);
			if(fab && typeof d.count !== 'undefined'){
				fab.setAttribute('data-count', String(parseInt(d.count,10)||0));
				if(Number(d.count) > 0) fab.classList.add('has-items');
			}
		}).catch(function(){});
	})();
	</script>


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


	<script>
	(function(){
		function el(){ return document.getElementById('wa-float-cart'); }
		function badge(){ return document.getElementById('wa-float-badge'); }

		/** Animacao ao "adicionar" / atualizar contagem */
		window.waCartBump = function(opts){
			opts = opts || {};
			var fab = el();
			if(!fab) return;
			var count = opts.count;
			var total = opts.total;
			if(typeof count === 'number'){
				fab.setAttribute('data-count', String(count));
				var b = badge();
				if(b){
					b.textContent = String(count);
					b.classList.remove('wa-pop');
					void b.offsetWidth;
					b.classList.add('wa-pop');
				}
				if(count > 0) fab.classList.add('has-items');
				else fab.classList.remove('has-items');
			}
			if(typeof total === 'number'){
				var t = document.getElementById('wa-float-total');
				if(t){
					t.textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
				}
			}
			fab.classList.remove('wa-bump');
			void fab.offsetWidth;
			fab.classList.add('wa-bump');
			setTimeout(function(){ fab.classList.remove('wa-bump'); }, 600);
		};

		window.waCartShake = function(){
			var fab = el();
			if(!fab) return;
			fab.classList.remove('wa-shake');
			void fab.offsetWidth;
			fab.classList.add('wa-shake');
			setTimeout(function(){ fab.classList.remove('wa-shake'); }, 450);
		};

		// Pop no badge na carga se ja tem itens
		document.addEventListener('DOMContentLoaded', function(){
			var fab = el();
			var b = badge();
			if(fab && fab.classList.contains('has-items') && b){
				setTimeout(function(){
					b.classList.add('wa-pop');
				}, 500);
			}
		});
	})();
	</script>


	<!-- cart-add replaced -->



<div id="wa-add-modal" class="wa-add-modal" aria-hidden="true">
	<div class="wa-add-backdrop"></div>
	<div class="wa-add-sheet" role="dialog" aria-modal="true">
		<div class="wa-add-head">
			<div>
				<strong id="wa-add-titulo">Escolha os adicionais</strong>
				<div class="wa-add-produto" id="wa-add-nome">Produto</div>
				<div class="wa-add-ingredientes" id="wa-add-ingredientes"></div>
				<div class="wa-add-base" id="wa-add-base">R$ 0,00</div>
			</div>
			<button type="button" class="wa-add-close" id="wa-add-close" aria-label="Fechar">&times;</button>
		</div>
		<div class="wa-add-body" id="wa-add-body"></div>
		<div class="wa-add-body" id="wa-add-retirar" style="display:none"></div>
		<div class="wa-add-foot">
			<div class="wa-add-total">Total <strong id="wa-add-total">R$ 0,00</strong></div>
			<button type="button" class="wa-add-confirm" id="wa-add-confirm">Adicionar ao carrinho</button>
		</div>
	</div>
</div>

	<!-- modal js replaced -->


	<!-- modal qty js -->


	<script>
	(function(){
		var state = { produtoId: null, base: 0, img: null, imgEl: null, selecionados: {}, catalog: [], ingredientes: '', retirar: [], passo: 1, addsEscolhidos: [] };

		function csrf(){
			var m = document.querySelector('meta[name="csrf-token"]');
			return m ? m.getAttribute('content') : '';
		}
		function formatBRL(n){
			n = Number(n)||0;
			return 'R$ ' + n.toFixed(2).replace('.', ',');
		}

		function b64utf8(b64){
			if(!b64) return '';
			try {
				var bin = atob(b64);
				if(typeof TextDecoder !== 'undefined'){
					var bytes = new Uint8Array(bin.length);
					for(var i=0;i<bin.length;i++) bytes[i] = bin.charCodeAt(i);
					return new TextDecoder('utf-8').decode(bytes);
				}
				return decodeURIComponent(escape(bin));
			} catch(e){
				try { return atob(b64); } catch(e2){ return ''; }
			}
		}

		function parseAdds(card){
			var b64 = card.getAttribute('data-adicionais-b64') || '';
			if(b64){
				try {
					var arr = JSON.parse(b64utf8(b64));
					if(Array.isArray(arr)) return arr;
				} catch(e) {}
			}
			return [];
		}
		function flyToCart(imgEl, imgUrl){
			var fab = document.getElementById('wa-float-cart');
			if(!fab) return;
			var rect = (imgEl && imgEl.getBoundingClientRect) ? imgEl.getBoundingClientRect() : null;
			var fabRect = fab.getBoundingClientRect();
			var clone = document.createElement('img');
			clone.className = 'wa-fly-clone';
			clone.src = imgUrl || (imgEl && imgEl.src) || '';
			var startX = rect ? rect.left + rect.width/2 - 28 : 40;
			var startY = rect ? rect.top + rect.height/2 - 28 : 40;
			var endX = fabRect.left + fabRect.width/2 - 28;
			var endY = fabRect.top + fabRect.height/2 - 28;
			clone.style.left = startX + 'px';
			clone.style.top = startY + 'px';
			document.body.appendChild(clone);
			requestAnimationFrame(function(){
				clone.style.transform = 'translate('+(endX-startX)+'px,'+(endY-startY)+'px) scale(0.25)';
				clone.style.opacity = '0.15';
			});
			setTimeout(function(){ if(clone.parentNode) clone.parentNode.removeChild(clone); }, 720);
		}
		function bumpAfterAdd(valorUnit){
			var fab = document.getElementById('wa-float-cart');
			var badge = document.getElementById('wa-float-badge');
			var totalEl = document.getElementById('wa-float-total');
			var count = parseInt(fab && fab.getAttribute('data-count') || '0', 10) || 0;
			count += 1;
			if(fab){ fab.setAttribute('data-count', String(count)); fab.classList.add('has-items'); }
			if(badge){ badge.textContent = String(count); badge.classList.remove('wa-pop'); void badge.offsetWidth; badge.classList.add('wa-pop'); }
			if(totalEl){
				var cur = (totalEl.textContent || '').replace(/[^\d,]/g,'').replace(',', '.');
				totalEl.textContent = formatBRL((parseFloat(cur)||0) + (parseFloat(valorUnit)||0));
			}
			if(window.waCartBump) window.waCartBump({ count: count });
		}
		function postAdd(produtoId, adicionais, valorTotalUi, imgUrl, imgEl, onDone, observacao){
			var body = new FormData();
			body.append('produto_id', produtoId);
			body.append('quantidade', 1);
			body.append('observacao', observacao || '');
			body.append('_token', csrf());
			(adicionais || []).forEach(function(a, i){
				body.append('adicionais['+i+'][id]', a.id);
				body.append('adicionais['+i+'][quantidade]', a.quantidade || 1);
			});
			fetch('/carrinho/add', {
				method: 'POST', credentials: 'same-origin',
				headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json, text/plain, */*' },
				body: body
			}).then(function(r){ return r.text(); }).then(function(txt){
				var data = null;
				try { data = JSON.parse(txt); } catch(e) {}
				if(data === '401' || data === 401){ window.location.href = '/autenticar'; return; }
				if(data === false || data === 'false'){
					if(confirm('Você está com um pedido pendente, deseja fazer um outro pedido?')){
						body.append('novo_pedido', '1');
						return fetch('/carrinho/add', {
							method: 'POST', credentials: 'same-origin',
							headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
							body: body
						}).then(function(){ flyToCart(imgEl, imgUrl); bumpAfterAdd(valorTotalUi); if(onDone) onDone(true); });
					}
					if(onDone) onDone(false);
					return;
				}
				flyToCart(imgEl, imgUrl);
				bumpAfterAdd(valorTotalUi);
				if(onDone) onDone(true);
			}).catch(function(){
				alert('Não foi possível adicionar. Tente novamente.');
				if(onDone) onDone(false);
			});
		}
		function qtyOf(id){
			return (state.selecionados[id] && state.selecionados[id].quantidade) ? state.selecionados[id].quantidade : 0;
		}
		function setQty(a, q, row){
			var min = Math.max(0, parseInt(a.min, 10) || 0);
			var max = parseInt(a.max, 10);
			if(!max || max < 1) max = 10;
			if(max < min) max = min;
			q = parseInt(q, 10) || 0;
			if(q < 0) q = 0;
			if(q > max) q = max;
			// se tem minimo obrigatorio e usuario passou de 0, nao deixa abaixo do min (exceto 0 = nao escolheu)
			if(q > 0 && q < min) q = min;

			var span = row.querySelector('.wa-qty-val');
			var btnM = row.querySelector('.wa-qty-minus');
			var btnP = row.querySelector('.wa-qty-plus');
			if(span) span.textContent = String(q);
			if(btnM) btnM.disabled = (q <= 0);
			if(btnP) btnP.disabled = (q >= max);

			if(q > 0){
				state.selecionados[a.id] = { id: a.id, valor: Number(a.valor)||0, quantidade: q, nome: a.nome };
				row.classList.add('is-on');
			} else {
				delete state.selecionados[a.id];
				row.classList.remove('is-on');
			}
			updateTotal();
		}
		function renderAdds(adds){
			var body = document.getElementById('wa-add-body');
			body.innerHTML = '';
			state.selecionados = {};
			state.catalog = adds || [];
			if(!adds || !adds.length){
				body.innerHTML = '<div class="wa-add-empty">Nenhum adicional disponível para este item.</div>';
				updateTotal();
				return;
			}
			var byCat = {};
			adds.forEach(function(a){
				var cat = a.categoria || 'Adicionais';
				if(!byCat[cat]) byCat[cat] = [];
				byCat[cat].push(a);
			});
			Object.keys(byCat).forEach(function(cat){
				var h = document.createElement('div');
				h.className = 'wa-add-cat';
				h.textContent = cat;
				body.appendChild(h);
				byCat[cat].forEach(function(a){
					var min = Math.max(0, parseInt(a.min, 10) || 0);
					var max = parseInt(a.max, 10);
					if(!max || max < 1) max = 10;
					if(max < min) max = min;
					a.min = min; a.max = max;

					var row = document.createElement('div');
					row.className = 'wa-add-opt';
					row.setAttribute('data-id', a.id);
					row.innerHTML =
						'<span class="nm"></span>'+
						'<span class="vl"></span>'+
						'<div class="wa-qty">'+
						  '<button type="button" class="wa-qty-minus" aria-label="Diminuir">−</button>'+
						  '<span class="wa-qty-val">0</span>'+
						  '<button type="button" class="wa-qty-plus" aria-label="Aumentar">+</button>'+
						'</div>'+
						'<div class="lim"></div>';
					row.querySelector('.nm').textContent = a.nome || ('Item #'+a.id);
					row.querySelector('.vl').textContent = (Number(a.valor)||0) > 0 ? ('+ '+formatBRL(a.valor)+'/un') : 'Grátis';
					row.querySelector('.lim').textContent = ''; row.querySelector('.lim').style.display = 'none';

					row.querySelector('.wa-qty-minus').addEventListener('click', function(ev){
						ev.preventDefault();
						var cur = qtyOf(a.id);
						var next = cur - 1;
						if(cur > 0 && min > 0 && next < min) next = 0; // zera se cair abaixo do minimo
						setQty(a, next, row);
					});
					row.querySelector('.wa-qty-plus').addEventListener('click', function(ev){
						ev.preventDefault();
						var cur = qtyOf(a.id);
						var next = cur + 1;
						if(cur === 0 && min > 0) next = min; // primeiro clique respeita minimo
						setQty(a, next, row);
					});

					body.appendChild(row);
					// pre-seleciona se minimo obrigatorio > 0
					if(min > 0){
						setQty(a, min, row);
					} else {
						setQty(a, 0, row);
					}
				});
			});
			updateTotal();
		}
		function openModal(card){
			var modal = document.getElementById('wa-add-modal');
			if(!modal) return;
			state.produtoId = card.getAttribute('data-produto-id');
			state.base = parseFloat(card.getAttribute('data-valor') || '0') || 0;
			state.img = card.getAttribute('data-img');
			state.imgEl = card.querySelector('.wa-fly-src');
			state.selecionados = {};
			state.passo = 1;
			state.ingredientes = card.getAttribute('data-ingredientes') || '';
			state.retirar = [];
			try {
				var rb = card.getAttribute('data-retirar-b64') || '';
				if(rb) state.retirar = JSON.parse(b64utf8(rb)) || [];
			} catch(e){ state.retirar = []; }
			var titulo = document.getElementById('wa-add-titulo');
			if(titulo) titulo.textContent = 'Escolha os adicionais';
			document.getElementById('wa-add-nome').textContent = card.getAttribute('data-nome') || 'Produto';
			var ingEl = document.getElementById('wa-add-ingredientes');
			if(ingEl){
				ingEl.textContent = state.ingredientes || '';
				ingEl.style.display = state.ingredientes ? 'block' : 'none';
			}
			var retBox = document.getElementById('wa-add-retirar');
			if(retBox){ retBox.style.display = 'none'; retBox.innerHTML = ''; }
			var addBody = document.getElementById('wa-add-body');
			if(addBody) addBody.style.display = '';
			var conf = document.getElementById('wa-add-confirm');
			if(conf) conf.textContent = (state.retirar && state.retirar.length) ? 'Continuar' : 'Adicionar ao carrinho';
			document.getElementById('wa-add-base').textContent = formatBRL(state.base);
			document.getElementById('wa-add-body').innerHTML = '<div class="wa-add-loading">Carregando adicionais...</div>';
			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';

			var adds = parseAdds(card);
			if(adds.length){
				renderAdds(adds);
				return;
			}
			if(state.retirar && state.retirar.length){
				showRetirarStep();
				return;
			}
			fetch('/cardapio/produto-adicionais/' + state.produtoId, {
				credentials: 'same-origin',
				headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
			}).then(function(r){ return r.json(); }).then(function(arr){
				if(arr && !Array.isArray(arr) && arr.adicionais){
					if(arr.ingredientes){
						state.ingredientes = arr.ingredientes;
						var ingEl2 = document.getElementById('wa-add-ingredientes');
						if(ingEl2){ ingEl2.textContent = state.ingredientes; ingEl2.style.display = 'block'; }
					}
					if(Array.isArray(arr.itens_remover) && arr.itens_remover.length){
						state.retirar = arr.itens_remover;
						var conf2 = document.getElementById('wa-add-confirm');
						if(conf2) conf2.textContent = 'Continuar';
					}
					arr = arr.adicionais;
				}
				if(!Array.isArray(arr)) arr = [];
				if((!arr || !arr.length) && state.retirar && state.retirar.length){
					showRetirarStep();
					return;
				}
				renderAdds(arr);
			}).catch(function(){
				if(state.retirar && state.retirar.length) showRetirarStep();
				else renderAdds([]);
			});
		}

		function showRetirarStep(){
			state.passo = 2;
			var titulo2 = document.getElementById('wa-add-titulo');
			if(titulo2) titulo2.textContent = 'Deseja retirar algo?';
			var addBody2 = document.getElementById('wa-add-body');
			if(addBody2) addBody2.style.display = 'none';
			var retBox2 = document.getElementById('wa-add-retirar');
			var conf = document.getElementById('wa-add-confirm');
			if(conf) conf.textContent = 'Adicionar ao carrinho';
			if(retBox2){
				var html = '<div class="wa-ret-hint">Marque o que não deve ir no item.</div>';
				(state.retirar || []).forEach(function(nome){
					html += '<label class="wa-ret-item"><input type="checkbox" class="wa-ret-check" value="'+String(nome).replace(/"/g,'&quot;')+'"> <span>'+nome+'</span></label>';
				});
				retBox2.innerHTML = html;
				retBox2.style.display = 'block';
			}
		}
		function hasRetirar(card){
			if(!card) return false;
			if(card.getAttribute('data-has-retirar') === '1') return true;
			try {
				var rb = card.getAttribute('data-retirar-b64') || '';
				if(!rb) return false;
				var arr = JSON.parse(b64utf8(rb));
				return Array.isArray(arr) && arr.length > 0;
			} catch(e){ return false; }
		}
		function closeModal(){
			var modal = document.getElementById('wa-add-modal');
			if(!modal) return;
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
		}
		function updateTotal(){
			var t = state.base;
			Object.keys(state.selecionados).forEach(function(k){
				var s = state.selecionados[k];
				t += (Number(s.valor)||0) * (Number(s.quantidade)||0);
			});
			var el = document.getElementById('wa-add-total');
			if(el) el.textContent = formatBRL(t);
			return t;
		}
		function validateMins(){
			for(var i=0;i<state.catalog.length;i++){
				var a = state.catalog[i];
				var min = Math.max(0, parseInt(a.min,10)||0);
				if(min <= 0) continue;
				var q = qtyOf(a.id);
				// minimo obrigatorio: se o cadastro exige minimo > 0, precisa ter pelo menos min
				if(q > 0 && q < min) return 'A quantidade de "'+(a.nome||'adicional')+'" deve ser no mínimo '+min+'.';
				if(q === 0 && min > 0){
					// item com minimo > 0 foi pre-selecionado; se zerar, avisa
					return 'Selecione ao menos '+min+' de "'+(a.nome||'adicional')+'".';
				}
			}
			return null;
		}

		document.addEventListener('click', function(ev){
			if(ev.target.closest && (ev.target.closest('#wa-add-close') || ev.target.closest('.wa-add-backdrop'))){ closeModal(); return; }
			var confirmBtn = ev.target.closest && ev.target.closest('#wa-add-confirm');
			if(confirmBtn){
				if(state.passo === 2){
					var retiros = [];
					document.querySelectorAll('#wa-add-retirar .wa-ret-check:checked').forEach(function(el){
						if(el.value) retiros.push(el.value);
					});
					var obs = retiros.length ? ('Retirar: ' + retiros.join(', ')) : '';
					confirmBtn.disabled = true;
					postAdd(state.produtoId, state.addsEscolhidos || [], updateTotal(), state.img, state.imgEl, function(){ confirmBtn.disabled = false; closeModal(); }, obs);
					return;
				}
				var err = validateMins();
				if(err){ alert(err); return; }
				var list = [];
				Object.keys(state.selecionados).forEach(function(k){
					var s = state.selecionados[k];
					if(s.quantidade > 0) list.push({ id: s.id, quantidade: s.quantidade });
				});
				state.addsEscolhidos = list;
				if(state.retirar && state.retirar.length){
					state.passo = 2;
					var titulo2 = document.getElementById('wa-add-titulo');
					if(titulo2) titulo2.textContent = 'Deseja retirar algo?';
					var addBody2 = document.getElementById('wa-add-body');
					if(addBody2) addBody2.style.display = 'none';
					var retBox2 = document.getElementById('wa-add-retirar');
					if(retBox2){
						var html = '<div class="wa-ret-hint">Marque o que não deve ir no item.</div>';
						state.retirar.forEach(function(nome){
							html += '<label class="wa-ret-item"><input type="checkbox" class="wa-ret-check" value="'+String(nome).replace(/"/g,'&quot;')+'"> <span>'+nome+'</span></label>';
						});
						retBox2.innerHTML = html;
						retBox2.style.display = 'block';
					}
					confirmBtn.textContent = 'Adicionar ao carrinho';
					return;
				}
				var total = updateTotal();
				confirmBtn.disabled = true;
				postAdd(state.produtoId, list, total, state.img, state.imgEl, function(){ confirmBtn.disabled = false; closeModal(); }, '');
				return;
			}
			var btn = ev.target.closest && ev.target.closest('.wa-btn-add');
			if(!btn) return;
			ev.preventDefault();
			ev.stopPropagation();
			var card = btn.closest('.wa-grid-card');
			if(!card || card.classList.contains('is-disabled')) return;
			if(btn.getAttribute('data-pizza') === '1'){
				window.location.href = '/cardapio/acompanhamento/' + btn.getAttribute('data-produto-id');
				return;
			}
			if(btn.getAttribute('data-has-adds') === '1' || card.getAttribute('data-has-adds') === '1' || btn.getAttribute('data-has-retirar') === '1' || card.getAttribute('data-has-retirar') === '1' || hasRetirar(card) || (btn.textContent||'').toLowerCase().indexOf('escolher')>=0){
				openModal(card);
				return;
			}
			var img = card.querySelector('.wa-fly-src');
			btn.disabled = true;
			postAdd(btn.getAttribute('data-produto-id'), [], btn.getAttribute('data-valor'), btn.getAttribute('data-img'), img, function(){ btn.disabled = false; });
		});
	})();
	</script>

</body>
</html>