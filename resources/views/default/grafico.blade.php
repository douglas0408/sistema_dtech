@extends('default.layout')
@section('content')

<style>
	/* Sobe o painel colado no cabeçalho e compacta tudo */
	.graf-compact {
		margin-top: -12px;
		max-width: 100%;
		padding: 0 6px !important;
	}
	.graf-compact .card-custom {
		border-radius: 10px;
		border: 1px solid #E4E8F0;
		box-shadow: none;
		margin: 0 !important;
	}
	.graf-compact .card-body {
		padding: 6px 8px 4px !important;
	}
	.graf-compact .graf-title {
		font-size: 13px;
		font-weight: 800;
		margin: 0 0 6px 0;
		letter-spacing: .2px;
		line-height: 1.2;
	}
	.stat-card {
		border-radius: 8px;
		padding: 6px 8px;
		height: 100%;
		border: 1.5px solid #E4E8F0;
		background: #fff;
	}
	.stat-card .stat-icon {
		width: 26px;
		height: 26px;
		border-radius: 6px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 14px;
		margin-bottom: 2px;
	}
	.stat-card .stat-label {
		font-size: 9px;
		font-weight: 700;
		color: #7E8299;
		text-transform: uppercase;
		letter-spacing: .25px;
		margin-bottom: 1px;
		line-height: 1.1;
	}
	.stat-card .stat-value {
		font-size: 14px;
		font-weight: 800;
		color: #181C32;
		margin: 0;
		line-height: 1.15;
		word-break: break-word;
	}
	.stat-card a { text-decoration: none; color: inherit; display: block; }
	.stat-card a:hover .stat-value { color: #3699FF; }

	.chart-card {
		border-radius: 8px;
		border: 1.5px solid #E4E8F0;
		background: #fff;
		padding: 6px 8px 4px;
		width: 100%;
		overflow: hidden;
	}
	.chart-title {
		font-size: 12px;
		font-weight: 800;
		color: #181C32;
		text-transform: uppercase;
		margin: 0 0 4px 0;
	}
	.filter-box {
		background: #F5F7FB;
		border-radius: 8px;
		padding: 6px 8px;
		margin-bottom: 4px;
		border: 1px solid #EEF1F6;
	}
	.filter-box label { color: #5E6278; margin-bottom: 0 !important; }
	.filter-box .form-control { height: 30px; padding: 2px 6px; font-size: 12px; }
	.tipo-grafico-opts {
		display: flex;
		flex-wrap: wrap;
		gap: 6px 10px;
		align-items: center;
		min-height: 30px;
	}
	.tipo-grafico-opts label {
		margin: 0;
		font-weight: 600;
		font-size: 11px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 3px;
	}
	#novo-faturamento {
		position: relative;
		width: 100%;
		height: calc(100vh - 250px);
		min-height: 160px;
		max-height: 480px;
		margin: 0 auto;
	}
	#novo-faturamento canvas {
		width: 100% !important;
		height: 100% !important;
		display: block;
	}
	.graf-stats-row {
		margin-left: -4px;
		margin-right: -4px;
		margin-bottom: 4px !important;
	}
	.graf-stats-row > [class*="col-"] {
		padding-left: 4px;
		padding-right: 4px;
		margin-bottom: 6px;
	}
	@media (max-width: 991.98px) {
		#novo-faturamento { height: 200px; max-height: 220px; }
		.stat-card .stat-value { font-size: 13px; }
	}
</style>

<div class="container-fluid graf-compact">

<div class="card card-custom">
	<div class="card-body">

		<div class="graf-title">Painel de Controle</div>

		<div class="row graf-stats-row">
			<div class="col-6 col-md-4 col-xl-2">
				<div class="stat-card">
					<a href="/clientes" target="_blank">
						<div class="stat-icon bg-light-primary text-primary"><i class="la la-users"></i></div>
						<div class="stat-label">Clientes</div>
						<div class="stat-value">{{ $totalDeClientes }}</div>
					</a>
				</div>
			</div>
			<div class="col-6 col-md-4 col-xl-2">
				<div class="stat-card">
					<a href="/produtos" target="_blank">
						<div class="stat-icon bg-light-warning text-warning"><i class="la la-box"></i></div>
						<div class="stat-label">Produtos</div>
						<div class="stat-value">{{ $totalDeProdutos }}</div>
					</a>
				</div>
			</div>
			<div class="col-6 col-md-4 col-xl-2">
				<div class="stat-card">
					<div class="stat-icon bg-light-success text-success"><i class="la la-money-bill"></i></div>
					<div class="stat-label">Vendas</div>
					<div class="stat-value" style="font-size:13px;">R$ {{ number_format($totalDeVendas, 2, ',', '.') }}</div>
				</div>
			</div>
			<div class="col-6 col-md-4 col-xl-2">
				<div class="stat-card">
					<a href="/pedidosDelivery" target="_blank">
						<div class="stat-icon bg-light-info text-info"><i class="la la-shopping-cart"></i></div>
						<div class="stat-label">Pedidos</div>
						<div class="stat-value">{{ $totalDePedidos }}</div>
					</a>
				</div>
			</div>
			<div class="col-6 col-md-4 col-xl-2">
				<div class="stat-card">
					<a href="/contasReceber">
						<div class="stat-icon bg-light-success text-success"><i class="la la-arrow-down"></i></div>
						<div class="stat-label">A Receber</div>
						<div class="stat-value" style="font-size:12px;">R$ {{ number_format($totalDeContaReceber, 2, ',', '.') }}</div>
					</a>
				</div>
			</div>
			<div class="col-6 col-md-4 col-xl-2">
				<div class="stat-card">
					<a href="/contasPagar">
						<div class="stat-icon bg-light-danger text-danger"><i class="la la-arrow-up"></i></div>
						<div class="stat-label">A Pagar</div>
						<div class="stat-value" style="font-size:12px;">R$ {{ number_format($totalDeContaPagar, 2, ',', '.') }}</div>
					</a>
				</div>
			</div>
		</div>

		<div class="chart-card">
			<div class="chart-title">Faturamento</div>
			<div class="filter-box">
				<div class="row align-items-end">
					<div class="col-lg-3 col-md-6 mb-1 mb-lg-0">
						<label class="font-weight-bold" style="font-size:10px;">Tipo</label>
						<div class="tipo-grafico-opts">
							<label><input type="radio" name="tipo_grafico" value="line" checked onchange="alteraModeloGrafico()"> Linha</label>
							<label><input type="radio" name="tipo_grafico" value="pie" onchange="alteraModeloGrafico()"> Pizza</label>
							<label><input type="radio" name="tipo_grafico" value="bar" onchange="alteraModeloGrafico()"> Barra</label>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 mb-1 mb-lg-0">
						<label class="font-weight-bold" style="font-size:10px;">Data Inicial</label>
						<input type="date" id="data_inicial" class="form-control" value="{{ $dataInicial }}">
					</div>
					<div class="col-lg-3 col-md-6 mb-1 mb-lg-0">
						<label class="font-weight-bold" style="font-size:10px;">Data Final</label>
						<input type="date" id="data_final" class="form-control" value="{{ $dataFinal }}">
					</div>
					<div class="col-lg-3 col-md-6">
						<button type="button" class="btn btn-primary btn-block btn-sm" onclick="filtrar()" style="border-radius:8px;min-height:30px;font-weight:700;padding:4px 8px;">
							<i class="la la-filter"></i> Filtrar
						</button>
					</div>
				</div>
			</div>
			<div id="novo-faturamento">
				<canvas id="grafico-faturamento"></canvas>
			</div>
		</div>

	</div>
</div>
</div>

@endsection
