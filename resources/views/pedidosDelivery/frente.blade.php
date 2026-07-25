@extends('default.layout')
@section('content')

<style type="text/css">
	.ativo{
		background-color: #3699FF !important;
		color: #fff !important;
		border-radius: 20px !important;
		padding: 8px 18px !important;
		margin: 4px 3px !important;
		font-weight: 600;
		font-size: 12px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}
	.desativo{
		background-color: #EBEDF3 !important;
		color: #3F4254 !important;
		border-radius: 20px !important;
		padding: 8px 18px !important;
		margin: 4px 3px !important;
		font-weight: 600;
		font-size: 12px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}
	.desativo:hover{
		background-color: #D1D3E0 !important;
	}

	.produto-card{
		border: 1px solid #EBEDF3;
		border-radius: 10px;
		background: #fff;
		padding: 8px 6px;
		text-align: center;
		cursor: pointer;
		height: 100%;
		transition: all 0.2s ease;
	}
	.produto-card:hover{
		border-color: #3699FF;
		box-shadow: 0 4px 12px rgba(54,153,255,0.15);
		transform: translateY(-2px);
	}
	.produto-card img{
		width: 58px;
		height: 58px;
		object-fit: cover;
		border-radius: 8px;
		margin-bottom: 6px;
	}
	.produto-card .nome{
		font-size: 11px;
		font-weight: 600;
		color: #181C32;
		line-height: 1.25;
		min-height: 28px;
		margin-bottom: 3px;
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
	}
	.produto-card .preco{
		font-size: 12px;
		font-weight: 700;
		color: #1BC5BD;
	}

	.section-title{
		font-size: 14px;
		font-weight: 700;
		margin-bottom: 10px;
		color: #181C32;
		text-transform: uppercase;
		letter-spacing: 0.8px;
	}

	.titulo-principal{
		font-size: 20px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 1px;
		color: #181C32;
	}

	.btn-acao{
		font-size: 12px;
		padding: 7px 10px;
		white-space: nowrap;
		font-weight: 600;
		text-transform: uppercase;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		<div class="d-flex justify-content-between align-items-center mb-3">
			<h3 class="titulo-principal mb-0">Frente de Pedido de Delivery</h3>
		</div>

		<input type="hidden" id="clientes" value="{{json_encode($clientes)}}" name="">
		<input type="hidden" value="{{getenv('DIVISAO_VALOR_PIZZA')}}" id="DIVISAO_VALOR_PIZZA">

		{{-- CLIENTE E ENDEREÇO --}}
		<div class="row align-items-center mb-3">
			@if(!isset($pedido))
			<div class="col-12">
				<p class="text-danger mb-2"><strong>INFORME O CLIENTE PRIMEIRAMENTE!!</strong></p>
			</div>
			@endif

			@if(!isset($pedido))
			<div class="form-group validated col-sm-5 col-lg-5 col-8">
				<label class="col-form-label">CLIENTE</label>
				<select class="form-control select2" style="width: 100%" id="kt_select2_3" name="cliente">
					<option value="null">Selecione o cliente</option>
					@foreach($clientes as $c)
					<option value="{{$c->id}}">{{$c->id}} - {{$c->nome}} ({{$c->celular}})</option>
					@endforeach
				</select>
			</div>
			<div class="col-sm-2 col-lg-2 col-4">
				<a href="#" data-toggle="modal" data-target="#modal-cliente" 
				   class="btn btn-success btn-acao mt-4 w-100" title="Adicionar novo cliente">
					<i class="la la-plus"></i> Novo Cliente
				</a>
			</div>
			@else
			<div class="form-group validated col-sm-5 col-lg-5 col-10">
				<label class="col-form-label">CLIENTE</label>
				<div>
					<strong class="text-info">{{$pedido->cliente->nome}} {{$pedido->cliente->sobre_nome}}</strong><br>
					<small class="text-muted">{{$pedido->cliente->celular}}</small>
				</div>
				<a href="/pedidosDelivery/frente" class="btn btn-sm btn-light-danger mt-2">Novo cliente</a>
			</div>
			@endif

			<div class="form-group validated col-sm-3 col-lg-3 col-8">
				<label class="col-form-label">ENDEREÇO</label>
				<select class="form-control custom-select" @if(!isset($pedido)) disabled @endif id="endereco" style="width: 100%" name="cliente">
					<option value="NULL">Balcão</option>
					@if(isset($pedido))
					@foreach($pedido->cliente->enderecos as $e)
					<option value="{{$e->id}}"
						@if(isset($pedido) && $pedido->endereco_id == $e->id) selected @endif>
						{{$e->rua}}, {{$e->numero}} - {{$e->bairro()}}
					</option>
					@endforeach
					@endif
				</select>
			</div>
			<div class="col-sm-2 col-lg-2 col-4">
				<a data-toggle="modal" data-target="#modal-endereco" href="#" 
				   class="btn btn-info btn-acao mt-4 w-100 @if(!isset($pedido)) disabled @endif" title="Adicionar novo endereço">
					<i class="la la-plus"></i> Novo Endereço
				</a>
			</div>
		</div>

		@if(isset($pedido) && $pedido->endereco)
		<div class="alert alert-light-success py-2 mb-3">
			<strong>Endereço:</strong> {{$pedido->endereco->rua}}, {{$pedido->endereco->numero}} | 
			<strong>Bairro:</strong> {{$pedido->endereco->bairro()}} | 
			<strong>Ref:</strong> {{$pedido->endereco->referencia ?? '--'}}
		</div>
		@endif

		{{-- CATEGORIAS + PRODUTOS RÁPIDOS --}}
		<div class="card card-custom gutter-b">
			<div class="card-body">
				<form id="formItem" class="col s12" method="post" action="/pedidosDelivery/saveItemCaixa">
					<input type="hidden" id="token" name="_token" value="{{ csrf_token() }}">
					<input type="hidden" id="pedido_id" name="pedido_id" value="{{{ isset($pedido) ? $pedido->id : 0 }}}">
					<input type="hidden" id="pedido_id" name="id" value="{{{ isset($pedido) ? $pedido->id : 0 }}}">
					<input type="hidden" id="produtos" value="{{json_encode($produtos)}}" name="">
					<input type="hidden" id="adicionais" value="{{json_encode($adicionais)}}" name="">
					<input type="hidden" id="categorias" value="{{json_encode($categorias)}}" name="">
					<input type="hidden" id="pizzas" value="{{json_encode($pizzas)}}" name="">

					<div class="section-title">Categorias</div>
					<div class="mb-3" style="overflow-x: auto; white-space: nowrap; padding-bottom: 4px;">
						<a href="#!" id="cat_todos" onclick="categoria('todos')" class="label label-xl label-inline ativo">Mais vendidos</a>
						
						{{-- Categorias ordenadas alfabeticamente --}}
						@foreach(collect($categorias)->sortBy('nome') as $c)
						<a href="#!" id="cat_{{$c->id}}" onclick="categoria('{{$c->id}}')" class="label label-xl label-inline desativo">{{$c->nome}}</a>
						@endforeach
					</div>

					<div class="section-title">Produtos Rápidos</div>
					<div class="row" id="prods">
						{{-- Produtos ordenados alfabeticamente --}}
						@foreach(collect($destaques)->sortBy(function($p){ return $p->produto->nome ?? ''; }) as $p)
						<div class="col-4 col-sm-3 col-md-2 col-lg-2 col-xl-1 mb-2" id="atalho_add" onclick="adicionarProdutoRapido('{{$p->id}}')">
							<div class="produto-card">
								@if($p->imagem)
								<img src="/imgs_produtos/{{$p->imagem}}" alt="{{$p->produto->nome}}">
								@else
								<img src="/imgs/no_image.png" alt="Sem imagem">
								@endif
								<div class="nome">{{$p->produto->nome}}</div>
								<div class="preco">R$ {{number_format($p->valor, 2, ',', '.')}}</div>
							</div>
						</div>
						@endforeach
					</div>

					{{-- BUSCA POR NOME --}}
					<div class="accordion mt-3" id="accordionExample1">
						<div class="card card-custom">
							<div class="card-header">
								<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseOne1">
									<h5 class="card-title mb-0" style="font-size: 14px; text-transform: uppercase; font-weight: 700;">
										Busca Por Nome
										<i class="la la-angle-double-down"></i>
									</h5>
								</div>
							</div>
							<div id="collapseOne1" class="collapse" data-parent="#accordionExample1">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="form-group validated col-sm-6 col-lg-5 col-12">
											<label class="col-form-label">Produto</label>
											<select class="form-control select2" style="width: 100%" @if(!isset($pedido)) disabled @endif id="kt_select2_1" name="produto">
												<option value="null">Selecione o produto</option>
												@foreach($produtos as $p)
												<option value="{{$p->id}}">{{$p->id}} - {{$p->produto->nome}}</option>
												@endforeach
											</select>
										</div>

										<div class="form-group validated col-sm-3 col-lg-3 col-6">
											<div style="display: none;" id="tamanhos-pizza">
												<label class="col-form-label">Tamanho de Pizza</label>
												<select class="custom-select form-control" id="seleciona_tamanho" name="seleciona_tamanho">
													@foreach($tamanhos as $t)
													<option value="{{$t->id}}">{{$t->nome}}</option>
													@endforeach
												</select>
											</div>
										</div>

										<div class="form-group validated col-sm-3 col-lg-3 col-6">
											<div style="display: none;" id="sabores-pizza">
												<label class="col-form-label">Sabores</label>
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
										<div class="row"></div>
									</div>

									<div class="row align-items-center mt-2">
										<div class="form-group validated col-sm-5 col-lg-5 col-12">
											<label class="col-form-label">Adicionais</label>
											<select class="form-control select2" @if(!isset($pedido)) disabled @endif style="width: 100%" id="kt_select2_2">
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
											<input type="text" name="observacao" class="form-control" id="observacao" placeholder="Ex: Sem cebola, bem passado..."/>
										</div>
									</div>

									<div id="adicioanais-html" style="display: none;">
										<div class="row"></div>
									</div>

									<div class="row align-items-center mt-3">
										<div class="form-group col-lg-2 col-md-2 col-sm-6 col-6">
											<label class="col-form-label">Quantidade</label>
											<input type="text" value="1.000" name="quantidade" class="form-control @if($errors->has('quantidade')) is-invalid @endif" id="quantidade"/>
											@if($errors->has('quantidade'))
											<div class="invalid-feedback">{{ $errors->first('quantidade') }}</div>
											@endif
										</div>
										<div class="form-group col-lg-2 col-md-2 col-sm-6 col-6">
											<label class="col-form-label">Valor</label>
											<input type="text" value="0" name="valor" class="form-control @if($errors->has('valor')) is-invalid @endif" id="valor"/>
											@if($errors->has('valor'))
											<div class="invalid-feedback">{{ $errors->first('valor') }}</div>
											@endif
										</div>
										<div class="col-lg-2 col-md-2 col-sm-6 col-6">
											<button style="margin-top: 12px;" value="0" type="submit" class="btn btn-success @if(!isset($pedido)) disabled @endif">
												<i class="la la-plus"></i> Adicionar
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>

		{{-- ITENS DO PEDIDO --}}
		<div class="card card-custom gutter-b">
			<div class="card-body">
				<div class="section-title">Itens do Pedido</div>
				<div class="table-responsive">
					<div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">
						<table class="datatable-table" style="max-width: 100%; overflow: scroll">
							<thead class="datatable-head">
								<tr class="datatable-row" style="left: 0px;">
									<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 200px;">Produto</span></th>
									<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Tamanho Pizza</span></th>
									<th data-field="Country" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Sabores</span></th>
									<th data-field="ShipDate" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Adicionais</span></th>
									<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Status</span></th>
									<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Quantidade</span></th>
									<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Subtotal+adicional</span></th>
									<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 100px;">Observação</span></th>
									<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 180px;">Ações</span></th>
								</tr>
							</thead>
							<?php $finalizado = 0; $pendente = 0; ?>
							<?php $soma = 0; ?>
							@if(isset($pedido))
							<tbody id="body" class="datatable-body">
								@foreach($pedido->itens as $i)
								<tr class="datatable-row" @if($i->status) style="background: #e8f5e9" @endif>
									<td style="display: none" id="item_id">{{$i->id}}</td>
									<td class="datatable-cell">
										<span class="codigo" style="width: 200px;">{{$i->produto->produto->nome}}</span>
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
												@if($key < count($i->sabores)-1) | @endif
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
												@if($key < count($i->itensAdicionais)-1) | @endif
												@endforeach
											</label>
											@else
											<label>--</label>
											@endif
										</span>
									</td>
									<td class="datatable-cell">
										<span class="codigo" style="width: 100px;">
											@if($i->status)
											<span class="label label-xl label-inline label-light-success">OK</span>
											@else
											<span class="label label-xl label-inline label-light-danger">PENDENTE</span>
											@endif
										</span>
									</td>
									<?php
									$valorVenda = 0;
									$valorVenda = $i->valorProduto();
									?>
									<?php $soma += $i->quantidade * $valorVenda; ?>
									<td class="datatable-cell">
										<span style="width: 100px;">{{$i->quantidade}}</span>
									</td>
									<td class="datatable-cell">
										<span style="width: 100px;">{{number_format((($valorVenda * $i->quantidade)), 2, ',', '.')}}</span>
									</td>
									<td class="datatable-cell">
										<span class="codigo" style="width: 100px;">
											<a href="#!" onclick='swal("", "{{$i->observacao}}", "info")' class="btn btn-light-info @if(!$i->observacao) disabled @endif">
												Ver
											</a>
										</span>
									</td>
									<td class="datatable-cell">
										<span class="codigo" style="width: 180px;">
											<a onclick='swal("Atenção!", "Deseja excluir este registro do pedido?", "warning").then((sim) => {if(sim){ location.href="/pedidosDelivery/deleteItem/{{$i->id}}" }else{return false} })' href="#!" class="btn btn-danger">
												<i class="la la-trash"></i>
											</a>
										</span>
									</td>
								</tr>
								<?php
								if($i->status) $finalizado++;
								else $pendente++;
								?>
								@endforeach
							</tbody>
							@endif
						</table>
					</div>
				</div>
				<h4 class="mt-3">TOTAL: <strong class="text-success">R$ {{number_format($soma, 2, ',', '.')}}</strong></h4>
			</div>
		</div>

		{{-- FINALIZAR --}}
		@if(isset($pedido))
		<form method="get" action="/pedidosDelivery/frenteComPedidoFinalizar">
			<div class="card card-custom gutter-b">
				<div class="card-body">
					<div class="section-title">Finalizar Pedido</div>
					<div class="row align-items-center">
						<div class="form-group validated col-sm-4 col-lg-4 col-12">
							<label class="col-form-label">Bairro da entrega</label>
							<select id="bairro_entrega_id" name="bairro_id" class="custom-select form-control" required>
								<option value="">Selecione o bairro...</option>
								@foreach(($bairros ?? []) as $b)
								<option value="{{ $b->id }}"
									data-valor="{{ number_format((float)$b->valor_entrega, 2, '.', '') }}"
									@if(isset($pedido) && $pedido->endereco && $pedido->endereco->bairro_id == $b->id) selected @endif>
									{{ $b->nome }} — R$ {{ number_format((float)$b->valor_entrega, 2, ',', '.') }}
								</option>
								@endforeach
							</select>
							<input type="hidden" id="taxa_entrega" name="taxa_entrega" value="{{ isset($valorEntrega) ? $valorEntrega : 0 }}">
							<small class="text-muted">Taxa aplicada: <strong id="taxa_entrega_label">R$ {{ number_format(isset($valorEntrega) ? (float)$valorEntrega : 0, 2, ',', '.') }}</strong></small>
						</div>
						<div class="form-group validated col-sm-3 col-lg-3 col-6">
							<label class="col-form-label">Telefone</label>
							<input type="text" id="telefone" name="telefone" value="{{$pedido->cliente->celular}}" class="form-control">
						</div>
						<div class="form-group validated col-sm-3 col-lg-3 col-6">
							<label class="col-form-label">Troco Para</label>
							<input type="text" id="troco_para" name="troco_para" value="" class="form-control money">
						</div>
						<div class="col-sm-3 col-lg-3 col-6">
							<input type="hidden" value="{{$pedido->id}}" name="pedido_id">
							<button style="width: 100%; margin-top: 13px;" type="submit" @if(!isset($pedido) || sizeof($pedido->itens) == 0) disabled @endif class="btn btn-lg btn-success">
								<i class="la la-check"></i> Salvar Pedido
							</button>
						</div>
					</div>
				</div>
			</div>
		</form>
		@endif

	</div>
</div>

{{-- MODAIS --}}
<div class="modal fade" id="modal-endereco" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
			</div>
			<form method="post" action="/pedidosDelivery/novoEnderecoClienteCaixa">
				@csrf
				<div class="modal-body">
					<div class="row">
						<input type="hidden" id="pedido_id" name="pedido_id" class="form-control" @if(isset($pedido))value="{{$pedido->id}}" @endif>
						<div class="form-group validated col-sm-8 col-lg-8">
							<label class="col-form-label">Rua</label>
							<input type="text" id="rua" name="rua" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-2 col-lg-2">
							<label class="col-form-label">Número</label>
							<input type="text" required id="numero" name="numero" class="form-control" value="">
						</div>
						@if($config->usar_bairros)
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Bairro</label>
							<select name="bairro_id" class="custom-select form-control">
								@foreach($bairros as $b)
								<option value="{{$b->id}}">{{$b->nome}} R$ {{$b->valor_entrega}}</option>
								@endforeach
							</select>
						</div>
						@else
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Bairro</label>
							<input type="text" name="bairro" id="bairro" class="form-control">
						</div>
						@endif
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Referência</label>
							<input type="" id="referencia" name="referencia" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
					<button type="submit" id="btn-cancelar-3" class="btn btn-light-success font-weight-bold spinner-white spinner-right">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-cliente" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
			</div>
			<form method="post" action="/pedidosDelivery/novoClienteDeliveryCaixa">
				@csrf
				<div class="modal-body">
					<div class="row">
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Nome</label>
							<input type="text" id="nome" name="nome" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-6 col-lg-6">
							<label class="col-form-label">Sobre nome</label>
							<input type="text" id="sobre_nome" name="sobre_nome" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label">Celular</label>
							<input type="text" id="celular" name="celular" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label">Senha</label>
							<input type="password" id="senha" name="senha" class="form-control" value="">
						</div>
						<div class="form-group validated col-sm-4 col-lg-4">
							<label class="col-form-label">Código (opcional)</label>
							<input type="password" id="referencia" name="referencia" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
					<button type="submit" id="btn-cancelar-3" class="btn btn-light-success font-weight-bold spinner-white spinner-right">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
(function(){
	function atualizaTaxaBairro(){
		var sel = document.getElementById('bairro_entrega_id');
		if(!sel) return;
		var opt = sel.options[sel.selectedIndex];
		var valor = opt && opt.getAttribute('data-valor') ? opt.getAttribute('data-valor') : '0';
		var taxa = document.getElementById('taxa_entrega');
		var label = document.getElementById('taxa_entrega_label');
		if(taxa) taxa.value = valor;
		if(label){
			var n = parseFloat(valor) || 0;
			label.textContent = 'R$ ' + n.toFixed(2).replace('.', ',');
		}
	}
	document.addEventListener('DOMContentLoaded', function(){
		var sel = document.getElementById('bairro_entrega_id');
		if(sel){
			sel.addEventListener('change', atualizaTaxaBairro);
			atualizaTaxaBairro();
		}
	});

	// Impressão automática via QZ Tray após salvar pedido
	@if(session('imprimir_pedido_delivery_id'))
	(function(){
		var pedidoId = {{ (int) session('imprimir_pedido_delivery_id') }};
		// Mesma regra do PDV: se há nome de impressora na config, usa QZ
		var impressora = @json(isset($qzConfig) && !empty($qzConfig->impressora_nome) ? $qzConfig->impressora_nome : '');
		var papel = {{ isset($qzConfig) ? (int)($qzConfig->impressora_modelo ?? 80) : 80 }};
		var urlPdf = window.location.origin + '/pedidosDelivery/print/' + pedidoId;

		function fallbackJanela(){
			window.open('/pedidosDelivery/print/' + pedidoId, '_blank');
		}

		if(impressora && typeof QzPdv !== 'undefined'){
			QzPdv.printPdfUrl(impressora, urlPdf, papel)
				.then(function(){ console.log('Pedido delivery impresso via QZ Tray', pedidoId); })
				.catch(function(err){
					console.error('QZ falhou, abrindo PDF', err);
					fallbackJanela();
				});
		}else{
			fallbackJanela();
		}
	})();
	@endif
})();
</script>

@endsection