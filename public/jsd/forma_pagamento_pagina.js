
(function(){
	var enderecoSelecionado = null;
	var TOTAL = 0;
	var DESCONTO = 0;
	var VALORENTREGA = 0;

	function pathBase(){
		if(typeof path !== 'undefined' && path) return path;
		return window.location.protocol + '//' + window.location.host + '/';
	}
	function csrf(){
		return $('#_token').val() || '';
	}

	$(function(){
		enderecoSelecionado = $('#entrega_endereco_id').val() || null;
		window.enderecoSelecionado = enderecoSelecionado;
		VALORENTREGA = parseFloat($('#entrega_valor').val()||0) || 0;
		DESCONTO = parseFloat($('#entrega_desconto').val()||0) || 0;
		TOTAL = parseFloat($('#total-init').val()||0) || 0;

		$('input[name="gridRadios"]').on('change', function(){
			$('.pay-card').removeClass('active');
			$(this).closest('.pay-card').addClass('active');
			$('#div_do_troco, #div_cartao_mp, #mp-pix-box').removeClass('show').hide();
			if(this.id === 'dinheiro'){ $('#div_do_troco').addClass('show').show(); }
			if(this.id === 'cartao_mp'){ $('#div_cartao_mp').addClass('show').show(); }
			if(this.id === 'pix_mp'){ /* mp js trata */ }
		});

		$('#finalizar-venda').on('click.waPay', function(e){
			e.preventDefault();
			var forma = $('#dinheiro').is(':checked') ? 'dinheiro'
				: ($('#cartao_mp').is(':checked') ? 'cartao'
				: ($('#pix_mp').is(':checked') ? 'pix' : ''));

			if(!forma){
				swal('Atenção!', 'Selecione a forma de pagamento.', 'warning');
				return;
			}
			// cartao/pix: mp js intercepta
			if(forma === 'cartao' || forma === 'pix'){
				return;
			}

			var troco = String($('#troco_para').val()||'');
			var payload = {
				forma_pagamento: forma,
				troco: troco.replace(',', '.'),
				observacao: $('#entrega_observacao').val()||'',
				endereco_id: $('#entrega_endereco_id').val(),
				pedido_id: $('#pedido_id').val(),
				telefone: $('#entrega_telefone').val()||'',
				desconto: DESCONTO,
				valor_entrega: VALORENTREGA,
				cupom: $('#entrega_cupom').val()||''
			};

			if(forma === 'dinheiro' && troco.length > 0){
				var trocoNum = parseFloat(troco.replace(',', '.'));
				if(!isNaN(trocoNum) && trocoNum > 0 && trocoNum < TOTAL){
					swal('Atenção!', 'O valor do troco deve ser maior ou igual ao total.', 'warning');
					return;
				}
			}

			var btn = $(this);
			if(btn.data('loading')) return;
			btn.data('loading', true).css('opacity',0.7);

			$.post(pathBase() + 'carrinho/finalizarPedido', { _token: csrf(), data: payload })
				.done(function(data){
					try{ if(typeof data === 'string') data = JSON.parse(data); }catch(err){}
					if(data && data.id){
						window.location.href = pathBase() + 'carrinho/finalizado/' + data.id;
					}else{
						btn.data('loading', false).css('opacity',1);
						swal('Erro', 'Não foi possível finalizar o pedido.', 'error');
					}
				})
				.fail(function(){
					btn.data('loading', false).css('opacity',1);
					swal('Erro', 'Falha ao finalizar o pedido.', 'error');
				});
		});
	});
})();
