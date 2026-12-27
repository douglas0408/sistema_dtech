@extends('default.layout')
@section('content')
<link rel="stylesheet" href="/css/relatorios_hub.css">
<div class="rel-hub">
  <div class="rel-head">
    <h2>Relatorios</h2>
    <p>Preencha o periodo, gere a previa e depois escolha como imprimir.</p>
  </div>
  <div class="rel-grid">
<article class="rel-card ">
<h3><i class="la la-chart-line"></i> Vendas</h3>
<form method="get" action="/relatorios/filtroVendas">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div><div class="rel-field"><label>Ordem</label><select name="ordem" class="form-control"><option value="desc">Maior valor</option><option value="asc">Menor valor</option><option value="data">Data</option></select></div>
<div class="rel-field full"><button class="rel-go " type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card rel-new">
<h3><i class="la la-user-tie"></i> Vendas por vendedor</h3>
<form method="get" action="/relatorios/filtroVendasVendedor">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div>
<div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div>
<div class="rel-field"><label>Vendedor</label>
<select name="funcionario_id" class="form-control">
<option value="0">Todos</option>
@if(isset($funcionarios))
@foreach($funcionarios as $f)
<option value="{{$f->id}}">{{$f->nome}}</option>
@endforeach
@endif
</select></div>
<div class="rel-field full"><button class="rel-go " type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-shopping-cart"></i> Compras</h3>
<form method="get" action="/relatorios/filtroCompras">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div><div class="rel-field"><label>Ordem</label><select name="ordem" class="form-control"><option value="desc">Maior valor</option><option value="asc">Menor valor</option><option value="data">Data</option></select></div>
<div class="rel-field full"><button class="rel-go green" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-boxes"></i> Vendas de produtos</h3>
<form method="get" action="/relatorios/filtroVendaProdutos">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div><div class="rel-field"><label>Ordem</label><select name="ordem" class="form-control"><option value="desc">Mais vendidos</option><option value="asc">Menos vendidos</option></select></div>
<div class="rel-field full"><button class="rel-go red" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-users"></i> Vendas para clientes</h3>
<form method="get" action="/relatorios/filtroVendaClientes">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div><div class="rel-field"><label>Ordem</label><select name="ordem" class="form-control"><option value="desc">Mais vendas</option><option value="asc">Menos vendas</option></select></div>
<div class="rel-field full"><button class="rel-go " type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-exclamation-triangle"></i> Estoque minimo</h3>
<form method="get" action="/relatorios/filtroEstoqueMinimo">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div>
<div class="rel-field full"><button class="rel-go orange" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-calendar"></i> Venda diaria</h3>
<form method="get" action="/relatorios/filtroVendaDiaria">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div>
<div class="rel-field full"><button class="rel-go dark" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-coins"></i> Lucro</h3>
<form method="get" action="/relatorios/filtroLucro">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Tipo</label><select name="tipo" class="form-control"><option value="grupo">Agrupado</option><option value="detalhado">Detalhado</option></select></div>
<div class="rel-field full"><button class="rel-go red" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-clock"></i> Cobranca pendente</h3>
<form method="get" action="/relatorios/cobrancaPendente">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial venc.</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final venc.</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Usuario/Garcom</label>
<select name="usuario" class="form-control">
<option value="todos">Todos</option>
@foreach($usuarios as $u)
<option value="{{$u->id}}">{{$u->nome}}</option>
@endforeach
</select></div>
<div class="rel-field full"><button class="rel-go orange" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-warehouse"></i> Estoque de produtos</h3>
<form method="get" action="/relatorios/estoqueProduto">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Nro. resultados</label><input type="text" name="total_resultados" class="form-control"></div><div class="rel-field"><label>Ordem</label><select name="ordem" class="form-control"><option value="nome">Nome</option><option value="qtd">Quantidade</option></select></div>
<div class="rel-field full"><button class="rel-go green" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card ">
<h3><i class="la la-concierge-bell"></i> Atendimento</h3>
<form method="get" action="/relatorios/relatorioAtendimento">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div><div class="rel-field"><label>Usuario/Garcom</label>
<select name="usuario" class="form-control">
<option value="todos">Todos</option>
@foreach($usuarios as $u)
<option value="{{$u->id}}">{{$u->nome}}</option>
@endforeach
</select></div>
<div class="rel-field full"><button class="rel-go green" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card rel-new">
<h3><i class="la la-credit-card"></i> Formas de pagamento</h3>
<form method="get" action="/relatorios/formasPagamento">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div>
<div class="rel-field full"><button class="rel-go purple" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
<article class="rel-card rel-new">
<h3><i class="la la-motorcycle"></i> Pedidos delivery</h3>
<form method="get" action="/relatorios/pedidosDeliveryResumo">
<input type="hidden" name="saida" value="a4">
<div class="rel-fields">
<div class="rel-field"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control"></div><div class="rel-field"><label>Data final</label><input type="date" name="data_final" class="form-control"></div>
<div class="rel-field full"><button class="rel-go purple" type="submit">Gerar previa</button></div>
</div>
</form>
</article>
  </div>
</div>
@endsection
