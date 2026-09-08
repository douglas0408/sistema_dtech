
(function(){
	function csrf(){
		var t = document.getElementById('_token');
		return t ? t.value : '';
	}
	function pathBase(){
		if(typeof path !== 'undefined' && path) return path;
		return window.location.protocol + '//' + window.location.host + '/';
	}
	// classes novas -> eventos do entrega.js antigo usam #op-balcao etc (mesmos ids)
	$(document).on('click', '#op-balcao, #op-entrega', function(){
		$('#op-balcao, #op-entrega').removeClass('active');
		$(this).addClass('active');
	});
	$(document).on('click', '.addr-card', function(){
		$('.addr-card').removeClass('active');
		$(this).addClass('active');
		var id = $(this).data('id');
		if(typeof set_endereco === 'function') set_endereco(id);
		else window.enderecoSelecionado = id;
	});

	$('#btn-ir-pagamento').on('click', function(){
		var endId = window.enderecoSelecionado || (typeof enderecoSelecionado !== 'undefined' ? enderecoSelecionado : null);
		if(!endId){
			var modo = $('#entrega_modo').val();
			if(modo === 'balcao') endId = 'balcao';
		}
		if(!endId && $('#op-balcao').hasClass('active')) endId = 'balcao';
		if(!endId){
			if(typeof swal === 'function') swal('Atenção!', 'Selecione retirar no balcão ou um endereço.', 'warning');
			else alert('Selecione retirar no balcão ou um endereço.');
			return;
		}
		var tel = String($('#telefone').val()||'');
		if(tel.replace(/\D/g,'').length < 10){
			if(typeof swal === 'function') swal('Atenção!', 'Informe o telefone com DDD.', 'warning');
			else alert('Informe o telefone com DDD.');
			return;
		}
		var payload = {
			endereco_id: endId,
			telefone: tel,
			observacao: $('#observacao').val()||'',
			valor_entrega: (typeof VALORENTREGA !== 'undefined') ? VALORENTREGA : 0,
			desconto: (typeof DESCONTO !== 'undefined') ? DESCONTO : 0,
			cupom: $('#cupom').val()||'',
			pedido_id: $('#pedido_id').val()
		};
		var btn = $(this);
		btn.prop('disabled', true).text('Aguarde...');
		$.ajax({
			url: pathBase() + 'carrinho/salvarEntrega',
			method: 'POST',
			data: { _token: csrf(), data: payload },
			success: function(res){
				if(res && res.ok && res.redirect){
					window.location.href = res.redirect;
				}else{
					btn.prop('disabled', false).text('Continuar para pagamento →');
					alert((res && res.msg) || 'Não foi possível continuar.');
				}
			},
			error: function(xhr){
				btn.prop('disabled', false).text('Continuar para pagamento →');
				var msg = 'Erro ao salvar entrega.';
				try{ msg = xhr.responseJSON.msg || msg; }catch(e){}
				if(typeof swal === 'function') swal('Erro', msg, 'error');
				else alert(msg);
			}
		});
	});
})();
