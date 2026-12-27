@extends('default.layout')
@section('content')
<style>
.ing-page{max-width:980px;margin:0 auto;padding:8px 12px 28px}
.ing-card{background:#fff;border:1px solid #E8ECF3;border-radius:14px;padding:16px;margin-bottom:14px}
.ing-item{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #F1F3F8}
.ing-item:last-child{border-bottom:0}
</style>
<div class="ing-page">
	<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
		<div>
			<h3 style="margin:0;font-weight:800;">Ingredientes em lote</h3>
			<div style="color:#7E8299;font-weight:600;">{{ $categoria->nome }} · {{ count($produtos) }} produto(s)</div>
		</div>
		<a href="/deliveryCategoria" class="btn btn-light">Voltar</a>
	</div>

	@if(session('mensagem_sucesso'))
	<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
	@endif
	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif

	<div class="ing-card">
		<p style="margin-top:0;">Marque o ingrediente ou adicional. Ele será incluído em todos os produtos desta categoria que ainda não o possuem.</p>
		<form method="post" action="/deliveryCategoria/ingredientes">
			@csrf
			<input type="hidden" name="categoria_id" value="{{ $categoria->id }}">
			@forelse($adicionais as $a)
			<label class="ing-item">
				<input type="checkbox" name="adicionais[]" value="{{ $a->id }}">
				<span>
					<strong>{{ $a->nome }}</strong>
					@if(optional($a->categoria)->nome)
					<small style="color:#7E8299;"> · {{ $a->categoria->nome }}</small>
					@endif
					<small style="color:#F64E60;"> · R$ {{ number_format($a->valor, 2, ',', '.') }}</small>
				</span>
			</label>
			@empty
			<p>Nenhum adicional cadastrado. Cadastre em Complementos do delivery.</p>
			@endforelse
			@if(count($adicionais) && count($produtos))
			<button type="submit" class="btn btn-success" style="margin-top:12px;" onclick="return confirm('Adicionar os ingredientes marcados em todos os produtos desta categoria?');">
				Adicionar nos {{ count($produtos) }} produto(s)
			</button>
			@endif
		</form>
	</div>

	<div class="ing-card">
		<strong>Produtos desta categoria</strong>
		@forelse($produtos as $p)
		<div class="ing-item">{{ optional($p->produto)->nome ?? ('Produto #'.$p->id) }}</div>
		@empty
		<p style="margin:8px 0 0;">Esta categoria ainda não tem produtos.</p>
		@endforelse
	</div>
</div>
@endsection
