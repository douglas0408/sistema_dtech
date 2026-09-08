

var ITENS = [];
var FATURA = [];
var TOTAL = 0;

$(function () {
	getFornecedores(function (data) {
		// $('input.autocomplete-fornecedor').autocomplete({
		// 	data: data,
		// 	limit: 20, 
		// 	onAutocomplete: function(val) {
		// 		var fornecedor = $('#autocomplete-fornecedor').val().split('-');
		// 		getFornecedor(fornecedor[0], (d) => {
		// 			console.log(d)
		// 			habilitaBtnSalarVenda();
		// 			$('#fornecedor').css('display', 'block');
		// 			$('#razao_social').html(d.razao_social)
		// 			$('#nome_fantasia').html(d.nome_fantasia)
		// 			$('#logradouro').html(d.rua)
		// 			$('#numero').html(d.numero)

		// 			$('#cnpj').html(d.cpf_cnpj)
		// 			$('#ie').html(d.ie_rg)
		// 			$('#fone').html(d.telefone)
		// 			$('#cidade').html(d.nome_cidade)

		// 		})
		// 	},
		// 	minLength: 1,
		// });
	});


	getProdutos(function (data) {
		// $('input.autocomplete-produto').autocomplete({
		// 	data: data,
		// 	limit: 20, 
		// 	onAutocomplete: function(val) {
		// 		$('#preloader1').css('display', 'block');
		// 		var prod = $('#autocomplete-produto').val().split('-');
		// 		console.log(prod)
		// 		getProduto(prod[0], (d) => {
		// 			console.log(d)
		// 			$('#valor').val(d.valor_venda)
		// 			$('#quantidade').val('1,000')
		// 			$('#preloader1').css('display', 'none');

		// 			getLastPurchase(d.id, (res) => {

		// 				if(res != 'null'){
		// 					let js = JSON.parse(res);
		// 					console.log(js)

		// 					$('#last-purchase').css('display', 'block')
		// 					$('#last-valor').html(js.valor)
		// 					$('#last-fornecedor').html(js.fornecedor)
		// 					$('#last-data').html(js.data)
		// 					$('#last-quantidade').html(js.quantidade)


		// 					$('#valor').val(js.valor)
		// 					calcSubtotal();
		// 				}
		// 			})
		// 			calcSubtotal();

		// 		})
		// 	},
		// 	minLength: 1,
		// });
	});
});

$('.fornecedor').change(() => {
	let fornecedor = $('.fornecedor').val()

	if (fornecedor != '--') {
		getFornecedor(fornecedor, (d) => {
			console.log(d)
			habilitaBtnSalarVenda();
			$('#fornecedor').css('display', 'block');
			$('#razao_social').html(d.razao_social)
			$('#nome_fantasia').html(d.nome_fantasia)
			$('#logradouro').html(d.rua)
			$('#numero').html(d.numero)

			$('#cnpj').html(d.cpf_cnpj)
			$('#ie').html(d.ie_rg)
			$('#fone').html(d.telefone)
			$('#cidade').html(d.nome_cidade)

		})
	}
})

function getLastPurchase(produto_id, call) {
	$('#preloader-last-purchase').css('display', 'block')
	$.get(path + 'compraManual/ultimaCompra/' + produto_id)
	.done((success) => {
		call(success)
		$('#preloader-last-purchase').css('display', 'none')
	})
	.fail((err) => {
		call(err)
		$('#preloader-last-purchase').css('display', 'none')
	})
}


function getFornecedores(data) {
	$.ajax
	({
		type: 'GET',
		url: path + 'fornecedores/all',
		dataType: 'json',
		success: function (e) {
			data(e)
		}, error: function (e) {
			console.log(e)
		}

	});
}

function getFornecedor(id, data) {
	$.ajax
	({
		type: 'GET',
		url: path + 'fornecedores/find/' + id,
		dataType: 'json',
		success: function (e) {
			data(e)

		}, error: function (e) {
			console.log(e)
		}

	});
}

