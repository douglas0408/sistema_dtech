@extends('default.layout')
@section('content')

{{-- BARRA PEDIDO INTEIRO / MODERNIZAÇÃO CABEÇALHO --}}
<style>
	.pedido-topo{background:linear-gradient(135deg,#1B1B2F 0%,#2D2D44 100%);border-radius:14px;padding:18px 20px;margin-bottom:16px;color:#fff}
	.pedido-topo h2{margin:0;font-size:20px;font-weight:800;text-transform:uppercase;letter-spacing:.4px}
	.pedido-topo .meta{font-size:13px;opacity:.85;margin-top:4px}
	.btn-enviar-producao{background:#1BC5BD;border:none;color:#fff;font-weight:800;text-transform:uppercase;letter-spacing:.4px;padding:12px 22px;border-radius:10px;font-size:14px}
	.btn-enviar-producao:hover{background:#0BB7AF;color:#fff}
	.badge-aguardando{background:#FFF4DE;color:#FFA800;font-weight:700;padding:6px 12px;border-radius:8px;font-size:12px}
	.item-nao-enviado{border-left:4px solid #FFA800!important}
</style>
<div class="pedido-topo">
	<div class="d-flex flex-wrap justify-content-between align-items-center">
		<div>
			<h2>
				@if($pedido->comanda)
					Comanda <span style="color:#1BC5BD;">{{ $pedido->comanda }}</span>
				@else
					Pedido #{{ $pedido->id }}
				@endif
			</h2>
			<div class="meta">
				@if($pedido->mesa) Mesa: <strong>{{ $pedido->mesa->nome ?? $pedido->mesa_id }}</strong> · @endif
				Lançamento de itens
			</div>
		</div>
		<div>
			<a href="/pedidos" class="btn btn-light btn-sm">Voltar</a>
		</div>
	</div>
</div>


<div class="card card-custom gutter-b">
	<div class="card-body">


		<h3>Comanda: <strong class="text-danger">{{$pedido->comanda}}</strong></h3>
		@if($pedido->mesa_id != NULL)
		<h3>Mesa: <strong class="text-danger">{{$pedido->mesa->nome}}</strong></h3>
		@else
		<h3>Mesa: <strong class="text-danger">Avulsa</strong></h3>
		@endif
		<input type="hidden" id="DIVISAO_VALOR_PIZZA" value="{{getenv('DIVISAO_VALOR_PIZZA')}}" name="">
		@if($pedido->observacao != '')
		<h5>Observação: <strong class="text-info">{{$pedido->observacao}}</strong></h5>
		@endif

		<input type="hidden" id="produtos" value="{{json_encode($produtos)}}" name="">
		<input type="hidden" id="adicionais" value="{{json_encode($adicionais)}}" name="">
		<input type="hidden" id="pizzas" value="{{json_encode($pizzas)}}" name="">

		<div class="card card-custom gutter-b">
			<div class="card-body">

				<form method="post" action="/pedidos/saveItem">
					<input type="hidden" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" id="pedido_id" name="id" value="{{$pedido->id}}">
					<br>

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

						<div class="form-group validated col-sm-3 col-lg-3 col-6">
							<div style="display: block;" id="tamanhos-pizza">
								<label class="col-form-label" id="">Tamanho de Pizza</label>
								<select class="custom-select form-control" id="seleciona_tamanho" name="seleciona_tamanho">
									@foreach($tamanhos as $t)
									<option value="{{$t->id}}">{{$t->nome}}</option>
									@endforeach
								</select>
							</div>
						</div>

						<div class="form-group validated col-sm-3 col-lg-3 col-6">
							<div style="display: block;" id="sabores-pizza">
								<label class="col-form-label" id="">Sabores</label>
								<select class="custom-select form-control" id="sabores" name="sabores">
									<option></option>
								</select>
							</div>

						</div>
						<div class="col-sm-1 col-lg-1 col-3" style="display: none;" id="btn-add-sabor">
							<a style="margin-top: 12px;" class="btn btn-light-info">
								<i class="la la-plus"></i>
							</a>
						</div>

						<input type="hidden" name="tamanho_pizza_id" id="tamanho_pizza_id">
						<input type="hidden" name="sabores_escolhidos" id="sabores_escolhidos">
						<input type="hidden" name="adicioanis_escolhidos" id="adicioanis_escolhidos">
					</div>
					
					<div id="sabores-html" style="display: none;">
						<div class="row">

						</div>
					</div>


					<div class="row align-items-center">
						<div class="form-group validated col-sm-5 col-lg-5 col-12">
							<label class="col-form-label" id="">Adicionais</label><br>
							<select class="form-control select2" style="width: 100%" id="kt_select2_2">
								@foreach($adicionais as $a)
								<option value="{{$a->id}}">{{$a->id}} - {{$a->nome}} - R${{$a->valor}}</option>
								@endforeach
							</select>
						</div>
						<div class="col-sm-1 col-lg-1 col-3" id="btn-add-adicional">
							<a style="margin-top: 12px;" class="btn btn-light-info">
								<i class="la la-plus"></i>
							</a>
						</div>

						<div class="form-group col-lg-6 col-md-6 col-sm-6 col-6">
							<label class="col-form-label">Observação</label>
							<div class="">
								<div class="input-group">
									<input type="text" name="observacao" class="form-control" id="observacao"/>
								</div>
							</div>
						</div>
					</div>

					<div id="adicioanais-html" style="display: none;">
						<div class="row">

						</div>
					</div>

					<div class="row align-items-center">

						<div class="form-group col-lg-2 col-md-2 col-sm-6 col-6">
							<label class="col-form-label">Quantidade</label>
							<div class="">
								<div class="input-group">
									<input type="text" value="1.000" name="quantidade" class="form-control @if($errors->has('quantidade')) is-invalid @endif" id="quantidade"/>
									@if($errors->has('quantidade'))
									<div class="invalid-feedback">
										{{ $errors->first('quantidade') }}
									</div>
									@endif
								</div>
							</div>
						</div>

						<div class="form-group col-lg-2 col-md-2 col-sm-6 col-6">
							<label class="col-form-label">Valor</label>
							<div class="">
								<div class="input-group">
									<input type="text" value="0" name="valor" class="form-control @if($errors->has('valor')) is-invalid @endif" id="valor"/>
									@if($errors->has('valor'))
									<div class="invalid-feedback">
										{{ $errors->first('valor') }}
									</div>
									@endif
								</div>
							</div>
						</div>

						<div class="col-lg-2 col-md-2 col-sm-6 col-6">
							<button style="margin-top: 12px;" value="0" type="submit" class="btn btn-success">
								<i class="la la-plus"></i> Adicionar
							</button>
						</div>
					</div>


				</form>
			</div>
		</div>
		<div class="card card-custom gutter-b">
			<div class="card-body">

				@if(sizeof($pedido->itens) > 0)

				<a href="/pedidos/imprimirPedido/{{$pedido->id}}" target="_blank" class="btn btn-primary">
					<i class="la la-print"></i>
					Imprimir pedido
				</a>

				<a onclick="imprimirItens()" target="_blank" class="btn btn-danger">
					<i class="la la-print"></i>
					Imprimir itens
				</a>
				@endif

				<div class="row">
					<div class="col-xl-12">
						<br>
						<div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">

							<table class="datatable-table" style="max-width: 100%; overflow: scroll">
								<thead class="datatable-head">
									<tr class="datatable-row" style="left: 0px;">
										<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 60px;">#</span></th>
										<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 200px;">Produto</span></th>
										<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Tamanho Pizza</span></th>
										<th data-field="Country" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Sabores</span></th>
										<th data-field="ShipDate" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Adicionais</span></th>

										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Status</span></th>

										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Valor</span></th>
										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Quantidade</span></th>
										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Subtotal+adicional</span></th>
										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Observação</span></th>
										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Usuário</span></th>
										<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 180px;">Ações</span></th>
									</tr>
								</thead>
								<?php $finalizado = 0; $pendente = 0; ?>
								<tbody id="body" class="datatable-body">
									@foreach($pedido->itens as $i)
									<tr class="datatable-row" @if((int)$i->status === 1) style="background: #E8FFF3" @endif>
										<?php $temp = $i; ?>
										<td id="checkbox">

											<p style="width: 70px;">
												<input type="checkbox" class="check" @if($i->impresso == 0) checked @endif id="item_{{$i->id}}"/>
												<label for="item{{$i->id}}"></label>
											</p>
										</td>
										<td style="display: none" id="item_id">{{$i->id}}</td>

										<td class="datatable-cell"><span class="codigo" style="width: 200px;">{{$i->produto->nome}}</span>
										</td>
										<td class="datatable-cell">
											<span class="codigo" style="width: 100px;">
												@if(!empty($i->tamanho))
												<label>{{$i->tamanho->nome}}</label>
												@else
												<label>--</label>
												@endif
											</span>
										</td>

										<td class="datatable-cell">
											<span class="codigo" style="width: 100px;">
												@if(count($i->sabores) > 0)
												<label>
													@foreach($i->sabores as $key => $s)
													{{$s->produto->produto->nome}}
													@if($key < count($i->sabores)-1)
													| 
													@endif
													@endforeach
												</label>
												@else
												<label>--</label>
												@endif
											</span>
										</td>

										<td class="datatable-cell">
											<span class="codigo" style="width: 100px;">
												<?php $somaAdicionais = 0; ?>
												@if(count($i->itensAdicionais) > 0)
												<label>
													@foreach($i->itensAdicionais as $key => $a)
													{{$a->adicional->nome()}}
													<?php $somaAdicionais += $a->adicional->valor * $i->quantidade?>
													@if($key < count($i->itensAdicionais)-1)
													| 
													@endif
													@endforeach
												</label>
												@else
												<label>--</label>
												@endif
											</span>
										</td>

										<td class="datatable-cell">
											<span class="codigo" style="width: 100px;">
												@if((int)$i->status === 1)
												<span class="label label-xl label-inline label-light-success">ITEM PRONTO</span>
												@else
												<span class="label label-xl label-inline label-light-danger">PENDENTE</span>
												@endif
											</span>
										</td>
										<?php 
										$valorVenda = 0;
										$valorVenda = $i->valor;
										?>

										<td class="datatable-cell">
											<span style="width: 100px;">
												{{number_format($valorVenda, 2, ',', '.')}}
											</span>
										</td>

										<td class="datatable-cell">
											<span style="width: 100px;">
												{{$temp->quantidade}}
											</span>
										</td>

										<td class="datatable-cell">
											<span style="width: 100px;">
												{{number_format((($valorVenda * $i->quantidade) + $somaAdicionais), 2, ',', '.')}}
											</span>
										</td>


										<td class="datatable-cell">
											<span class="codigo" style="width: 100px;">

												<a href="#!" onclick='swal("", "{{$i->observacao}}", "info")' class="btn btn-light-info @if(!$i->observacao) disabled @endif">
													Ver
												</a>

											</span>
										</td>

										<td class="datatable-cell">
											<span style="width: 100px;">
												@if($i->usuario_id != null)
												{{$i->usuario->nome}}
												@else
												--
												@endif
											</span>
										</td>

										<td class="datatable-cell">
											<span class="codigo" style="width: 180px;">

												<a onclick='swal("Atenção!", "Deseja excluir este registro?", "warning").then((sim) => {if(sim){ location.href="/pedidos/deleteItem/{{$i->id}}" }else{return false} })' href="#!" class="btn btn-danger">
													<i class="la la-trash"></i>				
												</a>
												@if((int)$i->status === 1)
												<button type="button" class="btn btn-success" disabled style="font-weight:700;font-size:11px;">
													<i class="la la-check"></i> ITEM PRONTO
												</button>
												@else
												<a href="/pedidos/alterarStatus/{{$i->id}}" class="btn btn-light-primary" style="font-weight:700;font-size:11px;"
													onclick="return confirm('Marcar apenas este item como pronto?')">
													<i class="la la-check"></i> MARCAR PRONTO
												</a>
												@endif

											</span>
										</td>

									</tr>

									<?php 
									if($i->status) $finalizado++;
									else $pendente++;
									?>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>


			</div>
		</div>
		
<div class="card card-custom gutter-b">
	<div class="card-body text-center" style="padding:28px 20px;">
		<h4 style="font-weight:800;text-transform:uppercase;letter-spacing:.5px;margin-bottom:18px;color:#181C32;">
			Resumo da comanda
		</h4>

		<div style="display:inline-block;text-align:center;min-width:280px;">
			<h3 style="margin:8px 0;">TOTAL: <strong class="text-danger">R$ {{ number_format($pedido->somaItems(), 2, ',', '.') }}</strong></h3>
			<h4 style="margin:8px 0;">ITENS PRONTOS: <strong class="text-success">{{ $finalizado }}</strong></h4>
			<h4 style="margin:8px 0;">ITENS PENDENTES: <strong class="text-warning">{{ $pendente }}</strong></h4>
		</div>

		<div style="margin-top:22px;max-width:420px;margin-left:auto;margin-right:auto;">
			@if(!empty($pedidoInteiro))
				@if(($itensAguardando ?? 0) > 0)
				<div class="mb-3">
					<span class="badge-aguardando">{{ $itensAguardando }} item(ns) aguardando envio à produção</span>
				</div>
				<a href="/pedidos/confirmarProducao/{{ $pedido->id }}" class="btn btn-enviar-producao btn-block"
					onclick="return confirm('Enviar os itens desta comanda para a produção?')">
					<i class="la la-paper-plane"></i> Enviar pedido para produção
				</a>
				@else
				<div class="mb-3">
					<span class="badge-aguardando" style="background:#E8FFF3;color:#1BC5BD;">Nenhum item aguardando — adicione itens e envie</span>
				</div>
				@endif
			@endif

		</div>
	</div>
</div>

<div class="modal fade" id="modal-endereco" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<form method="get" action="/pedidos/setarEndereco">

		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">ENDEREÇO</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						x
					</button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="pedido_id" value="{{$pedido->id}}">
					<div class="row">
						<div class="form-group validated col-sm-8 col-lg-8">
							<label class="col-form-label" id="">Nome</label>
							<div class="">
								<input type="text" id="nome" name="nome" value="{{$pedido->nome}}" class="form-control">
							</div>
						</div>
						<div class="form-group validated col-sm-8 col-lg-8">
							<label class="col-form-label" id="">Rua</label>
							<div class="">
								<input type="text" id="nome" name="rua" value="{{$pedido->rua}}" class="form-control">
							</div>
						</div>
						<div class="form-group validated col-sm-2 col-lg-2">
							<label class="col-form-label" id="">Número</label>
							<div class="">
								<input type="text" id="numero" name="numero" class="form-control" value="{{$pedido->numero}}">
							</div>
						</div>

						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label" id="">Referência</label>
							<div class="">
								<input type="text" id="referencia" name="referencia" class="form-control" value="{{$pedido->referencia}}">
							</div>
						</div>

						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label" id="">Telefone</label>
							<div class="">
								<input type="text" id="telefone" name="telefone" class="form-control" value="{{$pedido->telefone}}">
							</div>
						</div>

					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
					<button type="submit" id="btn-inut-2" class="btn btn-light-success font-weight-bold spinner-white spinner-right">Salvar</button>
				</div>
			</div>
		</div>
	</form>
</div>

@endsection	