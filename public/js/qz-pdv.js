/**
 * QZ Tray DTech
 * Cert: GET  /qz/digital-certificate.txt
 * Sign: POST /qz/sign.php
 */
var QzPdv = (function () {
	var securityReady = false;
	var CERT_URL = '/qz/digital-certificate.txt';
	var SIGN_URL = '/qz/sign.php';

	function ensureQz() {
		if (typeof qz === 'undefined') {
			return Promise.reject(new Error('qz-tray.js nao carregado'));
		}
		return Promise.resolve();
	}

	function setupSecurity() {
		return ensureQz().then(function () {
			if (securityReady) return true;

			qz.security.setCertificatePromise(function (resolve, reject) {
				fetch(CERT_URL + '?t=' + Date.now(), { cache: 'no-store', credentials: 'same-origin' })
					.then(function (r) {
						if (!r.ok) throw new Error('Certificado HTTP ' + r.status);
						return r.text();
					})
					.then(function (pem) {
						if (!pem || pem.indexOf('BEGIN CERTIFICATE') === -1) {
							throw new Error('Certificado invalido em ' + CERT_URL);
						}
						resolve(pem);
					})
					.catch(reject);
			});

			try { qz.security.setSignatureAlgorithm('SHA512'); } catch (e) {}

			qz.security.setSignaturePromise(function (toSign) {
				return function (resolve, reject) {
					fetch(SIGN_URL, {
						method: 'POST',
						credentials: 'same-origin',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
							'Accept': 'text/plain'
						},
						body: 'request=' + encodeURIComponent(toSign)
					})
						.then(function (r) {
							return r.text().then(function (t) {
								if (!r.ok) {
									throw new Error('Sign HTTP ' + r.status + ' — ' + (t || '').substring(0, 150));
								}
								return (t || '').trim();
							});
						})
						.then(function (sig) {
							if (!sig || sig.charAt(0) === '<' || /missing|private|invalid|failed/i.test(sig)) {
								throw new Error('Assinatura invalida: ' + String(sig).substring(0, 120));
							}
							resolve(sig);
						})
						.catch(reject);
				};
			});

			securityReady = true;
			return true;
		});
	}

	function connect() {
		return setupSecurity().then(function () {
			if (qz.websocket.isActive()) return true;
			return qz.websocket.connect({ retries: 5, delay: 1 });
		});
	}

	function listPrinters() {
		return connect().then(function () { return qz.printers.find(); });
	}

	function getConfig(printerName, paperMm) {
		paperMm = parseInt(paperMm, 10) || 80;
		var widthIn = paperMm >= 70 ? 2.83 : (paperMm >= 55 ? 2.05 : 1.89);
		return qz.configs.create(printerName, {
			size: { width: widthIn, height: null },
			units: 'in',
			scaleContent: true,
			rasterize: true,
			margins: { top: 0, right: 0, bottom: 0, left: 0 }
		});
	}

	function printPdfUrl(printerName, pdfUrl, paperMm) {
		return connect().then(function () {
			return qz.print(getConfig(printerName, paperMm), [
				{ type: 'pixel', format: 'pdf', flavor: 'file', data: pdfUrl }
			]);
		});
	}

	function printTest(printerName, paperMm) {
		return connect().then(function () {
			var cfg = qz.configs.create(printerName);
			return qz.print(cfg, [
				'\x1B\x40', '\x1B\x61\x01', 'TESTE DTECH PDV\n', '\x1B\x61\x00',
				'Impressora: ' + printerName + '\n',
				'Data: ' + new Date().toLocaleString('pt-BR') + '\n\n\n',
				'\x1D\x56\x00'
			]);
		});
	}

	function printCupom(printerName, vendaId, paperMm, tipo) {
		var base = (typeof path !== 'undefined') ? path : '/';
		var url = base + (tipo === 'fiscal' ? 'nfce/imprimir/' : 'nfce/imprimirNaoFiscal/') + vendaId;
		if (url.indexOf('http') !== 0) url = window.location.origin + url;
		return printPdfUrl(printerName, url, paperMm);
	}

	return {
		connect: connect,
		listPrinters: listPrinters,
		printPdfUrl: printPdfUrl,
		printTest: printTest,
		printCupom: printCupom
	};
})();
