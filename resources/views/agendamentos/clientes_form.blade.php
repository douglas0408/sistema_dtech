@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:720px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h3 style="margin:0;font-weight:800;">{{ isset($cliente) && $cliente ? 'Editar cliente' : 'Novo cliente' }}</h3>
    <a href="/agendamentos/clientes" class="btn btn-secondary">Voltar</a>
  </div>
  @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

  <form method="post" action="/agendamentos/clientes/save" class="card" style="border-radius:14px;">
    @csrf
    @if(isset($cliente) && $cliente)
      <input type="hidden" name="id" value="{{ $cliente->id }}">
    @endif
    <div class="card-body">
      <div class="row">
        <div class="form-group col-md-6">
          <label>Nome *</label>
          <input type="text" name="nome" class="form-control" required value="{{ old('nome', $cliente->nome ?? '') }}">
        </div>
        <div class="form-group col-md-6">
          <label>Sobrenome</label>
          <input type="text" name="sobrenome" class="form-control" value="{{ old('sobrenome', $cliente->sobrenome ?? '') }}">
        </div>
        <div class="form-group col-md-6">
          <label>Celular *</label>
          <input type="text" name="celular" class="form-control" required value="{{ old('celular', $cliente->celular ?? '') }}">
        </div>
        <div class="form-group col-md-6">
          <label>E-mail *</label>
          <input type="email" name="email" class="form-control" required value="{{ old('email', $cliente->email ?? '') }}">
        </div>
        <div class="form-group col-md-6">
          <label>{{ isset($cliente) && $cliente ? 'Nova senha (opcional)' : 'Senha *' }}</label>
          <input type="password" name="senha" class="form-control" @if(!isset($cliente) || !$cliente) required minlength="4" @endif>
        </div>
        <div class="form-group col-md-3">
          <label>Ativo</label>
          <select name="ativo" class="form-control">
            <option value="1" @if(old('ativo', $cliente->ativo ?? 1)==1) selected @endif>Sim</option>
            <option value="0" @if(old('ativo', $cliente->ativo ?? 1)==0) selected @endif>Não</option>
          </select>
        </div>
        <div class="form-group col-md-3">
          <label>E-mail confirmado</label>
          <select name="email_confirmado" class="form-control">
            <option value="1" @if(old('email_confirmado', $cliente->email_confirmado ?? 0)==1) selected @endif>Sim</option>
            <option value="0" @if(old('email_confirmado', $cliente->email_confirmado ?? 0)==0) selected @endif>Não</option>
          </select>
        </div>
        <div class="form-group col-md-12">
          <label>Observação interna</label>
          <textarea name="observacao" class="form-control" rows="3">{{ old('observacao', $cliente->observacao ?? '') }}</textarea>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Salvar</button>
      <a href="/agendamentos/clientes" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>
</div>
@endsection
