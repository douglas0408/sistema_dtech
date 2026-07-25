var CATEGORIAS = [];
var PRODUTOS = [];

$(function () {
	CATEGORIAS = JSON.parse($('#categorias').val())
	PRODUTOS = JSON.parse($('#produtos').val())

	// Ordena as categorias alfabeticamente
	CATEGORIAS.sort((a, b) => a.nome.localeCompare(b.nome, 'pt-BR'))
});

$('#kt_select2_3').change(() => {
	let id = $('#kt_select2_3').val()
	abrirPedido(parseInt(id));
})

function getClientes(data){
	$.ajax
	({
		type: 'GET',
		url: path + 'pedidosDelivery/clientes',
		dataType: 'json',
		success: function(e){
			console.log(e);
			data(e)

		}, error: function(e){
			console.log(e)
		}

	});
}

function abrirPedido(cliente){
	
	$.post(path + 'pedidosDelivery/abrirPedidoCaixa', {cliente: cliente ,_token: $('#token').val()})
	.done((success) => {
		console.log(success)
		location.href = path + 'pedidosDelivery/frenteComPedido/'+success.id
	})
	.fail((err) => {
		console.log(err)
	})
}

$('#endereco').change(() => {
	let endereco = $('#endereco').val();
	let pedido_id = $('#pedido_id').val();

	$.post(path + 'pedidosDelivery/setEnderecoCaixa', 
	{
		endereco: endereco, 
		pedido_id: pedido_id, 
		_token: $('#token').val()
	})
	.done((success) => {
		console.log(success)
		location.href = path + 'pedidosDelivery/frenteComPedido/'+success.id
	})
	.fail((err) => {
		console.log(err)
	})
})

function categoria(cat){
	$('#cat_todos').html('TODOS')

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
	console.log(CATEGORIAS)

	CATEGORIAS.map((v) => {
		$('#cat_' + v.id).removeClass('ativo')
		$('#cat_' + v.id).addClass('desativo')
	})

	$('#cat_todos').removeClass('ativo')
	$('#cat_todos').addClass('desativo')

	call(true)
}

function produtosDaCategoria(cat, call){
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

	// Ordena os produtos alfabeticamente pelo nome
	temp.sort((a, b) => {
		let nomeA = a.produto && a.produto.nome ? a.produto.nome : '';
		let nomeB = b.produto && b.produto.nome ? b.produto.nome : '';
		return nomeA.localeCompare(nomeB, 'pt-BR');
	});

	call(temp)
}

function montaProdutosPorCategoria(produtos, call){
	$('#prods').html('')

	let html = '';
	produtos.map((p) => {
		html += '<div class="col-4 col-sm-3 col-md-2 col-lg-2 col-xl-1 mb-2" id="atalho_add" onclick="adicionarProdutoRapido(\''+ p.id +'\')">';
		html += '<div class="produto-card">';
		
		if(p.produto.imagem == '' || p.produto.imagem == null){
			html += '<img src="/imgs/no_image.png" alt="Sem imagem">';
		}else{
			html += '<img src="/imgs_produtos/'+p.produto.imagem+'" alt="'+p.produto.nome+'">';
		}

		html += '<div class="nome">'+ p.produto.nome +'</div>';
		html += '<div class="preco">'+ formatReal(p.valor) +'</div>';
		html += '</div></div>';
	})

	if(html != ""){
		call(html)
	}else{
		call("<p class='text-danger'>Nenhum produto nesta categoria!!</p>")
	}
}

function formatReal(v){
	return v.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'});;
}

function adicionarProdutoRapido(id){
	let pedidoId = $('#pedido_id').val()
	if(pedidoId > 0){
		$('#kt_select2_1').val(id).change()
		setTimeout(() => {
			$('#formItem').submit()
		}, 300)
	}else{
		swal("Alerta", "Informe o cliente", "warning")
	}
}