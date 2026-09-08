@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container-fluid" style="max-width:1100px;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
    <div>
      <h3 style="margin:0;font-weight:800;">Clientes do agendamento</h3>
      <span style="color:#7E8299;font-size:13px;">Base exclusiva do webapp /agendar (não mistura com clientes do ERP)</span>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="/agendamentos/painel" class="btn btn-secondary">Painel</a>
      <a href="/agendamentos/clientes/new" class="btn btn-primary">Novo cliente</a>
    </div>
  </div>

  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

  <form method="get" action="/agendamentos/clientes" class="card" style="border-radius:14px;margin-bottom:14px;">
    <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
      <input type="text" name="pesquisa" class="form-control" style="max-width:320px;" placeholder="Nome, e-mail ou celular" value="{{ $q ?? '' }}">
      <button class="btn btn-primary" type="submit">Buscar</button>
      <a href="/agendamentos/clientes" class="btn btn-secondary">Limpar</a>
    </div>
  </form>

  <div class="card" style="border-radius:14px;border:1px solid #E4E8F0;">
    <div class="card-body table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Celular</th>
            <th>E-mail</th>
            <th>E-mail OK</th>
            <th>Status</th>
            <th style="width:240px;"></th>
          </tr>
        </thead>
        <tbody>
        @forelse($clientes as $c)
          <tr>
            <td>{{ $c->id }}</td>
            <td style="font-weight:700;">{{ $c->nomeCompleto() }}</td>
            <td>{{ $c->celular }}</td>
            <td>{{ $c->email }}</td>
            <td>
              @if($c->email_confirmado)
                <span class="badge badge-success">Sim</span>
              @else
                <span class="badge badge-warning">Pendente</span>
              @endif
            </td>
            <td>
              @if($c->ativo)
                <span class="badge badge-success">Ativo</span>
              @else
                <span class="badge badge-secondary">Inativo</span>
              @endif
            </td>
            <td>
              <a href="/agendamentos/clientes/edit/{{ $c->id }}" class="btn btn-sm btn-primary">Editar</a>
              <a href="/agendamentos/clientes/{{ $c->id }}/agendamentos" class="btn btn-sm btn-info">Agenda</a>
              <a href="/agendamentos/clientes/status/{{ $c->id }}" class="btn btn-sm btn-warning">{{ $c->ativo ? 'Desativar' : 'Ativar' }}</a>
              <a href="/agendamentos/clientes/delete/{{ $c->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Remover ou desativar este cliente?')">Excluir</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Nenhum cliente cadastrado no webapp ainda.</td></tr>
        @endforelse
        </tbody>
      </table>
      {{ $clientes->appends(request()->query())->links() }}
    </div>
  </div>
</div>
</div>
@endsection
