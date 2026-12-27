/**
 * DTech — Impressao automatica dos pedidos do App Garcom no PDV
 * Reutiliza o QZ Tray ja autenticado (certificado + sign do sistema).
 * Com o PDV aberto no PC da impressora, imprime sozinho apos o garcom enviar.
 */
(function () {
  if (window.__garcomPrintPollV4) return;
  window.__garcomPrintPollV4 = true;

  var busy = false;
  var lastErr = '';
  var origin = window.location.origin || '';
  var pollUrl = origin + '/garcom/api/print-queue';
  var doneUrl = origin + '/garcom/api/print-queue-done';

  function log() {
    try {
      var a = ['[Garcom→QZ]'].concat([].slice.call(arguments));
      if (window.console && console.log) console.log.apply(console, a);
    } catch (e) {}
  }

  function toast(msg) {
    try {
      if (typeof swal === 'function') {
        // silencioso — so log
      }
      var el = document.getElementById('garcom-print-toast');
      if (!el) {
        el = document.createElement('div');
        el.id = 'garcom-print-toast';
        el.style.cssText = 'position:fixed;right:16px;bottom:16px;z-index:99999;background:#0F172A;color:#fff;padding:12px 16px;border-radius:12px;font-weight:700;font-size:13px;box-shadow:0 8px 24px rgba(0,0,0,.35);max-width:280px;display:none';
        document.body.appendChild(el);
      }
      el.textContent = msg;
      el.style.display = 'block';
      clearTimeout(toast._t);
      toast._t = setTimeout(function () { el.style.display = 'none'; }, 4000);
    } catch (e) {}
  }

  function getPrinterName() {
    try {
      if (window.IMPRESSORA_NOME) return String(window.IMPRESSORA_NOME);
      if (window.impressora_nome) return String(window.impressora_nome);
      if (window.DELIVERY_IMPRESSORA) return String(window.DELIVERY_IMPRESSORA);
      var el = document.getElementById('IMPRESSORA_NOME')
        || document.getElementById('impressora_nome')
        || document.querySelector('[name="impressora_nome"]');
      if (el && el.value) return el.value;
    } catch (e) {}
    return '';
  }

  function ensureQzReady() {
    if (typeof qz === 'undefined') {
      return Promise.reject(new Error('qz-tray.js ausente'));
    }
    // Preferencia: stack oficial do PDV
    if (window.QzPdv && typeof QzPdv.connect === 'function') {
      return QzPdv.connect();
    }
    // Fallback minimo com cert/sign do sistema
    if (!window.__garcomSecReady) {
      qz.security.setCertificatePromise(function (resolve, reject) {
        fetch(origin + '/qz/digital-certificate.txt?v=' + Date.now(), {
          credentials: 'same-origin', cache: 'no-store'
        })
          .then(function (r) {
            if (!r.ok) throw new Error('Cert HTTP ' + r.status);
            return r.text();
          })
          .then(function (pem) {
            pem = (pem || '').trim();
            if (pem.indexOf('BEGIN CERTIFICATE') < 0) throw new Error('Certificado invalido');
            resolve(pem);
          })
          .catch(reject);
      });
      try { qz.security.setSignatureAlgorithm('SHA512'); } catch (e) {}
      qz.security.setSignaturePromise(function (toSign) {
        return function (resolve, reject) {
          fetch(origin + '/frenteCaixa/qz/sign', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'text/plain'
            },
            body: 'request=' + encodeURIComponent(toSign)
          })
            .then(function (r) {
              return r.text().then(function (tx) {
                if (!r.ok) throw new Error('Sign HTTP ' + r.status);
                return tx;
              });
            })
            .then(function (sig) {
              sig = (sig || '').trim();
              if (!sig || sig.charAt(0) === '<' || sig.indexOf('{') === 0) throw new Error('Assinatura invalida');
              resolve(sig);
            })
            .catch(reject);
        };
      });
      window.__garcomSecReady = true;
    }
    if (qz.websocket.isActive()) return Promise.resolve();
    return qz.websocket.connect({ retries: 3, delay: 1 });
  }

  function printJob(job, printerName) {
    return ensureQzReady().then(function () {
      var cfg = printerName ? qz.configs.create(printerName) : qz.configs.create();
      return qz.print(cfg, [{
        type: 'raw',
        format: 'command',
        flavor: 'base64',
        data: job.escpos_base64
      }]);
    });
  }

  function markDone(id) {
    return fetch(doneUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(id)
    });
  }

  function tick() {
    if (busy) return;
    if (typeof qz === 'undefined' && !(window.QzPdv)) return;
    busy = true;
    fetch(pollUrl, { credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) {
        if (!r.ok) throw new Error('Fila HTTP ' + r.status);
        return r.json();
      })
      .then(function (j) {
        var jobs = (j && j.jobs) || [];
        if (!jobs.length) return null;
        var job = jobs[0];
        if (!job.escpos_base64) return null;
        var printer = job.impressora || j.impressora || getPrinterName() || '';
        log('imprimindo pedido', job.pedido_id, job.ambiente || '', printer || '(padrao)');
        toast('Imprimindo pedido de comanda…');
        return printJob(job, printer).then(function () {
          log('OK', job.pedido_id);
          toast('Pedido de Comanda Impresso');
          return markDone(job.id);
        });
      })
      .catch(function (e) {
        var msg = (e && e.message) ? e.message : String(e);
        if (msg !== lastErr) {
          lastErr = msg;
          log('erro', msg);
        }
      })
      .finally(function () { busy = false; });
  }

  // inicia apos o PDV carregar QZ
  function boot(n) {
    n = n || 0;
    if (typeof qz !== 'undefined' || window.QzPdv) {
      log('ativo — aguardando pedidos do app');
      tick();
      setInterval(tick, 2000);
      return;
    }
    if (n > 60) {
      log('QZ nao encontrado nesta pagina');
      return;
    }
    setTimeout(function () { boot(n + 1); }, 500);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { boot(0); });
  } else {
    boot(0);
  }
})();
