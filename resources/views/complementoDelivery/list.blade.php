@extends('default.layout')
@section('content')
<style>
.cmp-page{max-width:1100px;margin:0 auto;}
.cmp-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;box-shadow:0 6px 20px rgba(27,29,41,.05);margin-bottom:18px;overflow:hidden;}
.cmp-card .hd{padding:14px 18px;border-bottom:1px solid #E4E8F0;display:flex;align-items:center;justify-content:space-between;gap:10px;background:#F8F9FC;}
.cmp-card .hd h5{margin:0;font-size:15px;font-weight:800;color:#1B1D29;}
.cmp-card .bd{padding:16px 18px;}
.cmp-grid{display:grid;grid-template-columns:2fr 1.2fr 1fr auto;gap:10px;align-items:end;}
@media(max-width:900px){.cmp-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:560px){.cmp-grid{grid-template-columns:1fr;}}
.cmp-field label{display:block;font-size:11px;font-weight:700;color:#7E8299;margin-bottom:4px;text-transform:uppercase;}
.cmp-field .form-control,.cmp-field .custom-select{min-height:42px;border-radius:10px!important;border:1.5px solid #E4E8F0!important;}
.cmp-actions{display:flex;gap:8px;flex-wrap:wrap;}
.cmp-toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:12px;}
.cmp-toolbar input,.cmp-toolbar select{min-height:40px;border-radius:10px;border:1.5px solid #E4E8F0;padding:6px 12px;}
.cmp-table{width:100%;border-collapse:separate;border-spacing:0;}
.cmp-table th{font-size:11px;text-transform:uppercase;color:#7E8299;padding:10px 12px;border-bottom:2px solid #E4E8F0;background:#F8F9FC;text-align:left;}
.cmp-table td{padding:10px 12px;border-bottom:1px solid #F1F3F8;vertical-align:middle;font-size:13px;}
.cmp-table tr:hover td{background:#F8FBFF;}
.cmp-badge{display:inline-block;padding:3px 10px;border-radius:999px;background:#E1F0FF;color:#3699FF;font-size:11px;font-weight:700;}
.cmp-val{font-weight:800;color:#F64E60;}
.cmp-empty{text-align:center;padding:36px 16px;color:#7E8299;}
.btn-cmp{border:none;border-radius:10px;padding:9px 14px;font-weight:800;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
.btn-cmp-primary{background:#3699FF;color:#fff;}
.btn-cmp-success{background:#0BB783;color:#fff;}
.btn-cmp-light{background:#F3F6F9;color:#3F4254;}
.btn-cmp-danger{background:#FFE2E5;color:#F64E60;}
.btn-cmp-sm{padding:6px 10px;font-size:12px;}
.cmp-editing{background:#FFF8DD!important;}
.cmp-hint{font-size:12px;color:#7E8299;margin:0 0 10px;}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">
		<div class="cmp-page">
			@if(session('mensagem_sucesso'))
			<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
			@endif
			@if(session('mensagem_erro'))
			<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
			@endif

			{{-- Formulario cadastro / edicao completa --}}
			<div class="cmp-card">
				<div class="hd">
					<h5 id="form-title"><i class="la la-plus-circle text-success"></i> Novo ingrediente</h5>
					
				</div>
				<div class="bd">
					<form method="post" action="/deliveryComplemento/save" id="form-complemento">
						@csrf
						<input type="hidden" name="id" id="cmp_id" value="">
						<div class="cmp-grid">
							<div class="cmp-field">
								<label>Nome</label>
								<input type="text" name="nome" id="cmp_nome" class="form-control" placeholder="Ex: Bacon extra ou Alface" required maxlength="50" value="{{ old('nome') }}">
							</div>
							<div class="cmp-field">
								<label>Categoria</label>
								<select name="categoria_id" id="cmp_categoria" class="custom-select form-control" required>
									<option value="">Selecione...</option>
									@foreach($categorias as $cat)
									<option value="{{ $cat->id }}" @if(old('categoria_id')==$cat->id) selected @endif>{{ $cat->nome }}</option>
									@endforeach
								</select>
							</div>
							<div class="cmp-field">
								<label>Valor (R$)</label>
								<input type="text" name="valor" id="cmp_valor" class="form-control" placeholder="0,00" value="{{ old('valor', '0') }}">
							</div>
							<div class="cmp-actions">
								<button type="submit" class="btn-cmp btn-cmp-success" id="btn-salvar">
									<i class="la la-check"></i> <span >Cadastrar
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>

			{{-- Lista --}}
			<div class="cmp-card">
				<div class="hd">
					<h5><i class="la la-list"></i> Adicionais cadastrados</h5>
				</div>
				<div class="bd">
					
					<div class="cmp-toolbar">
						<input type="search" id="filtro-nome" placeholder="Buscar por nome..." style="flex:1;min-width:180px;">
						<select id="filtro-categoria" style="min-width:180px;">
							<option value="">Todas as categorias</option>
							@foreach($categorias as $cat)
							<option value="{{ $cat->id }}">{{ $cat->nome }}</option>
							@endforeach
						</select>
					</div>
					<div style="overflow-x:auto;">
						<table class="cmp-table" id="tabela-complementos">
							<thead>
								<tr>
									<th>Nome</th>
									<th>Categoria</th>
									<th>Valor</th>
									<th>Ações</th>
								</tr>
							</thead>
							<tbody>
								@forelse($complementos as $c)
								<tr class="cmp-row"
									data-id="{{ $c->id }}"
									data-nome="{{ $c->nome }}"
									data-categoria="{{ $c->categoria_id }}"
									data-valor="{{ number_format($c->valor, 2, ',', '.') }}">
									<td><strong>{{ $c->nome }}</strong></td>
									<td><span class="cmp-badge">{{ optional($c->categoria)->nome ?? '—' }}</span></td>
									<td class="cmp-val">R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
									<td>
										<a href="/deliveryComplemento/delete/{{ $c->id }}" class="btn-cmp btn-cmp-danger btn-cmp-sm"
											onclick="return confirm('Remover o ingrediente \'{{ addslashes($c->nome) }}\'?');">
											<i class="la la-trash"></i> Excluir
										</a>
									</td>
								</tr>
								@empty
								<tr>
									<td colspan="4" class="cmp-empty">Nenhum ingrediente cadastrado ainda. Use o formulário acima.</td>
								</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

@endsection
