@extends('default.layout')
@section('content')

<style>
.ap-wrap { max-width: 980px; margin: 0 auto; }
.ap-hero {
	background: linear-gradient(135deg, #1B1D29 0%, #2A2E45 55%, #3699FF 160%);
	border-radius: 16px; color: #fff; padding: 20px 24px; margin-bottom: 16px;
}
.ap-hero h3 { margin: 0; font-weight: 800; font-size: 20px; text-transform: uppercase; letter-spacing: .3px; }
.ap-hero p { margin: 6px 0 0; opacity: .85; font-size: 13px; }
.ap-card {
	background: #fff; border: 1px solid #E4E8F0; border-radius: 14px;
	padding: 20px 22px; margin-bottom: 16px;
}
.ap-card h4 {
	font-size: 13px; font-weight: 800; color: #7E8299; text-transform: uppercase;
	letter-spacing: .4px; margin: 0 0 14px;
}
.ap-card label { font-size: 12px; font-weight: 700; color: #3F4254; }
.ap-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
.ap-actions .btn { min-width: 140px; font-weight: 700; border-radius: 10px; }
.ap-table thead th {
	font-size: 11px; text-transform: uppercase; font-weight: 700; color: #7E8299;
	border-top: none; background: #F8F9FC;
}
.ap-table tbody td { vertical-align: middle; font-size: 13px; color: #3F4254; }
.ap-empty { text-align: center; color: #7E8299; padding: 24px; }
</style>

<div class="ap-wrap">

	<div class="ap-hero d-flex flex-wrap justify-content-between align-items-center">
		<div>
			<h3>Apontamento de produção</h3>
			<p>Registre a produção de produtos compostos e atualize o estoque automaticamente.</p>
		</div>
		<div class="mt-2 mt-md-0">
			<a href="/estoque" class="btn btn-light btn-sm font-weight-bold">
				<i class="la la-arrow-left"></i> Voltar ao estoque
			</a>
		</div>
	</div>

	@if(session('mensagem_sucesso'))
	<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
	@endif
	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif

	<div class="ap-card">
		<h4>Novo apontamento</h4>

		<form method="post" action="/estoque/saveApontamento">
			@csrf

			<div class="row">
				<div class="form-group col-lg-8 col-md-8">
					<label>Produto composto</label>
					<select class="form-control select2 @if($errors->has('produto')) is-invalid @endif" id="kt_select2_2" name="produto" required>
						<option value="">Selecione o produto</option>
						@foreach($produtos as $p)
						<option value="{{ $p->id }}" @if(old('produto') == $p->id) selected @endif>
							{{ $p->id }} — {{ $p->nome }}
						</option>
						@endforeach
					</select>
					@if($errors->has('produto'))
					<div class="invalid-feedback d-block">{{ $errors->first('produto') }}</div>
					@endif
					@if(count($produtos) == 0)
					<small class="text-muted">Nenhum produto composto cadastrado. Cadastre produtos do tipo composto para usar esta função.</small>
					@endif
				</div>

				<div class="form-group col-lg-4 col-md-4">
					<label>Quantidade</label>
					<input type="text" id="quantidade" name="quantidade"
						class="form-control @if($errors->has('quantidade')) is-invalid @endif"
						value="{{ old('quantidade') }}"
						placeholder="Ex: 10 ou 10,5" required>
					@if($errors->has('quantidade'))
					<div class="invalid-feedback d-block">{{ $errors->first('quantidade') }}</div>
					@endif
				</div>
			</div>

			<div class="ap-actions">
				<button type="submit" class="btn btn-success">
					<i class="la la-check"></i> Salvar apontamento
				</button>
				<a href="/estoque" class="btn btn-light-danger">
					<i class="la la-close"></i> Cancelar
				</a>
				<a href="/estoque/todosApontamentos" class="btn btn-light-primary">
					<i class="la la-list"></i> Ver todos os apontamentos
				</a>
			</div>
		</form>
	</div>

	<div class="ap-card">
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
			<h4 class="mb-0">Últimos apontamentos</h4>
			<a href="/estoque/todosApontamentos" class="btn btn-sm btn-light-primary font-weight-bold">
				Ver todos
			</a>
		</div>

		@if(count($apontamentos) > 0)
		<div class="table-responsive">
			<table class="table table-hover ap-table mb-0">
				<thead>
					<tr>
						<th>Produto</th>
						<th>Quantidade</th>
						<th>Data de registro</th>
						<th>Usuário</th>
					</tr>
				</thead>
				<tbody>
					@foreach($apontamentos as $a)
					<tr>
						<td><strong>{{ $a->produto->nome ?? 'Produto removido' }}</strong></td>
						<td>{{ $a->quantidade }}</td>
						<td>{{ $a->created_at ? \Carbon\Carbon::parse($a->created_at)->format('d/m/Y H:i') : '--' }}</td>
						<td>{{ $a->usuario->nome ?? '--' }}</td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
		@else
		<div class="ap-empty">
			<i class="la la-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
			Nenhum apontamento registrado ainda.
		</div>
		@endif
	</div>

</div>

@endsection
