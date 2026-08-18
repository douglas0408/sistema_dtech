@extends('default.layout')
@section('content')
@php $c=$config??null; @endphp
<div class="content"><div class="container" style="max-width:720px">
<h2 style="font-weight:800">Configuração do Mercado</h2>
<form method="post" action="/configMercado/save" enctype="multipart/form-data" class="card p-4">@csrf
<input name="nome_exibicao" class="form-control mb-2" value="{{ $c->nome_exibicao??'' }}" placeholder="Nome">
<input name="email" class="form-control mb-2" value="{{ $c->email??'' }}" required>
<input name="telefone" class="form-control mb-2" value="{{ $c->telefone??'' }}">
<input name="funcionamento" class="form-control mb-2" value="{{ $c->funcionamento??'' }}" required>
<textarea name="descricao" class="form-control mb-2" required>{{ $c->descricao??'' }}</textarea>
<label>Banner promocional</label>
@if($c && !empty($c->banner))<img src="/imagens_mercado/{{ $c->banner }}" style="max-height:120px;display:block;margin-bottom:8px">
<label><input type="checkbox" name="remover_banner" value="1"> Remover</label>@endif
<input type="file" name="banner" accept="image/*" class="mb-3">
<button class="btn btn-primary">Salvar</button>
</form></div></div>
@endsection
