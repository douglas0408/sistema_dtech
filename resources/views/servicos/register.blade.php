@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:980px;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
    <div>
      <h3 style="margin:0;font-weight:800;">{{ isset($servico) ? 'Editar serviço' : 'Novo serviço' }}</h3>
      <span style="color:#7E8299;font-size:13px;">Vincule profissionais que executam este serviço</span>
    </div>
    <a href="/servicos" class="btn btn-secondary">Voltar</a>
  </div>

  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

  <form method="post" action="{{ isset($servico) ? '/servicos/update' : '/servicos/save' }}" class="card" style="border-radius:16px;border:1px solid #E4E8F0;box-shadow:0 8px 24px rgba(15,23,42,.05);">
    @csrf
    @if(isset($servico))
      <input type="hidden" name="id" value="{{ $servico->id }}">
    @endif
    <div class="card-body" style="padding:22px;">
      <h5 style="font-weight:800;margin-bottom:14px;">Dados do serviço</h5>
      <div class="row">
        <div class="form-group col-md-8">
          <label>Nome do serviço</label>
          <input type="text" class="form-control @if($errors->has('nome')) is-invalid @endif" name="nome" value="{{ isset($servico) ? $servico->nome : old('nome') }}" required>
          @if($errors->has('nome'))<div class="invalid-feedback">{{ $errors->first('nome') }}</div>@endif
        </div>
        <div class="form-group col-md-4">
          <label>Categoria</label>
          <select class="form-control" name="categoria_id" required>
            @foreach($categorias as $c)
              <option value="{{ $c->id }}" @if(isset($servico) && $servico->categoria_id==$c->id) selected @endif>{{ $c->nome }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-3">
          <label>Valor (R$)</label>
          <input type="text" class="form-control money @if($errors->has('valor')) is-invalid @endif" name="valor" id="valor" value="{{ isset($servico) ? $servico->valor : old('valor') }}" required>
        </div>
        <div class="form-group col-md-3">
          <label>Tempo (minutos)</label>
          <input type="number" class="form-control" name="tempo_servico" min="5" value="{{ isset($servico) ? $servico->tempo_servico : (old('tempo_servico') ?: 30) }}" required>
        </div>
        <div class="form-group col-md-3">
          <label>Comissão (opcional)</label>
          <input type="text" class="form-control money" name="comissao" value="{{ isset($servico) ? $servico->comissao : old('comissao') }}">
        </div>
        <div class="form-group col-md-3">
          <label>Unidade cobrança</label>
          <input type="text" class="form-control" name="unidade_cobranca" value="{{ isset($servico) ? $servico->unidade_cobranca : (old('unidade_cobranca') ?: 'UN') }}">
        </div>
      </div>

      <hr style="margin:18px 0;">
      <h5 style="font-weight:800;margin-bottom:8px;">Profissionais que realizam este serviço</h5>
      <p style="color:#7E8299;font-size:13px;margin-bottom:12px;">O cliente poderá escolher um destes funcionários no agendamento online, conforme a disponibilidade de cada um.</p>
      <div class="row">
        @php $sel = $funcionariosSelecionados ?? []; @endphp
        @forelse(($funcionarios ?? []) as $f)
          <div class="col-md-4 col-sm-6">
            <label style="display:flex;align-items:center;gap:10px;border:1.5px solid #E4E8F0;border-radius:12px;padding:12px 14px;margin-bottom:10px;cursor:pointer;background:#fff;">
              <input type="checkbox" name="funcionarios[]" value="{{ $f->id }}" @if(in_array($f->id, $sel)) checked @endif style="width:18px;height:18px;">
              <span style="font-weight:700;">{{ $f->nome }}</span>
            </label>
          </div>
        @empty
          <div class="col-12"><div class="alert alert-warning mb-0">Nenhum funcionário cadastrado. Cadastre em /funcionarios.</div></div>
        @endforelse
      </div>

      <hr style="margin:18px 0;">
      <h5 style="font-weight:800;margin-bottom:14px;">NFS-e (opcional)</h5>
      <div class="row">
        <div class="form-group col-md-3">
          <label>Código LC 116</label>
          <input type="text" class="form-control" name="codigo_lc116" value="{{ isset($servico) ? $servico->codigo_lc116 : old('codigo_lc116') }}">
        </div>
        <div class="form-group col-md-3">
          <label>Cód. trib. município</label>
          <input type="text" class="form-control" name="codigo_tributacao_municipio" value="{{ isset($servico) ? $servico->codigo_tributacao_municipio : old('codigo_tributacao_municipio') }}">
        </div>
        <div class="form-group col-md-3">
          <label>CNAE</label>
          <input type="text" class="form-control" name="cnae" value="{{ isset($servico) ? $servico->cnae : old('cnae') }}">
        </div>
        <div class="form-group col-md-3">
          <label>Alíquota ISS (%)</label>
          <input type="text" class="form-control" name="aliquota_iss" value="{{ isset($servico) ? $servico->aliquota_iss : old('aliquota_iss') }}">
        </div>
        <div class="form-group col-md-4">
          <label>Exigibilidade ISS</label>
          <select class="form-control" name="exigibilidade_iss">
            <option value="">—</option>
            @foreach(($exigibilidades ?? []) as $k => $v)
              <option value="{{ $k }}" @if(isset($servico) && (string)$servico->exigibilidade_iss===(string)$k) selected @endif>{{ $v }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-4">
          <label>ISS retido</label>
          <select class="form-control" name="iss_retido">
            <option value="0" @if(isset($servico) && !$servico->iss_retido) selected @endif>Não</option>
            <option value="1" @if(isset($servico) && $servico->iss_retido) selected @endif>Sim</option>
          </select>
        </div>
        <div class="form-group col-md-12">
          <label>Discriminação</label>
          <textarea class="form-control" name="discriminacao" rows="2">{{ isset($servico) ? $servico->discriminacao : old('discriminacao') }}</textarea>
        </div>
      </div>
    </div>
    <div class="card-footer" style="background:#F8FAFC;border-top:1px solid #E4E8F0;">
      <button type="submit" class="btn btn-primary" style="font-weight:700;padding:10px 22px;">Salvar serviço</button>
      <a href="/servicos" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>
</div>
@endsection
