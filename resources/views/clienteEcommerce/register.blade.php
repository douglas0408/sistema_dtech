@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">
		<div class="card card-custom gutter-b">
			<form method="post" action="{{ isset($cliente) ? '/clienteEcommerce/update' : '/clienteEcommerce/save' }}">
				@csrf
				<input type="hidden" name="id" value="{{ isset($cliente) ? $cliente->id : 0 }}">
				<div class="card-header">
					<h3 class="card-title">{{ isset($cliente) ? 'Editar' : 'Novo' }} Cliente Ecommerce</h3>
				</div>
				<div class="card-body">
					@if($errors->any())
						<div class="alert alert-danger">
							<ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
						</div>
					@endif
					<div class="row">
						<div class="form-group col-md-6">
							<label>Nome *</label>
							<input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome', $cliente->nome ?? '') }}" required maxlength="50">
							@error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="form-group col-md-6">
							<label>Sobrenome *</label>
							<input type="text" name="sobre_nome" class="form-control @error('sobre_nome') is-invalid @enderror" value="{{ old('sobre_nome', $cliente->sobre_nome ?? '') }}" required maxlength="50">
							@error('sobre_nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="form-group col-md-6">
							<label>CPF *</label>
							<input type="text" name="cpf" id="cpf" class="form-control @error('cpf') is-invalid @enderror" value="{{ old('cpf', $cliente->cpf ?? '') }}" required maxlength="14" placeholder="000.000.000-00">
							@error('cpf')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="form-group col-md-6">
							<label>Telefone *</label>
							<input type="text" name="telefone" id="telefone" class="form-control @error('telefone') is-invalid @enderror" value="{{ old('telefone', $cliente->telefone ?? '') }}" required maxlength="20" placeholder="(00) 00000-0000">
							@error('telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="form-group col-md-6">
							<label>E-mail *</label>
							<input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $cliente->email ?? '') }}" required maxlength="80">
							@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="form-group col-md-6">
							<label>Senha @if(isset($cliente))(deixe em branco para manter)@else*@endif</label>
							<input type="password" name="senha" class="form-control @error('senha') is-invalid @enderror" value="" @if(!isset($cliente)) required @endif minlength="4" maxlength="30" autocomplete="new-password">
							@error('senha')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="form-group col-md-6">
							<label>Status da conta</label>
							<select name="status" class="form-control">
								@php $st = (int) old('status', isset($cliente) ? $cliente->status : 1); @endphp
								<option value="1" @if($st === 1) selected @endif>Ativo (pode logar na loja)</option>
								<option value="0" @if($st === 0) selected @endif>Inativo / aguardando ativação</option>
							</select>
						</div>
					</div>
				</div>
				<div class="card-footer">
					<a href="/clienteEcommerce" class="btn btn-secondary">Cancelar</a>
					<button type="submit" class="btn btn-success">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
@section('javascript')
<script>
(function(){
  function maskCPF(v){v=(v||'').replace(/\D/g,'').slice(0,11);v=v.replace(/(\d{3})(\d)/,'$1.$2');v=v.replace(/(\d{3})(\d)/,'$1.$2');v=v.replace(/(\d{3})(\d{1,2})$/,'$1-$2');return v;}
  function maskTel(v){v=(v||'').replace(/\D/g,'').slice(0,11);if(v.length>10)return v.replace(/(\d{2})(\d{5})(\d{0,4})/,'($1) $2-$3');if(v.length>6)return v.replace(/(\d{2})(\d{4})(\d{0,4})/,'($1) $2-$3');if(v.length>2)return v.replace(/(\d{2})(\d{0,5})/,'($1) $2');return v;}
  var c=document.getElementById('cpf'), t=document.getElementById('telefone');
  if(c){c.addEventListener('input',function(){this.value=maskCPF(this.value)});c.value=maskCPF(c.value)}
  if(t){t.addEventListener('input',function(){this.value=maskTel(this.value)});t.value=maskTel(t.value)}
})();
</script>
@endsection
