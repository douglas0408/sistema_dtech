@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">

	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Categorias Delivery</h3>
			<span class="subtitle">Total: {{ count($categorias) }} registro(s)</span>
		</div>
		<a href="/deliveryCategoria/new" class="btn btn-success"><i class="la la-plus"></i> Nova Categoria</a>
	</div>

	<div class="row">
		@forelse($categorias as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
			<div class="dtech-item-card">
				<div class="d-flex align-items-start">
					@if(!empty($c->path))
					<img src="/imagens_categorias/{{ $c->path }}" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:10px;margin-right:12px;" onerror="this.style.display='none'">
					@endif
					<div>
						<div class="nome">{{ $c->nome }}</div>
						<div class="info">
							@if(!empty($c->descricao))<div>{{ \Illuminate\Support\Str::limit($c->descricao, 80) }}</div>@endif
							@if(isset($c->produtos))<div><b>Produtos:</b> {{ is_countable($c->produtos) ? count($c->produtos) : '' }}</div>@endif
						</div>
					</div>
				</div>
				<div class="acoes">
					<a href="/deliveryCategoria/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
					<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/deliveryCategoria/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12"><div class="alert alert-light text-center">Nenhuma categoria cadastrada.</div></div>
		@endforelse
	</div>

</div>
</div>
@endsection
