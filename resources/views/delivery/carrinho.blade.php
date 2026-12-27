@extends('delivery.default')
@section('content')

@if(session()->has('message_sucesso'))
<div class="p-3 mb-2 bg-success text-white">{{ session()->get('message_sucesso') }}</div>
@endif
<div class="clearfix"></div>

<br><br>

<div class="col-lg-12 col-md-12">
	<div class="card border-0 med-blog">
		<div class="card-header p-0">
			<div class="container">
				<h2 class="">ITENS DO CARRINHO</h2>
			</div>
		</div>
		<div class="card-body border border-top-0">
			<?php $geral = 0; ?>


			<div class="row">
				<table id="cart" class="table table-hover table-condensed">
					<thead>
						<tr>
							<th style="width:50%">Produto</th>
							<th style="width:10%">Valor</th>
							<th style="width:8%">Quantidade</th>
							<th style="width:22%" class="text-center">Subtotal</th>
							<th style="width:10%"></th>
						</tr>
					</thead>
					<tbody>
						@if($pedido)
						@foreach($pedido->itens as $i)

						<tr>
							<td data-th="Produto">
								<div class="row">
									<div class="col-sm-3 hidden-xs">
										@if(isset($i->produto->galeria[0]))
										<img loading="lazy" src="/imagens_produtos/{{$i->produto->galeria[0]->path}}" alt="..." class="img-responsive mini" onerror="deliveryImgFail(this)"/>
										<div class="delivery-no-photo delivery-no-photo-fail" style="display:none;">
							<span class="delivery-no-photo-icon"><i class="fa fa-image"></i></span>
							<span class="delivery-no-photo-text">SEM FOTO</span>
						</div>
										@else
<div class="delivery-no-photo delivery-no-photo-mini">
										<span class="delivery-no-photo-icon"><i class="fa fa-image"></i></span>
										<span class="delivery-no-photo-text">SEM FOTO</span>
									</div>
										@endif
									</div>
									<div class="col-sm-9">
										<h4 class="nomargin">
											@if(count($i->sabores) > 0)
												{{ method_exists($i, 'nomeDoProduto') ? $i->nomeDoProduto() : ($i->produto->produto->nome ?? 'Pizza') }}
											@else
												{{ $i->produto->produto->nome ?? 'Item' }}
											@endif
										</h4>
										<p>
											<?php
												$total = 0;
												try {
													if(count($i->sabores) > 0 && method_exists($i, 'valorProduto')){
														$total = ((float)$i->valorProduto()) * ((float)$i->quantidade);
													} else {
														$total = ((float)($i->produto->valor ?? 0)) * ((float)$i->quantidade);
													}
												} catch (\Throwable $e) {
													$total = ((float)($i->produto->valor ?? 0)) * ((float)$i->quantidade);
												}
												if($total <= 0 && count($i->sabores) > 0){
													$mv = 0; $sv = 0;
													foreach($i->sabores as $it){
														$sid = $it->sabor_id ?? optional($it->produto)->id;
														$q = \App\Models\ProdutoPizza::where('produto_id', $sid);
														if($i->tamanho_id){ $q->where('tamanho_id', $i->tamanho_id); }
														$pp = $q->orderBy('valor','desc')->first();
														$v = (float)($pp->valor ?? 0);
														$sv += $v;
														if($v > $mv) $mv = $v;
													}
													if(getenv('DIVISAO_VALOR_PIZZA') == 1 && count($i->sabores)) $mv = $sv / count($i->sabores);
													foreach($i->itensAdicionais as $a){ $mv += (float)optional($a->adicional)->valor; }
													$total = $mv * (float)$i->quantidade;
												}
											?>


											<span>Adicionais: 
												@if(count($i->itensAdicionais)>0)
												@foreach($i->itensAdicionais as $a)
												<strong>{{$a->adicional->nome()}}</strong>
												<?php  $total += $i->quantidade * $a->adicional->valor ?>
												@endforeach
												@else
												<label>Nenhum adicional</label>
												@endif
											</span>

											@if($i->observacao != '')
											<br>
											<span>Observação: {{$i->observacao}}
											</span>
											@endif

											@if(count($i->sabores) > 0)
											<br>
											<span>Sabores: 
												@foreach($i->sabores as $key => $s)
												<strong>{{$s->produto->produto->nome}}</strong>
												{{($key+1 >= count($i->sabores) ? '' : '|')}}

												@endforeach
											</span><br>
											<span>Total de sabores: <strong>{{count($i->sabores)}}</strong></span>
											<span>| Tamanho <strong>{{$i->tamanho->nome()}}</strong></span>
											@endif
											<br>

											

										</p>
									</div>
								</div>
							</td>
							<td data-th="Preço">R$ {{ number_format(((float)$i->quantidade) > 0 ? ((float)$total / (float)$i->quantidade) : (float)$total, 2, ',', '.') }}</td>
							<td data-th="Quantidade">
								<input id="qtd_item_{{$i->id}}" type="number" class="qtd form-control text-center" value="{{(int)$i->quantidade}}">
							</td>


							<td data-th="Subtotal" class="text-center">R$ {{ number_format((float)$total, 2, ',', '.') }}</td>
							<td class="actions" >
								<button onclick="refresh({{$i->id}})" class="btn btn-info btn-sm"><i class="fa fa-refresh"></i></button>
								<button onclick="removeItem({{$i->id}})" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>								
							</td>
						</tr>
						<?php $geral += $total; ?>
						@endforeach
						@else
						<div class="container">
							<p class="text-center">Nenhum item no seu carrinho
								<a href="/cardapio" class="btn btn-primary">
									<span class="fa fa-bars"></span> Cardápio
								</a></p>
								<br>
							</div>
							@endif
						</tbody>
						<tfoot>
							<tr class="visible-xs">
								<td class="text-center"><strong>Total {{ number_format((float)$geral, 2, ',', '.') }}</strong></td>
							</tr>

						</tfoot>
					</table>
				</div>



				@if($pedido)
				<a href="/carrinho/forma_pagamento" id="btn-finalizar-carrinho" type="button" class="btn btn-success btn-lg btn-block">
					<span class="fa fa-check mr-2"></span> FINALIZAR
					<strong>R$ {{ number_format((float)$geral, 2, ',', '.') }}</strong>
				</a>
				<script>
				(function(){
					var pendente = {{ !empty($pedidoPendente) ? 'true' : 'false' }};
					var num = {{ !empty($pedidoPendente) ? (int)$pedidoPendente->id : 0 }};
					var btn = document.getElementById('btn-finalizar-carrinho');
					if(!btn) return;
					btn.addEventListener('click', function(e){
						if(!pendente) return;
						e.preventDefault();
						var ok = confirm('Você está com o pedido #'+num+' pendente de aprovação. Deseja mesmo continuar com um novo pedido?');
						if(ok){ window.location.href = '/carrinho/forma_pagamento'; }
					});
				})();
				</script>
				<a href="/cardapio" style="font-size: 15px; color: #fff" type="button" class="btn btn-warning btn-lg btn-block">
					<span class="fa fa-bars mr-2"></span>CONTINUAR COMPRANDO
				</a>
				@else
				<a href="/cardapio" type="button" class="btn btn-primary btn-lg btn-block">
					<span class="fa fa-bars mr-2"></span>CARDÁPIO</strong>
				</a>
				@endif
			</div>
		</div>
	</div>
	<br>

@endsection	
