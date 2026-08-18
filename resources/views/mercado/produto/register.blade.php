@extends('default.layout')
@section('content')
@php $p = $produto ?? null; @endphp
<div class="content"><div class="container" style="max-width:800px">
	<h2 style="font-weight:800">{{ $p ? 'Editar' : 'Cadastrar' }} produto de mercado</h2>
	<p class="text-muted">Vincule a um produto do cadastro principal (estoque/PDV) ou crie um novo nome.</p>
	@if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
	<form method="post" action="{{ $p ? '/mercadoProduto/update' : '/mercadoProduto/save' }}" enctype="multipart/form-data" class="card p-4">
		@csrf
		@if($p)<input type="hidden" name="id" value="{{ $p->id }}">@endif

		<div class="form-group">
			<label>Categoria do mercado *</label>
			<select name="categoria_id" class="form-control" required>
				<option value="">Selecione</option>
				@foreach($categorias as $c)
				<option value="{{ $c->id }}" @if(($p->categoria_id ?? '') == $c->id) selected @endif>{{ $c->nome }}</option>
				@endforeach
			</select>
		</div>

		<div class="form-group">
			<label>Produto do sistema (estoque / PDV)</label>
			<select name="produto_id" class="form-control" id="produto_id">
				<option value="">— Selecionar existente —</option>
				@foreach($produtos as $prod)
				<option value="{{ $prod->id }}" @if(($p->produto_id ?? '') == $prod->id) selected @endif>{{ $prod->nome }} (cód. {{ $prod->id }})</option>
				@endforeach
			</select>
			<small class="text-muted">Se escolher um produto existente, o mercado fica vinculado a ele para o PDV.</small>
		</div>

		@if(!$p)
		<div class="form-group">
			<label>Ou nome de produto novo (cria no cadastro principal)</label>
			<input type="text" name="produto_novo" class="form-control" placeholder="Ex: Arroz 5kg">
		</div>
		@endif

		<div class="form-group">
			<label>Nome de exibição no webapp</label>
			<input type="text" name="nome" class="form-control" value="{{ $p->nome ?? '' }}" placeholder="Se vazio, usa o nome do produto do sistema">
		</div>
		<div class="form-group">
			<label>Descrição</label>
			<textarea name="descricao" class="form-control" rows="2">{{ $p->descricao ?? '' }}</textarea>
		</div>
		<div class="row">
			<div class="col-md-4 form-group">
				<label>Valor de venda *</label>
				<input type="text" name="valor" class="form-control" value="{{ $p->valor ?? '' }}" required>
			</div>
			<div class="col-md-4 form-group">
				<label>Valor anterior (riscado)</label>
				<input type="text" name="valor_anterior" class="form-control" value="{{ $p->valor_anterior ?? '' }}">
			</div>
			<div class="col-md-4 form-group">
				<label>Unidade</label>
				<input type="text" name="unidade" class="form-control" value="{{ $p->unidade ?? 'UN' }}">
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 form-group">
				<label>Código de barras</label>
				<input type="text" name="codigo_barras" class="form-control" value="{{ $p->codigo_barras ?? '' }}">
			</div>
			<div class="col-md-6 form-group">
				<label>Referência</label>
				<input type="text" name="referencia" class="form-control" value="{{ $p->referencia ?? '' }}">
			</div>
		</div>
		<div class="form-group">
			<label>Foto</label>
			@if($p && $p->imagem)<div class="mb-2"><img src="/imagens_produtos_mercado/{{ $p->imagem }}" style="max-height:80px"></div>@endif
			<input type="file" name="file" accept="image/*">
		</div>
		@if($p)
		<label class="d-block"><input type="checkbox" name="status" value="1" {{ $p->status ? 'checked' : '' }}> Ativo no webapp</label>
		@endif
		<label class="d-block mb-3"><input type="checkbox" name="destaque" value="1" {{ ($p->destaque ?? 0) ? 'checked' : '' }}> Destaque</label>
		<button type="submit" class="btn btn-success">Salvar</button>
		<a href="/mercadoProduto" class="btn btn-secondary">Voltar</a>
	</form>
</div></div>
@endsection
