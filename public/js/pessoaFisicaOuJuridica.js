
function pdvUnmaskPlugin($el){
	try{
		if($el.data && $el.data('mask')) $el.unmask();
	}catch(e){}
}

function formatarCpfCnpj(dig){
	dig = String(dig||'').replace(/\D/g,'').substring(0,14);
	if(dig.length <= 11){
		dig = dig.replace(/(\d{3})(\d)/, '$1.$2');
		dig = dig.replace(/(\d{3})(\d)/, '$1.$2');
		dig = dig.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
		return dig;
	}
	dig = dig.replace(/^(\d{2})(\d)/, '$1.$2');
	dig = dig.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
	dig = dig.replace(/\.(\d{3})(\d)/, '.$1/$2');
	dig = dig.replace(/(\d{4})(\d)/, '$1-$2');
	return dig;
}

function aplicarTipoPorDigitos(dig){
	dig = String(dig||'').replace(/\D/g,'');
	var isCnpj = dig.length > 11;
	if(isCnpj){
		$('#pessoaJuridica').prop('checked', true);
		$('#pessoaFisica').prop('checked', false);
		$('#lbl_cpf_cnpj').html('CNPJ *');
		$('#lbl_ie_rg').html('IE');
		$('#btn-consulta-cadastro').css('display', 'inline-block');
	}else{
		$('#pessoaFisica').prop('checked', true);
		$('#pessoaJuridica').prop('checked', false);
		$('#lbl_cpf_cnpj').html('CPF *');
		$('#lbl_ie_rg').html('RG');
		$('#btn-consulta-cadastro').css('display', 'none');
	}
}

$(function () {
	var $doc = $('#cpf_cnpj');
	pdvUnmaskPlugin($doc);
	aplicarTipoPorDigitos($doc.val());
	$doc.off('input.cpfCnpjAuto keyup.cpfCnpjAuto paste.cpfCnpjAuto');
	$doc.on('input.cpfCnpjAuto keyup.cpfCnpjAuto paste.cpfCnpjAuto', function(){
		var $t = $(this);
		pdvUnmaskPlugin($t);
		var dig = String($t.val()||'').replace(/\D/g,'').substring(0,14);
		aplicarTipoPorDigitos(dig);
		var fmt = formatarCpfCnpj(dig);
		if($t.val() !== fmt){
			$t.val(fmt);
		}
	});
});

function pdvDigits(s){
	return String(s||'').replace(/\D/g,'');
}



function setCampoPorRotulo(palavras, val){
	val = String(val||'').trim();
	if(!val) return false;
	var ok = false;
	$('input[type="text"], input:not([type]), textarea').each(function(){
		var $i = $(this);
		var meta = (($i.attr('name')||'')+' '+($i.attr('id')||'')+' '+($i.attr('placeholder')||'')).toLowerCase();
		var lab = ($i.closest('.form-group, .form-group.validated').find('label').first().text()||'').toLowerCase();
		var blob = meta+' '+lab;
		for(var k=0;k<palavras.length;k++){
			if(blob.indexOf(palavras[k]) >= 0){
				this.value = val;
				$i.val(val).trigger('input').trigger('change');
				ok = true;
				break;
			}
		}
	});
	return ok;
}

