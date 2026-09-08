@extends('default.layout')
@section('content')
<style>
.forn-wrap{max-width:1200px;margin:0 auto;}
.forn-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px;}
.forn-head h3{margin:0;font-weight:800;font-size:22px;color:#1a1a2e;}
.forn-head .sub{color:#7E8299;font-weight:600;font-size:13px;}
.forn-search{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;}
.forn-search input{min-width:240px;border-radius:10px;border:1.5px solid #E4E8F0;padding:10px 14px;font-weight:600;}
.forn-card{border:1.5px solid #E4E8F0;border-radius:14px;padding:16px;background:#fff;height:100%;display:flex;flex-direction:column;justify-content:space-between;transition:.15s;}
.forn-card:hover{border-color:#3699FF;box-shadow:0 6px 20px rgba(54,153,255,.12);}
.forn-card .nome{font-weight:800;font-size:15px;color:#1a1a2e;margin-bottom:6px;}
.forn-card .info{font-size:13px;color:#5E6278;font-weight:600;line-height:1.55;}
.forn-card .acoes{display:flex;gap:8px;margin-top:14px;flex-wrap:wrap;}
.btn-forn{border-radius:10px;font-weight:700;padding:8px 14px;}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container forn-wrap">
	<div class="forn-head">
		<div>
			<h3>Fornecedores</h3>
			<span class="sub">Total: {{ count($fornecedores) }} registro(s)</span>
		</div>
		<a href="/fornecedores/new" class="btn btn-success btn-forn"><i class="la la-plus"></i> Novo fornecedor</a>
	</div>
	<div class="forn-search">
		<input type="text" id="forn-busca" class="form-control" placeholder="Buscar por nome, CNPJ, cidade...">
	</div>
	<div class="row" id="forn-grid">
		@forelse($fornecedores as $c)
		<div class="col-sm-12 col-md-6 col-xl-4 mb-4 forn-item"
			data-q="{{ strtolower(($c->razao_social??'').' '.($c->nome_fantasia??'').' '.($c->cpf_cnpj??'').' '.($c->cidade->nome??'').' '.($c->cidade->uf??'')) }}">
			<div class="forn-card">
				<div>
					<div class="nome">#{{ $c->id }} — {{ $c->razao_social }}</div>
					<div class="info">
						@if(!empty($c->nome_fantasia))<div><b>Fantasia:</b> {{ $c->nome_fantasia }}</div>@endif
						@if(!empty($c->cpf_cnpj))<div><b>CPF/CNPJ:</b> {{ $c->cpf_cnpj }}</div>@endif
						@if(!empty($c->telefone) || !empty($c->celular))
						<div><b>Tel:</b> {{ $c->telefone ?: $c->celular }}</div>
						@endif
						@if($c->cidade)
						<div><b>Cidade:</b> {{ $c->cidade->nome }}/{{ $c->cidade->uf }}</div>
						@endif
					</div>
				</div>
				<div class="acoes">
					<a href="/fornecedores/edit/{{ $c->id }}" class="btn btn-sm btn-primary btn-forn"><i class="la la-edit"></i> Editar</a>
					<a href="#!" class="btn btn-sm btn-danger btn-forn" onclick='swal("Atenção!", "Deseja remover este registro?", "warning").then((sim)=>{if(sim){location.href="/fornecedores/delete/{{ $c->id }}"}})'><i class="la la-trash"></i></a>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12">
			<div class="alert alert-light text-center" style="border-radius:12px;font-weight:700;">Nenhum fornecedor cadastrado.</div>
		</div>
		@endforelse
	</div>
</div>
</div>
<script>
(function(){
	var inp = document.getElementById('forn-busca');
	if(!inp) return;
	inp.addEventListener('input', function(){
		var q = (inp.value||'').toLowerCase().trim();
		document.querySelectorAll('.forn-item').forEach(function(el){
			el.style.display = (!q || (el.getAttribute('data-q')||'').indexOf(q) >= 0) ? '' : 'none';
		});
	});
})();
</script>
@endsection
