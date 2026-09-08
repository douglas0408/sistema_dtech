/**
 * Firebase config vem de window.FIREBASE_CONFIG (injetado pela view a partir do .env).
 * Nunca coloque apiKey hardcoded neste arquivo.
 */
(function () {
	var firebaseConfig = window.FIREBASE_CONFIG || null;
	if (!firebaseConfig || !firebaseConfig.apiKey) {
		console.warn('Firebase nao configurado: defina FIREBASE_* no .env');
		return;
	}
	if (typeof firebase === 'undefined') {
		console.warn('Firebase SDK nao carregado');
		return;
	}
	try {
		if (!firebase.apps || !firebase.apps.length) {
			firebase.initializeApp(firebaseConfig);
		}
	} catch (e) {
		console.warn('Firebase init', e);
		return;
	}
	if (!firebase.messaging) {
		console.warn('firebase.messaging indisponivel');
		return;
	}
	var m = firebase.messaging();
	m.requestPermission()
		.then(function () { return m.getToken(); })
		.then(function (token) {
			var log = (window.jQuery ? jQuery('#log').val() : null) || '';
			var base = (typeof path !== 'undefined' ? path : '/');
			if (window.jQuery) {
				jQuery.get(base + 'autenticar/saveTokenWeb', { token: token, cliente_logado: log })
					.fail(function (err) { console.log(err); });
			}
		})
		.catch(function (err) { console.log(err); });
})();
