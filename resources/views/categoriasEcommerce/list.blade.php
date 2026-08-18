@extends('default.layout')
@section('content')
<style>
.ce-wrap{max-width:1100px;margin:0 auto;padding:0 12px 40px}
.ce-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px}
.ce-head h2{margin:0;font-size:22px;font-weight:800;color:#0f172a}
.ce-btn{display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;font-weight:700;font-size:13px;border:none;cursor:pointer;text-decoration:none}
.ce-btn-primary{background:#4F46E5;color:#fff}
.ce-btn-warn{background:#F59E0B;color:#fff}
.ce-btn-danger{background:#EF4444;color:#fff}
.ce-btn-sm{padding:7px 10px;font-size:12px}
.ce-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px}
.ce-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;overflow:hidden;box-shadow:0 4px 18px rgba(15,23,42,.05)}
.ce-card-img{height:120px;background:#F1F5F9 center/cover no-repeat}
.ce-card-body{padding:12px 14px}
.ce-card-body strong{display:block;font-size:14px;margin-bottom:8px;color:#0f172a}
.ce-empty{padding:40px;text-align:center;color:#64748B;background:#fff;border-radius:14px;border:1px solid #E4E8F0}
</style>
<div class="ce-wrap">
  <div class="ce-head">
    <h2>Categorias do Ecommerce</h2>
    <a href="/categoriaEcommerce/new" class="ce-btn ce-btn-primary"><i class="la la-plus"></i> Nova categoria</a>
  </div>
  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif
  @if(session('mensagem_erro'))<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>@endif

  @if(empty($categorias) || count($categorias)==0)
    <div class="ce-empty">Nenhuma categoria cadastrada.</div>
  @else
  <div class="ce-grid">
    @foreach($categorias as $c)
    <div class="ce-card">
      <div class="ce-card-img" @if($c->img) style="background-image:url('/ecommerce/categorias/{{ $c->img }}')" @endif></div>
      <div class="ce-card-body">
        <strong>{{ $c->nome }}</strong>
        <div style="display:flex;gap:6px">
          <a class="ce-btn ce-btn-sm ce-btn-warn" href="/categoriaEcommerce/edit/{{ $c->id }}"><i class="la la-edit"></i> Editar</a>
          <a class="ce-btn ce-btn-sm ce-btn-danger" href="/categoriaEcommerce/delete/{{ $c->id }}" onclick="return confirm('Remover categoria? Produtos ficarão sem categoria.')"><i class="la la-trash"></i></a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  @endif
</div>
@endsection