function preencherCadastroCnpj(info){
	if(!info) return;
	if(Object.prototype.toString.call(info) === '[object Array]'){
		info = info[0] || {};
	}
	var ender = info.ender || info.endereco || info.endereco_completo || {};
	if(Object.prototype.toString.call(ender) === '[object Array]'){
		ender = ender[0] || {};
	}
	var pegar = function(){
		for(var i=0;i<arguments.length;i++){
			var v = arguments[i];
			if(v != null && String(v).trim() !== '' && String(v) !== 'undefined' && String(v) !== 'null'){
				return String(v).trim();
			}
		}
		return '';
	};
	var set = function(sel, val){
		val = pegar(val);
		if(!val) return;
		var $el = $(sel);
		if(!$el.length && sel.charAt(0)==='#'){
			$el = $('[name="'+sel.substring(1)+'"]');
		}
		if($el.length){
			$el.each(function(){
				this.value = val;
				$(this).val(val).trigger('input').trigger('change');
			});
		}
	};

	set('#ie_rg', pegar(info.IE, info.ie, info.ie_rg));
	var razao = pegar(info.xNome, info.razao, info.nome, info.razao_social, info.xFant, info.fantasia, info.nome_fantasia);
	set('#razao_social', razao);
	set('[name="razao_social"]', razao);
	set('#nome_fantasia', razao);
	set('[name="nome_fantasia"]', razao);
	setTimeout(function(){
		var r = ($('#razao_social').val() || '').trim() || razao;
		if(r){
			$('#nome_fantasia, input[name="nome_fantasia"]').each(function(){
				this.value = r;
				$(this).val(r);
			});
		}
	}, 80);

	var tipo = pegar(info.descricao_tipo_de_logradouro, info.tipo_logradouro, ender.xTpLgr, ender.tipo);
	var logradouro = pegar(
		info.xLgr, ender.xLgr, ender.logradouro,
		info.logradouro, info.rua, info.endereco,
		ender.xEnd, info.xEnd
	);
	if(tipo && logradouro && logradouro.toUpperCase().indexOf(tipo.toUpperCase()) !== 0){
		logradouro = (tipo+' '+logradouro).replace(/\s+/g,' ').trim();
	}
	var compl = pegar(info.complemento, ender.xCpl, info.xCpl, ender.complemento);
	if(compl && logradouro.toUpperCase().indexOf(compl.toUpperCase()) < 0){
		logradouro = (logradouro+(logradouro?' - ':'')+compl).trim();
	}

	set('#rua', logradouro);
	set('[name="rua"]', logradouro);
	set('#endereco', logradouro);
	set('[name="endereco"]', logradouro);
	setCampoPorRotulo(['rua','logradouro','endereço','endereco'], logradouro);

	var numero = pegar(info.nro, ender.nro, info.numero, ender.numero, info.xNum, ender.xNum, info.nr, ender.nr);
	if(!numero && logradouro){
		var mNum = String(logradouro).match(/(?:n[uú]mero|n[ºo°]|\,)\s*([0-9]+[A-Za-z\-]*)/i);
		if(!mNum) mNum = String(logradouro).match(/\s([0-9]{1,6}[A-Za-z]?)\s*$/);
		if(mNum) numero = mNum[1];
	}
	if(!numero || numero === '0' || numero === '00') numero = 'S/N';
	set('#numero', numero);
	set('[name="numero"]', numero);
	setTimeout(function(){
		var n = numero;
		$('#numero, input[name="numero"]').each(function(){
			this.value = n;
			$(this).val(n).trigger('change');
		});
	}, 80);
	set('#bairro', pegar(info.xBairro, ender.xBairro, info.bairro, ender.bairro));
	set('[name="bairro"]', pegar(info.xBairro, ender.xBairro, info.bairro, ender.bairro));

	var cep = pegar(info.CEP, ender.CEP, info.cep, ender.cep).replace(/\D/g,'');
	if(cep.length >= 8){
		var cepFmt = cep.substring(0,5)+'-'+cep.substring(5,8);
		set('#cep', cepFmt);
		set('[name="cep"]', cepFmt);
	}

	var mun = pegar(info.xMun, ender.xMun, info.municipio, info.cidade, ender.municipio);
	var ufMun = pegar(info.UF, ender.UF, info.uf, ender.uf, $('#sigla_uf').val());
	if(ufMun) set('#sigla_uf', ufMun);
	if(mun){
		findNomeCidade(mun, function(res){
			try{
				var jsCidade = (typeof res === 'string') ? JSON.parse(res) : res;
				if(jsCidade && jsCidade.id){
					$('#kt_select2_1, select[name="cidade"]').val(String(jsCidade.id)).trigger('change');
				}else{
					var alvo = String(mun).toUpperCase();
					$('select[name="cidade"] option').each(function(){
						var txt = ($(this).text()||'').toUpperCase();
						if(txt.indexOf(alvo) >= 0){
							$('select[name="cidade"], #kt_select2_1').val($(this).val()).trigger('change');
							return false;
						}
					});
				}
			}catch(e){}
		});
	}
	if(info.email) set('#email', info.email);
	if(info.telefone) set('[name="telefone"]', info.telefone);

	var ruaAgora = pegar($('#rua').val(), $('[name="rua"]').val());
	if(!ruaAgora && cep.length >= 8){
		completarRuaPorCep(cep);
	}
	if(!ruaAgora && !window._cnpjRuaTried){
		window._cnpjRuaTried = true;
		consultaPublicaCnpj(pdvDigits($('#cpf_cnpj').val()));
	}
}

