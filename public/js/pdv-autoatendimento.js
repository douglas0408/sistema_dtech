/**
 * Controle SEPARADO de Autoatendimento (QR Mesa).
 * Fecha Delivery/Comandas ao abrir e vice-versa.
 */
(function (window, $) {
  'use strict';
  if (!$) return;

  var selecionado = null;

  function base() {
    return (typeof path !== 'undefined' && path) ? path : '/';
  }

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function openWs() {
    // fecha controle de delivery/comandas
    if (typeof pdvDelivCloseWorkspace === 'function') {
      try { pdvDelivCloseWorkspace(); } catch (e) {}
    }
    $('#pdv-deliv-workspace').hide();
    $('#pdv-logo-area, .pdv-logo-wrap, #div-produtos-cards').hide();
    $('#pdv-auto-workspace').css('z-index', 45).show();
    loadLista();
    setTimeout(function () {
      $('#pdv-auto-busca').focus();
    }, 120);
  }

  function closeWs() {
    $('#pdv-auto-workspace').hide();
    $('#pdv-logo-area, .pdv-logo-wrap').show();
    if ($('#PDV_MODO_CARDAPIO').val() === '1') {
      $('#div-produtos-cards').show();
    }
  }

  function loadLista() {
    var $list = $('#pdv-auto-list');
    $list.html('<div class="text-muted" style="padding:12px;font-size:12px;font-weight:600;">Carregando...</div>');
    $('#pdv-auto-detail').html('<div class="pdv-deliv-detail-empty">Selecione um pedido da lista.</div>');
    selecionado = null;

    $.ajax({
      url: base() + 'pedidos/emAbertoAutoatendimento',
      method: 'GET',
      dataType: 'json',
      timeout: 20000
    }).done(function (data) {
      var arr = $.isArray(data) ? data : [];
      if (data && data.erro) {
        $list.html('<div class="text-danger" style="padding:12px;font-weight:700;">' + esc(data.erro) + '</div>');
        return;
      }
      if (!arr.length) {
        $list.html('<div class="text-muted" style="padding:12px;font-size:12px;font-weight:600;">Nenhum pedido QRCode em aberto.</div>');
        return;
      }
      var html = '';
      arr.forEach(function (p) {
        var titulo = (p.mesa_nome || ('Mesa ' + (p.mesa_id || ''))) + ' · #' + p.id;
        var total = p.soma != null ? p.soma : (p.valor || 0);
        var meta = (p.itens_count != null ? p.itens_count + ' itens · ' : '') +
          'R$ ' + Number(total).toFixed(2).replace('.', ',');
        html += '<div class="pdv-deliv-item" data-id="' + p.id + '">' +
          '<div class="top"><span>' + esc(titulo) + '</span></div>' +
          '<div class="meta">' + esc(meta) + '</div></div>';
      });
      $list.html(html);
    }).fail(function (xhr) {
      var msg = 'Falha lista Pedidos QRCode (' + (xhr.status || '?') + ')';
      try {
        if (xhr.responseJSON && xhr.responseJSON.erro) msg += ' — ' + xhr.responseJSON.erro;
      } catch (e) {}
      $list.html('<div class="text-danger" style="padding:12px;font-weight:700;">' + esc(msg) + '</div>');
    });
  }

  function loadDetalhe(id) {
    var $d = $('#pdv-auto-detail');
    $d.html('<div class="text-muted" style="padding:12px;">Carregando...</div>');
    $.ajax({
      url: base() + 'pedidos/pdvDetalheAuto/' + id,
      method: 'GET',
      dataType: 'json',
      timeout: 20000
    }).done(function (p) {
      selecionado = p;
      var html = '<div class="pdv-deliv-detail-box">';
      html += '<h5>Pedido #' + esc(p.id) + '</h5>';
      html += '<div class="line">Mesa: <strong>' + esc(p.mesa_nome || '—') + '</strong></div>';
      if (p.comanda) html += '<div class="line">Comanda: <strong>' + esc(p.comanda) + '</strong></div>';
      html += '<div class="line">Total: <strong>R$ ' + Number(p.valor_total || 0).toFixed(2).replace('.', ',') + '</strong></div>';
      html += '<div class="itens">';
      (p.itens || []).forEach(function (it) {
        html += '<div class="item-row">' + esc(it.quantidade + 'x ' + it.nome) +
          ' <span>R$ ' + Number(it.subtotal || 0).toFixed(2).replace('.', ',') + '</span></div>';
      });
      html += '</div><div class="acts">';
      html += '<button type="button" class="ap" id="pdv-auto-apontar">Apontar no PDV</button>';
      html += '</div></div>';
      $d.html(html);
    }).fail(function (xhr) {
      var msg = 'Falha detalhe (' + (xhr.status || '?') + ')';
      try { if (xhr.responseJSON && xhr.responseJSON.erro) msg = xhr.responseJSON.erro; } catch (e) {}
      $d.html('<div class="text-danger" style="padding:12px;font-weight:700;">' + esc(msg) + '</div>');
    });
  }

  function apontar() {
    if (!selecionado || !selecionado.id) {
      if (window.swal) swal('Atenção', 'Selecione um pedido.', 'warning');
      return;
    }
    var id = selecionado.id;
    $.ajax({
      url: base() + 'pedidos/pdvApontarAuto/' + id,
      method: 'GET',
      dataType: 'json',
      timeout: 20000
    }).done(function (itens) {
      if (!$.isArray(itens) || !itens.length) {
        if (window.swal) swal('', 'Pedido sem itens para apontar.', 'warning');
        return;
      }
      if (typeof montarComanda === 'function') {
        montarComanda(itens, function (ok) {
          if (typeof COMANDA !== 'undefined') {
            COMANDA = (itens[0] && itens[0].pedido_id) ? itens[0].pedido_id : id;
          }
          closeWs();
          if (window.swal) swal('', 'Pedido QRCode apontado.', 'success');
        });
        return;
      }
      try {
        if (typeof ITENS === 'undefined') window.ITENS = [];
        itens.forEach(function (v) {
          var nome = (v.produto && v.produto.nome) ? v.produto.nome : 'Item';
          var valor = (v.produto && v.produto.valor_venda) ? v.produto.valor_venda : 0;
          ITENS.push({
            cont: ITENS.length + 1,
            id: v.produto_id,
            nome: nome,
            quantidade: v.quantidade,
            valor: String(valor),
            pizza: false,
            itemPedido: v.item_pedido
          });
          if (typeof TOTAL !== 'undefined') TOTAL += parseFloat(valor) * parseFloat(v.quantidade || 1);
        });
        if (typeof montaTabela === 'function') $('#body').html(montaTabela());
        if (typeof atualizaTotal === 'function') atualizaTotal();
      } catch (e) {}
      closeWs();
    }).fail(function (xhr) {
      var msg = 'Nao foi possivel apontar (' + (xhr.status || '?') + ')';
      if (window.swal) swal('Erro', msg, 'error');
    });
  }

  $(function () {
    $(document).on('click', '#btn-pdv-autoatendimento', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if ($('#pdv-auto-workspace').is(':visible')) {
        closeWs();
        return;
      }
      openWs();
    });
    $(document).on('click', '#pdv-auto-ws-close', function (e) {
      e.preventDefault();
      closeWs();
    });
    $(document).on('click', '#pdv-auto-list .pdv-deliv-item', function () {
      $('#pdv-auto-list .pdv-deliv-item').removeClass('active');
      $(this).addClass('active');
      loadDetalhe($(this).data('id'));
    });
    $(document).on('click', '#pdv-auto-apontar', function (e) {
      e.preventDefault();
      apontar();
    });
    $(document).on('click', '#pdv-auto-btn-buscar', function () {
      loadLista();
    });
  });
})(window, window.jQuery);
