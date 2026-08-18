@extends('default.layout')
@section('content')
<div class="content"><div class="container">
	<div class="card card-custom">
		<div class="card-header"><h3 class="card-title">Editar endereço #{{ $endereco->id }}</h3></div>
		<form method="post" action="/clientesMercado/updateEndereco">
			@csrf
			<input type="hidden" name="id" value="{{ $endereco->id }}">
			<div class="card-body">
				<div class="row">
					<div class="form-group col-md-6"><label>Rua *</label><input name="rua" class="form-control" value="{{ $endereco->rua }}" required></div>
					<div class="form-group col-md-2"><label>Número *</label><input name="numero" class="form-control" value="{{ $endereco->numero }}" required></div>
					<div class="form-group col-md-4"><label>CEP</label><input name="cep" class="form-control" value="{{ $endereco->cep ?? '' }}"></div>
					<div class="form-group col-md-4">
						<label>Bairro (taxa)</label>
						<select name="bairro_id" class="form-control">
							<option value="">—</option>
							@foreach($bairros as $b)
							<option value="{{ $b->id }}" @if($endereco->bairro_id==$b->id) selected @endif>{{ $b->nome }} — R$ {{ number_format($b->valor_entrega,2,',','.') }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group col-md-4"><label>Bairro (texto)</label><input name="bairro" class="form-control" value="{{ $endereco->bairro }}"></div>
					<div class="form-group col-md-4"><label>Referência</label><input name="referencia" class="form-control" value="{{ $endereco->referencia }}"></div>
					<div class="form-group col-md-4"><label>Cidade</label><input name="cidade" class="form-control" value="{{ $endereco->cidade ?? '' }}"></div>
					<div class="form-group col-md-2"><label>UF</label><input name="uf" class="form-control" maxlength="2" value="{{ $endereco->uf ?? '' }}"></div>
				</div>
			</div>
			<div class="card-footer">
				<button class="btn btn-success">Salvar</button>
				<a href="/clientesMercado/enderecos/{{ $endereco->cliente_id }}" class="btn btn-secondary">Voltar</a>
			</div>
		</form>
	</div>
</div></div>
@endsection
