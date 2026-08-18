@extends('default.layout')
@section('content')
<style>
.pe-wrap{max-width:960px;margin:0 auto;padding:0 12px 48px}
.pe-head{margin-bottom:16px}
.pe-head h2{margin:0;font-size:22px;font-weight:800;color:#0f172a}
.pe-head p{margin:4px 0 0;color:#64748B;font-size:13px}
.pe-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;box-shadow:0 4px 18px rgba(15,23,42,.05);margin-bottom:16px;overflow:hidden}
.pe-card-h{padding:14px 18px;background:linear-gradient(135deg,#F8FAFC,#EEF2FF);border-bottom:1px solid #E4E8F0;font-weight:700;font-size:14px;display:flex;align-items:center;gap:8px}
.pe-card-b{padding:18px}
.pe-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.pe-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px}
@media(max-width:768px){.pe-grid,.pe-grid-3{grid-template-columns:1fr}}
.pe-label{font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;display:block}
.pe-input{border:1.5px solid #E2E8F0!important;border-radius:10px!important;min-height:42px;width:100%}
.pe-help{font-size:11px;color:#94A3B8;margin-top:4px}
.pe-check{display:flex;align-items:center;gap:8px;padding:10px 12px;border:1.5px solid #E2E8F0;border-radius:10px;background:#F8FAFC}
.pe-btn{display:inline-flex;align-items:center;gap:6px;padding:11px 18px;border-radius:10px;font-weight:700;border:none;cursor:pointer;text-decoration:none}
.pe-btn-primary{background:#4F46E5;color:#fff}
.pe-btn-secondary{background:#E2E8F0;color:#334155}
.pe-alert{padding:10px 14px;border-radius:10px;margin-bottom:12px;font-size:13px}
.pe-alert-err{background:#FEE2E2;color:#991B1B}
.invalid-feedback{display:block;color:#b91c1c;font-size:12px}
</style>
<div class="pe-wrap">
  <div class="pe-head">
    <h2>{{ isset($produto) ? 'Editar produto' : 'Novo produto' }} do Ecommerce</h2>
    <p>Cadastro vinculado ao produto do sistema · dimensões para frete (Correios / transportadoras)</p>
  </div>

  @if($errors->any())
  <div class="pe-alert pe-alert-err">
    <strong>Corrija os campos:</strong>
    <ul style="margin:6px 0 0;padding-left:18px">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
  @endif

  <form method="post" action="{{ isset($produto) ? '/produtoEcommerce/update' : '/produtoEcommerce/save' }}" enctype="multipart/form-data">
    @csrf
    @if(isset($produto))
      <input type="hidden" name="id" value="{{ $produto->id }}">
    @endif

    <div class="pe-card">
      <div class="pe-card-h"><i class="la la-box"></i> Dados principais</div>
      <div class="pe-card-b">
        <div class="pe-grid">
          @if(!isset($produto))
          <div>
            <label class="pe-label">Produto do sistema (ID ou nome novo)</label>
            <input type="text" name="produto" id="produto" class="form-control pe-input" value="{{ old('produto') }}" placeholder="Digite o nome para criar ou use o seletor">
            <input type="hidden" name="produto_id" id="produto_id" value="{{ old('produto_id', 'null') }}">
            <div class="pe-help">Se informar um nome novo, o produto será criado no cadastro principal.</div>
          </div>
          @else
          <div>
            <label class="pe-label">Produto</label>
            <input class="form-control pe-input" value="{{ optional($produto->produto)->nome }}" disabled>
            <input type="hidden" name="produto_id" value="{{ $produto->produto_id }}">
          </div>
          @endif
          <div>
            <label class="pe-label">Categoria ecommerce</label>
            <select name="categoria_id" class="form-control pe-input">
              <option value="">Sem categoria</option>
              @foreach($categorias as $c)
              <option value="{{ $c->id }}"
                @if(old('categoria_id', isset($produto) ? $produto->categoria_id : '') == $c->id) selected @endif>
                {{ $c->nome }}
              </option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="pe-label">Valor de venda (R$) *</label>
            <input type="text" name="valor" id="valor" class="form-control pe-input money @error('valor') is-invalid @enderror"
              value="{{ old('valor', isset($produto) ? number_format($produto->valor, 2, ',', '.') : '') }}" required>
            @error('valor')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div>
            <label class="pe-label">% desconto exibido na vitrine</label>
            <input type="number" step="0.01" min="0" max="100" name="percentual_desconto_view" class="form-control pe-input"
              value="{{ old('percentual_desconto_view', isset($produto) ? $produto->percentual_desconto_view : 0) }}">
          </div>
        </div>
        <div style="margin-top:14px" class="pe-grid-3">
          <label class="pe-check"><input type="checkbox" name="status" value="true" @if(old('status', isset($produto) ? $produto->status : true)) checked @endif> Ativo na loja</label>
          <label class="pe-check"><input type="checkbox" name="destaque" value="true" @if(old('destaque', isset($produto) ? $produto->destaque : false)) checked @endif> Destaque</label>
          <label class="pe-check"><input type="checkbox" name="controlar_estoque" value="true" @if(old('controlar_estoque', isset($produto) ? $produto->controlar_estoque : false)) checked @endif> Controlar estoque</label>
        </div>
      </div>
    </div>

    <div class="pe-card">
      <div class="pe-card-h"><i class="la la-truck"></i> Dimensões e frete (Correios / transportadoras)</div>
      <div class="pe-card-b">
        <p class="pe-help" style="margin-top:0">Mínimos típicos Correios (pacote): comprimento 16 cm · largura 11 cm · altura 2 cm. Peso em kg.</p>
        <div class="pe-grid-3">
          <div>
            <label class="pe-label">Largura (cm)</label>
            <input type="text" name="largura" id="largura" class="form-control pe-input"
              value="{{ old('largura', isset($produto) ? optional($produto->produto)->largura : '') }}">
          </div>
          <div>
            <label class="pe-label">Altura (cm)</label>
            <input type="text" name="altura" id="altura" class="form-control pe-input"
              value="{{ old('altura', isset($produto) ? optional($produto->produto)->altura : '') }}">
          </div>
          <div>
            <label class="pe-label">Comprimento (cm)</label>
            <input type="text" name="comprimento" id="comprimento" class="form-control pe-input"
              value="{{ old('comprimento', isset($produto) ? optional($produto->produto)->comprimento : '') }}">
          </div>
          <div>
            <label class="pe-label">Peso líquido (kg)</label>
            <input type="text" name="peso_liquido" id="peso_liquido" class="form-control pe-input"
              value="{{ old('peso_liquido', isset($produto) ? optional($produto->produto)->peso_liquido : '') }}">
          </div>
          <div>
            <label class="pe-label">Peso bruto (kg)</label>
            <input type="text" name="peso_bruto" id="peso_bruto" class="form-control pe-input"
              value="{{ old('peso_bruto', isset($produto) ? optional($produto->produto)->peso_bruto : '') }}">
          </div>
          <div>
            <label class="pe-label">CEP origem (opcional)</label>
            <input type="text" name="cep" id="cep" class="form-control pe-input" maxlength="9" placeholder="00000-000"
              value="{{ old('cep', isset($produto) ? $produto->cep : '') }}">
            <div class="pe-help">Se vazio, usa o CEP da loja em /configEcommerce</div>
          </div>
          <div>
            <label class="pe-label">Tempo de preparo (dias)</label>
            <input type="number" min="0" name="tempo_preparo_dias" class="form-control pe-input"
              value="{{ old('tempo_preparo_dias', isset($produto) ? ($produto->tempo_preparo_dias ?? 0) : 0) }}">
          </div>
          <div style="display:flex;align-items:end">
            <label class="pe-check" style="width:100%">
              <input type="checkbox" name="frete_gratis_item" value="true"
                @if(old('frete_gratis_item', isset($produto) ? ($produto->frete_gratis_item ?? false) : false)) checked @endif>
              Frete grátis neste item
            </label>
          </div>
        </div>
      </div>
    </div>

    <div class="pe-card">
      <div class="pe-card-h"><i class="la la-align-left"></i> Descrição *</div>
      <div class="pe-card-b">
        <textarea name="descricao" id="descricao" class="form-control pe-input" rows="8" required>{{ old('descricao', isset($produto) ? $produto->descricao : '') }}</textarea>
        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    @if(!isset($produto))
    <div class="pe-card">
      <div class="pe-card-h"><i class="la la-image"></i> Imagem inicial</div>
      <div class="pe-card-b">
        <input type="file" name="file" accept=".png,.jpg,.jpeg,.webp" class="form-control pe-input">
        <div class="pe-help">Você pode adicionar mais imagens depois em Galeria.</div>
      </div>
    </div>
    @endif

    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a href="/produtoEcommerce" class="pe-btn pe-btn-secondary">Cancelar</a>
      <button type="submit" class="pe-btn pe-btn-primary">{{ isset($produto) ? 'Salvar alterações' : 'Cadastrar produto' }}</button>
    </div>
  </form>
</div>
@endsection