function completarRuaPorCep(cep){
	cep = String(cep||'').replace(/\D/g,'');
	if(cep.length < 8) return;
	$.getJSON('https://viacep.com.br/ws/'+cep+'/json/').done(function(d){
		if(!d || d.erro) return;
		var rua = pegarSafe(d.logradouro);
		if(rua){
			$('#rua, [name="rua"], #endereco, [name="endereco"]').val(rua).trigger('change');
			setCampoPorRotulo(['rua','logradouro','endereço','endereco'], rua);
		}
		if(d.bairro){ $('#bairro, [name="bairro"]').val(d.bairro); }
		var numNow = ($('#numero').val() || $('[name="numero"]').val() || '').trim();
		if(!numNow){
			$('#numero, [name="numero"]').val('S/N').trigger('change');
		}
	});
}
function pegarSafe(v){
	return (v==null)?'':String(v).trim();
}

function consultaCadastro() {
	window._cnpjRuaTried = false;
	let cnpj = pdvDigits($('#cpf_cnpj').val());
	let uf = ($('#sigla_uf').val() || '').toString();
	if (uf === '--' || uf === '') uf = 'SC';

	if (cnpj.length !== 14) {
		if(typeof swal === 'function'){
			swal("Atenção", "Informe um CNPJ válido com 14 dígitos.", "warning");
		}
		return;
	}

	$('#btn-consulta-cadastro').addClass('spinner');

	$.ajax({
		type: 'GET',
		data: { cnpj: cnpj, uf: uf },
		url: (typeof path !== 'undefined' ? path : '/') + 'nf/consultaCadastro',
		dataType: 'json',
		success: function (e) {
			$('#btn-consulta-cadastro').removeClass('spinner');
			try{
				if (typeof e === 'string') e = JSON.parse(e);
			}catch(err){}
			var info = null;
			if (e && e.infCons && e.infCons.infCad) info = e.infCons.infCad;
			else if (e && e.infCad) info = e.infCad;
			else if (e && e.ok && e.dados) info = e.dados;
			if (info) {
				preencherCadastroCnpj(info);
			} else {
				consultaPublicaCnpj(cnpj);
			}
		},
		error: function () {
			consultaPublicaCnpj(cnpj);
		}
	});
}

function consultaPublicaCnpj(cnpj){
	$.ajax({
		type: 'GET',
		url: (typeof path !== 'undefined' ? path : '/') + 'clientes/consultaCnpj',
		data: { cnpj: cnpj },
		dataType: 'json',
		success: function(data){
			$('#btn-consulta-cadastro').removeClass('spinner');
			if(data && data.ok && data.dados){
				preencherCadastroCnpj(data.dados);
			}else{
				consultaAlternativa(cnpj, function(alt){
					$('#btn-consulta-cadastro').removeClass('spinner');
					if(!alt){
						if(typeof swal === 'function'){
							swal("Alerta", "Nenhum retorno encontrado para este CNPJ. Informe manualmente.", "warning");
						}
					}else{
						preencherCadastroCnpj(alt);
					}
				});
			}
		},
		error: function(){
			consultaAlternativa(cnpj, function(alt){
				$('#btn-consulta-cadastro').removeClass('spinner');
				if(!alt){
					if(typeof swal === 'function'){
						swal("Alerta", "Nenhum retorno encontrado para este CNPJ. Informe manualmente.", "warning");
					}
				}else{
					preencherCadastroCnpj(alt);
				}
			});
		}
	});
}

function consultaAlternativa(cnpj, call){
	cnpj = pdvDigits(cnpj);
	$.ajax({
		url: 'https://brasilapi.com.br/api/cnpj/v1/'+cnpj,
		type: 'GET',
		dataType: 'json',
		success: function(data){
			if(!data || data.razao_social === undefined && !data.nome){
				call(false); return;
			}
			call({
				razao: data.razao_social || data.nome,
				fantasia: data.nome_fantasia || data.razao_social,
				logradouro: data.logradouro,
				numero: data.numero,
				bairro: data.bairro,
				cep: data.cep,
				municipio: data.municipio,
				email: data.email,
				telefone: data.ddd_telefone_1 || data.telefone
			});
		},
		error: function(){
			$.ajax({
				url: 'https://www.receitaws.com.br/v1/cnpj/'+cnpj,
				type: 'GET',
				crossDomain: true,
				dataType: 'jsonp',
				success: function(data){
					if(!data || data.status == "ERROR"){
						call(false);
					}else{
						call(data);
					}
				},
				error: function(){ call(false); }
			});
		}
	});
}

function findNomeCidade(nomeCidade, call) {
	$.get((typeof path !== 'undefined' ? path : '/') + 'cidades/findNome/' + encodeURIComponent(nomeCidade))
	.done(function(success){ call(success); })
	.fail(function(err){ call(err); });
}
