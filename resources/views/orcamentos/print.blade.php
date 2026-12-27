<!DOCTYPE html>
<html>
<head>
	<title>&nbsp;</title>
	<style type="text/css">
		@page { size: A4; margin: 0; }
		@media print {
			html, body { margin: 0; padding: 12mm; }
			a[href]:after { content: none !important; }
		}
		body{ padding: 12mm; }

		.content{
			margin-top: 0;
		}
		.titulo{
			font-size: 20px;
			margin-bottom: 0px;
			font-weight: bold;
		}

		.b-top{
			border-top: 1px solid #000; 
		}
		.b-bottom{
			border-bottom: 1px solid #000; 
		}

		th{
			text-align: left;
		}

	</style>

</head>
<body>
	<div class="content">
		<div style="text-align:right;font-size:12px;">{{ \Carbon\Carbon::parse($orcamento->created_at)->format('d/m/Y') }}</div>
		<center><label class="titulo">DOCUMENTO AUXILIAR DE VENDA - ORÇAMENTO</label></center>
	</div>
	<br>
	<table>
		<tr>
			<td class="" style="width: 700px;">
				<strong>Identificação do Estabelecimento Emitente</strong>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td class="b-top" style="width: 500px;">
				Razão social: <strong>{{ getenv('FANTASIA_EMPRESA') }}</strong>
			</td>
			<td class="b-top" style="width: 197px;">
				CNPJ: <strong>{{ getenv('CNPJ_E_IE_DA_EMPRESA') }}</strong>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td class="b-top b-bottom" style="width: 700px;">
				Endereço: <strong>{{ trim(getenv('ENDERECO_EMPRESA').' '.getenv('ENDERECO2_EMPRESA')) }}</strong>
			</td>
		</tr>
	</table>
	<br>
	<table>
		<tr>
			<td class="" style="width: 700px;">
				<strong>Identificação do Destinatário</strong>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td class="b-top" style="width: 450px;">
				Nome: <strong>{{$orcamento->cliente->razao_social}}</strong>
			</td>
			<td class="b-top" style="width: 247px;">
				CPF/CNPJ: <strong>{{$orcamento->cliente->cpf_cnpj}}</strong>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td class="b-top" style="width: 700px;">
				Endereço: <strong>{{$orcamento->cliente->rua}}, {{$orcamento->cliente->numero}} - {{$orcamento->cliente->cidade->nome}} ({{$orcamento->cliente->cidade->uf}})</strong>
			</td>
		</tr>
	</table>

	<table>
		<tr>
			<td class="b-top" style="width: 350px;">
				Nº Doc: <strong>{{$orcamento->id}}</strong>
			</td>
			<td class="b-top" style="width: 347px;">
				Vendedor: <strong>{{$orcamento->usuario->nome}}</strong>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<td class="b-top b-bottom" style="width: 700px; height: 50px;">
				<strong>MERCADORIAS:</strong>
			</td>
		</tr>
	</table>	


	<table>
		<thead>
			<tr>
				<td class="" style="width: 95px;">
					Cod
				</td>
				<td class="" style="width: 350px;">
					Descrição
				</td>
				<td class="" style="width: 80px;">
					Quant.
				</td>
				<td class="" style="width: 80px;">
					Vl Uni
				</td>
				<td class="" style="width: 80px;">
					Vl Liq.
				</td>
			</tr>
		</thead>
		@php
		$somaItens = 0;
		$somaTotalItens = 0;
		@endphp
		<tbody>
			@foreach($orcamento->itens as $i)
			<tr>
				<th class="b-top">{{$i->produto->id}}</th>
				<th class="b-top">
					{{$i->produto->nome}}
					{{$i->produto->grade ? " (" . $i->produto->str_grade . ")" : ""}}
					@if($i->observacao != "")
					Obs: {{$i->observacao}}
					@endif
				</th class="b-top">
				<th class="b-top">{{number_format($i->quantidade, 2, ',', '.')}}</th>
				<th class="b-top">{{number_format($i->valor, 2, ',', '.')}}</th>
				<th class="b-top">{{number_format($i->quantidade * $i->valor, 2, ',', '.')}}</th>

			</tr>
			@php
			$somaItens += $i->quantidade;
			$somaTotalItens += $i->quantidade * $i->valor;
			@endphp

			@endforeach
		</tbody>
	</table>
	<br>

	<table>
		<tr>
			<td class="b-top b-bottom" style="width: 350px;">
				<center><strong>Quantidade Total: {{$somaItens}}</strong></center>
			</td>

			<td class="b-top b-bottom" style="width: 350px;">
				<center><strong>Valor Total dos Itens: 
					{{number_format($somaTotalItens, 2, ',', '.')}}
				</strong></center>
			</td>
		</tr>
	</table>

	<br>
	<table>
		<tr>
			<td class="b-top b-bottom" style="width: 230px;">
				<strong>Valor total: {{number_format($somaTotalItens, 2, ',', '.')}}</strong>
			</td>
			<td class="b-top b-bottom" style="width: 230px;">
				<strong>Desconto: {{number_format($orcamento->desconto, 2, ',', '.')}}</strong>
			</td>
			<td class="b-top b-bottom" style="width: 240px;">
				<strong>Total: {{number_format($somaTotalItens - $orcamento->desconto, 2, ',', '.')}}</strong>
			</td>
		</tr>
	</table>

	<br>
	<table>
		<tr>
			<td style="width: 700px; padding-top: 8px;">
				Assinatura: ______________________________________________
			</td>
		</tr>
	</table>

<script>
window.onload = function(){ window.print(); };
</script>
</body>
</html>