@extends('default.layout')
@section('content')
<style>
.pe-wrap{max-width:1200px;margin:0 auto;padding:0 12px 40px}
.pe-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
.pe-head h2{margin:0;font-size:22px;font-weight:800;color:#0f172a}
.pe-actions{display:flex;flex-wrap:wrap;gap:8px}
.pe-btn{display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;font-weight:700;font-size:13px;border:none;cursor:pointer;text-decoration:none}
.pe-btn-primary{background:#4F46E5;color:#fff}
.pe-btn-secondary{background:#E2E8F0;color:#334155}
.pe-btn-warn{background:#F59E0B;color:#fff}
.pe-btn-danger{background:#EF4444;color:#fff}
.pe-btn-sm{padding:7px 10px;font-size:12px}
.pe-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;box-shadow:0 4px 18px rgba(15,23,42,.05);overflow:hidden;margin-bottom:16px}
.pe-filters{padding:14px 16px;display:flex;flex-wrap:wrap;gap:10px;align-items:end;background:#F8FAFC;border-bottom:1px solid #E4E8F0}
.pe-filters label{font-size:11px;font-weight:700;color:#64748B;display:block;margin-bottom:4px}
.pe-filters .form-control{border-radius:10px;border:1.5px solid #E2E8F0;min-height:40px}
.pe-table{width:100%;border-collapse:collapse}
.pe-table th{text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:#64748B;padding:12px 14px;border-bottom:1px solid #E4E8F0;background:#FCFCFD}
.pe-table td{padding:12px 14px;border-bottom:1px solid #F1F5F9;font-size:13px;vertical-align:middle}
.pe-table tr:hover td{background:#F8FAFC}
.pe-badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:11px;font-weight:700}
.pe-badge-ok{background:#D1FAE5;color:#047857}
.pe-badge-off{background:#FEE2E2;color:#B91C1C}
.pe-badge-info{background:#E0E7FF;color:#3730A3}
.pe-empty{padding:40px 20px;text-align:center;color:#64748B}
.pe-price{font-weight:800;color:#0f172a}
@media(max-width:768px){
  .pe-table thead{display:none}
  .pe-table tr{display:block;border-bottom:1px solid #E4E8F0;padding:10px 0}
  .pe-table td{display:flex;justify-content:space-between;border:0;padding:6px 14px}
  .pe-table td:before{content:attr(data-label);font-weight:700;color:#64748B;font-size:11px;margin-right:10px}
}
</style>
<div class="pe-wrap">
  <div class="pe-head">
    <h2>Produtos do Ecommerce</h2>
    <div class="pe-actions">
      <a href="/produtoEcommerce/new" class="pe-btn pe-btn-primary"><i class="la la-plus"></i> Novo produto</a>
    </div>
  </div>

  @if(session('mensagem_sucesso'))
  <div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
  @endif
  @if(session('mensagem_erro'))
  <div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
  @endif

  <div class="pe-card">
    <form class="pe-filters" method="get" action="/produtoEcommerce/pesquisa">
      <div style="flex:1;min-width:180px">
        <label>Buscar</label>
        <input type="text" name="pesquisa" class="form-control" value="{{ $pesquisa ?? '' }}" placeholder="Nome do produto">
      </div>
      <div style="min-width:180px">
        <label>Categoria</label>
        <select name="categoria_id" class="form-control">
          <option value="">Todas</option>
          @foreach($categorias as $c)
          <option value="{{ $c->id }}" @if(($categoria_id ?? '') == $c->id) selected @endif>{{ $c->nome }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="pe-btn pe-btn-secondary"><i class="la la-search"></i> Filtrar</button>
    </form>

    @if(empty($produtos) || count($produtos)==0)
      <div class="pe-empty">Nenhum produto cadastrado no ecommerce.</div>
    @else
    <div style="overflow-x:auto">
      <table class="pe-table">
        <thead>
          <tr>
            <th>Produto</th>
            <th>Categoria</th>
            <th>Valor</th>
            <th>Status</th>
            <th>Estoque</th>
            <th>Destaque</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
        @foreach($produtos as $p)
          @php
            $nome = optional($p->produto)->nome ?? '—';
            $cat = optional($p->categoria)->nome ?? 'Sem categoria';
          @endphp
          <tr>
            <td data-label="Produto"><strong>{{ $nome }}</strong></td>
            <td data-label="Categoria">{{ $cat }}</td>
            <td data-label="Valor" class="pe-price">R$ {{ number_format($p->valor ?? 0, 2, ',', '.') }}</td>
            <td data-label="Status">
              @if($p->status)
                <span class="pe-badge pe-badge-ok">Ativo</span>
              @else
                <span class="pe-badge pe-badge-off">Inativo</span>
              @endif
            </td>
            <td data-label="Estoque">
              @if($p->controlar_estoque)
                <span class="pe-badge pe-badge-info">Controla</span>
              @else
                <span class="pe-badge">Livre</span>
              @endif
            </td>
            <td data-label="Destaque">{{ $p->destaque ? 'Sim' : 'Não' }}</td>
            <td data-label="Ações">
              <div style="display:flex;flex-wrap:wrap;gap:6px">
                <a class="pe-btn pe-btn-sm pe-btn-warn" href="/produtoEcommerce/edit/{{ $p->id }}"><i class="la la-edit"></i></a>
                <a class="pe-btn pe-btn-sm pe-btn-secondary" href="/produtoEcommerce/galeria/{{ $p->id }}"><i class="la la-image"></i></a>
                <a class="pe-btn pe-btn-sm pe-btn-danger" href="/produtoEcommerce/delete/{{ $p->id }}" onclick="return confirm('Remover este produto do ecommerce?')"><i class="la la-trash"></i></a>
              </div>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>
</div>
@endsection
