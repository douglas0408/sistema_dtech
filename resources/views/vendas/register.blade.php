@extends('default.layout')
{{-- DTech /vendas/nova revisao 20260904b --}}
@section('content')

<style>
.venda-page { padding-bottom: 8px; }
.venda-page .card.card-custom.gutter-b { box-shadow:none; border:0; background:transparent; }
.venda-page > .card-body { padding: 6px 2px !important; }
.v-head { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; }
.v-head h3 { margin:0; font-size:18px; font-weight:800; text-transform:uppercase; letter-spacing:.4px; }
.v-btns { display:flex; gap:8px; flex-wrap:wrap; }
.v-btns .btn { min-height:40px; font-weight:700; border-radius:8px; padding:8px 16px; }
.v-card { background:#fff; border:1px solid #E4E8F0; border-radius:10px; padding:10px 12px; margin-bottom:10px; }
.v-title { font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:#181C32; margin:0 0 8px; }
.v-meta { font-size:12px; color:#7E8299; }
.v-chip { display:inline-block; background:#F3F6F9; border:1px solid #E4E8F0; border-radius:20px; padding:4px 10px; font-size:13px; }
#kt_wizard_v3 .wizard-nav { display:none !important; }
#kt_wizard_v3 [data-wizard-type="step-content"] { display:block !important; visibility:visible !important; opacity:1 !important; height:auto !important; padding:0 !important; }
.venda-page label.col-form-label { font-size:11px; font-weight:700; text-transform:uppercase; padding-bottom:2px; margin-bottom:0; }
.venda-page .form-group { margin-bottom:8px; }
.venda-page .form-control, .venda-page .custom-select { min-height:38px; border-radius:8px !important; border:1.5px solid #B5B5C3 !important; }
#div-cliente { margin: 4px 0 8px !important; }
#div-cliente .v-extra { display:none !important; }
.v-total-line { display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; }
.v-total-line h5 { margin:0; font-size:14px; }
#addProd { margin-top: 22px !important; }

#bloco-frete-detalhe { margin-top: 6px; }
#bloco-frete-tudo { display: none !important; }
#bloco-frete-tudo.aberto { display: block !important; }
.venda-page .v-btns { display:none; }
.pag-grid .form-group { margin-bottom: 8px; }

</style>

<div class="card card-custom gutter-b venda-page">

	<div class="card-body">
		<div class="content d-flex flex-column flex-column-fluid" id="kt_content" >

			<div class="row" id="anime" style="display: none">
				<div class="col s8 offset-s2">
					<lottie-player src="/anime/success.json" background="transparent" speed="0.8" style="width: 100%; height: 300px;" autoplay >
					</lottie-player>
				</div>
			</div>

			<div class="col-lg-12" id="content">
				<!--begin::Portlet-->

				<div class="v-head">
					<div>
						<h3>Nova venda / orçamento</h3>
						<div class="v-meta">Última NF-e: <strong>{{$lastNF}}</strong>
							@if($config->ambiente == 2)
							· Ambiente: <strong class="text-primary">Homologação</strong>
							@else
							· Ambiente: <strong class="text-success">Produção</strong>
							@endif
						</div>
					</div>

				</div>


				<input type="hidden" id="produtos" value="{{json_encode($produtos)}}" name="">
				<input type="hidden" id="clientes" value="{{json_encode($clientes)}}" name="">
				<input type="hidden" id="_token" value="{{csrf_token()}}" name="">

				@if(isset($cliente))
				<input type="hidden" id="cliente_crediario" value="{{$cliente}}">
				@endif
				@if(isset($itens))
				<input type="hidden" value="{{json_encode($itens)}}" id="itens_credito">
				@endif
				
				<div class="row">
					<div class="col-xl-12">

						<div class="kt-section kt-section--first">
							<div class="kt-section__body">


								<div class="row">
									<div class="form-group col-lg-4 col-md-4 col-sm-6">
										<label class="col-form-label">Natureza de Operação</label>
										<div class="">
											<div class="input-group date">
												<select class="custom-select form-control" id="natureza" name="natureza">
													@foreach($naturezas as $n)
													<option 
													@if($config->nat_op_padrao == $n->id)
													selected
													@endif
													value="{{$n->id}}">{{$n->natureza}}</option>
													@endforeach
												</select>
											</div>
										</div>
									</div>
									@if(isset($listaPreco))
									<div class="form-group col-lg-4 col-md-4 col-sm-6">
										<label class="col-form-label">Lista de Preço</label>
										<div class="">
											<div class="input-group date">
												<select class="custom-select form-control" id="lista_id" name="lista_id">
													<option value="0">Padrão</option>
													@foreach($listaPreco as $l)
													<option value="{{$l->id}}">{{$l->nome}} - {{$l->percentual_alteracao}}%</option>
													@endforeach
												</select>
											</div>
										</div>
									</div>
									@endif
									<div class="form-group col-lg-4 col-md-4 col-sm-6">
										<label class="col-form-label">Vendedor</label>
										<select class="custom-select form-control" id="funcionario_id" name="funcionario_id">
											<option value="0">Selecione o vendedor</option>
											@if(isset($funcionarios))
											@foreach($funcionarios as $f)
											<option value="{{$f->id}}">{{$f->nome}}@if($f->percentual_comissao > 0) ({{number_format($f->percentual_comissao, 2, ',', '.')}}%)@endif</option>
											@endforeach
											@endif
										</select>
									</div>
								</div>

								<div class="row">
									<div class="form-group validated col-sm-7 col-lg-7 col-12">
										<label class="col-form-label" id="">Cliente</label>
										<div class="input-group">
											
											<select class="form-control select2" id="kt_select2_3" name="cliente">
												<option value="null">Selecione o cliente</option>
												@foreach($clientes as $c)
												<option value="{{$c->id}}">{{$c->id}} - {{$c->razao_social}} ({{$c->cpf_cnpj}})</option>
												@endforeach
											</select>

											<div class="input-group-prepend">
												<span class="input-group-text btn-info btn" onclick="novoCliente()">
													<i class="la la-plus"></i>
												</span>
											</div>
										</div>
									</div>


								</div>

								<div class="row" id="div-cliente" style="display: none">
									<div class="col-12">
										<span class="v-chip">
											<strong id="razao_social">--</strong>
											· <span id="cnpj">--</span>
										</span>
										<span class="v-extra">
											<strong id="nome_fantasia">--</strong>
											<strong id="logradouro">--</strong>
											<strong id="numero">--</strong>
											<strong id="limite"></strong>
											<strong id="ie">--</strong>
											<strong id="fone">--</strong>
											<strong id="cidade">--</strong>
										</span>
									</div>
								</div>

							</div>
						</div>
					</div>

				</div>


				<!-- Wizzard -->
				<div class="card card-custom gutter-b">


					<div class="card-body">

						<div class="row">
							<div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">

								<div class="wizard wizard-3" id="kt_wizard_v3" data-wizard-state="between" data-wizard-clickable="true">
									<!--begin: Wizard Nav-->

									<div class="wizard-nav">

										<div class="wizard-steps px-8 py-8 px-lg-15 py-lg-3">
											<!--begin::Wizard Step 1 Nav-->
											<div class="wizard-step" data-wizard-type="step" data-wizard-state="done">
												<div class="wizard-label">
													<h3 class="wizard-title">
														<span>
															ITENS
														</span>
													</h3>
													<div class="wizard-bar"></div>
												</div>
											</div>
											<!--end::Wizard Step 1 Nav-->
											<!--begin::Wizard Step 2 Nav-->
											<div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
												<div class="wizard-label">
													<h3 class="wizard-title">
														<span>
															TRANSPORTE
														</span>
													</h3>
													<div class="wizard-bar"></div>
												</div>
											</div>

											<div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
												<div class="wizard-label">
													<h3 class="wizard-title">
														<span>
															PAGAMENTO
														</span>
													</h3>
													<div class="wizard-bar"></div>
												</div>
											</div>


										</div>
									</div>


									<div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">

										<!--begin: Wizard Form-->
										<form class="form fv-plugins-bootstrap fv-plugins-framework" id="kt_form">
											<!--begin: Wizard Step 1-->
											<div class="pb-5" data-wizard-type="step-content">

												<!-- Inicio da tabela -->

												<div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">
													<div class="row">
														<div class="col-xl-12">
															<div class="row align-items-center">
																<div class="form-group validated col-sm-6 col-lg-5 col-12">
																	<label class="col-form-label" id="">Produto</label><br>
																	<select class="form-control select2" style="width: 100%" id="kt_select2_1" name="produto">
																		<option value="null">Selecione o produto</option>
																		@foreach($produtos as $p)
																		<option value="{{$p->id}}">{{$p->id}} - {{$p->nome}}</option>
																		@endforeach
																	</select>
																</div>

																<div class="form-group col-lg-2 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Quantidade</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="quantidade" class="form-control" value="0" id="quantidade"/>
																		</div>
																	</div>
																</div>
																<div class="form-group col-lg-2 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Valor Unitário</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="valor" class="form-control money" value="0" id="valor"/>
																		</div>
																	</div>
																</div>

																<div class="form-group col-lg-2 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Subtotal</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="subtotal" class="form-control" value="0" id="subtotal"/>
																		</div>
																	</div>
																</div>
																<div class="col-lg-1 col-md-4 col-sm-6 col-6">
																	<a href="#!" style="margin-top: 10px;" id="addProd" class="btn btn-light-success px-6 font-weight-bold">
																		<i class="la la-plus"></i>
																	</a>

																</div>

															</div>
														</div>
													</div>


													<!-- Inicio tabela -->

													<div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">

														<table class="datatable-table" style="max-width: 100%; overflow: scroll;" id="prod">
															<thead class="datatable-head">
																<tr class="datatable-row" style="left: 0px;">
																	<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 70px;">Item</span></th>
																	<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 70px;">Cód Prod</span></th>
																	<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 300px;">Nome</span></th>
																	<th data-field="Country" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Quantidade</span></th>
																	<th data-field="ShipDate" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Valor</span></th>

																	<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Subtotal</span></th>

																	<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Ações</span></th>
																</tr>
															</thead>

															<tbody id="body" class="datatable-body">
																<tr class="datatable-row">

																</tr>
															</tbody>
														</table>
														<!-- Fim da tabela -->
													</div>
												</div>
											</div>

											<!--end: Wizard Step 1-->
											<!--begin: Wizard Step 2-->
											<div class="pb-5" data-wizard-type="step-content">

												<!-- Inicio do card -->

												<div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">
													<div class="row" style="margin-bottom:10px;">
														<div class="col-xl-12">
															<button type="button" class="btn btn-light-primary" id="btn-abrir-frete">
																<i class="la la-truck"></i> Frete
															</button>
														</div>
													</div>
													<div id="bloco-frete-tudo" style="display:none;">
													<div class="row">
														<div class="col-xl-12">
															<h3>Transportadora</h3>

															<div class="row align-items-center">
																<div class="form-group validated col-sm-6 col-lg-5 col-12">
																	<select class="form-control select2" style="width: 100%" id="kt_select2_2" name="transportadora">
																		<option value="null">Selecione a transportadora (opcional)</option>
																		@foreach($transportadoras as $t)
																		<option value="{{$t->id}}">{{$t->id}} - {{$t->razao_social}}</option>
																		@endforeach
																	</select>
																</div>
															</div>
														</div>
													</div>
													<hr>

													<div class="row">
														<div class="col-xl-12">
															<h3>Frete</h3>

															<div class="row align-items-center">
																<div class="form-group validated col-sm-4 col-lg-4 col-8">
																	<label class="col-form-label" id="">Tipo</label>
																	<select class="custom-select form-control" id="frete" name="frete">
																		<option @if($config->frete_padrao == '0') selected @endif value="0">0 - Emitente</option>
																		<option @if($config->frete_padrao == '1') selected @endif  value="1">1 - Destinatário</option>
																		<option @if($config->frete_padrao == '2') selected @endif  value="2">2 - Terceiros</option>
																		<option @if($config->frete_padrao == '9') selected @endif  value="9">9 - Sem Frete</option>
																	</select>
																</div>
															</div>
															<div class="row align-items-center" id="bloco-frete-detalhe" style="display:none;">
																<div class="form-group col-lg-2 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Placa Veiculo</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="placa" class="form-control" value="" id="placa"/>
																		</div>
																	</div>
																</div>

																<div class="form-group validated col-sm-2 col-lg-2 col-6">
																	<label class="col-form-label" id="">UF</label>
																	<select class="custom-select form-control" id="uf_placa" name="uf_placa">
																		<option value="--">--</option>
																		<option value="AC">AC</option>
																		<option value="AL">AL</option>
																		<option value="AM">AM</option>
																		<option value="AP">AP</option>
																		<option value="BA">BA</option>
																		<option value="CE">CE</option>
																		<option value="DF">DF</option>
																		<option value="ES">ES</option>
																		<option value="GO">GO</option>
																		<option value="MA">MA</option>
																		<option value="MG">MG</option>
																		<option value="MS">MS</option>
																		<option value="MT">MT</option>
																		<option value="PA">PA</option>
																		<option value="PB">PB</option>
																		<option value="PE">PE</option>
																		<option value="PI">PI</option>
																		<option value="PR">PR</option>
																		<option value="RJ">RJ</option>
																		<option value="RN">RN</option>
																		<option value="RS">RS</option>
																		<option value="RO">RO</option>
																		<option value="RR">RR</option>
																		<option value="SC">SC</option>
																		<option value="SE">SE</option>
																		<option value="SP">SP</option>
																		<option value="TO">TO</option>
																	</select>
																</div>

																<div class="form-group col-lg-2 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Valor</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="valor_frete" class="form-control" value="" id="valor_frete"/>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<hr>
													<div class="row">
														<div class="col-xl-12">
															<h3>Volume</h3>

															<div class="row align-items-center">

																<div class="form-group col-lg-3 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Espécie</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="especie" class="form-control" value="" id="especie"/>
																		</div>
																	</div>
																</div>

																<div class="form-group col-lg-3 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Numeração de Volumes</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="numeracaoVol" class="form-control" value="" id="numeracaoVol"/>
																		</div>
																	</div>
																</div>

																<div class="form-group col-lg-3 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Quantidade de Volumes</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="qtdVol" class="form-control" value="" id="qtdVol"/>
																		</div>
																	</div>
																</div>

																<div class="form-group col-lg-3 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Peso Liquido</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="pesoL" class="form-control" value="" id="pesoL"/>
																		</div>
																	</div>
																</div>

																<div class="form-group col-lg-3 col-md-4 col-sm-6 col-6">
																	<label class="col-form-label">Peso Bruto</label>
																	<div class="">
																		<div class="input-group">
																			<input type="text" name="pesoB" class="form-control" value="" id="pesoB"/>
																		</div>
																	</div>
																</div>

																<a data-toggle="modal" href="#!" data-target="#modal-correios" style="margin-top: 14px;" class="btn btn-info" href="">
																	<i class="la la-truck"></i>
																	calcular frete
																</a>
															</div>
														</div>
													</div>
													</div>

															</div>
												</div>

											</div>
											<!--end: Wizard Step 2-->

											<div class="pb-5" data-wizard-type="step-content">

												<!-- Inicio do card -->

												<div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">
													<div class="row">
														<div class="col-xl-12">

															<div class="row">

																<div class="col-lg-4 col-md-4 col-sm-5 col-12">
																	<h3>Pagamento</h3>


																	<div class="row">

																		<div class="row">
																			<div class="form-group validated col-sm-12 col-lg-12 col-12">
																				<label class="col-form-label" id="">Tipo de Pagamento</label>
																				<select class="custom-select form-control" id="tipoPagamento" name="tipoPagamento">
																					<option value="--">Selecione o Tipo de pagamento</option>
																					@foreach($tiposPagamento as $key => $t)
																					<option 
																					@if($config->tipo_pagamento_padrao == $key)
																					selected
																					@endif
																					value="{{$key}}">{{$key}} - {{$t}}</option>
																					@endforeach
																				</select>
																			</div>
																		</div>
																		<div class="row">

																			<div class="form-group validated col-sm-12 col-lg-12 col-12">
																				<label class="col-form-label" id="">Forma de Pagamento</label>
																				<select class="custom-select form-control" id="formaPagamento" name="formaPagamento">
																					<option value="--">Selecione a forma de pagamento</option>
																					<option value="a_vista">A vista</option>
																					<option value="30_dias">30 Dias</option>
																					<option value="personalizado">Personalizado</option>
																					<option value="conta_crediario">Conta crediario</option>
																				</select>
																			</div>
																		</div>
																		<div class="row">

																			<div class="form-group col-lg-4 col-md-4 col-sm-6 col-6" id="wrap-qtd-parcelas">
																				<label class="col-form-label">Qtd. parcelas</label>
																				<div class="">
																					<div class="input-group">
																						<input type="text" name="qtdParcelas" class="form-control" value="" id="qtdParcelas"/>
																					</div>
																				</div>
																			</div>
																		</div>

																		<div class="row">

																			<div class="form-group col-lg-6 col-md-6 col-sm-6 col-12">
																				<label class="col-form-label">Data Vencimento</label>
																				<div class="">
																					<div class="input-group date">
																						<input type="text" name="data" class="form-control" id="kt_datepicker_3" />
																						<div class="input-group-append">
																							<span class="input-group-text">
																								<i class="la la-calendar"></i>
																							</span>
																						</div>
																					</div>
																				</div>
																			</div>

																			<div class="form-group col-lg-6 col-md-6 col-sm-6 col-12">
																				<label class="col-form-label">Valor Parcela</label>
																				<div class="">
																					<div class="input-group">
																						<input type="text" name="valor_parcela" class="form-control" value="" id="valor_parcela"/>
																					</div>
																				</div>
																			</div>
																		</div>
																		<div class="row">
																			<div class="col-lg-12 col-md-12 col-sm-12 col-12">
																				<a id="add-pag" href="#!" style="width: 100%;" class="btn btn-light-success">
																					<i class="la la-check"></i>
																					Adicionar Pagamento
																				</a>
																			</div>
																		</div>

																	</div>
																</div>

																<div class="offset-lg-1 col-lg-7 col-md-7 col-sm-6 col-12">
																	<div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">
																		<div class="row">
																			<div class="col-xl-12">


																				<div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">

																					<table id="fatura" class="datatable-table" style="max-width: 100%; overflow: scroll;">
																						<thead class="datatable-head">
																							<tr class="datatable-row" style="left: 0px;">
																								<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 120px;">Parcela</span></th>
																								<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 120px;">Data</span></th>
																								<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 120px;">Valor</span></th>
																							</tr>
																						</thead>

																						<tbody class="datatable-body">

																						</tbody>
																					</table>
																				</div>

																			</div>
																		</div>
																		<div class="row">
																			<button style="margin-top: 10px;" id="delete-parcelas" class="btn btn-light-danger">
																				<i class="la la-close"></i>
																				Excluir parcelas
																			</button>
																		</div>
																	</div>
																</div>
															</div>
														</div>


													</div>
												</div>
											</div>


										</form>

									</div>
								</div>
							</div>
						</div>

						<!-- Fim wizzard -->

					</div>
				</div>

				<div class="card card-custom gutter-b">


					<div class="card-body">

						<div class="row">
							<div class="col-sm-3 col-lg-4 col-md-6 col-xl-4">
								<h5 style="margin-top: 15px;">Valor Total: R$ <strong id="totalNF">0,00</strong></h5>
								<h5>Soma de quantidade: <strong id="soma-quantidade">0</strong></h5>
							</div>

							<div class="col-sm-2 col-lg-4 col-md-6 col-xl-2">
								<div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
									<label class="col-form-label">Desconto</label>
									<div class="">
										<div class="input-group">
											<input type="text" name="desconto" class="form-control" value="" id="desconto"/>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-8 col-lg-8 col-md-12 col-xl-6">
								<div class="form-group col-lg-12 col-md-12 col-sm-12 col-12">
									<label class="col-form-label">Informação Adicional</label>
									<div class="">
										<div class="input-group">
											<input type="text" name="obs" class="form-control" value="" id="obs"/>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row mt-3">
							<div class="col-sm-6 col-12 mb-2">
								<a id="salvar-orcamento" style="width:100%;" href="#"  class="btn btn-primary">Salvar orçamento</a>
							</div>
							<div class="col-sm-6 col-12 mb-2">
								<a id="salvar-venda" style="width:100%;" href="#"  class="btn btn-success">Salvar venda</a>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-observacao" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">OBSERVAÇÃO ITEM</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<input type="hidden" id="obs_id" name="">
			<div class="modal-body">
				<div class="row">
					<div class="form-group validated col-sm-12 col-lg-12 col-12">
						<label class="col-form-label" id="">Observação</label>
						<input type="text" placeholder="Observação" id="obs_item" class="form-control">
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button style="width: 100%" type="button" onclick="apontarObs()" class="btn btn-success font-weight-bold">OK</button>
			</div>
		</div>
	</div>
</div>


<div class="modal fade" id="modal-correios" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Calculo de Frete Correios</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="form-group validated col-sm-4 col-lg-4 col-4">
						<label class="col-form-label" id="">Cep Origem</label>
						<input type="text" value="{{$config->cep}}" id="cep-origem-modal" class="form-control cepFrete">
					</div>

					<div class="form-group validated col-sm-4 col-lg-4 col-4">
						<label class="col-form-label" id="">Cep Destino</label>
						<input type="text" id="cep-destino-modal" class="form-control cepFrete">
					</div>

					<div class="form-group validated col-sm-4 col-lg-4 col-4">
						<label class="col-form-label" id="">Peso</label>
						<input type="text" id="peso-modal" class="form-control peso">
					</div>

					<div class="form-group validated col-sm-4 col-lg-4 col-4">
						<label class="col-form-label" id="">Comprimento</label>
						<input type="text" id="comprimento-modal" class="form-control dim">
					</div>

					<div class="form-group validated col-sm-4 col-lg-4 col-4">
						<label class="col-form-label" id="">Altura</label>
						<input type="text" id="altura-modal" class="form-control dim">
					</div>

					<div class="form-group validated col-sm-4 col-lg-4 col-4">
						<label class="col-form-label" id="">Largura</label>
						<input type="text" id="largura-modal" class="form-control dim">
					</div>
				</div>

				<div class="row" id="result-correio" style="display: none">
					
				</div>

			</div>
			<div class="modal-footer">
				<button style="width: 100%" type="button" id="btn-frete" onclick="calcularFrete()" class="btn btn-success font-weight-bold spinner-white spinner-right">Calcular</button>
			</div>
		</div>
	</div>
</div>



<div class="modal fade" id="modal-cliente" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Novo Cliente</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">

				<div class="row">
					<div class="col-xl-12">

						<div class="row">
							<div class="form-group col-sm-12 col-lg-12">
								<label>Pessoa:</label>
								<div class="radio-inline">
									<label class="radio radio-success">
										<input name="group1" type="radio" id="pessoaFisica"/>
										<span></span>
										FISICA
									</label>
									<label class="radio radio-success">
										<input name="group1" type="radio" id="pessoaJuridica"/>
										<span></span>
										JURIDICA
									</label>

								</div>

							</div>
						</div>
						<div class="row">

							<div class="form-group validated col-sm-3 col-lg-4">
								<label class="col-form-label" id="lbl_cpf_cnpj">CPF</label>
								<div class="">
									<input type="text" id="cpf_cnpj" class="form-control @if($errors->has('cpf_cnpj')) is-invalid @endif" name="cpf_cnpj">
									
								</div>
							</div>
							<div class="form-group validated col-lg-2 col-md-2 col-sm-6">
								<label class="col-form-label text-left col-lg-12 col-sm-12">UF</label>

								<select class="custom-select form-control" id="sigla_uf" name="sigla_uf">
									@foreach(App\Models\Cidade::estados() as $c)
									<option value="{{$c}}">{{$c}}
									</option>
									@endforeach
								</select>

							</div>
							<div class="form-group validated col-lg-2 col-md-2 col-sm-6">
								<br><br>
								<a type="button" id="btn-consulta-cadastro" onclick="consultaCadastro()" class="btn btn-success spinner-white spinner-right">
									<span>
										<i class="fa fa-search"></i>
									</span>
								</a>
							</div>

						</div>

						<div class="row">
							<div class="form-group validated col-sm-10 col-lg-10">
								<label class="col-form-label">Razao Social/Nome</label>
								<div class="">
									<input id="razao_social2" type="text" class="form-control @if($errors->has('razao_social')) is-invalid @endif">
									
								</div>
							</div>

							<div class="form-group validated col-sm-10 col-lg-10">
								<label class="col-form-label">Nome Fantasia</label>
								<div class="">
									<input id="nome_fantasia2" type="text" class="form-control @if($errors->has('nome_fantasia')) is-invalid @endif">
								</div>
							</div>

							<div class="form-group validated col-sm-3 col-lg-4">
								<label class="col-form-label" id="lbl_ie_rg">RG</label>
								<div class="">
									<input type="text" id="ie_rg" class="form-control @if($errors->has('ie_rg')) is-invalid @endif">
								</div>
							</div>
							<div class="form-group validated col-lg-3 col-md-3 col-sm-10">
								<label class="col-form-label text-left col-lg-12 col-sm-12">Consumidor Final</label>

								<select class="custom-select form-control" id="consumidor_final">
									<option value="1">SIM</option>
									<option value="0">NAO</option>
								</select>

							</div>

							<div class="form-group validated col-lg-3 col-md-3 col-sm-10">
								<label class="col-form-label text-left col-lg-12 col-sm-12">Contribuinte</label>

								<select class="custom-select form-control" id="contribuinte">

									<option value="1">SIM</option>
									<option value="0">NAO</option>
								</select>
							</div>

							<div class="form-group validated col-sm-3 col-lg-4">
								<label class="col-form-label" id="lbl_ie_rg">Limite de Venda</label>
								<div class="">
									<input type="text" id="limite_venda" class="form-control @if($errors->has('limite_venda')) is-invalid @endif money"  value="0">
									
								</div>
							</div>

						</div>
						<hr>
						<h5>Endereço de Faturamento</h5>
						<div class="row">
							<div class="form-group validated col-sm-8 col-lg-8">
								<label class="col-form-label">Rua</label>
								<div class="">
									<input id="rua" type="text" class="form-control @if($errors->has('rua')) is-invalid @endif">
									
								</div>
							</div>

							<div class="form-group validated col-sm-2 col-lg-2">
								<label class="col-form-label">Número</label>
								<div class="">
									<input id="numero2" type="text" class="form-control @if($errors->has('numero')) is-invalid @endif">
									
								</div>
							</div>

							<div class="form-group validated col-sm-8 col-lg-5">
								<label class="col-form-label">Bairro</label>
								<div class="">
									<input id="bairro" type="text" class="form-control @if($errors->has('bairro')) is-invalid @endif">
									
								</div>
							</div>

							<div class="form-group validated col-sm-8 col-lg-3">
								<label class="col-form-label">CEP</label>
								<div class="">
									<input id="cep" type="text" class="form-control @if($errors->has('cep')) is-invalid @endif">
									
								</div>
							</div>

							<div class="form-group validated col-sm-8 col-lg-4">
								<label class="col-form-label">Email</label>
								<div class="">
									<input id="email" type="text" class="form-control @if($errors->has('email')) is-invalid @endif">
									
								</div>
							</div>

							@php
							$cidade = App\Models\Cidade::getCidadeCod($config->codMun);
							@endphp
							<div class="form-group validated col-lg-6 col-md-6 col-sm-10">
								<label class="col-form-label text-left col-lg-4 col-sm-12">Cidade</label><br>
								<select style="width: 100%" class="form-control select2" id="kt_select2_4">
									@foreach(App\Models\Cidade::all() as $c)
									<option @if($cidade->id == $c->id) selected @endif value="{{$c->id}}">
										{{$c->nome}} ({{$c->uf}})
									</option>
									@endforeach
								</select>
								
							</div>

							<div class="form-group validated col-sm-8 col-lg-3">
								<label class="col-form-label">Telefone (Opcional)</label>
								<div class="">
									<input id="telefone" type="text" class="form-control @if($errors->has('telefone')) is-invalid @endif">
								</div>
							</div>

							<div class="form-group validated col-sm-8 col-lg-3">
								<label class="col-form-label">Celular (Opcional)</label>
								<div class="">
									<input id="celular" type="text" class="form-control @if($errors->has('celular')) is-invalid @endif">
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button type="button" id="btn-frete" class="btn btn-danger font-weight-bold spinner-white spinner-right" data-dismiss="modal" aria-label="Close">Fechar</button>
				<button type="button" onclick="salvarCliente()" class="btn btn-success font-weight-bold spinner-white spinner-right">Salvar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-cartao" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">INFORME OS DADOS DO CARTÃO</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="form-group validated col-sm-3 col-lg-3 col-6">
						<label class="col-form-label">Bandeira</label>
						<select class="custom-select" id="bandeira_cartao">
							<option value="">--</option>
							@foreach(App\Models\VendaCaixa::bandeiras() as $key => $b)
							<option value="{{$key}}">{{$b}}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group validated col-sm-4 col-lg-4 col-6">
						<label class="col-form-label">Código autorização(opcional)</label>
						<input type="text" placeholder="Código autorização" id="cAut_cartao" class="form-control" value="">
					</div>

					<div class="form-group validated col-sm-4 col-lg-5 col-12">
						<label class="col-form-label">CNPJ(opcional)</label>
						<input type="text" placeholder="CNPJ" id="cnpj_cartao" data-mask="00.000.000/0000-00" name="cnpj_cartao" class="form-control" value="">
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button style="width: 100%" type="button" data-dismiss="modal" class="btn btn-success font-weight-bold">Salvar</button>
			</div>
		</div>
	</div>
</div>


<div class="modal fade" id="modal-pag-outros" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">INFORME A DESCRIÇAO DO TIPO DE PAGAMENTO OUTROS</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					x
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					

					<div class="form-group validated col-12">
						<label class="col-form-label">Descrição</label>
						<input type="text" placeholder="Descrição" id="descricao_pag_outros" name="descricao_pag_outros" class="form-control" value="">
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<button style="width: 100%" type="button" data-dismiss="modal" class="btn btn-success font-weight-bold">Salvar</button>
			</div>
		</div>
	</div>
</div>


<script>
$(function(){
	try{
		$('#kt_wizard_v3 [data-wizard-type="step-content"]').attr('style','display:block!important');
	}catch(e){}
	$(document).on('change', '#kt_select2_3', function(){
		setTimeout(function(){
			try{
				if($('#kt_select2_1').data('select2')){
					$('#kt_select2_1').select2('open');
				}else{
					$('#kt_select2_1').focus();
				}
			}catch(e){
				$('#quantidade').focus();
			}
		}, 250);
	});
});
</script>


<script>
$(function(){
	function temFrete(){
		var v = String($('#frete').val()||'');
		return v !== '9' && v !== '';
	}
	function toggleFrete(){
		if(temFrete()){
			$('#bloco-frete-detalhe').show();
		}else{
			$('#bloco-frete-detalhe').hide();
		}
	}
	function recalcParcela(){
		var qtd = parseInt($('#qtdParcelas').val()||'0', 10);
		if(!qtd || qtd < 1) return;
		var desconto = $('#desconto').val() || '0';
		desconto = String(desconto).replace(',', '.');
		var base = (typeof TOTAL !== 'undefined' ? TOTAL : 0) - parseFloat(desconto||0);
		if(isNaN(base)) base = 0;
		var unit = base / qtd;
		if(typeof formatReal === 'function'){
			$('#valor_parcela').val(formatReal(unit));
		}else{
			$('#valor_parcela').val(unit.toFixed(2).replace('.', ','));
		}
	}
	var fretePadrao = String($('#frete').val() || '9');
	$('#frete').val('9');
	$('#bloco-frete-tudo').removeClass('aberto').hide();
	toggleFrete();
	$(document).on('click', '#btn-abrir-frete', function(){
		var aberto = $('#bloco-frete-tudo').hasClass('aberto');
		if(aberto){
			$('#frete').val('9');
			$('#bloco-frete-tudo').removeClass('aberto');
			$(this).removeClass('btn-primary').addClass('btn-light-primary').html('<i class="la la-truck"></i> Frete');
		}else{
			$('#frete').val(fretePadrao === '9' ? '0' : fretePadrao);
			$('#bloco-frete-tudo').addClass('aberto');
			$(this).removeClass('btn-light-primary').addClass('btn-primary').html('<i class="la la-truck"></i> Ocultar frete');
		}
		toggleFrete();
	});
	$(document).on('change', '#frete', toggleFrete);
	$(document).on('input change', '#qtdParcelas', recalcParcela);
	$(document).on('change', '#formaPagamento', function(){
		var f = $(this).val();
		if(f === 'personalizado'){
			$('#wrap-qtd-parcelas').show();
			setTimeout(recalcParcela, 50);
		}else if(f === 'a_vista' || f === '30_dias' || f === 'conta_crediario'){
			$('#qtdParcelas').val(1);
			recalcParcela();
		}
	});
});
</script>


@endsection

@section('javascript')
<script>
(function(){
	function base(){
		if(typeof path !== 'undefined' && path) return path;
		var p = window.location.pathname || '/';
		var i = p.toLowerCase().indexOf('/vendas');
		if(i > 0) return p.substring(0, i+1);
		return '/';
	}
	function irLista(){
		window.location.href = base() + 'vendas/lista';
	}
	function parseResp(txt){
		if(txt && typeof txt === 'object') return txt;
		try{ return JSON.parse(txt); }catch(e){}
		var m = String(txt||'').match(/\{[\s\S]*\}/);
		if(m){ try{ return JSON.parse(m[0]); }catch(e){} }
		return {};
	}
	function garantirPagamento(){
		if(typeof FATURA !== 'undefined' && FATURA.length) return;
		if(typeof garantirFaturaBasica === 'function'){
			try{ garantirFaturaBasica(); }catch(e){}
		}
		if(typeof FATURA !== 'undefined' && FATURA.length) return;
		var d = new Date();
		var data = ('0'+d.getDate()).slice(-2)+'/'+('0'+(d.getMonth()+1)).slice(-2)+'/'+d.getFullYear();
		if(typeof FATURA !== 'undefined'){
			FATURA.push({data:data, valor: String(TOTAL||0).replace('.',','), numero:1});
		}
	}
	function payload(){
		var transp = $('#kt_select2_2').val();
		if(!transp || transp === 'null') transp = null;
		var nat = parseInt($('#natureza').val(), 10);
		if(!nat) nat = 1;
		var tipo = $('#tipoPagamento').val();
		if(!tipo || tipo === '--') tipo = '01';
		var forma = $('#formaPagamento').val();
		if(!forma || forma === '--') forma = 'a_vista';
		return {
			cliente: CLIENTE ? parseInt(CLIENTE.id,10) : null,
			transportadora: transp,
			formaPagamento: forma,
			tipoPagamento: tipo,
			naturezaOp: nat,
			frete: ($('#bloco-frete-tudo').is(':visible') ? ($('#frete').val() || '9') : '9'),
			placaVeiculo: $('#placa').val() || '',
			ufPlaca: $('#uf_placa').val() || '',
			valorFrete: $('#valor_frete').val() || '0',
			itens: (typeof ITENS !== 'undefined' ? ITENS : []).map(function(i){
				return {
					id: i.id,
					codigo: i.codigo,
					nome: i.nome,
					quantidade: i.quantidade,
					valor: i.valor,
					obs: i.obs || ''
				};
			}),
			fatura: (typeof FATURA !== 'undefined' ? FATURA : []),
			volume: {
				especie: $('#especie').val() || '',
				numeracaoVol: $('#numeracaoVol').val() || '',
				qtdVol: $('#qtdVol').val() || '',
				pesoL: $('#pesoL').val() || '',
				pesoB: $('#pesoB').val() || ''
			},
			receberContas: (typeof receberContas !== 'undefined' ? receberContas : []),
			total: (typeof TOTAL !== 'undefined' ? TOTAL : 0),
			observacao: $('#obs').val() || '',
			funcionario_id: parseInt($('#funcionario_id').val() || '0', 10),
			desconto: $('#desconto').val() || 0,
			bandeira_cartao: $('#bandeira_cartao').val() || '99',
			cAut_cartao: $('#cAut_cartao').val() || '',
			cnpj_cartao: $('#cnpj_cartao').val() || '',
			descricao_pag_outros: $('#descricao_pag_outros').val() || ''
		};
	}
	function postar(url, ok){
		if(!CLIENTE){ alert('Selecione o cliente.'); return; }
		if(typeof ITENS === 'undefined' || !ITENS.length){ alert('Inclua ao menos um item.'); return; }
		garantirPagamento();
		$.ajax({
			type: 'POST',
			url: base() + url,
			data: { venda: payload(), _token: $('#_token').val() },
			dataType: 'text',
			success: function(resp){
				var j = parseResp(resp);
				if(j && (j.ok === false || j.erro)){
					alert(j.erro || 'Não foi possível salvar.');
					return;
				}
				ok(j);
			},
			error: function(xhr){
				var msg = 'Falha ao salvar.';
				if(xhr && xhr.responseText){
					msg = String(xhr.responseText).replace(/<[^>]+>/g,' ').replace(/\s+/g,' ').trim().substring(0,280);
				}
				alert(msg);
			}
		});
	}
	window.salvarVenda = function(){
		postar('vendas/salvar', function(){
			alert('Venda salva.');
			irLista();
		});
	};
	window.salvarOrcamento = function(){
		postar('orcamentoVenda/salvar', function(j){
			var id = j && j.id ? j.id : null;
			if(id && confirm('Orçamento salvo. Deseja imprimir?')){
				window.open(base() + 'orcamentoVenda/imprimir/' + id, '_blank');
			}
			irLista();
		});
	};
	$(function(){
		$('#salvar-venda, #salvar-orcamento').removeClass('disabled').css('pointer-events','auto');
		$(document).on('click', '#salvar-venda', function(e){
			e.preventDefault();
			e.stopImmediatePropagation();
			window.salvarVenda();
			return false;
		});
		$(document).on('click', '#salvar-orcamento', function(e){
			e.preventDefault();
			e.stopImmediatePropagation();
			window.salvarOrcamento();
			return false;
		});
	});
})();
</script>
@endsection