function getProdutos(data) {
	$.ajax
	({
		type: 'GET',
		url: path + 'produtos/naoComposto',
		dataType: 'json',
		success: function (e) {
			data(e)

		}, error: function (e) {
			console.log(e)
		}

	});
}

function getProduto(id, data) {
	console.log(id)
	$.ajax
	({
		type: 'GET',
		url: path + 'produtos/getProduto/' + id,
		dataType: 'json',
		success: function (e) {
			data(e)

		}, error: function (e) {
			console.log(e)
		}

	});
}

function habilitaBtnSalarVenda() {
	var forn = ($('.fornecedor').val() || '').toString();
	var fornOk = forn && forn !== '--' && parseInt(forn, 10) > 0;
	var soma = 0;
	try { soma = (typeof somaFatura === 'function') ? somaFatura() : 0; } catch(e){}
	if(!soma && FATURA && FATURA.length){
		FATURA.forEach(function(v){ soma += parseFloat(String(v.valor).replace(',','.'))||0; });
	}
	var faturaOk = FATURA.length > 0 && Math.abs(soma - TOTAL) < 0.05;
	if (ITENS.length > 0 && faturaOk && TOTAL > 0 && fornOk) {
		$('#salvar-venda').removeClass('disabled').prop('disabled', false);
	} else {
		$('#salvar-venda').addClass('disabled');
	}
}

$('#valor').on('keyup', () => {
	calcSubtotal()
})

function calcSubtotal() {
	let quantidade = $('#quantidade').val();
	let valor = $('#valor').val();
	let subtotal = parseFloat(valor.replace(',', '.')) * (quantidade.replace(',', '.'));
	let sub = maskMoney(subtotal)
	$('#subtotal').val(sub)
}

