@extends('default.layout')
@section('content')
<style>
.mf-wrap{max-width:1100px;margin:0 auto}
.mf-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:900px){.mf-grid{grid-template-columns:1fr}}
.mf-card{background:#fff;border:1px solid #E4E8F0;border-radius:12px;padding:16px}
.mf-prod{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:10px;max-height:360px;overflow:auto}
.mf-p{border:1px solid #E4E8F0;border-radius:10px;padding:10px;text-align:center;cursor:default}
.mf-p strong{display:block;font-size:13px;min-height:32px}
</style>
<div class="content">
<div class="container mf-wrap">
	<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
		<h2 style="font-weight:800;margin:0">Frente de Pedido — Mercado</h2>
		<div>
			<a href="/clientesMercado" class="btn btn-outline-info btn-sm">Clientes</a>
			<a href="/mercadoPedido" class="btn btn-outline-secondary btn-sm">Lista de pedidos</a>
			<a href="/mercado" target="_blank" class="btn btn-outline-primary btn-sm">Webapp</a>
		</div>
	</div>
	@if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
	@if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

	<div class="mf-grid">
		<div class="mf-card">
			<h5 style="font-weight:800">1. Cliente existente</h5>
			<select id="cliente_id" class="form-control mb-2">
				<option value="">Selecione o cliente</option>
				@foreach($clientes as $c)
				<option value="{{ $c->id }}">{{ $c->nome }} — {{ $c->telefone }}</option>
				@endforeach
			</select>
			<button type="button" class="btn btn-success btn-block" id="btn-abrir">Abrir / continuar pedido</button>
			<hr>
			<h5 style="font-weight:800">2. Novo cliente</h5>
			<form method="post" action="/mercadoPedido/frente/novoCliente">
				@csrf
				<input name="nome" class="form-control mb-2" placeholder="Nome *" required>
				<input name="telefone" class="form-control mb-2" placeholder="Telefone *" required>
				<input name="email" class="form-control mb-2" placeholder="E-mail (opcional)">
				<button class="btn btn-primary btn-block">Criar cliente e abrir pedido</button>
				<p class="mt-2 mb-0 text-muted" style="font-size:12px">Cadastro completo (endereços, senha): <a href="/clientesMercado/new">Clientes do Mercado</a></p>
			</form>
		</div>
		<div class="mf-card">
			<h5 style="font-weight:800">Pedidos em aberto (nv)</h5>
			@forelse($abertos as $a)
			<a href="/mercadoPedido/frente/{{ $a->id }}" class="d-block p-2 mb-1" style="border:1px solid #E4E8F0;border-radius:8px">
				<strong>#{{ $a->id }}</strong> — {{ $a->telefone }}
				<span class="float-right">R$ {{ number_format($a->valor_total,2,',','.') }}</span>
			</a>
			@empty
			<p class="text-muted mb-0">Nenhum pedido aberto.</p>
			@endforelse
			<hr>
			<h5 style="font-weight:800">Destaques</h5>
			<div class="mf-prod">
				@foreach($destaques as $p)
				<div class="mf-p">
					<strong>{{ $p->nome }}</strong>
					<div style="color:#0369A1;font-weight:700">R$ {{ number_format($p->valor,2,',','.') }}</div>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</div>
</div>
@endsection
@section('javascript')
<script>
document.getElementById('btn-abrir').addEventListener('click', function(){
	var id = document.getElementById('cliente_id').value;
	if(!id){ alert('Selecione o cliente'); return; }
	fetch('/mercadoPedido/frente/abrir', {
		method:'POST',
		headers:{'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'},
		body: JSON.stringify({cliente_id: id})
	}).then(r=>r.json()).then(function(d){
		if(d.pedido_id) location.href = '/mercadoPedido/frente/' + d.pedido_id;
		else alert(d.erro || 'Erro');
	}).catch(function(){ alert('Falha ao abrir pedido'); });
});
</script>
@endsection
