@extends('default.layout')
@section('content')

<style type="text/css">
	.modal-body-grade{
		height: 70vh;
		overflow-y: auto;
	}
	.section-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		padding: 24px;
		margin-bottom: 24px;
	}
	.section-title {
		font-size: 15px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.8px;
		color: #181C32;
		margin-bottom: 20px;
		padding-bottom: 10px;
		border-bottom: 2px solid #3699FF;
	}
	.form-group label {
		font-weight: 600;
		font-size: 13px;
		color: #3F4254;
		text-transform: uppercase;
		letter-spacing: 0.3px;
	}
	.form-control, .custom-select {
		border: 1.5px solid #B5B5C3 !important;
		border-radius: 8px !important;
		height: 42px;
		font-size: 14px;
	}
	.form-control:focus, .custom-select:focus {
		border-color: #3699FF !important;
		box-shadow: 0 0 0 3px rgba(54,153,255,0.15) !important;
	}
	/* Textareas grandes do Delivery - tamanho original */
	.textarea-grande {
		width: 800px !important;
		height: 400px !important;
		min-height: 400px !important;
		max-width: 100%;
		display: block;
		margin: 0 auto;
	}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container">

		<form method="post" action="{{{ isset($produto) ? '/produtos/update': '/produtos/save' }}}" enctype="multipart/form-data">
			<input type="hidden" name="id" value="{{{ isset($produto) ? $produto->id : 0 }}}">
			@csrf

			<div class="d-flex justify-content-between align-items-center mb-4">
				<div>
					<h3 class="font-weight-bold mb-1" style="font-size: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
						{{ isset($produto) ? 'EDITAR' : 'NOVO' }} PRODUTO
					</h3>
					<small class="text-danger">CAMPOS COM (*) SÃO OBRIGATÓRIOS</small>
				</div>
			</div>

			{{-- ==================== DADOS PRINCIPAIS ==================== --}}
			<div class="section-card">
				<div class="section-title">Dados Principais</div>

				<div class="row">
					<div class="form-group validated col-sm-9 col-lg-9">
						<label>Nome *</label>
						<input type="text" class="form-control @if($errors->has('nome')) is-invalid @endif" name="nome" value="{{{ isset($produto) ? $produto->nome : old('nome') }}}">
						@if($errors->has('nome'))
						<div class="invalid-feedback">{{ $errors->first('nome') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>REFERÊNCIA / CÓDIGO INTERNO</label>
						<input type="text" class="form-control @if($errors->has('referencia')) is-invalid @endif" name="referencia" value="{{{ isset($produto) ? $produto->referencia : old('referencia') }}}">
						@if($errors->has('referencia'))
						<div class="invalid-feedback">{{ $errors->first('referencia') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Valor de Venda *</label>
						<input type="text" id="valor_venda" class="form-control @if($errors->has('valor_venda')) is-invalid @endif money" name="valor_venda" value="{{{ isset($produto) ? $produto->valor_venda : old('valor_venda') }}}">
						@if($errors->has('valor_venda'))
						<div class="invalid-feedback">{{ $errors->first('valor_venda') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Valor de Compra *</label>
						<input type="text" id="valor_compra" class="form-control @if($errors->has('valor_compra')) is-invalid @endif money" name="valor_compra" value="{{{ isset($produto) ? $produto->valor_compra : old('valor_compra') }}}">
						@if($errors->has('valor_compra'))
						<div class="invalid-feedback">{{ $errors->first('valor_compra') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Valor Livre</label><br>
						<span class="switch switch-outline switch-primary">
							<label>
								<input value="true" @if(isset($produto->valor_livre) && $produto->valor_livre) checked @endisset type="checkbox" name="valor_livre" id="valor_livre">
								<span></span>
							</label>
						</span>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Estoque Mínimo</label>
						<input type="text" id="estoque_minimo" class="form-control @if($errors->has('estoque_minimo')) is-invalid @endif" name="estoque_minimo" value="{{{ isset($produto) ? $produto->estoque_minimo : old('estoque_minimo') }}}">
						@if($errors->has('estoque_minimo'))
						<div class="invalid-feedback">{{ $errors->first('estoque_minimo') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Gerenciar Estoque</label><br>
						<span class="switch switch-outline switch-primary">
							<label>
								<input value="true" @if(isset($produto) && $produto->gerenciar_estoque) checked @endisset type="checkbox" name="gerenciar_estoque" id="gerenciar_estoque">
								<span></span>
							</label>
						</span>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Tipo Grade</label><br>
						<span class="switch switch-outline switch-info">
							<label>
								<input @if(old('grade')) checked @endif class="grade" type="checkbox" name="grade">
								<span></span>
							</label>
						</span>
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Categoria</label>
						<select class="form-control custom-select" name="categoria_id">
							@foreach($categorias as $cat)
							<option value="{{$cat->id}}" @isset($produto) @if($cat->id == $produto->categoria_id) selected @endif @endisset>{{$cat->nome}}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Cor</label>
						<select class="form-control select2" id="kt_select2_2" name="cor">
							<option value="--">--</option>
							<option value="Preto">Preto</option>
							<option value="Branco">Branco</option>
							<option value="Dourado">Dourado</option>
							<option value="Vermelho">Vermelho</option>
							<option value="Azul">Azul</option>
							<option value="Rosa">Rosa</option>
						</select>
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Alerta de Venc. (Dias)</label>
						<input type="text" id="alerta_vencimento" class="form-control @if($errors->has('alerta_vencimento')) is-invalid @endif" name="alerta_vencimento" value="{{{ isset($produto) ? $produto->alerta_vencimento : old('alerta_vencimento') }}}">
						@if($errors->has('alerta_vencimento'))
						<div class="invalid-feedback">{{ $errors->first('alerta_vencimento') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Tela de Pedido (Opcional)</label>
						<select class="custom-select form-control" id="tela_id" name="tela_id">
							<option value="null">--</option>
							@foreach($telas as $t)
							<option value="{{$t->id}}" @isset($produto) @if($t->id == $produto->tela_id) selected @endif @endisset>{{$t->nome}}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Unidade de Compra *</label>
						<select class="custom-select form-control" id="unidade_compra" name="unidade_compra">
							@foreach($unidadesDeMedida as $u)
							<option @if(isset($produto)) @if($u==$produto->unidade_compra) selected @endif @else @if($u == 'UNID') selected @endif @endif value="{{$u}}">{{$u}}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group validated col-sm-4 col-lg-4" id="conversao" style="display: none">
						<label>Conversão Unitária</label>
						<input type="text" class="form-control @if($errors->has('conversao_unitaria')) is-invalid @endif" name="conversao_unitaria" value="{{{ isset($produto->conversao_unitaria) ? $produto->conversao_unitaria : old('conversao_unitaria') }}}">
						@if($errors->has('conversao_unitaria'))
						<div class="invalid-feedback">{{ $errors->first('conversao_unitaria') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Unidade de Venda *</label>
						<select class="custom-select form-control" id="unidade_venda" name="unidade_venda">
							@foreach($unidadesDeMedida as $u)
							<option @if(isset($produto)) @if($u==$produto->unidade_venda) selected @endif @else @if($u == 'UNID') selected @endif @endif value="{{$u}}">{{$u}}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Imagem</label>
						<div class="image-input image-input-outline" id="kt_image_1">
							<div class="image-input-wrapper" @if(!isset($produto) || $produto->imagem == '') style="background-image: url(/imgs/no_image.png)" @else style="background-image: url(/imgs_produtos/{{$produto->imagem}})" @endif></div>
							<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="Alterar imagem">
								<i class="fa fa-pencil icon-sm text-muted"></i>
								<input type="file" name="file" accept=".png, .jpg, .jpeg">
								<input type="hidden" name="profile_avatar_remove">
							</label>
							<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancelar">
								<i class="fa fa-close icon-xs text-muted"></i>
							</span>
						</div>
						<span class="form-text text-muted">.png, .jpg, .jpeg</span>
					</div>
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>Composto</label><br>
						<span class="switch switch-outline switch-success">
							<label>
								<input @if(isset($produto->composto) && $produto->composto) checked @endisset value="true" name="composto" type="checkbox">
								<span></span>
							</label>
						</span>
						<p class="text-danger mt-2" style="font-size: 12px;">*PRODUZIDO NO ESTABELECIMENTO COM OUTROS PRODUTOS JÁ CADASTRADOS. DEVERÁ SER CRIADA UMA RECEITA.</p>
					</div>
				</div>
			</div>

			{{-- ==================== DADOS FISCAIS ==================== --}}
			<div class="section-card">
				<div class="section-title">Dados Fiscais</div>

				<div class="row">
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>NCM *</label>
						<input type="text" id="ncm" class="form-control @if($errors->has('NCM')) is-invalid @endif" name="NCM" value="{{{ isset($produto->NCM) ? $produto->NCM : $tributacao->ncm_padrao }}}">
						@if($errors->has('NCM'))
						<div class="invalid-feedback">{{ $errors->first('NCM') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>CEST</label>
						<input type="text" id="cest" class="form-control @if($errors->has('CEST')) is-invalid @endif" name="CEST" value="{{{ isset($produto->CEST) ? $produto->CEST : old('CEST') }}}">
						@if($errors->has('CEST'))
						<div class="invalid-feedback">{{ $errors->first('CEST') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Código de Barras</label>
						<input type="text" id="codBarras" class="form-control @if($errors->has('codBarras')) is-invalid @endif" name="codBarras" value="{{{ isset($produto->codBarras) ? $produto->codBarras : old('codBarras') }}}">
						@if($errors->has('codBarras'))
						<div class="invalid-feedback">{{ $errors->first('codBarras') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>Identificação ANP</label>
						<select class="custom-select form-control" id="anp" name="anp">
							<option value="">--</option>
							@foreach($anps as $key => $a)
							<option value="{{$key}}" @isset($produto->codigo_anp) @if($key == $produto->codigo_anp) selected @endif @endisset>[{{$key}}] - {{$a}}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>CST/CSOSN *</label>
						<select class="custom-select form-control" name="CST_CSOSN">
							@foreach($listaCSTCSOSN as $key => $c)
							<option value="{{$key}}" @if($config !=null) @if(isset($produto)) @if($key==$produto->CST_CSOSN) selected @endif @else @if($key == $config->CST_CSOSN_padrao) selected @endif @endif @endif>{{$key}} - {{$c}}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>CST PIS *</label>
						<select class="custom-select form-control" name="CST_PIS">
							@foreach($listaCST_PIS_COFINS as $key => $c)
							<option value="{{$key}}" @if($config !=null) @if(isset($produto)) @if($key==$produto->CST_PIS) selected @endif @else @if($key == $config->CST_PIS_padrao) selected @endif @endif @endif>{{$key}} - {{$c}}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>CST COFINS *</label>
						<select class="custom-select form-control" name="CST_COFINS">
							@foreach($listaCST_PIS_COFINS as $key => $c)
							<option value="{{$key}}" @if($config !=null) @if(isset($produto)) @if($key==$produto->CST_COFINS) selected @endif @else @if($key == $config->CST_COFINS_padrao) selected @endif @endif @endif>{{$key}} - {{$c}}</option>
							@endforeach
						</select>
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-6 col-lg-6">
						<label>CST IPI *</label>
						<select class="custom-select form-control" name="CST_IPI">
							@foreach($listaCST_IPI as $key => $c)
							<option value="{{$key}}" @if($config !=null) @if(isset($produto)) @if($key==$produto->CST_IPI) selected @endif @else @if($key == $config->CST_IPI_padrao) selected @endif @endif @endif>{{$key}} - {{$c}}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>CFOP Saída Interno *</label>
						<input type="text" id="CFOP_saida_estadual" class="form-control @if($errors->has('CFOP_saida_estadual')) is-invalid @endif" name="CFOP_saida_estadual" value="{{{ isset($produto->CFOP_saida_estadual) ? $produto->CFOP_saida_estadual : $natureza->CFOP_saida_estadual }}}">
						@if($errors->has('CFOP_saida_estadual'))
						<div class="invalid-feedback">{{ $errors->first('CFOP_saida_estadual') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-3 col-lg-3">
						<label>CFOP Saída Externo *</label>
						<input type="text" id="CFOP_saida_inter_estadual" class="form-control @if($errors->has('CFOP_saida_inter_estadual')) is-invalid @endif" name="CFOP_saida_inter_estadual" value="{{{ isset($produto->CFOP_saida_inter_estadual) ? $produto->CFOP_saida_inter_estadual : $natureza->CFOP_saida_inter_estadual }}}">
						@if($errors->has('CFOP_saida_inter_estadual'))
						<div class="invalid-feedback">{{ $errors->first('CFOP_saida_inter_estadual') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-2 col-lg-2">
						<label>%ICMS *</label>
						<input type="text" id="perc_icms" class="form-control @if($errors->has('perc_icms')) is-invalid @endif" name="perc_icms" value="{{{ isset($produto->perc_icms) ? $produto->perc_icms : $tributacao->icms }}}">
						@if($errors->has('perc_icms'))
						<div class="invalid-feedback">{{ $errors->first('perc_icms') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-2 col-lg-2">
						<label>%PIS *</label>
						<input type="text" id="perc_pis" class="form-control @if($errors->has('perc_pis')) is-invalid @endif" name="perc_pis" value="{{{ isset($produto->perc_pis) ? $produto->perc_pis : $tributacao->pis }}}">
						@if($errors->has('perc_pis'))
						<div class="invalid-feedback">{{ $errors->first('perc_pis') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-2 col-lg-2">
						<label>%COFINS *</label>
						<input type="text" id="perc_cofins" class="form-control @if($errors->has('perc_cofins')) is-invalid @endif" name="perc_cofins" value="{{{ isset($produto->perc_cofins) ? $produto->perc_cofins : $tributacao->cofins }}}">
						@if($errors->has('perc_cofins'))
						<div class="invalid-feedback">{{ $errors->first('perc_cofins') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-2 col-lg-2">
						<label>%IPI *</label>
						<input type="text" id="perc_ipi" class="form-control @if($errors->has('perc_ipi')) is-invalid @endif" name="perc_ipi" value="{{{ isset($produto->perc_ipi) ? $produto->perc_ipi : $tributacao->ipi }}}">
						@if($errors->has('perc_ipi'))
						<div class="invalid-feedback">{{ $errors->first('perc_ipi') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-2 col-lg-2">
						<label>%ISS</label>
						<input type="text" id="perc_iss" class="form-control @if($errors->has('perc_iss')) is-invalid @endif" name="perc_iss" value="{{{ isset($produto->perc_iss) ? $produto->perc_iss : 0.00 }}}">
						@if($errors->has('perc_iss'))
						<div class="invalid-feedback">{{ $errors->first('perc_iss') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-2 col-lg-2">
						<label>%Redução BC</label>
						<input type="text" id="pRedBC" class="form-control @if($errors->has('pRedBC')) is-invalid @endif" name="pRedBC" value="{{{ isset($produto->pRedBC) ? $produto->pRedBC : 0.00 }}}">
						@if($errors->has('pRedBC'))
						<div class="invalid-feedback">{{ $errors->first('pRedBC') }}</div>
						@endif
					</div>
				</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Cód. Benefício</label>
						<input type="text" id="cBenef" class="form-control @if($errors->has('cBenef')) is-invalid @endif" name="cBenef" value="{{{ isset($produto->cBenef) ? $produto->cBenef : old('cBenef') }}}">
						@if($errors->has('cBenef'))
						<div class="invalid-feedback">{{ $errors->first('cBenef') }}</div>
						@endif
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Cód. Lista Serviço (ISS)</label>
						<input type="text" id="cListServ" class="form-control @if($errors->has('cListServ')) is-invalid @endif" name="cListServ" value="{{{ isset($produto->cListServ) ? $produto->cListServ : old('cListServ') }}}">
						@if($errors->has('cListServ'))
						<div class="invalid-feedback">{{ $errors->first('cListServ') }}</div>
						@endif
					</div>
				</div>
			</div>

			{{-- ==================== DIMENSÕES E PESO ==================== --}}
			<div class="section-card">
				<div class="section-title">Dimensões e Peso (Opcional)</div>
				<p class="text-danger mb-3" style="font-size: 12px;">*PREENCHA TODOS OS DADOS PARA UTILIZAR A API DOS CORREIOS.</p>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Largura (cm)</label>
						<input type="text" id="largura" class="form-control @if($errors->has('largura')) is-invalid @endif" name="largura" value="{{{ isset($produto->largura) ? $produto->largura : old('largura') }}}">
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Altura (cm)</label>
						<input type="text" id="altura" class="form-control @if($errors->has('altura')) is-invalid @endif" name="altura" value="{{{ isset($produto->altura) ? $produto->altura : old('altura') }}}">
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Comprimento (cm)</label>
						<input type="text" id="comprimento" class="form-control @if($errors->has('comprimento')) is-invalid @endif" name="comprimento" value="{{{ isset($produto->comprimento) ? $produto->comprimento : old('comprimento') }}}">
					</div>
				</div>
				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Peso Líquido</label>
						<input type="text" id="peso_liquido" class="form-control @if($errors->has('peso_liquido')) is-invalid @endif" name="peso_liquido" value="{{{ isset($produto->peso_liquido) ? $produto->peso_liquido : old('peso_liquido') }}}">
					</div>
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Peso Bruto</label>
						<input type="text" id="peso_bruto" class="form-control @if($errors->has('peso_bruto')) is-invalid @endif" name="peso_bruto" value="{{{ isset($produto->peso_bruto) ? $produto->peso_bruto : old('peso_bruto') }}}">
					</div>
				</div>
			</div>

			{{-- ==================== DELIVERY ==================== --}}
			@if(getenv('DELIVERY') == 1 && sizeof($categoriasDelivery) > 0)
			<div class="section-card">
				<div class="section-title">Delivery</div>

				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4">
						<label>Atribuir ao Delivery</label><br>
						<span class="switch switch-outline switch-success">
							<label>
								<input @if(isset($produto->delivery) && $produto->delivery) checked @else @if(old('atribuir_delivery')) checked @endif @endisset value="true" name="atribuir_delivery" type="checkbox" id="atribuir_delivery">
								<span></span>
							</label>
						</span>
					</div>
				</div>

				<div id="delivery" style="display: none;">
					<div class="row">
						<div class="form-group validated col-sm-3 col-lg-3">
							<label>Destaque</label><br>
							<span class="switch switch-outline switch-success">
								<label>
									<input @if(isset($produto->delivery->destaque) && $produto->delivery->destaque) checked @endisset value="true" name="destaque" type="checkbox">
									<span></span>
								</label>
							</span>
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label>Limite Diário de Venda *</label>
							<input type="text" id="limite_diario" class="form-control @if($errors->has('limite_diario')) is-invalid @endif" name="limite_diario" value="{{{ isset($produto->limite_diario) ? $produto->limite_diario : old('limite_diario') }}}">
							@if($errors->has('limite_diario'))
							<div class="invalid-feedback">{{ $errors->first('limite_diario') }}</div>
							@endif
						</div>
						<div class="form-group validated col-sm-5 col-lg-5">
							<label>Categoria de Delivery</label>
							<select class="custom-select form-control @if($errors->has('categoria_delivery_id')) is-invalid @endif" id="categoria_delivery_id" name="categoria_delivery_id">
								<option value="">--</option>
								@foreach($categoriasDelivery as $cat)
								<option value="{{$cat->id}}" @isset($produto->delivery) @if($cat->id == $produto->delivery->categoria_id) selected @endif @endisset>{{$cat->nome}}</option>
								@endforeach
							</select>
							@if($errors->has('categoria_delivery_id'))
							<div class="invalid-feedback">{{ $errors->first('categoria_delivery_id') }}</div>
							@endif
						</div>
					</div>

					{{-- DESCRIÇÃO E INGREDIENTES COM TAMANHO ORIGINAL E CENTRALIZADOS --}}
					<div class="row">
						<div class="form-group validated col-12 text-center">
							<label class="d-block text-left">Descrição (Opcional)</label>
							<textarea class="form-control textarea-grande" name="descricao" placeholder="Descrição do produto no delivery">{{{ isset($produto->delivery->descricao) ? $produto->delivery->descricao : old('descricao') }}}</textarea>
							@if($errors->has('descricao'))
							<div class="invalid-feedback">{{ $errors->first('descricao') }}</div>
							@endif
						</div>
					</div>

					<div class="row">
						<div class="form-group validated col-12 text-center">
							<label class="d-block text-left">Ingredientes</label>
							<textarea class="form-control textarea-grande" name="ingredientes" placeholder="Ingredientes do produto">{{{ isset($produto->delivery->ingredientes) ? $produto->delivery->ingredientes : old('ingredientes') }}}</textarea>
							@if($errors->has('ingredientes'))
							<div class="invalid-feedback">{{ $errors->first('ingredientes') }}</div>
							@endif
						</div>
					</div>
				</div>
			</div>
			@endif

			{{-- ==================== ECOMMERCE ==================== --}}
			@if(!isset($produto) && getenv("ECOMMERCE") == 1)
			<div class="section-card">
				<div class="section-title">Ecommerce</div>

				<div class="form-group validated">
					<label>Ativar Ecommerce</label><br>
					<span class="switch switch-outline switch-danger">
						<label>
							<input @if(old('ecommerce')) checked @endif class="ecommerce" type="checkbox" name="ecommerce">
							<span></span>
						</label>
					</span>
				</div>

				<div class="div-ecommmerce" style="display: none;">
					<div class="row">
						<div class="form-group validated col-sm-4 col-lg-4">
							<label>Categoria</label>
							<select id="categoria-select" class="custom-select form-control @if($errors->has('categoria_ecommerce_id')) is-invalid @endif" name="categoria_ecommerce_id">
								@foreach($categoriasEcommerce as $c)
								<option @if(old('categoria_ecommerce_id') == $c->id) selected @endif value="{{$c->id}}">{{$c->nome}}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group validated col-sm-3 col-lg-3">
							<label>Valor</label>
							<input type="text" class="form-control @if($errors->has('valor_ecommerce')) is-invalid @endif money" name="valor_ecommerce" id="valor_ecommerce" value="{{old('valor_ecommerce')}}">
						</div>
						<div class="form-group validated col-sm-5 col-lg-5">
							<label class="d-block">Opções</label>
							<div class="d-flex flex-wrap">
								<label class="mr-4"><input value="true" name="controlar_estoque" type="checkbox"> Controlar Estoque</label>
								<label class="mr-4"><input value="true" name="status" type="checkbox"> Ativo</label>
								<label><input value="true" name="destaque" type="checkbox"> Destaque</label>
							</div>
						</div>
					</div>
					<div class="form-group validated col-12">
						<label>Descrição</label>
						<textarea name="descricao" id="descricao" class="form-control" rows="5">{{old('descricao')}}</textarea>
					</div>
				</div>
			</div>
			@endif

			{{-- BOTÕES --}}
			<div class="d-flex justify-content-end mb-5">
				<a class="btn btn-danger mr-3" href="/produtos">
					<i class="la la-close"></i> CANCELAR
				</a>
				<button type="submit" class="btn btn-success">
					<i class="la la-check"></i> SALVAR
				</button>
			</div>

			<input type="hidden" id="divisoes" value="{{json_encode($divisoes)}}" name="">
			<input type="hidden" id="subDivisoes" value="{{json_encode($subDivisoes)}}" name="">
			<input type="hidden" id="combinacoes" value="{{old('combinacoes')}}" name="combinacoes">
		</form>
	</div>
</div>

{{-- MODAIS GRADE --}}
<div class="modal fade" id="modal-grade1" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">ESCOLHA AS COMBINAÇÕES</h5>
				<button type="button" class="close" data-dismiss="modal">x</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div style="margin-top: 15px;">
						<h3>DIVISÕES</h3>
						<div class="divisoes"></div>
					</div>
				</div>
				<hr>
				<div class="row">
					<div style="margin-top: 5px;">
						<h3>SUBDIVISÕES</h3>
						<div class="subDivisoes"></div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button style="width: 100%" type="button" onclick="escolhaDivisao()" class="btn btn-success font-weight-bold">OK</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-grade2" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">PREENCHA OS CAMPOS DAS COMBINAÇÕES</h5>
				<button type="button" class="close" data-dismiss="modal">x</button>
			</div>
			<div class="modal-body modal-body-grade">
				<div class="row">
					<div style="margin-top: 15px;">
						<div class="combinacoes"></div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button style="width: 100%" type="button" onclick="finalizarGrade()" class="btn btn-success font-weight-bold">OK</button>
			</div>
		</div>
	</div>
</div>

@section('javascript')
<script type="text/javascript">
	$(function () {
		let is = $('.ecommerce').is(':checked');
		if(is){
			$('.div-ecommmerce').css('display', 'block')
		}else{
			$('.div-ecommmerce').css('display', 'none')
		}
	});
	$('.ecommerce').change((target) => {
		let is = $('.ecommerce').is(':checked');
		if(is){
			$('.div-ecommmerce').css('display', 'block')
		}else{
			$('.div-ecommmerce').css('display', 'none')
		}
	})
</script>
@endsection
@endsection