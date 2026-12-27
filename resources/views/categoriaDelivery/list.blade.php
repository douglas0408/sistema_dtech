@extends('default.layout')
@section('content')
<style>
.catd-page{max-width:1180px;margin:0 auto;padding:8px 12px 28px}
.catd-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}
.catd-head h3{margin:0;font-size:22px;font-weight:800;color:#1B1D29}
.catd-head .sub{color:#7E8299;font-weight:600;font-size:13px}
.catd-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:992px){.catd-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.catd-grid{grid-template-columns:1fr}}
.catd-card{background:#fff;border:1px solid #E8ECF3;border-radius:16px;overflow:hidden;box-shadow:0 8px 22px rgba(27,29,41,.05);display:flex;flex-direction:column;min-height:220px}
.catd-img{height:140px;background:#F4F6FA;display:flex;align-items:center;justify-content:center;overflow:hidden}
.catd-img img{width:100%;height:100%;object-fit:cover}
.catd-img .ph{font-size:42px;color:#C9CED8}
.catd-body{padding:14px 16px 16px;display:flex;flex-direction:column;gap:8px;flex:1}
.catd-nome{font-size:18px;font-weight:800;color:#1B1D29;line-height:1.25;word-break:break-word}
.catd-desc{font-size:13px;color:#5E6278;line-height:1.35;min-height:18px}
.catd-meta{font-size:12px;font-weight:700;color:#3699FF}
.catd-acoes{display:flex;gap:8px;margin-top:auto}
.catd-acoes .btn{flex:1;font-weight:700}
.catd-empty{background:#fff;border:1px dashed #D7DCE5;border-radius:14px;padding:28px;text-align:center;color:#7E8299;font-weight:600}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="catd-page">
		<div class="catd-head">
			<div>
				<h3>Categorias Delivery</h3>
				<div class="sub">{{ count($categorias) }} categoria(s)</div>
			</div>
			<a href="/deliveryCategoria/new" class="btn btn-success"><i class="la la-plus"></i> Nova categoria</a>
		</div>

		@if(count($categorias))
		<div class="catd-grid">
			@foreach($categorias as $c)
			<div class="catd-card">
				<div class="catd-img">
					@if(!empty($c->path))
					<img src="/imagens_categorias/{{ $c->path }}" alt="{{ $c->nome }}" onerror="this.parentNode.innerHTML='<span class=ph><i class=la la-image></i></span>'">
					@else
					<span class="ph"><i class="la la-image"></i></span>
					@endif
				</div>
				<div class="catd-body">
					<div class="catd-nome">{{ $c->nome }}</div>
					<div class="catd-desc">{{ !empty($c->descricao) ? \Illuminate\Support\Str::limit($c->descricao, 90) : 'Sem descrição' }}</div>
					@if(isset($c->produtos))
					<div class="catd-meta">{{ is_countable($c->produtos) ? count($c->produtos) : 0 }} produto(s)</div>
					@endif
					<div class="catd-acoes">
						<a href="/deliveryCategoria/ingredientes/{{ $c->id }}" class="btn btn-sm btn-info"><i class="la la-list"></i> Ingredientes</a>
						<a href="/deliveryCategoria/edit/{{ $c->id }}" class="btn btn-sm btn-primary"><i class="la la-edit"></i> Editar</a>
						<a href="#!" class="btn btn-sm btn-danger" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/deliveryCategoria/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
					</div>
				</div>
			</div>
			@endforeach
		</div>
		@else
		<div class="catd-empty">Nenhuma categoria cadastrada.</div>
		@endif
	</div>
</div>
@endsection
