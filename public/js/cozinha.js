var TELA = 0;
var ULTIMO_ITEM = null;
var COZINHA_PRIORIDADE = 0;
var COZINHA_LARGURA = 2;

$(function () {
	TELA = $('#tela').val() || 0;
	console.log('TELA ativa:', TELA);

	setTimeout(function () {
		buscar(function (res) {
			if (res !== false) montaHtml(res);
		});
	}, 400);

	setInterval(function () {
		$('.progresso').css('display', 'block');
		buscar(function (res) {
			if (res !== false) montaHtml(res);
			$('.progresso').css('display', 'none');
		});
	}, 5000);
});

function buscar(call) {
	$.get(path + 'controleCozinha/buscar', { tela: TELA })
		.done(function (data) {
			console.log('Resposta buscar:', data);
			call(data);
		})
		.fail(function (err) {
			console.log('Erro buscar:', err);
			call(false);
		});
}

function montaHtml(data) {
	var obj = [];
	var contDeliveryGlobal = null;
	var contComandaGlobal = null;
	var prioridade = 0;
	var larguraCard = 2;

	try {
		if (Array.isArray(data)) {
			obj = data;
		} else if (data && typeof data === 'object') {
			obj = data.itens || data.data || [];
			if (typeof data.contDelivery !== 'undefined') contDeliveryGlobal = data.contDelivery;
			if (typeof data.contComanda !== 'undefined') contComandaGlobal = data.contComanda;
			if (typeof data.prioridade !== 'undefined') prioridade = parseInt(data.prioridade, 10) || 0;
			if (typeof data.largura_card !== 'undefined') larguraCard = parseInt(data.largura_card, 10) || 2;
		}
	} catch (e) {
		console.log('montaHtml parse error', e);
		obj = [];
	}

	COZINHA_PRIORIDADE = prioridade;
	COZINHA_LARGURA = larguraCard;

	var html = '';
	var contDelivery = 0;
	var contComanda = 0;

	if (!obj || !obj.length) {
		$('#itens').html('');
		$('#contDelivery').html(contDeliveryGlobal !== null ? contDeliveryGlobal : 0);
		$('#contComanda').html(contComandaGlobal !== null ? contComandaGlobal : 0);
		$('#sem-itens').css('display', 'block');
		return;
	}

	$('#sem-itens').css('display', 'none');

	for (var idx = 0; idx < obj.length; idx++) {
		var v = obj[idx];
		var isPrioritario = prioridade > 0 && idx < prioridade;

		try {
			// Card agrupado (comanda por lote ou delivery agrupado)
			if (v && (v.agrupado == 1 || v.agrupado === true || v.agrupado === '1')) {
				if (v.tipo === 'comanda') contComanda++;
				else contDelivery++;
				html += criaDivPedido(v, isPrioritario);
				continue;
			}

			// Item individual
			var comanda = (v.comanda !== undefined && v.comanda !== null) ? v.comanda : null;
			if (comanda === null || comanda === '') contDelivery++;
			else contComanda++;

			var nome = '';
			if (v.produto && v.produto.nome) nome = v.produto.nome;
			else if (v.produto && v.produto.produto && v.produto.produto.nome) nome = v.produto.produto.nome;
			else if (v.nome) nome = v.nome;

			html += criaDivItem(
				comanda,
				nome,
				v.quantidade,
				v.data || '',
				v.id,
				v.adicionais || '',
				v.saboresPizza || '',
				v.tamanhoPizza || false,
				v.pedido_id,
				v.observacao || '',
				v.cor || 'white',
				v.mesa || '',
				isPrioritario
			);
		} catch (eItem) {
			console.log('erro card', eItem, v);
		}
	}

	$('#contDelivery').html(contDeliveryGlobal !== null ? contDeliveryGlobal : contDelivery);
	$('#contComanda').html(contComandaGlobal !== null ? contComandaGlobal : contComanda);
	$('#itens').html(html);
}

