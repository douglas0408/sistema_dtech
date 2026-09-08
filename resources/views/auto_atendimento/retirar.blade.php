@extends('auto_atendimento.default')
@section('content')
<style>
	.aa-add-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
	@media (max-width:800px){.aa-add-grid{grid-template-columns:1fr}}
	.aa-add-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #f1f5f9;font-weight:700}
</style>
<div class="aa-main">
	<a href="/atendimento/adicionais/{{ $produto->id }}" class="aa-btn aa-btn-ghost" style="margin-bottom:14px"><i class="fa fa-arrow-left"></i> Voltar aos adicionais</a>
	<div class="aa-add-grid">
		<div class="aa-card">
			<h2 style="margin:0 0 8px;font-weight:800">{{ $nome }}</h2>
			<p style="margin:0;color:#64748b;font-weight:600">Selecione o que deseja retirar deste item.</p>
		</div>
		<div class="aa-card">
			<h3 style="font-weight:800;margin:0 0 10px">Retirar ingredientes</h3>
			@forelse($itensRemover as $n)
				<label class="aa-add-row">
					<input type="checkbox" class="ret-check" value="{{ $n }}" style="width:22px;height:22px">
					<span>{{ $n }}</span>
				</label>
			@empty
				<p style="margin:0;color:#64748b">Nenhum item para retirar.</p>
			@endforelse
		</div>
	</div>
	<button type="button" id="btn-ret-add" class="aa-btn aa-btn-xl aa-btn-primary" style="margin-top:16px">Adicionar ao pedido</button>
</div>
@endsection
@section('scripts')
<script>
(function(){
	document.getElementById('btn-ret-add').addEventListener('click', function(){
		var pend = null;
		try { pend = JSON.parse(sessionStorage.getItem('aa_pendente_item') || 'null'); } catch(e){ pend = null; }
		if(!pend){
			location.href = (typeof path!=='undefined'?path:'/') + 'atendimento/adicionais/{{ $produto->id }}';
			return;
		}
		var retiros = [];
		document.querySelectorAll('.ret-check:checked').forEach(function(el){
			if(el.value) retiros.push(el.value);
		});
		if(retiros.length){
			var txt = 'Retirar: ' + retiros.join(', ');
			pend.observacao = pend.observacao ? (pend.observacao + ' | ' + txt) : txt;
		}
		var url = (typeof path!=='undefined'?path:'/') + 'atendimento/addProd';
		if(window.jQuery){
			jQuery.post(url, pend)
			.done(function(){
				try { sessionStorage.removeItem('aa_pendente_item'); } catch(e){}
				if(window.swal) swal('Sucesso!', 'Item adicionado :)', 'success').then(function(){
					location.href = (typeof path!=='undefined'?path:'/') + 'atendimento';
				});
				else location.href = (typeof path!=='undefined'?path:'/') + 'atendimento';
			})
			.fail(function(){
				if(window.swal) swal('Erro', 'Falha ao adicionar', 'error');
			});
		}
	});
})();
</script>
@endsection
