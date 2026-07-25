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
		font-size: 15px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.8px;
		color: #181C32;
		margin-bottom: 20px;
		padding-bottom: 10px;
		border-bottom: 2px solid #3699FF;
	}
	.form-group label {
		font-weight: 600;
		font-size: 13px;
		color: #3F4254;
		text-transform: uppercase;
		letter-spacing: 0.3px;
	}
	.form-control, .custom-select {
		border: 1.5px solid #B5B5C3 !important;
		border-radius: 8px !important;
		height: 42px;
		font-size: 14px;
	}
	.form-control:focus, .custom-select:focus {
		border-color: #3699FF !important;
		box-shadow: 0 0 0 3px rgba(54,153,255,0.15) !important;
	}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">

		<form method="post" action="/clientes/{{ isset($cliente) ? 'update' : 'save' }}">
			<input type="hidden" name="id" value="{{ isset($cliente) ? $cliente->id : 0 }}">
			@csrf

			<div class="d-flex justify-content-between align-items-center mb-4">
				<div>
					<h3 class="font-weight-bold mb-1" style="font-size: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
						{{ isset($cliente) ? 'EDITAR' : 'NOVO' }} CLIENTE
					</h3>
					<small class="text-danger">CAMPOS COM (*) SÃO OBRIGATÓRIOS</small>
				</div>
			</div>

			{{-- ==================== TIPO DE PESSOA ==================== --}}
			<div class="section-card">
				<div class="section-title">Tipo de Pessoa</div>
				<div class="row">
					<div class="form-group col-sm-6 col-lg-3">
						<label class="radio radio-primary">
							<input type="radio" name="group1" id="pessoaFisica" value="fisica"
								@if(isset($cliente) && strlen($cliente->cpf_cnpj) < 15) checked
								@elseif(!isset($cliente)) checked
								@endif>
							<span></span>
							PESSOA FÍSICA
						</label>
					</div>
					<div class="form-group col-sm-6 col-lg-3">
						<label class="radio radio-primary">
							<input type="radio" name="group1" id="pessoaJuridica" value="juridica"
								@if(isset($cliente) && strlen($cliente->cpf_cnpj) > 15) checked @endif>
							<span></span>
							PESSOA JURÍDICA
						</label>
					</div>
				</div>
			</div>

			{{-- ==================== IDENTIFICAÇÃO ==================== --}}
			<div class="section-card">
				<div class="section-title">Identificação</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label id="lbl_cpf_cnpj">CPF/CNPJ *</label>
						<input type="text" class="form-control @if($errors->has('cpf_cnpj')) is-invalid @endif" name="cpf_cnpj" id="cpf_cnpj"
							value="{{ isset($cliente) ? $cliente->cpf_cnpj : old('cpf_cnpj') }}">
						@if($errors->has('cpf_cnpj'))
						<div class="invalid-feedback">{{ $errors->first('cpf_cnpj') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>UF</label>
						<select class="form-control custom-select" name="sigla_uf" id="sigla_uf">
							@foreach($estados as $e)
							<option value="{{ $e }}"
								@if(isset($cliente) && $cliente->cidade && $cliente->cidade->uf == $e) selected
								@elseif(old('sigla_uf') == $e) selected
								@elseif(!isset($cliente) && !old('sigla_uf') && $e == 'SC') selected
								@endif>{{ $e }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group col-sm-3 col-lg-3">
						<label>&nbsp;</label><br>
						<button type="button" class="btn btn-success" id="btn-consulta-cadastro" onclick="consultaCadastro()">
							<i class="la la-search"></i> CONSULTAR CADASTRO
						</button>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Razão Social / Nome *</label>
						<input type="text" class="form-control @if($errors->has('razao_social')) is-invalid @endif" name="razao_social"
							value="{{ isset($cliente) ? $cliente->razao_social : old('razao_social') }}">
						@if($errors->has('razao_social'))
						<div class="invalid-feedback">{{ $errors->first('razao_social') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Nome Fantasia</label>
						<input type="text" class="form-control @if($errors->has('nome_fantasia')) is-invalid @endif" name="nome_fantasia"
							value="{{ isset($cliente) ? $cliente->nome_fantasia : old('nome_fantasia') }}">
						@if($errors->has('nome_fantasia'))
						<div class="invalid-feedback">{{ $errors->first('nome_fantasia') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-3 col-lg-3">
						<label id="lbl_ie_rg">RG/IE</label>
						<input type="text" class="form-control @if($errors->has('ie_rg')) is-invalid @endif" name="ie_rg"
							value="{{ isset($cliente) ? $cliente->ie_rg : old('ie_rg') }}">
						@if($errors->has('ie_rg'))
						<div class="invalid-feedback">{{ $errors->first('ie_rg') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Consumidor Final</label>
						<select class="form-control custom-select" name="consumidor_final">
							<option value="1" @if(isset($cliente) && $cliente->consumidor_final == 1) selected @elseif(old('consumidor_final') == 1) selected @endif>SIM</option>
							<option value="0" @if(isset($cliente) && $cliente->consumidor_final == 0) selected @elseif(old('consumidor_final') == 0) selected @endif>NÃO</option>
						</select>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Contribuinte</label>
						<select class="form-control custom-select" name="contribuinte">
							<option value="1" @if(isset($cliente) && $cliente->contribuinte == 1) selected @elseif(old('contribuinte') == 1) selected @endif>SIM</option>
							<option value="0" @if(isset($cliente) && $cliente->contribuinte == 0) selected @elseif(old('contribuinte') == 0) selected @endif>NÃO</option>
						</select>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Limite de Venda</label>
						<input type="text" class="form-control money @if($errors->has('limite_venda')) is-invalid @endif" name="limite_venda"
							value="{{ isset($cliente) ? $cliente->limite_venda : old('limite_venda') }}">
						@if($errors->has('limite_venda'))
						<div class="invalid-feedback">{{ $errors->first('limite_venda') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- ==================== ENDEREÇO DE FATURAMENTO ==================== --}}
			<div class="section-card">
				<div class="section-title">Endereço de Faturamento</div>

				<div class="row">
					<div class="form-group validated col-sm-8 col-lg-8">
						<label>Rua</label>
						<input type="text" class="form-control @if($errors->has('rua')) is-invalid @endif" name="rua"
							value="{{ isset($cliente) ? $cliente->rua : old('rua') }}">
						@if($errors->has('rua'))
						<div class="invalid-feedback">{{ $errors->first('rua') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Número</label>
						<input type="text" class="form-control @if($errors->has('numero')) is-invalid @endif" name="numero"
							value="{{ isset($cliente) ? $cliente->numero : old('numero') }}">
						@if($errors->has('numero'))
						<div class="invalid-feedback">{{ $errors->first('numero') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Bairro</label>
						<input type="text" class="form-control @if($errors->has('bairro')) is-invalid @endif" name="bairro"
							value="{{ isset($cliente) ? $cliente->bairro : old('bairro') }}">
						@if($errors->has('bairro'))
						<div class="invalid-feedback">{{ $errors->first('bairro') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>CEP</label>
						<input type="text" class="form-control @if($errors->has('cep')) is-invalid @endif" name="cep"
							value="{{ isset($cliente) ? $cliente->cep : old('cep') }}">
						@if($errors->has('cep'))
						<div class="invalid-feedback">{{ $errors->first('cep') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Cidade</label>
						<select class="form-control custom-select @if($errors->has('cidade')) is-invalid @endif" name="cidade">
							@foreach($cidades as $cid)
							<option value="{{ $cid->id }}"
								@if(isset($cliente) && $cliente->cidade_id == $cid->id) selected
								@elseif(old('cidade') == $cid->id) selected
								@elseif(!isset($cliente) && !old('cidade') && strtoupper($cid->nome) == 'GOVERNADOR CELSO RAMOS') selected
								@endif>{{ $cid->nome }} ({{ $cid->uf }})</option>
							@endforeach
						</select>
						@if($errors->has('cidade'))
						<div class="invalid-feedback">{{ $errors->first('cidade') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Email</label>
						<input type="text" class="form-control @if($errors->has('email')) is-invalid @endif" name="email"
							value="{{ isset($cliente) ? $cliente->email : old('email') }}">
						@if($errors->has('email'))
						<div class="invalid-feedback">{{ $errors->first('email') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Telefone (Opcional)</label>
						<input type="text" class="form-control @if($errors->has('telefone')) is-invalid @endif" name="telefone"
							value="{{ isset($cliente) ? $cliente->telefone : old('telefone') }}">
						@if($errors->has('telefone'))
						<div class="invalid-feedback">{{ $errors->first('telefone') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Celular (Opcional)</label>
						<input type="text" class="form-control @if($errors->has('celular')) is-invalid @endif" name="celular"
							value="{{ isset($cliente) ? $cliente->celular : old('celular') }}">
						@if($errors->has('celular'))
						<div class="invalid-feedback">{{ $errors->first('celular') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- ==================== ENDEREÇO DE COBRANÇA ==================== --}}
			<div class="section-card">
				<div class="section-title">Endereço de Cobrança (Opcional)</div>

				<div class="row">
					<div class="form-group validated col-sm-8 col-lg-8">
						<label>Rua</label>
						<input type="text" class="form-control @if($errors->has('rua_cobranca')) is-invalid @endif" name="rua_cobranca"
							value="{{ isset($cliente) ? $cliente->rua_cobranca : old('rua_cobranca') }}">
						@if($errors->has('rua_cobranca'))
						<div class="invalid-feedback">{{ $errors->first('rua_cobranca') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Número</label>
						<input type="text" class="form-control @if($errors->has('numero_cobranca')) is-invalid @endif" name="numero_cobranca"
							value="{{ isset($cliente) ? $cliente->numero_cobranca : old('numero_cobranca') }}">
						@if($errors->has('numero_cobranca'))
						<div class="invalid-feedback">{{ $errors->first('numero_cobranca') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Bairro</label>
						<input type="text" class="form-control @if($errors->has('bairro_cobranca')) is-invalid @endif" name="bairro_cobranca"
							value="{{ isset($cliente) ? $cliente->bairro_cobranca : old('bairro_cobranca') }}">
						@if($errors->has('bairro_cobranca'))
						<div class="invalid-feedback">{{ $errors->first('bairro_cobranca') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>CEP</label>
						<input type="text" class="form-control @if($errors->has('cep_cobranca')) is-invalid @endif" name="cep_cobranca"
							value="{{ isset($cliente) ? $cliente->cep_cobranca : old('cep_cobranca') }}">
						@if($errors->has('cep_cobranca'))
						<div class="invalid-feedback">{{ $errors->first('cep_cobranca') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Cidade</label>
						<select class="form-control custom-select @if($errors->has('cidade_cobranca_id')) is-invalid @endif" name="cidade_cobranca">
							<option value="">--</option>
							@foreach($cidades as $cid)
							<option value="{{ $cid->id }}"
								@if(isset($cliente) && $cliente->cidade_cobranca_id == $cid->id) selected
								@elseif(old('cidade_cobranca') == $cid->id) selected
								@elseif(!isset($cliente) && !old('cidade_cobranca') && strtoupper($cid->nome) == 'GOVERNADOR CELSO RAMOS') selected
								@endif>{{ $cid->nome }} ({{ $cid->uf }})</option>
							@endforeach
						</select>
						@if($errors->has('cidade_cobranca_id'))
						<div class="invalid-feedback">{{ $errors->first('cidade_cobranca_id') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- BOTÕES --}}
			<div class="d-flex justify-content-end mb-5">
				<a class="btn btn-danger mr-3" href="/clientes">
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