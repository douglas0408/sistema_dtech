var PDV_DELIVERY_FATURANDO = 0;

// Avisos do PDV somem sozinhos. Perguntas e campos de digitação continuam pedindo resposta.
(function(){
	if(typeof window.swal !== 'function' || window.swal.__pdvAuto) return;
	var orig = window.swal;
	function aviso(cfg){
		var icon = cfg.icon || 'info';
		var timer = (icon === 'error' || icon === 'warning') ? 2200 : 1400;
		var next = {};
		for(var k in cfg){
			if(Object.prototype.hasOwnProperty.call(cfg, k)) next[k] = cfg[k];
		}
		next.buttons = false;
		next.timer = cfg.timer || timer;
		return orig(next);
	}
	function pdvSwal(a, b, c){
		if(a && typeof a === 'object'){
			var pedeTexto = a.content === 'input' || (a.content && typeof a.content === 'object');
			var pedeEscolha = Array.isArray(a.buttons);
			var segura = a.button && a.button.closeModal === false;
			if(pedeTexto || pedeEscolha || segura) return orig(a);
			if(a.buttons === false && a.timer) return orig(a);
			return aviso(a);
		}
		return aviso({
			title: a || '',
			text: (typeof b === 'string') ? b : '',
			icon: (typeof c === 'string') ? c : 'info'
		});
	}
	pdvSwal.close = typeof orig.close === 'function' ? orig.close.bind(orig) : function(){};
	pdvSwal.__pdvAuto = true;
	window.swal = pdvSwal;
})();

// Garante PDV utilizável ao carregar (após devolução / voltar de outra tela)
$(function(){
	try{
		document.body.classList.remove('pdv-modo-pagamento');
		$('#pdv-painel-pagamento').hide();
		$('#pdv-painel-itens').show();
		$('#codBarras').prop('readonly', false).prop('disabled', false).val('');
		$('#pdv-pay-valor').prop('disabled', false);
		if(typeof PDV_FINALIZANDO !== 'undefined') PDV_FINALIZANDO = false;
		setTimeout(function(){
			try{ focarCodigoBarras(); }catch(e){}
			// restaura aviso de troco da venda anterior (10s)
			try{
				var t = parseFloat(sessionStorage.getItem('pdv_ultimo_troco') || '0');
				if(t > 0.009 && typeof pdvMostrarTrocoNoBotao === 'function'){
					pdvMostrarTrocoNoBotao(t, 10);
				}
			}catch(err){}
		}, 250);
	}catch(e){}
});


// Garante que Ctrl+F5 / Cmd+F5 sempre possam recarregar a página
(function(){
	document.addEventListener('keydown', function (e) {
		var isF5 = (e.key === 'F5' || e.keyCode === 116);
		if (isF5 && (e.ctrlKey || e.metaKey)) {
			// não impede o refresh do navegador
			return;
		}
	}, true);
})();


var TOTAL = 0;
var ITENS = [];
var caixaAberto = false;
var PRODUTO = null;
var CLIENTE = null;
var TOTALEMABERTOCLIENTE = null;
var COMANDA = 0;
var VALORBAIRRO = 0;
var VALORACRESCIMO = 0;
var OBSERVACAO = "";
var OBSERVACAOITEM = "";
var DESCONTO = 0;
var LISTAID = 0;
var PDV_VALOR_RECEBIDO = 0;

var VALORPAG1 = 0
var VALORPAG2 = 0
var VALORPAG3 = 0
var TIPOPAG1 = ''
var TIPOPAG2 = ''
var TIPOPAG3 = ''
var PRODUTOS = [];
var CATEGORIAS = [];
var CLIENTES = [];
var ID_COD_BARRAS_BALANCA = 0;
var IMPRIMIR_CUPOM_AUTOMATICO = 0;
var ORCAMENTOID = 0;
var ATALHOS = null;
var FORMAS_PAGAMENTO = [];
var QZ_ATIVO = 0;
var IMPRESSORA_NOME = '';
var IMPRESSORA_MODELO = 80;
var IMPRESSORA_MARCA = 'generica';

$(function () {
	try{
		ATALHOS = JSON.parse($('#ATALHOS').val())
	}catch{}
	try{
		FORMAS_PAGAMENTO = JSON.parse($('#FORMAS_PAGAMENTO').val() || '[]');
		if(!Array.isArray(FORMAS_PAGAMENTO)) FORMAS_PAGAMENTO = [];
	}catch(e){ FORMAS_PAGAMENTO = []; }
	try{
		QZ_ATIVO = parseInt($('#QZ_ATIVO').val() || '0', 10) || 0;
		IMPRESSORA_NOME = ($('#IMPRESSORA_NOME').val() || '').trim();
		IMPRESSORA_MODELO = parseInt($('#IMPRESSORA_MODELO').val() || '80', 10) || 80;
		IMPRESSORA_MARCA = ($('#IMPRESSORA_MARCA').val() || 'generica');
	}catch(e){}

	montaAtalhos();
	setTimeout(function(){ montaAtalhos(); }, 300);
	ID_COD_BARRAS_BALANCA = $('#ID_COD_BARRAS_BALANCA').val();
	IMPRIMIR_CUPOM_AUTOMATICO = $('#IMPRIMIR_CUPOM_AUTOMATICO').val() != null ? $('#IMPRIMIR_CUPOM_AUTOMATICO').val() : false;

	var w = window.innerWidth
	if(w < 900){
		$('#grade').trigger('click')
	}
	
	novaHora();
	novaData();
	$('#codBarras').val('')
	try{
		PRODUTOS = JSON.parse($('#produtos').val())

		console.log(PRODUTOS)
		CATEGORIAS = JSON.parse($('#categorias').val())
		CLIENTES = JSON.parse($('#clientes').val())
	}catch{
		
	}
	let semCertificado = $('#semCertificado').val()
	if(semCertificado){
		swal("Aviso", "Para habilitar o cupom fiscal, realize o upload do certificado digital!!", "warning")
	}

	PDV_VALOR_RECEBIDO = $('#PDV_VALOR_RECEBIDO').val()

	let valor_entrega = $('#valor_entrega').val();

	VALORACRESCIMO = parseFloat(valor_entrega);
	let obs = $('#obs').val();
	if(obs) OBSERVACAO = obs;

	verificaCaixa((v) => {
		console.log(v)
		caixaAberto = v >= 0 ? true : false;
		if(v < 0){
			$('#modal1').modal('show');
		}
	})

	let itensPedido = $('#itens_pedido').val();
	(function(){
		var d = parseInt($('#delivery_id').val(), 10) || 0;
		if(d > 0){
			try{ sessionStorage.setItem('pdv_delivery_id', String(d)); }catch(e){}
			try{ window.PDV_DELIVERY_FATURANDO = d; }catch(e){}
		}
	})();

	//Verifica se os dados estao vindo da comanda
	//Controller Pedido
	if(itensPedido){
		itensPedido = JSON.parse(itensPedido);

		if($('#bairro').val() != 0){
			console.log($('#bairro').val())
			let bairro = JSON.parse($('#bairro').val());

			VALORBAIRRO = parseFloat(bairro.valor_entrega);
		}
		let cont = 1;
		itensPedido.map((v) => {
			console.log(v)
			let nome = '';
			let valorUnit = 0;
			if(v.sabores && v.sabores.length > 0){

				let cont = 0;
				v.sabores.map((sb) => {
					cont++;
					valorUnit = v.valor;
					nome += sb.produto.produto.nome + 
					(cont == v.sabores.length ? '' : ' | ')
				})
				valorUnit = v.maiorValor

			}else{
				if (typeof v.produto !== 'undefined') {
					nome = v.produto.nome;
					valorUnit = v.produto.valor_venda
				}else{
					nome = v.nome;
					valorUnit = v.valor_venda
				}
			}

			let item = null
			if (typeof v.produto !== 'undefined') {
				item = {
					cont: cont++,
					id: v.produto_id,
					nome: nome,
					quantidade: v.quantidade,
					valor: parseFloat(valorUnit) + parseFloat(v.valorAdicional),
					pizza: v.maiorValor ? true : false,
					itemPedido: v.item_pedido
				}
			}else{
				item = {
					cont: cont++,
					id: v.id,
					nome: nome,
					quantidade: 1,
					valor: parseFloat(valorUnit),
					pizza: false,
					itemPedido: null
				}
			}


			ITENS.push(item)


			TOTAL += parseFloat((item.valor * item.quantidade));

		});
		let t = montaTabela();

		let valor_total = $('#valor_total').val();
		if(valor_total > TOTAL){ 
			TOTAL = valor_total
			VALORACRESCIMO = 0;
		}

		if(PDV_VALOR_RECEBIDO){
			$('#valor_recebido').val(TOTAL)
		}
		
		atualizaTotal();
		$('#body').html(t);
		let codigo_comanda = $('#codigo_comanda_hidden').val();

		COMANDA = codigo_comanda;
	}

});

$('#desconto').keyup( () => {
	$('#acrescimo').val('0')
	let desconto = $('#desconto').val();
	// if(!desconto){ $('#desconto').val('0'); desconto = 0}

	if(desconto){
		desconto = parseFloat(desconto.replace(",", "."))
		DESCONTO = 0;
		if(desconto > TOTAL && $('#desconto').val().length > 2){
			// Materialize.toast('ERRO, Valor desconto maior que o valor total', 4000)
			$('#desconto').val("");
		}else{
			DESCONTO = desconto;

			atualizaTotal();
		}
	}
})

function pad(s) {
	return (s < 10) ? '0' + s : s;
}

function categoria(cat){

	desmarcarCategorias(() => {
		$('#cat_' + cat).addClass('ativo')
	})
	
	produtosDaCategoria(cat, (res) => {
		console.log(res)
		montaProdutosPorCategoria(res, (html) => {
			$('#prods').html(html)
		})
	})
}

function desmarcarCategorias(call){
	CATEGORIAS.map((v) => {
		$('#cat_' + v.id).removeClass('ativo')
		$('#cat_' + v.id).removeClass('desativo')
	})
	call(true)
}

function produtosDaCategoria(cat, call){
	let lista_id = $('#lista_id').val();
	$('#codBarras').focus()
	temp = [];
	if(cat != 'todos'){
		PRODUTOS.map((v) => {
			if(v.categoria_id == cat){
				temp.push(v)
			}
		})
	}else{
		temp = PRODUTOS
	}
	call(temp)
}

function montaProdutosPorCategoria(produtos, call){
	$('#prods').html('')
	let html = '';
	produtos.map((p) => {
		var img = (!p.imagem || p.imagem === '') ? '/imgs/no_image.png' : ('/imgs_produtos/' + p.imagem);
		html += '<div class="col-6 col-md-4 col-xl-3 pdv-prod-col" id="atalho_add" ';
		html += 'onclick="adicionarProdutoRapido2(\''+ p.id +'\')">';
		html += '<div class="pdv-prod-card">';
		html += '<img class="img-prod" src="'+ img +'" alt="">';
		html += '<div class="meta"><h6>'+ (p.nome || '') +'</h6></div>';
		html += '</div></div>';
	})
	call(html)
}

function adicionarProdutoRapido(produto){
	console.log(produto)
	console.log(produto.nome)
	produto = JSON.parse(produto)
	PRODUTO = produto
	console.log(produto.valor_venda)
	$('#valor_item').val(produto.valor_venda)
	$('#quantidade').val(1)
	addItem()
}

function adicionarProdutoRapido2(id){
	PRODUTOS.map((p) => {
		if(p.id == id){
			PRODUTO = p
			$('#valor_item').val(p.valor_venda)
			$('#quantidade').val(1)
			addItem()
		}
	})
}

function novaHora() {

	var date = new Date();
	let v = [date.getHours(), date.getMinutes()].map(pad).join(':');
	$('#horas').html(v);
}

function novaData() {
	var date = new Date();
	let v = [date.getDate(), date.getMonth()+1, date.getFullYear()].map(pad).join('/');
	$('#data').html(v);
}

function apontarObs(){
	let obs = $('#obs').val();
	OBSERVACAO = obs;

	$('#modal-obs').modal('hide')
}

function setarObservacaoItem(){
	let obs = $('#obs-item').val();
	OBSERVACAOITEM = obs;

	$('#modal-obs-item').modal('hide')
}

$('#autocomplete-cliente').on('keyup', () => {
	$('#cliente-nao').css('display', 'block');
	CLIENTE = null;
})


function formatReal(v){
	return v.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});;
}

function getProdutos(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'produtos/all',
		dataType: 'json',
		success: function(e){
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function getClientes(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'clientes/all',
		dataType: 'json',
		success: function(e){
			data(e)
		}, error: function(e){
			console.log(e)
		}

	});
}

function getCliente(id, data){
	$.ajax
	({
		type: 'GET',
		url: path + 'clientes/find/'+id,
		dataType: 'json',
		success: function(e){
			data(e)
		}, error: function(e){
			console.log(e)
		}

	});
}

function getVendasEmAbertoContaCredito(id, data){
	$.ajax
	({
		type: 'GET',
		url: path + 'vendasEmCredito/somaVendas/'+id,
		dataType: 'json',
		success: function(e){
			data(e)
		}, error: function(e){
			console.log(e)
		}

	});
}

function focarCodigoBarras(){
	try{
		var el = document.getElementById('codBarras');
		if(el){
			el.focus();
			if(typeof el.selectionStart === 'number'){
				el.selectionStart = el.selectionEnd = el.value.length;
			}
		}
	}catch(e){}
}

function buscarProdutoLocal(cod){
	if(!cod || !PRODUTOS || !PRODUTOS.length) return null;
	cod = String(cod).trim();
	var i, p;
	// 1) id
	for(i=0;i<PRODUTOS.length;i++){
		p = PRODUTOS[i];
		if(String(p.id) === cod) return p;
	}
	// 2) referencia / codigo interno
	for(i=0;i<PRODUTOS.length;i++){
		p = PRODUTOS[i];
		if(p.referencia != null && String(p.referencia) === cod) return p;
	}
	// 3) codigo de barras
	for(i=0;i<PRODUTOS.length;i++){
		p = PRODUTOS[i];
		if(p.codBarras && String(p.codBarras) === cod && String(p.codBarras) !== 'SEM GTIN') return p;
	}
	// 4) nome exato
	var codLower = cod.toLowerCase();
	for(i=0;i<PRODUTOS.length;i++){
		p = PRODUTOS[i];
		if(p.nome && String(p.nome).toLowerCase() === codLower) return p;
	}
	// 5) nome começa com
	var starts = [];
	for(i=0;i<PRODUTOS.length;i++){
		p = PRODUTOS[i];
		if(p.nome && String(p.nome).toLowerCase().indexOf(codLower) === 0) starts.push(p);
	}
	if(starts.length === 1) return starts[0];
	if(starts.length > 1) return starts[0];
	// 6) nome contém (só se único)
	var contains = [];
	for(i=0;i<PRODUTOS.length;i++){
		p = PRODUTOS[i];
		if(p.nome && String(p.nome).toLowerCase().indexOf(codLower) >= 0) contains.push(p);
	}
	if(contains.length === 1) return contains[0];
	return null;
}

function listarSugestoesProduto(termo){
	termo = String(termo || '').trim();
	if(termo.indexOf('*') >= 0){
		termo = termo.split('*').slice(1).join('*').trim();
	}
	if(termo.length < 1) return [];
	var t = termo.toLowerCase();
	var out = [];
	for(var i=0;i<PRODUTOS.length;i++){
		var p = PRODUTOS[i];
		var nome = (p.nome || '').toLowerCase();
		var ref = String(p.referencia || '');
		var bar = String(p.codBarras || '');
		var id = String(p.id);
		var ok = false;
		if(nome.indexOf(t) === 0) ok = true;
		else if(ref.indexOf(termo) === 0) ok = true;
		else if(bar.indexOf(termo) === 0 && bar !== 'SEM GTIN') ok = true;
		else if(id.indexOf(termo) === 0) ok = true;
		else if(t.length >= 3 && nome.indexOf(t) >= 0) ok = true;
		if(ok) out.push(p);
		if(out.length >= 12) break;
	}
	return out;
}

var PDV_SUG_INDEX = -1;

function esconderSugestoesPdv(){
	PDV_SUG_INDEX = -1;
	$('#pdv-sugestoes').hide().empty();
}

function destacarSugestaoPdv(idx){
	var items = $('#pdv-sugestoes .sug-item');
	if(!items.length) return;
	items.removeClass('ativo');
	if(idx < 0) idx = items.length - 1;
	if(idx >= items.length) idx = 0;
	PDV_SUG_INDEX = idx;
	var el = items.eq(idx);
	el.addClass('ativo');
	// mantém o item visível na lista
	try{
		var box = document.getElementById('pdv-sugestoes');
		if(box && el.length){
			var top = el[0].offsetTop;
			var bottom = top + el[0].offsetHeight;
			if(top < box.scrollTop) box.scrollTop = top;
			if(bottom > box.scrollTop + box.clientHeight) box.scrollTop = bottom - box.clientHeight;
		}
	}catch(e){}
}

function selecionarSugestaoPdvAtual(){
	var items = $('#pdv-sugestoes .sug-item');
	if(!items.length) return false;
	var idx = PDV_SUG_INDEX >= 0 ? PDV_SUG_INDEX : 0;
	var el = items.eq(idx);
	if(!el.length) return false;
	var id = el.data('id');
	var raw2 = String($('#codBarras').val() || '');
	var qtdPart = '';
	if(raw2.indexOf('*') >= 0) qtdPart = raw2.split('*')[0] + '*';
	var prod = null;
	for(var i=0;i<PRODUTOS.length;i++){ if(PRODUTOS[i].id == id){ prod = PRODUTOS[i]; break; } }
	var code = (prod && prod.referencia) ? prod.referencia : id;
	esconderSugestoesPdv();
	// usa o produto direto (mais confiável que reprocessar texto)
	var qtd = 1;
	if(qtdPart){
		qtd = parseFloat(String(qtdPart.replace('*','')).replace(',', '.')) || 1;
	}
	if(prod){
		aplicarProdutoNaVenda(prod, qtd);
		return true;
	}
	$('#codBarras').val(qtdPart + code);
	processarCodigoVenda($('#codBarras').val());
	return true;
}

function renderSugestoesPdv(termo){
	var box = $('#pdv-sugestoes');
	if(!box.length) return;
	var raw = String($('#codBarras').val() || '');
	if(raw.indexOf('*') >= 0 && raw.split('*').slice(1).join('*').trim().length < 1){
		esconderSugestoesPdv();
		return;
	}
	var lista = listarSugestoesProduto(termo);
	if(!lista.length || String(termo).trim().length < 1){
		esconderSugestoesPdv();
		return;
	}
	var html = '';
	lista.forEach(function(p, i){
		html += '<div class="sug-item'+(i===0?' ativo':'')+'" data-id="'+p.id+'" data-idx="'+i+'">'
			+ '<strong>'+p.nome+'</strong>'
			+ '<small>Cód: '+(p.referencia || p.id)+' · Barras: '+(p.codBarras && p.codBarras !== 'SEM GTIN' ? p.codBarras : '-')+' · R$ '+formatReal(p.valor_venda)+'</small>'
			+ '</div>';
	});
	box.html(html).show();
	PDV_SUG_INDEX = 0; // primeiro já destacado
	box.find('.sug-item').off('mousedown mouseenter').on('mousedown', function(e){
		e.preventDefault();
		PDV_SUG_INDEX = parseInt($(this).data('idx'), 10) || 0;
		selecionarSugestaoPdvAtual();
	}).on('mouseenter', function(){
		destacarSugestaoPdv(parseInt($(this).data('idx'), 10) || 0);
	});
}

