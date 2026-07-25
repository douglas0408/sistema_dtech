@extends('default.layout')
@section('content')

<style>
	.section-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		padding: 24px;
		margin-bottom: 24px;
	}
	.section-title {
		font-size: 18px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
	.table thead th {
		font-size: 11px;
		text-transform: uppercase;
		font-weight: 700;
		color: #7E8299;
		border-top: none;
		white-space: nowrap;
	}
	.table tbody td {
		vertical-align: middle;
		font-size: 13px;
	}
	.resumo-box {
		background: #F3F6F9;
		border-radius: 10px;
		padding: 16px;
		margin-top: 16px;
	}
	.resumo-box h5 {
		font-size: 14px;
		margin-bottom: 8px;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- CABEÇALHO --}}
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
			<div>
				<h3 class="section-title mb-0">
					Mesa: <span class="text-danger">{{ $mesa->nome }}</span>
				</h3>
			</div>
			<div>
				<a href="/pedidos" class="btn btn-light-primary btn-sm">
					<i class="la la-arrow-left"></i> VOLTAR
				</a>
			</div>
		</div>

		<input type="hidden" id="_token" value="{{ csrf_token() }}">

		@if(sizeof($pedidos) > 0)
			@foreach($pedidos as $p)
			<?php $pedido = $p; ?>

			<div class="section-card">
				
				{{-- CABEÇALHO DA COMANDA --}}
				<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
					<h4 style="font-weight: 700; text-transform: uppercase; margin: 0;">
						Comanda: <span class="text-danger">{{ $pedido->comanda != '' ? $pedido->comanda : '*' }}</span>
					</h4>

					@if(sizeof($pedido->itens) > 0)
					<a href="/pedidos/imprimirPedido/{{ $pedido->id }}" target="_blank" class="btn btn-info btn-sm">
						<i class="la la-print"></i> IMPRIMIR PEDIDO
					</a>
					@endif
				</div>

				{{-- TABELA DE ITENS --}}
				<div class="table-responsive">
					<table class="table table-hover table-bordered">
						<thead class="thead-light">
							<tr>
								<th>Produto</th>
								<th>Tamanho Pizza</th>
								<th>Sabores</th>
								<th>Adicionais</th>
								<th>Status</th>
								<th>Valor</th>
								<th>Qtd</th>
								<th>Subtotal + Adic.</th>
								<th>Observação</th>
							</tr>
						</thead>
						<tbody>
							<?php $finalizado = 0; $pendente = 0; ?>
							@foreach($pedido->itens as $i)
							<?php $temp = $i; ?>
							<tr>
								<td style="display: none" id="item_id">{{ $i->id }}</td>
								<td>
									<strong id="estado_{{ $i->id }}">{{ $i->produto->nome }}</strong>
								</td>
								<td>
									@if(!empty($i->tamanho))
										{{ $i->tamanho->nome }}
									@else
										--
									@endif
								</td>
								<td>
									@if(count($i->sabores) > 0)
										@foreach($i->sabores as $key => $s)
											{{ $s->produto->produto->nome }}@if($key < count($i->sabores)-1) | @endif
										@endforeach
									@else
										--
									@endif
								</td>
								<td>
									<?php $somaAdicionais = 0; ?>
									@if(count($i->itensAdicionais) > 0)
										@foreach($i->itensAdicionais as $key => $a)
											{{ $a->adicional->nome }}
											<?php $somaAdicionais += $a->adicional->valor * $i->quantidade ?>
											@if($key < count($i->itensAdicionais)-1) | @endif
										@endforeach
									@else
										--
									@endif
								</td>
								<td>
									@if($i->status)
										<span class="badge badge-success">FEITO</span>
									@else
										<span class="badge badge-danger">PENDENTE</span>
									@endif
								</td>
								<?php $valorVenda = $i->valor; ?>
								<td>R$ {{ number_format($valorVenda, 2, ',', '.') }}</td>
								<td>{{ $temp->quantidade }}</td>
								<td>
									<strong>R$ {{ number_format((($valorVenda * $i->quantidade) + $somaAdicionais), 2, ',', '.') }}</strong>
								</td>
								<td>
									<a href="#!" onclick='swal("", "{{ $i->observacao }}", "info")' 
										class="btn btn-sm btn-light-info @if(!$i->observacao) disabled @endif">
										VER
									</a>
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

				{{-- RESUMO --}}
				<div class="resumo-box">
					<div class="row">
						<div class="col-md-6">
							<h5>TOTAL PRODUTOS: <strong class="text-success">R$ {{ number_format($pedido->somaItems(), 2, ',', '.') }}</strong></h5>
							
							@if($pedido->bairro_id != null)
							<h5>ENTREGA: <strong class="text-success">R$ {{ number_format($pedido->bairro->valor_entrega, 2, ',', '.') }}</strong></h5>
							<h4 style="font-weight: 700;">TOTAL GERAL: <strong class="text-success">R$ {{ number_format($pedido->somaItems() + $pedido->bairro->valor_entrega, 2, ',', '.') }}</strong></h4>
							@endif

							<h5>ITENS FINALIZADOS: <strong class="text-success">{{ $finalizado }}</strong></h5>
							<h5>ITENS PENDENTES: <strong class="text-warning">{{ $pendente }}</strong></h5>
						</div>
						<div class="col-md-6 d-flex align-items-end justify-content-end">
							<a class="btn btn-success btn-lg @if($pendente > 0 || $pedido->status) disabled @endif"
								href="/pedidos/finalizar/{{ $pedido->id }}">
								<i class="la la-check"></i> FINALIZAR PEDIDO
							</a>
						</div>
					</div>
				</div>

			</div>
			@endforeach

		@else
			<div class="text-center py-5">
				<h4 class="text-danger" style="text-transform: uppercase;">Nada encontrado!</h4>
			</div>
		@endif

	</div>
</div>

@endsection