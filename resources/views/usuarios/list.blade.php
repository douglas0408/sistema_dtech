@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Usuários</h3>
			<span class="subtitle">Total: {{ count($usuarios) }} registro(s)</span>
		</div>
		<a href="/usuarios/new" class="btn btn-success"><i class="la la-plus"></i> Novo Usuário</a>
	</div>

	<div class="row">
		@forelse($usuarios as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div>
					<div class="nome">{{ $c->id }} — {{ $c->nome }}</div>
					<div class="info">
						@if(!empty($c->login))<div><b>Login:</b> {{ $c->login }}</div>@endif
						<div><b>Admin:</b> {{ !empty($c->adm) ? 'Sim' : 'Não' }}</div>
					</div>
				</div>
				<div class="acoes">
					<a href="/usuarios/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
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
