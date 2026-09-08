@extends('default.layout')
@section('content')
<style>
.em-wrap{max-width:1000px;margin:0 auto;}
.em-card{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;padding:18px;box-shadow:0 2px 12px rgba(26,26,46,.04);}
.em-title{font-weight:800;font-size:20px;color:#1a1a2e;margin:0 0 4px;}
.em-sub{color:#7E8299;font-weight:600;font-size:13px;margin-bottom:14px;}
.em-table{width:100%;border-collapse:separate;border-spacing:0;}
.em-table th{background:#F8F9FC;font-size:11px;font-weight:800;color:#7E8299;text-transform:uppercase;padding:10px 12px;border-bottom:1px solid #EEF1F6;text-align:left;}
.em-table td{padding:10px 12px;border-bottom:1px solid #F1F3F8;font-weight:600;font-size:13px;color:#1a1a2e;}
.em-badge{display:inline-block;padding:2px 8px;border-radius:8px;font-size:11px;font-weight:800;background:#FFF4DE;color:#7A5C00;border:1px solid #FFE8A3;}
.em-actions{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px;}
.em-actions .btn{border-radius:12px;font-weight:800;}
.em-empty{text-align:center;padding:28px;color:#A1A5B7;font-weight:600;}
.em-totais{margin-top:14px;padding:12px 14px;background:#F8F9FC;border-radius:12px;font-weight:700;}
@media print{
	.no-print, .aside, .header, #kt_header, #kt_aside, .btn, .em-actions{display:none !important;}
	.em-card{box-shadow:none;border:0;}
	body{background:#fff;}
}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container em-wrap">
		<div class="em-actions no-print">
			<a href="/produtos" class="btn btn-light-primary"><i class="la la-arrow-left"></i> Voltar</a>
			<button type="button" class="btn btn-primary" onclick="window.print()"><i class="la la-print"></i> Imprimir</button>
		</div>
		<div class="em-card">
			<h1 class="em-title">Estoque abaixo do minimo</h1>
			<p class="em-sub">
				Produtos com quantidade atual menor que o estoque minimo cadastrado
				@if(!empty($ordem))
					- Ordenacao: {{ $ordem }}
				@endif
			</p>

			@php
				$lista = is_array($itens) ? $itens : (is_object($itens) ? $itens : []);
				$qtdLista = is_countable($lista) ? count($lista) : 0;
				$somaItens = 0;
				$somaValor = 0;
			@endphp

			@if($qtdLista < 1)
				<div class="em-empty">Nenhum produto abaixo do estoque minimo no momento.</div>
			@else
				<table class="em-table">
					<thead>
						<tr>
							<th>Produto</th>
							<th>Qtd. atual</th>
							<th>Minimo</th>
							<th>A comprar</th>
							<th>Valor compra</th>
							<th>Presumido</th>
						</tr>
					</thead>
					<tbody>
						@foreach($lista as $i)
							@php
								$atual = isset($i['estoque_atual']) ? (float)$i['estoque_atual'] : 0;
								$minimo = isset($i['estoque_minimo']) ? (float)$i['estoque_minimo'] : 0;
								$comprar = isset($i['total_comprar']) ? (float)$i['total_comprar'] : 0;
								$vcompra = isset($i['valor_compra']) ? (float)$i['valor_compra'] : 0;
								$pres = $comprar * $vcompra;
								$somaItens = $somaItens + 1;
								$somaValor = $somaValor + $pres;
								$nome = isset($i['nome']) ? $i['nome'] : '-';
							@endphp
							<tr>
								<td>{{ $nome }} <span class="em-badge">baixo</span></td>
								<td>{{ number_format($atual, 2, ',', '.') }}</td>
								<td>{{ number_format($minimo, 2, ',', '.') }}</td>
								<td><strong>{{ number_format($comprar, 2, ',', '.') }}</strong></td>
								<td>R$ {{ number_format($vcompra, 2, ',', '.') }}</td>
								<td>R$ {{ number_format($pres, 2, ',', '.') }}</td>
							</tr>
						@endforeach
					</tbody>
				</table>
				<div class="em-totais">
					Total de itens: <strong>{{ $somaItens }}</strong>
					&nbsp;-&nbsp;
					Valor presumido para repor: <strong style="color:#F64E60;">R$ {{ number_format($somaValor, 2, ',', '.') }}</strong>
				</div>
			@endif
		</div>
	</div>
</div>
@endsection
