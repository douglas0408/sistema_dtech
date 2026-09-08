@extends('default.layout')
@section('content')
<div class="card card-custom">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <div>
      <h3 class="card-title" style="margin:0">Serviços do webapp</h3>
      <small class="text-muted">Cada item do site liga a um serviço principal (fiscal/NFS-e).</small>
    </div>
    <a href="/agendamentos/servicos/new" class="btn btn-primary">Novo serviço</a>
  </div>
  <div class="card-body">
    @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
    @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Imagem</th>
            <th>Nome webapp</th>
            <th>Categoria</th>
            <th>Serviço principal (NFS)</th>
            <th>Valor</th>
            <th>Tempo</th>
            <th>Status</th>
            <th width="160">Ações</th>
          </tr>
        </thead>
        <tbody>
        @forelse($itens as $s)
          <tr>
            <td>
              @if($s->imagem)
                <img src="{{ url($s->imagem) }}" style="width:48px;height:48px;object-fit:cover;border-radius:10px">
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td><strong>{{ $s->nomeExibicao() }}</strong></td>
            <td>{{ $s->categoria->nome ?? '—' }}</td>
            <td>{{ $s->servicoPrincipal->nome ?? ('#'.$s->servico_id) }}</td>
            <td>R$ {{ number_format($s->valorExibicao(), 2, ',', '.') }}</td>
            <td>{{ $s->tempoExibicao() }} min</td>
            <td>{{ $s->status ? 'Ativo' : 'Inativo' }}</td>
            <td>
              <a class="btn btn-sm btn-light-primary" href="/agendamentos/servicos/edit/{{ $s->id }}">Editar</a>
              <a class="btn btn-sm btn-light-danger" href="/agendamentos/servicos/delete/{{ $s->id }}" onclick="return confirm('Remover?')">Excluir</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center text-muted">Nenhum serviço no webapp. Cadastre e vincule ao serviço principal.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
