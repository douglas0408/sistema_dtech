@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="card card-custom">
		<div class="card-header"><h3 class="card-title">Novo endereço — {{ $cliente->nome }}</h3></div>
		<form method="post" action="/clientesMercado/enderecosStore">
			@csrf
			<input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
			<div class="card-body">
				<div class="row">
					<div class="form-group col-md-6"><label>Rua *</label><input name="rua" class="form-control" required></div>
					<div class="form-group col-md-2"><label>Número *</label><input name="numero" class="form-control" required></div>
					<div class="form-group col-md-4"><label>CEP</label><input name="cep" class="form-control" id="cep"></div>
					<div class="form-group col-md-4">
						<label>Bairro (taxa)</label>
						<select name="bairro_id" class="form-control">
							<option value="">—</option>
							@foreach($bairros as $b)
							<option value="{{ $b->id }}">{{ $b->nome }} — R$ {{ number_format($b->valor_entrega,2,',','.') }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group col-md-4"><label>Bairro (texto)</label><input name="bairro" class="form-control"></div>
					<div class="form-group col-md-4"><label>Referência</label><input name="referencia" class="form-control"></div>
					<div class="form-group col-md-4"><label>Cidade</label><input name="cidade" class="form-control"></div>
					<div class="form-group col-md-2"><label>UF</label><input name="uf" class="form-control" maxlength="2"></div>
				</div>
			</div>
			<div class="card-footer">
				<button class="btn btn-success">Salvar</button>
				<a href="/clientesMercado/enderecos/{{ $cliente->id }}" class="btn btn-secondary">Voltar</a>
			</div>
		</form>
	</div>
</div></div>
@endsection
