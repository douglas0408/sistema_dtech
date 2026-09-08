@extends('default.layout')
@section('content')

<style>
	.comanda-wrap { max-width: 100%; }
	.comanda-header {
		display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
		gap: 8px; margin-bottom: 10px;
	}
	.comanda-header .title {
		font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: .3px; color: #181C32; margin: 0;
	}
	.comanda-header .meta { font-size: 12px; color: #7E8299; }
	.comanda-badge {
		display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 8px;
		font-weight: 700; font-size: 11px; text-transform: uppercase;
	}
	.comanda-badge.mesa { background: #E1F0FF; color: #3699FF; }
	.comanda-badge.avulsa { background: #FFF4DE; color: #FFA800; }
	.comanda-badge.prod { background: #E8FFF3; color: #1BC5BD; }
	.comanda-badge.wait { background: #FFF4DE; color: #FFA800; }

	.comanda-grid {
		display: grid;
		grid-template-columns: minmax(320px, 38%) minmax(0, 1fr);
		gap: 12px;
		align-items: start;
	}
	@media (max-width: 991px) {
		.comanda-grid { grid-template-columns: 1fr; }
	}

	.section-card {
		border: 1px solid #E4E6EF; border-radius: 12px; background: #fff;
		padding: 12px 14px; margin-bottom: 0; box-shadow: 0 4px 14px rgba(24,28,50,.05);
	}
	.section-card .section-title {
		font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .4px;
		color: #181C32; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 2px solid #3699FF;
	}

	.comanda-launch {
		background: linear-gradient(180deg, #F8FAFF 0%, #FFFFFF 50%);
		border: 1.5px solid #DCE3F0;
	}
	.comanda-launch label {
		font-size: 11px; font-weight: 700; text-transform: uppercase;
		letter-spacing: .3px; color: #5E6278; margin-bottom: 3px;
	}
	.comanda-launch .form-control,
	.comanda-launch .custom-select,
	.comanda-launch .select2-container .select2-selection--single {
		min-height: 40px !important;
		border-radius: 10px !important;
		border: 1.5px solid #E4E8F0 !important;
		font-weight: 600;
	}
	.comanda-launch .select2-container { width: 100% !important; }
	.comanda-launch .form-group { margin-bottom: 8px; }

	.btn-add-item {
		min-height: 42px; border-radius: 10px !important; font-weight: 800 !important;
		font-size: 14px; letter-spacing: .2px;
		box-shadow: 0 6px 16px rgba(27,197,189,.22);
	}
	.qty-wrap { display: flex; align-items: stretch; }
	.qty-wrap .btn-qty {
		width: 38px; border: 1.5px solid #E4E8F0; background: #F3F6F9;
		font-weight: 800; font-size: 16px; color: #3699FF; cursor: pointer;
	}
	.qty-wrap .btn-qty.minus { border-radius: 10px 0 0 10px; border-right: 0; }
	.qty-wrap .btn-qty.plus { border-radius: 0 10px 10px 0; border-left: 0; }
	.qty-wrap input {
		border-radius: 0 !important; text-align: center; font-weight: 800;
		border-left: 0 !important; border-right: 0 !important;
	}

	.btn-toggle-adic {
		width: 100%; min-height: 38px; border-radius: 10px !important;
		font-weight: 800; font-size: 12px; text-transform: uppercase;
		border: 1.5px dashed #B5C4DE; background: #F8FAFF; color: #3699FF;
	}
	.btn-toggle-adic.open { border-style: solid; background: #E1F0FF; }

	.adic-panel { display: none; margin-top: 8px; }
	.adic-panel.show { display: block; }
	.adic-panel select,
	.adic-panel .select2-container { display: none !important; height: 0 !important; overflow: hidden !important; }

	.adic-chips {
		display: flex; flex-wrap: wrap; gap: 6px; max-height: 140px; overflow: auto;
	}
	.adic-chip {
		border: 1.5px solid #D7DEEA; background: #fff; border-radius: 10px;
		padding: 7px 11px; font-size: 12px; font-weight: 800; color: #3F4254;
		cursor: pointer; line-height: 1.2;
	}
	.adic-chip:hover { border-color: #3699FF; color: #3699FF; background: #F1F8FF; }
	.adic-chip.on {
		border-color: #1BC5BD; background: #E8FFF3; color: #0A7A74;
		box-shadow: 0 0 0 2px rgba(27,197,189,.18);
	}
	.adic-chip .v { color: #1BC5BD; margin-left: 4px; font-weight: 700; }
	.adic-chip.on .v { color: #0A7A74; }
	.selected-adics { display: none; }

	#tamanhos-pizza, #sabores-pizza { display: none; }

	.itens-card { min-height: 280px; }
	.itens-toolbar {
		display: flex; flex-wrap: wrap; gap: 6px; align-items: center;
		margin-bottom: 8px;
	}
	.itens-toolbar .btn { font-weight: 700; font-size: 12px; padding: 7px 12px; border-radius: 9px; }
	.table-comanda thead th {
		background: #F3F6F9; font-size: 10px; text-transform: uppercase;
		letter-spacing: .2px; font-weight: 700; border-top: none !important; padding: 6px 6px;
	}
	.table-comanda td { vertical-align: middle !important; font-size: 12px; padding: 6px 6px; }
	.table-comanda tr.item-ok { background: #E8FFF3; }
	.comanda-resumo {
		text-align: center; padding: 10px 8px; margin-top: 8px;
		background: #F8FAFC; border: 1px solid #E4E6EF; border-radius: 10px;
	}
	.comanda-resumo h3, .comanda-resumo h4 { margin: 3px 0; font-weight: 700; }
	.comanda-resumo .total-prod { color: #3699FF; font-size: 16px; }
	.comanda-resumo .finalizados { color: #1BC5BD; font-size: 13px; }
	.comanda-resumo .pendentes { color: #FFA800; font-size: 13px; }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container-fluid comanda-wrap">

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
			<div class="meta mt-1">Obs: <strong class="text-info">{{ $pedido->observacao }}</strong></div>
			@endif
		</div>
	</div>

	<input type="hidden" id="DIVISAO_VALOR_PIZZA" value="{{ getenv('DIVISAO_VALOR_PIZZA') }}">
	<input type="hidden" id="produtos" value="{{ json_encode($produtos) }}">
	<input type="hidden" id="adicionais" value="{{ json_encode($adicionais) }}">
	<input type="hidden" id="pizzas" value="{{ json_encode($pizzas) }}">
	<?php
		$__adicPorProduto = [];
		try {
			$__pds = \App\Models\ProdutoDelivery::all()->keyBy('produto_id');
			$__comps = \App\Models\ComplementoDelivery::all()->keyBy('id');
			$__listas = \App\Models\ListaComplementoDelivery::all()->groupBy('produto_id');
			foreach($produtos as $__p){
				$__adicPorProduto[$__p->id] = [];
				$__pd = $__pds[$__p->id] ?? null;
				if($__pd && isset($__listas[$__pd->id])){
					foreach($__listas[$__pd->id] as $__l){
						$__tipoLista = strtolower(trim((string)($__l->tipo ?? 'adicional')));
						if(in_array($__tipoLista, ['remover','retirar','remove'], true)){
							continue;
						}
						$__cid = (int)$__l->complemento_id;
						$__comp = $__comps[$__cid] ?? null;
						$__tipoComp = strtolower(trim((string)($__comp->tipo ?? 'adicional')));
						if(in_array($__tipoComp, ['remover','retirar','remove'], true)){
							continue;
						}
						$__adicPorProduto[$__p->id][] = $__cid;
					}
				}
			}
		} catch (\Throwable $e) {}
	?>
	<input type="hidden" id="adicionais_por_produto" value="{{ json_encode($__adicPorProduto) }}">

	<?php
		$itensNovos = 0;
		$finalizado = 0; $pendente = 0; $novos = 0;
		foreach($pedido->itens as $__it){
			if(empty($__it->lote_token) && !$__it->status) $itensNovos++;
			if($__it->status) $finalizado++;
			elseif(!empty($__it->lote_token)) $pendente++;
			else $novos++;
		}
	?>

	<div class="comanda-grid">

		{{-- ESQUERDA: LANÇAMENTO --}}
		<div class="section-card comanda-launch">
			<div class="section-title"><i class="la la-bolt text-warning"></i> Lançar item</div>

			<form method="post" action="/pedidos/saveItem" id="form-lancar-item">
				<input type="hidden" name="_token" value="{{ csrf_token() }}">
				<input type="hidden" id="pedido_id" name="id" value="{{ $pedido->id }}">
				<input type="hidden" name="tamanho_pizza_id" id="tamanho_pizza_id">
				<input type="hidden" name="sabores_escolhidos" id="sabores_escolhidos">
				<input type="hidden" name="adicioanis_escolhidos" id="adicioanis_escolhidos">

				<div class="form-group">
					<label>Produto</label>
					<select class="form-control select2" style="width:100%" id="kt_select2_1" name="produto">
						<option value="null">Buscar produto...</option>
						@foreach($produtos as $p)
						<option value="{{ $p->id }}">{{ $p->id }} - {{ $p->nome }}</option>
						@endforeach
					</select>
				</div>

				<div class="row">
					<div class="form-group col-7">
						<div id="tamanhos-pizza">
							<label>Tamanho pizza</label>
							<select class="custom-select form-control" id="seleciona_tamanho" name="seleciona_tamanho">
								@foreach($tamanhos as $t)
								<option value="{{ $t->id }}">{{ $t->nome }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="form-group col-5">
						<div id="sabores-pizza">
							<label>Sabores</label>
							<select class="custom-select form-control" id="sabores" name="sabores">
								<option></option>
							</select>
						</div>
					</div>
				</div>
				<div id="btn-add-sabor" style="display:none;">
					<a class="btn btn-light-info btn-sm" title="Add sabor"><i class="la la-plus"></i> Sabor</a>
				</div>
				<div id="sabores-html" style="display:none;"><div class="row"></div></div>

				<div class="row">
					<div class="form-group col-6">
						<label>Qtd</label>
						<div class="qty-wrap">
							<button type="button" class="btn-qty minus" id="qty-minus" tabindex="-1">−</button>
							<input type="text" value="1.000" name="quantidade" class="form-control @if($errors->has('quantidade')) is-invalid @endif" id="quantidade"/>
							<button type="button" class="btn-qty plus" id="qty-plus" tabindex="-1">+</button>
						</div>
						@if($errors->has('quantidade'))
						<div class="invalid-feedback d-block">{{ $errors->first('quantidade') }}</div>
						@endif
					</div>
					<div class="form-group col-6">
						<label>Valor unit.</label>
						<input type="text" value="0" name="valor" class="form-control @if($errors->has('valor')) is-invalid @endif" id="valor"/>
						@if($errors->has('valor'))
						<div class="invalid-feedback">{{ $errors->first('valor') }}</div>
						@endif
					</div>
				</div>

				<div class="form-group">
					<label>Observação</label>
					<input type="text" name="observacao" class="form-control" id="observacao" placeholder="Ex: sem cebola"/>
				</div>

				<button type="button" class="btn btn-toggle-adic" id="btn-toggle-adic">
					<i class="la la-plus-circle"></i> Adicionais
				</button>
				<div class="selected-adics" id="selected-adics-visual" style="display:none;"></div>

				<div class="adic-panel" id="adic-panel">
					<label>Toque para marcar / desmarcar</label>
					<div id="adic-empty" class="text-muted" style="font-size:12px;display:none;">Selecione um produto para ver os adicionais.</div>
					<select id="kt_select2_2" class="adic-select-hidden" tabindex="-1" aria-hidden="true" style="display:none !important;">
						@foreach($adicionais as $a)
						@if(!in_array(strtolower(trim((string)($a->tipo ?? 'adicional'))), ['remover','retirar','remove'], true))
						<option value="{{ $a->id }}">{{ $a->id }} - {{ $a->nome }} - R${{ $a->valor }}</option>
						@endif
						@endforeach
					</select>
					<div class="adic-chips" id="adic-chips">
						@foreach($adicionais as $a)
						@if(!in_array(strtolower(trim((string)($a->tipo ?? 'adicional'))), ['remover','retirar','remove'], true))
						<button type="button" class="adic-chip" data-id="{{ $a->id }}" data-nome="{{ $a->nome }}" data-valor="{{ $a->valor }}" data-tipo="adicional">
							{{ $a->nome }}<span class="v">R${{ number_format((float)$a->valor, 2, ',', '.') }}</span>
						</button>
						@endif
						@endforeach
					</div>
					<div style="display:none;" id="btn-add-adicional">
						<a class="btn btn-light-info" title="Add adicional"><i class="la la-plus"></i></a>
					</div>
				</div>
				<div id="adicioanais-html" style="display:none;"><div class="row"></div></div>

				<div class="form-group mb-0 mt-2">
					<button type="submit" class="btn btn-success btn-block btn-add-item" id="btn-adicionar-item">
						<i class="la la-plus-circle"></i> Adicionar
					</button>
				</div>
			</form>
		</div>

		{{-- DIREITA: ITENS + BOTOES --}}
		<div class="section-card itens-card">
			<div class="itens-toolbar">
				@if(!empty($modoImpressao))
				<a href="javascript:void(0)" onclick="imprimirItensSelecionados()" class="btn btn-danger" id="btn-imprimir-itens">
					<i class="la la-print"></i> Imprimir itens
				</a>
				@endif

				@if($itensNovos > 0)
				<a href="/pedidos/enviarProducao?id={{ $pedido->id }}" class="btn btn-warning"
					onclick="return confirm('Enviar pedidos para produção?');">
					<i class="la la-send"></i> Enviar para produção
					<span class="badge badge-light ml-1">{{ $itensNovos }}</span>
				</a>
				@else
				<span class="btn btn-light disabled" title="Nao ha itens novos para enviar">
					<i class="la la-send"></i> Enviar para produção
				</span>
				@endif

				<a href="/pedidos" class="btn btn-light-primary">
					<i class="la la-arrow-left"></i> Voltar
				</a>
			</div>

			@if(sizeof($pedido->itens) > 0)
			<div class="table-responsive">
				<table class="table table-hover table-comanda mb-0">
					<thead>
						<tr>
							<th style="width:32px;">
								<input type="checkbox" id="check-all" title="Selecionar todos">
							</th>
							<th>Produto</th>
							<th>Status</th>
							<th>Qtd</th>
							<th>Subtotal</th>
							<th></th>
						</tr>
					</thead>
					<tbody id="body">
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
							<td>
								<strong>{{ $nomeProd }}</strong>
								<span class="item-id" id="item_id_{{ $i->id }}" style="display:none;">{{ $i->id }}</span>
								@if($saboresTxt)
								<div class="text-muted" style="font-size:11px;">{{ $saboresTxt }}</div>
								@endif
								@if($adicTxt)
								<div class="text-info" style="font-size:11px;">+ {{ $adicTxt }}</div>
								@endif
								@if($i->observacao)
								<div class="text-muted" style="font-size:11px;">Obs: {{ $i->observacao }}</div>
								@endif
							</td>
							<td>
								@if($i->status)
								<span class="label label-light-success label-inline">OK</span>
								@elseif(!empty($i->lote_token))
								<span class="label label-light-warning label-inline">PENDENTE</span>
								@else
								<span class="label label-light-info label-inline">NOVO</span>
								@endif
							</td>
							<td>{{ $temp->quantidade }}</td>
							<td>{{ number_format((($valorVenda * $i->quantidade) + $somaAdicionais), 2, ',', '.') }}</td>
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
						@endforeach
					</tbody>
				</table>
			</div>

			<div class="comanda-resumo">
				<h3 class="total-prod">TOTAL: R$ {{ number_format($pedido->somaItems(), 2, ',', '.') }}</h3>
				<h4 class="finalizados">Finalizados: {{ $finalizado }}</h4>
				<h4 class="pendentes">Pendentes: {{ $pendente }} &nbsp;|&nbsp; Novos: {{ $novos }}</h4>
			</div>
			@else
			<div class="text-center text-muted py-5">Nenhum item lançado nesta comanda.</div>
			@endif
		</div>
	</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js?v=comanda2"></script>
<script>
window.COMANDA_IMPRESSORA = @json($impressora_nome ?? '');
window.COMANDA_PAPEL_MM = @json((int)($impressora_modelo ?? 80));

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

  function fallback(){
    window.open(pdfUrl, '_blank');
    setTimeout(function(){ location.reload(); }, 900);
  }

  if(!nome || typeof QzPdv === 'undefined'){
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

  function garantirArrayAdics(){
    if(typeof window.ADICIONAISESCOLHIDOS === 'undefined' || !Array.isArray(window.ADICIONAISESCOLHIDOS)){
      window.ADICIONAISESCOLHIDOS = [];
    }
    return window.ADICIONAISESCOLHIDOS;
  }

  function gravarAdicsHidden(){
    var arr = garantirArrayAdics();
    var h = document.getElementById('adicioanis_escolhidos');
    if(h) h.value = arr.join(',');
    try { window.ADICIONAISESCOLHIDOS = arr; } catch(e){}
  }

  function syncChipState(){
    var arr = garantirArrayAdics().map(String);
    var chips = document.querySelectorAll('#adic-chips .adic-chip');
    for(var i=0;i<chips.length;i++){
      var on = arr.indexOf(String(chips[i].getAttribute('data-id'))) >= 0;
      chips[i].classList.toggle('on', on);
    }
    gravarAdicsHidden();
  }

  function syncVisualAdics(){ syncChipState(); }

  function bindAdicChips(){
    var chips = document.getElementById('adic-chips');
    if(!chips || chips._bound) return;
    chips._bound = true;
    chips.addEventListener('click', function(ev){
      var btn = ev.target.closest('.adic-chip');
      if(!btn) return;
      ev.preventDefault();
      var id = String(btn.getAttribute('data-id') || '');
      if(!id) return;
      var arr = garantirArrayAdics();
      var ix = -1;
      for(var i=0;i<arr.length;i++){
        if(String(arr[i]) === id){ ix = i; break; }
      }
      if(ix >= 0) arr.splice(ix, 1);
      else arr.push(id);
      window.ADICIONAISESCOLHIDOS = arr;
      syncChipState();
    });
  }

  function produtoSelecionadoId(){
    var sel = document.getElementById('kt_select2_1');
    if(!sel) return 0;
    var v = String(sel.value || '');
    if(!v || v === 'null') return 0;
    var n = parseInt(v.split('-')[0], 10);
    return isNaN(n) ? 0 : n;
  }

  function mapaAdicionaisProduto(){
    try {
      var el = document.getElementById('adicionais_por_produto');
      return el ? (JSON.parse(el.value || '{}') || {}) : {};
    } catch(e){ return {}; }
  }

  function filtrarAdicionaisDoProduto(){
    var pid = produtoSelecionadoId();
    var map = mapaAdicionaisProduto();
    var ids = pid && map[pid] ? map[pid] : (pid && map[String(pid)] ? map[String(pid)] : []);
    ids = (ids || []).map(function(x){ return String(x); });
    var chips = document.querySelectorAll('#adic-chips .adic-chip');
    var shown = 0;
    for(var i=0;i<chips.length;i++){
      var tipo = String(chips[i].getAttribute('data-tipo')||'adicional').toLowerCase();
      if(tipo === 'remover' || tipo === 'retirar' || tipo === 'remove'){
        chips[i].style.display = 'none';
        continue;
      }
      var ok = pid && ids.indexOf(String(chips[i].getAttribute('data-id'))) >= 0;
      chips[i].style.display = ok ? '' : 'none';
      if(ok) shown++;
    }
    var empty = document.getElementById('adic-empty');
    if(empty){
      if(!pid){
        empty.style.display = '';
        empty.textContent = 'Selecione um produto para ver os adicionais.';
      } else if(!shown){
        empty.style.display = '';
        empty.textContent = 'Este produto nao possui adicionais cadastrados.';
      } else {
        empty.style.display = 'none';
      }
    }
    var sel2 = document.getElementById('kt_select2_2');
    if(sel2){
      var opts = sel2.querySelectorAll('option');
      for(var j=0;j<opts.length;j++){
        var oid = String(opts[j].value || '');
        opts[j].disabled = pid ? (ids.indexOf(oid) < 0) : true;
      }
    }
  }

  function limparAdicionaisEscolhidos(){
    window.ADICIONAISESCOLHIDOS = [];
    try { ADICIONAISESCOLHIDOS = []; } catch(e){}
    var h = document.getElementById('adicioanis_escolhidos');
    if(h) h.value = '';
    if(typeof montaAdicionais === 'function') try{ montaAdicionais(); }catch(e){}
    syncChipState();
  }

  function bindToggleAdic(){
    var btn = document.getElementById('btn-toggle-adic');
    var panel = document.getElementById('adic-panel');
    if(!btn || !panel || btn._bound) return;
    btn._bound = true;
    btn.addEventListener('click', function(){
      filtrarAdicionaisDoProduto();
      var on = panel.classList.toggle('show');
      btn.classList.toggle('open', on);
      btn.innerHTML = on
        ? '<i class="la la-angle-up"></i> Ocultar adicionais'
        : '<i class="la la-plus-circle"></i> Adicionais';
    });
  }

  function bindProdutoChange(){
    if(window.jQuery){
      if(jQuery('#kt_select2_1').data('adicBound')) return;
      jQuery('#kt_select2_1').data('adicBound', true);
      jQuery('#kt_select2_1').on('change', function(){
        limparAdicionaisEscolhidos();
        filtrarAdicionaisDoProduto();
      });
    } else {
      var sel = document.getElementById('kt_select2_1');
      if(sel && !sel._adicBound){
        sel._adicBound = true;
        sel.addEventListener('change', function(){
          limparAdicionaisEscolhidos();
          filtrarAdicionaisDoProduto();
        });
      }
    }
  }

  function focusProduto(){
    try {
      if(window.jQuery && jQuery('#kt_select2_1').length){
        setTimeout(function(){ jQuery('#kt_select2_1').select2('open'); }, 350);
      }
    } catch(e){}
  }

  function boot(){
    try {
      if(window.jQuery && jQuery.fn.select2 && jQuery('#kt_select2_2').data('select2')){
        jQuery('#kt_select2_2').select2('destroy');
      }
      if(window.jQuery){
        jQuery('#kt_select2_2').next('.select2-container').remove();
        jQuery('#adic-panel .select2-container').remove();
      }
    } catch(e){}
    bindQty();
    bindAdicChips();
    bindToggleAdic();
    bindProdutoChange();
    filtrarAdicionaisDoProduto();
    var form = document.getElementById('form-lancar-item');
    if(form && !form._adicSubmit){
      form._adicSubmit = true;
      form.addEventListener('submit', function(){ gravarAdicsHidden(); });
    }
    focusProduto();
    setTimeout(syncChipState, 500);
  }
  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
  setTimeout(boot, 600);
})();
</script>

@endsection
