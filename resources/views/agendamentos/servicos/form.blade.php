@extends('default.layout')
@section('content')
<div class="card card-custom">
  <div class="card-header">
    <h3 class="card-title">{{ $item ? 'Editar serviço do webapp' : 'Novo serviço do webapp' }}</h3>
  </div>
  <form method="post" action="/agendamentos/servicos/save" enctype="multipart/form-data">
    @csrf
    @if($item)<input type="hidden" name="id" value="{{ $item->id }}">@endif
    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif
      <div class="row">
        <div class="form-group col-md-6">
          <label>Categoria do webapp *</label>
          <select name="categoria_id" class="form-control" required>
            <option value="">Selecione</option>
            @foreach($categorias as $c)
              <option value="{{ $c->id }}" @if(old('categoria_id', $item->categoria_id ?? '')==$c->id) selected @endif>{{ $c->nome }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-6">
          <label>Serviço principal (fiscal / NFS-e) *</label>
          <select name="servico_id" class="form-control" required>
            <option value="">Selecione o cadastro em /servicos</option>
            @foreach($servicos as $sp)
              <option value="{{ $sp->id }}" @if(old('servico_id', $item->servico_id ?? '')==$sp->id) selected @endif>
                {{ $sp->nome }} — R$ {{ number_format((float)$sp->valor, 2, ',', '.') }}
              </option>
            @endforeach
          </select>
          <small class="form-text text-muted">Os dados tributários da NFS-e vêm deste cadastro.</small>
        </div>
        <div class="form-group col-md-6">
          <label>Nome no webapp (opcional)</label>
          <input type="text" name="nome" class="form-control" value="{{ old('nome', $item->nome ?? '') }}" placeholder="Se vazio, usa o nome do serviço principal">
        </div>
        <div class="form-group col-md-3">
          <label>Valor no webapp (opcional)</label>
          <input type="text" name="valor" class="form-control" value="{{ old('valor', isset($item) && $item->valor !== null ? $item->valor : '') }}" placeholder="Usa o do principal">
        </div>
        <div class="form-group col-md-3">
          <label>Tempo (min)</label>
          <input type="number" name="tempo_servico" class="form-control" min="5" value="{{ old('tempo_servico', $item->tempo_servico ?? '') }}" placeholder="Usa o do principal">
        </div>
        <div class="form-group col-md-12">
          <label>Descrição</label>
          <textarea name="descricao" class="form-control" rows="3">{{ old('descricao', $item->descricao ?? '') }}</textarea>
        </div>
        <div class="form-group col-md-6">
          <label>Imagem do serviço</label>
          <input type="file" name="imagem" class="form-control" accept="image/*">
          @if(!empty($item->imagem))
            <div class="mt-2"><img src="{{ url($item->imagem) }}" style="max-height:90px;border-radius:10px"></div>
          @endif
        </div>
        <div class="form-group col-md-3">
          <label class="checkbox mt-8">
            <input type="checkbox" name="status" value="1" {{ old('status', $item->status ?? 1) ? 'checked' : '' }}>
            <span></span> Ativo
          </label>
        </div>
        <div class="form-group col-md-3">
          <label class="checkbox mt-8">
            <input type="checkbox" name="destaque" value="1" {{ old('destaque', $item->destaque ?? 0) ? 'checked' : '' }}>
            <span></span> Destaque
          </label>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Salvar</button>
      <a href="/agendamentos/servicos" class="btn btn-secondary">Voltar</a>
    </div>
  </form>
</div>
@endsection
