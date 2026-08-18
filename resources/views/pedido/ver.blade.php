@extends('default.layout')
@section('content')

<style>
	.comanda-wrap { max-width: 100%; }
	.comanda-header {
		display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
		gap: 12px; margin-bottom: 16px;
	}
	.comanda-header .title {
		font-size: 18px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: #181C32; margin: 0;
	}
	.comanda-header .meta { font-size: 13px; color: #7E8299; }
	.comanda-badge {
		display: inline-flex; align-items: center; padding: 6px 12px; border-radius: 8px;
		font-weight: 700; font-size: 12px; text-transform: uppercase;
	}
	.comanda-badge.mesa { background: #E1F0FF; color: #3699FF; }
	.comanda-badge.avulsa { background: #FFF4DE; color: #FFA800; }
	.comanda-badge.prod { background: #E8FFF3; color: #1BC5BD; }
	.comanda-badge.wait { background: #FFF4DE; color: #FFA800; }
	.section-card {
		border: 1px solid #E4E6EF; border-radius: 12px; background: #fff;
		padding: 18px 20px; margin-bottom: 16px; box-shadow: 0 4px 14px rgba(24,28,50,.05);
	}
	.section-card .section-title {
		font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;
		color: #181C32; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 2px solid #3699FF;
	}
	.comanda-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
	.comanda-resumo {
		text-align: center; padding: 18px 12px;
		background: #F8FAFC; border: 1px solid #E4E6EF; border-radius: 12px;
	}
	.comanda-resumo h3, .comanda-resumo h4 {
		margin: 6px 0; font-weight: 700;
	}
	.comanda-resumo .total-prod { color: #3699FF; font-size: 20px; }
	.comanda-resumo .finalizados { color: #1BC5BD; }
	.comanda-resumo .pendentes { color: #FFA800; }
	.table-comanda thead th {
		background: #F3F6F9; font-size: 11px; text-transform: uppercase;
		letter-spacing: .3px; font-weight: 700; border-top: none !important;
	}
	.table-comanda td { vertical-align: middle !important; font-size: 13px; }
	.table-comanda tr.item-ok { background: #E8FFF3; }
	#tamanhos-pizza, #sabores-pizza { display: none; }

	.comanda-launch {
		background: linear-gradient(180deg, #F8FAFF 0%, #FFFFFF 40%);
		border: 1.5px solid #DCE3F0;
		border-radius: 14px;
		padding: 18px 18px 12px;
		margin-bottom: 16px;
		box-shadow: 0 6px 18px rgba(54,153,255,.08);
	}
	.comanda-launch .launch-title {
		font-size: 13px; font-weight: 800; text-transform: uppercase;
		letter-spacing: .4px; color: #181C32; margin-bottom: 12px;
		display: flex; align-items: center; gap: 8px;
	}
	.comanda-launch .launch-title .hint {
		font-size: 11px; font-weight: 600; color: #7E8299; text-transform: none; letter-spacing: 0;
	}
	.comanda-launch label {
		font-size: 11px; font-weight: 700; text-transform: uppercase;
		letter-spacing: .3px; color: #5E6278; margin-bottom: 4px;
	}
	.comanda-launch .form-control,
	.comanda-launch .custom-select,
	.comanda-launch .select2-container .select2-selection--single {
		min-height: 44px !important;
		border-radius: 10px !important;
		border: 1.5px solid #E4E8F0 !important;
		font-weight: 600;
	}
	.comanda-launch .select2-container { width: 100% !important; }
	.btn-add-item {
		min-height: 48px; border-radius: 12px !important; font-weight: 800 !important;
		font-size: 15px; letter-spacing: .3px;
		box-shadow: 0 6px 16px rgba(27,197,189,.25);
	}
	.qty-wrap {
		display: flex; align-items: stretch; gap: 0;
	}
	.qty-wrap .btn-qty {
		width: 42px; border: 1.5px solid #E4E8F0; background: #F3F6F9;
		font-weight: 800; font-size: 18px; color: #3699FF; cursor: pointer;
	}
	.qty-wrap .btn-qty.minus { border-radius: 10px 0 0 10px; border-right: 0; }
	.qty-wrap .btn-qty.plus { border-radius: 0 10px 10px 0; border-left: 0; }
	.qty-wrap input {
		border-radius: 0 !important; text-align: center; font-weight: 800;
		border-left: 0 !important; border-right: 0 !important;
	}
	.adic-chips {
		display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; max-height: 110px; overflow: auto;
	}
	.adic-chip {
		border: 1.5px solid #E4E8F0; background: #fff; border-radius: 20px;
		padding: 6px 12px; font-size: 12px; font-weight: 700; color: #3F4254;
		cursor: pointer; transition: .15s;
	}
	.adic-chip:hover { border-color: #3699FF; color: #3699FF; background: #F1F8FF; }
	.adic-chip .v { color: #1BC5BD; margin-left: 4px; }
	.selected-adics {
		display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; min-height: 8px;
	}
	.selected-adic {
		background: #E1F0FF; color: #3699FF; border-radius: 16px;
		padding: 5px 10px; font-size: 12px; font-weight: 700;
		display: inline-flex; align-items: center; gap: 6px;
	}
	.selected-adic button {
		border: 0; background: transparent; color: #F64E60; font-weight: 900; cursor: pointer; line-height: 1;
	}
	.launch-row-actions {
		display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;
	}
	.launch-row-actions .grow { flex: 1 1 180px; }
	.section-card.itens-card { padding-top: 14px; }
	@media (max-width: 767px) {
		.btn-add-item { width: 100%; }
	}

</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container comanda-wrap">

	<div class="comanda-header">
		<div>
			<h3 class="title">Comanda <strong class="text-danger">{{ $pedido->comanda }}</strong></h3>
			<div class="meta">
				@if($pedido->mesa_id != NULL)
					<span class="comanda-badge mesa"><i class="la la-table"></i> Mesa {{ $pedido->mesa->nome }}</span>
				@else
					<span class="comanda-badge avulsa"><i class="la la-user"></i> Avulsa</span>
				@endif
				@if($pedido->imprimir)
					<span class="comanda-badge prod ml-2"><i class="la la-check"></i> Em produção</span>
				@else
					<span class="comanda-badge wait ml-2"><i class="la la-clock"></i> Aguardando envio</span>
				@endif
			</div>
			@if($pedido->observacao != '')
			<div class="meta mt-2">Obs: <strong class="text-info">{{ $pedido->observacao }}</strong></div>
			@endif
		</div>
		<div>
			<a href="/pedidos" class="btn btn-light-primary"><i class="la la-arrow-left"></i> Voltar</a>
		</div>
	</div>

	<input type="hidden" id="DIVISAO_VALOR_PIZZA" value="{{ getenv('DIVISAO_VALOR_PIZZA') }}">
	<input type="hidden" id="produtos" value="{{ json_encode($produtos) }}">
	<input type="hidden" id="adicionais" value="{{ json_encode($adicionais) }}">
	<input type="hidden" id="pizzas" value="{{ json_encode($pizzas) }}">

	{{-- LANÇAMENTO --}}
	
	{{-- LANÇAMENTO RÁPIDO --}}
	<div class="section-card comanda-launch">
		<div class="launch-title">
			<i class="la la-bolt text-warning"></i> Lançamento rápido
			<span class="hint">Busque o produto, ajuste qtd e adicione. Adicionais com 1 clique.</span>
		</div>

		<form method="post" action="/pedidos/saveItem" id="form-lancar-item">
			<input type="hidden" name="_token" value="{{ csrf_token() }}">
			<input type="hidden" id="pedido_id" name="id" value="{{ $pedido->id }}">
			<input type="hidden" name="tamanho_pizza_id" id="tamanho_pizza_id">
			<input type="hidden" name="sabores_escolhidos" id="sabores_escolhidos">
			<input type="hidden" name="adicioanis_escolhidos" id="adicioanis_escolhidos">

			<div class="row align-items-end">
				<div class="form-group col-lg-6 col-md-6 col-12">
					<label>Produto</label>
					<select class="form-control select2" style="width:100%" id="kt_select2_1" name="produto">
						<option value="null">Digite para buscar o produto...</option>
						@foreach($produtos as $p)
						<option value="{{ $p->id }}">{{ $p->id }} - {{ $p->nome }}</option>
						@endforeach
					</select>
				</div>

				<div class="form-group col-lg-3 col-md-3 col-6">
					<div id="tamanhos-pizza">
						<label>Tamanho pizza</label>
						<select class="custom-select form-control" id="seleciona_tamanho" name="seleciona_tamanho">
							@foreach($tamanhos as $t)
							<option value="{{ $t->id }}">{{ $t->nome }}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="form-group col-lg-2 col-md-3 col-6">
					<div id="sabores-pizza">
						<label>Sabores</label>
						<select class="custom-select form-control" id="sabores" name="sabores">
							<option></option>
						</select>
					</div>
				</div>

				<div class="form-group col-lg-1 col-3" style="display:none;" id="btn-add-sabor">
					<label>&nbsp;</label>
					<a class="btn btn-light-info btn-block" title="Add sabor"><i class="la la-plus"></i></a>
				</div>
			</div>

			<div id="sabores-html" style="display:none;"><div class="row"></div></div>

			<div class="row">
				<div class="form-group col-lg-6 col-md-6 col-12">
					<label>Adicionais (clique para incluir)</label>
					<select class="form-control select2" style="width:100%;display:none;" id="kt_select2_2">
						@foreach($adicionais as $a)
						<option value="{{ $a->id }}">{{ $a->id }} - {{ $a->nome }} - R${{ $a->valor }}</option>
						@endforeach
					</select>
					<div class="adic-chips" id="adic-chips">
						@foreach($adicionais as $a)
						<button type="button" class="adic-chip" data-id="{{ $a->id }}" data-nome="{{ $a->nome }}" data-valor="{{ $a->valor }}">
							{{ $a->nome }}<span class="v">R${{ number_format((float)$a->valor, 2, ',', '.') }}</span>
						</button>
						@endforeach
					</div>
					<div class="selected-adics" id="selected-adics-visual"></div>
					<div style="display:none;" id="btn-add-adicional">
						<a class="btn btn-light-info" title="Add adicional"><i class="la la-plus"></i></a>
					</div>
				</div>

				<div class="form-group col-lg-6 col-md-6 col-12">
					<label>Observação do item</label>
					<input type="text" name="observacao" class="form-control" id="observacao" placeholder="Ex: sem cebola, bem passado..."/>
				</div>
			</div>

			<div id="adicioanais-html" style="display:none;"><div class="row"></div></div>

			<div class="launch-row-actions">
				<div class="form-group" style="min-width:150px;">
					<label>Quantidade</label>
					<div class="qty-wrap">
						<button type="button" class="btn-qty minus" id="qty-minus" tabindex="-1">−</button>
						<input type="text" value="1.000" name="quantidade" class="form-control @if($errors->has('quantidade')) is-invalid @endif" id="quantidade"/>
						<button type="button" class="btn-qty plus" id="qty-plus" tabindex="-1">+</button>
					</div>
					@if($errors->has('quantidade'))
					<div class="invalid-feedback d-block">{{ $errors->first('quantidade') }}</div>
					@endif
				</div>

				<div class="form-group" style="min-width:120px;">
					<label>Valor unit.</label>
					<input type="text" value="0" name="valor" class="form-control @if($errors->has('valor')) is-invalid @endif" id="valor"/>
					@if($errors->has('valor'))
					<div class="invalid-feedback">{{ $errors->first('valor') }}</div>
					@endif
				</div>

				<div class="form-group grow">
					<label>&nbsp;</label>
					<button type="submit" class="btn btn-success btn-block btn-add-item" id="btn-adicionar-item">
						<i class="la la-plus-circle"></i> Adicionar à comanda
					</button>
				</div>
			</div>
		</form>
	</div>


	{{-- ITENS --}}
	<div class="section-card">
		<div class="section-title">Itens da comanda</div>

		@if(sizeof($pedido->itens) > 0)
		<?php
			$itensNovos = 0;
			foreach($pedido->itens as $__it){
				if(empty($__it->lote_token) && !$__it->status) $itensNovos++;
			}
		?>
		<div class="comanda-actions">
			@if(!empty($modoImpressao))
			<a href="javascript:void(0)" onclick="imprimirItensSelecionados()" class="btn btn-danger" id="btn-imprimir-itens">
				<i class="la la-print"></i> Imprimir itens
			</a>
			@endif

			@if($itensNovos > 0)
			<a href="/pedidos/enviarProducao?id={{ $pedido->id }}" class="btn btn-warning btn-lg"
				style="font-weight:700;"
				onclick="return confirm('Enviar pedidos para produção?');">
				<i class="la la-send"></i>
				Enviar para produção
				@if($itensNovos > 0)
					<span class="badge badge-light ml-1">{{ $itensNovos }}</span>
				@endif
			</a>
			@else
			<span class="btn btn-light disabled" title="Nao ha itens novos para enviar">
				<i class="la la-send"></i> Enviar para produção
			</span>
			@endif

			<a href="/pedidos" class="btn btn-light-primary">
				<i class="la la-list"></i> Voltar aos pedidos
			</a>
		</div>

		<div class="table-responsive">
			<table class="table table-hover table-comanda mb-0">
				<thead>
					<tr>
						<th style="width:40px;">
							<input type="checkbox" id="check-all" title="Selecionar todos">
						</th>
						<th style="width:50px;">#</th>
						<th>Produto</th>
						<th>Tam.</th>
						<th>Sabores</th>
						<th>Adicionais</th>
						<th>Status</th>
						<th>Valor</th>
						<th>Qtd</th>
						<th>Subtotal</th>
						<th>Obs</th>
						<th>Usso</th>
						<th style="width:120px;">Ações</th>
					</tr>
				</thead>
				<tbody id="body">
					<?php $finalizado = 0; $pendente = 0; $novos = 0; ?>
					@foreach($pedido->itens as $i)
					<?php
						$temp = $i;
						$somaAdicionais = 0;
						foreach($i->itensAdicionais as $a){
							$somaAdicionais += $a->adicional->valor * $i->quantidade;
						}
						$valorVenda = $i->valor;
						$saboresTxt = '';
						foreach($i->sabores as $key => $s){
							$saboresTxt .= ($s->produto->produto->nome ?? '') . ($key < count($i->sabores)-1 ? ' | ' : '');
						}
						$adicTxt = '';
						foreach($i->itensAdicionais as $key => $a){
							$adicTxt .= ($a->adicional->nome ?? '') . ($key < count($i->itensAdicionais)-1 ? ' | ' : '');
						}
						$nomeProd = $i->produto->nome ?? '-';
						if(count($i->sabores) > 0) $nomeProd = 'Pizza';
					?>
					<tr class="datatable-row @if($i->status) item-ok @endif" @if($i->status) style="background:#E8FFF3;" @endif>
						<td class="td-check">
							<input type="checkbox" class="check item-check" data-item-id="{{ $i->id }}" @if($i->impresso == 0) checked @endif id="item_{{ $i->id }}"/>
						</td>
						<td class="item-id" id="item_id_{{ $i->id }}">{{ $i->id }}</td>
						<td><strong>{{ $nomeProd }}</strong></td>
						<td>
							@if($i->tamanho) {{ $i->tamanho->nome() }} @else -- @endif
						</td>
						<td>{{ $saboresTxt ?: '--' }}</td>
						<td>{{ $adicTxt ?: '--' }}</td>
						<td>
							@if($i->status)
							<span class="label label-light-success label-inline">OK</span>
							@elseif(!empty($i->lote_token))
							<span class="label label-light-warning label-inline">PENDENTE</span>
							@else
							<span class="label label-light-info label-inline">NOVO</span>
							@endif
						</td>
						<td>{{ number_format($valorVenda, 2, ',', '.') }}</td>
						<td>{{ $temp->quantidade }}</td>
						<td>{{ number_format((($valorVenda * $i->quantidade) + $somaAdicionais), 2, ',', '.') }}</td>
						<td>
							<a href="#!" onclick='swal("", "{{ $i->observacao }}", "info")' class="btn btn-sm btn-light-info @if(!$i->observacao) disabled @endif">Ver</a>
						</td>
						<td>
							@if($i->usuario_id != null) {{ $i->usuario->nome }} @else -- @endif
						</td>
						<td>
							<a onclick='swal("Atenção!", "Deseja excluir este registro?", "warning").then((sim) => {if(sim){ location.href="/pedidos/deleteItem/{{ $i->id }}" }else{return false} })' href="#!" class="btn btn-sm btn-danger">
								<i class="la la-trash"></i>
							</a>
							@if(!$i->status)
							<a href="/pedidos/alterarStatus/{{ $i->id }}" class="btn btn-sm btn-success" title="Concluir">
								<i class="la la-check"></i>
							</a>
							@endif
						</td>
					</tr>
					<?php
						if($i->status) $finalizado++;
						elseif(!empty($i->lote_token)) $pendente++;
						else $novos++;
					?>
					@endforeach
				</tbody>
			</table>
		</div>
		@else
		<div class="text-center text-muted py-4">Nenhum item lançado nesta comanda.</div>
		@endif
	</div>

	{{-- RESUMO --}}
	@if(sizeof($pedido->itens) > 0)
	<div class="section-card">
		<div class="comanda-resumo">
			<h4 class="text-muted mb-2" style="text-transform:uppercase;letter-spacing:.4px;font-size:12px;">Resumo do pedido</h4>
			<h3 class="total-prod">TOTAL PRODUTOS: R$ {{ number_format($pedido->somaItems(), 2, ',', '.') }}</h3>
			<h4 class="finalizados">ITENS FINALIZADOS: {{ $finalizado }}</h4>
			<h4 class="pendentes">ITENS PENDENTES: {{ $pendente }}</h4>
			<h4 style="color:#3699FF;">ITENS NOVOS: {{ $novos }}</h4>
		</div>
	</div>
	@endif

</div>
</div>




<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js?v=comanda2"></script>
<script>
window.COMANDA_IMPRESSORA = @json($impressora_nome ?? '');
window.COMANDA_PAPEL_MM = @json((int)($impressora_modelo ?? 80));
console.log('[comanda] impressora=', window.COMANDA_IMPRESSORA, 'papel=', window.COMANDA_PAPEL_MM, 'QzPdv=', typeof QzPdv);

function comandaBaseUrl(){
  var base = '';
  if(typeof path !== 'undefined' && path){
    base = String(path);
    if(base.indexOf('http') !== 0){
      base = window.location.origin + (base.charAt(0) === '/' ? base : '/' + base);
    }
  } else {
    base = window.location.origin + '/';
  }
  if(base.slice(-1) !== '/') base += '/';
  return base;
}

function coletarIdsItensSelecionados(){
  var ids = [];
  var rows = document.querySelectorAll('#body tr');
  for(var r=0;r<rows.length;r++){
    var tr = rows[r];
    var cb = tr.querySelector('input.check, input.item-check, input[type="checkbox"]');
    if(!cb || !cb.checked) continue;
    var id = cb.getAttribute('data-item-id') || '';
    if(!id){
      var td = tr.querySelector('.item-id');
      if(td) id = (td.textContent || '').trim();
    }
    if(!id){
      var tds = tr.querySelectorAll('td');
      if(tds.length > 1) id = (tds[1].textContent || '').trim();
    }
    id = String(id || '').trim();
    if(id && /^\d+$/.test(id)) ids.push(id);
  }
  return ids;
}

function imprimirItensSelecionados(){
  var idsArr = coletarIdsItensSelecionados();
  if(!idsArr.length){
    alert('Selecione ao menos um item');
    return;
  }
  var ids = idsArr.join(',');
  var pdfUrl = comandaBaseUrl() + 'pedidos/imprimirItens?ids=' + encodeURIComponent(ids);
  var nome = window.COMANDA_IMPRESSORA || '';
  var papel = parseInt(window.COMANDA_PAPEL_MM, 10) || 80;
  var btn = document.getElementById('btn-imprimir-itens');
  var oldHtml = btn ? btn.innerHTML : '';

  function restaurar(){
    if(btn){
      btn.classList.remove('disabled');
      btn.style.pointerEvents = '';
      btn.innerHTML = oldHtml || '<i class="la la-print"></i> Imprimir itens';
    }
  }
  if(btn){
    btn.classList.add('disabled');
    btn.style.pointerEvents = 'none';
    btn.innerHTML = '<i class="la la-spinner"></i> Imprimindo...';
  }

  console.log('[comanda] imprimir itens', {ids: ids, pdfUrl: pdfUrl, impressora: nome});

  function fallback(){
    window.open(pdfUrl, '_blank');
    setTimeout(function(){ location.reload(); }, 900);
  }

  if(!nome || typeof QzPdv === 'undefined'){
    console.warn('[comanda] fallback PDF', {nome: nome, QzPdv: typeof QzPdv});
    fallback();
    return;
  }

  QzPdv.printPdfUrl(nome, pdfUrl, papel)
    .then(function(){ restaurar(); setTimeout(function(){ location.reload(); }, 500); })
    .catch(function(err){
      console.error(err);
      restaurar();
      alert('Falha QZ: ' + (err && err.message ? err.message : err));
      fallback();
    });
}

function imprimirItens(){ imprimirItensSelecionados(); }

(function(){
  function bindCheckAll(){
    var all = document.getElementById('check-all');
    if(!all || all._boundComanda) return;
    all._boundComanda = true;
    all.addEventListener('change', function(){
      var on = !!all.checked;
      var list = document.querySelectorAll('#body input.check, #body input.item-check, #body input[type="checkbox"]');
      for(var i=0;i<list.length;i++) list[i].checked = on;
    });
  }
  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bindCheckAll);
  else bindCheckAll();
  setTimeout(bindCheckAll, 400);
})();
</script>

<script>
(function(){
  function parseQty(v){
    v = String(v||'1').replace(',', '.');
    var n = parseFloat(v);
    return isNaN(n) || n <= 0 ? 1 : n;
  }
  function fmtQty(n){
    return (Math.round(n * 1000) / 1000).toFixed(3);
  }
  function bindQty(){
    var inp = document.getElementById('quantidade');
    var minus = document.getElementById('qty-minus');
    var plus = document.getElementById('qty-plus');
    if(!inp || !minus || !plus || minus._bound) return;
    minus._bound = true;
    minus.addEventListener('click', function(){
      var n = parseQty(inp.value);
      n = Math.max(0.001, n - 1);
      inp.value = fmtQty(n);
    });
    plus.addEventListener('click', function(){
      var n = parseQty(inp.value);
      inp.value = fmtQty(n + 1);
    });
  }

  function syncVisualAdics(){
    var box = document.getElementById('selected-adics-visual');
    var hidden = document.getElementById('adicioanais-html');
    if(!box) return;
    box.innerHTML = '';
    // tenta ler do hidden HTML gerado pelo pedido.js
    if(hidden){
      var tags = hidden.querySelectorAll('[data-id], .adicional-item, span, div');
      // fallback: use ADICIONAISESCOLHIDOS if global
    }
    if(typeof ADICIONAISESCOLHIDOS !== 'undefined' && ADICIONAISESCOLHIDOS && ADICIONAISESCOLHIDOS.length){
      ADICIONAISESCOLHIDOS.forEach(function(id){
        var nome = id, valor = '';
        try {
          if(typeof ADICIONAIS !== 'undefined'){
            ADICIONAIS.forEach(function(a){
              if(String(a.id) === String(id)){ nome = a.nome; valor = a.valor; }
            });
          }
        } catch(e){}
        var el = document.createElement('span');
        el.className = 'selected-adic';
        el.innerHTML = nome + (valor !== '' && valor !== undefined ? ' <small>R$' + valor + '</small>' : '') +
          ' <button type="button" data-rm="'+id+'" title="Remover">&times;</button>';
        box.appendChild(el);
      });
      box.querySelectorAll('button[data-rm]').forEach(function(btn){
        btn.addEventListener('click', function(){
          var rid = String(btn.getAttribute('data-rm'));
          if(typeof ADICIONAISESCOLHIDOS !== 'undefined'){
            ADICIONAISESCOLHIDOS = ADICIONAISESCOLHIDOS.filter(function(x){ return String(x) !== rid; });
            if(typeof montaAdicionais === 'function') try{ montaAdicionais(); }catch(e){}
            // atualiza hidden
            var h = document.getElementById('adicioanis_escolhidos');
            if(h) h.value = ADICIONAISESCOLHIDOS.join(',');
          }
          syncVisualAdics();
        });
      });
    }
  }

  function bindAdicChips(){
    var chips = document.getElementById('adic-chips');
    if(!chips || chips._bound) return;
    chips._bound = true;
    chips.addEventListener('click', function(ev){
      var btn = ev.target.closest('.adic-chip');
      if(!btn) return;
      var id = btn.getAttribute('data-id');
      if(!id) return;
      var sel = document.getElementById('kt_select2_2');
      if(sel){
        sel.value = id;
        if(window.jQuery){
          try { window.jQuery(sel).val(id).trigger('change'); } catch(e){}
        }
      }
      // dispara o mesmo fluxo do botao +
      var addBtn = document.querySelector('#btn-add-adicional a');
      if(addBtn) addBtn.click();
      setTimeout(syncVisualAdics, 50);
      setTimeout(syncVisualAdics, 200);
    });
  }

  function focusProduto(){
    try {
      if(window.jQuery && jQuery('#kt_select2_1').length){
        setTimeout(function(){
          jQuery('#kt_select2_1').select2('open');
        }, 350);
      }
    } catch(e){}
  }

  function boot(){
    bindQty();
    bindAdicChips();
    focusProduto();
    setTimeout(syncVisualAdics, 500);
  }
  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
  setTimeout(boot, 600);
})();
</script>

@endsection
