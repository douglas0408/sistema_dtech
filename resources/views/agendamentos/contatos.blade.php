@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h3 style="margin:0;font-weight:800;">Contatos do site</h3>
    <a href="/agendamentos/config" class="btn btn-secondary">Configurações</a>
  </div>
  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  <div class="card" style="border-radius:14px;"><div class="card-body table-responsive">
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Data</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse($lista as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ optional($c->created_at)->format('d/m/Y H:i') }}</td>
          <td>{{ $c->nome }}</td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->telefone }}</td>
          <td><span class="badge badge-{{ $c->status=='novo'?'danger':($c->status=='respondido'?'success':'secondary') }}">{{ $c->status }}</span></td>
          <td>
            <a href="/agendamentos/contatos/{{ $c->id }}" class="btn btn-sm btn-primary">Ver</a>
            <a href="/agendamentos/contatos/delete/{{ $c->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Remover?')">Excluir</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center">Nenhuma mensagem ainda.</td></tr>
      @endforelse
      </tbody>
    </table>
    {{ $lista->links() }}
  </div></div>
</div></div>
@endsection