function aplicarProdutoNaVenda(prod, qtd){
	if(!prod) return false;
	qtd = parseFloat(String(qtd).replace(',', '.')) || 1;
	if(qtd <= 0) qtd = 1;
	PRODUTO = prod;
	var lista_id = $('#lista_id').val() || 0;
	var valor = prod.valor_venda;
	if(lista_id != 0 && prod.lista_preco){
		prod.lista_preco.map(function(l){
			if(lista_id == l.lista_id) valor = l.valor;
		});
	}
	$('#valor_item').val(valor);
	$('#quantidade').val(qtd);
	$('#codBarras').val('');
	esconderSugestoesPdv();
	addItem();
	setTimeout(focarCodigoBarras, 50);
	return true;
}

function processarCodigoVenda(cod){
	try{ if(typeof pdvLimparAvisoTroco === 'function') pdvLimparAvisoTroco(); }catch(e){}
	cod = String(cod || '').trim();
	if(!cod){
		focarCodigoBarras();
		return;
	}
	if(typeof caixaAberto !== 'undefined' && !caixaAberto){
		swal("Erro", "Abra o caixa para vender!!", "error");
		$('#codBarras').val('');
		focarCodigoBarras();
		return;
	}

	// Formato: 2*10 | 2*coca | 3*789123
	var qtd = 1;
	var codigo = cod;
	if(cod.indexOf('*') >= 0){
		var parts = cod.split('*');
		qtd = parseFloat(String(parts[0]).replace(',', '.')) || 1;
		codigo = parts.slice(1).join('*').trim();
		if(!codigo){
			swal("Atenção", "Informe o produto após o *  (ex: 2*10)", "warning");
			return;
		}
	}

	// 1) Local (id, referencia, barras, nome)
	var local = buscarProdutoLocal(codigo);
	if(local){
		aplicarProdutoNaVenda(local, qtd);
		return;
	}

	// 2) API por código de barras
	getProdutoCodBarras(codigo, function(data){
		if(data){
			PRODUTO = data;
			$('#valor_item').val(data.valor_venda);
			$('#quantidade').val(qtd);
			$('#codBarras').val('');
			esconderSugestoesPdv();
			setTimeout(function(){
				addItem();
				focarCodigoBarras();
			}, 120);
			return;
		}
		// 3) API por id
		if(/^[0-9]+$/.test(codigo)){
			getProduto(codigo, function(e){
				if(e){
					aplicarProdutoNaVenda(e, qtd);
				}else{
					swal("Erro", "Produto não encontrado: " + codigo, "warning").then(function(){
						$('#codBarras').val('');
						focarCodigoBarras();
					});
				}
			});
		}else{
			swal("Erro", "Produto não encontrado: " + codigo, "warning").then(function(){
				$('#codBarras').val('');
				focarCodigoBarras();
			});
		}
	});
}

// Setas + Enter na lista de sugestões / código
$('#codBarras').off('keydown.pdvEnter').on('keydown.pdvEnter', function(e){
	var key = e.key || e.keyCode;
	var box = $('#pdv-sugestoes');
	var aberta = box.is(':visible') && box.find('.sug-item').length > 0;

	// seta para baixo
	if(key === 'ArrowDown' || key === 40){
		if(aberta){
			e.preventDefault();
			destacarSugestaoPdv(PDV_SUG_INDEX + 1);
			return false;
		}
	}
	// seta para cima
	if(key === 'ArrowUp' || key === 38){
		if(aberta){
			e.preventDefault();
			destacarSugestaoPdv(PDV_SUG_INDEX - 1);
			return false;
		}
	}
	// Escape fecha sugestões
	if(key === 'Escape' || key === 27){
		if(aberta){
			e.preventDefault();
			esconderSugestoesPdv();
			return false;
		}
	}
	// Enter: se lista aberta, escolhe o destacado; senão processa o texto
	if(key === 'Enter' || key === 13){
		e.preventDefault();
		e.stopPropagation();
		if(aberta){
			selecionarSugestaoPdvAtual();
		}else{
			processarCodigoVenda($(this).val());
		}
		return false;
	}
});

// Sugestões enquanto digita
$('#codBarras').off('input.pdvSug').on('input.pdvSug', function(){
	renderSugestoesPdv($(this).val());
});

// Leitor de barras longo (EAN) — auto processa
$('#codBarras').off('keyup.pdvBar').on('keyup.pdvBar', function(v){
	var cod = String(v.target.value || '').trim();
	if(cod.length > 7 && cod.indexOf('*') < 0){
		setTimeout(function(){
			var atual = String($('#codBarras').val() || '').trim();
			if(atual.length > 7 && atual.indexOf('*') < 0){
				processarCodigoVenda(atual);
			}
		}, 120);
	}
});

$('#focus-codigo').off('click.pdv').on('click.pdv', function(){
	focarCodigoBarras();
});

// Foco inicial e após modais
$(function(){
	setTimeout(focarCodigoBarras, 200);
	setTimeout(focarCodigoBarras, 600);
});
$(document).on('hidden.bs.modal', function(){
	setTimeout(focarCodigoBarras, 80);
});

$('#lista_id').change(() => {
	let lista = $('#lista_id').val();
	categoria('todos')
})

function getProduto(id, data){

	console.log(LISTAID)
	$.ajax
	({
		type: 'GET',
		url: path + 'produtos/getProdutoVenda/' + id + '/' + LISTAID,
		dataType: 'json',
		success: function(e){
			data(e)
		}, error: function(e){
			console.log(e)
		}
	});
}

$('#kt_select2_1').change(() => {
	let id = $('#kt_select2_1').val()
	let lista_id = $('#lista_id').val()
	PRODUTOS.map((p) => {
		if(p.id == id){
			PRODUTO = p
			if(lista_id == 0){
				$('#valor_item').val(p.valor_venda)
			}else{
				p.lista_preco.map((l) => {
					if(lista_id == l.lista_id){
						$('#valor_item').val(l.valor)
					}
				})
			}

			$('#quantidade').val(1)
		}
	})
})

/* finalizar-venda: handler unificado em $(function) -> pdvAbrirPagamento */

function addItem(){
	try{ if(typeof pdvLimparAvisoTroco === 'function') pdvLimparAvisoTroco(); }catch(e){}
	if(caixaAberto){
		$('#codBarras').focus();
		if(PRODUTO != null && $('#valor_item').val() > 0){
			verificaProdutoIncluso((call) => {

				console.log("cal", call)
				if(call >= 0){
					let quantidade = $('#quantidade').val() ? $('#quantidade').val() :  '1.00';
					quantidade = quantidade.replace(",", ".");
					let valor = $('#valor_item').val();
					console.log("teste", (parseFloat(quantidade) + parseFloat(call)));
					if(PRODUTO.gerenciar_estoque == 1 && (parseFloat(quantidade) + parseFloat(call)) > PRODUTO.estoque_atual){
						swal("Erro", 'O estoque atual deste produto é de ' + PRODUTO.estoque_atual, "warning")
						$('#quantidade').val('1')

					}else{

						if(quantidade.length > 0 && parseFloat(quantidade.replace(",", ".")) > 0 && valor.length > 0 && parseFloat(valor.replace(",", ".")) > 0 && PRODUTO != null){
							TOTAL += parseFloat(valor.replace(',','.'))*(quantidade.replace(',','.'));

							let item = {
								cont: (ITENS.length+1),
								obs: OBSERVACAOITEM,
								id: PRODUTO.id,
								nome: PRODUTO.nome,
								quantidade: $('#quantidade').val(),
								valor: $('#valor_item').val()
							}

							console.log(item)

							$('#body').html("");
							ITENS.push(item);

							console.log(ITENS)

							limparCamposFormProd();
							atualizaTotal();

							let v = $('#valor_recebido').val();
							v = v.replace(",", ".");

							if(PDV_VALOR_RECEBIDO == 1){
								$('#valor_recebido').val(TOTAL)
								// Materialize.updateTextFields();
							}

							if(ITENS.length > 0){
								$('#finalizar-venda').removeAttr('disabled');
							}else{
								$('#finalizar-venda').attr('disabled', 'disabled');
							}

							let t = montaTabela();

							$('#body').html(t);
							try{ var tw=document.querySelector('.pdv-table-wrap'); if(tw) tw.scrollTop=tw.scrollHeight; }catch(e){}
							focarCodigoBarras();
							PRODUTO = null;
							$('#obs-item').val('');
							OBSERVACAOITEM = "";

						}
					}
				}else{
					swal('Cuidado', 'Informe corretamente para continuar', 'warning')
				}
			});
		}else{
			swal('Cuidado', 'Informe corretamente para continuar', 'warning')
		}
	}else{
		swal("Erro", "Abra o caixa para vender!!", "error")
	}
}

function setaObservacao(){
	$('#modal-obs').modal('show')
}

function setaDesconto(){
	swal({
		title: 'Valor desconto?',
		text: 'Ultiliza ponto(.) ao invés de virgula!',
		content: "input",
		button: {
			text: "Ok",
			closeModal: false,
			type: 'error'
		}
	}).then(v => {
		if(v) {
			DESCONTO = parseFloat(v)
			$('#valor_desconto').html(formatReal(DESCONTO))
			atualizaTotal()
		}
		swal.close()

	});
}

function setaAcresicmo(){
	swal({
		title: 'Valor acrescimo?',
		text: 'Ultiliza ponto(.) ao invés de virgula!',
		content: "input",
		button: {
			text: "Ok",
			closeModal: false,
			type: 'error'
		}
	}).then(v => {
		if(v) {

			let acrescimo = v;
			if(acrescimo > 0){
				DESCONTO = 0;
				$('#valor_desconto').html(formatReal(DESCONTO))
			}

			let total = TOTAL+VALORBAIRRO;

			if(acrescimo.substring(0, 1) == "%"){

				let perc = acrescimo.substring(1, acrescimo.length);

				VALORACRESCIMO = total * (perc/100);


			}else{
				acrescimo = acrescimo.replace(",", ".")
				VALORACRESCIMO = parseFloat(acrescimo)
			}

			if(acrescimo.length == 0) VALORACRESCIMO = 0;
			atualizaTotal();
			VALORACRESCIMO = parseFloat(VALORACRESCIMO)
			$('#valor_acrescimo').html(formatReal(VALORACRESCIMO))

			atualizaTotal()
		}
		swal.close()

	});
}

$('#adicionar-item').click(() => {
	addItem();
})

function atualizaTotal(){
	var tot = TOTAL + VALORBAIRRO + VALORACRESCIMO - DESCONTO;
	if(ITENS.length > 0){
		$('#finalizar-venda').removeAttr('disabled');
	}else{
		$('#finalizar-venda').attr('disabled', 'disabled');
	}
	$('#total-venda-btn').html(formatReal(tot));
	$('#total-venda').html(formatReal(tot));
	try{
		if(typeof pdvEmPagamento === 'function' && pdvEmPagamento()){
			pdvAtualizaResumoPagamento();
		}
	}catch(e){}
}

function montaTabela(){
	let t = "";
	let quantidades = 0;
	ITENS.map((v) => {
		let qtd = parseFloat(String(v.quantidade).toString().replace(',','.')) || 0;
		let val = parseFloat(String(v.valor).toString().replace(',','.')) || 0;
		t += '<tr class="datatable-row pdv-item-novo">'
		t += '<td class="datatable-cell"><span style="width:220px;display:inline-block;">' + v.nome + (v.obs ? " [OBS: "+v.obs+"]" : "") + '</span></td>'
		t += '<td class="datatable-cell"><span style="width:100px;display:inline-block;">'
		t += '<div class="input-group input-group-sm" style="max-width:120px;">'
		t += '<div class="input-group-prepend"><button onclick="subtraiItem('+v.cont+')" class="btn btn-danger btn-sm" type="button">-</button></div>'
		t += '<input type="text" readonly class="form-control form-control-sm text-center" value="'+v.quantidade+'">'
		t += '<div class="input-group-append"><button onclick="incrementaItem('+v.cont+')" class="btn btn-success btn-sm" type="button">+</button></div>'
		t += '</div></span></td>'
		t += '<td class="datatable-cell"><span style="width:100px;display:inline-block;">R$ ' + formatReal(val) + '</span></td>'
		t += '<td class="datatable-cell"><span style="width:110px;display:inline-block;font-weight:700;">R$ ' + formatReal(val*qtd) + '</span></td>'
		t += '</tr>'
		quantidades += parseFloat(qtd) || 0;
	});
	$('#qtd-itens').html(ITENS.length);
	$('#_qtd').html(quantidades);
	return t;
}

function subtraiItem(id){
	let temp = [];
	let soma = 0
	ITENS.map((v) => {
		if(v.cont != id){
			temp.push(v)
			try{
				soma += parseFloat(v.valor.replace(',','.'))*(v.quantidade);
			}catch{
				soma += parseFloat(v.valor*v.quantidade);
			}
		}else{
			if(v.quantidade > 1){
				v.quantidade = parseFloat(v.quantidade) - 1;
				try{
					soma += parseFloat(v.valor.replace(',','.')*v.quantidade);
				}catch{
					soma += parseFloat(v.valor*v.quantidade);
				}
				temp.push(v)
			}
		}
	});
	TOTAL = soma
	ITENS = temp
	let t = montaTabela();
	atualizaTotal();
	$('#body').html(t);
	if(PDV_VALOR_RECEBIDO){
		$('#valor_recebido').val(TOTAL)
	}
}

$('#click-client').click(() => {
	$('#modal-cliente').modal('show')
})

function selecionarCliente(){
	let cliente = $('#kt_select2_3').val();
	CLIENTES.map((c) => {
		if(c.id == cliente){
			CLIENTE = c
		}
	})
	$('#conta_credito-btn').removeClass('disabled')
	$('#modal-cliente').modal('hide')
}

function incrementaItem(id){
	let temp = [];
	let soma = 0
	console.log(ITENS)
	ITENS.map((v) => {
		if(v.cont != id){
			temp.push(v)
			try{
				soma += parseFloat(v.valor.replace(',','.'))*(v.quantidade);
			}catch{
				console.log("quantidade", v.quantidade)
				soma += parseFloat(v.valor)*(v.quantidade);
			}
		}else{
			v.quantidade = parseFloat(v.quantidade) + 1;
			try{
				console.log("quantidade", v.quantidade)
				soma += parseFloat(v.valor.replace(',','.')*v.quantidade);
			}catch{

				soma += parseFloat(v.valor*v.quantidade);
			}
			temp.push(v)
		}
	});
	console.log(soma)
	TOTAL = soma
	ITENS = temp
	let t = montaTabela();
	atualizaTotal();
	$('#body').html(t);
	if(PDV_VALOR_RECEBIDO){
		$('#valor_recebido').val(TOTAL)
	}
}

function limparCamposFormProd(){
	$('#autocomplete-produto').val('');
	$('#quantidade').val('1');
	$('#valor_item').val('0,00');
}

function verificaProdutoIncluso(call){
	let cont = 0;
	ITENS.map((rs) => {
		if(PRODUTO.id == rs.id){
			cont += parseFloat(rs.quantidade);
		}
	})
	call(cont);
}

function getProdutoCodBarras(cod, data){
	let tamanho = ITENS.length;
	console.log(tamanho)
	$.ajax
	({
		type: 'GET',
		url: path + 'produtos/getProdutoCodBarras/'+cod,
		dataType: 'json',
		success: function(e){
			data(e)
			if(e){
				PRODUTO = e;
				$('#nome-produto').html(e.nome);
				$('#valor_item').val(e.valor_venda);
			}else{
				if(cod.length == 13){
					//validar pelo cod balança

					let id = parseInt(cod.substring(ID_COD_BARRAS_BALANCA,5));

					console.log(id)

					$.get(path+'produtos/getProduto/'+id)
					.done((res) => {

						let valor = cod.substring(ID_COD_BARRAS_BALANCA,12);

						let temp = valor.substring(0,3) + '.' +valor.substring(3,5);
						valor = parseFloat(temp)
						console.log(valor)

						PRODUTO = JSON.parse(res);

						$('#nome-produto').html(PRODUTO.nome);
						let quantidade = 1;
						if(PRODUTO.unidade_venda == 'KG'){
							let valor_venda = PRODUTO.valor_venda;
							quantidade = valor/valor_venda;
							quantidade = quantidade.toFixed(3);
							valor = valor_venda;
						}
						$('#valor_item').val(valor);
						$('#quantidade').val(quantidade);
						let tamanho2 = ITENS.length;
						if(tamanho2 == tamanho){
							console.log("inserindo");
							$('#adicionar-item').trigger('click');
						}

					})
					.fail((err) => {
						// alert('Produto nao encontrado!')
						// swal("Erro", 'Produto nao encontrado!', "warning")

						$('#autocomplete-produto').val('')

					})
					
					

				}
			}

		}, error: function(e){
			console.log(e)
		}

	});
}

