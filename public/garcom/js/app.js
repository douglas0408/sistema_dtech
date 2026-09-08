
/**
 * DTech Garçom v1.4 — 4 cards: Comandas, Mesas, PDV, Produção
 */
(function () {
  'use strict';

  window.__garcomNativeCbs = window.__garcomNativeCbs || {};
  window.__garcomNativeCb = function (payload) {
    try {
      var id = payload && payload.id;
      var cb = window.__garcomNativeCbs[id];
      if (cb) { delete window.__garcomNativeCbs[id]; cb(payload); }
    } catch (e) {}
  };
  function hasNativeHttp() {
    return !!(window.GarcomNative && typeof window.GarcomNative.http === 'function');
  }
  function nativeHttp(method, fullUrl, headers, body) {
    return new Promise(function (resolve, reject) {
      var id = 'cb_' + Date.now() + '_' + Math.random().toString(36).slice(2);
      window.__garcomNativeCbs[id] = function (payload) {
        if (payload.err && payload.err !== null && String(payload.err) !== 'null' && Number(payload.status) === 0) {
          reject(new Error(String(payload.err))); return;
        }
        resolve({ ok: payload.status >= 200 && payload.status < 400, status: payload.status || 0, text: payload.body || '' });
      };
      try {
        window.GarcomNative.http(method || 'GET', fullUrl, JSON.stringify(headers || {}), body == null ? '' : String(body), id);
      } catch (e) { delete window.__garcomNativeCbs[id]; reject(e); }
    });
  }

  var S = {
    base: (localStorage.getItem('garcom_base') || '').replace(/\/$/, ''),
    token: localStorage.getItem('garcom_token') || '',
    user: JSON.parse(localStorage.getItem('garcom_user') || 'null'),
    loginUser: localStorage.getItem('garcom_login') || '',
    csrf: localStorage.getItem('garcom_csrf') || '',
    pedidoId: null,
    comandaCod: null,
    detalhe: null,
    carrinho: [],
    forma: '01',
    logged: false,
    produtos: [],
    categorias: [],
    mesas: [],
    catAtiva: null,
    screen: 'login',
    modo: 'tela',
    minutosCancel: parseInt(localStorage.getItem('garcom_cancel_min') || '5', 10) || 5,
    pdvItens: [],
    pdvTotal: 0,
    pdvRef: null,
    pdvTipo: null
  };

  function $(id) { return document.getElementById(id); }
  function money(v) { v = Number(v || 0); return 'R$ ' + v.toFixed(2).replace('.', ','); }
  function toast(msg) {
    var t = $('toast'); t.textContent = msg; t.classList.remove('hidden');
    setTimeout(function () { t.classList.add('hidden'); }, 2800);
  }
  function esc(s) {
    return String(s || '').replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }
  function showSucesso(titulo, msg, onOk) {
    $('sucesso-titulo').textContent = titulo || 'Concluído';
    $('sucesso-msg').textContent = msg || '';
    $('modal-sucesso').classList.remove('hidden');
    $('btn-sucesso-ok').onclick = function () {
      $('modal-sucesso').classList.add('hidden');
      if (typeof onOk === 'function') onOk();
    };
  }

  function showCartModal() {
    var htmlC = '';
    S.carrinho.forEach(function (it) {
      htmlC += '<div class="resumo-item"><div><strong>' + esc(it.nome) + '</strong>'
        + '<div><span>' + it.quantidade + ' x ' + money(it.valor) + '</span></div></div>'
        + '<div class="val">' + money(it.quantidade * it.valor) + '</div></div>';
    });
    if (!htmlC) htmlC = '<div class="resumo-item"><span>Carrinho vazio</span></div>';
    $('cart-modal-carrinho').innerHTML = htmlC;

    var htmlI = '';
    var itens = (S.detalhe && S.detalhe.itens) ? S.detalhe.itens : [];
    itens.forEach(function (it) {
      htmlI += '<div class="resumo-item"><div><strong>' + esc(it.nome) + '</strong>'
        + '<div><span>' + it.quantidade + ' x ' + money(it.valor)
        + (it.enviado ? ' · enviado' : '') + '</span></div></div>'
        + '<div class="val">' + money(it.subtotal || (it.quantidade * it.valor)) + '</div></div>';
    });
    if (!htmlI) htmlI = '<div class="resumo-item"><span>Nenhum item enviado</span></div>';
    $('cart-modal-comanda').innerHTML = htmlI;
    $('cart-modal-sub').textContent = 'Comanda ' + (S.comandaCod || S.pedidoId || '');
    $('modal-carrinho').classList.remove('hidden');
  }

  function bindCartUi() {
    if ($('btn-cart')) {
      $('btn-cart').onclick = function () { showCartModal(); };
    }
    if ($('btn-cart-fechar')) {
      $('btn-cart-fechar').onclick = function () { $('modal-carrinho').classList.add('hidden'); };
    }
    if ($('btn-cart-enviar')) {
      $('btn-cart-enviar').onclick = function () {
        $('modal-carrinho').classList.add('hidden');
        showResumoModal();
      };
    }
  }
  bindCartUi();

  // trocar mesa: toque no titulo (comanda/mesa)
  if ($('btn-edit-mesa')) {
    $('btn-edit-mesa').onclick = function () {
      fillDetMesaSelect();
      var sel = $('det-mesa');
      if (sel && S.detalhe) sel.value = S.detalhe.mesa_id ? String(S.detalhe.mesa_id) : '';
      $('det-mesa-status').textContent = '';
      $('modal-mesa-sub').textContent = 'Comanda ' + (S.comandaCod || S.pedidoId) + ' — várias comandas podem ficar na mesma mesa';
      $('modal-mesa').classList.remove('hidden');
    };
  }
  if ($('btn-mesa-fechar')) {
    $('btn-mesa-fechar').onclick = function () { $('modal-mesa').classList.add('hidden'); };
  }




  function url(path) { return S.base.replace(/\/$/, '') + '/' + String(path || '').replace(/^\//, ''); }
  function apiPath(path) { return '/garcom/api' + path; }

  var SCREENS = ['config', 'login', 'home', 'comandas', 'nova', 'detalhe', 'mesas', 'producao', 'pdv'];
  function show(name) {
    S.screen = name;
    SCREENS.forEach(function (s) {
      var el = $('screen-' + s);
      if (el) el.classList.toggle('hidden', s !== name);
    });
  }
  window.garcomBack = function () {
    if (S.screen === 'login' || S.screen === 'home') return 'exit';
    if (S.screen === 'config') { show('login'); return 'handled'; }
    if (S.screen === 'nova' || S.screen === 'detalhe') { show('comandas'); return 'handled'; }
    show('home'); return 'handled';
  };

  document.querySelectorAll('[data-back]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var go = btn.getAttribute('data-back');
      if (go === 'home') show('home');
      else if (go === 'comandas') { show('comandas'); loadComandas(); }
      else show(go);
    });
  });

  function extractCsrf(text) {
    if (!text) return;
    var m = text.match(/name=["']_token["']\s+value=["']([^"']+)/) ||
            text.match(/csrf-token["']\s+content=["']([^"']+)/i);
    if (m && m[1]) { S.csrf = m[1]; localStorage.setItem('garcom_csrf', S.csrf); }
  }

  function req(method, path, opts) {
    opts = opts || {};
    var headers = Object.assign({}, opts.headers || {});
    headers['Accept'] = 'application/json, text/html, */*';
    headers['X-Requested-With'] = 'XMLHttpRequest';
    if (S.token) headers['X-Garcom-Token'] = S.token;
    if (S.csrf) { headers['X-CSRF-TOKEN'] = S.csrf; headers['X-XSRF-TOKEN'] = S.csrf; }
    var bodyStr = null;
    var body = opts.body;
    if (opts.json) {
      bodyStr = JSON.stringify(opts.json);
      headers['Content-Type'] = 'application/json';
    } else if (body && typeof body === 'object') {
      var fd = new URLSearchParams();
      Object.keys(body).forEach(function (k) {
        if (body[k] !== undefined && body[k] !== null) fd.append(k, body[k]);
      });
      if (S.csrf && !fd.has('_token')) fd.append('_token', S.csrf);
      bodyStr = fd.toString();
      headers['Content-Type'] = 'application/x-www-form-urlencoded; charset=UTF-8';
    } else if (typeof body === 'string') bodyStr = body;
    var full = url(path);
    function parse(status, text) {
      extractCsrf(text);
      var j = null; try { j = JSON.parse(text); } catch (e) {}
      return { ok: status >= 200 && status < 400, status: status, json: j, text: text || '' };
    }
    if (hasNativeHttp()) {
      return nativeHttp(method, full, headers, bodyStr || '').then(function (r) {
        return parse(r.status, r.text);
      });
    }
    return fetch(full, { method: method, headers: headers, body: bodyStr, credentials: 'include' })
      .then(function (r) { return r.text().then(function (t) { return parse(r.status, t); }); });
  }

  function api(method, path, opts) {
    return req(method, apiPath(path), opts).then(function (r) {
      if (r.status === 401) {
        S.token = ''; S.logged = false;
        localStorage.removeItem('garcom_token');
        show('login');
        throw new Error((r.json && r.json.erro) || 'Sessão expirada');
      }
      if (r.json && r.json.ok === false) throw new Error(r.json.erro || 'Erro');
      if (!r.ok) {
        var msg = (r.json && (r.json.erro || r.json.message)) || '';
        if (r.status === 419) throw new Error('CSRF bloqueando API — atualize VerifyCsrfToken no servidor');
        throw new Error(msg || ('HTTP ' + r.status));
      }
      return r.json;
    });
  }

  // ---------- Config / Login ----------
  $('btn-open-config').onclick = function () {
    $('cfg-url').value = S.base || ''; $('cfg-status').textContent = ''; show('config');
  };
  $('cfg-back').onclick = function () { show('login'); };
  $('btn-cfg-salvar').onclick = function () {
    var u = ($('cfg-url').value || '').trim().replace(/\/$/, '');
    if (!u) { $('cfg-status').textContent = 'Informe a URL'; $('cfg-status').className = 'status err'; return; }
    S.base = u; localStorage.setItem('garcom_base', u);
    var minC = parseInt(($('cfg-cancel-min') && $('cfg-cancel-min').value) || '5', 10);
    if (isNaN(minC) || minC < 0) minC = 5;
    if (minC > 240) minC = 240;
    S.minutosCancel = minC;
    localStorage.setItem('garcom_cancel_min', String(minC));
    $('cfg-status').textContent = 'Salvo. Voltando ao login...';
    $('cfg-status').className = 'status ok';
    setTimeout(function () {
      // preenche usuario lembrado
      if ($('login-user') && S.loginUser) $('login-user').value = S.loginUser;
      show('login');
    }, 450);
  };
  $('btn-cfg-testar').onclick = function () {
    var u = ($('cfg-url').value || S.base || '').trim().replace(/\/$/, '');
    if (!u) { $('cfg-status').textContent = 'Informe a URL'; $('cfg-status').className = 'status err'; return; }
    S.base = u; localStorage.setItem('garcom_base', u);
    $('cfg-status').textContent = 'Testando...';
    req('GET', '/garcom/api/ping').then(function (r) {
      $('cfg-status').textContent = r.ok ? 'Conexão OK' : ('HTTP ' + r.status);
      $('cfg-status').className = r.ok ? 'status ok' : 'status err';
    }).catch(function (e) {
      $('cfg-status').textContent = 'Falha: ' + e.message; $('cfg-status').className = 'status err';
    });
  };

  $('btn-login').onclick = function () {
    if (!S.base) { $('login-status').textContent = 'Configure a URL'; $('login-status').className = 'status err'; return; }
    var login = ($('login-user').value || '').trim();
    var senha = $('login-pass').value || '';
    if (!login || !senha) { $('login-status').textContent = 'Informe usuário e senha'; $('login-status').className = 'status err'; return; }
    $('login-status').textContent = 'Autenticando...'; $('btn-login').disabled = true;
    try { if (window.GarcomNative && GarcomNative.clearCookies) GarcomNative.clearCookies(); } catch (e) {}
    api('POST', '/login', { body: { login: login, senha: senha } })
    .then(function (j) {
      if (!j.token) throw new Error('Token nao recebido');
      S.token = j.token; S.user = j.usuario; S.logged = true;
      S.loginUser = login;
      localStorage.setItem('garcom_token', S.token);
      localStorage.setItem('garcom_user', JSON.stringify(S.user));
      localStorage.setItem('garcom_login', login);
      $('login-status').textContent = '';
      return Promise.all([loadMesas(), loadCategorias(), loadProdutos(), loadConfig()]);
    }).then(function () { enterHome(); })
    .catch(function (e) {
      S.logged = false; S.token = '';
      localStorage.removeItem('garcom_token');
      $('login-status').textContent = e.message || 'Falha no login';
      $('login-status').className = 'status err';
    }).finally(function () { $('btn-login').disabled = false; });
  };
  $('btn-logout').onclick = function () {
    if (!confirm('Sair da conta?')) return;
    S.logged = false; S.token = ''; S.user = null;
    localStorage.removeItem('garcom_token'); localStorage.removeItem('garcom_user');
    // mantem garcom_login e URL
    try { if (window.GarcomNative && GarcomNative.clearCookies) GarcomNative.clearCookies(); } catch (e) {}
    if ($('login-user') && S.loginUser) $('login-user').value = S.loginUser;
    if ($('login-pass')) $('login-pass').value = '';
    show('login');
  };

  function enterHome() {
    $('home-user').textContent = (S.user && S.user.nome) || 'Garçom';
    show('home');
  }

  function loadConfig() {
    return api('GET', '/config').then(function (j) {
      S.modo = j.modo_controle_pedido || 'tela';
      if (j.minutos_cancelamento_item != null && !localStorage.getItem('garcom_cancel_min')) {
        S.minutosCancel = parseInt(j.minutos_cancelamento_item, 10) || 5;
      }
    }).catch(function () { S.modo = 'tela'; });
  }
  function loadMesas() {
    return api('GET', '/mesas').then(function (j) {
      S.mesas = j.mesas || [];
      return S.mesas;
    }).catch(function () { S.mesas = []; return []; });
  }
  function loadCategorias() {
    return api('GET', '/categorias').then(function (j) {
      S.categorias = j.categorias || [];
      return S.categorias;
    }).catch(function () { S.categorias = []; return []; });
  }
  function loadProdutos(catId) {
    var q = '/produtos';
    if (catId) q += '?categoria_id=' + encodeURIComponent(catId);
    return api('GET', q).then(function (j) {
      if (!catId) S.produtos = j.produtos || [];
      return j.produtos || [];
    }).catch(function () { return []; });
  }

  // Home cards
  document.querySelectorAll('.home-card').forEach(function (btn) {
    btn.onclick = function () {
      var go = btn.getAttribute('data-go');
      if (go === 'comandas') { show('comandas'); loadComandas(); }
      else if (go === 'mesas') { show('mesas'); loadMesasOcupadas(); }
      else if (go === 'pdv') { openPdvScreen(); }
      else if (go === 'producao') { openProducao(); }
    };
  });

  // ---------- COMANDAS ----------
  $('cmd-refresh').onclick = function () { loadComandas(); };
  function loadComandas() {
    $('lista-comandas').innerHTML = '<div class="item"><span>Carregando...</span></div>';
    api('GET', '/comandas').then(function (j) {
      var html = '';
      (j.comandas || []).forEach(function (c) {
        html += '<button type="button" class="item" data-id="' + c.id + '" data-cod="' + esc(c.comanda) + '">'
          + '<div class="left"><strong>Comanda ' + esc(c.comanda) + '</strong>'
          + '<span>' + (c.mesa ? esc(c.mesa) : 'Sem mesa') + ' · ' + (c.qtd_itens || 0) + ' itens</span></div>'
          + '<div class="right">' + money(c.total) + '</div></button>';
      });
      if (!html) html = '<div class="item"><span>Nenhuma comanda aberta</span></div>';
      $('lista-comandas').innerHTML = html;
      $('lista-comandas').querySelectorAll('[data-id]').forEach(function (el) {
        el.onclick = function () { openDetalhe(el.getAttribute('data-id'), el.getAttribute('data-cod')); };
      });
    }).catch(function (e) {
      $('lista-comandas').innerHTML = '<div class="item"><span>' + esc(e.message) + '</span></div>';
    });
  }

  $('btn-nova-comanda').onclick = function () {
    $('nova-comanda').value = ''; $('nova-obs').value = ''; $('nova-status').textContent = '';
    show('nova');
    loadMesas().then(function (lista) {
      var sel = $('nova-mesa');
      sel.innerHTML = '<option value="">Sem mesa</option>';
      (lista || []).forEach(function (m) {
        var label = esc(m.nome);
        var qtd = m.qtd_comandas || (m.ocupada ? 1 : 0);
        if (qtd > 0) {
          label += ' — ' + qtd + ' comanda(s) aberta(s)';
        }
        sel.innerHTML += '<option value="' + m.id + '">' + label + '</option>';
      });
      var n = (lista || []).length;
      var nOc = (lista || []).filter(function (m) { return m.ocupada; }).length;
      $('mesas-hint').textContent = n
        ? (n + ' mesa(s) · pode escolher ocupada para nova comanda')
        : 'Nenhuma mesa cadastrada';
    });
  };
  $('btn-abrir-comanda').onclick = function () {
    var comanda = ($('nova-comanda').value || '').trim();
    if (!comanda) { $('nova-status').textContent = 'Informe a comanda'; $('nova-status').className = 'status err'; return; }
    $('nova-status').textContent = 'Abrindo...';
    api('POST', '/comandas/abrir', {
      body: { comanda: comanda, mesa_id: $('nova-mesa').value || '', observacao: $('nova-obs').value || '' }
    }).then(function (j) {
      toast(j.mensagem || 'Aberta');
      openDetalhe(j.pedido_id, comanda);
    }).catch(function (e) {
      $('nova-status').textContent = e.message; $('nova-status').className = 'status err';
    });
  };

  function openDetalhe(id, cod) {
    S.pedidoId = id; S.comandaCod = cod; S.carrinho = []; S.catAtiva = null;
    show('detalhe');
    $('det-status').textContent = '';
    renderCarrinho();
    renderCategorias('cats-row', 'prods-grid', true);
    fillDetMesaSelect();
    api('GET', '/comandas/' + id).then(function (j) {
      S.detalhe = j.comanda;
      if (S.detalhe && S.detalhe.comanda) S.comandaCod = S.detalhe.comanda;
      renderDetalheServer();
      // seleciona mesa atual
      var sel = $('det-mesa');
      if (sel && S.detalhe) {
        sel.value = S.detalhe.mesa_id ? String(S.detalhe.mesa_id) : '';
      }
    }).catch(function (e) { toast(e.message); show('comandas'); });
  }

  function fillDetMesaSelect() {
    var sel = $('det-mesa');
    if (!sel) return;
    var cur = sel.value;
    sel.innerHTML = '<option value="">Sem mesa</option>';
    var apply = function (lista) {
      (lista || []).forEach(function (m) {
        sel.innerHTML += '<option value="' + m.id + '">' + esc(m.nome) + (m.qtd_comandas ? (' — ' + m.qtd_comandas + ' comanda(s)') : (m.ocupada ? ' (ocupada)' : '')) + '</option>';
      });
      if (cur) sel.value = cur;
    };
    if (S.mesas && S.mesas.length) apply(S.mesas);
    else loadMesas().then(apply);
  }

  function renderDetalheServer() {
    var c = S.detalhe || { itens: [], total: 0, comanda: S.comandaCod, id: S.pedidoId };
    $('det-titulo').textContent = 'Comanda ' + (c.comanda || c.id);
    $('det-sub').textContent = (c.mesa ? ('Mesa: ' + c.mesa) : 'Sem mesa') + ' · toque para alterar';
    updateTotal();
    var html = '';
    (c.itens || []).forEach(function (it) {
      html += '<div class="item-line item-line-row">'
        + '<div class="item-line-info"><strong>' + esc(it.nome) + '</strong>'
        + '<div class="meta">' + it.quantidade + ' x ' + money(it.valor)
        + (it.enviado ? ' · enviado' : ' · novo') + '</div></div>'
        + '<button type="button" class="btn-rm-item" data-item-id="' + it.id + '" data-enviado="' + (it.enviado ? '1' : '0') + '" title="Remover item">✕</button>'
        + '</div>';
    });
    if (!html) html = '<div class="item"><span>Nenhum item na comanda ainda</span></div>';
    $('det-itens').innerHTML = html;
    // bind remove
    $('det-itens').querySelectorAll('.btn-rm-item').forEach(function (btn) {
      btn.onclick = function (e) {
        e.preventDefault();
        e.stopPropagation();
        var iid = btn.getAttribute('data-item-id');
        var env = btn.getAttribute('data-enviado') === '1';
        var msg = env
          ? ('Cancelar este item? Se estiver no prazo (' + S.minutosCancel + ' min), a produção receberá impressão de cancelamento.')
          : 'Remover este item da comanda?';
        if (!confirm(msg)) return;
        btn.disabled = true;
        api('DELETE', '/itens/' + iid + '?minutos_cancelamento=' + encodeURIComponent(S.minutosCancel), {
          body: { minutos_cancelamento: S.minutosCancel }
        }).then(function (j) {
          if (j.comanda) {
            S.detalhe = j.comanda;
            renderDetalheServer();
          }
          toast(j.mensagem || 'Item removido');
        }).catch(function (err) {
          toast(err.message || 'Não foi possível remover');
          btn.disabled = false;
        });
      };
    });
  }

  function cartCount() {
    var n = 0;
    (S.carrinho || []).forEach(function (it) { n += Number(it.quantidade) || 0; });
    return n;
  }
  function updateCartBadge(notify, nomeItem) {
    var n = cartCount();
    var badge = $('cart-badge');
    var notifyEl = $('cart-notify');
    if (badge) {
      if (n > 0) { badge.textContent = String(n); badge.classList.remove('hidden'); }
      else badge.classList.add('hidden');
    }
    if (notify && notifyEl) {
      notifyEl.textContent = n === 1
        ? '1 item no pedido' + (nomeItem ? ': ' + nomeItem : '')
        : (n + ' itens no pedido') + (nomeItem ? ' · último: ' + nomeItem : '');
      notifyEl.classList.remove('hidden');
      clearTimeout(updateCartBadge._t);
      updateCartBadge._t = setTimeout(function () { notifyEl.classList.add('hidden'); }, 2500);
    }
  }
  function updateTotal() {
    var t = 0;
    if (S.detalhe && S.detalhe.itens) S.detalhe.itens.forEach(function (it) {
      t += Number(it.subtotal || (it.quantidade * it.valor) || 0);
    });
    S.carrinho.forEach(function (it) { t += Number(it.quantidade) * Number(it.valor); });
    $('det-total').textContent = money(t);
  }
  function renderCarrinho() {
    var html = '';
    S.carrinho.forEach(function (it, idx) {
      html += '<div class="item-line"><div><strong>' + esc(it.nome) + '</strong>'
        + '<div class="meta">' + it.quantidade + ' x ' + money(it.valor) + '</div></div>'
        + '<button type="button" class="rm" data-idx="' + idx + '">X</button></div>';
    });
    if (!html) html = '<div class="item"><span>Toque nos produtos para montar o pedido</span></div>';
    $('det-carrinho').innerHTML = html;
    $('det-carrinho').querySelectorAll('[data-idx]').forEach(function (btn) {
      btn.onclick = function () {
        S.carrinho.splice(parseInt(btn.getAttribute('data-idx'), 10), 1);
        renderCarrinho();
      };
    });
    updateTotal();
    updateCartBadge(false);
  }

  function renderCategorias(catsId, prodsId, forComanda) {
    // sem categoria "Todas" — usa apenas as cadastradas
    if (S.catAtiva == null && S.categorias && S.categorias.length) {
      S.catAtiva = S.categorias[0].id;
    }
    var html = '';
    (S.categorias || []).forEach(function (c) {
      var nome = (c.nome || '').toString();
      html += '<button type="button" class="cat-chip' + (String(S.catAtiva) === String(c.id) ? ' active' : '') + '" data-cat="' + c.id + '" title="' + esc(nome) + '"><span class="cat-chip-txt">' + esc(nome) + '</span></button>';
    });
    $(catsId).innerHTML = html || '<span class="hint-light">Sem categorias</span>';
    $(catsId).querySelectorAll('[data-cat]').forEach(function (btn) {
      btn.onclick = function () {
        S.catAtiva = btn.getAttribute('data-cat');
        renderCategorias(catsId, prodsId, forComanda);
      };
    });
    if (S.catAtiva) {
      loadProdutos(S.catAtiva).then(function (lista) { renderProdGrid(prodsId, lista, forComanda); });
    } else {
      renderProdGrid(prodsId, S.produtos, forComanda);
    }
  }

  function renderProdGrid(prodsId, lista, forComanda) {
    if (S.catAtiva != null && lista) {
      lista = lista.filter(function (p) { return String(p.categoria_id) === String(S.catAtiva); });
    }
    var html = '';
    (lista || []).forEach(function (p) {
      html += '<button type="button" class="prod-card" data-pid="' + p.produto_id + '" data-valor="' + p.valor + '" data-nome="' + esc(p.nome) + '">'
        + '<strong>' + esc(p.nome) + '</strong>'
        + '<span>' + money(p.valor) + '</span></button>';
    });
    if (!html) html = '<div class="item"><span>Nenhum produto</span></div>';
    $(prodsId).innerHTML = html;
    $(prodsId).querySelectorAll('[data-pid]').forEach(function (b) {
      b.onclick = function () {
        var pid = parseInt(b.getAttribute('data-pid'), 10);
        var nome = b.getAttribute('data-nome');
        var valor = parseFloat(b.getAttribute('data-valor')) || 0;
        // animação flash no card
        b.classList.remove('flash');
        void b.offsetWidth;
        b.classList.add('flash');
        setTimeout(function () { b.classList.remove('flash'); }, 700);

        if (forComanda) {
          var found = null;
          S.carrinho.forEach(function (it) {
            if (it.produto_id === pid && !it.observacao) found = it;
          });
          if (found) found.quantidade = Number(found.quantidade) + 1;
          else S.carrinho.push({ produto_id: pid, nome: nome, quantidade: 1, valor: valor, observacao: '' });
          renderCarrinho();
          updateCartBadge(true, nome);
        } else {
          // PDV venda avulsa
          S.pdvItens.push({
            id: 'a' + Date.now(),
            produto_id: pid,
            nome: nome,
            quantidade: 1,
            valor: valor,
            subtotal: valor,
            avulso: true
          });
          S.pdvTotal = 0;
          S.pdvItens.forEach(function (it) { S.pdvTotal += Number(it.subtotal); });
          renderPdvItens();
          toast('Adicionado: ' + nome);
        }
      };
    });
  }

  function showResumoModal() {
    if (!S.carrinho.length) { toast('Carrinho vazio'); return; }
    var html = ''; var total = 0;
    S.carrinho.forEach(function (it) {
      var sub = Number(it.quantidade) * Number(it.valor);
      total += sub;
      html += '<div class="resumo-item"><div><strong>' + esc(it.nome) + '</strong>'
        + '<div><span>' + it.quantidade + ' x ' + money(it.valor) + '</span></div></div>'
        + '<div class="val">' + money(sub) + '</div></div>';
    });
    $('resumo-lista').innerHTML = html;
    $('resumo-total').textContent = money(total);
    $('resumo-sub').textContent = cartCount() + ' item(ns) · Comanda ' + (S.comandaCod || S.pedidoId);
    $('modal-resumo').classList.remove('hidden');
  }
  function hideResumoModal() { $('modal-resumo').classList.add('hidden'); }
  
  // salvar / trocar mesa da comanda
  if ($('btn-salvar-mesa')) {
    $('btn-salvar-mesa').onclick = function () {
      if (!S.pedidoId) return;
      var mesaId = $('det-mesa').value || '';
      $('det-mesa-status').textContent = 'Salvando...';
      $('det-mesa-status').className = 'status';
      api('POST', '/atualizar-mesa', {
        body: { pedido_id: S.pedidoId, mesa_id: mesaId }
      }).then(function (j) {
        S.detalhe = j.comanda || S.detalhe;
        renderDetalheServer();
        $('det-mesa-status').textContent = j.mensagem || 'Mesa atualizada';
        $('det-mesa-status').className = 'status ok';
        toast(j.mensagem || 'Mesa salva');
        if ($('modal-mesa')) $('modal-mesa').classList.add('hidden');
      }).catch(function (e) {
        $('det-mesa-status').textContent = e.message;
        $('det-mesa-status').className = 'status err';
      });
    };
  }

$('btn-enviar-pedido').onclick = function () { showResumoModal(); };
  $('btn-resumo-mais').onclick = function () { hideResumoModal(); toast('Pode adicionar mais itens'); };
  $('btn-resumo-enviar').onclick = function () {
    if (!S.carrinho.length) { hideResumoModal(); return; }
    hideResumoModal();
    $('det-status').textContent = 'Enviando...';
    $('btn-enviar-pedido').disabled = true;
    var itensEnvio = S.carrinho.slice();
    api('POST', '/itens/lote', { json: { pedido_id: parseInt(S.pedidoId, 10), itens: itensEnvio } })
    .then(function (j) {
      S.carrinho = [];
      S.detalhe = j.comanda;
      renderCarrinho();
      renderDetalheServer();
      return api('POST', '/enviar-producao', { body: { pedido_id: S.pedidoId } });
    }).then(function (j) {
      var msgOk = j.mensagem || 'Pedido enviado';
      var modo = j.modo || 'tela';
      if (modo === 'impressao') {
        msgOk = 'Pedido enviado.\nComanda ' + (S.comandaCod || S.pedidoId)
          + (j.print_network ? '\n\nImpresso na impressora de rede.' : '\n\nImpressão automática no PDV (deixe o frente de caixa aberto no PC da impressora).');
      } else {
        msgOk = 'Pedido enviado para a tela de produção.\nComanda ' + (S.comandaCod || S.pedidoId);
      }
      showSucesso('Pedido enviado!', msgOk, function () {
        show('comandas');
        loadComandas();
      });
    }).catch(function (e) {
      $('det-status').textContent = e.message;
      $('det-status').className = 'status err';
      toast(e.message);
    }).finally(function () { $('btn-enviar-pedido').disabled = false; });
  };

  // ---------- MESAS ----------
  $('mesas-refresh').onclick = function () { loadMesasOcupadas(); };
  function loadMesasOcupadas() {
    $('lista-mesas-ocupadas').innerHTML = '<div class="item"><span>Carregando...</span></div>';
    api('GET', '/mesas-ocupadas').then(function (j) {
      var html = '';
      (j.mesas || []).forEach(function (m) {
        html += '<div class="mesa-card mesa-card-resumo">'
          + '<h3>' + esc(m.mesa) + '</h3>'
          + '<div class="meta">' + (m.qtd_comandas || 0) + ' comanda(s)</div>'
          + '<div class="total">Consumo: ' + money(m.total) + '</div>'
          + '</div>';
      });
      if (!html) html = '<div class="item"><span>Nenhuma mesa ocupada</span></div>';
      $('lista-mesas-ocupadas').innerHTML = html;
      $('lista-mesas-ocupadas').querySelectorAll('[data-pid]').forEach(function (el) {
        el.onclick = function () {
          openDetalhe(el.getAttribute('data-pid'), el.getAttribute('data-cod'));
        };
      });
    }).catch(function (e) {
      $('lista-mesas-ocupadas').innerHTML = '<div class="item"><span>' + esc(e.message) + '</span></div>';
    });
  }

  // ---------- PRODUÇÃO ----------
  function openProducao() {
    show('producao');
    if (S.modo === 'impressao') {
      $('prod-aviso').textContent = 'Sistema em modo impressão. As telas de produção ficam ocultas no modo tela.';
      $('lista-telas').innerHTML = '<div class="item"><span>Modo atual: impressão (QZ). Mude em /configDelivery para “tela” se quiser ver cozinha/bar aqui.</span></div>';
      return;
    }
    $('prod-aviso').textContent = 'Ambientes de produção local (sem delivery)';
    $('lista-telas').innerHTML = '<div class="item"><span>Carregando...</span></div>';
    api('GET', '/telas').then(function (j) {
      var html = '';
      (j.telas || []).forEach(function (t) {
        html += '<button type="button" class="mesa-card" data-tela="' + t.id + '">'
          + '<h3>' + esc(t.nome) + '</h3>'
          + '<div class="meta">Abrir tela de produção</div></button>';
      });
      if (!html) html = '<div class="item"><span>Nenhuma tela cadastrada em tela_pedidos</span></div>';
      $('lista-telas').innerHTML = html;
      $('lista-telas').querySelectorAll('[data-tela]').forEach(function (el) {
        el.onclick = function () {
          var id = el.getAttribute('data-tela');
          // abre a view do sistema no webview externo / browser
          var u = url('controleCozinha/controle/' + id);
          toast('Abrindo ' + (el.querySelector('h3').textContent || 'produção'));
          try {
            if (window.GarcomNative && GarcomNative.openUrl) {
              GarcomNative.openUrl(u);
            } else {
              window.open(u, '_blank');
              // fallback: navigate same webview
              setTimeout(function () {
                // stay in app — user may use system browser
              }, 300);
            }
          } catch (e) {
            window.location.href = u;
          }
        };
      });
    }).catch(function (e) {
      $('lista-telas').innerHTML = '<div class="item"><span>' + esc(e.message) + '</span></div>';
    });
  }

  // ---------- PDV ----------
  function openPdvScreen() {
    show('pdv');
    S.pdvItens = []; S.pdvTotal = 0; S.pdvRef = null; S.pdvTipo = null;
    S.forma = '01';
    $('pdv-apontar-box').classList.add('hidden');
    $('pdv-subinfo').textContent = 'Venda avulsa ou aponte mesa/comanda para fechar';
    renderPdvFormas();
    renderPdvItens();
    if ($('pdv-busca')) {
      $('pdv-busca').value = '';
      $('pdv-busca').focus();
    }
    if ($('pdv-sugestoes')) {
      $('pdv-sugestoes').innerHTML = '';
      $('pdv-sugestoes').classList.add('hidden');
    }
  }

  function parseQtyCode(raw) {
    raw = String(raw || '').trim();
    var qtd = 1;
    var term = raw;
    var m = raw.match(/^(\d+(?:[.,]\d+)?)\s*\*\s*(.+)$/);
    if (m) {
      qtd = parseFloat(m[1].replace(',', '.')) || 1;
      term = m[2].trim();
    }
    return { qtd: qtd, term: term };
  }

  function findProdutoLocal(term) {
    term = String(term || '').trim().toLowerCase();
    if (!term) return null;
    var lista = S.produtos || [];
    // id / codigo exato
    for (var i = 0; i < lista.length; i++) {
      var p = lista[i];
      if (String(p.produto_id) === term || String(p.id) === term || String(p.delivery_id) === term) return p;
      if (p.referencia && String(p.referencia).toLowerCase() === term) return p;
      if (p.codBarras && String(p.codBarras).toLowerCase() === term) return p;
      if (p.cod_barras && String(p.cod_barras).toLowerCase() === term) return p;
    }
    // nome exact
    for (var j = 0; j < lista.length; j++) {
      if (String(lista[j].nome || '').toLowerCase() === term) return lista[j];
    }
    // nome contains
    var hits = lista.filter(function (p) {
      return String(p.nome || '').toLowerCase().indexOf(term) >= 0;
    });
    if (hits.length === 1) return hits[0];
    return hits.length ? hits : null;
  }

  function addPdvProduto(p, qtd) {
    if (!p) return;
    qtd = qtd || 1;
    var valor = Number(p.valor) || 0;
    S.pdvItens.push({
      id: 'a' + Date.now() + Math.random(),
      produto_id: p.produto_id || p.id,
      nome: p.nome,
      quantidade: qtd,
      valor: valor,
      subtotal: qtd * valor,
      avulso: true
    });
    S.pdvTotal = 0;
    S.pdvItens.forEach(function (it) { S.pdvTotal += Number(it.subtotal); });
    renderPdvItens();
    toast('+' + qtd + ' ' + p.nome);
  }

  function pdvBuscarEAdd() {
    var raw = ($('pdv-busca').value || '').trim();
    if (!raw) return;
    var parsed = parseQtyCode(raw);
    var found = findProdutoLocal(parsed.term);
    if (found && !Array.isArray(found)) {
      addPdvProduto(found, parsed.qtd);
      $('pdv-busca').value = '';
      $('pdv-sugestoes').classList.add('hidden');
      return;
    }
    // busca na API
    api('GET', '/produtos?q=' + encodeURIComponent(parsed.term)).then(function (j) {
      var lista = j.produtos || [];
      if (!lista.length) {
        toast('Produto não encontrado');
        return;
      }
      if (lista.length === 1) {
        addPdvProduto(lista[0], parsed.qtd);
        $('pdv-busca').value = '';
        $('pdv-sugestoes').classList.add('hidden');
        return;
      }
      // sugestões
      var html = '';
      lista.slice(0, 12).forEach(function (p) {
        html += '<button type="button" data-pid="' + p.produto_id + '" data-valor="' + p.valor + '" data-nome="' + esc(p.nome) + '">'
          + esc(p.nome) + ' · ' + money(p.valor) + '</button>';
      });
      $('pdv-sugestoes').innerHTML = html;
      $('pdv-sugestoes').classList.remove('hidden');
      $('pdv-sugestoes').querySelectorAll('[data-pid]').forEach(function (b) {
        b.onclick = function () {
          addPdvProduto({
            produto_id: parseInt(b.getAttribute('data-pid'), 10),
            nome: b.getAttribute('data-nome'),
            valor: parseFloat(b.getAttribute('data-valor')) || 0
          }, parsed.qtd);
          $('pdv-busca').value = '';
          $('pdv-sugestoes').classList.add('hidden');
          $('pdv-busca').focus();
        };
      });
    }).catch(function (e) { toast(e.message); });
  }

  function bindPdvBusca() {
    if (!$('pdv-busca')) return;
    $('pdv-busca-add').onclick = function () { pdvBuscarEAdd(); };
    $('pdv-busca').onkeydown = function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        pdvBuscarEAdd();
      }
    };
    var t = null;
    $('pdv-busca').oninput = function () {
      clearTimeout(t);
      var v = ($('pdv-busca').value || '').trim();
      if (v.length < 2) {
        $('pdv-sugestoes').classList.add('hidden');
        return;
      }
      t = setTimeout(function () {
        var parsed = parseQtyCode(v);
        api('GET', '/produtos?q=' + encodeURIComponent(parsed.term)).then(function (j) {
          var lista = j.produtos || [];
          if (!lista.length) {
            $('pdv-sugestoes').classList.add('hidden');
            return;
          }
          var html = '';
          lista.slice(0, 10).forEach(function (p) {
            html += '<button type="button" data-pid="' + p.produto_id + '" data-valor="' + p.valor + '" data-nome="' + esc(p.nome) + '">'
              + esc(p.nome) + ' · ' + money(p.valor) + '</button>';
          });
          $('pdv-sugestoes').innerHTML = html;
          $('pdv-sugestoes').classList.remove('hidden');
          $('pdv-sugestoes').querySelectorAll('[data-pid]').forEach(function (b) {
            b.onclick = function () {
              addPdvProduto({
                produto_id: parseInt(b.getAttribute('data-pid'), 10),
                nome: b.getAttribute('data-nome'),
                valor: parseFloat(b.getAttribute('data-valor')) || 0
              }, parsed.qtd);
              $('pdv-busca').value = '';
              $('pdv-sugestoes').classList.add('hidden');
            };
          });
        }).catch(function () {});
      }, 280);
    };
  }
  bindPdvBusca();

  function renderPdvFormas() {
    var formas = [{ c: '01', n: 'Dinheiro' }, { c: '03', n: 'Crédito' }, { c: '04', n: 'Débito' }, { c: '17', n: 'PIX' }];
    var fh = '';
    formas.forEach(function (f, i) {
      fh += '<button type="button" class="forma' + (i === 0 ? ' active' : '') + '" data-cod="' + f.c + '">' + f.n + '</button>';
    });
    $('pdv-formas').innerHTML = fh;
    $('pdv-formas').querySelectorAll('.forma').forEach(function (b) {
      b.onclick = function () {
        $('pdv-formas').querySelectorAll('.forma').forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active'); S.forma = b.getAttribute('data-cod');
      };
    });
  }
  function renderPdvItens() {
    $('pdv-total').textContent = money(S.pdvTotal);
    $('pdv-recebido').value = Number(S.pdvTotal || 0).toFixed(2);
    var html = '';
    S.pdvItens.forEach(function (it) {
      html += '<div class="item-line"><div><strong>' + esc(it.nome) + '</strong>'
        + '<div class="meta">' + (it.comanda ? ('Cmd ' + it.comanda + ' · ') : '') + it.quantidade + ' x ' + money(it.valor) + '</div></div>'
        + '<div class="right">' + money(it.subtotal) + '</div></div>';
    });
    if (!html) html = '<div class="item"><span>Nenhum item</span></div>';
    $('pdv-itens').innerHTML = html;
  }

  $('pdv-apontar-mesa').onclick = function () {
    S.pdvTipo = 'mesa';
    $('pdv-apontar-label').textContent = 'Número / nome da mesa (ID ou lista)';
    $('pdv-apontar-input').value = '';
    $('pdv-apontar-box').classList.remove('hidden');
    $('pdv-apontar-status').textContent = 'Informe o ID da mesa ou escolha nas mesas ocupadas';
    // lista mesas ocupadas como dica
    api('GET', '/mesas-ocupadas').then(function (j) {
      var opts = (j.mesas || []).map(function (m) {
        return m.mesa + ' (id ' + m.mesa_id + ')';
      }).join(', ');
      if (opts) $('pdv-apontar-status').textContent = 'Ocupadas: ' + opts;
    }).catch(function () {});
  };
  $('pdv-apontar-comanda').onclick = function () {
    S.pdvTipo = 'comanda';
    $('pdv-apontar-label').textContent = 'Número da comanda';
    $('pdv-apontar-input').value = '';
    $('pdv-apontar-box').classList.remove('hidden');
    $('pdv-apontar-status').textContent = 'Digite o número da comanda';
  };
  $('pdv-apontar-ok').onclick = function () {
    var v = ($('pdv-apontar-input').value || '').trim();
    if (!v) { $('pdv-apontar-status').textContent = 'Informe o valor'; return; }
    $('pdv-apontar-status').textContent = 'Carregando...';
    if (S.pdvTipo === 'mesa') {
      // se digitou nome, resolve id
      var mesaId = v;
      api('GET', '/mesas-ocupadas').then(function (j) {
        var found = null;
        (j.mesas || []).forEach(function (m) {
          if (String(m.mesa_id) === String(v) || String(m.mesa).toLowerCase() === v.toLowerCase()) found = m;
        });
        if (found) mesaId = found.mesa_id;
        return api('GET', '/mesas/' + mesaId + '/itens');
      }).then(function (j) {
        S.pdvItens = j.itens || [];
        S.pdvTotal = j.total || 0;
        S.pdvRef = { tipo: 'mesa', mesa_id: j.mesa_id, comandas: j.comandas || [] };
        var nCmd = (j.comandas || []).length;
        var tot = money(j.total || 0);
        $('pdv-subinfo').textContent = 'Mesa ' + (j.mesa || '') + ' · ' + nCmd + ' comanda(s) · total ' + tot;
        $('pdv-apontar-box').classList.add('hidden');
        renderPdvItens();
        toast('Mesa carregada');
      }).catch(function (e) {
        $('pdv-apontar-status').textContent = e.message;
        $('pdv-apontar-status').className = 'status err';
      });
    } else {
      api('GET', '/comandas').then(function (j) {
        var found = null;
        (j.comandas || []).forEach(function (c) {
          if (String(c.comanda) === String(v) || String(c.id) === String(v)) found = c;
        });
        if (!found) throw new Error('Comanda não encontrada');
        return api('GET', '/comandas/' + found.id).then(function (d) {
          var c = d.comanda;
          S.pdvItens = (c.itens || []).map(function (it) {
            return {
              id: it.id, pedido_id: c.id, comanda: c.comanda, produto_id: it.produto_id,
              nome: it.nome, quantidade: it.quantidade, valor: it.valor, subtotal: it.subtotal
            };
          });
          S.pdvTotal = c.total || 0;
          S.pdvRef = { tipo: 'comanda', pedido_id: c.id, comanda: c.comanda };
          $('pdv-subinfo').textContent = 'Comanda ' + c.comanda + (c.mesa ? ' · ' + c.mesa : '');
          $('pdv-apontar-box').classList.add('hidden');
          renderPdvItens();
          toast('Comanda carregada');
        });
      }).catch(function (e) {
        $('pdv-apontar-status').textContent = e.message;
        $('pdv-apontar-status').className = 'status err';
      });
    }
  };

  $('btn-pdv-finalizar').onclick = function () {
    if (!S.pdvItens.length) { toast('Sem itens'); return; }
    var desconto = parseFloat($('pdv-desconto').value || 0) || 0;
    var recebido = parseFloat($('pdv-recebido').value || 0) || 0;
    var total = Number(S.pdvTotal || 0) - desconto;
    if (total < 0) total = 0;
    if (recebido <= 0) recebido = total;
    var troco = Math.max(0, +(recebido - total).toFixed(2));
    $('pdv-status').textContent = 'Finalizando...';
    $('pdv-status').className = 'status';
    $('btn-pdv-finalizar').disabled = true;

    var itens = S.pdvItens.map(function (it) {
      return {
        produto_id: it.produto_id || it.id,
        quantidade: it.quantidade,
        valor: it.valor,
        item_pedido_id: it.avulso ? null : it.id,
        nome: it.nome
      };
    });
    var pedidoIds = [];
    var mesaIdFin = 0;
    if (S.pdvRef && S.pdvRef.tipo === 'comanda' && S.pdvRef.pedido_id) {
      pedidoIds.push(S.pdvRef.pedido_id);
    } else if (S.pdvRef && S.pdvRef.tipo === 'mesa') {
      mesaIdFin = S.pdvRef.mesa_id || 0;
      (S.pdvRef.comandas || []).forEach(function (c) { pedidoIds.push(c.pedido_id); });
    }

    api('POST', '/finalizar-venda', {
      json: {
        itens: itens,
        valor_total: total + desconto,
        desconto: desconto,
        acrescimo: 0,
        troco: troco,
        dinheiro_recebido: recebido,
        tipo_pagamento: S.forma,
        tipo_pagamento_1: S.forma,
        valor_pagamento_1: total,
        pedido_ids: pedidoIds,
        mesa_id: mesaIdFin,
        codigo_comanda: pedidoIds[0] || 0,
        observacao: 'App Garcom PDV'
      }
    }).then(function (j) {
      var msg = j.mensagem || 'Venda finalizada com sucesso';
      if (troco > 0) msg += '\nTroco: ' + money(troco);
      msg += '\nTotal: ' + money(total);
      S.pdvItens = []; S.pdvTotal = 0; S.pdvRef = null;
      renderPdvItens();
      $('pdv-status').textContent = '';
      $('pdv-subinfo').textContent = 'Venda concluída';
      showSucesso('Comanda Faturada', msg || 'Comanda faturada com sucesso.', null);
    }).catch(function (e) {
      $('pdv-status').textContent = e.message || 'Falha';
      $('pdv-status').className = 'status err';
    }).finally(function () { $('btn-pdv-finalizar').disabled = false; });
  };

  // boot
  if (S.base && localStorage.getItem('garcom_token')) {
    S.token = localStorage.getItem('garcom_token');
    S.user = JSON.parse(localStorage.getItem('garcom_user') || 'null');
    show('login');
    $('login-status').textContent = 'Verificando sessão...';
    api('GET', '/me').then(function () {
      S.logged = true;
      return Promise.all([loadMesas(), loadCategorias(), loadProdutos(), loadConfig()]);
    }).then(function () { enterHome(); })
    .catch(function () {
      S.token = ''; localStorage.removeItem('garcom_token'); show('login');
      $('login-status').textContent = '';
    });
  } else {
    show('login');
    if ($('login-user') && S.loginUser) $('login-user').value = S.loginUser;
  }
  // preenche config
  if ($('cfg-url') && S.base) $('cfg-url').value = S.base;
  if ($('cfg-cancel-min')) $('cfg-cancel-min').value = String(S.minutosCancel || 5);
  if ($('login-user') && S.loginUser) $('login-user').value = S.loginUser;
})();
