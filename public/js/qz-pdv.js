/**
 * QZ Tray — DTech (fix client disconnected)
 * Cert: GET /qz/digital-certificate.txt
 * Sign: POST /frenteCaixa/qz/sign
 */
var QzPdv = (function () {
	var securityReady = false;
	var lastError = '';

	function csrfToken() {
		var m = document.querySelector('meta[name="csrf-token"]');
		if (m && m.getAttribute('content')) return m.getAttribute('content');
		var i = document.querySelector('input[name="_token"]');
		return i ? (i.value || '') : '';
	}

	function ensureQz() {
		if (typeof qz === 'undefined') {
			return Promise.reject(new Error('Biblioteca qz-tray.js nao carregada (CDN/bloqueio)'));
		}
		return Promise.resolve();
	}

	function setupSecurity() {
		return ensureQz().then(function () {
			if (securityReady) return true;

			qz.security.setCertificatePromise(function (resolve, reject) {
				fetch('/qz/digital-certificate.txt?v=' + Date.now(), {
					credentials: 'same-origin',
					cache: 'no-store'
				})
					.then(function (r) {
						if (!r.ok) throw new Error('Certificado HTTP ' + r.status + ' em /qz/digital-certificate.txt');
						return r.text();
					})
					.then(function (pem) {
						pem = (pem || '').trim();
						if (!pem || pem.indexOf('BEGIN CERTIFICATE') === -1) {
							throw new Error('Certificado invalido em /qz/digital-certificate.txt');
						}
						resolve(pem);
					})
					.catch(function (err) {
						lastError = String(err && err.message ? err.message : err);
						reject(err);
					});
			});

			try { qz.security.setSignatureAlgorithm('SHA512'); } catch (e) {}

			qz.security.setSignaturePromise(function (toSign) {
				return function (resolve, reject) {
					var token = csrfToken();
					var body = 'request=' + encodeURIComponent(toSign);
					if (token) body += '&_token=' + encodeURIComponent(token);

					fetch('/frenteCaixa/qz/sign', {
						method: 'POST',
						credentials: 'same-origin',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
							'X-CSRF-TOKEN': token,
							'X-Requested-With': 'XMLHttpRequest',
							'Accept': 'text/plain'
						},
						body: body
					})
						.then(function (r) {
							return r.text().then(function (t) {
								if (!r.ok) {
									throw new Error('Assinatura HTTP ' + r.status + (t ? (' — ' + String(t).substring(0, 200)) : '') +
										' | Confira rota POST /frenteCaixa/qz/sign e CSRF');
								}
								return t;
							});
						})
						.then(function (sig) {
							sig = (sig || '').trim();
							if (!sig || sig.charAt(0) === '<' || sig.indexOf('{') === 0) {
								throw new Error('Assinatura invalida (HTML/JSON). Rota sign ou CSRF com problema.');
							}
							resolve(sig);
						})
						.catch(function (err) {
							lastError = String(err && err.message ? err.message : err);
							securityReady = false;
							reject(err);
						});
				};
			});

			securityReady = true;
			return true;
		});
	}

	function connect() {
		return setupSecurity().then(function () {
			if (qz.websocket.isActive()) return true;
			return qz.websocket.connect({ retries: 5, delay: 1 })
				.then(function () { return true; })
				.catch(function (err) {
					securityReady = false;
					var msg = String(err && err.message ? err.message : err);
					lastError = msg;
					if (/disconnect/i.test(msg) || /Client/i.test(msg)) {
						throw new Error(
							'Client disconnected: geralmente certificado nao confiado no QZ Tray ' +
							'OU assinatura falhou. 1) QZ Tray aberto 2) Site Manager → Allow no seu dominio ' +
							'3) Importe /qz/digital-certificate.txt 4) Teste /qz/diagnostico.php  | ' + msg
						);
					}
					throw err;
				});
		});
	}

	function listPrinters() {
		return connect().then(function () {
			return qz.printers.find();
		});
	}

	
	
	function getMargins() {
		function read(id, winKey) {
			var v = 0;
			try {
				if (typeof window[winKey] !== 'undefined' && window[winKey] !== null && window[winKey] !== '') {
					v = parseFloat(window[winKey]);
				} else if (document.getElementById(id)) {
					v = parseFloat(document.getElementById(id).value || 0);
				}
			} catch (e) { v = 0; }
			if (isNaN(v)) v = 0;
			return v;
		}
		var left = read('QZ_MARGIN_LEFT', 'QZ_MARGIN_LEFT');
		var right = read('QZ_MARGIN_RIGHT', 'QZ_MARGIN_RIGHT');
		var top = read('QZ_MARGIN_TOP', 'QZ_MARGIN_TOP');
		var offset = read('QZ_OFFSET_X', 'QZ_OFFSET_X');
		// offset legado soma na esquerda
		left = left + offset;
		if (left < 0) left = 0;
		if (left > 25) left = 25;
		if (right < 0) right = 0;
		if (right > 15) right = 15;
		if (top < 0) top = 0;
		if (top > 15) top = 15;
		return { left: left, right: right, top: top };
	}


	function getOffsetX() {
		var v = 0;
		try {
			if (typeof window.QZ_OFFSET_X !== 'undefined' && window.QZ_OFFSET_X !== null && window.QZ_OFFSET_X !== '') {
				v = parseFloat(window.QZ_OFFSET_X);
			} else if (document.getElementById('QZ_OFFSET_X')) {
				v = parseFloat(document.getElementById('QZ_OFFSET_X').value || 0);
			} else if (document.getElementById('qz_offset_x')) {
				v = parseFloat(document.getElementById('qz_offset_x').value || 0);
			}
		} catch (e) { v = 0; }
		if (isNaN(v)) v = 0;
		if (v > 25) v = 25;
		if (v < -15) v = -15;
		return v;
	}

	function getConfig(printerName, paperMm) {
		paperMm = parseInt(paperMm, 10) || 80;
		if (paperMm >= 70) paperMm = 80;
		else if (paperMm >= 55) paperMm = 58;
		else paperMm = 50;
		// 1:1 com o PDF de 80mm — evita impressao "estreita" tipo 56mm
		console.log('[QZ] config paper=', paperMm, 'mm (1:1)');
		return qz.configs.create(printerName, {
			units: 'mm',
			size: { width: paperMm },
			orientation: 'portrait',
			scaleContent: false,
			rasterize: true,
			colorType: 'blackwhite',
			interpolation: 'nearest-neighbor',
			margins: { top: 0, right: 0, bottom: 0, left: 0 },
			density: 203
		});
	}

	function getConfigSimple(printerName) {
		// Fallback ultra-simples (so nome da impressora)
		return qz.configs.create(printerName);
	}

	function printPdfUrl(printerName, pdfUrl, paperMm) {
		if (!printerName) return Promise.reject(new Error('Nome da impressora vazio'));
		if (pdfUrl && pdfUrl.indexOf('http') !== 0) {
			pdfUrl = window.location.origin + (pdfUrl.charAt(0) === '/' ? pdfUrl : '/' + pdfUrl);
		}

		// Forca endpoints ESC/POS dedicados quando detectar URLs antigas de PDF
		pdfUrl = pdfUrl.replace(/\/pedidosDelivery\/print\/(\d+)/, '/qz/print/pedido/$1');
		pdfUrl = pdfUrl.replace(/\/nfce\/imprimirNaoFiscal\/(\d+)/, '/qz/print/cupom/$1');
		pdfUrl = pdfUrl.replace(/\/nfce\/imprimir\/(\d+)/, '/qz/print/cupom/$1');
		// comanda: mantem /pedidos/imprimirItens e /pedidos/imprimirPedido (agora ESC/POS)

		// Remove flag pdf; usa raw
		pdfUrl = pdfUrl.replace(/[?&]pdf=1/g, function(m){ return m.charAt(0) === '?' ? '?' : ''; });
		pdfUrl = pdfUrl.replace(/\?&/, '?').replace(/\?$/, '');
		if (pdfUrl.indexOf('raw=1') < 0) {
			pdfUrl += (pdfUrl.indexOf('?') >= 0 ? '&' : '?') + 'raw=1';
		}

		var m = (typeof getMargins === 'function') ? getMargins() : { left: 0, right: 0, top: 0 };
		if (pdfUrl.indexOf('ml=') < 0) {
			pdfUrl += '&ml=' + encodeURIComponent(String(m.left || 0))
				+ '&mr=' + encodeURIComponent(String(m.right || 0))
				+ '&mt=' + encodeURIComponent(String(m.top || 0));
		}

		console.log('[QZ ESC/POS] URL=', pdfUrl, 'printer=', printerName);

		return connect().then(function () {
			return fetch(pdfUrl, {
				credentials: 'same-origin',
				cache: 'no-store',
				headers: {
					'X-Requested-With': 'XMLHttpRequest',
					'Accept': 'text/plain'
				}
			}).then(function (r) {
				if (!r.ok) {
					lastError = 'HTTP ' + r.status + ' em ' + pdfUrl + ' (cadastrou as rotas /qz/print/...)?';
					throw new Error(lastError);
				}
				return r.arrayBuffer();
			}).then(function (buf) {
				if (!buf || buf.byteLength < 8) {
					lastError = 'Resposta ESC/POS vazia';
					throw new Error(lastError);
				}
				// Converte para string binaria (mantem bytes ESC/POS)
				var bytes = new Uint8Array(buf);
				var raw = '';
				for (var i = 0; i < bytes.length; i++) {
					raw += String.fromCharCode(bytes[i]);
				}
				console.log('[QZ ESC/POS] bytes=', bytes.length);

				// IMPORTANTE: type raw — NUNCA pixel/pdf
				// Um corte por via ja vem no ESC/POS (fim do cupom). Nao cortar extra.
				var cfg = qz.configs.create(printerName);
				return qz.print(cfg, [{
					type: 'raw',
					format: 'plain',
					data: raw
				}]);
			});
		}).catch(function (err) {
			lastError = (err && err.message) ? err.message : String(err);
			console.error('[QZ ESC/POS] falha', lastError);
			return Promise.reject(err);
		});
	}

	
	function printTest(printerName, paperMm) {
		return connect().then(function () {
			var cfg = qz.configs.create(printerName);
			var cols = (parseInt(paperMm, 10) || 80) >= 70 ? 48 : 32;
			var line = '';
			for (var i = 0; i < cols; i++) line += '-';
			return qz.print(cfg, [
				'\x1B\x40', '\x1B\x61\x01', 'TESTE DTECH PDV\n', '\x1B\x61\x00',
				line + '\n', 'Impressora: ' + printerName + '\n',
				'Papel: ' + (paperMm || 80) + 'mm\n',
				'Data: ' + new Date().toLocaleString('pt-BR') + '\n',
				line + '\n', '\n\n\n', '\x1D\x56\x00'
			]);
		});
	}

	function printCupom(printerName, vendaId, paperMm, tipo) {
		// Cupom PDV: endpoint ESC/POS dedicado
		paperMm = parseInt(paperMm, 10) || 80;
		var url = window.location.origin + '/qz/print/cupom/' + vendaId + '?raw=1';
		return printPdfUrl(printerName, url, paperMm);
	}

	function getLastError() { return lastError; }

	try {
		if (document.getElementById('QZ_OFFSET_X')) {
			window.QZ_OFFSET_X = parseFloat(document.getElementById('QZ_OFFSET_X').value || 0) || 0;
		}
		if (document.getElementById('QZ_MARGIN_LEFT')) {
			window.QZ_MARGIN_LEFT = parseFloat(document.getElementById('QZ_MARGIN_LEFT').value || 0) || 0;
		}
		if (document.getElementById('QZ_MARGIN_RIGHT')) {
			window.QZ_MARGIN_RIGHT = parseFloat(document.getElementById('QZ_MARGIN_RIGHT').value || 0) || 0;
		}
		if (document.getElementById('QZ_MARGIN_TOP')) {
			window.QZ_MARGIN_TOP = parseFloat(document.getElementById('QZ_MARGIN_TOP').value || 0) || 0;
		}
	} catch (eBoot) {}

	return {
		connect: connect,
		listPrinters: listPrinters,
		printPdfUrl: printPdfUrl,
		printTest: printTest,
		printCupom: printCupom,
		setupSecurity: setupSecurity,
		getLastError: getLastError
	};
})();
