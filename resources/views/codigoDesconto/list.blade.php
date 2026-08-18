@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Cupons / Códigos de Desconto</h3>
			<span class="subtitle">Total: {{ count($codigos) }} registro(s)</span>
		</div>
		<a href="/codigoDesconto/new" class="btn btn-success"><i class="la la-plus"></i> Novo Código</a>
	</div>

	<div class="row">
		@forelse($codigos as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div>
					<div class="nome">{{ $c->codigo }}</div>
					<div class="info">
						<div><b>Valor:</b> {{ $c->valor }} @if(($c->tipo ?? '') == 'perc' || ($c->tipo ?? '') == 'percentual')%@else R$@endif</div>
						@if(isset($c->tipo))<div><b>Tipo:</b> {{ $c->tipo }}</div>@endif
						<div><b>Ativo:</b> {{ !empty($c->ativo) ? 'Sim' : 'Não' }}</div>
						@if(isset($c->cliente) && $c->cliente)<div><b>Cliente:</b> {{ $c->cliente->nome ?? '' }}</div>@endif
					</div>
				</div>
				<div class="acoes">
					<a href="/codigoDesconto/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					@if(!empty($c->push))<a href="/codigoDesconto/push/{{ $c->id }}" class="btn btn-sm btn-info"><i class="la la-bell"></i> Push</a>@endif
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/codigoDesconto/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12"><div class="alert alert-light text-center">Nenhum código cadastrado.</div></div>
		@endforelse
	</div>

</div>
</div>
@endsection
