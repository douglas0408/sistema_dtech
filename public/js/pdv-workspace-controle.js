/**
 * Controle unificado PDV: Delivery / Comandas / Autoatendimento (QR Mesa)
 */
(function (window, $) {
  'use strict';
  if (!$) return;

  var state = {
    tab: 'comanda',
    lista: [],
    selecionado: null
  };

  function pathBase() {
    if (typeof path !== 'undefined' && path) return path;
    return '/';
  }

  function openWorkspace(tab) {
    state.tab = tab || state.tab;
    var $ws = $('#pdv-deliv-workspace');
    if (!$ws.length) return;
    $ws.show();
    // esconde cardapio/logo se existir
    $('#pdv-logo-area, .pdv-logo-wrap, #div-produtos-cards').hide();
    highlightTab(state.tab);
    loadLista(state.tab);
    setTimeout(function () {
      $('#pdv-deliv-busca').focus().select();
    }, 150);
  }

  function closeWorkspace() {
    $('#pdv-deliv-workspace').hide();
    $('#pdv-logo-area, .pdv-logo-wrap').show();
    if ($('#PDV_MODO_CARDAPIO').val() === '1') {
      $('#div-produtos-cards').show();
    }
  }

  function highlightTab(tab) {
    $('.pdv-ws-tab').removeClass('active btn-primary').addClass('btn-light-primary');
    $('.pdv-ws-tab[data-tab="' + tab + '"]').removeClass('btn-light-primary').addClass('active btn-primary');
    var titles = {
      delivery: 'Delivery',
      comanda: 'Comandas',
      autoatendimento: 'Autoatendimento (QR)'
    };
    $('#pdv-deliv-ws-title').html('<i class="la la-list"></i> ' + (titles[tab] || 'Controle PDV'));
    $('#pdv-deliv-ws-sub').text(tab === 'autoatendimento'
      ? 'Pedidos feitos pelo QR Code da mesa'
      : (tab === 'comanda' ? 'Comandas em aberto' : 'Pedidos de delivery'));
  }

  function endpointFor(tab) {
    var b = pathBase();
    if (tab === 'delivery') return b + 'pedidosDelivery/listaParaPdv';
    if (tab === 'autoatendimento') return b + 'pedidos/emAbertoAutoatendimento';
    return b + 'pedidos/emAbertoComandas';
  }

  function loadLista(tab) {
    state.tab = tab || state.tab;
    highlightTab(state.tab);
    var $list = $('#pdv-deliv-list');
    $list.html('<div class="text-muted" style="padding:12px;font-size:12px;font-weight:600;">Carregando...</div>');
    $('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">Selecione um item na lista.</div>');
    state.selecionado = null;

    $.ajax({
      url: endpointFor(state.tab),
      method: 'GET',
      dataType: 'json',
      timeout: 20000
    }).done(function (data) {
      var arr = [];
      if ($.isArray(data)) arr = data;
      else if (data && $.isArray(data.data)) arr = data.data;
      else if (data && data.erro) {
        $list.html('<div class="text-danger" style="padding:12px;font-size:12px;font-weight:700;">Erro: ' + esc(data.erro) + '</div>');
        return;
      }
      state.lista = arr;
      renderLista(arr);
    }).fail(function (xhr) {
      var msg = 'Falha lista ' + state.tab + ' (' + (xhr.status || '?') + ')';
      try {
        var j = xhr.responseJSON;
        if (j && j.erro) msg += ' — ' + j.erro;
      } catch (e) {}
      $list.html('<div class="text-danger" style="padding:12px;font-size:12px;font-weight:700;">' + esc(msg) + '</div>');
    });
  }

  function renderLista(arr) {
    var $list = $('#pdv-deliv-list');
    if (!arr || !arr.length) {
      $list.html('<div class="text-muted" style="padding:12px;font-size:12px;font-weight:600;">Nenhum registro em aberto.</div>');
      return;
    }
    var html = '';
    arr.forEach(function (p) {
      var titulo = '';
      if (state.tab === 'delivery') {
        titulo = '#' + (p.id || p.pedido_id || '');
      } else if (state.tab === 'autoatendimento') {
        titulo = (p.mesa_nome || ('Mesa ' + (p.mesa_id || ''))) + ' · #' + p.id;
      } else {
        titulo = 'Comanda ' + (p.comanda || p.id);
        if (p.mesa_nome) titulo += ' · ' + p.mesa_nome;
      }
      var total = p.soma != null ? p.soma : (p.valor != null ? p.valor : (p.valor_total || 0));
      var meta = (p.itens_count != null ? p.itens_count + ' itens' : '') +
        (total ? ' · R$ ' + Number(total).toFixed(2).replace('.', ',') : '');
      html += '<div class="pdv-deliv-item" data-id="' + p.id + '">' +
        '<div class="top"><span>' + esc(titulo) + '</span></div>' +
        '<div class="meta">' + esc(meta) + '</div></div>';
    });
    $list.html(html);
  }

  function loadDetalhe(id) {
    var $d = $('#pdv-deliv-detail');
    $d.html('<div class="text-muted" style="padding:12px;">Carregando detalhe...</div>');
    $.ajax({
      url: pathBase() + 'pedidos/pdvDetalhe/' + id,
      method: 'GET',
      dataType: 'json',
      timeout: 20000
    }).done(function (p) {
      state.selecionado = p;
      var html = '<div class="pdv-deliv-detail-box">';
      html += '<h5>' + esc(p.comanda ? ('Comanda ' + p.comanda) : ('Pedido #' + p.id)) + '</h5>';
      html += '<div class="line">Mesa: <strong>' + esc(p.mesa_nome || '—') + '</strong></div>';
      html += '<div class="line">Total: <strong>R$ ' + Number(p.valor_total || 0).toFixed(2).replace('.', ',') + '</strong></div>';
      html += '<div class="itens">';
      (p.itens || []).forEach(function (it) {
        html += '<div class="item-row">' + esc(it.quantidade + 'x ' + it.nome) +
          ' <span>R$ ' + Number(it.subtotal || 0).toFixed(2).replace('.', ',') + '</span></div>';
      });
      html += '</div>';
      html += '<div class="acts">';
      html += '<button type="button" class="ap" id="pdv-ws-apontar">Apontar no PDV</button>';
      html += '</div></div>';
      $d.html(html);
    }).fail(function (xhr) {
      var msg = 'Falha detalhe (' + (xhr.status || '?') + ')';
      try { if (xhr.responseJSON && xhr.responseJSON.erro) msg = xhr.responseJSON.erro; } catch (e) {}
      $d.html('<div class="text-danger" style="padding:12px;font-weight:700;">' + esc(msg) + '</div>');
    });
  }

  function apontarSelecionado() {
    var p = state.selecionado;
    if (!p || !p.id) {
      if (window.swal) swal('Atenção', 'Selecione um pedido na lista.', 'warning');
      return;
    }
    // reutiliza fluxo existente de apontar comanda no PDV
    if (typeof apontarComanda3 === 'function' && p.comanda) {
      apontarComanda3(p.comanda);
      closeWorkspace();
      return;
    }
    // fallback: abre frente com pedido
    window.location.href = pathBase() + 'frenteCaixa/comPedido/' + p.id;
  }

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function bind() {
    $(document).on('click', '#btn-pdv-comanda-mesa', function (e) {
      e.preventDefault();
      openWorkspace('comanda');
    });
    $(document).on('click', '#btn-pdv-delivery', function (e) {
      e.preventDefault();
      openWorkspace('delivery');
    });
    $(document).on('click', '#btn-pdv-autoatendimento', function (e) {
      e.preventDefault();
      openWorkspace('autoatendimento');
    });
    $(document).on('click', '#pdv-deliv-ws-close', function (e) {
      e.preventDefault();
      closeWorkspace();
    });
    $(document).on('click', '.pdv-ws-tab', function (e) {
      e.preventDefault();
      openWorkspace($(this).data('tab'));
    });
    $(document).on('click', '#pdv-deliv-list .pdv-deliv-item', function () {
      $('#pdv-deliv-list .pdv-deliv-item').removeClass('active');
      $(this).addClass('active');
      loadDetalhe($(this).data('id'));
    });
    $(document).on('click', '#pdv-ws-apontar', function (e) {
      e.preventDefault();
      apontarSelecionado();
    });
    $(document).on('click', '#pdv-deliv-btn-buscar', function () {
      loadLista(state.tab);
    });
  }

  $(bind);
  window.PdvWorkspace = { open: openWorkspace, close: closeWorkspace, reload: loadLista };
})(window, window.jQuery);
