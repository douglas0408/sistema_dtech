@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Fornecedores</h3>
			<span class="subtitle">Total: {{ count($fornecedores) }} registro(s)</span>
		</div>
		<a href="/fornecedores/new" class="btn btn-success">
			<i class="la la-plus"></i> Novo Fornecedor
		</a>
	</div>

	<div class="row">
		@forelse($fornecedores as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div>
					<div class="nome">{{ $c->id }} — {{ $c->razao_social }}</div>
					<div class="info">
						@if(!empty($c->nome_fantasia))<div><b>Fantasia:</b> {{ $c->nome_fantasia }}</div>@endif
						@if(!empty($c->cpf_cnpj))<div><b>CPF/CNPJ:</b> {{ $c->cpf_cnpj }}</div>@endif
						@if(!empty($c->telefone))<div><b>Tel:</b> {{ $c->telefone }}</div>@endif
						@if(!empty($c->cidade))<div><b>Cidade:</b> {{ $c->cidade }}@if(!empty($c->uf))/{{ $c->uf }}@endif</div>@endif
					</div>
				</div>
				<div class="acoes">
					<a href="/fornecedores/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/fornecedores/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12">
			<div class="alert alert-light text-center">Nenhum fornecedor cadastrado.</div>
		</div>
		@endforelse
	</div>

</div>
</div>
@endsection
