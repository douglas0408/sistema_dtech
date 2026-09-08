@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:720px;">
  <a href="/agendamentos/contatos" class="btn btn-secondary mb-3">← Voltar</a>
  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  <div class="card" style="border-radius:14px;"><div class="card-body">
    <h4 style="font-weight:800;">{{ $item->nome }}</h4>
    <p class="text-muted mb-1">{{ optional($item->created_at)->format('d/m/Y H:i') }} · {{ $item->status }}</p>
    <p><strong>E-mail:</strong> {{ $item->email }}<br><strong>Telefone:</strong> {{ $item->telefone }}</p>
    <div class="p-3 bg-light rounded" style="white-space:pre-wrap;">{{ $item->mensagem }}</div>
    <hr>
    <form method="post" action="/agendamentos/contatos/responder">
      @csrf
      <input type="hidden" name="id" value="{{ $item->id }}">
      <label>Anotação / resposta interna</label>
      <textarea class="form-control" name="resposta" rows="4">{{ $item->resposta }}</textarea>
      <button class="btn btn-primary mt-2" type="submit">Salvar e marcar respondido</button>
    </form>
  </div></div>
</div></div>
@endsection