function maskMoney(v) {
	return v.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

$('#autocomplete-produto').on('keyup', () => {
	$('#last-purchase').css('display', 'none')
})

$('#addProd').click(() => {
	$('#last-purchase').css('display', 'none')
	let prodVal = ($('.produto').val() || '').toString();
	let prod = prodVal.split('-');
	let codigo = (prod[0] || '').trim();
	let nome = prod.slice(1).join('-').trim();
	if(!nome){
		nome = ($('.produto option:selected').text() || '').replace(codigo, '').replace(/^[\s\-]+/, '').trim();
	}
	let quantidade = $('#quantidade').val();
	let valor = $('#valor').val();
	

	console.log(parseFloat(valor.replace(',', '.')))
	if (codigo.length > 0 && nome.length > 0 && quantidade.length > 0
		&& parseFloat(quantidade.replace(',', '.')) &&
		valor.length > 0 && parseFloat(valor.replace(',', '.')) > 0) {
		if (valor.length > 6) valor = valor.replace(".", "");
	valor = valor.replace(",", ".");

	addItemTable(codigo, nome, quantidade, valor);
} else {
	swal(
	{
		title: "Erro",
		text: "Informe corretamente os campos para continuar!",
		type: "warning",
	}
	)

}
});

function addItemTable(codigo, nome, quantidade, valor) {
	if (!verificaProdutoIncluso()) {
		limparDadosFatura();
		TOTAL += parseFloat(valor.replace(',', '.')) * parseFloat(quantidade.replace(',', '.'));
		console.log(TOTAL)
		ITENS.push({
			id: (ITENS.length + 1), codigo: codigo, nome: nome,
			quantidade: quantidade, valor: valor
		})
		// apagar linhas tabela
		$('.prod tbody').html("");


		atualizaTotal();
		limparCamposFormProd();
		habilitaBtnSalarVenda();
		// se pagamento a vista ja escolhido, atualiza parcela
		try{
			if($('#formaPagamento').val() === 'a_vista' || $('#formaPagamento').val() === '30_dias'){
				$('#formaPagamento').trigger('change');
			}
		}catch(e){}
		let t = montaTabela();
		$('.prod tbody').html(t)
	}
}

function verificaProdutoIncluso() {
	if (ITENS.length == 0) return false;
	if ($('#prod tbody tr').length == 0) return false;
	let cod = $('#autocomplete-produto').val().split('-')[0];
	let duplicidade = false;

	ITENS.map((v) => {
		if (v.codigo == cod) {
			duplicidade = true;
		}
	})

	let c;
	if (duplicidade) c = !confirm('Produto já adicionado, deseja incluir novamente?');
	else c = false;
	console.log(c)
	return c;
}

function limparCamposFormProd() {
	$('#autocomplete-produto').val('');
	$('#quantidade').val('0');
	$('#valor').val('0');
}

function limparDadosFatura() {
	$('.fatura tbody').html("");
	$("#valor_parcela").val("");
	$('#add-pag').removeClass("disabled");
	FATURA = [];
	var info = $('#cm-fatura-info');
	if(info.length) info.html('');
}

function atualizaTotal() {

	$('#total').html(formatReal(TOTAL));
}

function formatReal(v) {
	return v.toLocaleString('pt-br', { style: 'currency', currency: 'BRL' });;
}

function montaTabela() {
	let t = "";
	ITENS.map((v) => {
		t += "<tr class='datatable-row' style='left: 0px;'>";
		t += "<td class='datatable-cell'><span class='' style='width: 60px;'>" + v.id + "</span></td>";
		t += "<td class='datatable-cell cod'><span class='codigo' style='width: 60px;'>" + v.codigo + "</span></td>";
		t += "<td class='datatable-cell'><span class='' style='width: 120px;'>" + v.nome + "</span></td>";
		t += "<td class='datatable-cell'><span class='' style='width: 100px;'>" + v.quantidade + "</span></td>";
		t += "<td class='datatable-cell'><span class='' style='width: 80px;'>" + v.valor + "</span></td>";
		t += "<td class='datatable-cell'><span class='' style='width: 80px;'>" + formatReal(v.valor.replace(',', '.') * v.quantidade.replace(',', '.')) + "</span></td>";
		t += "<td class='datatable-cell'><span class='svg-icon svg-icon-danger' style='width: 80px;'><a class='btn btn-danger' href='#prod tbody' onclick='deleteItem(" + v.id + ")'>"
		t += "<i class='la la-trash'></i></a></span></td>";
		t += "</tr>";
	});
	return t
}

function deleteItem(id) {
	let temp = [];
	ITENS.map((v) => {
		if (v.id != id) {
			temp.push(v)
		} else {
			TOTAL -= parseFloat(v.valor.replace(',', '.')) * (v.quantidade.replace(',', '.'));
		}
	});
	ITENS = temp;
	let t = montaTabela(); // para remover
	$('.prod tbody').html(t)
	atualizaTotal();
}


function parseMoney(v){
	if(v === null || v === undefined) return 0;
	v = String(v).trim();
	if(!v) return 0;
	v = v.replace(/R\$\s?/g, '').replace(/\s/g, '');
	// 1.234,56 -> 1234.56
	if(v.indexOf(',') >= 0){
		v = v.replace(/\./g, '').replace(',', '.');
	}
	var n = parseFloat(v);
	return isNaN(n) ? 0 : n;
}

function moneyBR(n){
	n = Math.round((parseFloat(n) || 0) * 100) / 100;
	return n.toFixed(2).replace('.', ',');
}

function dataHojeStr(){
	var d = new Date();
	return (d.getDate()<10?'0':'')+d.getDate()+'/'+((d.getMonth()+1)<10?'0':'')+(d.getMonth()+1)+'/'+d.getFullYear();
}

function dataMaisDiasStr(dias){
	var d = new Date();
	d.setDate(d.getDate() + (parseInt(dias,10)||0));
	return (d.getDate()<10?'0':'')+d.getDate()+'/'+((d.getMonth()+1)<10?'0':'')+(d.getMonth()+1)+'/'+d.getFullYear();
}

function dataAddMesesStr(baseStr, meses){
	// baseStr dd/mm/yyyy
	var p = String(baseStr||'').split('/');
	var d;
	if(p.length === 3){
		d = new Date(parseInt(p[2],10), parseInt(p[1],10)-1, parseInt(p[0],10));
	} else {
		d = new Date();
	}
	if(isNaN(d.getTime())) d = new Date();
	d.setMonth(d.getMonth() + (parseInt(meses,10)||0));
	return (d.getDate()<10?'0':'')+d.getDate()+'/'+((d.getMonth()+1)<10?'0':'')+(d.getMonth()+1)+'/'+d.getFullYear();
}

function somaFatura(){
	var s = 0;
	(FATURA||[]).forEach(function(v){ s += parseMoney(v.valor); });
	return Math.round(s * 100) / 100;
}

function renderFatura(){
	var t = '';
	(FATURA||[]).forEach(function(v, idx){
		t += "<tr class='datatable-row' data-idx='"+idx+"'>";
		t += "<td class='datatable-cell'><span class='numero'>"+v.numero+"</span></td>";
		t += "<td class='datatable-cell'><input type='text' class='form-control form-control-sm fatura-data' data-idx='"+idx+"' value='"+v.data+"' style='max-width:120px;'></td>";
		t += "<td class='datatable-cell'><input type='text' class='form-control form-control-sm fatura-valor' data-idx='"+idx+"' value='"+moneyBR(parseMoney(v.valor))+"' style='max-width:120px;font-weight:700;'></td>";
		t += "<td class='datatable-cell'><button type='button' class='btn btn-sm btn-light-danger fatura-del' data-idx='"+idx+"' title='Remover'><i class='la la-trash'></i></button></td>";
		t += "</tr>";
	});
	$('.fatura tbody').html(t);
	var soma = somaFatura();
	var dif = Math.round((TOTAL - soma) * 100) / 100;
	var info = $('#cm-fatura-info');
	if(info.length){
		if(!FATURA.length){
			info.html('Nenhuma parcela gerada.').css('color','#A1A5B7');
		} else if(Math.abs(dif) < 0.01){
			info.html('Parcelas ok · soma R$ '+moneyBR(soma)+' = total').css('color','#0ABB87');
		} else if(dif > 0){
			info.html('Falta R$ '+moneyBR(dif)+' para fechar o total (soma R$ '+moneyBR(soma)+')').css('color','#FFA800');
		} else {
			info.html('Parcelas ultrapassam o total em R$ '+moneyBR(Math.abs(dif))).css('color','#F64E60');
		}
	}
	habilitaBtnSalarVenda();
}

/** Divide TOTAL em qtd parcelas (última recebe o resto dos centavos). */
function gerarParcelasAutomaticas(qtd){
	qtd = parseInt(qtd, 10) || 0;
	FATURA = [];
	if(qtd < 1 || TOTAL <= 0){
		renderFatura();
		return;
	}
	var baseData = ($('.data-input').val() || dataHojeStr());
	// valores em centavos para fechar exatamente
	var totalCent = Math.round(TOTAL * 100);
	var baseCent = Math.floor(totalCent / qtd);
	var resto = totalCent - (baseCent * qtd);
	for(var i = 0; i < qtd; i++){
		var cent = baseCent + (i === qtd - 1 ? resto : 0);
		FATURA.push({
			numero: i + 1,
			data: dataAddMesesStr(baseData, i),
			valor: moneyBR(cent / 100)
		});
	}
	$('#valor_parcela').val(moneyBR(baseCent / 100));
	renderFatura();
}

/**
 * Ao editar o valor da parcela idx, redistribui a diferença nas demais
 * (preferência: nas parcelas seguintes; se for a última, nas anteriores).
 */
function redistribuirParcelas(idxEditado, novoValor){
	idxEditado = parseInt(idxEditado, 10);
	if(isNaN(idxEditado) || !FATURA.length) return;
	var qtd = FATURA.length;
	novoValor = Math.max(0, parseMoney(novoValor));
	var totalCent = Math.round(TOTAL * 100);
	var novoCent = Math.round(novoValor * 100);
	if(novoCent > totalCent) novoCent = totalCent;

	FATURA[idxEditado].valor = moneyBR(novoCent / 100);

	var outros = [];
	for(var i=0;i<qtd;i++){ if(i !== idxEditado) outros.push(i); }
	if(!outros.length){
		FATURA[idxEditado].valor = moneyBR(TOTAL);
		renderFatura();
		return;
	}
	var restanteCent = totalCent - novoCent;
	if(restanteCent < 0) restanteCent = 0;
	var base = Math.floor(restanteCent / outros.length);
	var resto = restanteCent - (base * outros.length);
	outros.forEach(function(i, k){
		var c = base + (k === outros.length - 1 ? resto : 0);
		FATURA[i].valor = moneyBR(c / 100);
	});
	renderFatura();
}

$('#formaPagamento').off('change.cm').on('change.cm', function(){
	let now = new Date();
	let data = dataHojeStr();
	let data30 = dataMaisDiasStr(30);

	limparDadosFatura();
	$(".data-input").attr("disabled", true);
	$("#qtdParcelas").attr("disabled", true);
	$("#valor_parcela").attr("disabled", true);
	$('#add-pag').addClass('disabled').hide();
	$('.cm-parcela-hint').hide();

	var modo = $('#formaPagamento').val();
	if (modo == 'a_vista') {
		$("#qtdParcelas").val(1);
		$('.data-input').val(data);
		$('#valor_parcela').val(formatReal(TOTAL));
		if(TOTAL > 0){
			FATURA = [{ numero: 1, data: data, valor: moneyBR(TOTAL) }];
			renderFatura();
		}
	} else if (modo == '30_dias') {
		$("#qtdParcelas").val(1);
		$('.data-input').val(data30);
		$('#valor_parcela').val(formatReal(TOTAL));
		if(TOTAL > 0){
			FATURA = [{ numero: 1, data: data30, valor: moneyBR(TOTAL) }];
			renderFatura();
		}
	} else if (modo == 'personalizado') {
		$("#qtdParcelas").removeAttr("disabled");
		$(".data-input").removeAttr("disabled");
		$("#valor_parcela").attr("disabled", true); // valor vem da divisão automática
		$('#add-pag').hide();
		$('.cm-parcela-hint').show();
		if(!$('.data-input').val()) $('.data-input').val(data);
		var q = parseInt($("#qtdParcelas").val(), 10) || 2;
		if(q < 2) q = 2;
		$("#qtdParcelas").val(q);
		gerarParcelasAutomaticas(q);
	}
	habilitaBtnSalarVenda();
});

$('#qtdParcelas').off('keyup.cm input.cm change.cm').on('keyup.cm input.cm change.cm', function(){
	if($('#formaPagamento').val() !== 'personalizado') return;
	var q = parseInt($(this).val(), 10);
	if(!q || q < 1) return;
	if(q > 48){ q = 48; $(this).val(48); }
	gerarParcelasAutomaticas(q);
});

$('.data-input').off('change.cm blur.cm').on('change.cm blur.cm', function(){
	if($('#formaPagamento').val() !== 'personalizado') return;
	var q = parseInt($('#qtdParcelas').val(), 10) || 1;
	// re-aplica datas a partir da base, mantendo valores
	if(!FATURA.length){
		gerarParcelasAutomaticas(q);
		return;
	}
	var base = $(this).val() || dataHojeStr();
	FATURA.forEach(function(v, i){
		v.data = dataAddMesesStr(base, i);
	});
	renderFatura();
});

// edição de valor / data / exclusão na tabela
$(document).off('change.cmfatura', '.fatura-valor').on('change.cmfatura', '.fatura-valor', function(){
	var idx = parseInt($(this).data('idx'), 10);
	redistribuirParcelas(idx, $(this).val());
});
$(document).off('blur.cmfatura', '.fatura-valor').on('blur.cmfatura', '.fatura-valor', function(){
	var idx = parseInt($(this).data('idx'), 10);
	redistribuirParcelas(idx, $(this).val());
});
$(document).off('change.cmfatura', '.fatura-data').on('change.cmfatura', '.fatura-data', function(){
	var idx = parseInt($(this).data('idx'), 10);
	if(FATURA[idx]) FATURA[idx].data = $(this).val();
});
$(document).off('click.cmfatura', '.fatura-del').on('click.cmfatura', '.fatura-del', function(){
	var idx = parseInt($(this).data('idx'), 10);
	if(isNaN(idx)) return;
	FATURA.splice(idx, 1);
	FATURA.forEach(function(v, i){ v.numero = i + 1; });
	$('#qtdParcelas').val(FATURA.length || 1);
	// reequilibra valores para fechar o total
	if(FATURA.length){
		gerarParcelasAutomaticas(FATURA.length);
	} else {
		renderFatura();
	}
});

$('#add-pag').off('click.cm').on('click.cm', function(){
	// mantido só se alguém reativar o botão; em personalizado usamos auto
	if($(this).hasClass('disabled')) return;
	if (!verificaValorMaiorQueTotal()) {
		let data = $('.data-input').val();
		let valor = $('#valor_parcela').val();
		if (data && valor && parseMoney(valor) > 0) {
			addpagamento(data, moneyBR(parseMoney(valor)));
		} else {
			swal({ title: "Erro", text: "Informe data e valor da parcela.", type: "warning" });
		}
	}
});

function verificaValorMaiorQueTotal() {
	let valorParcela = parseMoney($('#valor_parcela').val());
	if (valorParcela <= 0) {
		swal({ title: "Erro", text: "Valor deve ser maior que 0", type: "warning" });
		return true;
	}
	if (valorParcela > TOTAL + 0.001) {
		swal({ title: "Erro", text: "Valor da parcela maior que o total!", type: "warning" });
		return true;
	}
	var soma = somaFatura();
	if (soma + valorParcela > TOTAL + 0.01) {
		swal({ title: "Erro", text: "Valor ultrapassou o total!", type: "warning" });
		return true;
	}
	return false;
}

function somaParcelas(call) {
	call(somaFatura());
}

function addpagamento(data, valor) {
	FATURA.push({ data: data, valor: moneyBR(parseMoney(valor)), numero: (FATURA.length + 1) });
	renderFatura();
	verificaValor();
	habilitaBtnSalarVenda();
}

function verificaValor() {
	if (somaFatura() >= TOTAL - 0.009) {
		$('#add-pag').addClass("disabled");
	} else {
		$('#add-pag').removeClass("disabled");
	}
}




function salvarCompra() {

	$('#preloader2').css('display', 'block');

	var fornecedor = $('.fornecedor').val();
	if (fornecedor == '--') {
		swal(
		{
			title: "Erro",
			text: "Selecione um fornecedor para continuar!",
			type: "warning",
		}
		)
	} else {
		let js = {
			fornecedor: fornecedor,
			formaPagamento: $('#formaPagamento').val(),
			itens: ITENS,
			fatura: FATURA,
			total: TOTAL,
			desconto: $('#desconto').val(),
			observacao: $('#obs').val()
		}

		let token = $('#_token').val();
		console.log(js)
		$.ajax
		({
			type: 'POST',
			data: {
				compra: js,
				_token: token
			},
			url: path + 'compraManual/salvar',
			dataType: 'json',
			success: function (e) {
				$('#preloader2').css('display', 'none');
				sucesso(e)

			}, error: function (e) {
				console.log(e)
				$('#preloader2').css('display', 'none');
			}
		});
	}
}

function sucesso() {
	try { if(window.swal) swal('OK', 'Compra registrada com sucesso!', 'success'); } catch(e){}
	location.href = path + 'compras';
}



$('.produto').on('change', function(){
	var v = ($(this).val()||'').toString();
	var id = (v.split('-')[0]||'').trim();
	if(!id) return;
	getProduto(id, function(d){
		if(!d) return;
		var val = d.valor_compra || d.valor_venda || 0;
		$('#valor').val(String(val).replace('.',','));
		if(!$('#quantidade').val()) $('#quantidade').val('1');
		calcSubtotal();
		getLastPurchase(id, function(res){
			if(res && res !== 'null'){
				try{
					var js = typeof res === 'string' ? JSON.parse(res) : res;
					if(js && js.valor){
						$('#last-purchase').css('display','block');
						$('#last-valor').html(js.valor);
						$('#last-fornecedor').html(js.fornecedor||'');
						$('#last-data').html(js.data||'');
						$('#last-quantidade').html(js.quantidade||'');
						$('#valor').val(String(js.valor).replace('.',','));
						calcSubtotal();
					}
				}catch(e){}
			} else {
				$('#last-purchase').css('display','none');
			}
		});
	});
});


/* ===== Modal Novo Fornecedor (compraManual) ===== */
window.abrirModalNovoFornecedor = function(e){
	if(e){ try{ e.preventDefault(); e.stopPropagation(); }catch(err){} }
	try{
		if(window.jQuery && jQuery.fn.modal){
			jQuery('#modal-novo-fornecedor').modal('show');
			return false;
		}
	}catch(err){}
	var el = document.getElementById('modal-novo-fornecedor');
	if(el){
		el.style.display = 'block';
		el.classList.add('show');
		el.setAttribute('aria-modal', 'true');
		if(!document.getElementById('mf-backdrop')){
			var bd = document.createElement('div');
			bd.id = 'mf-backdrop';
			bd.className = 'modal-backdrop fade show';
			document.body.appendChild(bd);
		}
		document.body.classList.add('modal-open');
	}
	return false;
};

function mfOnlyDigits(s){ return String(s||'').replace(/\D/g,''); }
function mfMaskCep(v){ v=mfOnlyDigits(v).slice(0,8); return v.length>5?v.slice(0,5)+'-'+v.slice(5):v; }
function mfToken(){
	if(window.jQuery){
		var t = jQuery('#_token').val();
		if(t) return t;
	}
	var m = document.querySelector('meta[name="csrf-token"]');
	return m ? m.content : '';
}
function mfSelecionarCidade(nome, uf){
	var $sel = jQuery('#mf_cidade');
	nome = String(nome||'').toLowerCase(); uf = String(uf||'').toUpperCase();
	var found = null;
	$sel.find('option').each(function(){
		var t = (jQuery(this).text()||'').toLowerCase();
		var ouf = (jQuery(this).data('uf')||'').toString().toUpperCase();
		if(t.indexOf(nome)>=0 && (!uf || ouf===uf)) found = jQuery(this).val();
	});
	if(found) $sel.val(found).trigger('change');
}

jQuery(function($){
	$(document).off('click', '#btn-novo-fornecedor').on('click', '#btn-novo-fornecedor', function(e){
		e.preventDefault();
		window.abrirModalNovoFornecedor(e);
	});

	$(document).off('click', '#modal-novo-fornecedor [data-dismiss="modal"]').on('click', '#modal-novo-fornecedor [data-dismiss="modal"]', function(){
		$('#modal-novo-fornecedor').modal('hide');
		var bd = document.getElementById('mf-backdrop');
		if(bd) bd.remove();
	});

	$('#mf_cep').on('input', function(){ this.value = mfMaskCep(this.value); });

	$(document).off('click', '#mf_btn_cep').on('click', '#mf_btn_cep', function(){
		var cep = mfOnlyDigits($('#mf_cep').val());
		if(cep.length!==8){ swal('CEP','Informe 8 dígitos.','warning'); return; }
		fetch('https://viacep.com.br/ws/'+cep+'/json/').then(function(r){ return r.json(); }).then(function(d){
			if(d.erro){ swal('CEP','Não encontrado.','error'); return; }
			if(d.logradouro) $('#mf_rua').val(d.logradouro);
			if(d.bairro) $('#mf_bairro').val(d.bairro);
			if(d.uf) $('#mf_uf').val(d.uf);
			mfSelecionarCidade(d.localidade, d.uf);
		}).catch(function(){ swal('Erro','Falha ao consultar CEP.','error'); });
	});

	$(document).off('click', '#mf_btn_cnpj').on('click', '#mf_btn_cnpj', function(){
		var doc = mfOnlyDigits($('#mf_cnpj').val());
		if(doc.length!==14){ swal('CNPJ','Informe CNPJ com 14 dígitos.','warning'); return; }
		fetch('https://brasilapi.com.br/api/cnpj/v1/'+doc).then(function(r){
			if(!r.ok) throw new Error('CNPJ não encontrado');
			return r.json();
		}).then(function(d){
			if(d.razao_social) $('#mf_razao').val(d.razao_social);
			$('#mf_fantasia').val(d.nome_fantasia || d.razao_social || '');
			if(d.cep) $('#mf_cep').val(mfMaskCep(d.cep));
			if(d.logradouro) $('#mf_rua').val(d.logradouro);
			if(d.numero) $('#mf_numero').val(d.numero);
			if(d.bairro) $('#mf_bairro').val(d.bairro);
			if(d.uf) $('#mf_uf').val(d.uf);
			if(d.ddd_telefone_1) $('#mf_tel').val(d.ddd_telefone_1);
			mfSelecionarCidade(d.municipio, d.uf);
			swal('OK','Dados do CNPJ carregados.','success');
		}).catch(function(err){ swal('CNPJ', err.message||'Falha','error'); });
	});

	$(document).off('click', '#mf_salvar').on('click', '#mf_salvar', function(){
		var payload = {
			_token: mfToken(),
			cpf_cnpj: $('#mf_cnpj').val(),
			razao_social: $('#mf_razao').val(),
			nome_fantasia: $('#mf_fantasia').val() || $('#mf_razao').val(),
			ie_rg: $('#mf_ie').val() || '',
			cep: $('#mf_cep').val(),
			rua: $('#mf_rua').val(),
			numero: $('#mf_numero').val() || 'S/N',
			bairro: $('#mf_bairro').val(),
			cidade: $('#mf_cidade').val(),
			telefone: $('#mf_tel').val() || '',
			celular: $('#mf_cel').val() || '',
			email: $('#mf_email').val() || '',
			sigla_uf: $('#mf_uf').val()
		};
		if(!payload.razao_social || !payload.cidade || !payload.rua || !payload.bairro){
			$('#mf_erro').text('Preencha razão social, endereço e cidade.').show();
			return;
		}
		var $btn = $('#mf_salvar').prop('disabled', true);
		$.post('/fornecedores/saveAjax', payload)
			.done(function(res){
				if(!res || !res.ok){
					$('#mf_erro').text((res && res.erro) || 'Não foi possível salvar.').show();
					return;
				}
				var f = res.fornecedor;
				var opt = new Option(f.razao_social+' ('+f.cpf_cnpj+')', f.id, true, true);
				$('#kt_select2_1').append(opt).trigger('change');
				$('#modal-novo-fornecedor').modal('hide');
				var bd = document.getElementById('mf-backdrop');
				if(bd) bd.remove();
				swal('OK','Fornecedor cadastrado e selecionado.','success');
			})
			.fail(function(xhr){
				var msg = 'Falha ao salvar.';
				if(xhr.responseJSON){
					if(xhr.responseJSON.erro) msg = xhr.responseJSON.erro;
					else if(xhr.responseJSON.errors){
						var er = xhr.responseJSON.errors;
						msg = Object.keys(er).map(function(k){ return er[k][0]; }).join(' ');
					}
				}
				$('#mf_erro').text(msg).show();
			})
			.always(function(){ $btn.prop('disabled', false); });
	});
});
