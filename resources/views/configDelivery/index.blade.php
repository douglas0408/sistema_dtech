@extends('default.layout')
@section('content')
{{-- CFG-DELIVERY-MODERN-V2 | 2026-08-25 --}}

<style>
.cfgd-wrap {
	--cfgd-primary: #3699FF;
	--cfgd-primary-soft: #E1F0FF;
	--cfgd-success: #1BC5BD;
	--cfgd-danger: #F64E60;
	--cfgd-text: #181C32;
	--cfgd-muted: #7E8299;
	--cfgd-border: #E4E6EF;
	--cfgd-bg: #F5F8FA;
}
.cfgd-wrap .cfgd-page {
	background: var(--cfgd-bg);
	padding: 12px 0 40px;
	min-height: 60vh;
}
.cfgd-wrap .cfgd-hero {
	background: linear-gradient(135deg, #1a1f36 0%, #2d3a6d 55%, #3699FF 140%);
	border-radius: 16px;
	padding: 22px 26px;
	margin-bottom: 22px;
	color: #fff;
	box-shadow: 0 10px 28px rgba(54,153,255,.25);
	display: flex;
	align-items: center;
	justify-content: space-between;
	flex-wrap: wrap;
	gap: 12px;
}
.cfgd-wrap .cfgd-hero h1 {
	margin: 0;
	font-size: 22px;
	font-weight: 800;
	letter-spacing: .3px;
}
.cfgd-wrap .cfgd-hero p {
	margin: 6px 0 0;
	opacity: .85;
	font-size: 13px;
	font-weight: 500;
}
.cfgd-wrap .cfgd-card {
	background: #fff;
	border: 1px solid var(--cfgd-border);
	border-radius: 14px;
	padding: 0;
	margin-bottom: 18px;
	box-shadow: 0 4px 16px rgba(24,28,50,.05);
	overflow: hidden;
}
.cfgd-wrap .cfgd-card-h {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 14px 20px;
	background: #FAFBFC;
	border-bottom: 1px solid var(--cfgd-border);
}
.cfgd-wrap .cfgd-card-h .ico {
	width: 36px;
	height: 36px;
	border-radius: 10px;
	background: var(--cfgd-primary-soft);
	color: var(--cfgd-primary);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 16px;
	flex-shrink: 0;
}
.cfgd-wrap .cfgd-card-h h3 {
	margin: 0;
	font-size: 14px;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: .6px;
	color: var(--cfgd-text);
}
.cfgd-wrap .cfgd-card-b {
	padding: 18px 20px 8px;
}
.cfgd-wrap .form-group label {
	font-weight: 700 !important;
	font-size: 11px !important;
	color: var(--cfgd-muted) !important;
	text-transform: uppercase !important;
	letter-spacing: .35px !important;
	margin-bottom: 6px !important;
}
.cfgd-wrap .form-control,
.cfgd-wrap .custom-select {
	border: 1.5px solid #C4C5D6 !important;
	border-radius: 10px !important;
	height: 44px !important;
	font-size: 14px !important;
	font-weight: 600 !important;
	color: var(--cfgd-text) !important;
	background: #fff !important;
}
.cfgd-wrap textarea.form-control {
	height: auto !important;
	min-height: 96px !important;
}
.cfgd-wrap .form-control:focus {
	border-color: var(--cfgd-primary) !important;
	box-shadow: 0 0 0 4px rgba(54,153,255,.15) !important;
}
.cfgd-wrap .cfgd-hint {
	display: block;
	margin-top: 4px;
	font-size: 12px;
	color: var(--cfgd-muted);
	font-weight: 500;
	text-transform: none;
	letter-spacing: 0;
}
.cfgd-wrap .cfgd-switch-row {
	display: flex;
	align-items: flex-start;
	gap: 12px;
	padding: 12px 14px;
	border: 1.5px solid var(--cfgd-border);
	border-radius: 12px;
	background: #FAFBFC;
	margin-bottom: 12px;
}
.cfgd-wrap .cfgd-switch-row .sw-text strong {
	display: block;
	font-size: 13px;
	color: var(--cfgd-text);
	font-weight: 700;
}
.cfgd-wrap .cfgd-switch-row .sw-text small {
	color: var(--cfgd-muted);
	font-weight: 500;
}
.cfgd-wrap .cfgd-mode {
	border: 1.5px solid var(--cfgd-border);
	border-radius: 12px;
	padding: 14px;
	cursor: pointer;
	background: #FAFBFC;
	height: 100%;
	display: block;
	margin: 0;
	transition: border-color .15s, background .15s;
}
.cfgd-wrap .cfgd-mode:hover {
	border-color: var(--cfgd-primary);
	background: var(--cfgd-primary-soft);
}
.cfgd-wrap .cfgd-mode strong {
	font-size: 14px;
	color: var(--cfgd-text);
}
.cfgd-wrap .cfgd-actions {
	display: flex;
	justify-content: flex-start;
	align-items: center;
	gap: 12px;
	flex-wrap: wrap;
	padding: 8px 0 24px;
}
.cfgd-wrap .cfgd-actions .btn {
	min-width: 150px;
	height: 46px;
	border-radius: 10px !important;
	font-weight: 800 !important;
	font-size: 13px !important;
	letter-spacing: .4px;
	text-transform: uppercase;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 6px;
}
.cfgd-wrap .cfgd-actions .btn-success {
	background: var(--cfgd-success) !important;
	border-color: var(--cfgd-success) !important;
}
.cfgd-wrap .cfgd-actions .btn-danger {
	background: #fff !important;
	color: var(--cfgd-danger) !important;
	border: 1.5px solid var(--cfgd-danger) !important;
}
</style>

<div class="content d-flex flex-column flex-column-fluid cfgd-wrap" id="kt_content">
	<div class="container cfgd-page">

		<form method="post" action="/configDelivery/save" enctype="multipart/form-data">
			<input type="hidden" name="id" value="{{{ isset($config->id) ? $config->id : 0 }}}">
			@csrf

			<div class="cfgd-hero">
				<div>
					<h1>Configuração de Delivery</h1>
				</div>
			</div>

			{{-- REDES --}}
			<div class="cfgd-card">
				<div class="cfgd-card-h">
					<div class="ico"><i class="la la-share-alt"></i></div>
					<h3>Redes Sociais</h3>
				</div>
				<div class="cfgd-card-b">
					<div class="row">
						<div class="form-group validated col-sm-6">
							<label>Facebook</label>
							<input type="text" class="form-control @if($errors->has('link_face')) is-invalid @endif" name="link_face" value="{{{ isset($config) ? $config->link_face : old('link_face') }}}">
							@if($errors->has('link_face'))<div class="invalid-feedback">{{ $errors->first('link_face') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-6">
							<label>Twitter</label>
							<input type="text" class="form-control @if($errors->has('link_twiteer')) is-invalid @endif" name="link_twiteer" value="{{{ isset($config) ? $config->link_twiteer : old('link_twiteer') }}}">
							@if($errors->has('link_twiteer'))<div class="invalid-feedback">{{ $errors->first('link_twiteer') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-6">
							<label>Instagram</label>
							<input type="text" class="form-control @if($errors->has('link_instagram')) is-invalid @endif" name="link_instagram" value="{{{ isset($config) ? $config->link_instagram : old('link_instagram') }}}">
							@if($errors->has('link_instagram'))<div class="invalid-feedback">{{ $errors->first('link_instagram') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-6">
							<label>Google</label>
							<input type="text" class="form-control @if($errors->has('link_google')) is-invalid @endif" name="link_google" value="{{{ isset($config) ? $config->link_google : old('link_google') }}}">
							@if($errors->has('link_google'))<div class="invalid-feedback">{{ $errors->first('link_google') }}</div>@endif
						</div>
					</div>
				</div>
			</div>

			{{-- DADOS GERAIS + TEXTOS --}}
			<div class="cfgd-card">
				<div class="cfgd-card-h">
					<div class="ico"><i class="la la-building"></i></div>
					<h3>Dados Gerais e Textos do Webapp</h3>
				</div>
				<div class="cfgd-card-b">
					<div class="row">
						<div class="form-group validated col-sm-8">
							<label>Endereço</label>
							<input type="text" class="form-control @if($errors->has('endereco')) is-invalid @endif" name="endereco" value="{{{ isset($config) ? $config->endereco : old('endereco') }}}">
							@if($errors->has('endereco'))<div class="invalid-feedback">{{ $errors->first('endereco') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Telefone</label>
							<input type="text" class="form-control @if($errors->has('telefone')) is-invalid @endif" name="telefone" value="{{{ isset($config) ? $config->telefone : old('telefone') }}}">
							@if($errors->has('telefone'))<div class="invalid-feedback">{{ $errors->first('telefone') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-6">
							<label>Nome Exibição WEB</label>
							<input type="text" class="form-control @if($errors->has('nome_exibicao_web')) is-invalid @endif" name="nome_exibicao_web" value="{{{ isset($config) ? $config->nome_exibicao_web : old('nome_exibicao_web') }}}">
							@if($errors->has('nome_exibicao_web'))<div class="invalid-feedback">{{ $errors->first('nome_exibicao_web') }}</div>@endif
							<span class="cfgd-hint">Utilize duas palavras</span>
						</div>
						<div class="form-group validated col-sm-6">
							<label>Tempo para Cancelamento (HH:mm)</label>
							<input type="text" class="form-control @if($errors->has('tempo_maximo_cancelamento')) is-invalid @endif" name="tempo_maximo_cancelamento" value="{{{ isset($config) ? $config->tempo_maximo_cancelamento : old('tempo_maximo_cancelamento') }}}">
							@if($errors->has('tempo_maximo_cancelamento'))<div class="invalid-feedback">{{ $errors->first('tempo_maximo_cancelamento') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-12">
							<label>Texto para banner Destaque</label>
							<input type="text" class="form-control" name="texto_banner_destaque" maxlength="80"
								placeholder="Ex: Promoção do dia · Peça já!"
								value="{{{ isset($config) ? ($config->texto_banner_destaque ?? '') : old('texto_banner_destaque') }}}">
							<span class="cfgd-hint">Linha de destaque no banner da página inicial. Em branco = não exibe.</span>
						</div>
						<div class="form-group validated col-sm-12">
							<label>Texto de boas-vindas (após login)</label>
							<input type="text" class="form-control" name="texto_boas_vindas" maxlength="180"
								placeholder="Ex: Olá {nome}, que bom ter você de volta!"
								value="{{{ isset($config) ? ($config->texto_boas_vindas ?? '') : old('texto_boas_vindas') }}}">
							<span class="cfgd-hint">Use <code>{nome}</code> para o nome do cliente. Em branco = “Bem vindo [nome]”.</span>
						</div>
					</div>
				</div>
			</div>

			{{-- ENTREGA --}}
			<div class="cfgd-card">
				<div class="cfgd-card-h">
					<div class="ico"><i class="la la-motorcycle"></i></div>
					<h3>Entrega</h3>
				</div>
				<div class="cfgd-card-b">
					<div class="row">
						<div class="form-group validated col-sm-4">
							<label>Tempo Médio de Entrega</label>
							<input type="text" class="form-control @if($errors->has('tempo_medio_entrega')) is-invalid @endif" name="tempo_medio_entrega" value="{{{ isset($config) ? $config->tempo_medio_entrega : old('tempo_medio_entrega') }}}">
							@if($errors->has('tempo_medio_entrega'))<div class="invalid-feedback">{{ $errors->first('tempo_medio_entrega') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Valor de Entrega</label>
							<input type="text" class="form-control money @if($errors->has('valor_entrega')) is-invalid @endif" name="valor_entrega" value="{{{ isset($config) ? $config->valor_entrega : old('valor_entrega') }}}">
							@if($errors->has('valor_entrega'))<div class="invalid-feedback">{{ $errors->first('valor_entrega') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Entrega grátis até (R$)</label>
							<input type="text" class="form-control money" name="entrega_gratis_ate" value="{{{ isset($config) ? ($config->entrega_gratis_ate ?? '') : old('entrega_gratis_ate') }}}">
						</div>
						<div class="form-group validated col-sm-4">
							<label>Valor por KM</label>
							<input type="text" class="form-control money @if($errors->has('valor_km')) is-invalid @endif" name="valor_km" value="{{{ isset($config) ? $config->valor_km : old('valor_km') }}}">
							@if($errors->has('valor_km'))<div class="invalid-feedback">{{ $errors->first('valor_km') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Máximo KM Entrega</label>
							<input type="text" class="form-control @if($errors->has('maximo_km_entrega')) is-invalid @endif" name="maximo_km_entrega" value="{{{ isset($config) ? $config->maximo_km_entrega : old('maximo_km_entrega') }}}">
							@if($errors->has('maximo_km_entrega'))<div class="invalid-feedback">{{ $errors->first('maximo_km_entrega') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Latitude</label>
							<input type="text" class="form-control @if($errors->has('latitude')) is-invalid @endif" name="latitude" value="{{{ isset($config) ? $config->latitude : old('latitude') }}}">
							@if($errors->has('latitude'))<div class="invalid-feedback">{{ $errors->first('latitude') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Longitude</label>
							<input type="text" class="form-control @if($errors->has('longitude')) is-invalid @endif" name="longitude" value="{{{ isset($config) ? $config->longitude : old('longitude') }}}">
							@if($errors->has('longitude'))<div class="invalid-feedback">{{ $errors->first('longitude') }}</div>@endif
						</div>
					</div>
				</div>
			</div>

			{{-- PEDIDOS / ADICIONAIS / SWITCHES --}}
			<div class="cfgd-card">
				<div class="cfgd-card-h">
					<div class="ico"><i class="la la-list"></i></div>
					<h3>Pedidos e Adicionais</h3>
				</div>
				<div class="cfgd-card-b">
					<div class="row">
						<div class="form-group validated col-sm-4">
							<label>Máximo de Adicionais</label>
							<input type="text" class="form-control @if($errors->has('maximo_adicionais')) is-invalid @endif" name="maximo_adicionais" value="{{{ isset($config) ? $config->maximo_adicionais : old('maximo_adicionais') }}}">
							@if($errors->has('maximo_adicionais'))<div class="invalid-feedback">{{ $errors->first('maximo_adicionais') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Máximo de Adicionais Pizza</label>
							<input type="text" class="form-control @if($errors->has('maximo_adicionais_pizza')) is-invalid @endif" name="maximo_adicionais_pizza" value="{{{ isset($config) ? $config->maximo_adicionais_pizza : old('maximo_adicionais_pizza') }}}">
							@if($errors->has('maximo_adicionais_pizza'))<div class="invalid-feedback">{{ $errors->first('maximo_adicionais_pizza') }}</div>@endif
						</div>
					</div>

					<div class="cfgd-switch-row">
						<span class="switch switch-outline switch-success">
							<label>
								<input @if(isset($config->usar_bairros) && $config->usar_bairros) checked @endisset value="true" name="usar_bairros" type="checkbox">
								<span></span>
							</label>
						</span>
						<div class="sw-text">
							<strong>Usar Bairros</strong>
							<small>Taxa de entrega conforme bairro cadastrado</small>
						</div>
					</div>
					<div class="cfgd-switch-row">
						<span class="switch switch-outline switch-success">
							<label>
								<input @if(isset($config->separar_cozinha_delivery) && $config->separar_cozinha_delivery) checked @endisset value="true" name="separar_cozinha_delivery" type="checkbox">
								<span></span>
							</label>
						</span>
						<div class="sw-text">
							<strong>Separar Cozinha / Delivery</strong>
							<small>Pedidos de delivery em tela separada na cozinha</small>
						</div>
					</div>
					<div class="cfgd-switch-row">
						<span class="switch switch-outline switch-success">
							<label>
								<input @if(isset($config->informar_motoboy_frente) && $config->informar_motoboy_frente) checked @endisset value="1" name="informar_motoboy_frente" type="checkbox">
								<span></span>
							</label>
						</span>
						<div class="sw-text">
							<strong>Informar Motoboy no frente de Pedido</strong>
							<small>No frente, escolhe o motoboy antes de salvar. A via sai com o nome e o pedido vai direto para Finalizado.</small>
						</div>
					</div>

					<label style="font-weight:800;font-size:12px;text-transform:uppercase;color:#7E8299;margin:8px 0 10px;">Modo de controle dos pedidos</label>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="cfgd-mode">
								<input type="radio" name="modo_controle_pedido" value="tela"
									@if(!isset($config) || empty($config->modo_controle_pedido) || $config->modo_controle_pedido == 'tela') checked @endif>
								<strong>Controle em tela</strong>
								<br><small class="text-muted">Ao aprovar, itens ficam <b>Pendente</b> na cozinha até concluir.</small>
							</label>
						</div>
						<div class="col-md-6 mb-3">
							<label class="cfgd-mode">
								<input type="radio" name="modo_controle_pedido" value="impressao"
									@if(isset($config) && $config->modo_controle_pedido == 'impressao') checked @endif>
								<strong>Controle por impressão</strong>
								<br><small class="text-muted">Controle pelo papel — a tela de produção do delivery não é usada.</small>
							</label>
						</div>
					</div>
				</div>
			</div>

			{{-- GESTÃO PDV --}}
			<div class="cfgd-card">
				<div class="cfgd-card-h">
					<div class="ico"><i class="la la-desktop"></i></div>
					<h3>Gestão de pedidos no PDV</h3>
				</div>
				<div class="cfgd-card-b">
					<div class="cfgd-switch-row">
						<input type="checkbox" name="gestao_delivery_pdv" value="1"
							@if(isset($config) && !empty($config->gestao_delivery_pdv)) checked @endif
							style="margin-top:3px;width:18px;height:18px;">
						<div class="sw-text">
							<strong>Permitir gestão minimalista de pedidos Delivery no PDV</strong>
							<small>Painel no PDV para aprovar, reprovar, finalizar ou recusar sem sair da venda.</small>
						</div>
					</div>
				</div>
			</div>

			{{-- POLÍTICA / LOGO --}}
			<div class="cfgd-card">
				<div class="cfgd-card-h">
					<div class="ico"><i class="la la-shield"></i></div>
					<h3>Política e Logo</h3>
				</div>
				<div class="cfgd-card-b">
					<div class="row">
						<div class="form-group validated col-sm-8">
							<label>Política de Privacidade</label>
							<textarea class="form-control" name="politica_privacidade" rows="4" placeholder="Descrição">{{{ isset($config->politica_privacidade) ? $config->politica_privacidade : old('politica_privacidade') }}}</textarea>
							@if($errors->has('politica_privacidade'))<div class="invalid-feedback">{{ $errors->first('politica_privacidade') }}</div>@endif
						</div>
						<div class="form-group validated col-sm-4">
							<label>Logo (60x60)</label>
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
							<span class="cfgd-hint">.png, .jpg, .jpeg</span>
							@if($errors->has('file'))<div class="invalid-feedback">{{ $errors->first('file') }}</div>@endif
						</div>
					</div>
				</div>
			</div>

			{{-- BOTÕES ESQUERDA --}}
			<div class="cfgd-actions">
				<button type="submit" class="btn btn-success">
					<i class="la la-check"></i> Salvar
				</button>
				<a href="/configDelivery" class="btn btn-danger">
					<i class="la la-close"></i> Cancelar
				</a>
			</div>

		</form>
	</div>
</div>

@endsection
