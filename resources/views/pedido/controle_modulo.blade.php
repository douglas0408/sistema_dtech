@extends('default.layout')
@section('content')
<?php
	$tipo = isset($tipo) ? $tipo : 'qr';
	$relatorio = !empty($relatorio);
	$acaoFiltro = isset($acaoFiltro) ? $acaoFiltro : ($tipo === 'qr' ? '/qrcode/controle' : '/autoatendimento/controle');
	$rotulo = $tipo === 'qr' ? 'Mesa / QR' : 'Senha';
	$tituloPag = isset($title) ? $title : 'Controle';
?>
<div class="card card-custom gutter-b">
	<div class="card-body">
		<div style="margin-left:10px;margin-right:10px;">
			<form method="get" action="{{ $acaoFiltro }}">
				<div class="row align-items-center">
					<div class="form-group col-lg-3 col-md-4 col-sm-6">
						<label class="col-form-label">{{ $rotulo }}</label>
						<input type="text" name="numero_comanda" class="form-control" value="{{ $numero_comanda ?? '' }}">
					</div>
					<div class="form-group col-lg-2 col-md-4 col-sm-6">
						<label class="col-form-label">Data Inicial</label>
						<input type="date" name="data_inicial" class="form-control" value="{{ $data_inicial ?? '' }}">
					</div>
					<div class="form-group col-lg-2 col-md-4 col-sm-6">
						<label class="col-form-label">Data Final</label>
						<input type="date" name="data_final" class="form-control" value="{{ $data_final ?? '' }}">
					</div>
					<div class="col-lg-2 mt-2 mt-lg-0">
						<button style="margin-top:15px;" class="btn btn-light-primary px-6 font-weight-bold">Pesquisa</button>
					</div>
				</div>
			</form>

			<h4 class="mt-4">{{ $tituloPag }}</h4>
			<label>Numero de registros: {{ count($comandas) }}</label>
			<p class="text-danger">{{ $mensagem }}</p>

			@if($relatorio)
			<div class="row mb-4">
				<div class="col-md-4">
					<div class="alert alert-custom alert-light-primary mb-0">
						<strong>Total</strong><br>
						R$ {{ number_format((float)($totalGeral ?? 0), 2, ',', '.') }}
					</div>
				</div>
				<div class="col-md-4">
					<div class="alert alert-custom alert-light-info mb-0">
						<strong>Itens</strong><br>
						{{ (int)($qtdItens ?? 0) }}
					</div>
				</div>
				<div class="col-md-4">
					<div class="alert alert-custom alert-light-success mb-0">
						<strong>Ticket médio</strong><br>
						R$ {{ count($comandas) ? number_format(((float)($totalGeral ?? 0))/count($comandas), 2, ',', '.') : '0,00' }}
					</div>
				</div>
			</div>
			@endif

			<div class="table-responsive">
				<div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">
					<table class="datatable-table" style="max-width:100%;overflow:scroll">
						<thead class="datatable-head">
							<tr class="datatable-row">
								<th class="datatable-cell"><span style="width:70px;">#</span></th>
								<th class="datatable-cell"><span style="width:120px;">{{ $tipo==='qr' ? 'QR / Comanda' : 'Senha / Comanda' }}</span></th>
								<th class="datatable-cell"><span style="width:140px;">Observação</span></th>
								<th class="datatable-cell"><span style="width:100px;">Valor</span></th>
								<th class="datatable-cell"><span style="width:140px;">Data de Criação</span></th>
								<th class="datatable-cell"><span style="width:100px;">Status</span></th>
								<th class="datatable-cell"><span style="width:100px;">Ações</span></th>
							</tr>
						</thead>
						<tbody class="datatable-body">
						@forelse($comandas as $v)
							<?php
								$valor = 0;
								try { if(method_exists($v,'somaItems')) $valor = $v->somaItems(); } catch(\Throwable $e) {}
								$st = !empty($v->desativado) ? 'Fechado' : (!empty($v->status) ? 'Finalizado' : 'Aberto');
							?>
							<tr class="datatable-row">
								<td class="datatable-cell"><span>{{ $v->id }}</span></td>
								<td class="datatable-cell"><span><strong>{{ $v->comanda }}</strong></span></td>
								<td class="datatable-cell"><span>{{ $v->observacao }}</span></td>
								<td class="datatable-cell"><span>R$ {{ number_format((float)$valor, 2, ',', '.') }}</span></td>
								<td class="datatable-cell"><span>{{ optional($v->created_at)->format('d/m/Y H:i') }}</span></td>
								<td class="datatable-cell"><span>{{ $st }}</span></td>
								<td class="datatable-cell"><span>
									<a class="btn btn-sm btn-info" href="/pedidos/verDetalhes/{{ $v->id }}">Detalhes</a>
								</span></td>
							</tr>
						@empty
							<tr class="datatable-row">
								<td class="datatable-cell" colspan="7"><span>Nenhum registro neste período.</span></td>
							</tr>
						@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
