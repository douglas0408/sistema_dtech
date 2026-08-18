@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container @if(getenv('ANIMACAO')) animate__animated @endif animate__backInLeft">

		<div class="card card-custom gutter-b">
			<div class="card-header">
				<div class="card-title">
					<h3 class="card-label">Tabela IBPT — De Olho no Imposto</h3>
				</div>
			</div>
			<div class="card-body">
				@if(!empty($catalogo['ok']))
					<div class="alert alert-light-primary">
						<strong>Versão disponível na nuvem:</strong>
						{{ $catalogo['versao'] ?? '' }} (ano {{ $catalogo['ano'] ?? '' }})
						<span class="text-muted">— importação automática, sem baixar CSV</span>
					</div>
				@else
					<div class="alert alert-warning">
						Não foi possível consultar o catálogo online agora.
						{{ is_array($catalogo['erro'] ?? null) ? '' : ($catalogo['erro'] ?? '') }}
						Você ainda pode usar a importação manual por CSV.
					</div>
				@endif

				<div class="row align-items-end mb-4">
					<div class="col-md-3 col-sm-6 mb-2">
						<form method="post" action="/ibpt/importar-auto" id="form-auto-uf">
							@csrf
							<label class="font-weight-bold">Atualizar uma UF automaticamente</label>
							<select name="uf" class="form-control custom-select" required>
								<option value="">Selecione a UF</option>
								@foreach($estados as $uf)
									<option value="{{ $uf }}" @if(!empty($ufPadrao) && $ufPadrao === $uf) selected @endif>{{ $uf }}</option>
								@endforeach
							</select>
							@if(!empty($catalogo['ok']))
								<input type="hidden" name="versao" value="{{ $catalogo['versao'] ?? '' }}">
								<input type="hidden" name="ano" value="{{ $catalogo['ano'] ?? '' }}">
							@endif
							<button type="submit" class="btn btn-success btn-block mt-2 font-weight-bold">
								<i class="la la-cloud-download"></i> Importar automaticamente
							</button>
						</form>
					</div>
					<div class="col-md-3 col-sm-6 mb-2">
						<form method="post" action="/ibpt/importar-todas" onsubmit="return confirm('Isso importa as 27 UFs e pode demorar alguns minutos. Continuar?');">
							@csrf
							@if(!empty($catalogo['ok']))
								<input type="hidden" name="versao" value="{{ $catalogo['versao'] ?? '' }}">
								<input type="hidden" name="ano" value="{{ $catalogo['ano'] ?? '' }}">
							@endif
							<label class="font-weight-bold">Todas as UFs</label>
							<button type="submit" class="btn btn-warning btn-block font-weight-bold">
								<i class="la la-sync"></i> Atualizar todas (27 UFs)
							</button>
						</form>
					</div>
					<div class="col-md-3 col-sm-6 mb-2">
						<label class="font-weight-bold">Importação manual</label>
						<a href="/ibpt/new" class="btn btn-secondary btn-block">
							<i class="la la-file-csv"></i> Enviar CSV (opcional)
						</a>
					</div>
				</div>

				<div class="table-responsive">
					<table class="table table-bordered table-hover">
						<thead>
							<tr>
								<th>UF</th>
								<th>Versão</th>
								<th>Itens</th>
								<th style="width:220px">Ações</th>
							</tr>
						</thead>
						<tbody>
							@forelse($ibtes as $i)
							<tr>
								<td><strong>{{ $i->uf }}</strong></td>
								<td>{{ $i->versao }}</td>
								<td>{{ $i->itens()->count() }}</td>
								<td>
									<a href="/ibpt/ver/{{ $i->id }}" class="btn btn-sm btn-info">Ver</a>
									<form method="post" action="/ibpt/importar-auto" style="display:inline">
										@csrf
										<input type="hidden" name="uf" value="{{ $i->uf }}">
										@if(!empty($catalogo['ok']))
											<input type="hidden" name="versao" value="{{ $catalogo['versao'] ?? '' }}">
											<input type="hidden" name="ano" value="{{ $catalogo['ano'] ?? '' }}">
										@endif
										<button type="submit" class="btn btn-sm btn-success">Atualizar auto</button>
									</form>
									<a href="/ibpt/refresh/{{ $i->id }}" class="btn btn-sm btn-secondary">CSV</a>
								</td>
							</tr>
							@empty
							<tr>
								<td colspan="4">Nenhuma tabela importada. Use <strong>Importar automaticamente</strong> acima.</td>
							</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
