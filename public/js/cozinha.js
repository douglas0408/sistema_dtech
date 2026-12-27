var TELA = 0;
var ULTIMO_ITEM = null;
var ULTIMA_LISTA = [];
var POLLS_VAZIOS = 0;

$(function () {
	TELA = $('#tela').val();
	if (!TELA) TELA = 0;

	setTimeout(function () {
		buscar(function (res) {
			if (res !== false) montaHtml(res);
		});
	}, 400);

	setInterval(function () {
		buscar(function (res) {
			if (res !== false) montaHtml(res);
		});
	}, 5000);
});

function buscar(call) {
	$.get(path + 'controleCozinha/buscar', { tela: TELA })
		.done(function (data) {
			// Resposta de debug antiga: ignora e mantém lista
			if (data && data._debug) {
				call(ULTIMA_LISTA.slice());
				return;
			}

			// Garante array
			var lista = [];
			if (Array.isArray(data)) {
				lista = data;
			} else if (data && Array.isArray(data.dados)) {
				lista = data.dados;
			}

			// Se veio vazio mas tínhamos itens, tolera 1 ciclo (evita sumir por falha transitória)
			if (lista.length === 0 && ULTIMA_LISTA.length > 0) {
				POLLS_VAZIOS++;
				if (POLLS_VAZIOS < 2) {
					call(ULTIMA_LISTA.slice());
					return;
				}
			} else {
				POLLS_VAZIOS = 0;
			}

			ULTIMA_LISTA = lista;
			call(lista);
		})
		.fail(function () {
			// Em erro de rede, mantém o que está na tela
			call(ULTIMA_LISTA.slice());
		});
}

function pronto(id, ehDelivery) {
	if (!id) return;
	// Remove da lista local imediatamente e marca no servidor
	ULTIMA_LISTA = ULTIMA_LISTA.filter(function (v) {
		if (v && v.agrupado) return true;
		return String(v.id) !== String(id);
	});

	$.get(path + 'controleCozinha/concluido', {
		id: id,
		ehDelivery: ehDelivery ? 1 : 0
	})
		.done(function () {
			ULTIMO_ITEM = { id: id, ehDelivery: ehDelivery ? 1 : 0 };
			$('#item-card-' + id).fadeOut(150, function () {
				$(this).remove();
				atualizarContadores();
			});
		})
		.fail(function (err) {
			console.log(err);
		});
}

function prontoPedido(pedidoId) {
	if (!pedidoId) return;
	ULTIMA_LISTA = ULTIMA_LISTA.filter(function (v) {
		return !(v && v.agrupado && String(v.pedido_id) === String(pedidoId));
	});

	$.get(path + 'controleCozinha/concluidoPedido', { pedido_id: pedidoId })
		.done(function () {
			ULTIMO_ITEM = { pedido_id: pedidoId, ehDelivery: 1 };
			$('#pedido-card-' + pedidoId).fadeOut(150, function () {
				$(this).remove();
				atualizarContadores();
			});
		})
		.fail(function (err) {
			console.log(err);
		});
}

function desfazerUltimo() {
	if (!ULTIMO_ITEM) {
		alert('Nenhum item recente para desfazer');
		return;
	}
	$.get(path + 'controleCozinha/desfazer', ULTIMO_ITEM)
		.done(function () {
			ULTIMO_ITEM = null;
			POLLS_VAZIOS = 0;
			buscar(function (res) {
				if (res !== false) montaHtml(res);
			});
		})
		.fail(function (err) {
			console.log(err);
			alert('Erro ao desfazer.');
		});
}

