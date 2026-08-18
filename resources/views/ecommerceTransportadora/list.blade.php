@extends('default.layout')
@section('content')
<style>
.pe-wrap{max-width:900px;margin:0 auto;padding:0 12px 40px}
.pe-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:18px;margin-bottom:16px;box-shadow:0 4px 18px rgba(15,23,42,.05)}
.pe-btn{display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;font-weight:700;border:none;cursor:pointer;text-decoration:none;background:#4F46E5;color:#fff}
.pe-input{border:1.5px solid #E2E8F0;border-radius:10px;min-height:40px;width:100%;padding:8px 10px}
.pe-table{width:100%;border-collapse:collapse}
.pe-table th,.pe-table td{padding:10px;border-bottom:1px solid #F1F5F9;text-align:left;font-size:13px}
</style>
<div class="pe-wrap">
  <h2 style="font-weight:800;margin-bottom:6px">Transportadoras alternativas</h2>
  <p style="color:#64748B;font-size:13px;margin-bottom:16px">Opções extras de frete fixo (ex.: Jadlog, transportadora local). Aparecem junto ao frete da loja no checkout quando ativas.</p>

  @if(session('mensagem_sucesso'))<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>@endif

  <div class="pe-card">
    <form method="post" action="/ecommerceTransportadora/save" style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end">
      @csrf
      <div>
        <label style="font-size:12px;font-weight:600">Nome</label>
        <input class="pe-input" name="nome" required placeholder="Ex: Jadlog · Motoboy">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600">Valor (R$)</label>
        <input class="pe-input money" name="valor" required value="0,00">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600">Prazo (dias)</label>
        <input class="pe-input" type="number" min="1" name="prazo_dias" value="5" required>
      </div>
      <button class="pe-btn" type="submit">Adicionar</button>
      <label style="grid-column:1/-1;font-size:13px"><input type="checkbox" name="ativo" value="1" checked> Ativa</label>
    </form>
  </div>

  <div class="pe-card">
    <table class="pe-table">
      <thead><tr><th>Nome</th><th>Valor</th><th>Prazo</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse($itens as $t)
        <tr>
          <td>{{ $t->nome }}</td>
          <td>R$ {{ number_format($t->valor, 2, ',', '.') }}</td>
          <td>{{ $t->prazo_dias }} dias</td>
          <td>{{ $t->ativo ? 'Ativa' : 'Inativa' }}</td>
          <td><a href="/ecommerceTransportadora/delete/{{ $t->id }}" onclick="return confirm('Remover?')">Remover</a></td>
        </tr>
      @empty
        <tr><td colspan="5" style="color:#64748B">Nenhuma transportadora cadastrada.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <a href="/configEcommerce" style="font-size:13px">← Voltar para config ecommerce</a>
</div>
@endsection
