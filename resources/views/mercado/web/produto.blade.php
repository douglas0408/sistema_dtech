@extends('mercado.web.layout')
@section('content')
<a href="/mercado" style="display:block;text-align:center;color:#0369A1;font-weight:600;margin-bottom:8px">← Voltar</a>
<div class="mw-section" style="padding:0;overflow:hidden">
@if($produto->imagem)<img src="/imagens_produtos_mercado/{{ $produto->imagem }}" style="width:100%;max-height:240px;object-fit:cover">@endif
<div style="padding:14px;text-align:center">
<div style="font-size:12px;color:#64748B">{{ $produto->categoria->nome ?? '' }}</div>
<h2 style="margin:4px 0;font-weight:800">{{ $produto->nome }}</h2>
<div style="font-size:1.3rem;font-weight:800;color:#0369A1">R$ {{ number_format($produto->valor,2,',','.') }}</div>
<p style="color:#475569;font-size:14px">{{ $produto->descricao }}</p>
<form method="post" action="/mercado/carrinho/add" style="text-align:left">@csrf
<input type="hidden" name="produto_id" value="{{ $produto->id }}">
<label class="mw-label">Quantidade</label><input class="mw-input" type="number" name="quantidade" value="1" min="1">
<label class="mw-label">Observação</label><input class="mw-input" name="observacao">
<button class="mw-btn mw-btn-primary">Adicionar</button></form>
</div></div>
@endsection
