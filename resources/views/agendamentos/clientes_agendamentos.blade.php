@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:960px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
      <h3 style="margin:0;font-weight:800;">Agendamentos — {{ $cliente->nomeCompleto() }}</h3>
      <span style="color:#7E8299;font-size:13px;">{{ $cliente->email }} · {{ $cliente->celular }}</span>
    </div>
    <a href="/agendamentos/clientes" class="btn btn-secondary">Voltar</a>
  </div>
  <div class="card" style="border-radius:14px;">
    <div class="card-body table-responsive">
      <table class="table table-hover">
        <thead><tr><th>Data</th><th>Horário</th><th>Profissional</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($lista as $a)
          <tr>
            <td>{{ \Carbon\Carbon::parse($a->data)->format('d/m/Y') }}</td>
            <td>{{ substr($a->inicio,0,5) }}</td>
            <td>{{ $a->funcionario->nome ?? '—' }}</td>
            <td>R$ {{ number_format($a->total,2,',','.') }}</td>
            <td>@if($a->status)<span class="badge badge-success">Realizado</span>@else<span class="badge badge-warning">Agendado</span>@endif</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">Nenhum agendamento.</td></tr>
        @endforelse
        </tbody>
      </table>
      {{ $lista->links() }}
    </div>
  </div>
</div>
</div>
@endsection
