@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
	<div class="card-body">
		<h3 class="mb-2" style="font-weight:800;text-transform:uppercase;">Configurações de Pedido</h3>
		<p class="text-muted mb-5">Fila, cards da produção e impressora de cada ambiente (QZ Tray)</p>

		@if(session('mensagem_sucesso'))
		<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
		@endif
		@if(session('mensagem_erro'))
		<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
		@endif

		<form method="POST" action="/configPedido/save">
			@csrf

			<div class="section-card mb-5" style="border:1px solid #EBEDF3;border-radius:12px;padding:20px;">
				<h5 style="font-weight:700;">Tamanho do card na produção</h5>
				<p class="text-muted" style="font-size:13px;">Controla a largura dos cards em todas as telas de produção (1 = mais estreito, 5 = mais largo)</p>
				<div class="form-group" style="max-width:320px;">
					<label>Largura do card (1 a 5)</label>
					<input type="number" min="1" max="5" name="largura_card_producao" class="form-control"
						value="{{ $config->largura_card_producao ?? 2 }}" required>
				</div>
			</div>

			<div class="section-card mb-5" style="border:1px solid #EBEDF3;border-radius:12px;padding:20px;">
				<h5 style="font-weight:700;">Pedidos prioritários por ambiente</h5>
				<p class="text-muted" style="font-size:13px;">
					Quantos primeiros da fila ficam em destaque (maior). Máximo 10. Use 0 para desativar.
				</p>

				<div class="form-group" style="max-width:320px;">
					<label>Delivery</label>
					<input type="number" min="0" max="10" name="prioridade_fila_delivery" class="form-control"
						value="{{ $config->prioridade_fila_delivery ?? 1 }}" required>
				</div>

				<hr>
				@foreach($telas as $tela)
				<div class="form-group" style="max-width:320px;">
					<label>{{ $tela->nome }}</label>
					<input type="number" min="0" max="10" name="prioridade_tela[{{ $tela->id }}]" class="form-control"
						value="{{ $tela->prioridade_fila ?? 1 }}" required>
				</div>
				@endforeach
			</div>

			<div class="section-card mb-5" style="border:1px solid #EBEDF3;border-radius:12px;padding:20px;">
				<h5 style="font-weight:700;"><i class="la la-print"></i> Impressoras por ambiente (QZ Tray)</h5>
				<p class="text-muted" style="font-size:13px;margin-bottom:8px;">
					Cada ambiente de produção (Cozinha, Bar, etc.) pode usar uma impressora diferente.
					Também é possível usar a mesma impressora configurada no PDV.
					O QZ Tray no computador do caixa enxerga todas as impressoras instaladas e envia cada via para a escolhida.
				</p>
				<div class="alert alert-light" style="border:1px dashed #D1D5DB;border-radius:10px;">
					<strong>Impressora do PDV:</strong>
					{{ !empty($pdv->impressora_nome) ? $pdv->impressora_nome : 'não configurada em /frenteCaixa/config' }}
					&nbsp;·&nbsp; Papel: {{ $pdv->impressora_modelo ?? 80 }} mm
				</div>
				<div class="mb-3">
					<button type="button" class="btn btn-light-primary" onclick="cfgPedDetectarImpressoras()">
						<i class="la la-search"></i> Detectar impressoras
					</button>
					<span id="cfgped-qz-status" class="text-muted" style="margin-left:8px;font-size:13px;"></span>
				</div>

				<div class="form-group" style="max-width:520px;">
					<label>Impressora — Delivery</label>
					<div class="input-group">
						<select name="impressora_delivery" id="imp_tela_delivery" class="custom-select form-control cfgped-imp">
							<option value="__PDV__" @if(empty($config->impressora_delivery)) selected @endif>Usar impressora do PDV</option>
							@if(!empty($config->impressora_delivery))
							<option value="{{ $config->impressora_delivery }}" selected>{{ $config->impressora_delivery }}</option>
							@endif
						</select>
						<div class="input-group-append">
							<button type="button" class="btn btn-light-success" onclick="cfgPedTestar('delivery')">Testar</button>
						</div>
					</div>
					<small class="text-muted">Usada ao aprovar / imprimir pedido de delivery.</small>
				</div>
				<hr>
				<p class="text-muted" style="font-size:13px;font-weight:700;margin-bottom:10px;">Ambientes de produção</p>

				@forelse($telas as $tela)
				<div class="form-group" style="max-width:520px;">
					<label>Impressora — {{ $tela->nome }}</label>
					<div class="input-group">
						<select name="impressora_tela[{{ $tela->id }}]" id="imp_tela_{{ $tela->id }}" class="custom-select form-control cfgped-imp">
							<option value="__PDV__" @if(empty($tela->impressora_nome)) selected @endif>Usar impressora do PDV</option>
							@if(!empty($tela->impressora_nome))
							<option value="{{ $tela->impressora_nome }}" selected>{{ $tela->impressora_nome }}</option>
							@endif
						</select>
						<div class="input-group-append">
							<button type="button" class="btn btn-light-success" onclick="cfgPedTestar({{ $tela->id }})">Testar</button>
						</div>
					</div>
				</div>
				@empty
				<p class="text-muted">Nenhum ambiente cadastrado. Cadastre em /telasPedido (Cozinha, Bar…).</p>
				@endforelse
			</div>

			<button type="submit" class="btn btn-primary">
				<i class="la la-save"></i> Salvar configurações
			</button>
		</form>
	</div>
</div>
@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
function cfgPedPrinterName(sel){
	var v = (sel && sel.value) ? String(sel.value).trim() : '';
	if(!v || v === '__PDV__'){
		return @json(isset($pdv) ? ($pdv->impressora_nome ?? '') : '');
	}
	return v;
}
function cfgPedDetectarImpressoras(){
	var st = document.getElementById('cfgped-qz-status');
	st.textContent = 'Conectando ao QZ Tray…';
	if(typeof QzPdv === 'undefined'){ st.textContent = 'qz-pdv.js não encontrado'; return; }
	QzPdv.listPrinters().then(function(list){
		if(!list || !list.length){ st.textContent = 'Nenhuma impressora encontrada.'; return; }
		st.textContent = list.length + ' impressora(s) encontrada(s).';
		document.querySelectorAll('select.cfgped-imp').forEach(function(sel){
			var atual = sel.value;
			var keep = [];
			for(var i=0;i<sel.options.length;i++) keep.push(sel.options[i].value);
			list.forEach(function(name){
				if(keep.indexOf(name) === -1){
					var o = document.createElement('option');
					o.value = name; o.textContent = name;
					sel.appendChild(o);
				}
			});
			if(atual) sel.value = atual;
		});
	}).catch(function(err){
		st.textContent = 'Erro: ' + (err && err.message ? err.message : err);
	});
}
function cfgPedTestar(id){
	var sel = document.getElementById('imp_tela_'+id);
	var nome = cfgPedPrinterName(sel);
	if(!nome){ alert('Selecione uma impressora ou configure a do PDV em /frenteCaixa/config.'); return; }
	if(typeof QzPdv === 'undefined'){ alert('QZ Tray não carregou.'); return; }
	QzPdv.printTest(nome, 80).then(function(){ alert('Teste enviado: '+nome); })
		.catch(function(err){ alert('Falha: '+(err && err.message ? err.message : err)); });
}
</script>
@endsection
