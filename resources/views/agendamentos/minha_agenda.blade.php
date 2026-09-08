@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:960px;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
    <div>
      <h3 style="margin:0;font-weight:800;">Minha agenda</h3>
      <span style="color:#7E8299;font-size:13px;">Confirme os atendimentos realizados</span>
    </div>
    <a href="/agendamentos/painel" class="btn btn-secondary">Painel</a>
  </div>
  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif

  @if(!$func)
    <div class="card" style="border-radius:14px;"><div class="card-body">
      <p>Seu usuário não está vinculado a um funcionário. Selecione para visualizar:</p>
      <select class="form-control" onchange="if(this.value) location.href='/agendamentos/minha-agenda?funcionario_id='+this.value">
        <option value="">—</option>
        @foreach($funcionarios as $f)
          <option value="{{ $f->id }}">{{ $f->nome }}</option>
        @endforeach
      </select>
      <p class="text-muted mt-3 mb-0" style="font-size:13px;">Vincule em /funcionarios o campo usuário ao profissional.</p>
    </div></div>
  @else
    <div class="alert alert-light" style="border-radius:12px;font-weight:700;">Profissional: {{ $func->nome }}</div>
    <div class="card" style="border-radius:14px;">
      <div class="card-body table-responsive">
        <table class="table table-hover">
          <thead><tr><th>Data</th><th>Horário</th><th>Cliente</th><th>Valor</th><th>Status</th><th></th></tr></thead>
          <tbody>
          @forelse($lista as $a)
            <tr>
              <td>{{ \Carbon\Carbon::parse($a->data)->format('d/m/Y') }}</td>
              <td>{{ substr($a->inicio,0,5) }}</td>
              <td>{{ $a->cliente->razao_social ?? '—' }}</td>
              <td>R$ {{ number_format($a->total,2,',','.') }}</td>
              <td>@if($a->status)<span class="badge badge-success">Realizado</span>@else<span class="badge badge-warning">Pendente</span>@endif</td>
              <td>
                @if(!$a->status)
                  <a href="/agendamentos/confirmar-atendimento/{{ $a->id }}" class="btn btn-sm btn-success" onclick="return confirm('Marcar como realizado?')">Confirmar atendimento</a>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted">Sem agendamentos recentes.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @endif
</div>
</div>
@endsection
