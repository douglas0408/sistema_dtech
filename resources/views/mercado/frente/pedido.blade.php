@extends('default.layout')
@section('content')
<style>
.mf-wrap{max-width:1200px;margin:0 auto}
.mf-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:16px}
@media(max-width:990px){.mf-grid{grid-template-columns:1fr}}
.mf-card{background:#fff;border:1px solid #E4E8F0;border-radius:12px;padding:14px}
.mf-cats{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px}
.mf-cat{border:1px solid #E4E8F0;border-radius:999px;padding:6px 12px;font-size:12px;font-weight:700;background:#fff;cursor:pointer}
.mf-cat.on{background:#0EA5E9;color:#fff;border-color:#0EA5E9}
.mf-prod{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px;max-height:520px;overflow:auto}
.mf-p{border:1.5px solid #E4E8F0;border-radius:10px;padding:10px;text-align:center}
.mf-p button{width:100%;margin-top:6px}
</style>
<div class="content">
<div class="container mf-wrap">
	<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
		<div>
			<h2 style="font-weight:800;margin:0">Pedido #{{ $pedido->id }}</h2>
			<div class="text-muted">{{ $pedido->cliente->nome ?? '' }} · {{ $pedido->telefone }}</div>
		</div>
		<a href="/mercadoPedido/frente" class="btn btn-secondary btn-sm">Trocar cliente</a>
	</div>
	@if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

	<div class="mf-grid">
		<div class="mf-card">
			<h5 style="font-weight:800">Produtos</h5>
			<div class="mf-cats" id="cats">
				<span class="mf-cat on" data-id="">Todos</span>
				@foreach($categorias as $c)
				<span class="mf-cat" data-id="{{ $c->id }}">{{ $c->nome }}</span>
				@endforeach
			</div>
			<div class="mf-prod" id="produtos">
				@foreach($produtos as $p)
				<div class="mf-p" data-cat="{{ $p->categoria_id }}">
					<strong style="font-size:13px">{{ $p->nome }}</strong>
					<div style="color:#0369A1;font-weight:800">R$ {{ number_format($p->valor,2,',','.') }}</div>
					<form method="post" action="/mercadoPedido/frente/{{ $pedido->id }}/item">
						@csrf
						<input type="hidden" name="produto_id" value="{{ $p->id }}">
						<input type="number" name="quantidade" value="1" min="1" step="1" class="form-control form-control-sm mb-1" style="text-align:center">
						<button class="btn btn-sm btn-success">Adicionar</button>
					</form>
				</div>
				@endforeach
			</div>
		</div>

		<div>
			<div class="mf-card mb-3">
				<h5 style="font-weight:800">Itens do pedido</h5>
				<table class="table table-sm mb-0">
					<thead><tr><th>Item</th><th>Qtd</th><th>Sub</th><th></th></tr></thead>
					<tbody>
					@forelse($pedido->itens as $i)
					<tr>
						<td>{{ $i->nome_produto }}</td>
						<td>{{ $i->quantidade+0 }}</td>
						<td>R$ {{ number_format($i->quantidade * $i->valor,2,',','.') }}</td>
						<td><a href="/mercadoPedido/frente/{{ $pedido->id }}/item/{{ $i->id }}/remover" class="text-danger" onclick="return confirm('Remover?')">×</a></td>
					</tr>
					@empty
					<tr><td colspan="4" class="text-muted text-center">Nenhum item</td></tr>
					@endforelse
					</tbody>
				</table>
				<div class="mt-2 text-right"><strong>Total itens: R$ {{ number_format($pedido->valor_total - ($pedido->taxa_entrega??0), 2, ',', '.') }}</strong></div>
			</div>

			<div class="mf-card">
				<form method="post" action="/mercadoPedido/frente/{{ $pedido->id }}/finalizar">
					@csrf
					<h5 style="font-weight:800">Finalizar</h5>
					<label>Tipo</label>
					<select name="tipo_entrega" class="form-control mb-2" id="tipo_entrega">
						<option value="entrega">Entrega</option>
						<option value="retirada">Retirada</option>
					</select>
					<div id="box-bairro">
						<label>Endereço cadastrado</label>
						<select name="endereco_id" class="form-control mb-2">
							<option value="">— usar bairro / texto abaixo —</option>
							@foreach(($enderecos ?? []) as $e)
							<option value="{{ $e->id }}">{{ $e->rua }}, {{ $e->numero }} — {{ method_exists($e,'bairroNome') ? $e->bairroNome() : $e->bairro }}</option>
							@endforeach
						</select>
						<p class="mb-2"><a href="/clientesMercado/enderecosCreate/{{ $pedido->cliente_id }}" target="_blank">+ Cadastrar novo endereço</a></p>
						<label>Bairro (taxa) se não usar endereço</label>
						<select name="bairro_id" class="form-control mb-2">
							<option value="">—</option>
							@foreach($bairros as $b)
							<option value="{{ $b->id }}">{{ $b->nome }} — R$ {{ number_format($b->valor_entrega,2,',','.') }}</option>
							@endforeach
						</select>
						<label>Endereço / observação de entrega</label>
						<input name="endereco_texto" class="form-control mb-2" placeholder="Rua, número...">
					</div>
					<label>Pagamento</label>
					<select name="forma_pagamento" class="form-control mb-2">
						<option value="dinheiro">Dinheiro</option>
						<option value="cartao">Cartão</option>
						<option value="pix">PIX</option>
					</select>
					<label>Troco para</label>
					<input name="troco_para" class="form-control mb-2" placeholder="0,00">
					<label>Observação</label>
					<input name="observacao" class="form-control mb-2">
					<button class="btn btn-success btn-block">Finalizar e aprovar pedido</button>
				</form>
			</div>
		</div>
	</div>
</div>
</div>
@endsection
@section('javascript')
<script>
document.querySelectorAll('#cats .mf-cat').forEach(function(el){
	el.addEventListener('click', function(){
		document.querySelectorAll('#cats .mf-cat').forEach(c=>c.classList.remove('on'));
		el.classList.add('on');
		var id = el.getAttribute('data-id');
		document.querySelectorAll('#produtos .mf-p').forEach(function(p){
			p.style.display = (!id || p.getAttribute('data-cat')===id) ? '' : 'none';
		});
	});
});
document.getElementById('tipo_entrega').addEventListener('change', function(){
	document.getElementById('box-bairro').style.display = this.value==='entrega'?'block':'none';
});
</script>
@endsection
