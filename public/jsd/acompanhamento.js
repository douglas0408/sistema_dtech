
let adicionais = [];
var TOTAL = 0;
var maximo = 1;
var VALOR_PRODUTO = 0;
var ADICIONAIS = [];
var CATEGORIAS = [];

$(function () {
	VALOR_PRODUTO = parseFloat($('#valor_produto').val() || $('#total_init').val() || 0) || 0;
	TOTAL = VALOR_PRODUTO;
	maximo = parseInt($('#maximo_adicionais').val(), 10) || 99;
	try { ADICIONAIS = JSON.parse($('#adicionais').val() || '[]'); } catch(e){ ADICIONAIS = []; }
	try { CATEGORIAS = JSON.parse($('#categorias').val() || '[]'); } catch(e){ CATEGORIAS = []; }

	$('.acomp-item').each(function(){
		var min = parseInt($(this).data('min'), 10) || 0;
		var id = $(this).data('id');
		if(min > 0){
			$('#qty_'+id).val(min);
			setQty(id, min, true);
		}
	});
	somaTotal();

	$(document).on('click', '.btn-qty-plus', function(){
		var id = $(this).data('id');
		var cur = parseInt($('#qty_'+id).val(), 10) || 0;
		setQty(id, cur + 1, false);
	});
	$(document).on('click', '.btn-qty-minus', function(){
		var id = $(this).data('id');
		var cur = parseInt($('#qty_'+id).val(), 10) || 0;
		setQty(id, Math.max(0, cur - 1), false);
	});
});

function getItemEl(id){
	return $('.acomp-item[data-id="'+id+'"]');
}

function setQty(id, qty, silent){
	var $el = getItemEl(id);
	if(!$el.length) return;
	var min = parseInt($el.data('min'), 10) || 0;
	var max = parseInt($el.data('max'), 10) || 10;
	var nome = $el.data('nome');
	var valor = parseFloat($el.data('valor')) || 0;
	var categoria_id = $el.data('categoria');

	if(qty < 0) qty = 0;
	if(qty > 0 && qty < min) qty = min;
	if(qty > max){
		if(!silent) swal("Limite", "Quantidade máxima para \""+nome+"\" é "+max+".", "warning");
		qty = max;
	}

	var atual = adicionais.find(function(a){ return a.id == id; });
	if(qty > 0 && !atual && adicionais.length >= maximo){
		if(!silent) swal("Atenção!", "Máximo de "+maximo+" tipos de adicionais!", "warning");
		qty = 0;
	}

	if(qty > 0 && !atual){
		var okCat = verificaMaximoCategoria(categoria_id);
		if(okCat !== -1){
			if(!silent) swal("Alerta", "Selecione no máximo "+okCat+" opção(ões) desta categoria", "warning");
			qty = 0;
		}
	}

	$('#qty_'+id).val(qty);

	if(qty <= 0){
		removeElemento(id);
	}else{
		if(atual){
			atual.quantidade = qty;
		}else{
			adicionais.push({
				id: id,
				nome: nome,
				valor: valor,
				quantidade: qty,
				categoria_id: categoria_id
			});
		}
	}
	somaTotal();
}

function verificaMaximoCategoria(categoria_id){
	var filterCategoria = CATEGORIAS.filter(function(c){ return c.id == categoria_id; });
	if(!filterCategoria.length) return -1;
	filterCategoria = filterCategoria[0];
	var limiteEscolha = parseInt(filterCategoria.limite_escolha, 10) || 0;
	if(!limiteEscolha) return -1;

	var soma = 0;
	adicionais.forEach(function(a){
		var cat = a.categoria_id;
		if(!cat){
			var filterAdicional = ADICIONAIS.filter(function(c){
				return a.id == c.complemento_id || (c.complemento && c.complemento.id == a.id);
			});
			if(filterAdicional[0] && filterAdicional[0].complemento){
				cat = filterAdicional[0].complemento.categoria_id;
			}
		}
		if(cat == filterCategoria.id) soma++;
	});
	if(soma < limiteEscolha) return -1;
	return limiteEscolha;
}

function removeElemento(elem_id){
	adicionais = adicionais.filter(function(v){ return v.id != elem_id; });
}

function somaTotal(){
	var quantidade = parseFloat($('#quantidade').val()) || 1;
	if(quantidade < 1) quantidade = 1;
	var valorProduto = VALOR_PRODUTO;
	adicionais.forEach(function(v){
		var q = parseInt(v.quantidade, 10) || 1;
		valorProduto += parseFloat(v.valor) * q;
	});
	TOTAL = valorProduto * quantidade;
	$('#valor_total').html(convertMoney(TOTAL));
}

function convertMoney(v){
	return parseFloat(v).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function adicionar(){
	var tk = $('#_token').val();
	var produto_id = $('#produto_id').val();
	var quantidade = parseInt($('#quantidade').val(), 10);
	var observacao = $('#observacao').val();

	var erroMin = null;
	$('.acomp-item').each(function(){
		var min = parseInt($(this).data('min'), 10) || 0;
		var id = $(this).data('id');
		var nome = $(this).data('nome');
		var q = parseInt($('#qty_'+id).val(), 10) || 0;
		if(min > 0 && q < min){
			erroMin = 'O adicional "'+nome+'" exige no mínimo '+min+'.';
			return false;
		}
	});
	if(erroMin){
		swal("Atenção", erroMin, "warning");
		return;
	}

	if(!quantidade || quantidade < 1){
		swal("Erro", "Informe a quantidade", "error");
		return;
	}

	var payloadAdds = adicionais.filter(function(a){ return (parseInt(a.quantidade,10)||0) > 0; });

	$.post(path + "carrinho/add", {
		_token: tk,
		produto_id: produto_id,
		adicionais: payloadAdds,
		quantidade: quantidade,
		observacao: observacao
	})
	.done(function(data) {
		if(data == '401'){
			location.href = path;
		}else if(data == 'false'){
			swal("", "Você está com um pedido pendente, aguarde o processamento", "warning");
		}else{
			sucesso();
		}
	})
	.fail(function(err) {
		console.log(err);
		swal("Erro", "Não foi possível adicionar ao carrinho", "error");
	});
}

function sucesso(){
	$('#content').css('display', 'none');
	$('#anime').css('display', 'block');
	setTimeout(function(){
		location.href = path + 'carrinho';
	}, 2500);
}

$('#quantidade').on('click keyup change', function(){
	somaTotal();
});
