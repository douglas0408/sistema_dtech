@extends('default.layout')
@section('content')
@php $c = $categoria ?? null; @endphp
<div class="content"><div class="container" style="max-width:640px">
	<h2 style="font-weight:800">{{ $c ? 'Editar' : 'Nova' }} categoria</h2>
	<form method="post" action="{{ $c ? '/mercadoCategoria/update' : '/mercadoCategoria/save' }}" enctype="multipart/form-data" class="card p-4">
		@csrf
		@if($c)<input type="hidden" name="id" value="{{ $c->id }}">@endif
		<div class="form-group"><label>Nome *</label><input name="nome" class="form-control" value="{{ $c->nome ?? '' }}" required></div>
		<div class="form-group"><label>Descrição</label><textarea name="descricao" class="form-control">{{ $c->descricao ?? '' }}</textarea></div>
		<div class="form-group"><label>Imagem</label><input type="file" name="file" accept="image/*"></div>
		@if($c)<label><input type="checkbox" name="status" value="1" {{ $c->status?'checked':'' }}> Ativa</label>@endif
		<button class="btn btn-success mt-2">Salvar</button>
		<a href="/mercadoCategoria" class="btn btn-secondary mt-2">Voltar</a>
	</form>
</div></div>
@endsection