function montaHtml(obj) {

if (!document.getElementById('css-prioritario')) {
	var st = document.createElement('style');
	st.id = 'css-prioritario';
	st.innerHTML = '.item-card.pedido-prioritario{border:2.5px solid #F64E60 !important;box-shadow:0 0 0 3px rgba(246,78,96,.18),0 4px 12px rgba(246,78,96,.12) !important;} .item-card.pedido-prioritario .item-header{background:#FFE2E5 !important;color:#F64E60 !important;font-weight:800;}';
	document.head.appendChild(st);
}

	var html = '';
	var contDelivery = 0;
	var contComanda = 0;

	if (!obj || !obj.length) {
		window.__COZINHA_HTML = '';
		$('#itens').html('');
		$('#contDelivery').html(0);
		$('#contComanda').html(0);
		$('#sem-itens').show();
		return;
	}

	$('#sem-itens').hide();

	obj.forEach(function (v) {
		if (!v) return;

		// Pedido delivery AGRUPADO
		if (v.agrupado == 1 || v.agrupado === true || v.agrupado === '1') {
			if (v.tipo === 'comanda' || v.tipo === 'cancelamento') { contComanda++; } else { contDelivery++; }
			html += criaDivPedido(v);
			return;
		}

		var isDelivery = (v.comanda === null || v.comanda === undefined || v.comanda === '' || v.eh_delivery == 1);
		if (isDelivery) contDelivery++;
		else contComanda++;

		var nome = '';
		if (v.nome_produto) {
			nome = v.nome_produto;
		} else if (v.produto) {
			nome = v.produto.nome || '';
			if (!nome && v.produto.produto) nome = v.produto.produto.nome || '';
		}

		window.__itemPrioritario = (v.prioritario == 1 || v.prioritario === true || v.prioritario === "1");
		html += criaDivItem(
			isDelivery ? null : v.comanda,
			nome,
			v.quantidade,
			v.data,
			v.id,
			v.adicionais || '',
			v.saboresPizza || '',
			v.tamanhoPizza || false,
			v.pedido_id,
			v.observacao,
			v.cor,
			v.mesa
		);
	});

	$('#contDelivery').html(contDelivery);
	$('#contComanda').html(contComanda);
	if (window.__COZINHA_HTML === html && document.getElementById('itens') && document.getElementById('itens').children.length) {
		return;
	}
	window.__COZINHA_HTML = html;
	var y = window.pageYOffset || document.documentElement.scrollTop || 0;
	$('#itens').html(html);
	window.scrollTo(0, y);
	$('.progresso').css('display', 'none');
}

function atualizarContadores() {
	var delivery = 0;
	var comanda = 0;
	$('.item-card').each(function () {
		if ($(this).data('tipo') === 'delivery') delivery++;
		else comanda++;
	});
	$('#contDelivery').html(delivery);
	$('#contComanda').html(comanda);
	if (delivery + comanda === 0) $('#sem-itens').show();
}

function criaDivItem(comanda, nome, quantidade, data, item_id, adicionais,
	saboresPizza, tamanhoPizza, pedidoId, obs, cor, mesa) {

	var tipo = comanda != null ? 'COMANDA' : 'DELIVERY #' + pedidoId;
	var tipoData = comanda != null ? 'comanda' : 'delivery';
	var corClass = 'cor-white';
	if (cor === 'yellow') corClass = 'cor-yellow';
	if (cor === 'red') corClass = 'cor-red';

	var html = '<div class="col-6 col-sm-4 col-md-3 col-xl-2" id="item-card-' + item_id + '">';
	var priorClass = (window.__itemPrioritario ? ' pedido-prioritario' : '');
	window.__itemPrioritario = false;
	html += '<div class="item-card ' + corClass + priorClass + '" data-tipo="' + tipoData + '">';
	html += '<div class="item-header">' + tipo;
	if (comanda != null) html += ' <strong class="text-success">' + comanda + '</strong>';
	if (mesa) html += ' | <span class="text-info">' + mesa + '</span>';
	html += '</div><div class="item-body">';
	html += '<h6 style="font-size:10px;color:#B5B5C3;margin-bottom:4px;">' + (data || '') + '</h6>';
	html += '<h6>Item: <strong>' + (nome || '') + '</strong>';
	if (tamanhoPizza) html += ' <span class="badge badge-danger" style="font-size:9px;">' + tamanhoPizza + '</span>';
	html += '</h6>';
	if (saboresPizza) html += '<h6>Sabores: <strong>' + saboresPizza + '</strong></h6>';
	html += '<h6>Qtd: <strong style="font-size:14px;">' + quantidade + '</strong></h6>';
	if (adicionais) html += '<h6>Adic: <strong>' + adicionais + '</strong></h6>';
	if (obs && obs !== 'null') html += '<h6>Obs: <strong class="text-danger">' + obs + '</strong></h6>';
	html += '</div><div class="item-footer">';
	html += '<a href="javascript:void(0)" onclick="pronto(' + item_id + ', ' + (comanda == null ? 'true' : 'false') + ');return false;" class="kbtn kbtn-pronto">';
	html += 'Pedido pronto</a></div></div></div>';
	return html;
}