function colClassPorLargura(largura, isPrioritario) {
	var map = {
		1: 'col-6 col-sm-4 col-md-3 col-lg-2',
		2: 'col-6 col-sm-4 col-md-3 col-lg-3',
		3: 'col-6 col-sm-4 col-md-4 col-lg-3',
		4: 'col-12 col-sm-6 col-md-4 col-lg-4',
		5: 'col-12 col-sm-6 col-md-6 col-lg-4'
	};
	var mapP = {
		1: 'col-6 col-sm-4 col-md-4 col-lg-3',
		2: 'col-6 col-sm-6 col-md-4 col-lg-4',
		3: 'col-12 col-sm-6 col-md-6 col-lg-4',
		4: 'col-12 col-sm-6 col-md-6 col-lg-5',
		5: 'col-12 col-sm-12 col-md-6 col-lg-6'
	};
	if (isPrioritario) return mapP[largura] || mapP[2];
	return map[largura] || map[2];
}

function criaDivItem(comanda, nome, quantidade, data, item_id, adicionais,
	saboresPizza, tamanhoPizza, pedidoId, obs, cor, mesa, isPrioritario) {

	var tipoData = (comanda !== null && comanda !== '') ? 'comanda' : 'delivery';
	var corClass = 'cor-white';
	if (cor === 'yellow') corClass = 'cor-yellow';
	if (cor === 'red') corClass = 'cor-red';
	if (isPrioritario) corClass += ' card-prioritario';

	var col = colClassPorLargura(COZINHA_LARGURA || 2, isPrioritario);
	var html = '<div class="' + col + '" id="item-card-' + item_id + '">';
	html += '<div class="item-card ' + corClass + '" data-tipo="' + tipoData + '">';

	html += '<div class="item-header">';
	if (isPrioritario) html += '<span class="badge-prioridade">PRIORITÁRIO</span> ';
	if (tipoData === 'comanda') {
		html += 'COMANDA <strong class="text-success">' + (comanda || '') + '</strong>';
		if (mesa) html += ' | <span class="text-info">' + mesa + '</span>';
	} else {
		html += 'DELIVERY #' + (pedidoId || '');
	}
	html += '</div>';

	html += '<div class="item-body">';
	html += '<h6 style="font-size:10px;color:#B5B5C3;margin-bottom:4px;">' + (data || '') + '</h6>';
	html += '<h6>Item: <strong>' + (nome || '') + '</strong>';
	if (tamanhoPizza) {
		html += ' <span class="badge badge-danger" style="font-size:9px;">' + tamanhoPizza + '</span>';
	}
	html += '</h6>';
	if (saboresPizza) html += '<h6>Sabores: <strong>' + saboresPizza + '</strong></h6>';
	html += '<h6>Qtd: <strong style="font-size:14px;">' + quantidade + '</strong></h6>';
	if (adicionais) html += '<h6>Adic: <strong>' + adicionais + '</strong></h6>';
	if (obs && obs !== 'null') html += '<h6>Obs: <strong class="text-danger">' + obs + '</strong></h6>';
	html += '</div>';

	var ehDel = (tipoData === 'delivery') ? 'true' : 'false';
	html += '<div class="item-footer">';
	html += '<a onclick="pronto(' + item_id + ', ' + ehDel + ')" class="btn btn-success btn-block">';
	html += '<i class="la la-check"></i> ITEM PRONTO</a>';
	html += '</div>';

	html += '</div></div>';
	return html;
}

