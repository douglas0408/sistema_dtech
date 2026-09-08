@extends('default.layout')
@section('content')
<div class="card card-custom">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <h3 class="card-title" style="margin:0">Categorias do webapp de agendamento</h3>
    <a href="/agendamentos/categorias/new" class="btn btn-primary">Nova categoria</a>
  </div>
  <div class="card-body">
    @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
    @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
    <div class="table-responsive">
      <table class="table table-hover">
        <thead><tr><th>Imagem</th><th>Nome</th><th>Status</th><th width="160">Ações</th></tr></thead>
        <tbody>
        @forelse($itens as $c)
          <tr>
            <td>
              @if($c->path)
                <img src="{{ url($c->path) }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:10px">
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td><strong>{{ $c->nome }}</strong></td>
            <td>{{ $c->status ? 'Ativa' : 'Inativa' }}</td>
            <td>
              <a class="btn btn-sm btn-light-primary" href="/agendamentos/categorias/edit/{{ $c->id }}">Editar</a>
              <a class="btn btn-sm btn-light-danger" href="/agendamentos/categorias/delete/{{ $c->id }}" onclick="return confirm('Remover categoria?')">Excluir</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted">Nenhuma categoria. Cadastre para o webapp /agendar.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
