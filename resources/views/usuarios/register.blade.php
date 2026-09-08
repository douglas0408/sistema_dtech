@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:720px;">

	<div class="dtech-page-header" style="margin-bottom:16px;">
		<h3 class="dtech-page-title" style="margin:0;">{{ isset($usuario) ? 'Editar usuário' : 'Novo usuário' }}</h3>
		<span class="subtitle">Dados de acesso ao sistema</span>
	</div>

	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif

	<div class="card" style="border:1.5px solid #E4E8F0;border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,.05);">
		<form method="post" action="{{{ isset($usuario) ? '/usuarios/update' : '/usuarios/save' }}}">
			@csrf
			@if(isset($usuario))
			<input type="hidden" name="id" value="{{ $usuario->id }}">
			@endif

			<div class="card-body" style="padding:22px;">
				<div class="form-group">
					<label style="font-weight:700;">Nome</label>
					<input type="text" class="form-control form-control-lg @if($errors->has('nome')) is-invalid @endif"
						name="nome" value="{{ isset($usuario) ? $usuario->nome : old('nome') }}" required
						style="border-radius:12px;min-height:48px;">
					@if($errors->has('nome'))
					<div class="invalid-feedback">{{ $errors->first('nome') }}</div>
					@endif
				</div>

				<div class="form-group">
					<label style="font-weight:700;">Login</label>
					<input type="text" class="form-control form-control-lg @if($errors->has('login')) is-invalid @endif"
						name="login" value="{{ isset($usuario) ? $usuario->login : old('login') }}" required
						style="border-radius:12px;min-height:48px;" autocomplete="off">
					@if($errors->has('login'))
					<div class="invalid-feedback">{{ $errors->first('login') }}</div>
					@endif
				</div>

				<div class="form-group">
					<label style="font-weight:700;">Senha @if(isset($usuario))<small class="text-muted">(deixe em branco para não alterar)</small>@endif</label>
					<input type="password" class="form-control form-control-lg @if($errors->has('senha')) is-invalid @endif"
						name="senha" value="" {{ isset($usuario) ? '' : 'required' }}
						style="border-radius:12px;min-height:48px;" autocomplete="new-password">
					@if($errors->has('senha'))
					<div class="invalid-feedback">{{ $errors->first('senha') }}</div>
					@endif
				</div>

				<div class="form-group" style="margin-top:8px;">
					<label style="font-weight:700;display:flex;align-items:center;gap:10px;cursor:pointer;">
						<input type="checkbox" name="adm" value="1"
							@if(isset($usuario->adm) && $usuario->adm) checked @endif
							style="width:18px;height:18px;">
						Administrador (vê todos os menus e gerencia usuários)
					</label>
				</div>

				@if(isset($usuario))
				<div style="background:#F8F9FC;border:1px solid #EEF1F6;border-radius:12px;padding:14px;margin-top:12px;">
					<div style="font-weight:800;margin-bottom:6px;">Permissões de menu</div>
					<p style="margin:0 0 10px;color:#7E8299;font-size:13px;">
						O controle de acesso aos menus do sistema fica na tela de permissões.
					</p>
					<a href="/usuarios/permissoes/{{ $usuario->id }}" class="btn btn-info">
						<i class="la la-lock"></i> Configurar permissões
					</a>
				</div>
				@else
				<div style="background:#E8FFF3;border:1px solid #C9F7F5;border-radius:12px;padding:14px;margin-top:12px;color:#0BB783;font-weight:600;font-size:13px;">
					Após salvar, você será direcionado para escolher as permissões de menu deste usuário.
				</div>
				@endif
			</div>

			<div class="card-footer" style="display:flex;gap:10px;flex-wrap:wrap;padding:16px 22px;background:#FAFBFC;border-top:1px solid #EEF1F6;">
				<a class="btn btn-secondary" href="/usuarios"><i class="la la-close"></i> Cancelar</a>
				<button type="submit" class="btn btn-success"><i class="la la-check"></i> Salvar</button>
			</div>
		</form>
	</div>

</div>
</div>
@endsection
