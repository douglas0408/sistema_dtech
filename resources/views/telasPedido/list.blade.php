@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Telas de Pedido (Cozinha)</h3>
			<span class="subtitle">Total: {{ count($telas) }} registro(s)</span>
		</div>
		<a href="/telasPedido/new" class="btn btn-success">
			<i class="la la-plus"></i> Nova Tela
		</a>
	</div>

	<div class="row">
		@forelse($telas as $t)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div>
					<div class="nome">{{ $t->nome }}</div>
					<div class="info">
						@if(isset($t->alerta_amarelo))<div><b>Alerta amarelo:</b> {{ $t->alerta_amarelo }} min</div>@endif
						@if(isset($t->alerta_vermelho))<div><b>Alerta vermelho:</b> {{ $t->alerta_vermelho }} min</div>@endif
					</div>
				</div>
				<div class="acoes">
					<a href="/telasPedido/edit/{{ $t->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/telasPedido/delete/{{ $t->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12"><div class="alert alert-light text-center">Nenhuma tela cadastrada.</div></div>
		@endforelse
	</div>

</div>
</div>
@endsection