function criaDivPedido(pedido, isPrioritario) {
	var corClass = 'cor-white';
	if (pedido.cor === 'yellow') corClass = 'cor-yellow';
	if (pedido.cor === 'red') corClass = 'cor-red';
	if (isPrioritario) corClass += ' card-prioritario';

	var tipoCard = pedido.tipo || 'delivery';
	var col = colClassPorLargura(COZINHA_LARGURA || 2, isPrioritario);
	var cardId = 'pedido-card-' + (pedido.pedido_id || '0') + '-' + (pedido.lote || '0');
	var html = '<div class="' + col + '" id="' + cardId + '">';
	html += '<div class="item-card ' + corClass + '" data-tipo="' + tipoCard + '">';

	html += '<div class="item-header">';
	if (isPrioritario) html += '<span class="badge-prioridade">PRIORITÁRIO</span> ';
	if (tipoCard === 'comanda') {
		html += 'COMANDA <strong class="text-success">' + (pedido.comanda || '') + '</strong>';
		if (pedido.mesa) html += ' | <span class="text-info">' + pedido.mesa + '</span>';
	} else {
		html += 'DELIVERY #' + (pedido.pedido_id || '');
		if (pedido.cliente) html += '<br><span style="font-size:11px;">' + pedido.cliente + '</span>';
	}
	html += '</div>';

	html += '<div class="item-body">';
	html += '<h6 style="font-size:10px;color:#B5B5C3;margin-bottom:6px;">' + (pedido.data || '') + '</h6>';

	var ids = [];
	var itens = pedido.itens || [];
	for (var i = 0; i < itens.length; i++) {
		var item = itens[i];
		if (item.id) ids.push(item.id);
		html += '<div style="border-bottom:1px solid #eee;padding:4px 0;margin-bottom:4px;">';
		html += '<h6 style="margin:0;"><strong>' + (item.quantidade || '') + 'x</strong> ' + (item.nome || '') + '</h6>';
		if (item.tamanhoPizza) html += '<h6 style="margin:0;font-size:11px;">Tam: ' + item.tamanhoPizza + '</h6>';
		if (item.saboresPizza) html += '<h6 style="margin:0;font-size:11px;">Sabores: ' + item.saboresPizza + '</h6>';
		if (item.adicionais) html += '<h6 style="margin:0;font-size:11px;">Adic: ' + item.adicionais + '</h6>';
		if (item.observacao && item.observacao !== 'null') {
			html += '<h6 style="margin:0;font-size:11px;" class="text-danger">Obs: ' + item.observacao + '</h6>';
		}
		html += '</div>';
	}
	if (pedido.observacao) {
		html += '<h6 class="text-danger">Obs: <strong>' + pedido.observacao + '</strong></h6>';
	}
	html += '</div>';

	html += '<div class="item-footer">';
	html += '<a href="javascript:void(0)" onclick="prontoPedido(' + (pedido.pedido_id || 0) + ', \'' + tipoCard + '\', \'' + ids.join(',') + '\')" class="btn btn-success btn-block">';
	html += '<i class="la la-check"></i> PEDIDO PRONTO</a>';
	html += '</div>';

	html += '</div></div>';
	return html;
}

function pronto(id, ehDelivery) {
	$.get(path + 'controleCozinha/concluido', {
		id: id,
		ehDelivery: ehDelivery ? 1 : 0
	}).done(function () {
		ULTIMO_ITEM = { id: id, ehDelivery: ehDelivery ? 1 : 0 };
		$('#item-card-' + id).fadeOut(150, function () {
			$(this).remove();
		});
		setTimeout(function () {
			buscar(function (res) { if (res !== false) montaHtml(res); });
		}, 300);
	}).fail(function (err) {
		console.log(err);
		alert('Erro ao marcar como pronto');
	});
}

function prontoPedido(pedidoId, tipo, itemIds) {
	tipo = tipo || 'delivery';
	itemIds = itemIds || '';
	$.get(path + 'controleCozinha/concluidoPedido', {
		pedido_id: pedidoId,
		tipo: tipo,
		ehDelivery: (tipo === 'delivery' ? 1 : 0),
		item_ids: itemIds
	}).done(function () {
		ULTIMO_ITEM = { pedido_id: pedidoId, ehDelivery: (tipo === 'delivery' ? 1 : 0), tipo: tipo };
		$('[id^="pedido-card-' + pedidoId + '"]').fadeOut(150, function () {
			$(this).remove();
		});
		setTimeout(function () {
			buscar(function (res) { if (res !== false) montaHtml(res); });
		}, 300);
	}).fail(function (err) {
		console.log(err);
		alert('Erro ao marcar pedido como pronto');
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
			buscar(function (res) { if (res !== false) montaHtml(res); });
		})
		.fail(function (err) {
			console.log(err);
			alert('Erro ao desfazer');
		});
}

function atualizarContadores() {
	// mantido por compatibilidade
}
