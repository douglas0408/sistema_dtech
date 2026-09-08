@extends('default.layout')
@section('content')
<style>
.cm-wrap{max-width:1100px;margin:0 auto;padding-bottom:40px;}
.cm-title{font-weight:800;font-size:22px;color:#1a1a2e;margin:0 0 4px;}
.cm-sub{color:#7E8299;font-weight:600;font-size:13px;margin-bottom:18px;}
.cm-card{background:#fff;border:1.5px solid #E4E8F0;border-radius:16px;padding:18px 18px 14px;margin-bottom:16px;box-shadow:0 2px 12px rgba(26,26,46,.04);}
.cm-card h4{font-weight:800;font-size:15px;color:#1a1a2e;margin:0 0 14px;display:flex;align-items:center;gap:8px;}
.cm-card h4 .num{background:#3699FF;color:#fff;width:24px;height:24px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;}
.cm-info{display:none;background:#F8F9FC;border-radius:12px;padding:12px 14px;margin-top:12px;font-size:13px;font-weight:600;color:#3F4254;}
.cm-info strong{color:#1a1a2e;}
.cm-row-add{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;}
.cm-row-add .fg{flex:1;min-width:140px;}
.cm-row-add label{font-weight:700;font-size:12px;color:#7E8299;margin-bottom:4px;display:block;}
.cm-table{width:100%;border-collapse:separate;border-spacing:0;margin-top:12px;}
.cm-table th{background:#F8F9FC;font-size:11px;font-weight:800;color:#7E8299;text-transform:uppercase;padding:10px 12px;border-bottom:1px solid #EEF1F6;}
.cm-table td{padding:10px 12px;border-bottom:1px solid #F1F3F8;font-weight:600;font-size:13px;color:#1a1a2e;}
.cm-table tr:last-child td{border-bottom:0;}
.cm-empty{text-align:center;padding:18px;color:#A1A5B7;font-weight:600;font-size:13px;}
.cm-total-box{background:linear-gradient(135deg,#1a1a2e,#2d2d4a);color:#fff;border-radius:14px;padding:16px 18px;}
.cm-total-box .lbl{font-size:12px;opacity:.8;font-weight:600;}
.cm-total-box .val{font-size:26px;font-weight:800;letter-spacing:.3px;}
.cm-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;}
.cm-actions .btn{border-radius:12px;font-weight:800;padding:12px 18px;}
.btn-cm-add{border-radius:12px;font-weight:800;min-height:42px;}
#last-purchase{display:none;background:#FFF8DD;border:1px solid #FFE8A3;border-radius:10px;padding:10px 12px;margin-top:10px;font-size:12px;font-weight:600;color:#7A5C00;}
#preloader2{display:none;}
@media(max-width:768px){
	.cm-row-add .fg{min-width:100%;}
}
</style>

<div class="row" id="anime" style="display:none;"></div>
<div class="row" id="content" style="display:block;">
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container cm-wrap">

	<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:10px;margin-bottom:8px;">
		<div>
			<h1 class="cm-title">Entrada de compra</h1>
			<p class="cm-sub">Fornecedor → produtos → forma de pagamento → finalizar</p>
		</div>
		<a href="/compras" class="btn btn-light-primary font-weight-bold" style="border-radius:12px;"><i class="la la-list"></i> Ver compras</a>
	</div>

	{{-- 1. Fornecedor --}}
	<div class="cm-card">
		<h4><span class="num">1</span> Fornecedor</h4>
		<div class="d-flex flex-wrap align-items-end" style="gap:10px;">
			<div style="flex:1;min-width:240px;">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">Selecione na lista</label>
				<select class="form-control select2 fornecedor" id="kt_select2_1" name="fornecedor" style="width:100%;">
					<option value="--">Selecione o fornecedor</option>
					@foreach($fornecedores as $f)
					<option value="{{$f->id}}">{{$f->razao_social}} ({{$f->cpf_cnpj}})</option>
					@endforeach
				</select>
			</div>
			<button type="button" class="btn btn-success btn-cm-add" id="btn-novo-fornecedor" onclick="return window.abrirModalNovoFornecedor && window.abrirModalNovoFornecedor(event)">
				<i class="la la-plus"></i> Novo fornecedor
			</button>
		</div>
		<div class="cm-info" id="fornecedor">
			<div class="row">
				<div class="col-md-6">
					<div>Razão social: <strong id="razao_social">--</strong></div>
					<div>Fantasia: <strong id="nome_fantasia">--</strong></div>
					<div>Endereço: <strong id="logradouro">--</strong>, <strong id="numero">--</strong></div>
				</div>
				<div class="col-md-6">
					<div>CPF/CNPJ: <strong id="cnpj">--</strong></div>
					<div>IE/RG: <strong id="ie">--</strong></div>
					<div>Fone: <strong id="fone">--</strong></div>
					<div>Cidade: <strong id="cidade">--</strong></div>
				</div>
			</div>
		</div>
	</div>

	{{-- 2. Produtos --}}
	<div class="cm-card">
		<h4><span class="num">2</span> Produtos da entrada</h4>
		<div class="cm-row-add">
			<div class="fg" style="flex:2;min-width:220px;">
				<label>Produto</label>
				<select class="form-control select2 produto" id="kt_select2_2" name="produto" style="width:100%;">
					<option value="">Selecione...</option>
					@foreach($produtos as $p)
					<option value="{{$p->id}}-{{$p->nome}}">{{$p->id}} — {{$p->nome}}</option>
					@endforeach
				</select>
			</div>
			<div class="fg" style="max-width:120px;">
				<label>Qtd</label>
				<input type="text" class="form-control" id="quantidade" value="1" placeholder="1">
			</div>
			<div class="fg" style="max-width:140px;">
				<label>Valor unit.</label>
				<input type="text" class="form-control" id="valor" value="0" placeholder="0,00">
			</div>
			<div class="fg" style="max-width:140px;">
				<label>Subtotal</label>
				<input type="text" class="form-control" id="subtotal" value="0" readonly>
			</div>
			<div class="fg" style="flex:0;">
				<label>&nbsp;</label>
				<button type="button" class="btn btn-primary btn-cm-add" id="addProd"><i class="la la-plus"></i> Adicionar</button>
			</div>
		</div>
		<div id="last-purchase">
			Última compra: <span id="last-fornecedor"></span> · Qtd <span id="last-quantidade"></span> ·
			R$ <span id="last-valor"></span> · <span id="last-data"></span>
		</div>
		<div id="preloader-last-purchase" style="display:none;" class="text-muted small mt-2">Buscando última compra...</div>

		<table class="cm-table prod datatable-bordered">
			<thead>
				<tr>
					<th>Produto</th>
					<th style="width:90px;">Qtd</th>
					<th style="width:110px;">Unit.</th>
					<th style="width:110px;">Subtotal</th>
					<th style="width:70px;"></th>
				</tr>
			</thead>
			<tbody class="datatable-body">
			</tbody>
		</table>
		<div class="cm-empty" id="cm-empty-itens">Nenhum item adicionado ainda.</div>
	</div>

	{{-- 3. Pagamento --}}
	<div class="cm-card">
		<h4><span class="num">3</span> Forma de pagamento</h4>
		<div class="row">
			<div class="form-group col-md-4">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">Como foi pago?</label>
				<select class="custom-select form-control" id="formaPagamento">
					<option value="a_vista">À vista</option>
					<option value="30_dias">30 dias</option>
					<option value="personalizado">Parcelado</option>
				</select>
			</div>
			<div class="form-group col-md-2">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">Qtd. parcelas</label>
				<input type="number" class="form-control" id="qtdParcelas" value="1" min="1" max="48" disabled>
			</div>
			<div class="form-group col-md-3">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">1º vencimento</label>
				<input type="text" class="form-control data-input" id="kt_datepicker_3" placeholder="dd/mm/aaaa">
			</div>
			<div class="form-group col-md-3">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">Valor ref. parcela</label>
				<div class="d-flex" style="gap:8px;">
					<input type="text" class="form-control" id="valor_parcela" readonly>
					<a id="add-pag" class="btn btn-light-primary font-weight-bold" style="border-radius:10px;white-space:nowrap;display:none;" title="Adicionar parcela">+</a>
				</div>
			</div>
		</div>
		<p class="cm-parcela-hint" style="display:none;font-size:12px;font-weight:600;color:#7E8299;margin:-4px 0 10px;">
			Altere a quantidade de parcelas para recalcular automaticamente. Se mudar o valor de uma parcela, a diferença é distribuída nas outras.
		</p>
		<div id="cm-fatura-info" style="font-size:12px;font-weight:700;margin-bottom:8px;"></div>

		<table class="cm-table fatura datatable-bordered">
			<thead>
				<tr>
					<th style="width:50px;">#</th>
					<th>Vencimento</th>
					<th>Valor</th>
					<th style="width:70px;"></th>
				</tr>
			</thead>
			<tbody class="datatable-body">
			</tbody>
		</table>

		<div class="row" style="margin-top:14px;">
			<div class="col-md-4 mb-3">
				<div class="cm-total-box">
					<div class="lbl">Total da compra</div>
					<div class="val">R$ <strong id="total">0,00</strong></div>
				</div>
			</div>
			<div class="col-md-4">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">Desconto</label>
				<input type="text" class="form-control" id="desconto" value="0" placeholder="0,00">
			</div>
			<div class="col-md-4">
				<label style="font-weight:700;font-size:12px;color:#7E8299;">Observação</label>
				<input type="text" class="form-control" id="obs" placeholder="Opcional">
			</div>
		</div>

		<div class="cm-actions">
			<button type="button" class="btn btn-success flex-grow-1 disabled" id="salvar-venda" onclick="salvarCompra()">
				<i class="la la-check"></i> Finalizar entrada
			</button>
		</div>
		<div id="preloader2" class="text-center mt-2"><i class="fa fa-spinner fa-spin"></i> Salvando...</div>
	</div>

	<input type="hidden" id="_token" value="{{ csrf_token() }}">
</div>
</div>
</div>

{{-- Modal cadastro rápido de fornecedor --}}
<div class="modal fade" id="modal-novo-fornecedor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius:14px;">
      <div class="modal-header">
        <h5 class="modal-title" style="font-weight:800;">Cadastrar fornecedor</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="form-group col-md-5">
            <label>CNPJ</label>
            <div class="input-group">
              <input type="text" class="form-control" id="mf_cnpj" placeholder="00.000.000/0000-00">
              <div class="input-group-append">
                <button type="button" class="btn btn-light-primary" id="mf_btn_cnpj">Buscar CNPJ</button>
              </div>
            </div>
          </div>
          <div class="form-group col-md-3">
            <label>UF</label>
            <select class="form-control" id="mf_uf">
              @foreach(($estados ?? []) as $uf)
              <option value="{{$uf}}" @if($uf==='SC') selected @endif>{{$uf}}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-4">
            <label>IE / RG</label>
            <input type="text" class="form-control" id="mf_ie">
          </div>
          <div class="form-group col-md-6">
            <label>Razão social *</label>
            <input type="text" class="form-control" id="mf_razao" required>
          </div>
          <div class="form-group col-md-6">
            <label>Nome fantasia *</label>
            <input type="text" class="form-control" id="mf_fantasia" required>
          </div>
          <div class="form-group col-md-3">
            <label>CEP</label>
            <div class="input-group">
              <input type="text" class="form-control" id="mf_cep" maxlength="9">
              <div class="input-group-append">
                <button type="button" class="btn btn-light-info" id="mf_btn_cep">CEP</button>
              </div>
            </div>
          </div>
          <div class="form-group col-md-6">
            <label>Rua *</label>
            <input type="text" class="form-control" id="mf_rua" required>
          </div>
          <div class="form-group col-md-3">
            <label>Número *</label>
            <input type="text" class="form-control" id="mf_numero" required>
          </div>
          <div class="form-group col-md-4">
            <label>Bairro *</label>
            <input type="text" class="form-control" id="mf_bairro" required>
          </div>
          <div class="form-group col-md-8">
            <label>Cidade *</label>
            <select class="form-control" id="mf_cidade" style="width:100%;">
              <option value="">Selecione...</option>
              @foreach(($cidades ?? []) as $c)
              <option value="{{$c->id}}" data-uf="{{$c->uf}}">{{$c->nome}} ({{$c->uf}})</option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-4">
            <label>Telefone</label>
            <input type="text" class="form-control" id="mf_tel">
          </div>
          <div class="form-group col-md-4">
            <label>Celular</label>
            <input type="text" class="form-control" id="mf_cel">
          </div>
          <div class="form-group col-md-4">
            <label>E-mail</label>
            <input type="email" class="form-control" id="mf_email">
          </div>
        </div>
        <div id="mf_erro" class="text-danger font-weight-bold" style="display:none;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" id="mf_salvar"><i class="la la-check"></i> Salvar e selecionar</button>
      </div>
    </div>
  </div>
</div>

@endsection
