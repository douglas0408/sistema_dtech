
/**
 * Forma de entrega: Balcão x Endereço + validação automática de CEP (ViaCEP)
 */
(function(){
	var mapInstance = null;
	var mapMarker = null;
	var mapReady = false;
	var cepValido = false;
	var cepTimer = null;
	var ultimoCepBuscado = '';

	function pathBase(){
		return window.location.protocol + '//' + window.location.host + '/';
	}
	function onlyDigits(v){ return String(v||'').replace(/\D/g,''); }

	function setCepStatus(tipo, msg){
		var $s = $('#cep-status');
		$s.removeClass('cep-ok cep-erro cep-load');
		if(tipo) $s.addClass(tipo);
		$s.text(msg || '');
		var $cep = $('#cep');
		$cep.removeClass('is-cep-ok is-cep-erro');
		if(tipo === 'cep-ok') $cep.addClass('is-cep-ok');
		if(tipo === 'cep-erro') $cep.addClass('is-cep-erro');
	}

	function setModo(modo){
		$('#entrega_modo').val(modo);
		$('#op-balcao, #op-entrega').removeClass('active');
		$('.addr-card').removeClass('active');
		if(modo === 'balcao'){
			$('#op-balcao').addClass('active');
			$('#panel-entrega').removeClass('show');
			$('#form-novo-endereco').hide();
			if(typeof set_endereco === 'function'){
				set_endereco('balcao');
			}else{
				window.enderecoSelecionado = 'balcao';
				if(typeof ENTREGA !== 'undefined') ENTREGA = false;
				if(typeof VALORENTREGA !== 'undefined') VALORENTREGA = 0;
				if(typeof TOTAL !== 'undefined'){
					$('#total').html('R$ '+parseFloat(TOTAL).toFixed(2));
				}
				$('#acrescimo-entrega').hide();
			}
		}else{
			$('#op-entrega').addClass('active');
			$('#panel-entrega').addClass('show');
		}
	}

	$(document).on('click', '#op-balcao', function(e){
		e.preventDefault();
		e.stopPropagation();
		setModo('balcao');
		return false;
	});
	$(document).on('click', '#op-entrega', function(e){
		e.preventDefault();
		e.stopPropagation();
		setModo('entrega');
		var tem = String($('#panel-entrega').data('tem-endereco') || '0') === '1';
		if(tem){
			$('#form-novo-endereco').hide();
			$('#btn-add-endereco').show();
		}else{
			$('#form-novo-endereco').show();
			$('#btn-add-endereco').hide();
		}
		return false;
	});

	$(document).on('click', '#btn-add-endereco', function(){
		$('#form-novo-endereco').slideDown(150);
		$(this).hide();
		$('html,body').animate({scrollTop: $('#form-novo-endereco').offset().top - 40}, 300);
		setTimeout(function(){ $('#cep').focus(); }, 200);
	});

	$(document).on('keydown', '#op-balcao, #op-entrega', function(e){
		if(e.key === 'Enter' || e.key === ' '){
			e.preventDefault();
			$(this).click();
		}
	});

	$(document).on('click', '.addr-card', function(){
		var id = $(this).data('id');
		$('.addr-card').removeClass('active');
		$(this).addClass('active');
		$('#op-entrega').addClass('active');
		$('#op-balcao').removeClass('active');
		$('#entrega_modo').val('entrega');
		if(typeof set_endereco === 'function'){
			set_endereco(id);
		}
	});

	// ===== Validação automática de CEP =====
	function formatCepInput(el){
		var d = onlyDigits(el.value).slice(0, 8);
		if(d.length > 5){
			el.value = d.slice(0,5) + '-' + d.slice(5);
		}else{
			el.value = d;
		}
		return d;
	}

	function buscarCep(cep){
		if(cep.length !== 8){
			cepValido = false;
			setCepStatus('cep-erro', 'CEP deve ter 8 digitos');
			validaFormEndereco();
			return;
		}
		if(cep === ultimoCepBuscado && cepValido){
			return;
		}
		ultimoCepBuscado = cep;
		cepValido = false;
		setCepStatus('cep-load', 'Validando CEP...');
		validaFormEndereco();

		$.ajax({
			url: 'https://viacep.com.br/ws/' + cep + '/json/',
			method: 'GET',
			dataType: 'json',
			timeout: 8000
		}).done(function(data){
			if(!data || data.erro){
				cepValido = false;
				setCepStatus('cep-erro', 'CEP nao encontrado. Verifique o numero.');
				validaFormEndereco();
				return;
			}
			cepValido = true;
			var local = [data.localidade, data.uf].filter(Boolean).join('/');
			setCepStatus('cep-ok', 'CEP valido' + (local ? ' — ' + local : ''));

			if(data.logradouro && !$('#rua').val()){
				$('#rua').val(data.logradouro);
			}else if(data.logradouro){
				$('#rua').val(data.logradouro);
			}
			if(data.bairro){
				var $b = $('#bairro');
				if($b.is('select')){
					var alvo = String(data.bairro).toLowerCase();
					$b.find('option').each(function(){
						if($(this).text().toLowerCase().indexOf(alvo) >= 0){
							$b.val($(this).val());
							return false;
						}
					});
				}else{
					$b.val(data.bairro);
				}
			}
			// cidade/uf em data attributes para referencia
			$('#cep').attr('data-cidade', data.localidade || '');
			$('#cep').attr('data-uf', data.uf || '');

			geocodeEndereco(
				[(data.logradouro||''), (data.bairro||''), (data.localidade||''), (data.uf||''), 'Brasil'].filter(Boolean).join(', ')
			);
			validaFormEndereco();
			$('#numero').focus();
		}).fail(function(){
			cepValido = false;
			setCepStatus('cep-erro', 'Nao foi possivel validar o CEP. Tente novamente.');
			validaFormEndereco();
		});
	}

	$(document).on('input', '#cep', function(){
		var d = formatCepInput(this);
		cepValido = false;
		ultimoCepBuscado = '';
		if(d.length === 0){
			setCepStatus('', '');
			validaFormEndereco();
			return;
		}
		if(d.length < 8){
			setCepStatus('cep-load', 'Digite o CEP completo ('+d.length+'/8)');
			validaFormEndereco();
			return;
		}
		clearTimeout(cepTimer);
		cepTimer = setTimeout(function(){ buscarCep(d); }, 350);
	});

	$(document).on('blur', '#cep', function(){
		var d = onlyDigits(this.value);
		if(d.length === 8){
			buscarCep(d);
		}else if(d.length > 0){
			cepValido = false;
			setCepStatus('cep-erro', 'CEP incompleto');
			validaFormEndereco();
		}
	});

	function geocodeEndereco(enderecoStr){
		if(typeof google === 'undefined' || !google.maps || !google.maps.Geocoder){
			return;
		}
		var geocoder = new google.maps.Geocoder();
		geocoder.geocode({ address: enderecoStr }, function(results, status){
			if(status === 'OK' && results[0]){
				var loc = results[0].geometry.location;
				$('#lat').val(loc.lat());
				$('#lng').val(loc.lng());
				if(mapReady && mapMarker && mapInstance){
					mapMarker.setPosition(loc);
					mapInstance.setCenter(loc);
				}
			}
		});
	}

	$('#toggle-mapa').on('click', function(){
		var $box = $('#map-box');
		$box.toggleClass('show');
		if($box.hasClass('show')){
			initMapaEntrega();
		}
	});

	function initMapaEntrega(){
		if(typeof google === 'undefined' || !google.maps){
			console.log('Google Maps nao carregado');
			return;
		}
		var lat = parseFloat($('#lat').val()) || parseFloat($('#lat_padrao').val()) || -27.36;
		var lng = parseFloat($('#lng').val()) || parseFloat($('#lng_padrao').val()) || -48.55;
		var pos = { lat: lat, lng: lng };
		if(!mapInstance){
			mapInstance = new google.maps.Map(document.getElementById('map'), {
				center: pos,
				zoom: 16,
				mapTypeControl: false,
				streetViewControl: false
			});
			mapMarker = new google.maps.Marker({
				position: pos,
				map: mapInstance,
				draggable: true
			});
			mapMarker.addListener('dragend', function(e){
				$('#lat').val(e.latLng.lat());
				$('#lng').val(e.latLng.lng());
			});
			mapReady = true;
		}else{
			mapMarker.setPosition(pos);
			mapInstance.setCenter(pos);
			google.maps.event.trigger(mapInstance, 'resize');
		}
	}

	function validaFormEndereco(){
		var rua = ($('#rua').val()||'').trim();
		var numero = ($('#numero').val()||'').trim();
		var bairro = ($('#bairro').val()||'').trim();
		var ref = ($('#referencia').val()||'').trim();
		var cep = onlyDigits($('#cep').val());
		var ok = cep.length === 8 && cepValido
			&& rua.length > 0 && numero.length > 0
			&& bairro.length > 0 && ref.length > 0;
		$('#salvar_endereco').prop('disabled', !ok);
		return ok;
	}
	$(document).on('input change', '#rua, #numero, #bairro, #referencia, #cep', validaFormEndereco);
	$(function(){ validaFormEndereco(); });

	$('#salvar_endereco').on('click', function(){
		var cep = onlyDigits($('#cep').val());
		if(cep.length !== 8 || !cepValido){
			swal('CEP', 'Informe um CEP valido antes de salvar o endereco.', 'warning');
			$('#cep').focus();
			return;
		}
		if(!validaFormEndereco()){
			swal('Atenção', 'Preencha CEP, rua, número, bairro e referência.', 'warning');
			return;
		}
		var payload = {
			cliente_id: $('#cliente_id').val(),
			rua: $('#rua').val(),
			numero: $('#numero').val(),
			bairro: $('#bairro').val(),
			referencia: $('#referencia').val(),
			cep: cep,
			latitude: $('#lat').val() || '',
			longitude: $('#lng').val() || ''
		};
		$.post(pathBase()+'enderecoDelivery/save', {
			_token: $('#_token').val(),
			data: payload
		}).done(function(res){
			var data = (typeof res === 'string') ? JSON.parse(res) : res;
			if(!data || !data.id){
				swal('Erro', 'Nao foi possivel salvar o endereco.', 'error');
				return;
			}
			var cepFmt = cep.slice(0,5)+'-'+cep.slice(5);
			var html = '<div class="addr-card active" data-id="'+data.id+'" id="endereco_select_'+data.id+'">'+
				'<p class="rua">'+payload.rua+', '+payload.numero+'</p>'+
				'<p class="comp">'+(payload.bairro||'')+' · CEP '+cepFmt+'</p>'+
				'<p class="ref">Ref: '+payload.referencia+'</p></div>';
			if($('#lista-enderecos').length){
				$('#lista-enderecos .addr-card').removeClass('active');
				$('#lista-enderecos').append(html);
			}else{
				$('#panel-entrega').prepend('<p style="font-weight:800;font-size:14px;margin:0 0 8px;">Seus endereços</p><div class="addr-list" id="lista-enderecos">'+html+'</div>');
			}
			$('#cep,#rua,#numero,#referencia').val('');
			if(!$('#bairro').is('select')) $('#bairro').val('');
			else $('#bairro').val('');
			cepValido = false;
			ultimoCepBuscado = '';
			setCepStatus('', '');
			validaFormEndereco();
			if(typeof set_endereco === 'function'){
				set_endereco(data.id);
			}
			$('#form-novo-endereco').slideUp(150);
			$('#btn-add-endereco').show();
			$('#panel-entrega').data('tem-endereco', '1');
			swal('Sucesso', 'Endereco salvo e selecionado!', 'success');
		}).fail(function(){
			swal('Erro', 'Falha ao salvar endereco.', 'error');
		});
	});
})();

$(function(){
	var tem = String($('#panel-entrega').data('tem-endereco') || '0') === '1';
	if(tem){
		$('#form-novo-endereco').hide();
		$('#btn-add-endereco').show();
	}else{
		$('#form-novo-endereco').show();
		$('#btn-add-endereco').hide();
	}
});
