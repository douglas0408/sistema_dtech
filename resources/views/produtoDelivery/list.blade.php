@extends('default.layout')
@section('content')

<style>
.pd-wrap { max-width: 1200px; margin: 0 auto; }
.pd-header {
	display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
	gap: 12px; margin-bottom: 18px;
}
.pd-header h3 {
	margin: 0; font-size: 20px; font-weight: 800; text-transform: uppercase; color: #181C32;
}
.pd-header .sub { font-size: 13px; color: #7E8299; }
.pd-search {
	background: #fff; border: 1px solid #E4E8F0; border-radius: 12px;
	padding: 14px 16px; margin-bottom: 16px;
}
.pd-card {
	background: #fff; border: 1px solid #E4E8F0; border-radius: 14px;
	padding: 14px; height: 100%; display: flex; flex-direction: column;
	transition: box-shadow .15s ease, border-color .15s ease;
}
.pd-card:hover { border-color: #3699FF; box-shadow: 0 6px 18px rgba(54,153,255,.12); }
.pd-card .thumb {
	width: 100%; height: 120px; border-radius: 10px; object-fit: cover;
	background: #F3F6F9; margin-bottom: 10px;
}
.pd-card .nome {
	font-size: 14px; font-weight: 700; color: #181C32; line-height: 1.3;
	min-height: 36px; margin-bottom: 6px;
}
.pd-card .info { font-size: 12px; color: #7E8299; margin-bottom: 10px; flex: 1; }
.pd-card .info b { color: #3F4254; }
.pd-card .acoes {
	display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; padding-top: 8px;
	border-top: 1px solid #F3F6F9;
}
.pd-card .acoes .btn {
	font-size: 11px; font-weight: 700; border-radius: 8px; padding: 4px 8px;
}
.pd-badge {
	display: inline-block; font-size: 10px; font-weight: 700; padding: 2px 8px;
	border-radius: 6px; margin-right: 4px; margin-top: 4px;
}
.pd-badge-ok { background: #E8FFF3; color: #1BC5BD; }
.pd-badge-off { background: #F3F6F9; color: #7E8299; }
.pd-badge-star { background: #FFF4DE; color: #FFA800; }
.pd-badge-pizza { background: #EEE5FF; color: #8950FC; }
</style>

<div class="pd-wrap">

	<div class="pd-header">
		<div>
			<h3>Produtos Delivery</h3>
			<span class="sub">Total: <strong>{{ is_countable($produtos) ? count($produtos) : 0 }}</strong> registro(s)</span>
		</div>
		<a href="/deliveryProduto/new" class="btn btn-success font-weight-bold">
			<i class="la la-plus"></i> Novo Produto
		</a>
	</div>

	<div class="pd-search">
		<form method="get" action="/deliveryProduto/pesquisa" class="row align-items-end">
			<div class="col-md-8 mb-2 mb-md-0">
				<label class="font-weight-bold" style="font-size:12px;">Buscar produto</label>
				<input type="text" name="pesquisa" class="form-control"
					value="{{ isset($pesquisa) ? $pesquisa : '' }}"
					placeholder="Nome do produto...">
			</div>
			<div class="col-md-4">
				<button type="submit" class="btn btn-light-primary font-weight-bold btn-block">
					<i class="la la-search"></i> Buscar
				</button>
			</div>
		</form>
	</div>

	<div class="row">
		@forelse($produtos as $p)
		@php
			$nome = $p->produto->nome ?? ($p->nome ?? 'Produto');
			$isPizza = isset($p->pizza) && count($p->pizza) > 0;
			$temGaleria = isset($p->galeria) && count($p->galeria) > 0;
			$img = $temGaleria ? '/imagens_produtos/'.$p->galeria[0]->path : '/imgs/no_image.png';
		@endphp
		<div class="col-sm-12 col-md-6 col-xl-3 mb-4">
			<div class="pd-card">
				<img src="{{ $img }}" alt="" class="thumb" onerror="this.src='/imgs/no_image.png'">

				<div class="nome">{{ $nome }}</div>

				<div class="info">
					@if($isPizza)
						<div>
							<b>Valores (pizza):</b>
							@foreach($p->pizza as $key => $pz)
								R$ {{ number_format($pz->valor ?? 0, 2, ',', '.') }}{{ $key < count($p->pizza)-1 ? ' | ' : '' }}
							@endforeach
						</div>
						<span class="pd-badge pd-badge-pizza">Pizza</span>
					@else
						<div><b>Valor:</b> R$ {{ number_format($p->valor ?? 0, 2, ',', '.') }}</div>
					@endif

					@if(isset($p->categoria) && $p->categoria)
						<div><b>Categoria:</b> {{ $p->categoria->nome ?? '--' }}</div>
					@endif

					@if(!empty($p->status))
						<span class="pd-badge pd-badge-ok">Ativo</span>
					@else
						<span class="pd-badge pd-badge-off">Inativo</span>
					@endif

					@if(!empty($p->destaque))
						<span class="pd-badge pd-badge-star">Destaque</span>
					@endif
				</div>

				<div class="acoes">
					<a href="/deliveryProduto/edit/{{ $p->id }}" class="btn btn-sm btn-primary" title="Editar">
						<i class="la la-edit"></i> Editar
					</a>
					<a href="/deliveryProduto/push/{{ $p->id }}" class="btn btn-sm btn-info" title="Criar Push">
						<i class="la la-bell"></i> Push
					</a>
					<a href="/deliveryProduto/galeria/{{ $p->id }}" class="btn btn-sm btn-success" title="Imagens">
						<i class="la la-image"></i> Imagens
					</a>
					<a href="/deliveryProduto/adicionais/{{ $p->id }}" class="btn btn-sm btn-warning" title="Ingredientes">
						<i class="la la-plus-circle"></i> Ingredientes
					</a>
					<a href="#!" class="btn btn-sm btn-danger" title="Remover"
						onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/deliveryProduto/delete/{{ $p->id }}"}})'>
						<i class="la la-trash"></i> Remover
					</a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12">
			<div class="alert alert-light text-center">Nenhum produto delivery cadastrado.</div>
		</div>
		@endforelse
	</div>

	@if(isset($links) && method_exists($produtos, 'links'))
	<div class="d-flex justify-content-center mt-2 mb-4">
		{{ $produtos->links() }}
	</div>
	@endif

</div>

@endsection