function mesaSemPrefixo(mesa) {
	return String(mesa || '').replace(/^\s*mesa\s+/i, '').trim();
}

function criaDivCancelamento(pedido) {
	var id = pedido.cancel_id || pedido.lote_token || '';
	var mesa = mesaSemPrefixo(pedido.mesa);
	var html = '<div class="col-6 col-sm-4 col-md-3 col-xl-2" id="lote-card-' + id + '">';
	html += '<div class="item-card cor-red pedido-prioritario" data-tipo="cancelamento" style="border:2.5px solid #F64E60;">';
	html += '<div class="item-header" style="background:#F64E60;color:#fff;font-weight:800;">CANCELADO';
	html += '<br>COMANDA <strong>' + (pedido.comanda || '') + '</strong>';
	if (mesa) html += ' · Mesa ' + mesa;
	html += '</div><div class="item-body">';
	html += '<h6 style="font-size:10px;color:#B5B5C3;margin-bottom:6px;">' + (pedido.data || '') + '</h6>';
	html += '<h6 class="text-danger" style="font-weight:800;margin:0 0 6px;">NAO PRODUZIR</h6>';
	if (pedido.itens && pedido.itens.length) {
		pedido.itens.forEach(function (item) {
			html += '<div style="border-bottom:1px solid #eee;padding:4px 0;margin-bottom:4px;">';
			html += '<h6 style="margin:0;font-weight:800;"><strong>' + item.quantidade + 'x</strong> ' + (item.nome || '') + '</h6>';
			if (item.adicionais) html += '<h6 style="margin:0;font-size:11px;">' + item.adicionais + '</h6>';
			if (item.observacao && item.observacao !== 'null') {
				html += '<h6 style="margin:0;font-size:11px;" class="text-danger">Obs: ' + item.observacao + '</h6>';
			}
			html += '</div>';
		});
	}
	html += '</div><div class="item-footer">';
	html += '<a href="javascript:void(0)" onclick="cienteCancel(\'' + id + '\');return false;" class="kbtn kbtn-ciente">Ciente</a></div></div></div>';
	return html;
}

function cienteCancel(id) {
	if (!id) return;
	$.get(path + 'controleCozinha/concluido', { id: id })
		.done(function () {
			var el = document.getElementById('lote-card-' + id);
			if (el) {
				$(el).fadeOut(150, function () { $(this).remove(); atualizarContadores(); });
			} else {
				buscar(function (res) { if (res != false) montaHtml(res); });
			}
		})
		.fail(function () { alert('Nao foi possivel confirmar o cancelamento.'); });
}

function jsAttr(s) {
	return String(s == null ? '' : s).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
}

function toggleItemSel(ev, cardKey, itemId, el) {
	if (ev && ev.stopPropagation) ev.stopPropagation();
	window.SEL_PROD = window.SEL_PROD || {};
	if (!window.SEL_PROD[cardKey]) window.SEL_PROD[cardKey] = {};
	var id = String(itemId);
	if (window.SEL_PROD[cardKey][id]) delete window.SEL_PROD[cardKey][id];
	else window.SEL_PROD[cardKey][id] = 1;
	if (el) el.classList.toggle('k-item-sel');
}

