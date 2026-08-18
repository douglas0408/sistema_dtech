@extends($default['template'] . '.default')
@section('content')
@php
    $p = $produto ?? null;
    $nome = ($p && $p->produto) ? $p->produto->nome : 'Produto';
    $imgs = ($p && isset($p->galeria)) ? $p->galeria : collect();
    $img0 = (count($imgs) > 0) ? '/ecommerce/produtos/'.$imgs[0]->img : null;
    $cfg = $default['config'] ?? null;
    $variacoes = $variacoes ?? collect();
    $produtoIdPadrao = (isset($variacoes) && count($variacoes) > 0) ? $variacoes[0]->id : ($p->id ?? 0);
@endphp
<section class="ec-page">
    <div class="ec-wrap">
        @if(session('mensagem_erro'))
            <div class="ec-alert ec-alert-error">{{ session('mensagem_erro') }}</div>
        @endif
        @if(session('mensagem_sucesso'))
            <div class="ec-alert ec-alert-ok">{{ session('mensagem_sucesso') }}</div>
        @endif

        @if(!$p)
            <div class="ec-panel ec-empty"><p>Produto não encontrado.</p></div>
        @else
            <div class="ec-product">
                <div class="ec-product-gallery">
                    <div class="ec-product-main" @if($img0) style="background-image:url('{{ $img0 }}')" @endif></div>
                </div>
                <div class="ec-product-info">
                    <h1>{{ $nome }}</h1>
                    <div class="ec-price" id="ec-preco" style="font-size:28px;margin:12px 0 18px">R$ {{ number_format($p->valor ?? 0, 2, ',', '.') }}</div>
                    @if(!empty($p->descricao))
                        <div class="ec-product-desc">{!! nl2br(e($p->descricao)) !!}</div>
                    @endif

                    <form method="post" action="{{ $rota }}/addProduto" class="ec-form" style="margin-top:20px" id="formAdd">
                        @csrf
                        <input type="hidden" name="empresa_id" value="{{ $cfg->empresa_id ?? '' }}">
                        <input type="hidden" name="produto_id" id="produto_id" value="{{ $produtoIdPadrao }}">

                        @if(isset($variacoes) && count($variacoes) > 0)
                        <label class="ec-label">Variação</label>
                        <select class="ec-input" id="variacao" style="margin-bottom:12px">
                            @foreach($variacoes as $v)
                            <option value="{{ $v->id }}" data-valor="{{ $v->valor ?? 0 }}">
                                {{ optional($v->produto)->nome ?? ('Variação #'.$v->id) }} — R$ {{ number_format($v->valor ?? 0, 2, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                        @endif

                        <label class="ec-label">Quantidade</label>
                        <input class="ec-input" type="number" name="quantidade" value="1" min="1" step="1" style="max-width:120px" required>
                        <button type="submit" class="ec-btn" style="margin-top:12px;width:100%">Adicionar ao carrinho</button>
                    </form>
                    <a class="ec-more" style="display:inline-block;margin-top:14px" href="{{ $rota }}/{{ $p->id }}/curtirProduto"><i class="fa fa-heart"></i> Favoritar</a>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
@section('javascript')
<script>
(function(){
  var sel = document.getElementById('variacao');
  var pid = document.getElementById('produto_id');
  var preco = document.getElementById('ec-preco');
  if (!sel || !pid) return;
  function fmt(v){
    return (Number(v)||0).toLocaleString('pt-BR',{style:'currency',currency:'BRL'});
  }
  sel.addEventListener('change', function(){
    var opt = this.options[this.selectedIndex];
    pid.value = this.value;
    if (preco && opt) preco.textContent = fmt(opt.getAttribute('data-valor'));
  });
})();
</script>
@endsection
