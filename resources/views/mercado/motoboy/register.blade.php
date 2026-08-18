@extends('default.layout')
@section('content')
@php $m = $motoboy ?? null; @endphp
<div class="content"><div class="container" style="max-width:560px">
	<h2 style="font-weight:800">{{ $m ? 'Editar' : 'Novo' }} motoboy</h2>
	<form method="post" action="{{ $m ? '/mercadoMotoboy/update' : '/mercadoMotoboy/save' }}" class="card p-4">
		@csrf
		@if($m)<input type="hidden" name="id" value="{{ $m->id }}">@endif
		<div class="form-group"><label>Nome *</label><input name="nome" class="form-control" value="{{ $m->nome ?? '' }}" required></div>
		<div class="form-group"><label>Telefone</label><input name="telefone" class="form-control" value="{{ $m->telefone ?? '' }}"></div>
		<div class="form-group"><label>Senha {{ $m ? '(deixe em branco para manter)' : '' }}</label><input type="password" name="senha" class="form-control"></div>
		@if($m)<label><input type="checkbox" name="ativo" value="1" {{ $m->ativo?'checked':'' }}> Ativo</label>@endif
		<button class="btn btn-success mt-2">Salvar</button>
		<a href="/mercadoMotoboy" class="btn btn-secondary mt-2">Voltar</a>
	</form>
</div></div>
@endsection
