@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
	<div class="card-body">
		<h3 class="mb-2" style="font-weight:800;text-transform:uppercase;">Configurações de Pedido</h3>
		<p class="text-muted mb-5">Fila prioritária e tamanho dos cards na produção</p>

		@if(session('mensagem_sucesso'))
		<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
		@endif

		<form method="POST" action="/configPedido/save">
			@csrf

			<div class="section-card mb-5" style="border:1px solid #EBEDF3;border-radius:12px;padding:20px;">
				<h5 style="font-weight:700;">Tamanho do card na produção</h5>
				<p class="text-muted" style="font-size:13px;">Controla a largura dos cards em todas as telas de produção (1 = mais estreito, 5 = mais largo)</p>
				<div class="form-group" style="max-width:320px;">
					<label>Largura do card (1 a 5)</label>
					<input type="number" min="1" max="5" name="largura_card_producao" class="form-control"
						value="{{ $config->largura_card_producao ?? 2 }}" required>
				</div>
			</div>

			<div class="section-card mb-5" style="border:1px solid #EBEDF3;border-radius:12px;padding:20px;">
				<h5 style="font-weight:700;">Pedidos prioritários por ambiente</h5>
				<p class="text-muted" style="font-size:13px;">
					Quantos primeiros da fila ficam em destaque (maior). Máximo 10. Use 0 para desativar.
				</p>

				<div class="form-group" style="max-width:320px;">
					<label>Delivery</label>
					<input type="number" min="0" max="10" name="prioridade_fila_delivery" class="form-control"
						value="{{ $config->prioridade_fila_delivery ?? 1 }}" required>
				</div>

				<hr>
				@foreach($telas as $tela)
				<div class="form-group" style="max-width:320px;">
					<label>{{ $tela->nome }}</label>
					<input type="number" min="0" max="10" name="prioridade_tela[{{ $tela->id }}]" class="form-control"
						value="{{ $tela->prioridade_fila ?? 1 }}" required>
				</div>
				@endforeach
			</div>

			<button type="submit" class="btn btn-primary">
				<i class="la la-save"></i> Salvar configurações
			</button>
		</form>
	</div>
</div>
@endsection
