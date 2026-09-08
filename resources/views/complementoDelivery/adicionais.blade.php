@extends('default.layout')
@section('content')
<style>
.ing-page{max-width:1180px;margin:0 auto;padding:8px 10px 24px}
.ing-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.ing-head h3{margin:0;font-size:18px;font-weight:800}
.ing-cols{display:grid;grid-template-columns:1.2fr .8fr;gap:12px}
@media(max-width:900px){.ing-cols{grid-template-columns:1fr}}
.ing-sec{background:#fff;border:1px solid #E8ECF3;border-radius:12px;padding:10px 12px;min-height:120px}
.ing-sec h4{margin:0 0 8px;font-weight:800;font-size:14px}
.ing-cat{font-size:11px;font-weight:800;color:#7E8299;text-transform:uppercase;margin:8px 0 4px}
.ing-row{display:grid;grid-template-columns:1fr auto;align-items:center;gap:8px;padding:5px 0;border-bottom:1px solid #F1F3F8}
.ing-row:last-child{border-bottom:0}
.ing-row label{margin:0;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;min-width:0}
.ing-row label input{flex:0 0 auto}
.ing-name{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ing-val{color:#F64E60;font-size:12px;font-weight:700;white-space:nowrap}
.ing-qty{display:flex;align-items:center;gap:4px}
.ing-qty span{font-size:10px;font-weight:800;color:#A1A5B7}
.ing-qty input{width:46px;height:30px;border:1px solid #E4E8F0;border-radius:6px;text-align:center;font-weight:700;font-size:13px;padding:0}
.ing-rm label{width:100%}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="ing-page">
		<form method="post" action="/deliveryProduto/saveAdicionais">
			@csrf
			<input type="hidden" name="id" value="{{ $produto->id }}">
			<div class="ing-head">
				<h3>Ingredientes — <span class="text-info">{{ $produto->produto->nome ?? '' }}</span></h3>
				<div>
					<a class="btn btn-sm btn-danger" href="/deliveryProduto">Cancelar</a>
					<button class="btn btn-sm btn-success" type="submit">Salvar</button>
				</div>
			</div>

			<div class="ing-cols">
				<div class="ing-sec">
					<h4>Adicionais</h4>
					@foreach($categorias as $c)
						@if($c->adicionais->count())
						<div class="ing-cat">{{ $c->nome }}</div>
						@foreach($c->adicionais as $a)
						<div class="ing-row">
							<label>
								<input type="checkbox" name="ad_{{ $a->id }}" @if(in_array($a->id, $adicionados)) checked @endif>
								<span class="ing-name">{{ $a->nome }}</span>
								@if((float)$a->valor > 0)
								<span class="ing-val">R$ {{ number_format($a->valor, 2, ',', '.') }}</span>
								@endif
							</label>
							<span class="ing-qty">
								<span>Mín</span>
								<input type="number" name="min_{{ $a->id }}" min="0" max="99" value="{{ $mins[$a->id] ?? 0 }}">
								<span>Máx</span>
								<input type="number" name="max_{{ $a->id }}" min="1" max="99" value="{{ $maxs[$a->id] ?? 10 }}">
							</span>
						</div>
						@endforeach
						@endif
					@endforeach
				</div>

				<div class="ing-sec ing-rm">
					<h4>Retirar do produto</h4>
					@foreach($categorias as $c)
						@if($c->adicionais->count())
						<div class="ing-cat">{{ $c->nome }}</div>
						@foreach($c->adicionais as $a)
						<div class="ing-row">
							<label>
								<input type="checkbox" name="rm_{{ $a->id }}" @if(in_array($a->id, $removers ?? [])) checked @endif>
								<span class="ing-name">{{ $a->nome }}</span>
							</label>
						</div>
						@endforeach
						@endif
					@endforeach
				</div>
			</div>
		</form>
	</div>
</div>
@endsection
