<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Formas de pagamento</title>
<link rel="stylesheet" href="https://unpkg.com/purecss@1.0.1/build/pure-min.css">
</head>
<body>
<h3 style="text-align:center">Relatorio por forma de pagamento</h3>
@if(!empty($data_inicial))<p>Periodo: {{$data_inicial}} - {{$data_final}}</p>@endif
<table class="pure-table" width="100%">
<thead><tr><th>Forma</th><th>Qtd</th><th>Total</th></tr></thead>
<tbody>
@foreach($linhas as $l)
<tr><td>{{$l['tipo']}}</td><td>{{$l['qtd']}}</td><td>R$ {{number_format($l['total'],2,',','.')}}</td></tr>
@endforeach
</tbody>
<tfoot><tr><th>Total</th><th>{{$qtd}}</th><th>R$ {{number_format($total,2,',','.')}}</th></tr></tfoot>
</table>
</body>
</html>
