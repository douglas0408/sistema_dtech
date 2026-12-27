function dtechGetFormaPagamento(){
	if($('#dinheiro').is(':checked')) return 'dinheiro';
	if($('#cartao_mp').is(':checked')) return 'cartao';
	if($('#pix_mp').is(':checked')) return 'pix';
	if($('#pagseguro').is(':checked')) return 'pagseguro';
	if($('#maquineta').is(':checked')) return 'maquineta';
	return '';
}
function dtechGetEnderecoId(){
	if(typeof enderecoSelecionado !== 'undefined' && enderecoSelecionado) return enderecoSelecionado;
	if($('#entrega_modo').length && $('#entrega_modo').val() === 'balcao') return 'balcao';
	if($('#op-balcao').hasClass('active')) return 'balcao';
	var r = $('input[name="endereco"]:checked').val();
	if(r) return r;
	if($('#entrega_endereco_id').val()) return $('#entrega_endereco_id').val();
	if($('#endereco_id').val()) return $('#endereco_id').val();
	if($('.addr-card.active').data('id')) return $('.addr-card.active').data('id');
	return 'balcao';
}
$(document).off('click.dtechFin', '#finalizar-venda').on('click.dtechFin', '#finalizar-venda', function(){
	var forma = dtechGetFormaPagamento();
	if(forma === 'cartao' || forma === 'pix') return;
	if(!forma){
		if(typeof swal === 'function') swal('Atenção!', 'Por favor selecione a forma de pagamento!', 'warning');
		return;
	}
	var payload = {
		forma_pagamento: forma,
		troco: (($('#troco_para').val() || '') + '').replace(',', '.'),
		observacao: $('#observacao').val() || '',
		endereco_id: dtechGetEnderecoId() || 'balcao',
		pedido_id: $('#pedido_id').val(),
		telefone: $('#telefone').val() || '',
		desconto: (typeof DESCONTO !== 'undefined' ? DESCONTO : 0),
		valor_entrega: (typeof VALORENTREGA !== 'undefined' ? VALORENTREGA : 0),
		cupom: $('#cupom').val() || ''
	};
	var tk = $('#_token').val();
	var base = (typeof path !== 'undefined' && path) ? path : '/';
	$.post(base + 'carrinho/finalizarPedido', {_token: tk, data: payload})
	.done(function(data){
		try{ if(typeof data === 'string') data = JSON.parse(data); }catch(e){ data = null; }
		if(data && data.id){
			if(typeof sucesso === 'function') sucesso(data.id);
			else window.location.href = base + 'carrinho/finalizado/' + data.id;
		}else if(typeof swal === 'function'){
			swal('Atenção!', 'Não foi possível finalizar. Verifique o pedido e tente de novo.', 'warning');
		}
	})
	.fail(function(){
		if(typeof swal === 'function') swal('Erro', 'Falha ao finalizar o pedido.', 'error');
	});
});
