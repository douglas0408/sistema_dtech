@extends('default.layout')
@section('content')

<style>
	.pedido-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		transition: all 0.2s ease;
		height: 100%;
		display: flex;
		flex-direction: column;
	}
	.pedido-card:hover {
		border-color: #3699FF;
		box-shadow: 0 6px 16px rgba(54,153,255,0.12);
		transform: translateY(-2px);
	}
	.pedido-card.ativo {
		border-left: 4px solid #1BC5BD;
		background: #F0FDFB;
	}
	.pedido-card .card-header-custom {
		padding: 16px 20px;
		border-bottom: 1px solid #EBEDF3;
		font-weight: 700;
		font-size: 15px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
	.pedido-card .card-body-custom {
		padding: 16px 20px;
		flex: 1;
	}
	.pedido-card .card-body-custom h5 {
		font-size: 13px;
		color: #7E8299;
		margin-bottom: 8px;
	}
	.pedido-card .card-body-custom strong {
		color: #181C32;
	}
	.pedido-card .card-footer-custom {
		padding: 12px 20px;
		border-top: 1px solid #EBEDF3;
	}
	.section-title {
		font-size: 18px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
	.alert-mesas {
		border-radius: 10px;
		padding: 16px;
		margin-bottom: 16px;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- CABEÇALHO --}}
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
			<div>
				<h3 class="section-title mb-1">Pedidos / Comandas</h3>
			</div>
			<div class="mt-2 mt-md-0">
				<a href="/controleCozinha/controle/1" class="btn btn-danger btn-sm mr-2">
					<i class="la la-utensils"></i> CONTROLE DE PEDIDOS
				</a>
				<a href="/pedidos/mesas" class="btn btn-info btn-sm">
					<i class="la la-th"></i> VER MESAS
				</a>
			</div>
		</div>

		{{-- MESAS COM FECHAMENTO --}}
		@if(sizeof($mesasFechadas) > 0)
		<div class="alert alert-danger alert-mesas">
			<strong style="text-transform: uppercase;">Mesas com pedido de fechamento:</strong>
			<div class="mt-2">
				@foreach($mesasFechadas as $m)
				<a href="/pedidos/verMesa/{{$m->mesa->id}}" target="_blank" class="btn btn-sm btn-danger mr-1 mb-1">
					VER {{ strtoupper($m->mesa->nome) }}
				</a>
				@endforeach
			</div>
		</div>
		@endif

		{{-- MESAS PARA ATIVAR --}}
		@if(sizeof($mesasParaAtivar) > 0)
		<div class="alert alert-success alert-mesas">
			<strong style="text-transform: uppercase;">Mesas a serem ativadas:</strong>
			<div class="mt-2">
				@foreach($mesasParaAtivar as $m)
				<a href="#!" class="btn btn-sm btn-success mr-1 mb-1"
					onclick='swal({title:"Atenção!",text:"Deseja ativar esta mesa?",type:"warning",showCancelButton:true,confirmButtonText:"Sim, ativar!",cancelButtonText:"Cancelar"}).then(function(r){if(r.value||r===true){location.href="/pedidos/ativarMesa/{{ $m->id }}"}})'>
					ATIVAR {{ strtoupper($m->mesa->nome) }}
				</a>
				@endforeach
			</div>
		</div>
		@endif

		{{-- BOTÃO ABRIR COMANDA --}}
		<div class="mb-4">
			<a class="btn btn-success btn-lg btn-block" data-toggle="modal" data-target="#modal1">
				<i class="la la-plus"></i> ABRIR COMANDA
			</a>
		</div>

		{{-- LISTA DE COMANDAS --}}
		@if(count($pedidos) > 0)
		<div class="row">
			@foreach($pedidos as $p)
			<div class="col-sm-6 col-md-4 col-xl-3 mb-4">
				<div class="pedido-card @if($p->status) ativo @endif">
					
					<div class="card-header-custom">
						Comanda:
						@if($p->comanda == '' && $p->mesa)
							<a class="btn btn-sm btn-light-info ml-1" onclick="atribuir('{{$p->id}}', '{{$p->mesa->nome}}')" data-toggle="modal" data-target="#modal-comanda">
								Atribuir
							</a>
						@else
							<span class="text-primary">{{ $p->comanda }}</span>
						@endif
					</div>

					<div class="card-body-custom">
						<h5>Total: <strong class="text-info">R$ {{ number_format($p->somaItems(), 2, ',', '.') }}</strong></h5>
						<h5>Abertura: <strong>{{ \Carbon\Carbon::parse($p->created_at)->format('H:i') }}</strong></h5>
						<h5>Total de itens: <strong>{{ count($p->itens) }}</strong></h5>
						<h5>Itens pendentes: <strong>{{ $p->itensPendentes() }}</strong></h5>
						<h5>Mesa:
							@if($p->mesa != null)
								<strong class="text-info">{{ $p->mesa->nome }}</strong>
							@else
								<strong class="text-warning">AVULSA</strong>
								<a onclick="setarMesa('{{$p->id}}', '{{$p->comanda}}')" class="btn btn-sm btn-primary ml-1" data-toggle="modal" data-target="#modal-set-mesa">
									Setar
								</a>
							@endif
						</h5>
						@if($p->referencia_cliete != '')
						<span class="badge badge-danger">MESA QRCODE</span>
						@endif
					</div>

					<div class="card-footer-custom">
						<a href="#!" class="btn btn-danger btn-sm btn-block mb-2"
							onclick='swal({title:"Atenção!",text:"Deseja desativar esta comanda? Os dados não poderão ser retomados!",type:"warning",showCancelButton:true,confirmButtonText:"Sim, desativar!",cancelButtonText:"Cancelar"}).then(function(r){if(r.value||r===true){location.href="/pedidos/desativar/{{ $p->id }}"}})'>
							<i class="la la-times"></i> DESATIVAR
						</a>
						<a href="/pedidos/ver/{{$p->id}}" class="btn btn-info btn-sm btn-block">
							<i class="la la-list"></i> VER ITENS
						</a>
					</div>

				</div>
			</div>
			@endforeach
		</div>
		@else
		<div class="text-center py-5">
			<h4 style="text-transform: uppercase; color: #7E8299;">Nenhuma comanda aberta!</h4>
			<a class="btn btn-success btn-lg mt-3" data-toggle="modal" data-target="#modal1">
				<i class="la la-plus"></i> ABRIR COMANDA
			</a>
		</div>
		@endif

	</div>
</div>

{{-- MODAL ABRIR COMANDA --}}
<div class="modal fade" id="modal1" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<form method="post" action="/pedidos/abrir">
		@csrf
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" style="text-transform: uppercase;">Abrir Comanda</h5>
					<button type="button" class="close" data-dismiss="modal">x</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="form-group validated col-sm-4 col-lg-4">
							<label>Código da Comanda</label>
							<input type="text" id="comanda" name="comanda" class="form-control" value="">
						</div>
						<div class="form-group col-sm-4 col-lg-4">
							<label>Mesa</label>
							<select class="custom-select form-control" id="mesa_id" name="mesa_id">
								<option value="null">*</option>
								@foreach($mesas as $m)
								<option value="{{$m->id}}">{{$m->nome}}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group validated col-sm-12 col-lg-12">
							<label>Observação</label>
							<input type="text" id="observacao" name="observacao" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">FECHAR</button>
					<button type="submit" class="btn btn-success font-weight-bold">ABRIR</button>
				</div>
			</div>
		</div>
	</form>
</div>

{{-- MODAL ATRIBUIR COMANDA --}}
<div class="modal fade" id="modal-comanda" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<form method="post" action="/pedidos/atribuirComanda">
		@csrf
		<input type="hidden" id="pedido_id" name="pedido_id">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" style="text-transform: uppercase;">Atribuir Comanda</h5>
					<button type="button" class="close" data-dismiss="modal">x</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="form-group validated col-sm-4 col-lg-4">
							<label>Código da Comanda</label>
							<input type="text" id="comanda" name="comanda" class="form-control" value="">
						</div>
						<div class="form-group col-sm-4 col-lg-4">
							<label>Mesa</label>
							<input type="text" name="mesa" id="mesa_atribuida" class="form-control" disabled>
						</div>
						<div class="form-group validated col-sm-12 col-lg-12">
							<label>Observação</label>
							<input type="text" id="observacao" name="observacao" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">FECHAR</button>
					<button type="submit" class="btn btn-success font-weight-bold">OK</button>
				</div>
			</div>
		</div>
	</form>
</div>

{{-- MODAL SETAR MESA --}}
<div class="modal fade" id="modal-set-mesa" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<form method="post" action="/pedidos/atribuirMesa">
		<input type="hidden" name="_token" value="{{ csrf_token() }}">
		<input type="hidden" id="pedido_id_mesa" name="pedido_id">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" style="text-transform: uppercase;">Setar Mesa Comanda</h5>
					<button type="button" class="close" data-dismiss="modal">x</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="form-group validated col-sm-4 col-lg-4">
							<label>Código da Comanda</label>
							<input type="text" id="comanda_mesa" name="comanda" class="form-control" disabled value="">
						</div>
						<div class="form-group col-sm-4 col-lg-4">
							<label>Mesa</label>
							<select class="custom-select form-control" id="mesa" name="mesa">
								@foreach($mesas as $m)
								<option value="{{$m->id}}">{{$m->nome}}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">FECHAR</button>
					<button type="submit" class="btn btn-success font-weight-bold">ABRIR</button>
				</div>
			</div>
		</div>
	</form>
</div>

@endsection