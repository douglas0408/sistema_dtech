@extends('default.layout')
@section('content')
<style>
.ce-wrap{max-width:640px;margin:0 auto;padding:0 12px 40px}
.ce-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:18px;box-shadow:0 4px 18px rgba(15,23,42,.05)}
.ce-label{font-size:12px;font-weight:600;color:#475569;display:block;margin-bottom:6px}
.ce-input{border:1.5px solid #E2E8F0!important;border-radius:10px!important;min-height:42px;width:100%}
.ce-btn{display:inline-flex;align-items:center;gap:6px;padding:11px 18px;border-radius:10px;font-weight:700;border:none;cursor:pointer;text-decoration:none}
.ce-btn-primary{background:#4F46E5;color:#fff}
.ce-btn-secondary{background:#E2E8F0;color:#334155}
</style>
<div class="ce-wrap">
  <h2 style="font-weight:800;margin-bottom:14px">{{ isset($categoria) ? 'Editar' : 'Nova' }} categoria</h2>
  @if($errors->any())
  <div class="alert alert-danger"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  <form method="post" action="{{ isset($categoria) ? '/categoriaEcommerce/update' : '/categoriaEcommerce/save' }}" enctype="multipart/form-data" class="ce-card">
    @csrf
    @if(isset($categoria))
      <input type="hidden" name="id" value="{{ $categoria->id }}">
    @endif
    <div style="margin-bottom:14px">
      <label class="ce-label">Nome *</label>
      <input class="form-control ce-input" name="nome" required maxlength="50" value="{{ old('nome', isset($categoria) ? $categoria->nome : '') }}">
    </div>
    <div style="margin-bottom:14px">
      <label class="ce-label">Imagem {{ isset($categoria) ? '(opcional)' : '' }}</label>
      <input type="file" name="file" class="form-control ce-input" accept=".jpg,.jpeg,.png,.webp">
      @if(isset($categoria) && $categoria->img)
        <div style="margin-top:10px"><img src="/ecommerce/categorias/{{ $categoria->img }}" style="max-height:100px;border-radius:8px"></div>
      @endif
    </div>
    <div style="display:flex;gap:10px">
      <a href="/categoriaEcommerce" class="ce-btn ce-btn-secondary">Cancelar</a>
      <button type="submit" class="ce-btn ce-btn-primary">Salvar</button>
    </div>
  </form>
</div>
@endsection
