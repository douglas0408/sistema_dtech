@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container-fluid" style="max-width:1100px;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
    <div>
      <h3 style="margin:0;font-weight:800;">Agenda de atendimentos</h3>
      <span style="color:#7E8299;font-size:13px;">Gestão de horários, profissionais e confirmações</span>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;">
      <a href="/agendamentos" class="btn btn-secondary">Calendário</a>
      <a href="/agendamentos/minha-agenda" class="btn btn-info">Minha agenda</a>
      <a href="/agendamentos/disponibilidade" class="btn btn-warning">Disponibilidades</a>
      <a href="/agendamentos/config" class="btn btn-dark">Config site</a>
      <a href="/agendar" target="_blank" class="btn btn-primary">Abrir webapp</a>
    </div>
  </div>

  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif

  <div class="row" style="margin-bottom:16px;">
    @foreach($funcionarios as $f)
      <div class="col-md-3 col-sm-6" style="margin-bottom:10px;">
        <a href="/agendamentos/disponibilidade/{{ $f->id }}" style="display:block;text-decoration:none;border:1.5px solid #E4E8F0;border-radius:14px;padding:14px;background:#fff;color:#0B1220;">
          <div style="font-weight:800;">{{ $f->nome }}</div>
          <div style="font-size:12px;color:#7E8299;">Configurar horários →</div>
        </a>
      </div>
    @endforeach
  </div>

  <div class="card" style="border-radius:16px;border:1px solid #E4E8F0;">
    <div class="card-header" style="background:#F8FAFC;font-weight:800;">Próximos agendamentos</div>
    <div class="card-body table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Data</th><th>Horário</th><th>Cliente</th><th>Profissional</th><th>Total</th><th>Status</th><th></th>
          </tr>
        </thead>
        <tbody>
        @forelse($proximos as $a)
          <tr>
            <td>{{ \Carbon\Carbon::parse($a->data)->format('d/m/Y') }}</td>
            <td>{{ substr($a->inicio,0,5) }} – {{ substr($a->termino,0,5) }}</td>
            <td>@if($a->clienteAgendamento){{ trim($a->clienteAgendamento->nome.' '.$a->clienteAgendamento->sobrenome) }}@elseif($a->cliente){{ $a->cliente->razao_social ?? $a->cliente->nome_fantasia }}@else—@endif</td>
            <td>{{ $a->funcionario->nome ?? '—' }}</td>
            <td>R$ {{ number_format($a->total,2,',','.') }}</td>
            <td>
              @if($a->status)
                <span class="badge badge-success">Realizado</span>
              @else
                <span class="badge badge-warning">Agendado</span>
              @endif
            </td>
            <td>
              <a href="/agendamentos/detalhes/{{ $a->id }}" class="btn btn-sm btn-secondary">Detalhes</a>
              @if(!$a->status)
                <a href="/agendamentos/confirmar-atendimento/{{ $a->id }}" class="btn btn-sm btn-success" onclick="return confirm('Confirmar atendimento realizado?')">Confirmar</a>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Nenhum agendamento futuro.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
@endsection
