@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Bairros Delivery</h3>
			<span class="subtitle">Total: {{ count($bairros) }} registro(s)</span>
		</div>
		<a href="/bairrosDelivery/new" class="btn btn-success"><i class="la la-plus"></i> Novo Bairro</a>
	</div>

	<div class="row">
		@forelse($bairros as $b)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div>
					<div class="nome">{{ $b->nome }}</div>
					<div class="info">
						<div><b>Taxa entrega:</b> R$ {{ number_format($b->valor_entrega ?? 0, 2, ',', '.') }}</div>
						@if(isset($b->valor_repasse))<div><b>Repasse:</b> R$ {{ number_format($b->valor_repasse ?? 0, 2, ',', '.') }}</div>@endif
					</div>
				</div>
				<div class="acoes">
					<a href="/bairrosDelivery/edit/{{ $b->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/bairrosDelivery/delete/{{ $b->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12"><div class="alert alert-light text-center">Nenhum bairro cadastrado.</div></div>
		@endforelse
	</div>

</div>
</div>
@endsection
