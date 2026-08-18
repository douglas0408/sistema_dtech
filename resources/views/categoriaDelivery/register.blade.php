@extends('default.layout')
@section('content')

<style>
.cat-wrap { max-width: 820px; margin: 0 auto; }
.cat-card {
	background: #fff; border: 1px solid #E4E8F0; border-radius: 14px;
	padding: 22px 24px; margin-bottom: 16px;
}
.cat-card h3 {
	font-size: 18px; font-weight: 800; text-transform: uppercase;
	margin: 0 0 16px; color: #181C32;
}
.cat-card label { font-size: 12px; font-weight: 700; color: #3F4254; }
.cat-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
.cat-actions .btn { min-width: 140px; font-weight: 700; border-radius: 10px; }
.cat-preview {
	width: 120px; height: 120px; border-radius: 12px;
	background-size: cover; background-position: center;
	border: 1px solid #E4E8F0; background-color: #F8F9FC;
}
</style>

<div class="cat-wrap">
	<div class="cat-card">
		<h3>{{ isset($categoria) ? 'Editar categoria' : 'Nova categoria' }}</h3>

		@if(session('mensagem_sucesso'))
		<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
		@endif
		@if(session('mensagem_erro'))
		<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
		@endif

		<form method="post" action="{{ isset($categoria) ? '/deliveryCategoria/update' : '/deliveryCategoria/save' }}" enctype="multipart/form-data">
			@csrf
			<input type="hidden" name="id" value="{{ isset($categoria) ? $categoria->id : 0 }}">

			<div class="form-group">
				<label>Nome</label>
				<input type="text" class="form-control @if($errors->has('nome')) is-invalid @endif"
					name="nome" value="{{ isset($categoria) ? $categoria->nome : old('nome') }}" maxlength="50" required>
				@if($errors->has('nome'))
				<div class="invalid-feedback d-block">{{ $errors->first('nome') }}</div>
				@endif
			</div>

			<div class="form-group">
				<label>Descricao</label>
				<textarea class="form-control @if($errors->has('descricao')) is-invalid @endif"
					name="descricao" rows="3" maxlength="120" required>{{ isset($categoria) ? $categoria->descricao : old('descricao') }}</textarea>
				@if($errors->has('descricao'))
				<div class="invalid-feedback d-block">{{ $errors->first('descricao') }}</div>
				@endif
			</div>

			<div class="form-group">
				<label>Imagem {{ isset($categoria) ? '(opcional na edicao)' : '' }}</label>
				@php
					$imgUrl = '/imgs/no_image.png';
					if(isset($categoria) && !empty($categoria->path)){
						$rel = 'imagens_categorias/'.$categoria->path;
						if(file_exists(public_path($rel)) || file_exists($rel)){
							$imgUrl = '/'.$rel;
						}
					}
				@endphp
				<div class="cat-preview mb-2" id="cat-preview" style="background-image: url({{ $imgUrl }})"></div>
				<input type="file" name="file" accept=".png,.jpg,.jpeg" class="form-control @if($errors->has('file')) is-invalid @endif"
					onchange="if(this.files && this.files[0]){ var r=new FileReader(); r.onload=function(e){ document.getElementById('cat-preview').style.backgroundImage='url('+e.target.result+')'; }; r.readAsDataURL(this.files[0]); }">
				<small class="text-muted">Formatos: .png, .jpg, .jpeg</small>
				@if($errors->has('file'))
				<div class="text-danger">{{ $errors->first('file') }}</div>
				@endif
			</div>

			<div class="cat-actions">
				<button type="submit" class="btn btn-success">
					<i class="la la-check"></i> Salvar
				</button>
				<a href="/deliveryCategoria" class="btn btn-light-danger">
					<i class="la la-close"></i> Cancelar
				</a>
			</div>
		</form>
	</div>
</div>

@endsection
