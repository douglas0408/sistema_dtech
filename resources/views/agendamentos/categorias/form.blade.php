@extends('default.layout')
@section('content')
<div class="card card-custom">
  <div class="card-header"><h3 class="card-title">{{ $item ? 'Editar categoria' : 'Nova categoria' }}</h3></div>
  <form method="post" action="/agendamentos/categorias/save" enctype="multipart/form-data">
    @csrf
    @if($item)<input type="hidden" name="id" value="{{ $item->id }}">@endif
    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif
      <div class="form-group">
        <label>Nome *</label>
        <input type="text" name="nome" class="form-control" required value="{{ old('nome', $item->nome ?? '') }}">
      </div>
      <div class="form-group">
        <label>Imagem da categoria</label>
        <input type="file" name="path" class="form-control" accept="image/*">
        @if(!empty($item->path))
          <div class="mt-2"><img src="{{ url($item->path) }}" style="max-height:80px;border-radius:10px"></div>
        @endif
      </div>
      <div class="form-group">
        <label class="checkbox">
          <input type="checkbox" name="status" value="1" {{ old('status', $item->status ?? 1) ? 'checked' : '' }}>
          <span></span> Ativa no webapp
        </label>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Salvar</button>
      <a href="/agendamentos/categorias" class="btn btn-secondary">Voltar</a>
    </div>
  </form>
</div>
@endsection
