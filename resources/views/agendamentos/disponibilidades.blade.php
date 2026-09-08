@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:900px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <h3 style="margin:0;font-weight:800;">Disponibilidade dos profissionais</h3>
    <a href="/agendamentos/painel" class="btn btn-secondary">Painel</a>
  </div>
  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

  <div class="card" style="border-radius:14px;margin-bottom:16px;">
    <div class="card-body">
      <label style="font-weight:700;">Selecione o profissional</label>
      <select class="form-control" onchange="if(this.value) location.href='/agendamentos/disponibilidade/'+this.value">
        <option value="">— escolher —</option>
        @foreach($funcionarios as $f)
          <option value="{{ $f->id }}" @if($funcionario && $funcionario->id==$f->id) selected @endif>{{ $f->nome }}</option>
        @endforeach
      </select>
    </div>
  </div>

  @if($funcionario)
  <div class="card" style="border-radius:14px;margin-bottom:16px;">
    <div class="card-header" style="font-weight:800;">Adicionar horário — {{ $funcionario->nome }}</div>
    <div class="card-body">
      <form method="post" action="/agendamentos/disponibilidade/salvar" class="row">
        @csrf
        <input type="hidden" name="funcionario_id" value="{{ $funcionario->id }}">
        <div class="form-group col-md-4">
          <label>Dia da semana</label>
          <select name="dia_semana" class="form-control" required>
            <option value="1">Segunda</option>
            <option value="2">Terça</option>
            <option value="3">Quarta</option>
            <option value="4">Quinta</option>
            <option value="5">Sexta</option>
            <option value="6">Sábado</option>
            <option value="0">Domingo</option>
          </select>
        </div>
        <div class="form-group col-md-3">
          <label>Início</label>
          <input type="time" name="hora_inicio" class="form-control" value="08:00" required>
        </div>
        <div class="form-group col-md-3">
          <label>Fim</label>
          <input type="time" name="hora_fim" class="form-control" value="12:00" required>
        </div>
        <div class="form-group col-md-2" style="display:flex;align-items:flex-end;">
          <button class="btn btn-primary btn-block" type="submit">Adicionar</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card" style="border-radius:14px;">
    <div class="card-header" style="font-weight:800;">Horários cadastrados</div>
    <div class="card-body table-responsive">
      <table class="table">
        <thead><tr><th>Dia</th><th>Início</th><th>Fim</th><th></th></tr></thead>
        <tbody>
        @forelse($lista as $h)
          <tr>
            <td>{{ \App\Models\FuncionarioDisponibilidade::nomeDia($h->dia_semana) }}</td>
            <td>{{ substr($h->hora_inicio,0,5) }}</td>
            <td>{{ substr($h->hora_fim,0,5) }}</td>
            <td><a href="/agendamentos/disponibilidade/delete/{{ $h->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Remover?')">Excluir</a></td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted">Nenhum horário. Cadastre a grade semanal deste profissional.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @endif
</div>
</div>
@endsection