function verificaCaixa(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'aberturaCaixa/verificaHoje',
		dataType: 'json',
		success: function(e){
			console.log(e)
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function abrirCaixa(){
	let token = $('#_token').val();
	let valor = $('#valor').val();

	valor = valor.length >= 0 ? valor.replace(",", ".") : 0 ;
	if(parseFloat(valor) >= 0){
		$.ajax
		({
			type: 'POST',
			url: path + 'aberturaCaixa/abrir',
			dataType: 'json',
			data: {
				valor: $('#valor').val(),
				_token: token
			},
			success: function(e){
				caixaAberto = true;
				$('#modal1').modal('hide');
				swal("Sucesso", "Caixa aberto", "success")


			}, error: function(e){
				$('#modal1').modal('hide');
				swal("Erro", "Erro ao abrir caixa", "error")
				console.log(e)
			}

		});
	}else{
		// alert('Insira um valor válido')
		swal("Erro", 'Insira um valor válido', "warning")

	}
	
}

function sangriaCaixa(){
	let token = $('#_token').val();

	$.ajax
	({
		type: 'POST',
		url: path + 'sangriaCaixa/save',
		dataType: 'json',
		data: {
			valor: $('#valor_sangria').val(),
			obs: $('#obs_sangria').val(),
			_token: token
		},
		success: function(e){

			caixaAberto = true;
			$('#modal2').modal('hide');
			$('#valor_sangria').val('');
			$('#obs_sangria').val('');
			swal("Sucesso", "Sangria realizada!", "success")

		}, error: function(e){
			console.log(e)
			swal("Erro", "Erro ao realizar sangria!", "error")

		}

	});
}

function suprimentoCaixa(){
	let token = $('#_token').val();

	$.ajax
	({
		type: 'POST',
		url: path + 'suprimentoCaixa/save',
		dataType: 'json',
		data: {
			valor: $('#valor_suprimento').val(),
			obs: $('#obs_suprimento').val(),
			_token: token
		},
		success: function(e){

			$('#modal-supri').modal('hide');
			$('#valor_suprimento').val('');
			$('#obs_suprimento').val('');
			swal("Sucesso", "suprimento realizado!", "success")

		}, error: function(e){
			console.log(e)
			swal("Erro", "Erro ao realizar suprimento de caixa!", "error")

		}

	});
}

function getSangriaDiaria(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'sangriaCaixa/diaria',
		dataType: 'json',
		success: function(e){
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function getSuprimentoDiario(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'suprimentoCaixa/diaria',
		dataType: 'json',
		success: function(e){
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function getAberturaDiaria(data){

	$.ajax
	({
		type: 'GET',
		url: path + 'aberturaCaixa/verificaHoje',
		dataType: 'json',
		success: function(e){
			console.log(e)
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function getVendaDiaria(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'vendasCaixa/diaria',
		dataType: 'json',
		success: function(e){
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function fluxoDiario(){
	$('#preloader1').css('display', 'block');
	getSangriaDiaria((sangrias) => {
		getSuprimentoDiario((suprimentos) => {

			let elem = "";
			let totalSangria = 0;
			let totalSuprimento = 0;
			sangrias.map((v) => {

				elem += "<p> Horario: "
				elem += "<strong>" + v.data_registro.substring(10, 16) + "</strong>, Valor: "
				elem += "<strong> R$ " + formatReal(v.valor) + "</strong>, Usuario: "
				elem += "<strong>" + v.nome_usuario + "</strong>, Obs: "
				elem += "<strong class='text-info'>" + v.observacao + "</strong>"

				elem += "</p>";
				totalSangria += parseFloat(v.valor);
			})

			elem += "<h6>Total: <strong class='text-danger'>" + formatReal(totalSangria) + "</strong></h6>";
			elem += "<hr>"
			$('#fluxo_sangrias').html(elem)
			elem = ""
			suprimentos.map((v) => {

				elem += "<p> Horario: "
				elem += "<strong>" + v.created_at.substring(10, 16) + "</strong>, Valor: "
				elem += "<strong> R$ " + formatReal(v.valor) + "</strong>, Usuario: "
				elem += "<strong class='text-info'>" + v.nome_usuario + "</strong>, Obs: "
				elem += "<strong class='text-info'>" + v.observacao + "</strong>"
				elem += "</p>";
				totalSuprimento += parseFloat(v.valor);
			})
			elem += "<h6>Total: <strong class='text-danger'>" + formatReal(totalSuprimento) + "</strong></h6>";
			elem += "<hr>"
			
			$('#fluxo_suprimentos').html(elem)

			getAberturaDiaria((abertura) => {
				abertura = abertura.replace(",", ".")
				elem = "<p> Valor: ";
				elem += "<strong class='text-danger'>R$ "+formatReal(abertura)+"</strong>";
				elem += "</p>";
				elem += "<hr>"

				$('#fluxo_abertura_caixa').html(elem);
				getVendaDiaria((vendas) => {

					elem = "";
					let totalVendas = 0;
					vendas.map((v) => {
						console.log(v)
						elem += "<p> Horario: "
						elem += "<strong>" + v.data_registro.substring(10, 16) + "</strong>, Valor: "
						elem += "<strong> R$ " + formatReal(parseFloat(v.valor_total)) + "</strong>, Tipo Pagamento: "
						elem += "<strong>" + v.tp_pag + "</strong>"
						elem += "</p>";
						totalVendas += parseFloat(parseFloat(v.valor_total));
					})
					elem += "<h6>Total: <strong class='text-primary'>" + formatReal(totalVendas) + "</strong></h6>";
					elem += "<hr>";
					$('#fluxo_vendas').html(elem);
					$('#total_caixa').html(formatReal((totalVendas+parseFloat(abertura)) - totalSangria + totalSuprimento));

					$('#preloader1').css('display', 'none');
				});
			})
		})
	})
	if(caixaAberto){
		$('#modal3').modal('open');
	}else{

		// var $toastContent = $('<span>Por favor abra o caixa!</span>').add($('<button class="btn-flat toast-action">OK</button>'));
		// Materialize.toast($toastContent, 5000);
		location.reload();
	}
}

function esconderTodasMoedas(){
	$('.50_reais').css('display', 'none');
	$('.20_reais').css('display', 'none');
	$('.10_reais').css('display', 'none');
	$('.5_reais').css('display', 'none');
	$('.2_reais').css('display', 'none');
	$('.1_real').css('display', 'none');
	$('.50_centavo').css('display', 'none');
	$('.25_centavo').css('display', 'none');
	$('.50_centavo').css('display', 'none');
	$('.5_centavo').css('display', 'none');
}

$('#valor_recebido').on('keyup', (event) => {
	esconderTodasMoedas();
	let t = TOTAL;
	let v = $('#valor_recebido').val();
	v = v.replace(",", ".");

	let troco = v - (TOTAL - DESCONTO);
	if(troco > 0){

		$('#valor-troco').html(formatReal(troco))
	}else{
		$('#valor-troco').html('R$ 0,00')
	}
	
	if(ITENS.length > 0 && (parseFloat(v) >= (TOTAL + VALORBAIRRO + VALORACRESCIMO - DESCONTO))){
		$('#finalizar-venda').removeAttr('disabled');
	}else{
		$('#finalizar-venda').attr('disabled', true);
	}
	console.log(TOTAL)

	if(v.length > 0 && parseFloat(v) > TOTAL && TOTAL > 0){
		v = parseFloat(v);

		if (event.keyCode === 13) {

			let troco = v - (t - DESCONTO + VALORACRESCIMO);
			$("#valor_troco").html(formatReal(troco))
			$('#modal4').modal('show');

			let resto = troco;
			notas = [];

			if(parseInt(troco / 100) > 0 && resto > 0){
				resto = troco % 100;
				$('#qtd_100_reais').html(' X'+1);
				$('.100_reais').css('display', 'block');

			}

			if(parseInt(troco / 50) > 0 && resto > 0){

				resto = troco % 50;
				$('#qtd_50_reais').html(' X'+1);
				$('.50_reais').css('display', 'block');

			}
			if(parseInt(resto / 20) > 0){
				numeroNotas = parseInt(resto/20);
				$('#qtd_20_reais').html(' X'+numeroNotas);
				resto = resto%(20*numeroNotas);
				$('.20_reais').css('display', 'block');

			}
			if(parseInt(resto / 10) > 0){
				numeroNotas = parseInt(resto/10);
				$('#qtd_10_reais').html(' X'+numeroNotas);
				resto = resto%(10*numeroNotas);
				$('.10_reais').css('display', 'block');

			}
			if(parseInt(resto / 5) > 0){
				numeroNotas = parseInt(resto/5);
				$('#qtd_5_reais').html(' X'+numeroNotas);
				resto = duasCasas(resto%(5*numeroNotas));
				$('.5_reais').css('display', 'block');

			}
			if(parseInt(resto / 2) > 0){
				numeroNotas = parseInt(resto/2);
				$('#qtd_2_reais').html(' X'+numeroNotas);
				resto = duasCasas(resto%(2*numeroNotas));
				$('.2_reais').css('display', 'block');

			}

			if(parseInt(resto / 1) > 0){
				numeroNotas = parseInt(resto/1);
				$('#qtd_1_real').html(' X'+numeroNotas);
				resto = duasCasas(resto%(1*numeroNotas));
				$('.1_real').css('display', 'block');

			}

			if(parseInt(resto / 0.5) > 0){
				numeroNotas = parseInt(resto/0.5);
				$('#qtd_50_centavos').html(' X'+numeroNotas);
				resto = duasCasas(resto%(0.5*numeroNotas));
				$('.50_centavo').css('display', 'block');

			}

			if(parseInt(resto / 0.25) > 0){
				numeroNotas = parseInt(resto/0.25);
				$('#qtd_25_centavos').html(' X'+numeroNotas);
				resto = duasCasas(resto%(0.25*numeroNotas));
				$('.25_centavo').css('display', 'block');

			}

			if(parseInt(resto / 0.10) > 0){
				numeroNotas = parseInt(resto/0.10);
				$('#qtd_10_centavos').html(' X'+numeroNotas);
				resto = duasCasas(resto%(0.10*numeroNotas));
				$('.10_centavo').css('display', 'block');

			}


			if(parseInt(resto / 0.05) > 0){
				numeroNotas = parseInt(resto/0.05);
				$('#qtd_5_centavos').html(' X'+numeroNotas);
				resto = resto%(0.05*numeroNotas);
				$('.5_centavo').css('display', 'block');

			}

		}
	}
})

function duasCasas(valor){
	return parseFloat(valor.toFixed(2));
}

$('#autocomplete-produto').on('keyup', () => {
	let val = $('#autocomplete-produto').val();
	if($.isNumeric(val) && val.length > 6){
		getProdutoCodBarras(val, (data) => {
			setTimeout(() => {
				addItem();
				
			}, 400)
		})
	}
})

function verificaCliente(){
	if(CLIENTE == null){
		pdvFecharPagamento();
		$('#modal-cpf-nota').modal('show');
	} 
	else{ 
		finalizarVenda('fiscal')
	}
}

function validaCpf(){

	if(CLIENTE != null) return true;

	let strCPF = $('#cpf').val();
	let nome = $('#nome').val();
	if(strCPF.length == 0) return true;

	// if(nome == '' || nome == null || nome.length == 0) return false;
	
	strCPF = strCPF.replace(".", "");
	strCPF = strCPF.replace(".", "");
	strCPF = strCPF.replace("-", "");
	if(strCPF.length == 11){
		var Soma;
		var Resto;
		Soma = 0;
		if (strCPF == "00000000000") return false;

		for (i=1; i<=9; i++) Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (11 - i);
			Resto = (Soma * 10) % 11;

		if ((Resto == 10) || (Resto == 11))  Resto = 0;
		if (Resto != parseInt(strCPF.substring(9, 10)) ) return false;;

		Soma = 0;
		for (i = 1; i <= 10; i++) Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (12 - i);
			Resto = (Soma * 10) % 11;

		if ((Resto == 10) || (Resto == 11))  Resto = 0;
		if (Resto != parseInt(strCPF.substring(10, 11) ) ) return false;;

		return true;
	}else{
		let cnpj = strCPF
		cnpj = cnpj.replace(/[^\d]+/g,'');

		if (cnpj.length != 14)
			return false;

		if (cnpj == "00000000000000" || 
			cnpj == "11111111111111" || 
			cnpj == "22222222222222" || 
			cnpj == "33333333333333" || 
			cnpj == "44444444444444" || 
			cnpj == "55555555555555" || 
			cnpj == "66666666666666" || 
			cnpj == "77777777777777" || 
			cnpj == "88888888888888" || 
			cnpj == "99999999999999")
			return false;


		tamanho = cnpj.length - 2
		numeros = cnpj.substring(0,tamanho);
		digitos = cnpj.substring(tamanho);
		soma = 0;
		pos = tamanho - 7;
		for (i = tamanho; i >= 1; i--) {
			soma += numeros.charAt(tamanho - i) * pos--;
			if (pos < 2)
				pos = 9;
		}
		resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
		if (resultado != digitos.charAt(0))
			return false;

		tamanho = tamanho + 1;
		numeros = cnpj.substring(0,tamanho);
		soma = 0;
		pos = tamanho - 7;
		for (i = tamanho; i >= 1; i--) {
			soma += numeros.charAt(tamanho - i) * pos--;
			if (pos < 2)
				pos = 9;
		}
		resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
		if (resultado != digitos.charAt(1))
			return false;

		return true;
	}
}

$('#tipo-pagamento').change(() => {
	$('#valor_recebido').val('');

	let tipo = $('#tipo-pagamento').val();

	if(tipo == '03' || tipo == '04'){
		$('#modal-cartao').modal('show')
	}
	
	if(tipo == '99'){
		$('#modal-pag-outros').modal('show')
	}

	if(tipo == '01'){
		$('#valor_recebido').removeAttr('disabled');
		$('#finalizar-venda').attr('disabled');

	}else{
		$('#valor_recebido').attr('disabled', 'true');
		$('#finalizar-venda').removeAttr('disabled');

	}
})


// ===== PAGAMENTO PARCIAL / MÚLTIPLO (PDV) =====
var PAGAMENTOS = []; // {tipo, nome, valor}
var PDV_FINALIZANDO = false;


function pdvMapaAtalhosPagamento(){
	var map = {};
	(FORMAS_PAGAMENTO || []).forEach(function(f){
		var t = String(f.tecla || '').trim().toLowerCase();
		if(t){
			map[t] = { tipo: String(f.codigo || '99'), nome: String(f.nome || 'Pagamento') };
		}
	});
	// fallback legado ATALHOS se lista vazia
	if(Object.keys(map).length === 0){
		var a = ATALHOS || {};
		function add(tecla, tipo, nome){
			tecla = String(tecla || '').trim().toLowerCase();
			if(tecla.length === 1) map[tecla] = { tipo: tipo, nome: nome };
		}
		add(a.forma_pagamento_dinheiro || 'd', '01', 'Dinheiro');
		add(a.forma_pagamento_debito || 'e', '04', 'Cartão de Débito');
		add(a.forma_pagamento_credito || 'c', '03', 'Cartão de Crédito');
		add(a.forma_pagamento_pix || 'p', '17', 'Pagamento Instantâneo (PIX)');
	}
	return map;
}

function pdvAtalhoPagamento(tipo, nome){
	// Modal aberto: o keydown.pdvPayKey já aplica — evita duplicar via Mousetrap
	if(pdvEmPagamento()){
		return;
	}
	// Modal fechado: abre e aplica
	if(ITENS.length > 0){
		pdvAbrirPagamento();
		setTimeout(function(){ pdvAddPagamento(tipo, nome); }, 450);
	}
}

function pdvFocarValorPagamento(){
	var el = document.getElementById('pdv-pay-valor');
	if(!el) return;
	try{
		// tira foco do leitor para não roubar teclado
		var cod = document.getElementById('codBarras');
		if(cod) cod.blur();
		el.removeAttribute('readonly');
		el.disabled = false;
		el.focus();
		if(typeof el.select === 'function') el.select();
	}catch(e){}
}

function pdvFormatValorInput(n){
	n = parseFloat(n);
	if(isNaN(n) || n < 0) n = 0;
	return n.toFixed(2).replace('.', ',');
}

function pdvRenderAtalhosNosBotoes(){
	var map = pdvMapaAtalhosPagamento();
	// inverso: tipo -> tecla
	var tipoParaTecla = {};
	Object.keys(map).forEach(function(tecla){
		tipoParaTecla[map[tecla].tipo] = tecla.toUpperCase();
	});
	$('#pdv-pay-methods .pdv-pay-method').each(function(){
		var tipo = String($(this).data('tipo'));
		var tecla = tipoParaTecla[tipo];
		$(this).find('.pdv-pay-hotkey').remove();
		if(tecla){
			$(this).append('<span class="pdv-pay-hotkey">'+tecla+'</span>');
		}
	});
}

function pdvTotalLiquido(){
	return parseFloat((TOTAL + VALORBAIRRO + VALORACRESCIMO - DESCONTO).toFixed(2));
}

function pdvSomaPagamentos(){
	var s = 0;
	for(var i=0;i<PAGAMENTOS.length;i++) s += parseFloat(PAGAMENTOS[i].valor) || 0;
	return parseFloat(s.toFixed(2));
}

function pdvRestante(){
	var r = pdvTotalLiquido() - pdvSomaPagamentos();
	if(r < 0.009) r = 0; // cobre troco (dinheiro a mais)
	return parseFloat(r.toFixed(2));
}

var PDV_TROCO_TIMER = null;
var PDV_TROCO_LABEL_ORIGINAL = null;

function pdvCalcularTrocoAtual(){
	var total = pdvTotalLiquido();
	var pago = pdvSomaPagamentos();
	var vr = pdvParseMoney($('#valor_recebido').val());
	if(vr > pago) pago = vr;
	var troco = pago - total;
	if(troco < 0.009) return 0;
	return parseFloat(troco.toFixed(2));
}

function pdvRestaurarBotaoFinalizar(){
	var btn = document.getElementById('finalizar-venda');
	if(!btn) return;
	if(PDV_TROCO_LABEL_ORIGINAL != null){
		btn.innerHTML = PDV_TROCO_LABEL_ORIGINAL;
	}else{
		btn.innerHTML = '<i class="la la-check-circle"></i> Finalizar Venda';
	}
	btn.classList.remove('pdv-btn-troco');
	try{ btn.disabled = (typeof ITENS !== 'undefined' && ITENS.length === 0); }catch(e){}
}

function pdvMostrarTrocoNoBotao(troco, segundos){
	troco = parseFloat(troco) || 0;
	if(troco < 0.009) return;
	segundos = segundos || 10;
	var btn = document.getElementById('finalizar-venda');
	if(!btn) return;
	if(PDV_TROCO_LABEL_ORIGINAL == null){
		PDV_TROCO_LABEL_ORIGINAL = btn.innerHTML;
	}
	if(PDV_TROCO_TIMER){
		clearTimeout(PDV_TROCO_TIMER);
		PDV_TROCO_TIMER = null;
	}
	var txt = 'TROCO: R$ ' + formatReal(troco);
	btn.innerHTML = '<i class="la la-money"></i> ' + txt;
	btn.classList.add('pdv-btn-troco');
	btn.disabled = false;
	btn.title = 'Troco da última venda — ' + segundos + 's';
	try{ sessionStorage.setItem('pdv_ultimo_troco', String(troco)); }catch(e){}
	PDV_TROCO_TIMER = setTimeout(function(){
		pdvRestaurarBotaoFinalizar();
		try{ sessionStorage.removeItem('pdv_ultimo_troco'); }catch(e){}
		PDV_TROCO_TIMER = null;
	}, segundos * 1000);
}

function pdvLimparAvisoTroco(){
	if(PDV_TROCO_TIMER){
		clearTimeout(PDV_TROCO_TIMER);
		PDV_TROCO_TIMER = null;
	}
	try{ sessionStorage.removeItem('pdv_ultimo_troco'); }catch(e){}
	pdvRestaurarBotaoFinalizar();
}



function pdvParseMoney(v){
	if(v == null) return 0;
	v = String(v).trim();
	if(!v) return 0;
	v = v.replace(/R\$\s?/gi, '').replace(/\s/g, '');
	// 1.234,56
	if(v.indexOf(',') >= 0 && v.indexOf('.') >= 0){
		v = v.replace(/\./g, '').replace(',', '.');
	}else if(v.indexOf(',') >= 0){
		v = v.replace(',', '.');
	}
	var n = parseFloat(v);
	return isNaN(n) ? 0 : n;
}

function pdvAtualizaResumoPagamento(){
	var total = pdvTotalLiquido();
	var pago = pdvSomaPagamentos();
	var rest = pdvRestante();
	$('#pdv-pay-subtotal').html(formatReal(TOTAL));
	$('#pdv-pay-desconto').html('- R$ ' + formatReal(DESCONTO));
	$('#pdv-pay-acrescimo').html(formatReal(VALORACRESCIMO + VALORBAIRRO));
	$('#pdv-pay-total').html(formatReal(total));
	$('#pdv-pay-restante').html(formatReal(rest));

	var lista = $('#pdv-pay-lista');
	if(!PAGAMENTOS.length){
		lista.html('<div class="empty">Nenhum pagamento aplicado</div>');
	}else{
		var html = '';
		PAGAMENTOS.forEach(function(p, idx){
			html += '<div class="row-pay">'
				+ '<div><span style="color:#7E8299;margin-right:6px;">'+(idx+1)+'.</span>'+p.nome+'</div>'
				+ '<div>R$ '+formatReal(p.valor)
				+ ' <button type="button" class="rm" title="Remover" onclick="pdvRemoverPagamento('+idx+')">&times;</button></div>'
				+ '</div>';
		});
		lista.html(html);
	}

	if(rest <= 0 && total > 0 && PAGAMENTOS.length > 0){
		$('#pdv-pay-finalizar-wrap').show();
		$('#pdv-pay-pendente').hide();
		$('#pdv-pay-valor').val('');
	}else{
		$('#pdv-pay-finalizar-wrap').hide();
		$('#pdv-pay-pendente').show();
		if(!PDV_FINALIZANDO && !$('#pdv-pay-valor').val()){
			$('#pdv-pay-valor').val(pdvFormatValorInput(rest > 0 ? rest : total));
		}
	}

	// sincroniza slots legados (máx. 3)
	pdvSyncSlotsLegados();
}

function pdvSyncSlotsLegados(){
	// consolida por tipo e preenche até 3 slots (limite do backend)
	var map = {};
	var order = [];
	PAGAMENTOS.forEach(function(p){
		if(!map[p.tipo]){
			map[p.tipo] = {tipo: p.tipo, nome: p.nome, valor: 0};
			order.push(p.tipo);
		}
		map[p.tipo].valor += parseFloat(p.valor) || 0;
	});
	var slots = order.map(function(t){ return map[t]; });

	VALORPAG1 = 0; VALORPAG2 = 0; VALORPAG3 = 0;
	TIPOPAG1 = ''; TIPOPAG2 = ''; TIPOPAG3 = '';

	if(slots[0]){ TIPOPAG1 = slots[0].tipo; VALORPAG1 = parseFloat(slots[0].valor.toFixed(2)); }
	if(slots[1]){ TIPOPAG2 = slots[1].tipo; VALORPAG2 = parseFloat(slots[1].valor.toFixed(2)); }
	if(slots[2]){
		var v3 = slots[2].valor;
		for(var i=3;i<slots.length;i++){ v3 += slots[i].valor; }
		TIPOPAG3 = slots[2].tipo;
		VALORPAG3 = parseFloat(v3.toFixed(2));
	}

	var totalPago = pdvSomaPagamentos();
	$('#valor_recebido').val(totalPago > 0 ? totalPago : '');
	if(TIPOPAG1){
		$('#tipo-pagamento').val(TIPOPAG1);
	}
	try{
		if(TIPOPAG1) $('#tipo_pagamento_1').val(TIPOPAG1);
		if(TIPOPAG2) $('#tipo_pagamento_2').val(TIPOPAG2);
		if(TIPOPAG3) $('#tipo_pagamento_3').val(TIPOPAG3);
		$('#valor_pagamento_1').val(VALORPAG1 || '');
		$('#valor_pagamento_2').val(VALORPAG2 || '');
		$('#valor_pagamento_3').val(VALORPAG3 || '');
	}catch(e){}
}

function pdvAddPagamento(tipo, nome){
	if(PDV_FINALIZANDO) return;
	var rest = pdvRestante();
	if(rest <= 0){
		swal("Atenção", "O valor total já foi coberto.", "info");
		return;
	}
	var valor = pdvParseMoney($('#pdv-pay-valor').val());
	if(valor <= 0){
		// se não digitou, usa o restante automaticamente
		valor = rest;
	}
	if(valor <= 0){
		swal("Atenção", "Informe um valor maior que zero.", "warning");
		$('#pdv-pay-valor').focus();
		return;
	}
	if(valor > rest + 0.009){
		// permite troco apenas em dinheiro
		if(tipo !== '01'){
			swal("Atenção", "Valor maior que o restante. Para troco use Dinheiro, ou ajuste o valor.", "warning");
			return;
		}
	}
	// baixa parcial: não ultrapassar restante (exceto dinheiro com troco)
	var aplicado = valor;
	if(tipo !== '01' && valor > rest) aplicado = rest;
	if(tipo === '01' && valor > rest){
		// dinheiro com troco: registra o valor total recebido, restante zera
		aplicado = valor;
	}

	PAGAMENTOS.push({tipo: tipo, nome: nome, valor: parseFloat(aplicado.toFixed(2))});

	var novoRest = pdvRestante();
	$('#pdv-pay-valor').val(novoRest > 0 ? pdvFormatValorInput(novoRest) : '');
	pdvAtualizaResumoPagamento();

	// valor completo → finaliza e imprime cupom automaticamente
	if(novoRest <= 0.009 && pdvTotalLiquido() > 0 && PAGAMENTOS.length > 0){
		pdvAutoFinalizarVenda();
	}
}

function pdvAutoFinalizarVenda(){
	if(PDV_FINALIZANDO) return;
	PDV_FINALIZANDO = true;
	pdvSyncSlotsLegados();
	try{
		$('#pdv-pay-finalizar-wrap').show();
		$('#pdv-pay-pendente').hide();
		$('#pdv-pay-methods button').prop('disabled', true);
		$('#pdv-pay-valor').prop('disabled', true);
	}catch(e){}
	setTimeout(function(){
		finalizarVenda('nao_fiscal');
	}, 150);
}

function pdvRemoverPagamento(idx){
	if(idx < 0 || idx >= PAGAMENTOS.length) return;
	PAGAMENTOS.splice(idx, 1);
	var rest = pdvRestante();
	$('#pdv-pay-valor').val(rest > 0 ? pdvFormatValorInput(rest) : '');
	pdvAtualizaResumoPagamento();
}

function pdvResetPagamentos(){
	PAGAMENTOS = [];
	VALORPAG1 = 0; VALORPAG2 = 0; VALORPAG3 = 0;
	TIPOPAG1 = ''; TIPOPAG2 = ''; TIPOPAG3 = '';
	$('#valor_recebido').val('');
	var total = pdvTotalLiquido();
	$('#pdv-pay-valor').val(total > 0 ? pdvFormatValorInput(total) : '');
	pdvAtualizaResumoPagamento();
}

function pdvPayUsarRestante(){
	var rest = pdvRestante();
	if(rest <= 0) rest = pdvTotalLiquido();
	$('#pdv-pay-valor').val(pdvFormatValorInput(rest));
	$('#pdv-pay-valor').focus();
}


function pdvAplicarDescontoDoCampo(){
	var v = pdvParseMoney($('#pdv-pay-valor').val());
	if(v <= 0){
		swal("Desconto", "Digite o valor do desconto e pressione −", "info");
		pdvFocarValorPagamento();
		return;
	}
	var maxDesc = TOTAL + VALORBAIRRO + VALORACRESCIMO;
	if(v > maxDesc) v = maxDesc;
	DESCONTO = parseFloat(v.toFixed(2));
	$('#valor_desconto').html(formatReal(DESCONTO));
	atualizaTotal();
	pdvAtualizaResumoPagamento();
	var rest = pdvRestante();
	$('#pdv-pay-valor').val(rest > 0 ? pdvFormatValorInput(rest) : '');
	pdvFocarValorPagamento();
}

function pdvAplicarAcrescimoDoCampo(){
	var v = pdvParseMoney($('#pdv-pay-valor').val());
	if(v <= 0){
		swal("Acréscimo", "Digite o valor do acréscimo e pressione +", "info");
		pdvFocarValorPagamento();
		return;
	}
	VALORACRESCIMO = parseFloat(v.toFixed(2));
	if(typeof $('#valor_acrescimo').html === 'function' || $('#valor_acrescimo').length){
		$('#valor_acrescimo').html(formatReal(VALORACRESCIMO));
	}
	atualizaTotal();
	pdvAtualizaResumoPagamento();
	var rest = pdvRestante();
	$('#pdv-pay-valor').val(rest > 0 ? pdvFormatValorInput(rest) : '');
	pdvFocarValorPagamento();
}

function pdvPayDesconto(){
	setaDesconto();
	setTimeout(function(){
		pdvAtualizaResumoPagamento();
		var rest = pdvRestante();
		$('#pdv-pay-valor').val(rest > 0 ? pdvFormatValorInput(rest) : '');
	}, 400);
}

function pdvPayAcrescimo(){
	setaAcresicmo();
	setTimeout(function(){
		pdvAtualizaResumoPagamento();
		var rest = pdvRestante();
		$('#pdv-pay-valor').val(rest > 0 ? pdvFormatValorInput(rest) : '');
	}, 400);
}

function pdvAbrirPagamento(){
	if(!ITENS.length){
		swal("Atenção", "Adicione itens antes de finalizar.", "warning");
		return;
	}
	if(typeof caixaAberto !== 'undefined' && !caixaAberto){
		swal("Erro", "Abra o caixa para vender!!", "error");
		return;
	}
	PAGAMENTOS = [];
	PDV_FINALIZANDO = false;
	pdvResetPagamentos();
	pdvAtualizaResumoPagamento();
	pdvRenderAtalhosNosBotoes();
	try{
		$('#pdv-pay-methods button').prop('disabled', false);
		$('#pdv-pay-valor').prop('disabled', false);
	}catch(e){}
	try{ $('#codBarras').blur().prop('readonly', true); }catch(e){}
	document.body.classList.add('pdv-modo-pagamento');
	$('#pdv-painel-itens').hide();
	$('#pdv-painel-pagamento').show();
	setTimeout(pdvFocarValorPagamento, 30);
	setTimeout(pdvFocarValorPagamento, 120);
	setTimeout(pdvFocarValorPagamento, 280);
}

function pdvFecharPagamento(){
	document.body.classList.remove('pdv-modo-pagamento');
	$('#pdv-painel-pagamento').hide();
	$('#pdv-painel-itens').show();
	try{ $('#codBarras').prop('readonly', false); focarCodigoBarras(); }catch(e){}
}

function pdvEmPagamento(){
	return document.body.classList.contains('pdv-modo-pagamento') || $('#pdv-painel-pagamento').is(':visible');
}

// Pagamento inline + botão finalizar (atalho vem de /frenteCaixa/config via montaAtalhos)
$(function(){
	$('#finalizar-venda').off('click').on('click', function(e){
		e.preventDefault();
		pdvAbrirPagamento();
	});

	// ESC volta aos itens quando estiver no pagamento
	$(document).off('keydown.pdvEscPay').on('keydown.pdvEscPay', function(e){
		if((e.key === 'Escape' || e.keyCode === 27) && typeof pdvEmPagamento === 'function' && pdvEmPagamento()){
			e.preventDefault();
			pdvFecharPagamento();
			return false;
		}
	});

	$(document).on('click', '#pdv-pay-valor', function(){
		pdvFocarValorPagamento();
	});

	// Letras = atalho de pagamento; números digitam o valor (só no modo pagamento)
	$(document).off('keydown.pdvPayKey').on('keydown.pdvPayKey', function(e){
		if(typeof pdvEmPagamento !== 'function' || !pdvEmPagamento()) return;

		var tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
		var id = e.target ? (e.target.id || '') : '';
		if(tag === 'textarea' || tag === 'select') return;
		if(tag === 'input' && id !== 'pdv-pay-valor' && id !== '') return;

		var key = (e.key || '');
		var keyLow = key.toLowerCase();

		if(e.key === 'Backspace' || e.key === 'Delete' || e.key === 'Tab' || e.key === 'ArrowLeft' || e.key === 'ArrowRight' || e.key === 'Home' || e.key === 'End'){
			return;
		}
		if(e.key === 'Enter'){
			e.preventDefault();
			return false;
		}
		if(/^[0-9.,]$/.test(key)){
			if(id !== 'pdv-pay-valor'){
				e.preventDefault();
				var el = document.getElementById('pdv-pay-valor');
				if(el){
					el.focus();
					el.value = String(el.value || '') + key;
				}
			}
			return;
		}
		// Desconto (− ou -) e Acréscimo (+)
		if((key === '-' || key === '_' || key === 'Subtract' || e.keyCode === 109 || e.keyCode === 189) && !e.ctrlKey){
			e.preventDefault();
			e.stopPropagation();
			pdvAplicarDescontoDoCampo();
			return false;
		}
		if((key === '+' || key === '=' || key === 'Add' || e.keyCode === 107 || e.keyCode === 187) && !e.ctrlKey){
			e.preventDefault();
			e.stopPropagation();
			pdvAplicarAcrescimoDoCampo();
			return false;
		}

		if(keyLow.length === 1 && /[a-z]/.test(keyLow) && !e.ctrlKey && !e.altKey && !e.metaKey){
			var map = pdvMapaAtalhosPagamento();
			if(map[keyLow]){
				e.preventDefault();
				e.stopPropagation();
				pdvAddPagamento(map[keyLow].tipo, map[keyLow].nome);
				setTimeout(pdvFocarValorPagamento, 50);
				return false;
			}
		}
	});
});

function pdvImprimirCupom(vendaId, tipo){
	tipo = tipo || 'nao_fiscal';
	var url = path + 'nfce/imprimirNaoFiscal/' + vendaId;
	if(tipo === 'fiscal') url = path + 'nfce/imprimir/' + vendaId;

	if(QZ_ATIVO && IMPRESSORA_NOME && typeof QzPdv !== 'undefined'){
		return QzPdv.printCupom(IMPRESSORA_NOME, vendaId, IMPRESSORA_MODELO, tipo)
			.catch(function(err){
				console.error('QZ falhou, abrindo PDF', err);
				window.open(url, '_blank');
			});
	}
	window.open(url, '_blank');
	return Promise.resolve();
}

function finalizarVenda(acao) {

	// exige cobertura total (exceto conta crédito)
	if(acao != 'credito'){
		pdvSyncSlotsLegados();
		var restCheck = pdvRestante();
		var totalCheck = pdvTotalLiquido();
		if(totalCheck <= 0){
			swal("Atenção", "Total da venda inválido.", "warning");
			return;
		}
		if(restCheck > 0.009){
			swal("Atenção", "Ainda resta R$ " + formatReal(restCheck) + " a pagar. Aplique formas de pagamento até zerar o restante.", "warning");
			return;
		}
		if(!PAGAMENTOS.length && !TIPOPAG1){
			swal("Atenção", "Selecione ao menos uma forma de pagamento.", "warning");
			return;
		}
	}

	let validCpf = validaCpf();
	if(validCpf == true || acao != 'fiscal'){
		
		let valorRecebido = $('#valor_recebido').val();
		let troco = 0;
		try{
			troco = typeof pdvCalcularTrocoAtual === 'function' ? pdvCalcularTrocoAtual() : 0;
		}catch(e){ troco = 0; }
		if(!troco && valorRecebido && String(valorRecebido).length > 0){
			var totLiq = (TOTAL + VALORACRESCIMO + VALORBAIRRO - DESCONTO);
			var vr = parseFloat(valorRecebido);
			if(!isNaN(vr) && vr > totLiq){
				troco = parseFloat((vr - totLiq).toFixed(2));
			}
		}

		let desconto = DESCONTO;

		let obs = $('#obs').val();

		let js = { 
			itens: ITENS,
			cliente: CLIENTE != null ? CLIENTE.id : null,
			valor_total: TOTAL,
			acrescimo: VALORBAIRRO + VALORACRESCIMO,
			troco: troco,
			tipo_pagamento: $('#tipo-pagamento').val(),
			forma_pagamento: '',
			dinheiro_recebido: valorRecebido ? valorRecebido : TOTAL,
			acao: acao,
			nome: $('#nome').val(),
			cpf: $('#cpf').val(),
			delivery_id: (function(){
				var d = $('#delivery_id').val();
				if(d && d !== '0' && d !== 'null') return d;
				try{ d = sessionStorage.getItem('pdv_delivery_id'); }catch(e){ d = null; }
				if(d && d !== '0') return d;
				if(typeof PDV_DELIVERY_FATURANDO !== 'undefined' && PDV_DELIVERY_FATURANDO) return PDV_DELIVERY_FATURANDO;
				return 0;
			})(),
			pedido_delivery_id: (function(){
				var d = $('#delivery_id').val();
				if(d && d !== '0' && d !== 'null') return d;
				try{ d = sessionStorage.getItem('pdv_delivery_id'); }catch(e){ d = null; }
				if(d && d !== '0') return d;
				if(typeof PDV_DELIVERY_FATURANDO !== 'undefined' && PDV_DELIVERY_FATURANDO) return PDV_DELIVERY_FATURANDO;
				return 0;
			})(),
			pedido_local: $('#pedidoLocal').val() ? true : false,
			codigo_comanda: COMANDA,
			desconto: desconto ? desconto : 0,
			observacao: obs,
			tipo_pagamento_1: TIPOPAG1,
			tipo_pagamento_2: TIPOPAG2,
			tipo_pagamento_3: TIPOPAG3,
			valor_pagamento_1: VALORPAG1,
			valor_pagamento_2: VALORPAG2,
			valor_pagamento_3: VALORPAG3,
			agendamento_id: $('#agendamento_id').val(),
			orcamento_id: ORCAMENTOID,
			bandeira_cartao: $('#bandeira_cartao').val() ? $('#bandeira_cartao').val() : '99',
			cAut_cartao: $('#cAut_cartao').val() ? $('#cAut_cartao').val() : '',
			cnpj_cartao: $('#cnpj_cartao').val() ? $('#cnpj_cartao').val() : '',
			descricao_pag_outros: $('#descricao_pag_outros').val() ? $('#descricao_pag_outros').val() : '',
		}

		console.log(js)
		let token = $('#_token').val();

		if(acao != 'credito'){
			$('#btn_nao_fiscal').addClass('disabled')
			$.ajax
			({
				type: 'POST',
				url: path + 'vendasCaixa/save',
				dataType: 'json',
				data: {
					venda: js,
					_token: token
				},
				success: function(e){
					// Garante status fd no pedido delivery após finalizar no caixa
					var delivId = 0;
					try {
						delivId = parseInt($('#delivery_id').val(), 10) || 0;
						if(!delivId){ try{ delivId = parseInt(sessionStorage.getItem('pdv_delivery_id')||'0',10)||0; }catch(err){} }
						if(!delivId && typeof PDV_DELIVERY_FATURANDO !== 'undefined') delivId = parseInt(PDV_DELIVERY_FATURANDO||0,10)||0;
						if(!delivId && e && e.pedido_delivery_id) delivId = parseInt(e.pedido_delivery_id,10)||0;
					} catch(errId){}
					if(delivId > 0){
						try {
							$.ajax({
								url: (typeof path!=='undefined'?path:'/') + 'pedidosDelivery/marcarFaturado/' + delivId,
								method: 'GET',
								async: false,
								cache: false
							});
						} catch(errFd){ console.warn('marcarFaturado', errFd); }
						try{ sessionStorage.removeItem('pdv_delivery_id'); }catch(err){}
						try{ PDV_DELIVERY_FATURANDO = 0; }catch(err){}
						$('#delivery_id').val('0');
					}

					if(acao == 'fiscal'){
						$('#preloader2').css('display', 'block');
						$('#preloader9').css('display', 'block');
						emitirNFCe(e.id);	
					} else{
						// finalização automática: imprime cupom e reinicia o PDV
						try {
							if (typeof pdvImprimirCupom === 'function') {
								pdvImprimirCupom(e.id, 'nao_fiscal');
							} else {
								window.open(path + 'nfce/imprimirNaoFiscal/' + e.id, '_blank');
							}
						} catch (err) {
							console.error(err);
						}
						// guarda troco para exibir 10s no botão após reiniciar o PDV
						try{
							if(troco && troco > 0.009){
								sessionStorage.setItem('pdv_ultimo_troco', String(troco));
								pdvMostrarTrocoNoBotao(troco, 10);
							}else{
								sessionStorage.removeItem('pdv_ultimo_troco');
							}
						}catch(errT){}
						setTimeout(function () {
							location.href = path + 'frenteCaixa';
						}, 500);
					}

				}, error: function(e){
					console.log(e)
					PDV_FINALIZANDO = false;
					$('#preloader2').css('display', 'none');
					$('#preloader9').css('display', 'none');
					try{
						$('#pdv-pay-methods button').prop('disabled', false);
						$('#pdv-pay-valor').prop('disabled', false);
					}catch(err){}
					pdvFecharPagamento();
				}

			});
		}else{
			// let valorUltrapassadoConfirma = true;
			// if(CLIENTE.limite_venda < TOTALEMABERTOCLIENTE+TOTAL){
			// 	valorUltrapassadoConfirma = confirm("Valor do limite de conta crédito ultrapassado, confirma venda?!");
			// }
			if(CLIENTE == null){
				swal("Alerta", "Informe um cliente para conta crédito", "warning")
			}else{
				if(CLIENTE.limite_venda < parseFloat(CLIENTE.totalEmAberto) + TOTAL){
					swal({
						text: "Valor do limite de conta crédito ultrapassado, confirma a venda?!",
						title: 'Cuidado',
						icon: 'warning',
						buttons: ["Não", "Vender"],
					}).then(sim => {
						if (sim) {
							salvarCredito(js, token)
						}else{
							$('#preloader2').css('display', 'none');
							$('#preloader9').css('display', 'none');
							pdvFecharPagamento()
						}
					});

				}else{
					salvarCredito(js, token)
				}
			}
			
		}
	}else{
		// Materialize.toast('CPF Inválido!', 5000);
		swal('Erro', 'CPF Inválido!', 'error')
	}

}

function salvarCredito(js, token){
	$.ajax
	({
		type: 'POST',
		url: path + 'vendas/salvarCrediario',
		dataType: 'json',
		data: {
			venda: js,
			_token: token
		},
		success: function(e){
			pdvFecharPagamento()

			pdvImprimirCupom(e.id, 'nao_fiscal');
			// $('#modal-credito').modal('open');
			// $('#evento-conta-credito').html('Venda salva na conta crédito do cliente ' +
			// 	CLIENTE.razao_social)
			swal("Sucesso", "Venda salva na conta crédito do cliente " + CLIENTE.razao_social, "success")
			.then(() => {
				location.href = path+'frenteCaixa'
			})

		}, error: function(e){
			console.log(e)
			$('#preloader2').css('display', 'none');
			$('#preloader9').css('display', 'none');
			pdvFecharPagamento()
		}

	});
}

function emitirNFCe(vendaId){

	// $('#modal-venda').modal('close')
	// $('#preloader_'+vendaId).css('display', 'inline-block');
	$('#btn-cpf').addClass('spinner')
	$('#btn-cpf').addClass('disabled')
	$('#btn_envia_'+vendaId).addClass('spinner')
	$('#btn_envia_'+vendaId).addClass('disabled')
	$('#btn_envia_grid_'+vendaId).addClass('spinner')
	$('#btn_envia_grid_'+vendaId).addClass('disabled')

	let token = $('#_token').val();
	$.ajax
	({
		type: 'POST',
		url: path + 'nfce/gerar',
		dataType: 'json',
		data: {
			vendaId: vendaId,
			_token: token
		},
		success: function(e){
			console.log(e)
			$('#modal-cpf-nota').modal('hide')
			// $('#preloader_'+vendaId).css('display', 'none');
			$('#btn-cpf').removeClass('spinner')
			$('#btn-cpf').removeClass('disabled')
			$('#btn_envia_'+vendaId).removeClass('spinner')
			$('#btn_envia_'+vendaId).removeClass('disabled')
			$('#btn_envia_grid_'+vendaId).removeClass('spinner')
			$('#btn_envia_grid_'+vendaId).removeClass('disabled')


			let recibo = e;
			let retorno = recibo.substring(0,4);
			let mensagem = recibo.substring(5,recibo.length);
			if(retorno == 'Erro'){
				try{
					let m = JSON.parse(mensagem);
					// $('#modal-alert-erro').modal('open');
					// $('#evento-erro').html("[" + m.protNFe.infProt.cStat + "] : " + m.protNFe.infProt.xMotivo)
					swal("Algo deu errado!", "[" + m.protNFe.infProt.cStat + "] : " + m.protNFe.infProt.xMotivo, "error")
					.then(() => {
						location.reload()
					})
				}catch{
					// $('#modal-alert-erro').modal('open');
					// $('#evento-erro').html(e)
					swal("Algo deu errado!", e, "error").then(() => {
						location.reload()
					})
				}


			}
			else if(retorno == 'erro'){
				// $('#modal-alert-erro').modal('show');
				// $('#evento-erro').html("WebService sefaz em manutenção, falha de comunicação SOAP")
				swal("Algo deu errado!", "WebService sefaz em manutenção, falha de comunicação SOAP", "error").then(() => {
					location.reload()
				})


			}
			else if(e == 'Apro'){
				swal("Cuidado", "Esta NF já esta aprovada, não é possível enviar novamente!", "warning").then(() => {
					location.reload()
				})
				// var $toastContent = $('<span>Esta NF já esta aprovada, não é possível enviar novamente!</span>').add($('<button class="btn-flat toast-action">OK</button>'));
				// Materialize.toast($toastContent, 5000);
			}
			else{
				pdvFecharPagamento()
				swal("Sucesso", "NFCe gerada com sucesso RECIBO: " +recibo, "success")
				.then(() => {
					// pdvImprimirCupom(vendaId, 'fiscal');
					// location.reload()

					if(IMPRIMIR_CUPOM_AUTOMATICO == 0){
						pdvImprimirCupom(vendaId, 'fiscal');
						location.href=path+'frenteCaixa';
					}else{
						gerarArquivoPDV(vendaId, 'fiscal');
						setTimeout(() => {
							location.href=path+'frenteCaixa';
						}, 1000)
					}
				})
				// $('#evento').html("NFCe gerada com sucesso RECIBO: " +recibo)
				
			}
			$('#btn_envia_'+vendaId).removeClass('spinner')
			$('#btn_envia_grid_'+vendaId).removeClass('spinner')
			// $('#preloader2').css('display', 'none');
			// $('#preloader9').css('display', 'none');
			// $('#preloader1').css('display', 'none');
		}, error: function(err){

			// $('#preloader_'+vendaId).css('display', 'none');
			$('#btn-cpf').removeClass('spinner')
			$('#btn-cpf').removeClass('disabled')
			$('#btn_envia_'+vendaId).removeClass('spinner')
			$('#btn_envia_'+vendaId).removeClass('disabled')
			$('#btn_envia_grid_'+vendaId).removeClass('spinner')
			$('#btn_envia_grid_'+vendaId).removeClass('disabled')


			// deletarVenda(vendaId)
			swal("Algo errado", "Erro ao enviar NFC-e", "error").then(() => {
				location.reload()
			})
			// var $toastContent = $('<span>Erro ao enviar NFC-e</span>').add($('<button class="btn-flat toast-action">OK</button>'));
			// Materialize.toast($toastContent, 5000);
			// $('#preloader2').css('display', 'none');
			// $('#preloader9').css('display', 'none');

			let js = err.responseJSON;
			console.log(js)
			if(js.message){
				swal("Algo errado", js.message, "error")

			}else{
				let err = "";
				js.map((v) => {
					err += v + "\n";
				});
				// alert(err);
				swal("Erro", err, "warning")

			}
			$('#btn-cpf').removeClass('spinner')
			

			// $('#preloader1').css('display', 'none');
			
		}
	})

}

function deletarVenda(id){
	$.get(path + 'nfce/deleteVenda/'+id)
	.done((data) => {
		console.log(data)
	})
	.fail((err) => {
		console.log(err)
	})
	
}

function redireciona(){
	location.href=path+'frenteCaixa';
}

function modalCancelar(id){
	$('#modal').modal('show');
	$('#venda_id').val(id)
}


function cancelar(){

	$('#btn_cancelar_nfce').addClass('spinner');

	let justificativa = $('#justificativa').val();
	let id = $('#venda_id').val();
	let token = $('#_token').val();
	$.ajax
	({
		type: 'POST',
		data: {
			id: id,
			justificativa: justificativa,
			_token: token
		},
		url: path + 'nfce/cancelar',
		dataType: 'json',
		success: function(e){
			console.log(e)
			$('#btn_cancelar_nfce').removeClass('spinner');
			
			// alert(e.retEvento.infEvento.xMotivo)
			swal("Sucesso", e.retEvento.infEvento.xMotivo, "success")
			.then((v) => {
				location.reload()
			})

		}, error: function(e){
			$('#btn_cancelar_nfce').removeClass('spinner');

			console.log(e)
			let js = e.responseJSON;
			if(e.status == 404){
				// alert(js.mensagem)
				swal("Erro", js.mensagem, "warning")

			}else{
				// alert(js.retEvento.infEvento.xMotivo)
				swal("Erro", js.retEvento.infEvento.xMotivo, "warning")

				// Materialize.toast('Erro de comunicação contate o desenvolvedor', 5000)
				
			}
		}
	});
}

function cancelarSubstituicao(){

	$('#btn_cancelar_nfce2').addClass('spinner');

	let justificativa = $('#justificativa2').val();
	let chaveRef = $('#chaveRef').val();
	let id = $('#venda_id').val();
	let token = $('#_token').val();
	$.ajax
	({
		type: 'POST',
		data: {
			id: id,
			justificativa: justificativa,
			chaveRef: chaveRef,
			_token: token
		},
		url: path + 'nfce/cancelarSubstituicao',
		dataType: 'json',
		success: function(e){
			console.log(e)
			$('#btn_cancelar_nfce2').removeClass('spinner');
			
			// alert(e.retEvento.infEvento.xMotivo)
			swal("Sucesso", e.retEvento.infEvento.xMotivo, "success")
			.then((v) => {
				location.reload()
			})

		}, error: function(e){
			$('#btn_cancelar_nfce2').removeClass('spinner');

			let js = e.responseJSON;
			console.log(js)

			if(e.status == 404){
				// alert(js.mensagem)
				swal("Erro", js.mensagem, "warning")

			}else{
				// alert(js.retEvento.infEvento.xMotivo)
				swal("Erro", js.retEvento.infEvento.xMotivo, "warning")

				// Materialize.toast('Erro de comunicação contate o desenvolvedor', 5000)
				
			}
		}
	});
}

function verItens(){
	$('#modal-itens').modal('open');
	let t = montaTabela();
	$('#body-modal').html(t);

}

function modalWhatsApp(){
	$('#modal-whatsApp').modal('show')
}

function enviarWhatsApp(){
	let celular = $('#celular').val();
	let texto = $('#texto').val();

	let mensagem = texto.split(" ").join("%20");

	let celularEnvia = '55'+celular.replace(' ', '');
	celularEnvia = celularEnvia.replace('-', '');
	let api = 'https://api.whatsapp.com/send?phone='+celularEnvia
	+'&text='+mensagem;
	window.open(api)
}

$('#btn-apontar2').click(() => {
	let tipo = $('#tipo-pesquisa-pedido').val()
	let cod = $('#cod-comanda2').val()
	if(tipo == 'comanda'){
		apontarComanda3(cod)
	}else{
		apontarMesa2(cod)
	}
})

function apontarMesa2(cod){
	console.clear()

	$.get(path+'mesas/emAberto')
	.done((data) => {
		DATAMESA = data
		console.log(DATAMESA)
		$('#modal-mesa').modal('show')
		$('.prt').css('display', 'none')
		verDetalhes(cod)
	})
	.fail((err) => {
		console.log(err)
		swal("Erro", "Erro ao buscar mesas", "error")
	})
}

function apontarComanda3(cod){

	console.log(cod)
	$.get(path+'pedidos/itensParaFrenteCaixa', {cod: cod})
	.done((success) => {
		console.log(success)
		montarComanda(success, (rs) => {
			console.log(rs)
			if(rs){
				if(success[0]){
					COMANDA = success[0].pedido_id;
					$('#modal-comanda').modal('hide')
					swal("", "Comanda setada!!!", "success")
					.then(() => {
						// window.open(path + 'pedidos/imprimirPedido/' + success[0].pedido_id)
					})
				}else{
					swal("", "Comanda sem nenhum item!!", "warning")
				}

			}
		})
	})
	.fail((err) => {
		if(err.status == 401){
			swal("", "Nada encontrado!!!", "error")
		}
		console.log(err)
	})
}

function apontarComanda(){
	let cod = $('#cod-comanda').val()
	$.get(path+'pedidos/itensParaFrenteCaixa', {cod: cod})
	.done((success) => {

		montarComanda(success, (rs) => {
			if(rs){
				if(success[0]){
					COMANDA = success[0].pedido_id;
					$('#modal-comanda').modal('hide')
					swal("", "Comanda setada!!!", "success")
				}else{
					swal("", "Comanda sem nenhum item!!", "warning")
				}

			}
		})
	})
	.fail((err) => {
		if(err.status == 401){
			swal("", "Nada encontrado!!!", "error")
		}
		console.log(err)
	})
}

function montarComanda(itens, call){
	let cont = 0;
	itens.map((v) => {
		let nome = '';
		let valorUnit = 0;
		if(v.sabores.length > 0){

			let cont = 0;
			v.sabores.map((sb) => {
				cont++;
				valorUnit = v.maiorValor;
				nome += sb.produto.produto.nome + 
				(cont == v.sabores.length ? '' : ' | ')
			})


		}else{
			nome = v.produto.nome;
			valorUnit = v.produto.valor_venda
		}

		let item = {
			cont: cont+1,
			id: v.produto_id,
			nome: nome,
			quantidade: v.quantidade,
			valor: (parseFloat(valorUnit) + parseFloat(v.valorAdicional)) + "",
			pizza: v.maiorValor ? true : false,
			itemPedido: v.item_pedido
		}

		ITENS.push(item)
		TOTAL += parseFloat(item.valor)*(item.quantidade);
		cont++;
	});
	let t = montaTabela();

	atualizaTotal();
	$('#body').html(t);
	call(true)
}

$('#acrescimo').keyup(() => {
	let acrescimo = $('#acrescimo').val();
	if(acrescimo > 0) $('#desconto').val('0')

		let total = TOTAL+VALORBAIRRO;
	
	if(acrescimo.substring(0, 1) == "%"){

		let perc = acrescimo.substring(1, acrescimo.length);

		VALORACRESCIMO = total * (perc/100);


	}else{
		acrescimo = acrescimo.replace(",", ".")
		VALORACRESCIMO = parseFloat(acrescimo)
	}

	if(acrescimo.length == 0) VALORACRESCIMO = 0;
	atualizaTotal();


})

function consultarNFCe(id){
	$('#btn_consulta_' + id).addClass('spinner')
	$('#btn_consulta_grid_' + id).addClass('spinner')
	$.get(path + 'nfce/consultar/'+id)
	.done((data) => {
		$('#btn_consulta_' + id).removeClass('spinner')
		$('#btn_consulta_grid_' + id).removeClass('spinner')

		console.log(data)
		let js = JSON.parse(data)
		console.log(js)
		swal("Consulta", "[" + js.protNFe.infProt.cStat + "] " + js.protNFe.infProt.xMotivo ,"success");
	})
	.fail((err) => {
		$('#btn_consulta_' + id).removeClass('spinner')
		$('#btn_consulta_grid_' + id).removeClass('spinner')
		console.log(err)
	})
}

$('#btn-plus').click((target) => {
	let quantidade = parseInt($('#quantidade').val());
	$('#quantidade').val(quantidade+1)
})

/* Múltiplo removido — pagamento parcial é feito no painel inline do PDV */
function somaMultiplo(){ /* legado desativado */ }
//modal-venda

function gerarArquivoPDV(id, tipo){
	$.get(path + 'nfce/gerarArquivo', {id: id, tipo: tipo})
	.done((res) => {
		console.log(res)
	})
	.fail((fail) => {
		console.log(fail)
		swal("Erro", "Erro ao gerar arquivo de impressão", "error");
	})
}

function apontarOrcamento(){
	let id = $('#kt_select2_4').val();
	if(id){
		buscaOrcamento(id)
	}
}

function buscaOrcamento(id){
	$.get(path + 'orcamentoVenda/find/'+id)
	.done((res) => {
		ITENS = [];
		ORCAMENTOID = id
		let cont = 1;
		let total = 0
		res.itens.map((i) => {
			console.log(i)
			let item = {
				cont: cont++,
				id: i.produto.id,
				nome: i.produto.nome,
				quantidade: i.quantidade,
				valor: parseFloat(i.valor),
				pizza: false,
				itemPedido: null
			}

			ITENS.push(item)
			total += parseFloat(i.valor)*i.quantidade
		})

		let t = montaTabela();

		TOTAL = total

		atualizaTotal();
		$('#body').html(t);
		let codigo_comanda = $('#codigo_comanda_hidden').val();

		$('#modal-orcamento').modal('hide')
	})
	.fail((err) => {
		console.log(err)
		swal("Erro", "Erro ao buscar orçamento", "error")
	})
}

var DATAMESA = []
$('#btn-modal-mesa').click(() => {});

var COMANDASMESA = []
/* verDetalhes substituido */

/* verMesas substituido */

var COMANDAID = 0
function verPedido(id){
	let js = COMANDASMESA.filter((x) => {
		return x.id == id
	})
	js = js[0]
	let itens = js.itens
	COMANDAID = id
	console.log(js)
	$('#modal-mesa').modal('hide')
	$('#modal-itens').modal('show')

	html = ''
	itens.map((i) => {
		html += '<tr class="datatable-row">'

		html += '<td class="datatable-cell" style="width: 300px;">'
		html += i.produto.nome
		html += '</td>'

		html += '<td class="datatable-cell" style="width: 120px;">'
		html += i.quantidade
		html += '</td>'

		html += '<td class="datatable-cell" style="width: 120px;">'
		html += i.valor
		html += '</td>'

		html += '<td class="datatable-cell" style="width: 120px;">'
		html += i.valor * i.quantidade
		html += '</td>'

		html += '</tr>'
	})

	$('#table-itens').html(html)
}

function apontarComanda2(){
	console.log("comanda: ", COMANDAID)
	if(COMANDAID > 0){
		$.get(path+'pedidos/itensParaFrenteCaixa2', {id: COMANDAID})
		.done((success) => {

			montarComanda(success, (rs) => {
				if(rs){
					if(success[0]){
						COMANDA = success[0].pedido_id;
						$('#modal-comanda').modal('hide')
						swal("", "Comanda setada!!!", "success")
					}else{
						swal("", "Comanda sem nenhum item!!", "warning")
					}

				}
			})
			$('#modal-itens').modal('hide')
		})
		.fail((err) => {
			if(err.status == 401){
				swal("", "Nada encontrado!!!", "error")
			}
			swal("", "Erro inesperado!!!", "error")
			console.log(err)
			$('#modal-itens').modal('hide')
		})
	}
}

function montaAtalhos(){
	// Lê config
	if(ATALHOS == null){
		try { ATALHOS = JSON.parse($('#ATALHOS').val() || 'null'); } catch(e) { ATALHOS = null; }
	}
	if(ATALHOS == null || typeof ATALHOS !== 'object'){
		console.warn('ATALHOS não carregado');
		ATALHOS = {};
	}

	function normalizarTecla(t){
		t = String(t == null ? '' : t).trim().toLowerCase();
		if(!t) return '';
		t = t.replace(/^key/, '');
		return t;
	}

	var teclaFinalizar = normalizarTecla(ATALHOS.finalizar);
	var teclaReiniciar = normalizarTecla(ATALHOS.reiniciar);
	var teclaDinheiro = normalizarTecla(ATALHOS.forma_pagamento_dinheiro) || 'd';
	var teclaDebito = normalizarTecla(ATALHOS.forma_pagamento_debito) || 'e';
	var teclaCredito = normalizarTecla(ATALHOS.forma_pagamento_credito) || 'c';
	var teclaPix = normalizarTecla(ATALHOS.forma_pagamento_pix) || 'p';

	console.log('Atalhos PDV:', {
		finalizar: teclaFinalizar,
		reiniciar: teclaReiniciar,
		dinheiro: teclaDinheiro,
		debito: teclaDebito,
		credito: teclaCredito,
		pix: teclaPix
	});

	// Mousetrap: permite F-keys e atalhos mesmo com foco em input (codBarras)
	if(typeof Mousetrap !== 'undefined'){
		Mousetrap.prototype.stopCallback = function(e, element, combo){
			if(combo && /^f\d+$/i.test(combo)){
				return false; // F1-F12 sempre funcionam
			}
			// no modo pagamento, letras também
			if(typeof pdvEmPagamento === 'function' && pdvEmPagamento()){
				return false;
			}
			var tagName = (element && element.tagName) ? element.tagName.toLowerCase() : '';
			return tagName === 'input' || tagName === 'select' || tagName === 'textarea' || (element && element.isContentEditable);
		};

		function bindTecla(tecla, handler){
			tecla = normalizarTecla(tecla);
			if(!tecla) return;
			if(tecla === 'f1'){
				console.warn('F1 é reservado para Ajuda do PDV e não pode ser usado como atalho.');
				return;
			}
			try { Mousetrap.unbind(tecla); } catch(e) {}
			Mousetrap.bind(tecla, function(e){
				if(e.ctrlKey || e.metaKey || e.altKey) return true;
				if(e.preventDefault) e.preventDefault();
				handler(e);
				return false;
			});
		}

		for(var i=1;i<=12;i++){
			try { Mousetrap.unbind('f'+i); } catch(e) {}
		}

		bindTecla(teclaFinalizar, function(){
			if(typeof pdvEmPagamento === 'function' && pdvEmPagamento()) return;
			if(ITENS.length > 0){
				pdvAbrirPagamento();
			}else{
				swal("Cuidado", "Venda sem itens", "warning");
			}
		});
		bindTecla(teclaReiniciar, function(){
			location.href = '/frenteCaixa';
		});
		// Formas cadastradas na config
		(FORMAS_PAGAMENTO || []).forEach(function(f){
			var tk = String(f.tecla || '').trim().toLowerCase();
			if(!tk) return;
			bindTecla(tk, function(){
				pdvAtalhoPagamento(String(f.codigo || '99'), String(f.nome || 'Pagamento'));
			});
		});
		// fallback se não houver formas
		if(!(FORMAS_PAGAMENTO && FORMAS_PAGAMENTO.length)){
			bindTecla('d', function(){ pdvAtalhoPagamento('01', 'Dinheiro'); });
			bindTecla('e', function(){ pdvAtalhoPagamento('04', 'Cartão de Débito'); });
			bindTecla('c', function(){ pdvAtalhoPagamento('03', 'Cartão de Crédito'); });
			bindTecla('p', function(){ pdvAtalhoPagamento('17', 'Pagamento Instantâneo (PIX)'); });
		}
	}

	// Fallback nativo (não depende do Mousetrap) — captura F1-F12 em qualquer foco
	$(document).off('keydown.pdvAtalhosF').on('keydown.pdvAtalhosF', function(e){
		if(e.ctrlKey || e.metaKey || e.altKey) return;

		var key = (e.key || '').toLowerCase();
		// e.key = "F4" em navegadores modernos
		if(!/^f\d{1,2}$/.test(key)){
			// fallback keyCode 112-123
			if(e.keyCode >= 112 && e.keyCode <= 123){
				key = 'f' + (e.keyCode - 111);
			}else{
				return;
			}
		}

		if(teclaFinalizar && key === teclaFinalizar){
			e.preventDefault();
			e.stopPropagation();
			if(typeof pdvEmPagamento === 'function' && pdvEmPagamento()) return false;
			if(ITENS.length > 0){
				pdvAbrirPagamento();
			}else{
				swal("Cuidado", "Venda sem itens", "warning");
			}
			return false;
		}
		if(teclaReiniciar && key === teclaReiniciar){
			e.preventDefault();
			e.stopPropagation();
			location.href = '/frenteCaixa';
			return false;
		}
	});
}


$('#cancelar-subtituicao').click(() => {
	$('#modal').modal('hide')
	$('#modal2').modal('show')
})

$('#select-doc').change(() => {
	let tipo = $('#select-doc').val()
	if(tipo == 'CPF'){
		$('#tipo-doc').html('CPF')
		$('#cpf').attr("placeholder", "CPF")
		$('#cpf').mask('000.000.000-00', {reverse: true});
	}else{
		$('#tipo-doc').html('CNPJ')
		$('#cpf').attr("placeholder", "CNPJ")
		$('#cpf').mask('00.000.000/0000-00', {reverse: true});
	}
})




$(function(){
	try{
		if(typeof CATEGORIAS !== 'undefined' && CATEGORIAS.length && $('#prods').length && !$('#prods').children().length){
			categoria(CATEGORIAS[0].id);
		}
	}catch(e){}
});



// ===== Apontar pedido Delivery no PDV =====
function apontarDelivery(){
	var cod = ($('#cod-delivery').val() || '').toString().trim();
	if(!cod){
		swal("Atenção", "Informe o número do pedido delivery.", "warning");
		return;
	}
	$.get(path + 'pedidosDelivery/itensParaFrenteCaixa', { cod: cod })
	.done(function(res){
		if(!res || !res.itens || !res.itens.length){
			swal("Atenção", "Pedido sem itens ou não encontrado.", "warning");
			return;
		}
		montarPedidoDelivery(res, function(ok){
			if(ok){
				$('#modal-delivery').modal('hide');
				$('#cod-delivery').val('');
				swal("OK", "Pedido Delivery #" + res.pedido_id + " apontado no PDV!", "success");
			}
		});
	})
	.fail(function(err){
		var msg = "Pedido não encontrado.";
		if(err.status === 404) msg = "Pedido delivery não encontrado.";
		if(err.responseJSON && err.responseJSON.erro) msg = err.responseJSON.erro;
		swal("Erro", msg, "error");
	});
}

function montarPedidoDelivery(res, call){
	try{
		// limpa venda atual
		ITENS = [];
		TOTAL = 0;
		DESCONTO = parseFloat(res.desconto) || 0;
		VALORACRESCIMO = 0;
		VALORBAIRRO = parseFloat(res.valor_entrega) || 0;
		PAGAMENTOS = [];
		$('#body').html('');
		$('#valor_desconto').html(formatReal(DESCONTO));
		$('#valor_acrescimo').html(formatReal(0));

		var cont = 0;
		(res.itens || []).forEach(function(v){
			var nome = '';
			var valorUnit = 0;
			if(v.sabores && v.sabores.length > 0){
				var c = 0;
				v.sabores.forEach(function(sb){
					c++;
					nome += (sb.produto && sb.produto.produto ? sb.produto.produto.nome : (sb.nome || '')) + (c == v.sabores.length ? '' : ' | ');
				});
				valorUnit = parseFloat(v.maiorValor) || parseFloat(v.valor) || 0;
			}else if(v.produto){
				nome = v.produto.nome || (v.produto.produto ? v.produto.produto.nome : '');
				valorUnit = parseFloat(v.produto.valor_venda != null ? v.produto.valor_venda : v.produto.valor) || 0;
			}else{
				nome = v.nome || 'Item';
				valorUnit = parseFloat(v.valor) || 0;
			}
			var adicional = parseFloat(v.valorAdicional) || 0;
			var item = {
				cont: ++cont,
				id: v.produto_id || (v.produto ? v.produto.id : 0),
				nome: nome,
				quantidade: parseFloat(v.quantidade) || 1,
				valor: (valorUnit + adicional),
				pizza: !!v.maiorValor,
				itemPedido: v.id || null
			};
			ITENS.push(item);
			TOTAL += parseFloat(item.valor * item.quantidade);
		});

		$('#delivery_id').val(res.pedido_id || '');
		try{ if(res.pedido_id){ sessionStorage.setItem('pdv_delivery_id', String(res.pedido_id)); } }catch(e){}
		try{ PDV_DELIVERY_FATURANDO = res.pedido_id || 0; }catch(e){}
		if(res.observacao){
			$('#obs').val(res.observacao);
		}
		try{
			$('#valor_desconto').html(formatReal(DESCONTO));
		}catch(e){}

		var t = montaTabela();
		$('#body').html(t);
		atualizaTotal();
		if(typeof pdvAtualizaResumoPagamento === 'function'){
			try{ pdvAtualizaResumoPagamento(); }catch(e){}
		}
		call(true);
	}catch(e){
		console.error(e);
		swal("Erro", "Falha ao montar itens do pedido.", "error");
		call(false);
	}
}

$(document).on('shown.bs.modal', '#modal-delivery', function(){
	setTimeout(function(){ $('#cod-delivery').focus().select(); }, 200);
});
$(document).on('keypress', '#cod-delivery', function(e){
	if(e.which === 13){ e.preventDefault(); apontarDelivery(); }
});






// ===== Modais de apontamento: listas + foco + atalhos =====
function pdvApontUrl(rel){
	var base = (typeof path !== 'undefined' && path) ? path : '/';
	if(base.slice(-1) !== '/') base += '/';
	return base + rel.replace(/^\//,'');
}
function pdvApontFormatReal(v){
	try{ return formatReal(v); }catch(e){
		v = parseFloat(v)||0;
		return v.toFixed(2).replace('.',',');
	}
}
function pdvRenderListaVazia(el, msg){
	$(el).html('<div class="pdv-apont-empty">'+msg+'</div>');
}
function pdvFocoCampo(sel){
	var $el = $(sel);
	if(!$el.length) return;
	try{ $(document).off('focusin.bs.modal'); $(document).off('focusin.modal'); }catch(e){}
	setTimeout(function(){ try{ $el[0].focus(); if($el[0].select) $el[0].select(); }catch(e){} }, 50);
	setTimeout(function(){ try{ $el[0].focus(); }catch(e){} }, 200);
	setTimeout(function(){ try{ $el[0].focus(); }catch(e){} }, 400);
}
function carregarListaComandas(){
	var box = '#lista-comandas';
	$(box).html('<div class="pdv-apont-empty">Carregando comandas...</div>');
	$.ajax({ url: pdvApontUrl('pedidos/emAbertoComandas'), method: 'GET', dataType: 'json' })
	.done(function(lista){
		if(typeof lista === 'string'){ try{ lista = JSON.parse(lista); }catch(e){ lista = []; } }
		if(lista && !Array.isArray(lista)){
			if(Array.isArray(lista.comandas)) lista = lista.comandas;
			else if(Array.isArray(lista.data)) lista = lista.data;
			else lista = [];
		}
		if(!lista || !lista.length){
			pdvRenderListaVazia(box, 'Nenhuma comanda aberta.<br><small>Digite o número acima e clique em APONTAR.</small>');
			return;
		}
		var html = '';
		lista.forEach(function(c){
			var cod = String(c.comanda != null ? c.comanda : c.id);
			html += '<div class="pdv-apont-item" data-cod="'+ cod.replace(/"/g,'&quot;') +'">';
			html += '<div class="left"><strong>Comanda '+ cod +'</strong>';
			html += '<small>'+ (c.itens_count||0) +' item(ns)'+ (c.mesa_nome ? ' · Mesa '+c.mesa_nome : '') +'</small></div>';
			html += '<div class="right"><div class="val">R$ '+ pdvApontFormatReal(c.soma) +'</div></div></div>';
		});
		$(box).html(html);
		$(box).find('.pdv-apont-item').on('click', function(){
			$('#cod-comanda').val($(this).attr('data-cod'));
			apontarComanda();
		});
	}).fail(function(xhr){
		var msg = 'Lista indisponível (HTTP '+(xhr.status||'?')+').';
		if(xhr.status === 404) msg += ' Falta a rota <b>pedidos/emAbertoComandas</b>.';
		msg += '<br><small>Digite o número da comanda e use APONTAR.</small>';
		pdvRenderListaVazia(box, msg);
	});
}
function carregarListaDelivery(){
	var box = '#lista-delivery';
	$(box).html('<div class="pdv-apont-empty">Carregando pedidos...</div>');
	$.ajax({ url: pdvApontUrl('pedidosDelivery/listaParaPdv'), method: 'GET', dataType: 'json' })
	.done(function(lista){
		if(typeof lista === 'string'){ try{ lista = JSON.parse(lista); }catch(e){ lista = []; } }
		if(!lista || !lista.length){
			pdvRenderListaVazia(box, 'Nenhum pedido delivery aberto.<br><small>Digite o número e use APONTAR.</small>');
			return;
		}
		var html = '';
		lista.forEach(function(p){
			html += '<div class="pdv-apont-item" data-id="'+ p.id +'">';
			html += '<div class="left"><strong>Pedido #'+ p.id +'</strong>';
			html += '<small>'+ (p.cliente||'Cliente') + (p.estado ? ' · '+p.estado : '') +'</small></div>';
			html += '<div class="right"><div class="val">R$ '+ pdvApontFormatReal(p.valor_total) +'</div>';
			html += '<div class="badge-soft">'+(p.itens_count||0)+' itens</div></div></div>';
		});
		$(box).html(html);
		$(box).find('.pdv-apont-item').on('click', function(){
			$('#cod-delivery').val($(this).data('id'));
			apontarDelivery();
		});
	}).fail(function(xhr){
		var msg = 'Lista indisponível (HTTP '+(xhr.status||'?')+').';
		if(xhr.status === 404) msg += ' Falta a rota <b>pedidosDelivery/listaParaPdv</b>.';
		msg += '<br><small>Digite o número do pedido e use APONTAR.</small>';
		pdvRenderListaVazia(box, msg);
	});
}
function carregarListaMesas(){
	var box = '#lista-mesas';
	$(box).html('<div class="pdv-apont-empty">Carregando mesas...</div>');
	$.ajax({ url: pdvApontUrl('mesas/emAberto'), method: 'GET', dataType: 'json' })
	.done(function(data){
		if(typeof data === 'string'){ try{ data = JSON.parse(data); }catch(e){ data = []; } }
		DATAMESA = data || [];
		if(!DATAMESA.length){
			pdvRenderListaVazia(box, 'Nenhuma mesa aberta.<br><small>Digite o código/nome se souber.</small>');
			return;
		}
		var html = '';
		DATAMESA.forEach(function(m){
			html += '<div class="pdv-apont-item" data-id="'+ m.id +'">';
			html += '<div class="left"><strong>'+ (m.nome || ('Mesa '+m.id)) +'</strong>';
			html += '<small>'+ ((m.pedidosTemp && m.pedidosTemp.length) || (m.pedidos && m.pedidos.length) || 0) +' comanda(s)</small></div>';
			html += '<div class="right"><div class="val">R$ '+ pdvApontFormatReal(m.soma) +'</div></div></div>';
		});
		$(box).html(html);
		$(box).find('.pdv-apont-item').on('click', function(){ verDetalhes($(this).data('id')); });
		$('#body-mesas').show();
		$('#comandas-mesa').hide();
	}).fail(function(xhr){
		pdvRenderListaVazia(box, 'Não carregou mesas (HTTP '+(xhr.status||'?')+').');
	});
}
function apontarMesaPorCodigo(){
	var cod = ($('#cod-mesa').val()||'').toString().trim().toLowerCase();
	if(!cod){ swal('Atenção','Informe o código ou nome da mesa.','warning'); return; }
	if(!DATAMESA || !DATAMESA.length){
		$.get(pdvApontUrl('mesas/emAberto')).done(function(data){ DATAMESA = data||[]; apontarMesaPorCodigo(); });
		return;
	}
	var found = DATAMESA.filter(function(m){
		var nome = (m.nome||'').toString().toLowerCase();
		return String(m.id) === cod || nome === cod || nome.indexOf(cod) >= 0;
	});
	if(!found.length){ swal('Atenção','Mesa não encontrada entre as abertas.','warning'); return; }
	verDetalhes(found[0].id);
}
function verDetalhes(id){
	var js = (DATAMESA||[]).filter(function(x){ return x.id == id; })[0];
	if(!js){ swal('Erro','Mesa não encontrada.','error'); return; }
	var comandas = js.pedidos || js.pedidosTemp || [];
	COMANDASMESA = comandas;
	$('#body-mesas').hide();
	$('#comandas-mesa').show();
	var html = '<p class="pdv-apont-hint">Mesa <strong>'+ (js.nome||id) +'</strong> — escolha a comanda:</p>';
	html += '<button type="button" class="btn btn-sm btn-light-danger mb-2" onclick="verMesas()">← Voltar às mesas</button>';
	html += '<div class="pdv-apont-lista">';
	var algum = false;
	comandas.forEach(function(mp){
		if(mp.status == 0 && mp.desativado == 0){
			algum = true;
			html += '<div class="pdv-apont-item" onclick="verPedido('+ mp.id +')">';
			html += '<div class="left"><strong>Comanda '+ mp.comanda +'</strong><small>ID '+ mp.id +'</small></div>';
			html += '<div class="right"><div class="val">R$ '+ pdvApontFormatReal(mp.soma) +'</div></div></div>';
		}
	});
	if(!algum) html += '<div class="pdv-apont-empty">Nenhuma comanda ativa nesta mesa.</div>';
	html += '</div>';
	$('#comandas-mesa').html(html);
}
function verMesas(){
	$('#comandas-mesa').hide().html('');
	$('#body-mesas').show();
	carregarListaMesas();
	pdvFocoCampo('#cod-mesa');
}
$(document).on('show.bs.modal', '#modal-comanda', function(){ carregarListaComandas(); });
$(document).on('shown.bs.modal', '#modal-comanda', function(){ pdvFocoCampo('#cod-comanda'); });
$(document).on('show.bs.modal', '#modal-delivery', function(){ carregarListaDelivery(); });
$(document).on('shown.bs.modal', '#modal-delivery', function(){ pdvFocoCampo('#cod-delivery'); });
$(document).on('show.bs.modal', '#modal-mesa', function(){ carregarListaMesas(); });
$(document).on('shown.bs.modal', '#modal-mesa', function(){ pdvFocoCampo('#cod-mesa'); });
$(document).on('keypress', '#cod-comanda', function(e){ if(e.which===13){ e.preventDefault(); apontarComanda(); }});
$(document).on('keypress', '#cod-mesa', function(e){ if(e.which===13){ e.preventDefault(); apontarMesaPorCodigo(); }});
$(document).on('keypress', '#cod-delivery', function(e){ if(e.which===13){ e.preventDefault(); apontarDelivery(); }});

function pdvBindAtalhosApontar(){
	var a = {};
	try{
		var raw = $('#ATALHOS').val();
		if(raw) a = (typeof raw === 'string') ? JSON.parse(raw) : raw;
	}catch(e){ a = {}; }
	if(!a || typeof a !== 'object') a = {};
	function label(k){ return k ? '('+ String(k).toUpperCase() +')' : ''; }
	// Um unico atalho abre o controle unificado (Comanda/Mesa/Delivery)
	var keyWs = a.atalho_apontar_delivery || a.atalho_apontar_comanda || a.atalho_apontar_mesa || '';
	$('#lbl-atalho-delivery').text(label(keyWs));
	if(keyWs && typeof Mousetrap !== 'undefined'){
		var k = String(keyWs).toLowerCase();
		try { Mousetrap.unbind(k); } catch(e){}
		Mousetrap.bind(k, function(e){
			if(e) e.preventDefault();
			var tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
			if((tag === 'input' || tag === 'textarea' || tag === 'select') && document.activeElement.id !== 'codBarras'){
				return true;
			}
			if(document.activeElement && document.activeElement.id === 'codBarras'){
				$(document.activeElement).blur();
			}
			if($('#pdv-deliv-workspace').is(':visible')){
				if(typeof pdvDelivCloseWorkspace === 'function') pdvDelivCloseWorkspace();
			} else {
				window.PDV_WS_TAB = window.PDV_WS_TAB || 'delivery';
				if(typeof pdvDelivOpenWorkspace === 'function') pdvDelivOpenWorkspace();
				else $('#pdv-deliv-workspace').show();
			}
			return false;
		});
	}
}
$(function(){ setTimeout(pdvBindAtalhosApontar, 300); });






/* ========== AJUDA F1 + Delivery unificado (controle + faturar) ========== */
var PDV_DELIV_KNOWN = {};
var PDV_DELIV_FIRST_LOAD = true;
var PDV_DELIV_SELECTED = null;
var PDV_DELIV_LIST_CACHE = [];

function pdvAbrirAjuda(){
	try {
		var body = document.getElementById('pdv-help-body');
		if(body){
			var rows = [];
			rows.push(['F1', 'Abrir este menu de ajuda (tecla reservada)']);
			function add(tecla, desc){
				tecla = String(tecla || '').trim().toUpperCase();
				if(!tecla || tecla === 'F1') return;
				rows.push([tecla, desc]);
			}
			var A = (typeof ATALHOS !== 'undefined' && ATALHOS) ? ATALHOS : {};
			try { if(typeof A === 'string') A = JSON.parse(A); } catch(e) { A = {}; }
			add(A.finalizar, 'Finalizar venda / abrir pagamento');
			add(A.reiniciar, 'Reiniciar venda (limpar PDV)');
			add(A.atalho_apontar_comanda, 'Apontar comanda');
			add(A.atalho_apontar_mesa, 'Apontar mesa');
			add(A.atalho_apontar_delivery, 'Abrir painel Delivery');
			(typeof FORMAS_PAGAMENTO !== 'undefined' ? (FORMAS_PAGAMENTO || []) : []).forEach(function(f){
				if(f && f.tecla) add(f.tecla, 'Forma de pagamento: ' + (f.nome || ''));
			});
			add(A.forma_pagamento_dinheiro || 'D', 'Pagamento em Dinheiro');
			add(A.forma_pagamento_credito || 'C', 'Pagamento Cartão Crédito');
			add(A.forma_pagamento_debito || 'E', 'Pagamento Cartão Débito');
			add(A.forma_pagamento_pix || 'P', 'Pagamento PIX');
			rows.push(['Enter', 'Confirmar código / lançar item']);
			rows.push(['Esc', 'Fechar painel Delivery / cancelar pagamento']);
			var html = '';
			rows.forEach(function(r){
				html += '<tr><td><span class="tecla">'+r[0]+'</span></td><td class="desc">'+r[1]+'</td></tr>';
			});
			body.innerHTML = html;
		}
		if(window.jQuery && $('#modal-pdv-ajuda').length){
			$('#modal-pdv-ajuda').modal('show');
		}
	} catch(err){ console.warn(err); }
}

function pdvBaseUrl(){
	if(typeof path !== 'undefined' && path) return path;
	return '/';
}

function pdvGestaoDeliveryAtiva(){
	var el = document.getElementById('GESTAO_DELIVERY_PDV');
	var v = el ? String(el.value || '0') : '0';
	return v === '1' || v === 'true';
}

function pdvDelivBeep(){
	try {
		var Ctx = window.AudioContext || window.webkitAudioContext;
		if(!Ctx) return;
		var ctx = new Ctx();
		var o = ctx.createOscillator();
		var g = ctx.createGain();
		o.frequency.value = 880; g.gain.value = 0.08;
		o.connect(g); g.connect(ctx.destination); o.start();
		setTimeout(function(){ try { o.stop(); ctx.close(); } catch(e){} }, 180);
	} catch(e){}
}

function pdvDelivOpenWorkspace(){
	$('#pdv-deliv-workspace').show();
	setTimeout(function(){ $('#pdv-deliv-busca').focus(); }, 200);
	// não força delivery se a aba atual for comanda/mesa
	if(pdvAbaDelivery()){
		pdvDelivRefresh();
	} else if(typeof pdvWsRefresh === 'function'){
		pdvWsRefresh();
	}
}

function pdvDelivCloseWorkspace(){
	$('#pdv-deliv-workspace').hide();
	PDV_DELIV_SELECTED = null;
	$('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">Selecione um pedido ou busque pelo número.</div>');
	$('#pdv-deliv-busca').val('');
}

/** Faturar = apontar pedido no PDV para finalizar venda no caixa */
function pdvDelivFaturar(id){
	id = String(id || '').trim();
	if(!id){
		swal('Atenção', 'Informe o número do pedido.', 'warning');
		return;
	}
	$.get(pdvBaseUrl() + 'pedidosDelivery/itensParaFrenteCaixa', { cod: id })
	.done(function(res){
		if(!res || !res.itens || !res.itens.length){
			swal('Atenção', 'Pedido sem itens ou não encontrado.', 'warning');
			return;
		}
		if(typeof montarPedidoDelivery !== 'function'){
			swal('Erro', 'Função de apontar delivery indisponível.', 'error');
			return;
		}
		montarPedidoDelivery(res, function(ok){
			if(ok){
				pdvDelivCloseWorkspace();
				$('#cod-delivery').val('');
				swal('OK', 'Pedido #' + (res.pedido_id || id) + ' enviado ao caixa para faturar!', 'success');
			}
		});
	})
	.fail(function(err){
		var msg = 'Não foi possível faturar o pedido.';
		if(err.responseJSON && err.responseJSON.erro) msg = err.responseJSON.erro;
		else if(err.status === 422 && err.responseJSON && err.responseJSON.erro) msg = err.responseJSON.erro;
		else if(err.status === 404) msg = 'Pedido não encontrado.';
		swal('Erro', msg, 'error');
	});
}

function pdvDelivNotify(pedido){
	pdvDelivBeep();
	try {
		if(window.swal){
			swal({ title: 'Novo pedido #' + (pedido.id||''), text: (pedido.cliente||'') + ' · R$ ' + Number(pedido.valor_total||0).toFixed(2).replace('.',','), icon: 'info', buttons: false, timer: 3000 });
		}
	} catch(e){}
	$('#btn-pdv-delivery').addClass('pdv-deliv-pulse');
	setTimeout(function(){ $('#btn-pdv-delivery').removeClass('pdv-deliv-pulse'); }, 4000);
	if($('#pdv-deliv-workspace').is(':visible') && pdvAbaDelivery()) pdvDelivRefresh();
}

function pdvDelivRenderList(list, vazio){
	PDV_DELIV_LIST_CACHE = list || [];
	var $box = $('#pdv-deliv-list');
	if(!list.length){
		$box.html('<div style="padding:12px;font-size:12px;font-weight:600;color:#7E8299;">'+(vazio || 'Nenhum pedido no momento.')+'</div>');
		return;
	}
	var html = '';
	list.forEach(function(p){
		var est = p.estado || '';
		var badge = est === 'nv' ? 'NOVO' : (est === 'ap' ? 'APROVADO' : (est === 'fz' ? 'FINALIZADO' : est.toUpperCase()));
		var active = (PDV_DELIV_SELECTED && String(PDV_DELIV_SELECTED) === String(p.id)) ? ' active' : '';
		html += '<div class="pdv-deliv-item'+active+'" data-id="'+p.id+'">';
		html += '<div class="top"><span>#'+p.id+' · '+badge+'</span><span>R$ '+Number(p.valor_total||0).toFixed(2).replace('.',',')+'</span></div>';
		html += '<div class="meta">'+(p.cliente||'Cliente')+(p.hora ? ' · '+p.hora : '')+'</div>';
		html += '</div>';
	});
	$box.html(html);
}

function pdvDelivShowDetail(id){
	PDV_DELIV_SELECTED = id;
	$('#pdv-deliv-list .pdv-deliv-item').removeClass('active');
	$('#pdv-deliv-list .pdv-deliv-item[data-id="'+id+'"]').addClass('active');
	$('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">Carregando pedido #'+id+'...</div>');
	$.ajax({
		url: pdvBaseUrl() + 'pedidosDelivery/pdvDetalhe/' + id,
		method: 'GET', dataType: 'json', cache: false
	}).done(function(p){
		if(!p || p.erro){
			$('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">'+(p && p.erro ? p.erro : 'Não encontrado')+'</div>');
			return;
		}
		var est = p.estado || '';
		var badge = est === 'nv' ? 'NOVO' : (est === 'ap' ? 'APROVADO' : (est === 'fz' ? 'FINALIZADO' : est.toUpperCase()));
		var html = '<div class="pdv-deliv-detail-box">';
		html += '<h5>Pedido #'+p.id+' <small style="color:#7E8299;">'+badge+'</small></h5>';
		html += '<div class="line"><strong>Cliente:</strong> '+(p.cliente||'-')+'</div>';
		if(p.telefone) html += '<div class="line"><strong>Telefone:</strong> '+p.telefone+'</div>';
		html += '<div class="line"><strong>Pagamento:</strong> '+(p.forma_pagamento||'-')+'</div>';
		html += '<div class="line"><strong>Entrega:</strong> '+(p.endereco || 'Retirada no balcão')+'</div>';
		if(p.observacao) html += '<div class="line"><strong>Obs:</strong> '+p.observacao+'</div>';
		html += '<div class="line"><strong>Total:</strong> R$ '+Number(p.valor_total||0).toFixed(2).replace('.',',')+'</div>';
		html += '<div class="itens"><strong style="font-size:12px;">Itens</strong>';
		(p.itens || []).forEach(function(it){
			html += '<div class="item-row"><span>'+Number(it.quantidade||1).toFixed(0)+'x '+(it.nome||'Item')+'</span><span>R$ '+Number(it.subtotal||0).toFixed(2).replace('.',',')+'</span></div>';
			if(it.adicionais) html += '<div style="font-size:11px;color:#7E8299;font-weight:600;">+ '+it.adicionais+'</div>';
		});
		html += '</div><div class="acts">';
		if(est === 'nv'){
			html += '<button type="button" class="ap" data-id="'+p.id+'" data-tipo="ap">Aprovar</button>';
			html += '<button type="button" class="rp" data-id="'+p.id+'" data-tipo="rp">Reprovar</button>';
		}
		if(est === 'ap'){
			html += '<button type="button" class="fz" data-id="'+p.id+'" data-tipo="fz">Finalizar status</button>';
			html += '<button type="button" class="fat" data-faturar="'+p.id+'">Faturar no caixa</button>';
			html += '<button type="button" class="rp" data-id="'+p.id+'" data-tipo="cancelar">Cancelar pedido</button>';
		}
		if(est === 'fz'){
			html += '<button type="button" class="fat" data-faturar="'+p.id+'">Faturar no caixa</button>';
			html += '<button type="button" class="rp" data-id="'+p.id+'" data-tipo="cancelar">Cancelar pedido</button>';
		}
		// Faturar também se já aprovado por outro fluxo
		if(est !== 'ap' && est !== 'nv' && est !== 'rp' && est !== 'rc'){
			html += '<button type="button" class="fat" data-faturar="'+p.id+'">Faturar no caixa</button>';
		}
		html += '</div></div>';
		$('#pdv-deliv-detail').html(html);
	}).fail(function(xhr){
		$('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">Falha ao carregar (rota pdvDetalhe?). Status '+(xhr?xhr.status:'-')+'</div>');
	});
}

function pdvDelivRefresh(){
	$.ajax({
		url: pdvBaseUrl() + 'pedidosDelivery/pdvLista',
		method: 'GET', dataType: 'json', cache: false
	}).done(function(res){
		var list = (res && res.pedidos) ? res.pedidos : [];
		var $badge = $('#pdv-deliv-count');
		$badge.text(list.length);
		if(list.length > 0) $badge.show(); else $badge.hide();

		var novos = [];
		list.forEach(function(p){
			var id = String(p.id);
			if(!PDV_DELIV_FIRST_LOAD && !PDV_DELIV_KNOWN[id] && p.estado === 'nv') novos.push(p);
			PDV_DELIV_KNOWN[id] = p.estado;
		});
		if(PDV_DELIV_FIRST_LOAD) PDV_DELIV_FIRST_LOAD = false;
		else if(novos.length) novos.forEach(function(p){ pdvDelivNotify(p); });

		// Só atualiza a lista se a aba ativa for Novos, Aprovados ou Finalizados
		if($('#pdv-deliv-workspace').is(':visible') && pdvAbaDelivery(window.PDV_WS_TAB)){
			var aba = window.PDV_WS_TAB === 'delivery' ? 'novos' : (window.PDV_WS_TAB || 'novos');
			var estMap = {novos:'nv', aprovados:'ap', finalizados:'fz'};
			var vazio = {novos:'Nenhum pedido novo.', aprovados:'Nenhum pedido aprovado.', finalizados:'Nenhum pedido finalizado.'};
			var filtro = ($('#pdv-deliv-busca').val() || '').toString().trim();
			var show = list.filter(function(p){ return !estMap[aba] || (p.estado || '') === estMap[aba]; });
			if(filtro){
				show = show.filter(function(p){ return String(p.id).indexOf(filtro) >= 0; });
			}
			pdvDelivRenderList(show, vazio[aba] || 'Nenhum pedido no momento.');
			if(PDV_DELIV_SELECTED){
				var still = show.some(function(p){ return String(p.id) === String(PDV_DELIV_SELECTED); });
				if(still) pdvDelivShowDetail(PDV_DELIV_SELECTED);
			}
		}
	}).fail(function(xhr){
		var $badge = $('#pdv-deliv-count');
		if($badge.length) $badge.text('!').show();
		if($('#pdv-deliv-workspace').is(':visible') && pdvAbaDelivery(window.PDV_WS_TAB)){
			$('#pdv-deliv-list').html('<div style="padding:12px;color:#F64E60;font-size:12px;font-weight:700;">Falha lista (rota pdvLista?). '+(xhr?xhr.status:'')+'</div>');
		}
	});
}

function pdvDelivAcao(id, tipo){
	var labels = {ap:'aprovar', rp:'reprovar', fz:'finalizar', rc:'recusar', cancelar:'cancelar'};
	if(!confirm('Confirma '+(labels[tipo]||tipo)+' o pedido #'+id+'?')) return;
	var url = pdvBaseUrl() + 'pedidosDelivery/confirmarAlteracao?id='+encodeURIComponent(id)+'&tipo='+encodeURIComponent(tipo)+'&motivoEstado=PDV';
	$.ajax({ url: url, method: 'GET' }).done(function(){
		try { if(window.swal) swal('OK', 'Pedido #'+id+' atualizado.', 'success'); } catch(e){}
		if(tipo === 'ap'){
			setTimeout(function(){ pdvDelivImprimirPedido(id); }, 250);
		}
		if(tipo === 'cancelar' && String(window.PDV_DELIVERY_FATURANDO || '') === String(id)){
			try {
				ITENS = [];
				TOTAL = 0;
				$('#body').html('');
				$('#delivery_id').val('0');
				window.PDV_DELIVERY_FATURANDO = 0;
				sessionStorage.removeItem('pdv_delivery_id');
				if(typeof atualizaTotal === 'function') atualizaTotal();
			} catch(e){}
		}
		pdvDelivRefresh();
		if(PDV_DELIV_SELECTED) setTimeout(function(){ pdvDelivShowDetail(PDV_DELIV_SELECTED); }, 400);
	}).fail(function(xhr){
		var msg = 'Falha ao atualizar o pedido.';
		try{ if(xhr && xhr.responseText) msg = String(xhr.responseText).replace(/<[^>]+>/g,' ').substring(0,180); }catch(e){}
		alert(msg);
	});
}

function pdvDelivImprimirPedido(pedidoId){
	var elNome = document.getElementById('IMPRESSORA_NOME');
	var nome = (window.IMPRESSORA_NOME || window.DELIVERY_IMPRESSORA || (elNome ? elNome.value : '') || '').toString().trim();
	var papel = parseInt(window.IMPRESSORA_MODELO || window.DELIVERY_PAPEL_MM || 80, 10) || 80;
	var base = typeof pdvBaseUrl === 'function' ? pdvBaseUrl() : (typeof path !== 'undefined' ? path : '/');
	var url = base + 'qz/print/pedido/' + pedidoId + '?raw=1';
	if(!nome){
		alert('Pedido aprovado. Configure a impressora em /frenteCaixa/config para imprimir o delivery.');
		return;
	}
	if(typeof QzPdv === 'undefined' || typeof QzPdv.printPdfUrl !== 'function'){
		alert('Pedido aprovado. QZ Tray nao carregou nesta tela.');
		return;
	}
	QzPdv.printPdfUrl(nome, url, papel).catch(function(err){
		alert('Pedido aprovado, mas falha ao imprimir delivery: ' + (err && err.message ? err.message : err));
	});
}

function pdvDelivBuscar(){
	var cod = ($('#pdv-deliv-busca').val() || '').toString().trim();
	if(!cod){
		pdvDelivRefresh();
		return;
	}
	// filtra lista local + abre detalhe
	pdvDelivRefresh();
	setTimeout(function(){
		pdvDelivShowDetail(cod);
	}, 300);
}

document.addEventListener('keydown', function(e){
	var isF1 = (e.key === 'F1' || e.keyCode === 112);
	if(isF1){
		e.preventDefault();
		if(e.stopImmediatePropagation) e.stopImmediatePropagation();
		pdvAbrirAjuda();
		return;
	}
	if((e.key === 'Escape' || e.keyCode === 27) && $('#pdv-deliv-workspace').is(':visible')){
		if(typeof pdvEmPagamento === 'function' && pdvEmPagamento()) return;
		pdvDelivCloseWorkspace();
	}
}, true);

$(document).off('click', '#btn-pdv-ajuda').on('click', '#btn-pdv-ajuda', function(e){
	e.preventDefault(); pdvAbrirAjuda();
});

// Botão Delivery → somente controle delivery
$(document).off('click', '#btn-pdv-delivery').on('click', '#btn-pdv-delivery', function(e){
	e.preventDefault();
	e.stopPropagation();
	if($('#pdv-deliv-workspace').is(':visible') && pdvAbaDelivery()){
		pdvDelivCloseWorkspace();
		return;
	}
	if(typeof pdvOpenWorkspaceTab === 'function'){
		pdvOpenWorkspaceTab('delivery');
	} else {
		window.PDV_WS_TAB = 'delivery';
		pdvDelivOpenWorkspace();
	}
});

// Botão Comanda/Mesa → somente comanda/mesa (sem delivery)
$(document).off('click', '#btn-pdv-comanda-mesa').on('click', '#btn-pdv-comanda-mesa', function(e){
	e.preventDefault();
	e.stopPropagation();
	if($('#pdv-deliv-workspace').is(':visible') && (window.PDV_WS_TAB==='comanda' || window.PDV_WS_MODO==='local')){
		pdvDelivCloseWorkspace();
		return;
	}
	if(typeof pdvOpenWorkspaceTab === 'function'){
		pdvOpenWorkspaceTab('comanda');
	}
});

$(document).off('click', '#pdv-deliv-ws-close').on('click', '#pdv-deliv-ws-close', function(){
	pdvDelivCloseWorkspace();
});

$(document).off('click', '#pdv-deliv-list .pdv-deliv-item').on('click', '#pdv-deliv-list .pdv-deliv-item', function(){
	var id = $(this).data('id');
	if(!id) return;
	var tab = window.PDV_WS_TAB || 'delivery';
	if(pdvAbaDelivery(tab)){
		pdvDelivShowDetail(id);
	} else if(typeof pdvWsShowLocalDetail === 'function'){
		pdvWsShowLocalDetail(id, tab);
	}
});

$(document).off('click', '#pdv-deliv-detail button[data-tipo]').on('click', '#pdv-deliv-detail button[data-tipo]', function(){
	pdvDelivAcao($(this).data('id'), $(this).data('tipo'));
});

$(document).off('click', '#pdv-deliv-detail button[data-faturar]').on('click', '#pdv-deliv-detail button[data-faturar]', function(){
	pdvDelivFaturar($(this).data('faturar'));
});

$(document).off('click', '#pdv-deliv-btn-buscar').on('click', '#pdv-deliv-btn-buscar', function(){
	pdvDelivBuscar();
});

$(document).off('click', '#pdv-deliv-btn-apontar-cod').on('click', '#pdv-deliv-btn-apontar-cod', function(){
	if(!pdvAbaDelivery()) return;
	var cod = ($('#pdv-deliv-busca').val() || '').toString().trim();
	pdvDelivFaturar(cod);
});

$(document).off('keydown', '#pdv-deliv-busca').on('keydown', '#pdv-deliv-busca', function(e){
	if(e.key === 'Enter' || e.keyCode === 13){
		e.preventDefault();
		var cod = ($(this).val() || '').toString().trim();
		if(!cod) return;
		var tab = window.PDV_WS_TAB || 'delivery';
		if(pdvAbaDelivery(tab)){
			pdvDelivShowDetail(cod);
		} else if(typeof pdvWsRefresh === 'function'){
			// filtra lista local
			pdvWsRefresh();
		}
	}
});

// Atalho config delivery abre workspace
var _origApontarDelivery = (typeof apontarDelivery === 'function') ? apontarDelivery : null;
window.apontarDelivery = function(){
	var cod = ($('#cod-delivery').val() || $('#pdv-deliv-busca').val() || '').toString().trim();
	if(cod){
		pdvDelivFaturar(cod);
	} else if(typeof pdvOpenWorkspaceTab === 'function'){
		pdvOpenWorkspaceTab('delivery');
	} else {
		pdvDelivOpenWorkspace();
	}
};

$(function(){
	try {
		if(typeof Mousetrap !== 'undefined'){
			Mousetrap.bind('f1', function(e){ if(e) e.preventDefault(); pdvAbrirAjuda(); return false; });
		}
	} catch(e){}

	// Badge delivery (se módulo ativo) + refresh da aba atual do workspace
	if(String($('#PDV_MODULO_DELIVERY').val()||'0') === '1' || $('#pdv-deliv-count').length){
		pdvDelivRefresh();
	}
	setInterval(function(){
		// badge delivery em background
		if(String($('#PDV_MODULO_DELIVERY').val()||'0') === '1' || $('#btn-pdv-delivery').length){
			pdvDelivRefresh();
		}
		// se workspace aberto em comanda/mesa, re-carrega a aba correta (não a lista delivery)
		if($('#pdv-deliv-workspace').is(':visible') && !pdvAbaDelivery()){
			if(typeof pdvWsRefresh === 'function') pdvWsRefresh();
		}
	}, 12000);

	// Atalho teclado delivery (config) abre workspace
	try {
		var A = (typeof ATALHOS !== 'undefined' && ATALHOS) ? ATALHOS : {};
		var td = String(A.atalho_apontar_delivery || '').toLowerCase();
		if(td && typeof Mousetrap !== 'undefined' && td !== 'f1'){
			Mousetrap.bind(td, function(e){
				if(e) e.preventDefault();
				if(typeof pdvOpenWorkspaceTab === 'function') pdvOpenWorkspaceTab('delivery');
				else pdvDelivOpenWorkspace();
				return false;
			});
		}
	} catch(e){}
});




function pdvAbaDelivery(tab){
	tab = tab || window.PDV_WS_TAB || '';
	return tab === 'delivery' || tab === 'novos' || tab === 'aprovados' || tab === 'finalizados';
}

/** Abre workspace isolado por módulo: delivery OU comanda/mesa */
function pdvOpenWorkspaceTab(tab){
	tab = tab || 'delivery';
	var modPedido = String($('#PDV_MODULO_PEDIDO').val()||'0') === '1';
	var modDeliv = String($('#PDV_MODULO_DELIVERY').val()||'0') === '1';

	// modo do painel: 'delivery' | 'local' (comanda/mesa)
	var modo = (tab === 'delivery') ? 'delivery' : 'local';
	if(modo === 'delivery' && !modDeliv){
		modo = modPedido ? 'local' : 'delivery';
		tab = modPedido ? 'comanda' : 'delivery';
	}
	if(modo === 'local' && !modPedido){
		modo = modDeliv ? 'delivery' : 'local';
		tab = modDeliv ? 'delivery' : 'comanda';
	}
	if(modo === 'local') tab = 'comanda';
	if(modo === 'delivery' && !pdvAbaDelivery(tab)) tab = 'novos';
	if(tab === 'delivery') tab = 'novos';

	window.PDV_WS_MODO = modo;
	window.PDV_WS_TAB = tab;

	// Mostra/oculta abas conforme o botão usado
	$('.pdv-ws-tab').each(function(){
		var t = $(this).data('tab');
		if(modo === 'delivery'){
			$(this).toggle(t === 'novos' || t === 'aprovados' || t === 'finalizados');
		} else {
			$(this).toggle(t === 'comanda' || t === 'qrcode' || t === 'auto');
		}
	});
	if(modo === 'delivery'){
		$('#pdv-ws-tabs-deliv').css('display', 'flex');
		$('#pdv-ws-tabs-local').hide();
	} else {
		$('#pdv-ws-tabs-deliv').hide();
		$('#pdv-ws-tabs-local').css('display', 'flex');
	}

	// Título do painel
	var $title = $('#pdv-deliv-ws-title');
	var $sub = $('#pdv-deliv-ws-sub');
	if(modo === 'delivery'){
		if($title.length) $title.html('<i class="la la-motorcycle"></i> Delivery — Controle e Faturar');
		if($sub.length) $sub.text('Somente pedidos de delivery');
		$('#pdv-deliv-busca').attr('placeholder', 'Nº do pedido delivery...');
		$('#pdv-deliv-btn-apontar-cod').show();
	} else {
		if($title.length) $title.html('<i class="la la-clipboard-list"></i> Comandas');
		if($sub.length) $sub.text('Comandas abertas — indique a mesa de entrega se necessário');
		$('#pdv-deliv-busca').attr('placeholder', 'Nº da comanda...');
		$('#pdv-deliv-btn-apontar-cod').hide();
	}

	$('#pdv-deliv-workspace').show();
	$('.pdv-ws-tab').removeClass('btn-primary active').addClass('btn-light-primary');
	var $t = $('.pdv-ws-tab[data-tab="'+tab+'"]');
	if($t.length){
		$t.removeClass('btn-light-primary').addClass('btn-primary active');
	} else {
		// fallback: primeira aba visível
		var $first = $('.pdv-ws-tab:visible').first();
		if($first.length){
			$first.removeClass('btn-light-primary').addClass('btn-primary active');
			window.PDV_WS_TAB = $first.data('tab') || tab;
			tab = window.PDV_WS_TAB;
		}
	}

	$('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">Selecione um item da lista.</div>');
	$('#pdv-deliv-list').html('<div style="padding:12px;color:#7E8299;font-size:12px;">Carregando...</div>');
	setTimeout(function(){ $('#pdv-deliv-busca').focus(); }, 150);

	if(typeof pdvWsRefresh === 'function'){
		pdvWsRefresh();
	} else if(tab === 'delivery' && typeof pdvDelivRefresh === 'function'){
		pdvDelivRefresh();
	}
}
window.pdvOpenWorkspaceTab = pdvOpenWorkspaceTab;



/* ===== Workspace unificado: Delivery + Comanda + Mesa ===== */
window.PDV_WS_TAB = window.PDV_WS_TAB || 'delivery';

$(document).on('click', '.pdv-ws-tab', function(){
	var tab = $(this).data('tab') || 'delivery';
	var modo = window.PDV_WS_MODO || (pdvAbaDelivery(tab) ? 'delivery' : 'local');
	if(modo === 'delivery' && !pdvAbaDelivery(tab)) return;
	if(modo === 'local' && pdvAbaDelivery(tab)) return;
	window.PDV_WS_TAB = tab;
	$('.pdv-ws-tab').removeClass('btn-primary active').addClass('btn-light-primary');
	$(this).removeClass('btn-light-primary').addClass('btn-primary active');
	var ph = pdvAbaDelivery(tab) ? 'Nº do pedido delivery...' : (tab === 'comanda' ? 'Nº da comanda...' : 'Nº / nome da mesa...');
	$('#pdv-deliv-busca').attr('placeholder', ph);
	$('#pdv-deliv-detail').html('<div class="pdv-deliv-detail-empty">Selecione um item da lista.</div>');
	pdvWsRefresh();
});

function pdvWsRefresh(){
	var tab = window.PDV_WS_TAB || 'novos';
	if(pdvAbaDelivery(tab)){
		if(typeof pdvDelivRefresh === 'function') pdvDelivRefresh();
		return;
	}
	var url = (typeof pdvBaseUrl === 'function' ? pdvBaseUrl() : (path||'/')) + 'pedidos/emAbertoComandas';
	tab = 'comanda';
	window.PDV_WS_TAB = 'comanda';
	var $box = $('#pdv-deliv-list');
	$box.html('<div style="padding:12px;color:#7E8299;font-size:12px;">Carregando '+tab+'...</div>');
	$.ajax({ url: url, method: 'GET', dataType: 'json', cache: false })
	.done(function(lista){
		if(typeof lista === 'string'){ try{ lista = JSON.parse(lista); }catch(e){ lista = []; } }
		if(lista && !Array.isArray(lista)){
			if(Array.isArray(lista.comandas)) lista = lista.comandas;
			else if(Array.isArray(lista.data)) lista = lista.data;
			else if(lista.erro){
				$box.html('<div style="padding:12px;color:#F64E60;font-size:12px;font-weight:700;">'+lista.erro+'</div>');
				return;
			} else lista = [];
		}
		pdvWsRenderLocal(lista, tab);
	})
	.fail(function(xhr){
		$box.html('<div style="padding:12px;color:#F64E60;font-size:12px;font-weight:700;">Falha lista '+tab+' ('+(xhr?xhr.status:'')+'). Verifique rota pedidos/emAberto'+(tab==='comanda'?'Comandas':'Mesas')+'.</div>');
	});
}

function pdvWsRenderLocal(lista, tab){
	var $box = $('#pdv-deliv-list');
	tab = 'comanda';
	if(!lista || !lista.length){
		$box.html('<div class="pdv-deliv-detail-empty">Nenhuma comanda aberta.</div>');
		return;
	}
	var html = '';
	lista.forEach(function(p){
		var titulo = 'Comanda ' + (p.comanda || p.id);
		var val = parseFloat(p.valor != null ? p.valor : (p.soma || 0));
		var sub = 'R$ ' + val.toFixed(2).replace('.',',') + ' · ' + (p.itens_count||0) + ' itens';
		if(p.mesa_nome) sub += ' · ' + p.mesa_nome;
		html += '<div class="pdv-deliv-item" data-id="'+p.id+'" data-local-id="'+p.id+'" data-tab="comanda" style="cursor:pointer;padding:10px 12px;border-bottom:1px solid #E4E6EF;">';
		html += '<div style="font-weight:800;font-size:13px;">'+titulo+'</div>';
		html += '<div style="font-size:11px;color:#7E8299;margin-top:2px;">'+sub+'</div>';
		html += '</div>';
	});
	$box.html(html);
}

$(document).on('click', '.pdv-deliv-item[data-local-id]', function(){
	var id = $(this).data('local-id');
	var tab = $(this).data('tab') || window.PDV_WS_TAB;
	$('.pdv-deliv-item').css('background','');
	$(this).css('background','#F3F6F9');
	pdvWsShowLocalDetail(id, tab);
});

function pdvWsShowLocalDetail(id, tab){
	var $d = $('#pdv-deliv-detail');
	$d.html('<div style="padding:12px;color:#7E8299;">Carregando...</div>');
	var base = typeof pdvBaseUrl === 'function' ? pdvBaseUrl() : (path||'/');
	tab = 'comanda';
	$.ajax({ url: base + 'pedidos/pdvDetalheComanda/' + id, method: 'GET', dataType: 'json' })
	.done(function(p){
		if(p.erro){ $d.html('<div style="color:#F64E60;padding:12px;">'+p.erro+'</div>'); return; }
		var titulo = 'Comanda ' + (p.comanda||p.id);
		var mesaLbl = p.mesa_nome ? (' · ' + p.mesa_nome) : '';
		var html = '<div class="pdv-deliv-detail-box">';
		html += '<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;flex-wrap:wrap;">';
		html += '<div style="font-weight:800;font-size:15px;">'+titulo+'<span style="font-weight:600;color:#7E8299;font-size:12px;">'+mesaLbl+'</span></div>';
		html += '<button type="button" class="btn btn-sm btn-primary" id="pdv-btn-indicar-mesa-detalhe" data-pedido="'+p.id+'" data-comanda="'+(p.comanda||p.id)+'" data-mesa="'+(p.mesa_id||'')+'">Indicar mesa</button>';
		html += '</div>';
		html += '<div id="pdv-cmd-mesa-box" style="display:none;margin-bottom:10px;padding:10px;background:#F8F9FC;border-radius:8px;border:1px solid #E4E8F0;">';
		html += '<select id="pdv-cmd-mesa-select" class="form-control form-control-sm" style="margin-bottom:8px;"><option value="">Carregando mesas...</option></select>';
		html += '<div style="display:flex;gap:6px;">';
		html += '<button type="button" class="btn btn-sm btn-success" id="pdv-cmd-mesa-ok" data-pedido="'+p.id+'">Salvar</button>';
		html += '<button type="button" class="btn btn-sm btn-light" id="pdv-cmd-mesa-cancel">Cancelar</button>';
		html += '</div></div>';
		html += '<div style="font-size:12px;color:#7E8299;margin-bottom:8px;">Total R$ '+(parseFloat(p.valor_total||0).toFixed(2).replace('.',','))+'</div>';
		html += '<div style="max-height:180px;overflow:auto;font-size:12px;margin-bottom:10px;">';
		(p.itens||[]).forEach(function(it){
			html += '<div style="padding:4px 0;border-bottom:1px dashed #EEF0F8;">';
			html += '<strong>'+ (it.quantidade||1) +'x</strong> '+(it.nome||'Item');
			html += ' <span style="float:right;">R$ '+(parseFloat(it.subtotal||0).toFixed(2).replace('.',','))+'</span>';
			if(it.status) html += ' <span class="label label-light-info label-inline" style="margin-left:6px;">'+it.status+'</span>';
			html += '</div>';
		});
		html += '</div>';
		html += '<div class="acts" style="display:flex;flex-wrap:wrap;gap:6px;">';
		html += '<button type="button" class="btn btn-sm btn-success" onclick="pdvWsApontarLocal('+p.id+',\'comanda\')">Apontar no caixa</button>';
		html += '<button type="button" class="btn btn-sm btn-danger" onclick="pdvWsImprimirLocal('+p.id+')"><i class="la la-print"></i> Imprimir</button>';
		html += '</div></div>';
		$d.html(html);
	})
	.fail(function(xhr){
		$d.html('<div style="color:#F64E60;padding:12px;">Falha detalhe ('+(xhr?xhr.status:'')+')</div>');
	});
}

function pdvCmdToken(){
	var t = '';
	try { t = $('meta[name="csrf-token"]').attr('content') || ''; } catch(e){}
	if(!t){ try { t = $('#_token').val() || ''; } catch(e){} }
	if(!t){ try { t = $('input[name="_token"]').first().val() || ''; } catch(e){} }
	return t || '';
}

function pdvCmdAbrirIndicarMesa(pedidoId, mesaAtual){
	var $box = $('#pdv-cmd-mesa-box');
	var $sel = $('#pdv-cmd-mesa-select');
	if(!$box.length || !$sel.length) return;
	$box.show();
	$sel.html('<option value="">Carregando...</option>');
	var base = typeof pdvBaseUrl === 'function' ? pdvBaseUrl() : (path||'/');
	$.ajax({
		url: base + 'pdvComanda/mesas',
		method: 'GET',
		dataType: 'json',
		cache: false
	}).done(function(lista){
		if(lista && lista.erro){
			$sel.html('<option value="">Erro: '+lista.erro+'</option>');
			return;
		}
		if(!Array.isArray(lista)) lista = [];
		var html = '<option value="">— sem mesa —</option>';
		lista.forEach(function(m){
			var id = m.id != null ? m.id : m;
			var nome = m.nome || ('Mesa '+id);
			var sel = (mesaAtual && String(id) === String(mesaAtual)) ? ' selected' : '';
			html += '<option value="'+id+'"'+sel+'>'+nome+'</option>';
		});
		if(lista.length === 0) html = '<option value="">Nenhuma mesa cadastrada</option>';
		$sel.html(html);
	}).fail(function(xhr){
		var msg = 'Falha ao listar mesas';
		if(xhr.status === 404) msg = 'Rota pdvComanda/mesas não encontrada';
		else if(xhr.status === 401) msg = 'Sessão expirada — faça login novamente';
		else if(xhr.responseJSON && xhr.responseJSON.erro) msg = xhr.responseJSON.erro;
		$sel.html('<option value="">'+msg+'</option>');
	});
}

function pdvCmdSalvarMesa(pedidoId, mesaId){
	var base = typeof pdvBaseUrl === 'function' ? pdvBaseUrl() : (path||'/');
	var token = pdvCmdToken();
	return $.ajax({
		url: base + 'pdvComanda/indicarMesa',
		method: 'POST',
		dataType: 'json',
		data: {
			pedido_id: pedidoId,
			mesa_id: (mesaId === undefined || mesaId === null) ? '' : mesaId,
			_token: token
		},
		headers: token ? { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' } : { 'X-Requested-With': 'XMLHttpRequest' }
	});
}

$(document).off('click', '#pdv-btn-indicar-mesa-detalhe').on('click', '#pdv-btn-indicar-mesa-detalhe', function(e){
	e.preventDefault();
	e.stopPropagation();
	var pedidoId = $(this).data('pedido');
	var mesa = $(this).data('mesa') || '';
	pdvCmdAbrirIndicarMesa(pedidoId, mesa);
});

$(document).off('click', '#pdv-cmd-mesa-cancel').on('click', '#pdv-cmd-mesa-cancel', function(e){
	e.preventDefault();
	$('#pdv-cmd-mesa-box').hide();
});

$(document).off('click', '#pdv-cmd-mesa-ok').on('click', '#pdv-cmd-mesa-ok', function(e){
	e.preventDefault();
	e.stopPropagation();
	var pedidoId = $(this).data('pedido');
	var mesaId = $('#pdv-cmd-mesa-select').val() || '';
	var $btn = $(this);
	$btn.prop('disabled', true).text('...');
	pdvCmdSalvarMesa(pedidoId, mesaId)
	.done(function(res){
		$btn.prop('disabled', false).text('Salvar');
		if(res && res.ok){
			try { if(window.swal) swal('OK', res.msg || 'Mesa salva', 'success'); } catch(err){}
			$('#pdv-cmd-mesa-box').hide();
			if(typeof pdvWsRefresh === 'function') pdvWsRefresh();
			setTimeout(function(){ pdvWsShowLocalDetail(pedidoId, 'comanda'); }, 250);
		} else {
			alert((res && res.erro) ? res.erro : 'Não foi possível salvar a mesa');
		}
	})
	.fail(function(xhr){
		$btn.prop('disabled', false).text('Salvar');
		var msg = 'Erro ao indicar mesa';
		if(xhr.status === 404) msg = 'Rota pdvComanda/indicarMesa não encontrada — confira as rotas';
		else if(xhr.status === 419) msg = 'CSRF/token inválido — recarregue a página (Ctrl+F5)';
		else if(xhr.status === 401) msg = 'Sessão expirada — faça login novamente';
		else if(xhr.responseJSON && xhr.responseJSON.erro) msg = xhr.responseJSON.erro;
		else if(xhr.responseText){
			try {
				var j = JSON.parse(xhr.responseText);
				if(j.erro || j.message) msg = j.erro || j.message;
			} catch(e){}
		}
		alert(msg);
	});
});

function pdvWsApontarLocal(id, tab){
	if(typeof apontarComanda3 === 'function'){
		$.get((typeof pdvBaseUrl==='function'?pdvBaseUrl():path) + 'pedidos/pdvDetalheComanda/' + id)
		.done(function(p){
			apontarComanda3(p.comanda || id);
		});
		return;
	}
	alert('Função de apontar comanda indisponível');
}

function pdvWsImprimirLocal(pedidoId){
	var nome = window.IMPRESSORA_NOME || window.DELIVERY_IMPRESSORA || '';
	var papel = parseInt(window.IMPRESSORA_MODELO || window.DELIVERY_PAPEL_MM || 80, 10) || 80;
	var base = typeof pdvBaseUrl === 'function' ? pdvBaseUrl() : (path || '/');
	// Endpoint dedicado ESC/POS — nunca HTML/PDF
	var url = base + 'pedidos/imprimirEscPosPdv/' + pedidoId + '?raw=1';
	if(!nome){
		alert('Configure a impressora em /frenteCaixa/config');
		return;
	}
	if(typeof QzPdv === 'undefined' || typeof QzPdv.printPdfUrl !== 'function'){
		alert('QZ Tray indisponivel');
		return;
	}
	QzPdv.printPdfUrl(nome, url, papel)
		.then(function(){ try{ if(window.swal) swal('OK','Impresso','success'); }catch(e){} })
		.catch(function(err){
			alert('Falha QZ: ' + (err && err.message ? err.message : err));
		});
}

// Hook open workspace to refresh current tab
(function(){
	var _open = window.pdvDelivOpenWorkspace;
	if(typeof _open === 'function'){
		window.pdvDelivOpenWorkspace = function(){
			_open.apply(this, arguments);
			setTimeout(function(){ pdvWsRefresh(); }, 100);
		};
	}
	// Botões Comanda/Mesa do PDV tambem abrem workspace na aba certa
	
	
})();
