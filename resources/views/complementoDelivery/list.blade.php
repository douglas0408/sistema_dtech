@extends('default.layout')
@section('content')
<style>
.cmp-page{max-width:1100px;margin:0 auto;}
.cmp-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;box-shadow:0 6px 20px rgba(27,29,41,.05);margin-bottom:18px;overflow:hidden;}
.cmp-card .hd{padding:14px 18px;border-bottom:1px solid #E4E8F0;display:flex;align-items:center;justify-content:space-between;gap:10px;background:#F8F9FC;}
.cmp-card .hd h5{margin:0;font-size:15px;font-weight:800;color:#1B1D29;}
.cmp-card .bd{padding:16px 18px;}
.cmp-grid{display:grid;grid-template-columns:2fr 1.2fr 1fr .7fr .7fr auto;gap:10px;align-items:end;}
@media(max-width:900px){.cmp-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:560px){.cmp-grid{grid-template-columns:1fr;}}
.cmp-field label{display:block;font-size:11px;font-weight:700;color:#7E8299;margin-bottom:4px;text-transform:uppercase;}
.cmp-field .form-control,.cmp-field .custom-select{min-height:42px;border-radius:10px!important;border:1.5px solid #E4E8F0!important;}
.cmp-actions{display:flex;gap:8px;flex-wrap:wrap;}
.cmp-toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:12px;}
.cmp-toolbar input,.cmp-toolbar select{min-height:40px;border-radius:10px;border:1.5px solid #E4E8F0;padding:6px 12px;}
.cmp-table{width:100%;border-collapse:separate;border-spacing:0;}
.cmp-table th{font-size:11px;text-transform:uppercase;color:#7E8299;padding:10px 12px;border-bottom:2px solid #E4E8F0;background:#F8F9FC;text-align:left;}
.cmp-table td{padding:12px;border-bottom:1px solid #F1F3F8;vertical-align:middle;font-size:13px;}
.cmp-table tr:hover td{background:#F8FBFF;}
.cmp-badge{display:inline-block;padding:3px 10px;border-radius:999px;background:#E1F0FF;color:#3699FF;font-size:11px;font-weight:700;}
.cmp-val{font-weight:800;color:#F64E60;}
.cmp-empty{text-align:center;padding:36px 16px;color:#7E8299;}
.btn-cmp{border:none;border-radius:10px;padding:9px 14px;font-weight:800;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
.btn-cmp-primary{background:#3699FF;color:#fff;}
.btn-cmp-success{background:#0BB783;color:#fff;}
.btn-cmp-light{background:#F3F6F9;color:#3F4254;}
.btn-cmp-danger{background:#FFE2E5;color:#F64E60;}
.btn-cmp-sm{padding:6px 10px;font-size:12px;}
.cmp-editing{background:#FFF8DD!important;}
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

			<div class="cmp-card">
				<div class="hd">
					<h5 id="form-title"><i class="la la-plus-circle text-success"></i> Novo adicional</h5>
					<button type="button" class="btn-cmp btn-cmp-light btn-cmp-sm" id="btn-limpar" style="display:none;" onclick="cmpLimparForm()">
						<i class="la la-times"></i> Cancelar edição
					</button>
				</div>
				<div class="bd">
					<form method="post" action="/deliveryComplemento/save" id="form-complemento">
						@csrf
						<input type="hidden" name="id" id="cmp_id" value="">
						<div class="cmp-grid">
							<div class="cmp-field">
								<label>Nome *</label>
								<input type="text" name="nome" id="cmp_nome" class="form-control" placeholder="Ex: Bacon extra" required maxlength="50" value="{{ old('nome') }}">
								@if($errors->has('nome'))
								<small class="text-danger">{{ $errors->first('nome') }}</small>
								@endif
							</div>
							<div class="cmp-field">
								<label>Categoria *</label>
								<select name="categoria_id" id="cmp_categoria" class="custom-select form-control" required>
									<option value="">Selecione</option>
									@foreach($categorias as $c)
									<option value="{{ $c->id }}" @if(old('categoria_id')==$c->id) selected @endif>{{ $c->nome }}</option>
									@endforeach
								</select>
								@if($errors->has('categoria_id'))
								<small class="text-danger">{{ $errors->first('categoria_id') }}</small>
								@endif
							</div>
							<div class="cmp-field">
								<label>Valor (R$)</label>
								<input type="text" name="valor" id="cmp_valor" class="form-control" placeholder="0,00" value="{{ old('valor', '0') }}">
							</div>
							<div class="cmp-field">
								<label>Qtd. mínima</label>
								<input type="number" name="quantidade_minima" id="cmp_min" class="form-control" min="0" value="{{ old('quantidade_minima', 0) }}">
							</div>
							<div class="cmp-field">
								<label>Qtd. máxima</label>
								<input type="number" name="quantidade_maxima" id="cmp_max" class="form-control" min="1" value="{{ old('quantidade_maxima', 10) }}">
							</div>
							<div class="cmp-actions">
								<button type="submit" class="btn-cmp btn-cmp-success" id="btn-salvar">
									<i class="la la-check"></i> <span id="btn-salvar-txt">Cadastrar</span>
								</button>
							</div>
						</div>
						@if(count($categorias)==0)
						<p class="text-warning mt-3 mb-0" style="font-size:13px;">
							Nenhuma categoria de adicional cadastrada.
							<a href="/categoriasAdicional" target="_blank">Cadastre uma categoria</a> antes.
						</p>
						@endif
					</form>
				</div>
			</div>

			<div class="cmp-card">
				<div class="hd">
					<h5><i class="la la-list text-primary"></i> Adicionais cadastrados ({{ count($complementos) }})</h5>
				</div>
				<div class="bd">
					<div class="cmp-toolbar">
						<input type="search" id="filtro-nome" placeholder="Buscar por nome..." style="flex:1;min-width:180px;">
						<select id="filtro-categoria" style="min-width:180px;">
							<option value="">Todas as categorias</option>
							@foreach($categorias as $c)
							<option value="{{ $c->id }}">{{ $c->nome }}</option>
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
									<th>Mín</th>
									<th>Máx</th>
									<th style="width:140px;">Ações</th>
								</tr>
							</thead>
							<tbody>
								@forelse($complementos as $c)
								<tr class="cmp-row"
									data-id="{{ $c->id }}"
									data-nome="{{ $c->nome }}"
									data-categoria="{{ $c->categoria_id }}"
									data-valor="{{ number_format($c->valor, 2, ',', '.') }}"
									data-min="{{ $c->quantidade_minima ?? 0 }}"
									data-max="{{ $c->quantidade_maxima ?? 10 }}"
									data-catnome="{{ $c->categoria->nome ?? '' }}">
									<td><strong>{{ $c->nome }}</strong></td>
									<td><span class="cmp-badge">{{ $c->categoria->nome ?? '—' }}</span></td>
									<td class="cmp-val">R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
									<td>{{ $c->quantidade_minima ?? 0 }}</td>
									<td>{{ $c->quantidade_maxima ?? 10 }}</td>
									<td>
										<button type="button" class="btn-cmp btn-cmp-primary btn-cmp-sm" onclick="cmpEditar(this)">
											<i class="la la-edit"></i> Editar
										</button>
										<a href="/deliveryComplemento/delete/{{ $c->id }}" class="btn-cmp btn-cmp-danger btn-cmp-sm"
											onclick="return confirm('Remover o adicional {{ $c->nome }}?');">
											<i class="la la-trash"></i>
										</a>
									</td>
								</tr>
								@empty
								<tr>
									<td colspan="6" class="cmp-empty">Nenhum adicional cadastrado ainda. Use o formulário acima.</td>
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

<script>
function cmpLimparForm(){
	$('#cmp_id').val('');
	$('#cmp_nome').val('');
	$('#cmp_categoria').val('');
	$('#cmp_valor').val('0');
	$('#cmp_min').val('0');
	$('#cmp_max').val('10');
	$('#form-title').html('<i class="la la-plus-circle text-success"></i> Novo adicional');
	$('#btn-salvar-txt').text('Cadastrar');
	$('#btn-limpar').hide();
	$('.cmp-row').removeClass('cmp-editing');
	$('#form-complemento').attr('action', '/deliveryComplemento/save');
}
function cmpEditar(btn){
	var tr = $(btn).closest('tr');
	$('.cmp-row').removeClass('cmp-editing');
	tr.addClass('cmp-editing');
	$('#cmp_id').val(tr.data('id'));
	$('#cmp_nome').val(tr.data('nome'));
	$('#cmp_categoria').val(String(tr.data('categoria')));
	$('#cmp_valor').val(tr.data('valor'));
	$('#cmp_min').val(tr.data('min'));
	$('#cmp_max').val(tr.data('max'));
	$('#form-title').html('<i class="la la-edit text-primary"></i> Editando: ' + tr.data('nome'));
	$('#btn-salvar-txt').text('Salvar alterações');
	$('#btn-limpar').show();
	$('#form-complemento').attr('action', '/deliveryComplemento/update');
	$('html, body').animate({scrollTop: $('#form-complemento').offset().top - 80}, 250);
	$('#cmp_nome').focus();
}
function cmpFiltrar(){
	var nome = ($('#filtro-nome').val()||'').toLowerCase();
	var cat = $('#filtro-categoria').val()||'';
	$('#tabela-complementos tbody tr.cmp-row').each(function(){
		var okNome = !nome || String($(this).data('nome')).toLowerCase().indexOf(nome) >= 0;
		var okCat = !cat || String($(this).data('categoria')) === String(cat);
		$(this).toggle(okNome && okCat);
	});
}
$(function(){
	$('#filtro-nome').on('keyup', cmpFiltrar);
	$('#filtro-categoria').on('change', cmpFiltrar);
});
</script>
@endsection
