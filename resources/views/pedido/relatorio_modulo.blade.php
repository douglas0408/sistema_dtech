@extends('default.layout')
@section('content')
<?php
	$titulo = $tipo === 'qr' ? 'Relatorio de Pedidos QRCode' : 'Relatorio de Autoatendimento';
	$acao = $tipo === 'qr' ? '/pedidos/relatorioQrCode' : '/pedidos/relatorioAutoatendimento';
?>
<div class="card" style="border-radius:12px">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h3 class="mb-0">{{ $titulo }}</h3>
		<button class="btn btn-primary" type="button" onclick="window.print()">Imprimir</button>
	</div>
	<div class="card-body">
		<form method="get" action="{{ $acao }}" class="form-row align-items-end mb-4 no-print">
			<div class="form-group col-md-3">
				<label>Data inicial</label>
				<input type="date" name="data_inicial" class="form-control" value="{{ $data_inicial }}">
			</div>
			<div class="form-group col-md-3">
				<label>Data final</label>
				<input type="date" name="data_final" class="form-control" value="{{ $data_final }}">
			</div>
			<div class="form-group col-md-3">
				<button class="btn btn-primary">Gerar</button>
			</div>
		</form>
		<p>{{ $mensagem }}</p>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>ID</th><th>Codigo</th><th>Data</th><th>Itens</th><th>Total</th><th>Status</th>
				</tr>
			</thead>
			<tbody>
			@forelse($comandas as $c)
				<?php
					$qtd=0;$tot=0;
					try { $qtd = $c->itens ? count($c->itens) : 0; } catch (\Throwable $e) {}
					try { $tot = method_exists($c,'somaItems') ? $c->somaItems() : 0; } catch (\Throwable $e) {}
					$st = !empty($c->desativado) ? 'Fechado' : (!empty($c->status) ? 'Finalizado' : 'Aberto');
				?>
				<tr>
					<td>{{ $c->id }}</td>
					<td>{{ $c->comanda }}</td>
					<td>{{ optional($c->created_at)->format('d/m/Y H:i') }}</td>
					<td>{{ $qtd }}</td>
					<td>R$ {{ number_format((float)$tot, 2, ',', '.') }}</td>
					<td>{{ $st }}</td>
				</tr>
			@empty
				<tr><td colspan="6">Sem registros no periodo.</td></tr>
			@endforelse
			</tbody>
		</table>
	</div>
</div>
<style>@media print {.no-print{display:none!important}}</style>
@endsection
