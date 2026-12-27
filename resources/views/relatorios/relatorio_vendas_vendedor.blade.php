<!DOCTYPE html>
<html>
<head>
	<title>Vendas por vendedor</title>
	<link rel="stylesheet" href="https://unpkg.com/purecss@1.0.1/build/pure-min.css" crossorigin="anonymous">
</head>
<body>
	<div>
		<h3>Relatório de vendas por vendedor</h3>
		@if($data_inicial && $data_final)
		<h4>Período: {{$data_inicial}} - {{$data_final}}</h4>
		@endif

		@php
			$geralQtd = 0; $geralBruto = 0; $geralDesc = 0; $geralLiq = 0; $geralCom = 0;
		@endphp

		@foreach($grupos as $g)
		<div style="margin-top:18px; page-break-inside:avoid;">
			<h4 style="margin-bottom:4px;">{{$g['nome']}}</h4>
			<p style="margin:0 0 8px;">{{$g['qtd']}} {{$g['qtd'] == 1 ? 'venda' : 'vendas'}}</p>
			<table class="pure-table" style="width:100%;">
				<thead>
					<tr>
						<th>Venda</th>
						<th>Data</th>
						<th>Cliente</th>
						<th>Pagamento</th>
						<th>Itens</th>
						<th>Bruto</th>
						<th>Desconto</th>
						<th>Líquido</th>
						<th>Comissão</th>
					</tr>
				</thead>
				<tbody>
					@foreach($g['vendas'] as $key => $v)
					<tr class="@if($key%2 == 0) pure-table-odd @endif">
						<td>{{$v['id']}}</td>
						<td>{{$v['data']}}</td>
						<td>{{$v['cliente']}}</td>
						<td>{{$v['pagamento']}}</td>
						<td>{{$v['itens']}}</td>
						<td>{{number_format($v['bruto'], 2, ',', '.')}}</td>
						<td>{{number_format($v['desconto'], 2, ',', '.')}}</td>
						<td>{{number_format($v['liquido'], 2, ',', '.')}}</td>
						<td>{{number_format($v['comissao'], 2, ',', '.')}}</td>
					</tr>
					@endforeach
					<tr>
						<td colspan="5"><strong>Total {{$g['nome']}}</strong></td>
						<td><strong>{{number_format($g['bruto'], 2, ',', '.')}}</strong></td>
						<td><strong>{{number_format($g['desconto'], 2, ',', '.')}}</strong></td>
						<td><strong>{{number_format($g['liquido'], 2, ',', '.')}}</strong></td>
						<td><strong>{{number_format($g['comissao'], 2, ',', '.')}}</strong></td>
					</tr>
				</tbody>
			</table>
		</div>
		@php
			$geralQtd += $g['qtd'];
			$geralBruto += $g['bruto'];
			$geralDesc += $g['desconto'];
			$geralLiq += $g['liquido'];
			$geralCom += $g['comissao'];
		@endphp
		@endforeach

		<h4 style="margin-top:22px;">Conferência geral</h4>
		<table class="pure-table">
			<thead>
				<tr>
					<th>Vendas</th>
					<th>Bruto</th>
					<th>Desconto</th>
					<th>Líquido</th>
					<th>Comissão</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>{{$geralQtd}}</td>
					<td>{{number_format($geralBruto, 2, ',', '.')}}</td>
					<td>{{number_format($geralDesc, 2, ',', '.')}}</td>
					<td>{{number_format($geralLiq, 2, ',', '.')}}</td>
					<td>{{number_format($geralCom, 2, ',', '.')}}</td>
				</tr>
			</tbody>
		</table>
	</div>
</body>
</html>
