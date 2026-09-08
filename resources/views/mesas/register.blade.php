@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
	<div class="card-header">
		<h3 class="card-title">{{ isset($mesa) ? 'Editar mesa' : 'Nova mesa' }}</h3>
	</div>
	<form method="post" action="{{ isset($mesa) ? '/mesas/update' : '/mesas/save' }}">
		@csrf
		<input type="hidden" name="id" value="{{ isset($mesa) ? $mesa->id : 0 }}">
		<div class="card-body">
			<div class="form-group validated col-md-6 pl-0">
				<label>Nome da mesa *</label>
				<input type="text" class="form-control @if($errors->has('nome')) is-invalid @endif"
					name="nome" value="{{ isset($mesa) ? $mesa->nome : old('nome') }}"
					placeholder="Ex: Mesa 01, Varanda 3..." maxlength="50" required>
				@if($errors->has('nome'))
					<div class="invalid-feedback">{{ $errors->first('nome') }}</div>
				@endif
				<small class="form-text text-muted">O QR Code é gerado automaticamente na listagem.</small>
			</div>
		</div>
		<div class="card-footer">
			<button type="submit" class="btn btn-success"><i class="la la-check"></i> Salvar</button>
			<a href="/mesas" class="btn btn-secondary">Cancelar</a>
		</div>
	</form>
</div>
@endsection
