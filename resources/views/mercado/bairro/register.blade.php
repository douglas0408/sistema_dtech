@extends('default.layout')
@section('content')
@php $b = $bairro ?? null; @endphp
<div class="content"><div class="container" style="max-width:560px">
	<h2 style="font-weight:800">{{ $b ? 'Editar' : 'Novo' }} bairro</h2>
	<form method="post" action="{{ $b ? '/mercadoBairro/update' : '/mercadoBairro/save' }}" class="card p-4">
		@csrf
		@if($b)<input type="hidden" name="id" value="{{ $b->id }}">@endif
		<div class="form-group"><label>Nome do bairro *</label><input name="nome" class="form-control" value="{{ $b->nome ?? '' }}" required></div>
		<div class="form-group"><label>Taxa de entrega (R$)</label><input name="valor_entrega" class="form-control" value="{{ $b->valor_entrega ?? '0,00' }}"></div>
		@if($b)<label><input type="checkbox" name="ativo" value="1" {{ $b->ativo?'checked':'' }}> Ativo</label>@endif
		<button class="btn btn-success mt-2">Salvar</button>
		<a href="/mercadoBairro" class="btn btn-secondary mt-2">Voltar</a>
	</form>
</div></div>
@endsection
