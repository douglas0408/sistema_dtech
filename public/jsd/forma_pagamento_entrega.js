
/**
 * Forma de entrega: Balcão x Endereço + CEP (ViaCEP) + mapa opcional
 */
(function(){
	var mapInstance = null;
	var mapMarker = null;
	var mapReady = false;

	function pathBase(){
		return window.location.protocol + '//' + window.location.host + '/';
	}

	function setModo(modo){
		$('#entrega_modo').val(modo);
		$('#op-balcao, #op-entrega').removeClass('active');
		$('.we-op').removeClass('active');
		$('.addr-card').removeClass('active');
		if(modo === 'balcao'){
			$('#op-balcao').addClass('active');
			$('#panel-entrega').removeClass('show').hide();
			$('#panel-entrega').removeClass('show');
			$('#form-novo-endereco').hide();
			if(typeof set_endereco === 'function'){
				set_endereco('balcao');
			}else{
				// fallback
				window.enderecoSelecionado = 'balcao';
			if(typeof enderecoSelecionado !== 'undefined'){ enderecoSelecionado = 'balcao'; }
				if(typeof ENTREGA !== 'undefined') ENTREGA = false;
				if(typeof VALORENTREGA !== 'undefined') VALORENTREGA = 0;
				if(typeof TOTAL !== 'undefined'){
					$('#total').html('R$ '+parseFloat(TOTAL).toFixed(2));
				}
				$('#acrescimo-entrega').hide();
			}
		}else{
			$('#op-entrega').addClass('active');
			$('#panel-entrega').addClass('show').show();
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
		// Se ja tem endereco, mantem formulario oculto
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
		$('#form-novo-endereco').show();
		$(this).hide();
		/* scroll suave desativado para manter form inteiro visivel */
	});

	// teclado acessível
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
			$('#panel-entrega').addClass('show').show();
		$('#op-balcao').removeClass('active');
		$('#entrega_modo').val('entrega');
		if(typeof set_endereco === 'function'){
			set_endereco(id);
		}
	});

	// CEP mask + ViaCEP
	function onlyDigits(v){ return String(v||'').replace(/\D/g,''); }

	$('#cep').on('input', function(){
		var d = onlyDigits(this.value);
		if(d.length > 5){
			this.value = d.slice(0,5)+'-'+d.slice(5,8);
		}else{
			this.value = d;
		}
		if(d.length === 8){
			buscarCep(d);
		}
	});

	function buscarCep(cep){
		$('#cep-status').css('color','#3699FF').text('Buscando CEP...');
		$.getJSON('https://viacep.com.br/ws/'+cep+'/json/')
			.done(function(data){
				if(data.erro){
					$('#cep-status').css('color','#F64E60').text('CEP nao encontrado');
					return;
				}
				$('#cep-status').css('color','#0BB783').text('CEP encontrado');
				if(data.logradouro) $('#rua').val(data.logradouro);
				if(data.bairro){
					var $b = $('#bairro');
					if($b.is('select')){
						// tenta casar opção pelo nome
						var found = false;
						$b.find('option').each(function(){
							var t = $(this).text().toLowerCase();
							if(t.indexOf(String(data.bairro).toLowerCase()) >= 0){
								$b.val($(this).val());
								found = true;
								return false;
							}
						});
						if(!found){
							// se nao usa lista, nao sobrescreve select
						}
					}else{
						$b.val(data.bairro);
					}
				}
				// geocode para lat/lng
				geocodeEndereco(
					(data.logradouro||'')+', '+(data.bairro||'')+', '+(data.localidade||'')+', '+(data.uf||'')+', Brasil'
				);
			})
			.fail(function(){
				$('#cep-status').css('color','#F64E60').text('Erro ao consultar CEP');
			});
	}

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
				if(mapReady){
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
		var ok = rua.length > 0 && numero.length > 0 && bairro.length > 0 && ref.length > 0;
		$('#salvar_endereco').prop('disabled', !ok);
		return ok;
	}
	$(document).on('input change', '#rua, #numero, #bairro, #referencia, #cep', validaFormEndereco);
	$(function(){ validaFormEndereco(); });

	$('#salvar_endereco').on('click', function(){
		if(!validaFormEndereco()){
			swal('Atenção', 'Preencha rua, número, bairro e referência.', 'warning');
			return;
		}
		var payload = {
			cliente_id: $('#cliente_id').val(),
			rua: $('#rua').val(),
			numero: $('#numero').val(),
			bairro: $('#bairro').val(),
			referencia: $('#referencia').val(),
			cep: onlyDigits($('#cep').val()),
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
			// adiciona card na lista
			var html = '<div class="addr-card active" data-id="'+data.id+'" id="endereco_select_'+data.id+'">'+
				'<p class="rua">'+payload.rua+', '+payload.numero+'</p>'+
				'<p class="comp">'+(payload.bairro||'')+(payload.cep ? ' · CEP '+payload.cep : '')+'</p>'+
				'<p class="ref">Ref: '+payload.referencia+'</p></div>';
			if($('#lista-enderecos').length){
				$('#lista-enderecos .addr-card').removeClass('active');
				$('#lista-enderecos').append(html);
			}else{
				$('#panel-entrega').prepend('<p style="font-weight:800;font-size:14px;margin:0 0 8px;">Seus endereços</p><div class="addr-list" id="lista-enderecos">'+html+'</div>');
			}
			// limpa form
			$('#cep,#rua,#numero,#referencia').val('');
			if(!$('#bairro').is('select')) $('#bairro').val('');
			else $('#bairro').val('');
			$('#cep-status').text('');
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
