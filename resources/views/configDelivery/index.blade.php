@extends('default.layout')
@section('content')

<style>
	.section-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		padding: 24px;
		margin-bottom: 24px;
	}
	.section-title {
		font-size: 14px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.8px;
		color: #181C32;
		margin-bottom: 18px;
		padding-bottom: 10px;
		border-bottom: 2px solid #3699FF;
	}
	.form-group label {
		font-weight: 600;
		font-size: 12px;
		color: #3F4254;
		text-transform: uppercase;
		letter-spacing: 0.3px;
	}
	.form-control {
		border: 1.5px solid #B5B5C3 !important;
		border-radius: 8px !important;
		height: 42px;
		font-size: 14px;
	}
	textarea.form-control {
		height: auto !important;
	}
	.form-control:focus {
		border-color: #3699FF !important;
		box-shadow: 0 0 0 3px rgba(54,153,255,0.15) !important;
	}
	.page-title {
		font-size: 20px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">

		<form method="post" action="/configDelivery/save" enctype="multipart/form-data">
			<input type="hidden" name="id" value="{{{ isset($config->id) ? $config->id : 0 }}}">
			@csrf

			<div class="d-flex justify-content-between align-items-center mb-4">
				<div>
					<h3 class="page-title mb-1">
						{{{ isset($config) ? "Editar" : "Cadastrar" }}} Configuração de Delivery
					</h3>
					<small class="text-muted">Parâmetros gerais do módulo delivery</small>
				</div>
			</div>

			{{-- REDES SOCIAIS --}}
			<div class="section-card">
				<div class="section-title">Redes Sociais</div>
				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Link do Facebook</label>
						<input id="link_face" type="text" class="form-control @if($errors->has('link_face')) is-invalid @endif" name="link_face" value="{{{ isset($config) ? $config->link_face : old('link_face') }}}">
						@if($errors->has('link_face'))
						<div class="invalid-feedback">{{ $errors->first('link_face') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Link do Twitter</label>
						<input id="link_twiteer" type="text" class="form-control @if($errors->has('link_twiteer')) is-invalid @endif" name="link_twiteer" value="{{{ isset($config) ? $config->link_twiteer : old('link_twiteer') }}}">
						@if($errors->has('link_twiteer'))
						<div class="invalid-feedback">{{ $errors->first('link_twiteer') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Link do Google</label>
						<input id="link_google" type="text" class="form-control @if($errors->has('link_google')) is-invalid @endif" name="link_google" value="{{{ isset($config) ? $config->link_google : old('link_google') }}}">
						@if($errors->has('link_google'))
						<div class="invalid-feedback">{{ $errors->first('link_google') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Link do Instagram</label>
						<input id="link_instagram" type="text" class="form-control @if($errors->has('link_instagram')) is-invalid @endif" name="link_instagram" value="{{{ isset($config) ? $config->link_instagram : old('link_instagram') }}}">
						@if($errors->has('link_instagram'))
						<div class="invalid-feedback">{{ $errors->first('link_instagram') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- DADOS GERAIS --}}
			<div class="section-card">
				<div class="section-title">Dados Gerais</div>
				<div class="row">
					<div class="form-group validated col-sm-8 col-lg-8">
						<label>Endereço</label>
						<input id="endereco" type="text" class="form-control @if($errors->has('endereco')) is-invalid @endif" name="endereco" value="{{{ isset($config) ? $config->endereco : old('endereco') }}}">
						@if($errors->has('endereco'))
						<div class="invalid-feedback">{{ $errors->first('endereco') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Telefone</label>
						<input id="telefone" type="text" class="form-control @if($errors->has('telefone')) is-invalid @endif" name="telefone" value="{{{ isset($config) ? $config->telefone : old('telefone') }}}">
						@if($errors->has('telefone'))
						<div class="invalid-feedback">{{ $errors->first('telefone') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Nome Exibição WEB</label>
						<input id="nome_exibicao_web" type="text" class="form-control @if($errors->has('nome_exibicao_web')) is-invalid @endif" name="nome_exibicao_web" value="{{{ isset($config) ? $config->nome_exibicao_web : old('nome_exibicao_web') }}}">
						@if($errors->has('nome_exibicao_web'))
						<div class="invalid-feedback">{{ $errors->first('nome_exibicao_web') }}</div>
						@endif
						<small class="text-danger">Utilize duas palavras</small>
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Tempo para Cancelamento (HH:mm)</label>
						<input id="tempo_maximo_cancelamento" type="text" class="form-control @if($errors->has('tempo_maximo_cancelamento')) is-invalid @endif" name="tempo_maximo_cancelamento" value="{{{ isset($config) ? $config->tempo_maximo_cancelamento : old('tempo_maximo_cancelamento') }}}">
						@if($errors->has('tempo_maximo_cancelamento'))
						<div class="invalid-feedback">{{ $errors->first('tempo_maximo_cancelamento') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- ENTREGA --}}
			<div class="section-card">
				<div class="section-title">Entrega</div>
				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Tempo Médio de Entrega</label>
						<input id="tempo_medio_entrega" type="text" class="form-control @if($errors->has('tempo_medio_entrega')) is-invalid @endif" name="tempo_medio_entrega" value="{{{ isset($config) ? $config->tempo_medio_entrega : old('tempo_medio_entrega') }}}">
						@if($errors->has('tempo_medio_entrega'))
						<div class="invalid-feedback">{{ $errors->first('tempo_medio_entrega') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Valor de Entrega Padrão</label>
						<input id="valor_entrega" type="text" class="form-control @if($errors->has('valor_entrega')) is-invalid @endif" name="valor_entrega" value="{{{ isset($config) ? $config->valor_entrega : old('valor_entrega') }}}">
						@if($errors->has('valor_entrega'))
						<div class="invalid-feedback">{{ $errors->first('valor_entrega') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Valor KM Entrega</label>
						<input id="valor_km" type="text" class="form-control money @if($errors->has('valor_km')) is-invalid @endif" name="valor_km" value="{{{ isset($config) ? $config->valor_km : old('valor_km') }}}">
						@if($errors->has('valor_km'))
						<div class="invalid-feedback">{{ $errors->first('valor_km') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Máximo KM Entrega</label>
						<input id="maximo_km_entrega" type="text" class="form-control @if($errors->has('maximo_km_entrega')) is-invalid @endif" name="maximo_km_entrega" value="{{{ isset($config) ? $config->maximo_km_entrega : old('maximo_km_entrega') }}}">
						@if($errors->has('maximo_km_entrega'))
						<div class="invalid-feedback">{{ $errors->first('maximo_km_entrega') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Latitude</label>
						<input id="latitude" type="text" class="form-control @if($errors->has('latitude')) is-invalid @endif" name="latitude" value="{{{ isset($config) ? $config->latitude : old('latitude') }}}">
						@if($errors->has('latitude'))
						<div class="invalid-feedback">{{ $errors->first('latitude') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Longitude</label>
						<input id="longitude" type="text" class="form-control @if($errors->has('longitude')) is-invalid @endif" name="longitude" value="{{{ isset($config) ? $config->longitude : old('longitude') }}}">
						@if($errors->has('longitude'))
						<div class="invalid-feedback">{{ $errors->first('longitude') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- PEDIDOS E ADICIONAIS --}}
			<div class="section-card">
				<div class="section-title">Pedidos e Adicionais</div>
				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Máximo de Adicionais</label>
						<input id="maximo_adicionais" type="text" class="form-control @if($errors->has('maximo_adicionais')) is-invalid @endif" name="maximo_adicionais" value="{{{ isset($config) ? $config->maximo_adicionais : old('maximo_adicionais') }}}">
						@if($errors->has('maximo_adicionais'))
						<div class="invalid-feedback">{{ $errors->first('maximo_adicionais') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Máximo de Adicionais Pizza</label>
						<input id="maximo_adicionais_pizza" type="text" class="form-control @if($errors->has('maximo_adicionais_pizza')) is-invalid @endif" name="maximo_adicionais_pizza" value="{{{ isset($config) ? $config->maximo_adicionais_pizza : old('maximo_adicionais_pizza') }}}">
						@if($errors->has('maximo_adicionais_pizza'))
						<div class="invalid-feedback">{{ $errors->first('maximo_adicionais_pizza') }}</div>
						@endif
					</div>
				</div>
				<div class="row mt-2">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Usar Bairros</label>
						<div>
							<span class="switch switch-outline switch-success">
								<label>
									<input @if(isset($config->usar_bairros) && $config->usar_bairros) checked @endisset value="true" name="usar_bairros" type="checkbox">
									<span></span>
								</label>
							</span>
						</div>
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Separar Cozinha / Delivery</label>
						<div>
							<span class="switch switch-outline switch-success">
								<label>
									<input @if(isset($config->separar_cozinha_delivery) && $config->separar_cozinha_delivery) checked @endisset value="true" name="separar_cozinha_delivery" type="checkbox">
									<span></span>
								</label>
							</span>
							<small class="form-text text-muted">
								Se ativo, pedidos de Delivery ficam em tela separada na cozinha.
							</small>
						</div>
					</div>
				</div>

				<div class="row mt-3">
					<div class="form-group validated col-12">
						<label style="font-weight:700;">Modo de controle dos pedidos</label>
						<small class="form-text text-muted mb-2 d-block">
							Define como a produção opera com os pedidos de delivery.
						</small>
						<div class="row">
							<div class="col-md-6 mb-2">
								<label class="d-block p-3" style="border:1.5px solid #E4E6EF;border-radius:10px;cursor:pointer;height:100%;background:#Fafbfc;">
									<input type="radio" name="modo_controle_pedido" value="tela"
										@if(!isset($config) || empty($config->modo_controle_pedido) || $config->modo_controle_pedido == 'tela') checked @endif>
									<strong>Controle em tela</strong>
									<br><small class="text-muted">Ao aprovar, itens ficam <b>Pendente</b> na cozinha até concluir. Controle pela tela de produção.</small>
								</label>
							</div>
							<div class="col-md-6 mb-2">
								<label class="d-block p-3" style="border:1.5px solid #E4E6EF;border-radius:10px;cursor:pointer;height:100%;background:#Fafbfc;">
									<input type="radio" name="modo_controle_pedido" value="impressao"
										@if(isset($config) && $config->modo_controle_pedido == 'impressao') checked @endif>
									<strong>Controle por impressão</strong>
									<br><small class="text-muted">Ao aprovar/finalizar, gera o impresso. O controle é pelo papel — a tela de produção do delivery não é usada.</small>
								</label>
							</div>
						</div>
					</div>
				</div>

			</div>

			{{-- POLÍTICA E LOGO --}}
			<div class="section-card">
				
			{{-- Gestão no PDV --}}
			<div class="section-card">
				<div class="section-title">Gestão de pedidos no PDV</div>
				<div class="row">
					<div class="form-group col-12">
						<label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-weight:700;">
							<input type="checkbox" name="gestao_delivery_pdv" value="1"
								@if(isset($config) && !empty($config->gestao_delivery_pdv)) checked @endif
								style="margin-top:4px;">
							<span>
								Permitir gestão minimalista de pedidos Delivery no PDV
								<br><small class="text-muted" style="font-weight:600;">Quando ativo, o caixa vê um painel no PDV para aprovar, reprovar, finalizar ou recusar pedidos sem sair da tela de venda.</small>
							</span>
						</label>
					</div>
				</div>
			</div>

				<div class="section-title">Política e Logo</div>
				<div class="row">
					<div class="form-group validated col-sm-8 col-lg-8">
						<label>Política de Privacidade</label>
						<textarea class="form-control" name="politica_privacidade" placeholder="Descrição" rows="4">{{{ isset($config->politica_privacidade) ? $config->politica_privacidade : old('politica_privacidade') }}}</textarea>
						@if($errors->has('politica_privacidade'))
						<div class="invalid-feedback">{{ $errors->first('politica_privacidade') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Imagem 60x60</label>
						<div class="image-input image-input-outline" id="kt_image_1">
							<div class="image-input-wrapper" style="background-image: url(/images/logo.png)"></div>
							<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Change avatar">
								<i class="fa fa-pencil icon-sm text-muted"></i>
								<input type="file" name="file" accept=".png, .jpg, .jpeg">
								<input type="hidden" name="profile_avatar_remove">
							</label>
							<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Cancel avatar">
								<i class="fa fa-close icon-xs text-muted"></i>
							</span>
						</div>
						<span class="form-text text-muted">.png, .jpg, .jpeg</span>
						@if($errors->has('file'))
						<div class="invalid-feedback">{{ $errors->first('file') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- BOTÕES --}}
			<div class="d-flex justify-content-end mb-5">
				<a class="btn btn-danger mr-3" href="/configDelivery">
					<i class="la la-close"></i> CANCELAR
				</a>
				<button type="submit" class="btn btn-success">
					<i class="la la-check"></i> SALVAR
				</button>
			</div>

		</form>
	</div>
</div>

@endsection