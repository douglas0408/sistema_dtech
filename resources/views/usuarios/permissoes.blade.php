@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container" style="max-width:980px;">

	<div class="dtech-page-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
		<div>
			<h3 class="dtech-page-title" style="margin:0;">Permissões de menu</h3>
			<span class="subtitle">Usuário: <strong>{{ $usuario->nome ?? $usuario->login }}</strong> (ID {{ $usuario->id }})</span>
		</div>
		<div style="display:flex;gap:8px;flex-wrap:wrap;">
			<a href="/usuarios/edit/{{ $usuario->id }}" class="btn btn-light-primary">Editar dados</a>
			<a href="/usuarios" class="btn btn-secondary">Voltar</a>
		</div>
	</div>

	@if(session('mensagem_sucesso'))
	<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
	@endif
	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif

	<form method="POST" action="/usuarios/permissoes/salvar" id="form-permissoes">
		@csrf
		<input type="hidden" name="usuario_id" value="{{ $usuario->id }}">

		<div class="card mb-4" style="border-radius:14px;border:1.5px solid #E4E8F0;">
			<div class="card-body">
				<label style="font-weight:800;font-size:15px;display:flex;align-items:center;gap:10px;cursor:pointer;">
					<input type="checkbox" name="acesso_total" value="1" id="acesso_total" {{ !empty($acessoTotal) ? 'checked' : '' }} style="width:18px;height:18px;">
					Acesso total a todos os menus
				</label>
				<p style="margin:8px 0 0;color:#7E8299;font-size:13px;">
					Marcado = usuário vê o menu completo. Desmarque para escolher item a item abaixo.
				</p>
			</div>
		</div>

		<div id="lista-permissoes">
			@forelse($menus as $m)
			<div class="card mb-3 grupo-perm" style="border-radius:14px;border:1.5px solid #E4E8F0;">
				<div class="card-header" style="display:flex;align-items:center;justify-content:space-between;background:#F8F9FC;border-bottom:1px solid #EEF1F6;">
					<strong>{{ $m['titulo'] ?? 'Menu' }}</strong>
					<button type="button" class="btn btn-sm btn-light-primary btn-toggle-grupo" data-grupo="{{ $loop->index }}">Marcar / desmarcar grupo</button>
				</div>
				<div class="card-body">
					<div class="row">
						@foreach(($m['subs'] ?? []) as $sub)
						@php $rota = $sub['rota'] ?? ''; @endphp
						@if($rota !== '')
						<div class="col-md-6 col-lg-4 mb-2">
							<label style="font-weight:600;display:flex;align-items:flex-start;gap:8px;cursor:pointer;">
								<input type="checkbox" class="perm-item perm-g-{{ $loop->parent->index }}"
									name="permissoes[]" value="{{ $rota }}"
									{{ in_array($rota, $selecionadas, true) ? 'checked' : '' }}
									style="margin-top:3px;">
								<span>
									{{ $sub['nome'] ?? $rota }}
									<small style="display:block;color:#A1A5B7;font-weight:500;">{{ $rota }}</small>
								</span>
							</label>
						</div>
						@endif
						@endforeach
					</div>
				</div>
			</div>
			@empty
			<div class="alert alert-warning">Nenhum menu disponível para configurar.</div>
			@endforelse
		</div>

		<div style="display:flex;gap:10px;flex-wrap:wrap;margin:16px 0 40px;">
			<button type="submit" class="btn btn-primary btn-lg"><i class="la la-check"></i> Salvar permissões</button>
			<a href="/usuarios" class="btn btn-secondary btn-lg">Cancelar</a>
		</div>
	</form>

</div>
</div>

<script>
(function(){
	var total = document.getElementById('acesso_total');
	function syncTotal(){
		var on = total && total.checked;
		document.querySelectorAll('.perm-item').forEach(function(el){
			el.disabled = on;
			if(on) el.checked = false;
		});
		document.querySelectorAll('.btn-toggle-grupo').forEach(function(b){ b.disabled = on; });
	}
	if(total){
		total.addEventListener('change', syncTotal);
		syncTotal();
	}
	document.querySelectorAll('.btn-toggle-grupo').forEach(function(btn){
		btn.addEventListener('click', function(){
			var g = btn.getAttribute('data-grupo');
			var items = document.querySelectorAll('.perm-g-' + g);
			var allOn = true;
			items.forEach(function(el){ if(!el.checked) allOn = false; });
			items.forEach(function(el){ el.checked = !allOn; });
		});
	});
})();
</script>
@endsection
