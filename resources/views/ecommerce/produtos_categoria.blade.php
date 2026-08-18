@extends('ecommerce.default')
@section('content')

<section class="from-blog spad">
	<div class="container-fluid px-2 px-md-3">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title from-blog__title">
					@if($categoria != null)
					<h2>Produtos da categoria: <strong style="color: var(--color-default);">{{$categoria->nome}}</strong></h2>
					@else
					<h2>Pesquisa: <strong style="color: var(--color-default);">{{$pesquisa}}</strong></h2>
					@endif
				</div>
			</div>
		</div>

		@if(sizeof($produtos) > 0)
		<div class="row">
			@foreach($produtos as $p)
			@php
				$img = (isset($p->galeria) && sizeof($p->galeria) > 0)
					? '/ecommerce/produtos/'.$p->galeria[0]->img
					: '/ecommerce/logo.png';
				$nome = optional($p->produto)->nome ?? 'Produto';
			@endphp
			<div class="col-6 col-md-4 col-lg-3">
				<div class="featured__item" style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:14px;">
					<a href="{{$rota}}/{{$p->id}}/verProduto">
						<div style="height:160px;background:url('{{$img}}') center/cover no-repeat;background-color:#f1f5f9;"></div>
					</a>
					<div style="padding:12px;">
						<h6 style="margin:0 0 6px;font-weight:700;font-size:14px;">
							<a href="{{$rota}}/{{$p->id}}/verProduto" style="color:#0f172a;">{{$nome}}</a>
						</h6>
						<h5 style="margin:0;color:var(--color-default,#16a34a);font-weight:900;">
							R$ {{ number_format($p->valor, 2, ',', '.') }}
						</h5>
						<a href="{{$rota}}/{{$p->id}}/verProduto" class="blog__btn" style="display:inline-block;margin-top:8px;font-size:13px;font-weight:700;">VER MAIS</a>
					</div>
				</div>
			</div>
			@endforeach
		</div>
		@else
		<h2>Categoria sem produtos cadastrados <strong class="text-danger">:(</strong></h2>
		@endif
	</div>
</section>

@endsection
