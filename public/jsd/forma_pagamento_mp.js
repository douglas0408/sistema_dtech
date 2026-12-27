/**
 * Mercado Pago + UI de formas de pagamento (delivery)
 */
(function(){
	function pathBase(){
		return window.location.protocol + '//' + window.location.host + '/';
	}
	function tokenCsrf(){
		return $('#_token').val() || $('meta[name="csrf-token"]').attr('content') || '';
	}
	function hideExtras(){
		$('#div_do_troco').hide();
		$('#div_cartao_mp').hide();
		$('#mp-pix-box').hide();
		$('.pay-card').removeClass('active');
	}
	function markActive(id){
		$('.pay-card').removeClass('active');
		$(id).addClass('active');
	}

	$(document).on('click change', '#dinheiro', function(){
		hideExtras();
		markActive('#card-dinheiro');
		$('#div_do_troco').show();
		$('#dinheiro').prop('checked', true);
	});
	$(document).on('click change', '#cartao_mp', function(){
		hideExtras();
		markActive('#card-cartao');
		$('#div_cartao_mp').show();
		$('#cartao_mp').prop('checked', true);
	});
	$(document).on('click change', '#pix_mp', function(){
		hideExtras();
		markActive('#card-pix');
		$('#pix_mp').prop('checked', true);
	});

	function getForma(){
		if($('#dinheiro').is(':checked')) return 'dinheiro';
		if($('#cartao_mp').is(':checked')) return 'cartao';
		if($('#pix_mp').is(':checked')) return 'pix';
		if($('#pagseguro').is(':checked')) return 'pagseguro';
		if($('#maquineta').is(':checked')) return 'maquineta';
		return '';
	}

	function coletaBase(){
		// preenche dos hiddens da etapa entrega se existirem
		if($('#entrega_endereco_id').length){
			window.enderecoSelecionado = $('#entrega_endereco_id').val();
		}

		var troco = ($('#troco_para').val() || '').replace(',', '.');
		var endereco = $('input[name="endereco"]:checked').val() || $('#endereco_id').val() || 'balcao';
		var valorEntrega = parseFloat($('#valor_entrega').val() || $('#taxa_entrega').val() || 0) || 0;
		return {
			pedido_id: $('#pedido_id').val(),
			forma_pagamento: getForma(),
			troco: troco,
			telefone: $('#telefone').val() || '',
			observacao: $('#observacao').val() || '',
			endereco_id: endereco,
			valor_entrega: valorEntrega,
			desconto: (typeof DESCONTO !== 'undefined' ? DESCONTO : 0),
			cupom: $('#cupom').val() || ''
		};
	}

	function pollPix(paymentId, pedidoId){
		var tries = 0;
		var timer = setInterval(function(){
			tries++;
			$.get(pathBase()+'carrinho/mp/status/'+paymentId)
				.done(function(res){
					if(res.status === 'approved'){
						clearInterval(timer);
						$('#mp-pix-status').text('Pagamento aprovado! Redirecionando...');
						window.location.href = pathBase()+'carrinho/finalizado/'+pedidoId;
					}else if(res.status === 'rejected' || res.status === 'cancelled'){
						clearInterval(timer);
						$('#mp-pix-status').text('Pagamento nao aprovado ('+res.status+').');
						swal('Pagamento', 'Nao foi possivel confirmar o PIX.', 'error');
					}else{
						$('#mp-pix-status').text('Aguardando pagamento... ('+res.status+')');
					}
				});
			if(tries > 60) clearInterval(timer);
		}, 4000);
	}

	async function pagarCartao(base){
		var pk = $('#mp_public_key').val();
		if(!pk){
			swal('Atenção', 'MERCADOPAGO_PUBLIC_KEY nao configurada no .env', 'warning');
			return;
		}
		if(typeof MercadoPago === 'undefined'){
			swal('Atenção', 'SDK Mercado Pago nao carregou. Verifique a internet.', 'warning');
			return;
		}
		var mp = new MercadoPago(pk, { locale: 'pt-BR' });
		var exp = ($('#mp_card_exp').val() || '').split('/');
		var cardData = {
			cardNumber: ($('#mp_card_number').val() || '').replace(/\s/g,''),
			cardholderName: $('#mp_card_name').val() || '',
			cardExpirationMonth: (exp[0] || '').trim(),
			cardExpirationYear: ('20'+(exp[1] || '').trim()).slice(-4),
			securityCode: $('#mp_card_cvv').val() || '',
			identificationType: 'CPF',
			identificationNumber: ($('#mp_doc_number').val() || '').replace(/\D/g,'')
		};
		try{
			var tokenResult = await mp.createCardToken(cardData);
			if(!tokenResult || !tokenResult.id){
				swal('Cartão', 'Nao foi possivel tokenizar o cartao. Confira os dados.', 'error');
				return;
			}
			base.token = tokenResult.id;
			base.installments = parseInt($('#mp_installments').val() || '1', 10);
			base.doc_type = 'CPF';
			base.doc_number = cardData.identificationNumber;
			base.payment_method_id = tokenResult.payment_method_id || null;

			$.post(pathBase()+'carrinho/mp/cartao', {_token: tokenCsrf(), data: base})
				.done(function(res){
					if(res.ok && res.aprovado){
						swal('Sucesso', 'Pagamento aprovado!', 'success')
							.then(function(){ window.location.href = pathBase()+'carrinho/finalizado/'+res.pedido_id; });
					}else if(res.ok){
						swal('Pagamento', 'Status: '+(res.status||'')+' — '+(res.status_detail||''), 'info');
					}else{
						swal('Erro', (res.erro && JSON.stringify(res.erro)) || 'Falha no pagamento', 'error');
					}
				})
				.fail(function(xhr){
					var msg = (xhr.responseJSON && xhr.responseJSON.erro) ? JSON.stringify(xhr.responseJSON.erro) : 'Erro ao processar cartao';
					swal('Erro', msg, 'error');
				});
		}catch(e){
			swal('Cartão', e.message || 'Erro ao tokenizar cartao', 'error');
		}
	}

	function pagarPix(base){
		$.post(pathBase()+'carrinho/mp/pix', {_token: tokenCsrf(), data: base})
			.done(function(res){
				if(!res.ok){
					swal('PIX', res.erro ? JSON.stringify(res.erro) : 'Falha ao gerar PIX', 'error');
					return;
				}
				$('#mp-pix-box').show();
				if(res.qr_code_base64){
					$('#mp-pix-qr').attr('src', 'data:image/png;base64,'+res.qr_code_base64);
				}
				$('#mp-pix-code').text(res.qr_code || '');
				$('#mp-pix-status').text('Aguardando pagamento...');
				$('html,body').animate({scrollTop: $('#mp-pix-box').offset().top - 40}, 400);
				pollPix(res.payment_id, res.pedido_id);
			})
			.fail(function(xhr){
				var msg = (xhr.responseJSON && xhr.responseJSON.erro) ? JSON.stringify(xhr.responseJSON.erro) : 'Erro ao gerar PIX';
				swal('PIX', msg, 'error');
			});
	}

	$('#mp-copy-pix').on('click', function(){
		var t = $('#mp-pix-code').text();
		if(navigator.clipboard){ navigator.clipboard.writeText(t); }
		swal('PIX', 'Codigo copiado!', 'success');
	});

	// Intercepta finalizar para cartao/pix; dinheiro segue fluxo antigo se ja validado
	$(document).on('click', '#finalizar-venda', function(e){
		var forma = getForma();
		if(forma === 'cartao' || forma === 'pix'){
			e.preventDefault();
			e.stopImmediatePropagation();
			if($('#mp_enabled').val() !== '1'){
				swal('Atenção', 'Configure MERCADOPAGO_ACCESS_TOKEN e MERCADOPAGO_PUBLIC_KEY no .env', 'warning');
				return false;
			}
			var endOk = true;
			// reutiliza validacoes basicas se existirem seletores
			if($('input[name="endereco"]').length && !$('input[name="endereco"]:checked').val()){
				swal('Atenção!', 'Por favor selecione a forma de entrega!', 'warning');
				return false;
			}
			var base = coletaBase();
			if(forma === 'pix') pagarPix(base);
			else pagarCartao(base);
			return false;
		}
		// dinheiro / maquineta / pagseguro: finaliza o pedido
		e.preventDefault();
		if($(this).data('loading')) return;
		var payload = coletaBase();
		if(!payload.forma_pagamento){
			swal('Atenção!', 'Por favor selecione a forma de pagamento!', 'warning');
			return;
		}
		if(!payload.endereco_id){
			payload.endereco_id = 'balcao';
		}
		var total = (typeof TOTAL !== 'undefined') ? parseFloat(TOTAL) : 0;
		var trocoN = parseFloat(String(payload.troco||'0').replace(',','.')) || 0;
		if(payload.forma_pagamento === 'dinheiro' && trocoN > 0 && total > 0 && trocoN < total){
			swal('Atenção!', 'Valor do troco deve ser maior que o total do pedido.', 'warning');
			return;
		}
		var btn = $(this);
		btn.data('loading', true).css('opacity', 0.7);
		$.post(pathBase() + 'carrinho/finalizarPedido', { _token: tokenCsrf(), data: payload })
			.done(function(data){
				try{ if(typeof data === 'string') data = JSON.parse(data); }catch(err){ data = null; }
				if(data && data.id){
					window.location.href = pathBase() + 'carrinho/finalizado/' + data.id;
				}else{
					btn.data('loading', false).css('opacity', 1);
					swal('Atenção!', 'Não foi possível finalizar. Verifique o pedido e tente de novo.', 'warning');
				}
			})
			.fail(function(){
				btn.data('loading', false).css('opacity', 1);
				swal('Erro', 'Falha ao finalizar o pedido.', 'error');
			});
	});
})();
