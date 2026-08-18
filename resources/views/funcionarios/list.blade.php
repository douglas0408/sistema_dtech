@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Funcionários</h3>
			<span class="subtitle">Total: {{ count($funcionarios) }} registro(s)</span>
		</div>
		<div>
			<a href="/funcionarios/comissao" class="btn btn-warning mr-2"><i class="la la-money"></i> Comissões</a>
			<a href="/funcionarios/new" class="btn btn-success"><i class="la la-plus"></i> Novo Funcionário</a>
		</div>
	</div>

	<div class="row">
		@forelse($funcionarios as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div>
					<div class="nome">{{ $c->id }} — {{ $c->nome }}</div>
					<div class="info">
						@if(!empty($c->cpf))<div><b>CPF:</b> {{ $c->cpf }}</div>@endif
						@if(!empty($c->rg))<div><b>RG:</b> {{ $c->rg }}</div>@endif
						@if(!empty($c->rua))<div><b>End:</b> {{ $c->rua }}@if(!empty($c->numero)), {{ $c->numero }}@endif</div>@endif
						@if(!empty($c->bairro))<div><b>Bairro:</b> {{ $c->bairro }}</div>@endif
					</div>
				</div>
				<div class="acoes">
					<a href="/funcionarios/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					<a href="/funcionarios/contatos/{{ $c->id }}" class="btn btn-sm btn-info"><i class="la la-phone"></i> Contatos</a>
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/funcionarios/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12"><div class="alert alert-light text-center">Nenhum funcionário cadastrado.</div></div>
		@endforelse
	</div>

</div>
</div>
@endsection
