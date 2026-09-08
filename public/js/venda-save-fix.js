
(function(){
	function base(){
		if(typeof path !== 'undefined' && path) return path;
		return '/';
	}
	function irLista(){
		window.location.href = base() + 'vendas/lista';
	}
	function parseResp(t){
		if(t && typeof t === 'object') return t;
		if(typeof t !== 'string') return {};
		try{ return JSON.parse(t); }catch(e){}
		var m = String(t).match(/\{[\s\S]*\}/);
		if(m){ try{ return JSON.parse(m[0]); }catch(e){} }
		return { raw: t };
	}
	function faturaOk(){
		if(typeof FATURA !== 'undefined' && FATURA.length) return true;
		if(typeof garantirFaturaBasica === 'function'){
			try{ garantirFaturaBasica(); }catch(e){}
		}
		if(typeof FATURA !== 'undefined' && FATURA.length) return true;
		var now = new Date();
		var data = ('0'+now.getDate()).slice(-2)+'/'+('0'+(now.getMonth()+1)).slice(-2)+'/'+now.getFullYear();
		var total = (typeof TOTAL !== 'undefined') ? TOTAL : 0;
		if(typeof FATURA !== 'undefined'){
			FATURA.push({ data: data, valor: String(total).replace('.', ','), numero: 1 });
			return true;
		}
		return false;
	}
	function payload(){
		var transp = $('#kt_select2_2').val();
		if(transp === 'null' || transp === '' || transp == null) transp = null;
		return {
			cliente: CLIENTE ? parseInt(CLIENTE.id,10) : null,
			transportadora: transp,
			formaPagamento: $('#formaPagamento').val(),
			tipoPagamento: $('#tipoPagamento').val(),
			naturezaOp: parseInt($('#natureza').val(),10),
			frete: $('#frete').val() || '9',
			placaVeiculo: $('#placa').val() || '',
			ufPlaca: $('#uf_placa').val() || '',
			valorFrete: $('#valor_frete').val() || '0',
			itens: (typeof ITENS !== 'undefined' ? ITENS : []),
			fatura: (typeof FATURA !== 'undefined' ? FATURA : []),
			volume: {
				especie: $('#especie').val() || '',
				numeracaoVol: $('#numeracaoVol').val() || '',
				qtdVol: $('#qtdVol').val() || '',
				pesoL: $('#pesoL').val() || '',
				pesoB: $('#pesoB').val() || ''
			},
			receberContas: (typeof receberContas !== 'undefined' ? receberContas : []),
			total: (typeof TOTAL !== 'undefined' ? TOTAL : 0),
			observacao: $('#obs').val() || '',
			desconto: $('#desconto').val() || 0,
			bandeira_cartao: $('#bandeira_cartao').val() || '99',
			cAut_cartao: $('#cAut_cartao').val() || '',
			cnpj_cartao: $('#cnpj_cartao').val() || '',
			descricao_pag_outros: $('#descricao_pag_outros').val() || ''
		};
	}
	function postar(url, depois){
		if(!CLIENTE){ alert('Selecione o cliente.'); return; }
		if(typeof ITENS === 'undefined' || !ITENS.length){ alert('Inclua ao menos um item.'); return; }
		faturaOk();
		$.ajax({
			type: 'POST',
			url: base() + url,
			data: { venda: payload(), _token: $('#_token').val() },
			dataType: 'text',
			success: function(resp){
				var j = parseResp(resp);
				if(j && j.ok === false){
					alert(j.erro || 'Não foi possível salvar.');
					return;
				}
				depois(j);
			},
			error: function(xhr){
				var msg = 'Falha ao salvar.';
				if(xhr && xhr.responseText){
					msg = String(xhr.responseText).replace(/<[^>]+>/g,' ').replace(/\s+/g,' ').trim().substring(0,280);
				}
				alert(msg);
			}
		});
	}

	window.salvarVenda = function(){
		postar('vendas/salvar', function(){
			alert('Venda salva.');
			irLista();
		});
	};
	window.salvarOrcamento = function(){
		postar('orcamentoVenda/salvar', function(j){
			var id = j && j.id ? j.id : null;
			if(id && confirm('Orçamento salvo. Deseja imprimir?')){
				window.open(base() + 'orcamentoVenda/imprimir/' + id, '_blank');
			}else{
				alert('Orçamento salvo.');
			}
			irLista();
		});
	};

	$(function(){
		$('#salvar-venda, #salvar-orcamento').removeClass('disabled');
		$(document).off('click.dtechSave').on('click.dtechSave', '#salvar-venda', function(e){
			e.preventDefault();
			e.stopImmediatePropagation();
			window.salvarVenda();
			return false;
		});
		$(document).off('click.dtechOrc').on('click.dtechOrc', '#salvar-orcamento', function(e){
			e.preventDefault();
			e.stopImmediatePropagation();
			window.salvarOrcamento();
			return false;
		});
	});
})();
