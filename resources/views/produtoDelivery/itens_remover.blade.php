@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">
		<div class="card card-custom gutter-b">
			<div class="card-header">
				<h3 class="card-title">
					Itens a remover —
					<strong class="text-info" style="margin-left:6px">{{ $produto->produto->nome ?? ('#'.$produto->id) }}</strong>
				</h3>
			</div>
			<div class="card-body">
				<p class="text-muted">Cadastre ingredientes ou itens que o cliente podera pedir para <strong>retirar</strong> do produto no webapp.</p>
				<form method="post" action="/deliveryProduto/itensRemover/save" class="form-inline" style="margin-bottom:18px;flex-wrap:wrap;gap:8px">
					@csrf
					<input type="hidden" name="produto_id" value="{{ $produto->id }}">
					<input type="text" name="nome" class="form-control" placeholder="Ex: Cebola, Tomate, Maionese" required maxlength="120" style="min-width:260px">
					<button type="submit" class="btn btn-success">Adicionar item</button>
					<a href="/deliveryProduto" class="btn btn-secondary">Voltar</a>
				</form>

				@if(session('mensagem_sucesso'))
				<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
				@endif
				@if(session('mensagem_erro'))
				<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
				@endif

				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th style="width:80px">ID</th>
							<th>Item</th>
							<th style="width:120px"></th>
						</tr>
					</thead>
					<tbody>
						@forelse($itens as $it)
						<tr>
							<td>{{ $it->id }}</td>
							<td>{{ $it->nome }}</td>
							<td>
								<a class="btn btn-sm btn-danger" href="/deliveryProduto/itensRemover/delete/{{ $it->id }}"
									onclick="return confirm('Remover este item?')">Excluir</a>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="3" class="text-center text-muted">Nenhum item cadastrado.</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection
