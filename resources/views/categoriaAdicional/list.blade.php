@extends('default.layout')
@section('content')

<style>
.ca-page{max-width:960px;margin:0 auto;}
.ca-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;box-shadow:0 6px 20px rgba(27,29,41,.05);margin-bottom:18px;overflow:hidden;}
.ca-card .hd{padding:14px 18px;border-bottom:1px solid #E4E8F0;display:flex;align-items:center;justify-content:space-between;gap:10px;background:#F8F9FC;flex-wrap:wrap;}
.ca-card .hd h5{margin:0;font-size:15px;font-weight:800;color:#1B1D29;}
.ca-card .bd{padding:16px 18px;}
.ca-grid{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end;}
@media(max-width:768px){.ca-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:480px){.ca-grid{grid-template-columns:1fr;}}
.ca-field label{display:block;font-size:11px;font-weight:700;color:#7E8299;margin-bottom:4px;text-transform:uppercase;}
.ca-field .form-control,.ca-field .custom-select{min-height:42px;border-radius:10px!important;border:1.5px solid #E4E8F0!important;}
.ca-check{display:flex;align-items:center;gap:8px;min-height:42px;font-size:13px;font-weight:600;color:#3F4254;}
.ca-table{width:100%;border-collapse:separate;border-spacing:0;}
.ca-table th{font-size:11px;text-transform:uppercase;color:#7E8299;padding:10px 12px;border-bottom:2px solid #E4E8F0;background:#F8F9FC;text-align:left;}
.ca-table td{padding:12px;border-bottom:1px solid #F1F3F8;vertical-align:middle;font-size:13px;}
.ca-table tr:hover td{background:#F8FBFF;}
.ca-badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700;}
.ca-badge-ok{background:#E8FFF3;color:#1BC5BD;}
.ca-badge-off{background:#F3F6F9;color:#7E8299;}
.ca-empty{text-align:center;padding:36px 16px;color:#7E8299;}
.btn-ca{border:none;border-radius:10px;padding:9px 14px;font-weight:800;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
.btn-ca-primary{background:#3699FF;color:#fff;}
.btn-ca-success{background:#0BB783;color:#fff;}
.btn-ca-light{background:#F3F6F9;color:#3F4254;}
.btn-ca-danger{background:#FFE2E5;color:#F64E60;}
.btn-ca-info{background:#E1F0FF;color:#3699FF;}
.btn-ca-sm{padding:6px 10px;font-size:12px;}
.ca-editing{background:#FFF8DD!important;}
.ca-hero{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;}
.ca-hero h3{margin:0;font-size:20px;font-weight:800;text-transform:uppercase;color:#181C32;}
.ca-hero .sub{font-size:13px;color:#7E8299;}
</style>

<div class="ca-page">

	<div class="ca-hero">
		<div>
			<h3>Categorias de adicional</h3>
			<span class="sub">Organize os complementos por grupo (ex: Bordas, Molhos, Bebidas)</span>
		</div>
		<a href="/deliveryComplemento" class="btn-ca btn-ca-info">
			<i class="la la-arrow-left"></i> Voltar aos adicionais
		</a>
	</div>

	@if(session('mensagem_sucesso'))
	<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
	@endif
	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif
	@if($errors->any())
	<div class="alert alert-danger">
		<ul class="mb-0 pl-3">
			@foreach($errors->all() as $e)
			<li>{{ $e }}</li>
			@endforeach
		</ul>
	</div>
	@endif

	<div class="ca-card">
		<div class="hd">
			<h5 id="form-title"><i class="la la-plus-circle text-success"></i> Nova categoria</h5>
			<button type="button" class="btn-ca btn-ca-light btn-ca-sm" id="btn-limpar" style="display:none;" onclick="caLimpar()">
				<i class="la la-times"></i> Cancelar edição
			</button>
		</div>
		<div class="bd">
			<form method="post" action="/categoriasAdicional/save" id="form-categoria">
				@csrf
				<input type="hidden" name="id" id="ca_id" value="{{ old('id', isset($categoria) ? $categoria->id : '') }}">
				<div class="ca-grid">
					<div class="ca-field">
						<label>Nome</label>
						<input type="text" name="nome" id="ca_nome" class="form-control" maxlength="50" required
							placeholder="Ex: Bordas, Molhos..."
							value="{{ old('nome', isset($categoria) ? $categoria->nome : '') }}">
					</div>
					<div class="ca-field">
						<label>Limite de escolha</label>
						<input type="number" name="limite_escolha" id="ca_limite" class="form-control" min="1" required
							value="{{ old('limite_escolha', isset($categoria) ? $categoria->limite_escolha : 1) }}">
					</div>
					<div class="ca-field">
						<label>Tipo</label>
						<label class="ca-check">
							<input type="checkbox" name="adicional" id="ca_adicional" value="1"
								@if(old('adicional', isset($categoria) && $categoria->adicional)) checked @endif>
							É adicional pago
						</label>
					</div>
					<div>
						<button type="submit" class="btn-ca btn-ca-primary">
							<i class="la la-check"></i> <span id="btn-txt">Cadastrar</span>
						</button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<div class="ca-card">
		<div class="hd">
			<h5><i class="la la-list"></i> Categorias cadastradas</h5>
			<span class="sub">{{ count($categorias) }} registro(s)</span>
		</div>
		<div class="bd">
			<div class="table-responsive">
				<table class="ca-table" id="tabela-categorias">
					<thead>
						<tr>
							<th>Nome</th>
							<th>Limite</th>
							<th>Tipo</th>
							<th>Adicionais</th>
							<th>Ações</th>
						</tr>
					</thead>
					<tbody>
						@forelse($categorias as $c)
						<tr class="ca-row"
							data-id="{{ $c->id }}"
							data-nome="{{ $c->nome }}"
							data-limite="{{ $c->limite_escolha }}"
							data-adicional="{{ !empty($c->adicional) ? 1 : 0 }}">
							<td><strong>{{ $c->nome }}</strong></td>
							<td>{{ $c->limite_escolha }}</td>
							<td>
								@if(!empty($c->adicional))
								<span class="ca-badge ca-badge-ok">Adicional pago</span>
								@else
								<span class="ca-badge ca-badge-off">Complemento</span>
								@endif
							</td>
							<td>{{ isset($c->adicionais) ? count($c->adicionais) : '-' }}</td>
							<td>
								<button type="button" class="btn-ca btn-ca-light btn-ca-sm" onclick="caEditar(this)">
									<i class="la la-edit"></i> Editar
								</button>
								<a href="#!" class="btn-ca btn-ca-danger btn-ca-sm"
									onclick='swal("Atenção!", "Deseja remover esta categoria?", "warning").then((sim)=>{if(sim){location.href="/categoriasAdicional/delete/{{ $c->id }}"}})'>
									<i class="la la-trash"></i>
								</a>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="5" class="ca-empty">Nenhuma categoria cadastrada. Use o formulário acima.</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>

</div>

<script>
function caLimpar(){
	$('#ca_id').val('');
	$('#ca_nome').val('');
	$('#ca_limite').val('1');
	$('#ca_adicional').prop('checked', false);
	$('#form-title').html('<i class="la la-plus-circle text-success"></i> Nova categoria');
	$('#btn-txt').text('Cadastrar');
	$('#btn-limpar').hide();
	$('.ca-row').removeClass('ca-editing');
	$('#form-categoria').attr('action', '/categoriasAdicional/save');
}
function caEditar(btn){
	var tr = $(btn).closest('tr');
	$('.ca-row').removeClass('ca-editing');
	tr.addClass('ca-editing');
	$('#ca_id').val(tr.data('id'));
	$('#ca_nome').val(tr.data('nome'));
	$('#ca_limite').val(tr.data('limite'));
	$('#ca_adicional').prop('checked', String(tr.data('adicional')) === '1');
	$('#form-title').html('<i class="la la-edit text-primary"></i> Editando: ' + tr.data('nome'));
	$('#btn-txt').text('Salvar alterações');
	$('#btn-limpar').show();
	$('#form-categoria').attr('action', '/categoriasAdicional/update');
	$('html, body').animate({scrollTop: $('#form-categoria').offset().top - 80}, 250);
	$('#ca_nome').focus();
}
@if(isset($categoria) && $categoria)
$(function(){
	$('#form-categoria').attr('action', '/categoriasAdicional/update');
	$('#form-title').html('<i class="la la-edit text-primary"></i> Editando: {{ $categoria->nome }}');
	$('#btn-txt').text('Salvar alterações');
	$('#btn-limpar').show();
});
@endif
</script>
@endsection
