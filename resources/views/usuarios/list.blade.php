@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
		<div>
			<h3 class="dtech-page-title" style="margin:0;">Usuários</h3>
			<span class="subtitle">Total: {{ count($usuarios) }} registro(s)</span>
		</div>
		<a href="/usuarios/new" class="btn btn-success"><i class="la la-plus"></i> Novo Usuário</a>
	</div>

	@if(session('mensagem_sucesso'))
	<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
	@endif
	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif

	<div class="row">
		@forelse($usuarios as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card" style="border:1.5px solid #E4E8F0;border-radius:14px;padding:16px;background:#fff;box-shadow:0 4px 14px rgba(0,0,0,.04);height:100%;display:flex;flex-direction:column;justify-content:space-between;gap:12px;">
				<div>
					<div class="nome" style="font-size:16px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">{{ $c->id }} — {{ $c->nome }}</div>
					<div class="info" style="font-size:13px;color:#5E6278;line-height:1.5;">
						@if(!empty($c->login))<div><b>Login:</b> {{ $c->login }}</div>@endif
						<div><b>Admin:</b> {{ !empty($c->adm) ? 'Sim' : 'Não' }}</div>
						<div>
							<b>Menu:</b>
							@if(empty($c->permissoes))
								<span style="color:#0BB783;font-weight:700;">Acesso total</span>
							@else
								<span style="color:#FFA800;font-weight:700;">Personalizado</span>
							@endif
						</div>
					</div>
				</div>
				<div class="acoes" style="display:flex;flex-wrap:wrap;gap:8px;">
					<a href="/usuarios/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					<a href="/usuarios/permissoes/{{ $c->id }}" class="btn btn-sm btn-info"><i class="la la-lock"></i> Permissões</a>
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/usuarios/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12"><div class="alert alert-light text-center">Nenhum usuário cadastrado.</div></div>
		@endforelse
	</div>

</div>
</div>
@endsection