function acaoProd(acao, tipo, lote, pedidoId, parteId, cardKey) {
	var ids = [];
	if (acao === 'iniciar' && window.SEL_PROD && window.SEL_PROD[cardKey]) {
		ids = Object.keys(window.SEL_PROD[cardKey]);
	}
	$.get(path + 'controleCozinha/producaoEstado', {
		acao: acao,
		tipo: tipo,
		lote_token: lote || '',
		pedido_id: pedidoId || 0,
		parte_id: parteId || '',
		item_ids: ids.join(',')
	}).done(function (r) {
		if (r && r.ok === false) {
			alert(r.erro || 'Não foi possível atualizar o pedido.');
			return;
		}
		if (window.SEL_PROD) delete window.SEL_PROD[cardKey];
		POLLS_VAZIOS = 0;
		buscar(function (res) { if (res !== false) montaHtml(res); });
	}).fail(function () {
		alert('Não foi possível atualizar o pedido.');
	});
}

function criaDivPedido(pedido) {
	var estado = pedido.estado || 'aguardando';
	var corClass = 'cor-white';
	if (estado === 'iniciado') corClass = 'st-iniciado';
	else if (estado === 'pausado') corClass = 'st-pausado';
	else if (estado === 'pronto') corClass = 'st-pronto';
	else {
		if (pedido.cor === 'yellow') corClass = 'cor-yellow';
		if (pedido.cor === 'red') corClass = 'cor-red';
	}

	var isComanda = (pedido.tipo === 'comanda');
	var parte = pedido.parte_id || '';
	var cardId = isComanda
		? ('lote-card-' + (pedido.lote_token || pedido.pedido_id) + (parte ? ('-' + parte) : ''))
		: ('pedido-card-' + pedido.pedido_id + (parte ? ('-' + parte) : ''));
	var tipoData = isComanda ? 'comanda' : 'delivery';
	var selKey = (pedido.lote_token || ('D' + (pedido.pedido_id || ''))) + '|' + parte;
	var podeSel = estado !== 'pronto';

	var html = '<div class="col-6 col-sm-4 col-md-3 col-xl-2" id="' + cardId + '">';
	var priorClass = (estado === 'aguardando' && (pedido.prioritario == 1 || pedido.prioritario === true || pedido.prioritario === '1')) ? ' pedido-prioritario' : '';
	html += '<div class="item-card ' + corClass + priorClass + '" data-tipo="' + tipoData + '">';

	html += '<div class="item-header">';
	if (pedido.tipo === 'cancelamento') {
		return criaDivCancelamento(pedido);
	}
	if (isComanda) {
		html += 'COMANDA <strong>' + (pedido.comanda || '') + '</strong>';
		var mesaNome = mesaSemPrefixo(pedido.mesa);
		if (mesaNome) html += ' · Mesa ' + mesaNome;
	} else {
		html += 'DELIVERY #' + pedido.pedido_id;
		if (pedido.cliente) html += '<br><span style="font-size:11px;">' + pedido.cliente + '</span>';
	}
	html += '</div>';

	html += '<div class="item-body">';
	html += '<h6 style="font-size:10px;color:#B5B5C3;margin-bottom:6px;">' + (pedido.data || '') + '</h6>';
	if (estado === 'iniciado') html += '<h6 style="margin:0 0 6px;color:#1D4ED8;font-weight:800;">EM PRODUÇÃO</h6>';
	else if (estado === 'pausado') html += '<h6 style="margin:0 0 6px;color:#C2410C;font-weight:800;">PAUSADO</h6>';
	else if (estado === 'pronto') html += '<h6 style="margin:0 0 6px;color:#047857;font-weight:800;">PRONTO</h6>';

	if (pedido.itens && pedido.itens.length) {
		pedido.itens.forEach(function (item) {
			var isRef = (item.eh_reforco == 1 || item.eh_reforco === true || item.eh_reforco === '1');
			var nomeStyle = isRef
				? 'margin:0;font-weight:800;color:#181C32;-webkit-text-stroke:0.35px #FFA800;text-shadow:0 0 1px #FFA800,1px 0 0 #FFA800,-1px 0 0 #FFA800,0 1px 0 #FFA800,0 -1px 0 #FFA800;'
				: 'margin:0;font-weight:400;';
			var marcado = podeSel && window.SEL_PROD && window.SEL_PROD[selKey] && window.SEL_PROD[selKey][String(item.id)];
			var click = podeSel
				? (' onclick="toggleItemSel(event, \'' + jsAttr(selKey) + '\', ' + (item.id || 0) + ', this);return false;"')
				: '';
			html += '<div class="cozinha-item' + (marcado ? ' k-item-sel' : '') + '" style="border-bottom:1px solid #eee;padding:4px 0;margin-bottom:4px;border-radius:6px;"' + click + '>';
			html += '<h6 style="' + nomeStyle + '"><strong>' + item.quantidade + 'x</strong> ' + item.nome;
			if (item.tamanhoPizza) html += ' <span class="badge badge-danger" style="font-size:9px;">' + item.tamanhoPizza + '</span>';
			html += '</h6>';
			if (item.saboresPizza) html += '<h6 style="margin:0;font-size:11px;">Sabores: ' + item.saboresPizza + '</h6>';
			if (item.adicionais) html += '<h6 style="margin:0;font-size:11px;">Adic: ' + item.adicionais + '</h6>';
			if (item.observacao && item.observacao !== 'null') {
				html += '<h6 style="margin:0;font-size:11px;" class="text-danger">Obs: ' + item.observacao + '</h6>';
			}
			html += '</div>';
		});
	}

	if (pedido.observacao && pedido.observacao !== '') {
		html += '<h6 class="text-danger">Obs pedido: <strong>' + pedido.observacao + '</strong></h6>';
	}

	html += '</div>';
	html += '<div class="item-footer">';
	var left = 'Iniciar', acaoL = 'iniciar', clsL = 'kbtn-iniciar';
	if (estado === 'iniciado') { left = 'Pausar'; acaoL = 'pausar'; clsL = 'kbtn-pausar'; }
	else if (estado === 'pronto') { left = 'Reiniciar'; acaoL = 'reiniciar'; clsL = 'kbtn-reiniciar'; }
	var right = estado === 'pronto' ? 'Entregue' : 'Finalizar';
	var acaoR = estado === 'pronto' ? 'entregue' : 'finalizar';
	var clsR = estado === 'pronto' ? 'kbtn-entregue' : 'kbtn-finalizar';
	var arg = "'" + jsAttr(isComanda ? 'comanda' : 'delivery') + "','" + jsAttr(pedido.lote_token || '') + "'," + (pedido.pedido_id || 0) + ",'" + jsAttr(parte) + "','" + jsAttr(selKey) + "'";
	html += '<div class="cozinha-acoes">';
	html += '<a href="javascript:void(0)" onclick="acaoProd(\'' + acaoL + '\',' + arg + ');return false;" class="kbtn ' + clsL + '">' + left + '</a>';
	html += '<a href="javascript:void(0)" onclick="acaoProd(\'' + acaoR + '\',' + arg + ');return false;" class="kbtn ' + clsR + '">' + right + '</a>';
	html += '</div>';
	html += '</div></div></div>';
	return html;
}

function prontoLote(loteToken) {
	if (!loteToken) return;
	$.get(path + 'controleCozinha/concluidoLote', { lote_token: loteToken })
		.done(function () {
			ULTIMO_ITEM = { lote_token: loteToken };
			var el = document.getElementById('lote-card-' + loteToken);
			if (el) {
				$(el).fadeOut(150, function () { $(this).remove(); atualizarContadores(); });
			} else {
				buscar(function (res) { if (res != false) montaHtml(res); });
			}
		})
		.fail(function (err) { console.log(err); });
}
