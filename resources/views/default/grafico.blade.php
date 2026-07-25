@extends('default.layout')
@section('content')

<style>
	.stat-card {
		border-radius: 12px;
		padding: 20px 18px;
		height: 100%;
		transition: all 0.2s ease;
		border: 1px solid #EBEDF3;
		background: #fff;
	}
	.stat-card:hover {
		transform: translateY(-3px);
		box-shadow: 0 8px 20px rgba(0,0,0,0.08);
	}
	.stat-card .stat-icon {
		width: 48px;
		height: 48px;
		border-radius: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 22px;
		margin-bottom: 12px;
	}
	.stat-card .stat-label {
		font-size: 13px;
		font-weight: 600;
		color: #7E8299;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		margin-bottom: 4px;
	}
	.stat-card .stat-value {
		font-size: 22px;
		font-weight: 700;
		color: #181C32;
		margin: 0;
	}
	.stat-card a {
		text-decoration: none;
		color: inherit;
	}
	.stat-card a:hover .stat-value {
		color: #3699FF;
	}
	.chart-card {
		border-radius: 12px;
		border: 1px solid #EBEDF3;
		background: #fff;
		padding: 24px;
	}
	.chart-title {
		font-size: 16px;
		font-weight: 700;
		color: #181C32;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		margin-bottom: 20px;
	}
	.filter-box {
		background: #F3F6F9;
		border-radius: 10px;
		padding: 16px;
		margin-bottom: 20px;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- TÍTULO --}}
		<div class="d-flex justify-content-between align-items-center mb-5">
			<h3 class="font-weight-bold mb-0" style="font-size: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
				Painel de Controle
			</h3>
		</div>

		{{-- CARDS DE RESUMO --}}
		<div class="row mb-5">

			{{-- Clientes --}}
			<div class="col-6 col-md-4 col-xl-2 mb-4">
				<div class="stat-card">
					<a href="/clientes" target="_blank">
						<div class="stat-icon bg-light-primary text-primary">
							<i class="la la-users"></i>
						</div>
						<div class="stat-label">Clientes</div>
						<div class="stat-value">{{ $totalDeClientes }}</div>
					</a>
				</div>
			</div>

			{{-- Produtos --}}
			<div class="col-6 col-md-4 col-xl-2 mb-4">
				<div class="stat-card">
					<a href="/produtos" target="_blank">
						<div class="stat-icon bg-light-warning text-warning">
							<i class="la la-box"></i>
						</div>
						<div class="stat-label">Produtos</div>
						<div class="stat-value">{{ $totalDeProdutos }}</div>
					</a>
				</div>
			</div>

			{{-- Vendas --}}
			<div class="col-6 col-md-4 col-xl-2 mb-4">
				<div class="stat-card">
					<div class="stat-icon bg-light-success text-success">
						<i class="la la-money-bill"></i>
					</div>
					<div class="stat-label">Vendas</div>
					<div class="stat-value">R$ {{ number_format($totalDeVendas, 2, ',', '.') }}</div>
				</div>
			</div>

			{{-- Pedidos --}}
			<div class="col-6 col-md-4 col-xl-2 mb-4">
				<div class="stat-card">
					<a href="/pedidosDelivery" target="_blank">
						<div class="stat-icon bg-light-info text-info">
							<i class="la la-shopping-cart"></i>
						</div>
						<div class="stat-label">Pedidos</div>
						<div class="stat-value">{{ $totalDePedidos }}</div>
					</a>
				</div>
			</div>

			{{-- Contas a Receber --}}
			<div class="col-6 col-md-4 col-xl-2 mb-4">
				<div class="stat-card">
					<a href="/contasReceber">
						<div class="stat-icon bg-light-success text-success">
							<i class="la la-arrow-down"></i>
						</div>
						<div class="stat-label">A Receber</div>
						<div class="stat-value" style="font-size: 18px;">R$ {{ number_format($totalDeContaReceber, 2, ',', '.') }}</div>
					</a>
				</div>
			</div>

			{{-- Contas a Pagar --}}
			<div class="col-6 col-md-4 col-xl-2 mb-4">
				<div class="stat-card">
					<a href="/contasPagar">
						<div class="stat-icon bg-light-danger text-danger">
							<i class="la la-arrow-up"></i>
						</div>
						<div class="stat-label">A Pagar</div>
						<div class="stat-value" style="font-size: 18px;">R$ {{ number_format($totalDeContaPagar, 2, ',', '.') }}</div>
					</a>
				</div>
			</div>

		</div>

		{{-- GRÁFICO DE FATURAMENTO --}}
		<div class="chart-card">
			<div class="chart-title">Faturamento</div>

			{{-- Filtros --}}
			<div class="filter-box">
				<div class="row align-items-end">

					<div class="col-md-3 mb-3 mb-md-0">
						<label class="font-weight-bold mb-1" style="font-size: 12px;">Tipo de Gráfico</label>
						<div class="d-flex">
							<label class="mr-3 mb-0">
								<input type="radio" name="tipo_grafico" value="line" checked onchange="alteraModeloGrafico()"> Linha
							</label>
							<label class="mr-3 mb-0">
								<input type="radio" name="tipo_grafico" value="pie" onchange="alteraModeloGrafico()"> Pizza
							</label>
							<label class="mb-0">
								<input type="radio" name="tipo_grafico" value="bar" onchange="alteraModeloGrafico()"> Barra
							</label>
						</div>
					</div>

					<div class="col-md-3 mb-3 mb-md-0">
						<label class="font-weight-bold mb-1" style="font-size: 12px;">Data Inicial</label>
						<input type="date" id="data_inicial" class="form-control" value="{{ $dataInicial }}">
					</div>

					<div class="col-md-3 mb-3 mb-md-0">
						<label class="font-weight-bold mb-1" style="font-size: 12px;">Data Final</label>
						<input type="date" id="data_final" class="form-control" value="{{ $dataFinal }}">
					</div>

					<div class="col-md-3">
						<button type="button" class="btn btn-primary btn-block" onclick="filtrar()">
							<i class="la la-filter"></i> Filtrar
						</button>
					</div>

				</div>
			</div>

			{{-- Canvas do gráfico --}}
			<div class="text-center">
				<canvas id="grafico-faturamento" style="max-height: 400px;"></canvas>
			</div>
		</div>

	</div>
</div>

@endsection