(function(){
  var css = ""
    + "#kt_datatable.pdv-table-wrap,"
    + ".pdv-table-wrap.datatable{"
    + "padding-left:8px !important;"
    + "}"
    + "#kt_datatable.pdv-table-wrap table.datatable-table,"
    + ".pdv-table-wrap .datatable-table{"
    + "margin-left:0 !important;"
    + "}"
    + "#kt_datatable.pdv-table-wrap thead .datatable-cell:first-child,"
    + "#kt_datatable.pdv-table-wrap thead th:first-child,"
    + "#kt_datatable.pdv-table-wrap .datatable-head .datatable-cell:first-child{"
    + "padding-left:22px !important;"
    + "}"
    + "#kt_datatable.pdv-table-wrap tbody .datatable-cell:first-child,"
    + "#kt_datatable.pdv-table-wrap tbody td:first-child,"
    + "#kt_datatable.pdv-table-wrap #body td:first-child,"
    + "#kt_datatable.pdv-table-wrap #body .datatable-cell:first-child{"
    + "padding-left:22px !important;"
    + "padding-right:10px !important;"
    + "}"
    + "#kt_datatable.pdv-table-wrap tbody td:first-child span,"
    + "#kt_datatable.pdv-table-wrap #body td:first-child span{"
    + "padding-left:6px !important;"
    + "box-sizing:border-box !important;"
    + "}";
  if(!document.getElementById("pdv-itens-margem")){
    var s=document.createElement("style");
    s.id="pdv-itens-margem";
    s.textContent=css;
    (document.head||document.documentElement).appendChild(s);
  }
})();
(function(){
  var css = ""
    + "#finalizar-venda,"
    + "#finalizar-venda:disabled,"
    + "#finalizar-venda:not(:disabled),"
    + "#finalizar-venda.pdv-btn-finalizar,"
    + ".pdv-paybar #finalizar-venda,"
    + ".pdv-paybar .pdv-btn-finalizar,"
    + ".pdv-btn-finalizar,"
    + ".pdv-btn-finalizar:disabled,"
    + ".pdv-btn-finalizar:not(:disabled){"
    + "background:#3699FF !important;"
    + "background-image:none !important;"
    + "color:#ffffff !important;"
    + "opacity:1 !important;"
    + "filter:none !important;"
    + "animation:none !important;"
    + "box-shadow:0 4px 12px rgba(54,153,255,.28) !important;"
    + "}"
    + "@keyframes pdvPulse{0%,100%,50%{box-shadow:0 4px 12px rgba(54,153,255,.28)!important;}}";
  var olds = document.getElementById("pdv-fin-azul-force");
  if (olds && olds.parentNode) olds.parentNode.removeChild(olds);
  var s=document.createElement("style");
  s.id="pdv-fin-azul-force";
  s.textContent=css;
  (document.head||document.documentElement).appendChild(s);

  function pintar(){
    var btn = document.getElementById("finalizar-venda");
    if(!btn){
      var all = document.querySelectorAll(".pdv-paybar button, .pdv-paybar .pdv-btn");
      for(var i=0;i<all.length;i++){
        var t=(all[i].textContent||"").toUpperCase();
        if(t.indexOf("FINALIZAR")>=0){ btn=all[i]; break; }
      }
    }
    if(!btn) return;
    btn.style.setProperty("background","#3699FF","important");
    btn.style.setProperty("background-image","none","important");
    btn.style.setProperty("color","#ffffff","important");
    btn.style.setProperty("opacity","1","important");
    btn.style.setProperty("filter","none","important");
    btn.style.setProperty("animation","none","important");
    btn.style.setProperty("box-shadow","0 4px 12px rgba(54,153,255,.28)","important");
  }
  if(document.readyState==="loading"){
    document.addEventListener("DOMContentLoaded", pintar);
  } else { pintar(); }
  setInterval(pintar, 400);
})();
(function (window, $) {

    (function injectTemaContraste(){
    if (document.getElementById('pdv-tema-contraste-js')) return;
    var s = document.createElement('script');
    s.id = 'pdv-tema-contraste-js';
    s.src = (typeof path !== 'undefined' && path ? path : '/') + 'js/pdv-tema-contraste.js?v=cinza33?v=cinza2';
    document.head.appendChild(s);
  })();

  (function injectCss(){
    if (document.getElementById('pdv-aa-hide-mesa')) return;
    var s = document.createElement('style');
    s.id = 'pdv-aa-hide-mesa';
    s.textContent = 'body.pdv-ws-auto #pdv-btn-indicar-mesa-detalhe, body.pdv-ws-qrcode #pdv-btn-indicar-mesa-detalhe, body.pdv-ws-auto #pdv-cmd-mesa-box, body.pdv-ws-qrcode #pdv-cmd-mesa-box { display:none !important; } #pdv-mod-imprimir.im-new, .pdv-deliv-detail-box .im.im-new{background:#3699FF !important;color:#fff !important;border:0;} #pdv-mod-imprimir.im-printed, .pdv-deliv-detail-box .im.im-printed{background:#F64E60 !important;color:#fff !important;border:0;}';
    document.head.appendChild(s);
  })();

  'use strict';
  if (!$) return;

  function on(v) { return String(v || '0') === '1'; }
  function base() {
    if (typeof pdvBaseUrl === 'function') return pdvBaseUrl();
    return (typeof path !== 'undefined' && path) ? path : '/';
  }


  function hideIndicarMesa() {
    var tab = window.PDV_WS_TAB;
    if (tab === 'qrcode' || tab === 'auto') {
      $('#pdv-btn-indicar-mesa-detalhe, #pdv-cmd-mesa-box').hide();
    }
  }
  function showLocalTabs() {
    var ped = on($('#PDV_MODULO_PEDIDO').val());
    var qr = on($('#PDV_MODULO_QRCODE').val());
    var au = on($('#PDV_MODULO_AUTO').val());
    $('#pdv-ws-tabs-local').css('display', 'flex');
    $('#pdv-ws-tabs-deliv').hide();
    $('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="comanda"]').toggle(ped);
    $('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="qrcode"]').toggle(qr);
    $('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="auto"]').toggle(au);
    var first = ped ? 'comanda' : (qr ? 'qrcode' : 'auto');
    activate(first);
  }

  function activate(tab) {
    window.PDV_WS_MODO = 'local';
    window.PDV_WS_TAB = tab;
    document.body.classList.remove('pdv-ws-comanda','pdv-ws-qrcode','pdv-ws-auto');
    document.body.classList.add('pdv-ws-' + tab);
    $('#pdv-ws-tabs-local .pdv-ws-tab').removeClass('btn-primary active').addClass('btn-light-primary');
    $('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="' + tab + '"]').removeClass('btn-light-primary').addClass('btn-primary active');
    var titulo = {
      comanda: '<i class="la la-clipboard-list"></i> Comandas',
      qrcode: '<i class="la la-qrcode"></i> QRCode',
      auto: '<i class="la la-tablet"></i> AutoAtendimento'
    };
    $('#pdv-deliv-ws-title').html(titulo[tab] || titulo.comanda);
    hideIndicarMesa();
    if (tab === 'comanda') {
      if (typeof pdvWsRefresh === 'function') pdvWsRefresh();
      return;
    }
    loadLista(tab);
  }

  function loadLista(tab) {
    var url = base() + (tab === 'qrcode' ? 'pedidos/emAbertoQrCode' : 'pedidos/emAbertoAutoSenha');
    var $box = $('#pdv-deliv-list');
    var $d = $('#pdv-deliv-detail');
    $box.html('<div style="padding:12px;color:#7E8299;font-size:12px;">Carregando...</div>');
    $d.html('<div class="pdv-deliv-detail-empty">Selecione um pedido da lista.</div>');
    $.ajax({ url: url, method: 'GET', dataType: 'json', timeout: 20000 })
      .done(function (lista) {
        if (!$.isArray(lista) || !lista.length) {
          $box.html('<div class="pdv-deliv-detail-empty">Nenhum pedido nesta lista.</div>');
          return;
        }
        var html = '';
        lista.forEach(function (p) {
          var titulo;
          if (tab === 'qrcode') {
            var raw = String(p.mesa_nome || p.mesa_ref || p.mesa_id || p.comanda || p.id || '');
            raw = raw.replace(/^\s*mesa\s+/i, '').trim();
            titulo = 'MESA ' + String(raw || p.id).toUpperCase();
          } else if (tab === 'auto') {
            titulo = (p.mesa_nome || p.comanda || ('#' + p.id));
          } else {
            titulo = (p.mesa_nome ? p.mesa_nome + ' · ' : '') + '#' + p.id;
          }
          var val = Number(p.valor_total != null ? p.valor_total : (p.valor != null ? p.valor : (p.soma || 0)));
          html += '<div class="pdv-deliv-item" data-local-id="' + p.id + '" data-tab="' + tab + '" style="cursor:pointer;padding:10px 12px;border-bottom:1px solid #E4E6EF;">' +
            '<div style="font-weight:800;font-size:13px;">' + titulo + '</div>' +
            '<div style="font-size:11px;color:#7E8299;margin-top:2px;">R$ ' + val.toFixed(2).replace('.', ',') + ' · ' + (p.itens_count || 0) + ' itens</div></div>';
        });
        $box.html(html);
      })
      .fail(function (xhr) {
        $box.html('<div style="padding:12px;color:#F64E60;font-weight:700;">Falha lista (' + (xhr.status || '?') + ')</div>');
      });
  }

  
  function aplicarItensNoPdv(itens, id) {
    if (!$.isArray(itens) || !itens.length) {
      if (window.swal) swal('', 'Pedido sem itens.', 'warning');
      return false;
    }
    try {
      if (window.PDV_WS_TAB === 'auto' || (itens[0] && itens[0].auto_id)) {
        window.PDV_AUTO_FATURANDO = (itens[0] && itens[0].auto_id) ? itens[0].auto_id : id;
      }
      if (window.PDV_WS_TAB === 'qrcode') {
        window.PDV_QR_FATURANDO = id;
      }
      if (typeof window.montarComanda === 'function') {
        window.montarComanda(itens, function (ok) {
          if (window.PDV_WS_TAB === 'auto' || window.PDV_AUTO_FATURANDO) {
            try {
              (window.ITENS || []).forEach(function (it) { it.itemPedido = null; });
            } catch (e) {}
            if (itens[0] && itens[0].pedido_id) {
              window.COMANDA = itens[0].pedido_id;
            } else {
              window.COMANDA = 0;
            }
          } else if (ok && itens[0] && itens[0].pedido_id) {
            if (typeof window.COMANDA !== 'undefined') window.COMANDA = itens[0].pedido_id;
          }
          if (typeof pdvDelivCloseWorkspace === 'function') pdvDelivCloseWorkspace();
          if (window.swal) swal('', 'Pedido apontado no PDV.', 'success');
        });
        return true;
      }
      if (typeof window.ITENS === 'undefined') window.ITENS = [];
      if (typeof window.TOTAL === 'undefined') window.TOTAL = 0;
      itens.forEach(function (v) {
        var nome = (v.produto && v.produto.nome) ? v.produto.nome : 'Item';
        var valor = parseFloat((v.produto && v.produto.valor_venda) ? v.produto.valor_venda : 0) || 0;
        var qtd = parseFloat(v.quantidade || 1) || 1;
        window.ITENS.push({
          cont: window.ITENS.length + 1,
          id: v.produto_id,
          nome: nome,
          quantidade: qtd,
          valor: String(valor),
          pizza: false,
          itemPedido: v.item_pedido
        });
        window.TOTAL += valor * qtd;
      });
      if (typeof montaTabela === 'function') $('#body').html(montaTabela());
      if (typeof atualizaTotal === 'function') atualizaTotal();
      if (typeof window.COMANDA !== 'undefined') window.COMANDA = (itens[0] && itens[0].pedido_id) ? itens[0].pedido_id : id;
      if (typeof pdvDelivCloseWorkspace === 'function') pdvDelivCloseWorkspace();
      if (window.swal) swal('', 'Pedido apontado no PDV.', 'success');
      return true;
    } catch (err) {
      if (window.swal) swal('Erro', 'Falha ao montar itens no PDV.', 'error');
      return false;
    }
  }

  function apontarId(id) {
    if (!id) return;
    $.ajax({
      url: base() + 'pedidos/pdvApontarAuto/' + id,
      method: 'GET',
      dataType: 'json',
      timeout: 20000
    }).done(function (itens) {
      if (itens && itens.erro) {
        if (window.swal) swal('Erro', itens.erro, 'error');
        return;
      }
      aplicarItensNoPdv(itens, id);
    }).fail(function (xhr) {
      if (window.swal) swal('Erro', 'Nao foi possivel apontar (' + (xhr.status || '?') + ').', 'error');
    });
  }

function setBadge($el, n) {
    $el.find('.pdv-mod-badge').remove();
    n = parseInt(n, 10) || 0;
    if (n <= 0) return;
    $el.append(' <span class="pdv-mod-badge" style="display:inline-block;min-width:18px;padding:1px 6px;border-radius:9px;background:#fff;color:#0BB783;font-weight:900;font-size:11px;line-height:16px;">' + n + '</span>');
  }

  function refreshContagens() {
    $.ajax({ url: base() + 'pedidos/pdvContagensLocal', method: 'GET', dataType: 'json', timeout: 15000 })
      .done(function (d) {
        if (!d) return;
        var $btn = $('#btn-pdv-comanda-mesa');
        $btn.find('.pdv-mod-badge').remove();
        if ((d.total || 0) > 0) {
          $btn.append(' <span class="pdv-mod-badge" style="display:inline-block;min-width:18px;padding:1px 6px;border-radius:9px;background:#fff;color:#1BC5BD;font-weight:900;font-size:11px;">' + d.total + '</span>');
        }
        setBadge($('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="comanda"]'), d.comandas);
        setBadge($('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="qrcode"]'), d.qrcode);
        setBadge($('#pdv-ws-tabs-local .pdv-ws-tab[data-tab="auto"]'), d.auto);
      });
  }


  function hookRefresh() {
    if (window.__pdvModHooked) return;
    window.__pdvModHooked = true;
    var origRefresh = window.pdvWsRefresh;
    window.pdvWsRefresh = function () {
      var tab = window.PDV_WS_TAB;
      if (tab === 'qrcode' || tab === 'auto') {
        loadLista(tab);
        return;
      }
      if (typeof origRefresh === 'function') return origRefresh.apply(this, arguments);
    };
    var origRender = window.pdvWsRenderLocal;
    window.pdvWsRenderLocal = function (lista, tab) {
      if (window.PDV_WS_TAB === 'qrcode' || window.PDV_WS_TAB === 'auto') {
        return;
      }
      if (typeof origRender === 'function') return origRender.apply(this, arguments);
    };
    var origOpen = window.pdvOpenWorkspaceTab;
    window.pdvOpenWorkspaceTab = function (tab) {
      if ((window.PDV_WS_TAB === 'qrcode' || window.PDV_WS_TAB === 'auto') && tab === 'comanda') {
        return;
      }
      if (typeof origOpen === 'function') return origOpen.apply(this, arguments);
    };
  }
  $(function () {
    hookRefresh();

    function wrapFinalizarAuto() {
      if (window.__pdvFinAutoWrapped) return;
      if (typeof window.finalizarVenda !== 'function') return;
      window.__pdvFinAutoWrapped = true;
      var origFin = window.finalizarVenda;
      window.finalizarVenda = function (acao) {
        if (window.PDV_AUTO_FATURANDO || window.PDV_WS_TAB === 'auto') {
          try {
            (window.ITENS || []).forEach(function (it) {
              it.itemPedido = null;
              it.item_pedido = null;
            });
            window.COMANDA = 0;
            window.pedido_local = false;
            if ($('#pedidoLocal').length) $('#pedidoLocal').val('');
          } catch (e) {}
        }
        return origFin.apply(this, arguments);
      };
    }
    wrapFinalizarAuto();
    setInterval(wrapFinalizarAuto, 800);

    if ($.ajaxPrefilter) {
      $.ajaxPrefilter(function (opts) {
        if (!opts || !opts.url || String(opts.url).indexOf('vendasCaixa/save') < 0) return;
        if (!(window.PDV_AUTO_FATURANDO || window.PDV_WS_TAB === 'auto')) return;
        try {
          var d = opts.data;
          if (typeof d === 'string') return;
          if (d && d.venda) {
            if (typeof d.venda === 'string') {
              var v = JSON.parse(d.venda);
              v.codigo_comanda = 0;
              v.pedido_local = false;
              if (v.itens) v.itens.forEach(function (it) { it.itemPedido = null; it.item_pedido = null; });
              d.venda = JSON.stringify(v);
            } else if (typeof d.venda === 'object') {
              d.venda.codigo_comanda = 0;
              d.venda.pedido_local = false;
              if (d.venda.itens) d.venda.itens.forEach(function (it) { it.itemPedido = null; it.item_pedido = null; });
            }
          }
        } catch (e) {}
      });
    }


    $(document).ajaxSuccess(function (e, xhr, settings) {
      try {
        if (!settings || !settings.url || String(settings.url).indexOf('vendasCaixa/save') < 0) return;
        if (window.PDV_AUTO_FATURANDO) {
          var idA = window.PDV_AUTO_FATURANDO;
          window.PDV_AUTO_FATURANDO = null;
          $.ajax({
            url: base() + 'pedidos/pdvFinalizarAuto/' + idA,
            method: 'GET',
            dataType: 'json'
          }).always(function () {
            try { loadLista('auto'); } catch (e2) {}
            try { refreshContagens(); } catch (e2) {}
            try { $('#pdv-deliv-detail').html(''); } catch (e2) {}
          });
        }
        if (window.PDV_QR_FATURANDO) {
          var idQ = window.PDV_QR_FATURANDO;
          window.PDV_QR_FATURANDO = null;
          $.ajax({
            url: base() + 'pedidos/pdvFinalizarQr/' + idQ,
            method: 'GET',
            dataType: 'json'
          }).always(function () {
            try { loadLista('qrcode'); } catch (e2) {}
            try { refreshContagens(); } catch (e2) {}
            try { $('#pdv-deliv-detail').html(''); } catch (e2) {}
          });
        }
      } catch (err) {}
    });


    var origShow = window.pdvWsShowLocalDetail;
    window.pdvWsShowLocalDetail = function (id, tab) {
      var t = window.PDV_WS_TAB || tab;
      if (t === 'qrcode' || t === 'auto') return;
      if (typeof origShow === 'function') return origShow.apply(this, arguments);
    };


    function wrapApontarFns() {
      if (!window.__pdvApontarQrWrapped) {
        window.__pdvApontarQrOrig = window.pdvWsApontarLocal;
        window.__pdvApontarCmd3Orig = window.apontarComanda3;
        window.__pdvApontarQrWrapped = true;
      }
      window.pdvWsApontarLocal = function (id, tab) {
        var t = window.PDV_WS_TAB || tab;
        if (t === 'qrcode' || t === 'auto') {
          apontarId(id);
          return;
        }
        if (typeof window.__pdvApontarQrOrig === 'function') {
          return window.__pdvApontarQrOrig.apply(this, arguments);
        }
      };
      window.apontarComanda3 = function (cod) {
        var t = window.PDV_WS_TAB;
        if (t === 'qrcode' || t === 'auto') {
          var id = cod;
          var sel = $('#pdv-deliv-list .pdv-deliv-item.active, #pdv-deliv-list .pdv-deliv-item.selected').first();
          if (sel.length) id = sel.data('local-id') || sel.data('id') || id;
          apontarId(id);
          return;
        }
        if (typeof window.__pdvApontarCmd3Orig === 'function') {
          return window.__pdvApontarCmd3Orig.apply(this, arguments);
        }
      };
    }
    wrapApontarFns();
    setInterval(wrapApontarFns, 1000);

    document.addEventListener('click', function (e) {
      var t = window.PDV_WS_TAB;
      if (t !== 'qrcode' && t !== 'auto') return;
      var el = e.target && e.target.closest ? e.target.closest('button, a') : null;
      if (!el) return;
      var txt = (el.textContent || '').toLowerCase();
      var onclick = (el.getAttribute && el.getAttribute('onclick')) || '';
      if (txt.indexOf('apontar') === -1 && onclick.indexOf('pdvWsApontarLocal') === -1 && onclick.indexOf('apontarComanda') === -1) return;
      e.preventDefault();
      e.stopPropagation();
      if (e.stopImmediatePropagation) e.stopImmediatePropagation();
      var id = el.getAttribute('data-id') || el.getAttribute('data-local-id');
      if (!id && onclick) {
        var m = onclick.match(/pdvWsApontarLocal\(\s*(\d+)/);
        if (m) id = m[1];
      }
      if (!id) {
        var sel = document.querySelector('#pdv-deliv-list .pdv-deliv-item.active, #pdv-deliv-list .pdv-deliv-item.selected');
        if (sel) id = sel.getAttribute('data-local-id') || sel.getAttribute('data-id');
      }
      if (id) apontarId(id);
    }, true);


    var origApontarLocal = window.pdvWsApontarLocal;
    window.pdvWsApontarLocal = function (id, tab) {
      var t = tab || window.PDV_WS_TAB;
      if (t === 'qrcode' || t === 'auto') {
        apontarId(id);
        return;
      }
      if (typeof origApontarLocal === 'function') return origApontarLocal.apply(this, arguments);
    };

    setInterval(hideIndicarMesa, 400);
    setTimeout(hookRefresh, 800);
    $('#btn-pdv-autoatendimento').hide();

    refreshContagens();
    setInterval(refreshContagens, 20000);

    $(document).on('click', '#btn-pdv-comanda-mesa', function () {
      setTimeout(function () { showLocalTabs(); refreshContagens(); }, 80);
    });

    $(document).on('click', '#pdv-ws-tabs-local .pdv-ws-tab', function (e) {
      var tab = $(this).data('tab');
      if (tab === 'qrcode' || tab === 'auto') {
        e.preventDefault();
        e.stopImmediatePropagation();
        activate(tab);
      } else if (tab === 'comanda') {
        setTimeout(function () { activate('comanda'); }, 0);
      }
    });

    $(document).on('click', '#pdv-deliv-list .pdv-deliv-item', function (e) {
      var tab = $(this).data('tab') || window.PDV_WS_TAB;
      var id = $(this).data('local-id') || $(this).data('id');
      if ((tab !== 'qrcode' && tab !== 'auto') || !id) return;
      e.preventDefault();
      e.stopImmediatePropagation();
      var $d = $('#pdv-deliv-detail');
      $d.html('<div style="padding:12px;">Carregando...</div>');
      $.getJSON(base() + 'pedidos/pdvDetalheAuto/' + id + (tab==='auto'?'?tipo=auto':(tab==='qrcode'?'?tipo=qrcode':'')))
        .done(function (p) {
          var tituloDet;
          if (tab === 'auto') {
            tituloDet = 'Senha ' + String(p.comanda || p.id).replace(/^AA-/i, '');
          } else {
            var rawD = String(p.mesa_nome || p.mesa_ref || p.mesa_id || p.id || '');
            rawD = rawD.replace(/^\s*mesa\s+/i, '').trim();
            tituloDet = 'MESA ' + String(rawD || p.id).toUpperCase();
          }
          var html = '<div class="pdv-deliv-detail-box"><h5>' + tituloDet + '</h5>';
          html += '<div class="line">Total: <strong>R$ ' + Number(p.valor_total || 0).toFixed(2).replace('.', ',') + '</strong></div>';
          html += '<div class="itens">';
          (p.itens || []).forEach(function (it) {
            html += '<div class="item-row">' + it.quantidade + 'x ' + it.nome +
              ' <span>R$ ' + Number(it.subtotal || 0).toFixed(2).replace('.', ',') + '</span></div>';
          });
          html += '</div><div class="acts">';
          html += '<button type="button" class="ap" id="pdv-mod-apontar" data-id="' + p.id + '">Apontar no caixa</button> ';
          var jaImp = !!(p.impresso || p.imprimir);
          html += '<button type="button" class="im ' + (jaImp ? 'im-printed' : 'im-new') + '" id="pdv-mod-imprimir" data-id="' + p.id + '" data-impresso="' + (jaImp ? '1' : '0') + '">Imprimir</button>';
          html += '</div></div>';
          $d.html(html);
          hideIndicarMesa();
        })
        .fail(function () {
          $d.html('<div style="color:#F64E60;padding:12px;">Falha ao abrir pedido.</div>');
        });
    });


    $(document).on('click', '#pdv-mod-imprimir, .pdv-deliv-detail-box .im', function (e) {
      var t = window.PDV_WS_TAB;
      if (t !== 'qrcode' && t !== 'auto') return;
      e.preventDefault();
      e.stopImmediatePropagation();
      var id = $(this).data('id');
      if (!id) return;
      var $btn = $(this);
      function marcarVermelho(){
        $btn.removeClass('im-new').addClass('im-printed').attr('data-impresso','1');
        $.get(base() + 'pedidos/pdvMarcarImpresso/' + id);
      }
      if (typeof window.pdvWsImprimirLocal === 'function') {
        window.pdvWsImprimirLocal(id);
        marcarVermelho();
        return;
      }
      if (typeof window.QzPdv !== 'undefined' && QzPdv.printRawUrl) {
        var tipo = (window.PDV_WS_TAB === 'auto') ? '&tipo=auto' : (window.PDV_WS_TAB === 'qrcode' ? '&tipo=qrcode' : '');
        var ret = QzPdv.printRawUrl(base() + 'pedidos/imprimirEscPosPdv/' + id + '?raw=1' + tipo);
        if (ret && typeof ret.then === 'function') {
          ret.then(marcarVermelho).catch(marcarVermelho);
        } else {
          marcarVermelho();
        }
        return;
      }
      var tipo2 = (window.PDV_WS_TAB === 'auto') ? '&tipo=auto' : (window.PDV_WS_TAB === 'qrcode' ? '&tipo=qrcode' : '');
      window.open(base() + 'pedidos/imprimirEscPosPdv/' + id + '?raw=1' + tipo2, '_blank');
      marcarVermelho();
    });

    $(document).on('click', '#pdv-mod-apontar, #pdv-ws-btn-apontar, .pdv-deliv-detail-box .ap', function (e) {
      var t = window.PDV_WS_TAB;
      if (t !== 'qrcode' && t !== 'auto') return;
      e.preventDefault();
      e.stopImmediatePropagation();
      var id = $(this).data('id') || $(this).data('local-id') || $('#pdv-deliv-detail').data('id');
      if (!id) {
        var sel = $('#pdv-deliv-list .pdv-deliv-item.active, #pdv-deliv-list .pdv-deliv-item.selected').first();
        id = sel.data('local-id') || sel.data('id');
      }
      apontarId(id);
    });
  });
})(window, window.jQuery);


/* Busca separada por controle: Comanda / QRCode / AutoAtendimento */
(function (window, $) {
  if (!$) return;

  function tabAtual() {
    return window.PDV_WS_TAB || 'delivery';
  }

  function garantirCampos() {
    var $host = $('#pdv-deliv-workspace .pdv-deliv-ws-search').first();
    if (!$host.length) return;
    if (!$host.hasClass('pdv-busca-row')) {
      $host.addClass('pdv-busca-row').attr('id', 'pdv-busca-row-delivery');
      $host.find('#pdv-deliv-busca').attr('placeholder', 'Nº do pedido delivery...');
    }
    if (!$('#pdv-busca-row-comanda').length) {
      $host.after(
        '<div class="pdv-deliv-ws-search pdv-busca-row" id="pdv-busca-row-comanda" style="display:none;">' +
          '<input type="text" id="pdv-cmd-busca" class="form-control" placeholder="Nº da comanda..." autocomplete="off">' +
          '<button type="button" id="pdv-cmd-btn-buscar" class="pdv-deliv-btn-busca">Buscar</button>' +
        '</div>' +
        '<div class="pdv-deliv-ws-search pdv-busca-row" id="pdv-busca-row-qrcode" style="display:none;">' +
          '<input type="text" id="pdv-qr-busca" class="form-control" placeholder="Nº da mesa / QRCode..." autocomplete="off">' +
          '<button type="button" id="pdv-qr-btn-buscar" class="pdv-deliv-btn-busca">Buscar</button>' +
        '</div>' +
        '<div class="pdv-deliv-ws-search pdv-busca-row" id="pdv-busca-row-auto" style="display:none;">' +
          '<input type="text" id="pdv-sen-busca" class="form-control" placeholder="Nº da senha / autoatendimento..." autocomplete="off">' +
          '<button type="button" id="pdv-sen-btn-buscar" class="pdv-deliv-btn-busca">Buscar</button>' +
        '</div>'
      );
    }
  }

  function mostrarCampo() {
    garantirCampos();
    var t = tabAtual();
    var map = {
      delivery: 'pdv-busca-row-delivery',
      comanda: 'pdv-busca-row-comanda',
      qrcode: 'pdv-busca-row-qrcode',
      auto: 'pdv-busca-row-auto'
    };
    $('.pdv-busca-row').hide();
    var id = map[t] || 'pdv-busca-row-delivery';
    $('#' + id).show();
    setTimeout(function () {
      $('#' + id + ' input').trigger('focus');
    }, 80);
  }

  function queryAtual() {
    var t = tabAtual();
    var sel = '#pdv-deliv-busca';
    if (t === 'comanda') sel = '#pdv-cmd-busca';
    else if (t === 'qrcode') sel = '#pdv-qr-busca';
    else if (t === 'auto') sel = '#pdv-sen-busca';
    return ($(sel).val() || '').toString().trim().toLowerCase().replace(/^#/, '');
  }

  function textoItem($el) {
    return (($el.text() || '') + ' ' + ($el.data('local-id') || '') + ' ' + ($el.data('id') || '')).toLowerCase();
  }

  function itemCombina($el, q, t) {
    if (!q) return true;
    var txt = textoItem($el);
    if (t === 'comanda') {
      return txt.indexOf('comanda') >= 0 && (txt.indexOf(q) >= 0);
    }
    if (t === 'qrcode') {
      return (txt.indexOf('mesa') >= 0 || txt.indexOf('qr') >= 0 || true) && txt.indexOf(q) >= 0;
    }
    if (t === 'auto') {
      return txt.indexOf(q) >= 0;
    }
    return txt.indexOf(q) >= 0;
  }

  function aplicarFiltro() {
    var t = tabAtual();
    if (t === 'delivery') return;
    var q = queryAtual();
    var $itens = $('#pdv-deliv-list .pdv-deliv-item');
    if (!$itens.length) return;
    if (!q) {
      $itens.show();
      $('#pdv-busca-vazio').remove();
      return;
    }
    var vis = 0;
    var $first = null;
    $itens.each(function () {
      var $el = $(this);
      var ok = itemCombina($el, q, t);
      $el.toggle(ok);
      if (ok) {
        vis++;
        if (!$first) $first = $el;
      }
    });
    $('#pdv-busca-vazio').remove();
    if (!vis) {
      var lbl = t === 'comanda' ? 'comanda' : (t === 'qrcode' ? 'QRCode / mesa' : 'senha de autoatendimento');
      $('#pdv-deliv-list').append(
        '<div id="pdv-busca-vazio" class="pdv-deliv-detail-empty">Nenhum resultado para "' + q + '" neste controle (' + lbl + ').</div>'
      );
      return;
    }
    if (vis === 1 && $first) {
      $first.trigger('click');
    }
  }

  function buscarAgora() {
    var t = tabAtual();
    if (t === 'delivery') {
      if (typeof window.pdvDelivRefresh === 'function') window.pdvDelivRefresh();
      var cod = ($('#pdv-deliv-busca').val() || '').toString().trim();
      if (cod && typeof window.pdvDelivShowDetail === 'function') {
        setTimeout(function () { window.pdvDelivShowDetail(cod); }, 280);
      }
      return;
    }
    if (typeof window.pdvWsRefresh === 'function') window.pdvWsRefresh();
    setTimeout(aplicarFiltro, 350);
  }

  var origBuscar = window.pdvDelivBuscar;
  window.pdvDelivBuscar = function () {
    buscarAgora();
  };

  $(function () {
    garantirCampos();
    mostrarCampo();

    $(document).on('click', '#pdv-ws-tabs-local .pdv-ws-tab, #pdv-ws-tabs-deliv .pdv-ws-tab, #btn-pdv-comanda-mesa, #btn-pdv-delivery', function () {
      setTimeout(mostrarCampo, 60);
    });

    $(document).on('click', '#pdv-cmd-btn-buscar, #pdv-qr-btn-buscar, #pdv-sen-btn-buscar', function (e) {
      e.preventDefault();
      buscarAgora();
    });

    $(document).on('keydown', '#pdv-cmd-busca, #pdv-qr-busca, #pdv-sen-busca', function (e) {
      if (e.key === 'Enter' || e.keyCode === 13) {
        e.preventDefault();
        buscarAgora();
      }
    });

    var box = document.getElementById('pdv-deliv-list');
    if (box && window.MutationObserver) {
      new MutationObserver(function () {
        if (tabAtual() !== 'delivery' && queryAtual()) aplicarFiltro();
      }).observe(box, { childList: true });
    }
  });
})(window, window.jQuery);
