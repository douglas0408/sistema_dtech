@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">
	<div class="dtech-page-header">
		<div>
			<h3 class="dtech-page-title">Bordas — {{ $tamanho->nome }}</h3>
			<span class="subtitle">Escolha um ingrediente já cadastrado e o valor desta borda neste tamanho.</span>
		</div>
		<a href="/tamanhosPizza" class="btn btn-light">Voltar</a>
	</div>

	@if(session('message'))
	<div class="alert alert-{{ session('color') == 'red' ? 'danger' : 'success' }}">{{ session('message') }}</div>
	@endif

	<div class="card card-custom mb-4">
		<div class="card-body">
			<form method="post" action="/tamanhosPizza/bordas" class="form-row align-items-end">
				@csrf
				<input type="hidden" name="tamanho_id" value="{{ $tamanho->id }}">
				<div class="form-group col-md-6">
					<label>Ingrediente / borda</label>
					<select name="complemento_id" class="form-control" required>
						<option value="">Selecione</option>
						@foreach($ingredientes as $i)
						<option value="{{ $i->id }}" @if(in_array((int)$i->id, $usados)) disabled @endif>{{ $i->nome }} @if(in_array((int)$i->id, $usados)) (já neste tamanho) @endif</option>
						@endforeach
					</select>
				</div>
				<div class="form-group col-md-3">
					<label>Valor neste tamanho</label>
					<input type="text" name="valor" class="form-control" placeholder="0,00" required>
				</div>
				<div class="form-group col-md-3">
					<button class="btn btn-success" type="submit">Vincular borda</button>
				</div>
			</form>
		</div>
	</div>

	<div class="card card-custom">
		<div class="card-body" style="padding:0 !important;">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Borda</th>
						<th>Valor neste tamanho</th>
						<th style="width:120px;"></th>
					</tr>
				</thead>
				<tbody>
					@forelse($bordas as $b)
					<tr>
						<td>{{ optional($b->complemento)->nome ?? 'Ingrediente removido' }}</td>
						<td>R$ {{ number_format($b->valor, 2, ',', '.') }}</td>
						<td><a class="btn btn-sm btn-danger" href="/tamanhosPizza/borda/delete/{{ $b->id }}" onclick="return confirm('Remover esta borda deste tamanho?');">Remover</a></td>
					</tr>
					@empty
					<tr><td colspan="3" class="text-center text-muted py-4">Nenhuma borda neste tamanho. Sem borda cadastrada, o cliente não vê esse passo.</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
</div>
@endsection
