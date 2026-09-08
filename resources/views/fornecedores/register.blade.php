@extends('default.layout')
@section('content')
<style>
.forn-form-wrap{max-width:920px;margin:0 auto;}
.forn-form-wrap .card{border-radius:16px;border:1.5px solid #E4E8F0;}
.forn-form-wrap .card-header{border-bottom:1px solid #EEF1F6;padding:16px 20px;}
.forn-form-wrap .card-title{font-weight:800;font-size:18px;margin:0;}
.forn-form-wrap .btn-cnpj,.forn-form-wrap .btn-cep{font-weight:700;border-radius:10px;white-space:nowrap;}
.forn-form-wrap label{font-weight:700;color:#3F4254;}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container forn-form-wrap">
<form method="post" action="/fornecedores/{{ isset($forn) ? 'update' : 'save' }}" id="form-fornecedor">
	<input type="hidden" name="id" value="{{ isset($forn) ? $forn->id : 0 }}">
	@csrf
	<div class="card card-custom gutter-b">
		<div class="card-header">
			<h3 class="card-title">{{ isset($forn) ? 'Editar' : 'Novo' }} fornecedor</h3>
		</div>
		<div class="card-body">
			<div class="form-group">
				<label>Tipo de pessoa</label>
				<div class="radio-inline">
					<label class="radio radio-success">
						<input name="group1" type="radio" id="pessoaFisica" @if(isset($forn) && strlen(preg_replace('/\D/','',$forn->cpf_cnpj)) < 14) checked @endif />
						<span></span> Física
					</label>
					<label class="radio radio-success">
						<input name="group1" type="radio" id="pessoaJuridica" @if(!isset($forn) || (isset($forn) && strlen(preg_replace('/\D/','',$forn->cpf_cnpj)) >= 14)) checked @endif />
						<span></span> Jurídica
					</label>
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-5 validated">
					<label id="lbl_cpf_cnpj">CPF/CNPJ</label>
					<div class="input-group">
						<input type="text" id="cpf_cnpj" class="form-control @if($errors->has('cpf_cnpj')) is-invalid @endif" name="cpf_cnpj" value="{{ isset($forn) ? $forn->cpf_cnpj : old('cpf_cnpj') }}" placeholder="00.000.000/0000-00">
						<div class="input-group-append">
							<button type="button" class="btn btn-light-primary btn-cnpj" id="btn-busca-cnpj" title="Consultar CNPJ">Buscar CNPJ</button>
						</div>
					</div>
					@if($errors->has('cpf_cnpj'))<div class="invalid-feedback d-block">{{ $errors->first('cpf_cnpj') }}</div>@endif
					<small class="text-muted">Para CNPJ, clique em Buscar CNPJ para preencher automaticamente.</small>
				</div>
				<div class="form-group col-md-3">
					<label>UF</label>
					<select class="custom-select form-control" id="sigla_uf" name="sigla_uf">
						@foreach($estados as $c)
						<option value="{{$c}}"
							@php
								$ufSel = old('sigla_uf');
								if(!$ufSel && isset($forn) && $forn->cidade) $ufSel = $forn->cidade->uf;
								if(!$ufSel) $ufSel = 'SC';
							@endphp
							@if($c == $ufSel) selected @endif
						>{{$c}}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group col-md-4 validated">
					<label>IE / RG</label>
					<input type="text" class="form-control" name="ie_rg" id="ie_rg" value="{{ isset($forn) ? $forn->ie_rg : old('ie_rg') }}">
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-6 validated">
					<label>Razão social / Nome</label>
					<input type="text" class="form-control @if($errors->has('razao_social')) is-invalid @endif" name="razao_social" id="razao_social" value="{{ isset($forn) ? $forn->razao_social : old('razao_social') }}">
					@if($errors->has('razao_social'))<div class="invalid-feedback">{{ $errors->first('razao_social') }}</div>@endif
				</div>
				<div class="form-group col-md-6 validated">
					<label>Nome fantasia</label>
					<input type="text" class="form-control @if($errors->has('nome_fantasia')) is-invalid @endif" name="nome_fantasia" id="nome_fantasia" value="{{ isset($forn) ? $forn->nome_fantasia : old('nome_fantasia') }}">
					@if($errors->has('nome_fantasia'))<div class="invalid-feedback">{{ $errors->first('nome_fantasia') }}</div>@endif
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-3 validated">
					<label>CEP</label>
					<div class="input-group">
						<input type="text" class="form-control @if($errors->has('cep')) is-invalid @endif" name="cep" id="cep" value="{{ isset($forn) ? $forn->cep : old('cep') }}" placeholder="00000-000" maxlength="9">
						<div class="input-group-append">
							<button type="button" class="btn btn-light-info btn-cep" id="btn-busca-cep">CEP</button>
						</div>
					</div>
					@if($errors->has('cep'))<div class="invalid-feedback d-block">{{ $errors->first('cep') }}</div>@endif
				</div>
				<div class="form-group col-md-6 validated">
					<label>Rua</label>
					<input type="text" class="form-control @if($errors->has('rua')) is-invalid @endif" name="rua" id="rua" value="{{ isset($forn) ? $forn->rua : old('rua') }}">
					@if($errors->has('rua'))<div class="invalid-feedback">{{ $errors->first('rua') }}</div>@endif
				</div>
				<div class="form-group col-md-3 validated">
					<label>Número</label>
					<input type="text" class="form-control @if($errors->has('numero')) is-invalid @endif" name="numero" id="numero" value="{{ isset($forn) ? $forn->numero : old('numero') }}">
					@if($errors->has('numero'))<div class="invalid-feedback">{{ $errors->first('numero') }}</div>@endif
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-4 validated">
					<label>Bairro</label>
					<input type="text" class="form-control @if($errors->has('bairro')) is-invalid @endif" name="bairro" id="bairro" value="{{ isset($forn) ? $forn->bairro : old('bairro') }}">
					@if($errors->has('bairro'))<div class="invalid-feedback">{{ $errors->first('bairro') }}</div>@endif
				</div>
				<div class="form-group col-md-8 validated">
					<label>Cidade</label>
					<select class="form-control select2" id="kt_select2_1" name="cidade" style="width:100%;">
						<option value="">Selecione...</option>
						@foreach($cidades as $c)
						<option value="{{$c->id}}"
							@if(isset($forn) && $c->id == $forn->cidade_id) selected @endif
							@if(old('cidade') == $c->id) selected @endif
							data-uf="{{ $c->uf }}"
						>{{$c->nome}} ({{$c->uf}})</option>
						@endforeach
					</select>
					@if($errors->has('cidade'))<div class="invalid-feedback d-block">{{ $errors->first('cidade') }}</div>@endif
				</div>
			</div>

			<div class="row">
				<div class="form-group col-md-4">
					<label>Telefone</label>
					<input id="telefone" type="text" class="form-control" name="telefone" value="{{ isset($forn) ? $forn->telefone : old('telefone') }}">
				</div>
				<div class="form-group col-md-4">
					<label>Celular</label>
					<input id="celular" type="text" class="form-control" name="celular" value="{{ isset($forn) ? $forn->celular : old('celular') }}">
				</div>
				<div class="form-group col-md-4">
					<label>E-mail</label>
					<input id="email" type="email" class="form-control" name="email" value="{{ isset($forn) ? $forn->email : old('email') }}">
				</div>
			</div>
		</div>
		<div class="card-footer d-flex justify-content-end" style="gap:10px;">
			<a class="btn btn-danger" href="/fornecedores"><i class="la la-close"></i> Cancelar</a>
			<button type="submit" class="btn btn-success"><i class="la la-check"></i> Salvar</button>
		</div>
	</div>
</form>
</div>
</div>
<script>
(function(){
	function onlyDigits(s){ return String(s||'').replace(/\D/g,''); }

	function maskCep(v){
		v = onlyDigits(v).slice(0,8);
		if(v.length > 5) return v.slice(0,5)+'-'+v.slice(5);
		return v;
	}

	var cepEl = document.getElementById('cep');
	if(cepEl){
		cepEl.addEventListener('input', function(){ this.value = maskCep(this.value); });
		cepEl.addEventListener('blur', function(){ if(onlyDigits(this.value).length===8) buscarCep(); });
	}
	var btnCep = document.getElementById('btn-busca-cep');
	if(btnCep) btnCep.addEventListener('click', buscarCep);

	function buscarCep(){
		var cep = onlyDigits(document.getElementById('cep').value);
		if(cep.length !== 8){
			if(window.swal) swal('Atenção','Informe um CEP válido com 8 dígitos.','warning');
			return;
		}
		btnCep && (btnCep.disabled = true);
		fetch('https://viacep.com.br/ws/'+cep+'/json/')
			.then(function(r){ return r.json(); })
			.then(function(d){
				if(d.erro){ if(window.swal) swal('CEP','CEP não encontrado.','error'); return; }
				if(d.logradouro) document.getElementById('rua').value = d.logradouro;
				if(d.bairro) document.getElementById('bairro').value = d.bairro;
				if(d.uf){
					var uf = document.getElementById('sigla_uf');
					if(uf) uf.value = d.uf;
				}
				selecionarCidade(d.localidade, d.uf);
				if(window.swal) swal('OK','Endereço preenchido pelo CEP.','success');
			})
			.catch(function(){ if(window.swal) swal('Erro','Falha ao consultar CEP.','error'); })
			.finally(function(){ btnCep && (btnCep.disabled = false); });
	}

	function selecionarCidade(nome, uf){
		var sel = document.getElementById('kt_select2_1');
		if(!sel || !nome) return;
		nome = String(nome).toLowerCase();
		uf = String(uf||'').toUpperCase();
		var found = null;
		for(var i=0;i<sel.options.length;i++){
			var o = sel.options[i];
			var txt = (o.text||'').toLowerCase();
			var ouf = (o.getAttribute('data-uf')||'').toUpperCase();
			if(txt.indexOf(nome) === 0 && (!uf || ouf === uf)){ found = o.value; break; }
			if(txt.indexOf(nome) >= 0 && ouf === uf){ found = o.value; }
		}
		if(found){
			sel.value = found;
			if(window.jQuery && jQuery(sel).data('select2')) jQuery(sel).val(found).trigger('change');
		}
	}

	var btnCnpj = document.getElementById('btn-busca-cnpj');
	if(btnCnpj) btnCnpj.addEventListener('click', buscarCnpj);

	function buscarCnpj(){
		var doc = onlyDigits(document.getElementById('cpf_cnpj').value);
		if(doc.length !== 14){
			if(window.swal) swal('CNPJ','Informe um CNPJ com 14 dígitos.','warning');
			return;
		}
		btnCnpj.disabled = true;
		fetch('https://brasilapi.com.br/api/cnpj/v1/'+doc)
			.then(function(r){
				if(!r.ok) throw new Error('CNPJ não encontrado');
				return r.json();
			})
			.then(function(d){
				if(d.razao_social) document.getElementById('razao_social').value = d.razao_social;
				if(d.nome_fantasia) document.getElementById('nome_fantasia').value = d.nome_fantasia || d.razao_social;
				if(d.ddd_telefone_1) document.getElementById('telefone').value = d.ddd_telefone_1;
				if(d.email) document.getElementById('email').value = d.email;
				if(d.cep) document.getElementById('cep').value = maskCep(d.cep);
				if(d.logradouro) document.getElementById('rua').value = d.logradouro;
				if(d.numero) document.getElementById('numero').value = d.numero;
				if(d.bairro) document.getElementById('bairro').value = d.bairro;
				if(d.uf){
					var uf = document.getElementById('sigla_uf');
					if(uf) uf.value = d.uf;
				}
				selecionarCidade(d.municipio, d.uf);
				if(window.swal) swal('OK','Dados do CNPJ carregados.','success');
			})
			.catch(function(err){
				if(window.swal) swal('CNPJ', err.message || 'Não foi possível consultar o CNPJ.','error');
			})
			.finally(function(){ btnCnpj.disabled = false; });
	}

	// Toggle label CPF/CNPJ
	function syncTipo(){
		var jur = document.getElementById('pessoaJuridica');
		var lbl = document.getElementById('lbl_cpf_cnpj');
		if(lbl) lbl.textContent = (jur && jur.checked) ? 'CNPJ' : 'CPF';
	}
	document.getElementById('pessoaFisica') && document.getElementById('pessoaFisica').addEventListener('change', syncTipo);
	document.getElementById('pessoaJuridica') && document.getElementById('pessoaJuridica').addEventListener('change', syncTipo);
	syncTipo();
})();
</script>
@endsection
