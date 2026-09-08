@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:900px;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
    <div>
      <h3 style="margin:0;font-weight:800;">Configurações do Agendamento</h3>
      <span style="color:#7E8299;font-size:13px;">Site: <strong>/agendar</strong></span>
    </div>
    <div style="display:flex;gap:8px;">
      <a href="/agendamentos" class="btn btn-secondary">Agenda</a>
      <a href="/agendamentos/contatos" class="btn btn-info">Contatos</a>
      <a href="/agendar" target="_blank" class="btn btn-dark">Abrir site</a>
    </div>
  </div>
  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif
  <form method="post" action="/agendamentos/config/salvar" enctype="multipart/form-data" class="card" style="border-radius:14px;">
    @csrf
    <div class="card-body">
      <h5 style="font-weight:800;">Identidade do negócio</h5>
      <div class="row">
        <div class="form-group col-md-6"><label>Nome do negócio (topo do site)</label>
          <input class="form-control" name="nome_exibicao" value="{{ $config->nome_exibicao ?? '' }}" required></div>
        <div class="form-group col-md-3"><label>Cor principal</label>
          <input type="color" class="form-control" name="cor_primaria" value="{{ $config->cor_primaria ?? '#2563EB' }}" style="height:40px;padding:4px;"></div>
        <div class="form-group col-md-3"><label>Telefone</label>
          <input class="form-control" name="telefone" value="{{ $config->telefone ?? '' }}"></div>
        <div class="form-group col-md-6"><label>E-mail de contato</label>
          <input class="form-control" name="email" value="{{ $config->email ?? '' }}"></div>
        <div class="form-group col-md-6"><label>Título do banner</label>
          <input class="form-control" name="texto_banner" value="{{ $config->texto_banner ?? '' }}"></div>
        <div class="form-group col-md-12"><label>Subtítulo do banner</label>
          <input class="form-control" name="subtitulo_banner" value="{{ $config->subtitulo_banner ?? '' }}"></div>
        <div class="form-group col-md-12"><label>Sobre nós</label>
          <textarea class="form-control" name="sobre_nos" rows="6">{{ $config->sobre_nos ?? '' }}</textarea></div>
      </div>
      <h5 style="font-weight:800;margin-top:12px;">Banner</h5>
      <div class="form-group"><label>Imagem do banner (recomendado 1200x500)</label>
        <input type="file" class="form-control" name="banner_1" accept="image/*">
        @if(!empty($config->banner_1))<small><a href="/{{ $config->banner_1 }}" target="_blank">Ver atual</a></small>@endif
      </div>

      <hr style="margin:20px 0;">
      <h5 style="font-weight:800;">E-mail de confirmação de cadastro</h5>
      <p style="color:#7E8299;font-size:13px;margin-bottom:12px;">
        Texto enviado ao cliente após o registro no webapp. Use as variáveis:
        <code>{nome}</code>, <code>{email}</code>, <code>{empresa}</code> e
        <strong>não remova</strong> a linha do link — o sistema adiciona automaticamente o botão/link de ativação no final.
      </p>
      <div class="row">
        <div class="form-group col-md-12">
          <label>Assunto do e-mail</label>
          <input class="form-control" name="email_confirmacao_assunto"
            value="{{ $config->email_confirmacao_assunto ?? 'Confirme seu cadastro' }}">
        </div>
        <div class="form-group col-md-12">
          <label>Corpo da mensagem</label>
          <textarea class="form-control" name="email_confirmacao_corpo" rows="8" placeholder="Olá {nome},&#10;&#10;Obrigado por se cadastrar em {empresa}.&#10;Para ativar sua conta e agendar serviços, clique no link abaixo.">{{ $config->email_confirmacao_corpo ?? '' }}</textarea>
        </div>
      </div>

      <h5 style="font-weight:800;margin-top:12px;">Horários no site</h5>
      <div class="row">
        <div class="form-group col-md-3"><label>Início</label>
          <input type="time" class="form-control" name="horario_inicio" value="{{ substr($config->horario_inicio ?? '08:00',0,5) }}"></div>
        <div class="form-group col-md-3"><label>Fim</label>
          <input type="time" class="form-control" name="horario_fim" value="{{ substr($config->horario_fim ?? '18:00',0,5) }}"></div>
        <div class="form-group col-md-3"><label>Intervalo (min)</label>
          <input type="number" class="form-control" name="intervalo_minutos" min="15" value="{{ $config->intervalo_minutos ?? 30 }}"></div>
        <div class="form-group col-md-3"><label>Dias à frente</label>
          <input type="number" class="form-control" name="dias_antecedencia" min="1" value="{{ $config->dias_antecedencia ?? 30 }}"></div>
      </div>
    </div>
    <div class="card-footer"><button type="submit" class="btn btn-primary">Salvar</button></div>
  </form>
</div></div>
@endsection
